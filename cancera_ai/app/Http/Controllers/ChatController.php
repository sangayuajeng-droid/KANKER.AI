<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function index()
    {
        $chats = Chat::where('user_id', Auth::id())->get();
        return view('chat.index', compact('chats'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required',
        ]);

        $userMessage = $request->message;

        // 1. Simpan Pesan User
        Chat::create([
            'user_id' => Auth::id(),
            'message' => $userMessage,
            'sender' => 'user',
        ]);

        $aiReply = "";
        $errorDetail = ""; 

        // 2. COBA PAKAI GROQ (MODEL TERBARU: LLAMA 3.3)
        try {
            $apiKey = env('GROQ_API_KEY');

            if (empty($apiKey)) {
                throw new \Exception("API Key belum dipasang di .env");
            }
            
            // --- KITA PAKAI MODEL TERBARU & TERCANGGIH ---
            // verify => false untuk menembus blokir SSL di laptop lokal
            $response = Http::withOptions(['verify' => false])
                ->withToken($apiKey)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                
                // GANTI MODEL KE VERSI TERBARU (YANG LAMA SUDAH DIHAPUS GROQ)
                'model' => 'llama-3.3-70b-versatile', 
                
                'messages' => [
                    [
                        'role' => 'system', 
                        'content' => "Peran: Anda adalah Dr. Cancera, dokter spesialis yang sangat ramah, hangat, dan peduli. \n" .
                                     "Gaya Bicara: Gunakan bahasa Indonesia yang luwes, tidak kaku, dan penuh empati. Jangan seperti robot. \n" .
                                     "Instruksi: Jawablah pertanyaan medis dengan penjelasan yang detail namun mudah dimengerti. \n" .
                                     "Batasan: HANYA menjawab pertanyaan seputar KESEHATAN. Jika ditanya soal lain (politik, resep masakan, koding), tolak dengan sopan dan humor halus."
                    ],
                    [
                        'role' => 'user', 
                        'content' => $userMessage
                    ],
                ],
                'temperature' => 0.7, // Kreativitas seimbang
                'max_tokens' => 1000, // Jawaban bisa panjang
            ]);

            if ($response->successful()) {
                $aiReply = $response->json()['choices'][0]['message']['content'];
            } else {
                $errorDetail = "Gagal Konek: " . $response->body();
            }

        } catch (\Exception $e) {
            $errorDetail = "Error Sistem: " . $e->getMessage();
        }

        // 3. LOGIKA FINAL
        if (!empty($aiReply)) {
            $finalMessage = $aiReply;
        } else {
            // Jika error lagi, tampilkan detailnya agar mudah diperbaiki
            $finalMessage = "⚠️ Masalah Teknis:\n" . $errorDetail;
        }

        // 4. Simpan Jawaban
        Chat::create([
            'user_id' => Auth::id(),
            'message' => $finalMessage,
            'sender' => 'ai',
        ]);

        return redirect()->route('chat.index');
    }
}