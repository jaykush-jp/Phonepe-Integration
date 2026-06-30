<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function send(Request $request, AIService $ai)
    {
        $reply = $ai->chat($request->message);

        return response()->json([
            'reply' => $reply
        ]);
    }
}
