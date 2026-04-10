<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    
    public function index()
    {
        return view('pages.ai.chat');
    }

    
public function chat(Request $request)
{
    try {

        set_time_limit(300);

        $response = Http::timeout(300)->post('http://127.0.0.1:11434/api/generate', [
            "model" => "llama3:latest",
            "prompt" => $request->message,
            "stream" => false,
        ]);

        if(!$response->successful()){
            return response()->json([
                'response' => 'Ollama tidak merespon'
            ]);
        }

        $data = $response->json();

        return response()->json([
            'response' => $data['response'] ?? 'AI tidak menjawab'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'response' => $e->getMessage()
        ]);
    }
}
}