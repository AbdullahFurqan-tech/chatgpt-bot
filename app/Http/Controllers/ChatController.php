<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\OpenAIService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ChatController extends Controller
{
    protected $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    /**
     * Display the chat interface.
     */
    public function index(): View
    {
        $conversations = auth()->user()->conversations()->with('messages')->get();
        return view('chat.index', compact('conversations'));
    }

    /**
     * Display a specific conversation.
     */
    public function show(Conversation $conversation): View
    {
        // Ensure user owns the conversation
        if ($conversation->user_id !== auth()->id()) {
            abort(403);
        }

        $conversation->load('messages');
        $conversations = auth()->user()->conversations()->with('messages')->get();
        
        return view('chat.show', compact('conversation', 'conversations'));
    }

    /**
     * Create a new conversation.
     */
    public function store(): JsonResponse
    {
        $conversation = Conversation::create([
            'user_id' => auth()->id(),
            'title' => 'New Conversation',
        ]);

        return response()->json([
            'success' => true,
            'conversation' => $conversation,
            'redirect_url' => route('chat.show', $conversation)
        ]);
    }

    /**
     * Send a message and get ChatGPT response.
     */
    public function sendMessage(Request $request, Conversation $conversation): JsonResponse
    {
        // Ensure user owns the conversation
        if ($conversation->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'message' => 'required|string|max:2000'
        ]);

        // Check if OpenAI is configured
        if (!$this->openAIService->isConfigured()) {
            return response()->json([
                'error' => 'OpenAI API is not configured. Please set your API key in the environment variables.'
            ], 500);
        }

        $userMessage = $request->input('message');

        try {
            // Save user message
            $userMessageRecord = Message::create([
                'conversation_id' => $conversation->id,
                'role' => 'user',
                'content' => $userMessage,
            ]);

            // Get conversation history for context
            $conversationHistory = $conversation->messages()
                ->where('id', '<', $userMessageRecord->id)
                ->get()
                ->map(function ($message) {
                    return [
                        'role' => $message->role,
                        'content' => $message->content
                    ];
                })
                ->toArray();

            // Get ChatGPT response
            $aiResponse = $this->openAIService->chat($userMessage, $conversationHistory);

            if ($aiResponse['success']) {
                // Save assistant message
                $assistantMessage = Message::create([
                    'conversation_id' => $conversation->id,
                    'role' => 'assistant',
                    'content' => $aiResponse['message'],
                    'metadata' => $aiResponse['usage'] ?? null,
                ]);

                // Update conversation title if it's the first message
                if ($conversation->title === 'New Conversation') {
                    $conversation->update([
                        'title' => $conversation->generateTitle()
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'user_message' => $userMessageRecord,
                    'assistant_message' => $assistantMessage,
                    'conversation_title' => $conversation->title
                ]);
            } else {
                return response()->json([
                    'error' => $aiResponse['error']
                ], 500);
            }

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred while processing your message.'
            ], 500);
        }
    }

    /**
     * Delete a conversation.
     */
    public function destroy(Conversation $conversation): JsonResponse
    {
        // Ensure user owns the conversation
        if ($conversation->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $conversation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Conversation deleted successfully.'
        ]);
    }
}
