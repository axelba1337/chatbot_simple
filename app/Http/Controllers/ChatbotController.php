<?php

// Controller yang menghubungkan semua service.

namespace App\Http\Controllers;

use App\Models\ChatbotSession;
use App\Models\ChatbotLog;
use App\Services\ChatbotGuard;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatbotController extends Controller
{
    protected $guard;
    protected $gemini;

    // method view di dalam class ChatbotController
    public function index()
    {
        // session token sederhana di sini untuk UI
        $sessionId = session()->getId(); 
        return view('chat', ['sessionId' => $sessionId]);
    }

    public function __construct(ChatbotGuard $guard, GeminiService $gemini)
    {
        $this->guard = $guard;
        $this->gemini = $gemini;
    }

    public function sendMessage(Request $request)
    {
        try {
            // 1. Security Check (Guard)
            $validated = $this->guard->validateRequest($request);
            $sessionToken = $validated['session_token'];
            $userMessage = $validated['message'];

            // 2. Get or Create Session
            $session = ChatbotSession::firstOrCreate(
                ['session_token' => $sessionToken],
                ['metadata' => ['ip' => $request->ip()]]
            );

            // 3. Ambil 10 percakapan terakhir untuk konteks (history)
            $history = $session->logs()
                ->orderBy('created_at', 'asc')
                ->limit(10)
                ->get()
                ->toArray();

            // 4. Call Gemini Service
            $response = $this->gemini->generateContent($userMessage, $history);

            // 5. Simpan Log (Database Transaction untuk integritas data)
            DB::transaction(function () use ($session, $userMessage, $response) {
                // Log User
                $session->logs()->create([
                    'role' => 'user',
                    'message' => $userMessage
                ]);

                // Log Bot
                $session->logs()->create([
                    'role' => 'bot',
                    'message' => $response['text'],
                    'raw_response' => $response['raw']
                ]);
            });

            return response()->json([
                'status' => 'success',
                'data' => [
                    'session_token' => $sessionToken,
                    'reply' => $response['text']
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    // Endpoint untuk melihat history
    public function getHistory(Request $request)
    {
        $request->validate(['session_token' => 'required']);
        
        $session = ChatbotSession::where('session_token', $request->session_token)->firstOrFail();
        
        return response()->json([
            'status' => 'success',
            'data' => $session->logs()->orderBy('created_at', 'asc')->get()
        ]);
    }
}