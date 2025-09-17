<?php

namespace App\Services;

use OpenAI;
use Illuminate\Support\Facades\Log;

class OpenAIService
{
    protected $client;

    public function __construct()
    {
        $this->client = OpenAI::client(config('services.openai.api_key'));
    }

    /**
     * Send a message to ChatGPT and get response
     *
     * @param string $message
     * @param array $conversationHistory
     * @return array
     */
    public function chat(string $message, array $conversationHistory = []): array
    {
        try {
            // Prepare messages for the API
            $messages = [];
            
            // Add system message
            $messages[] = [
                'role' => 'system',
                'content' => 'Please Ask a question! '
            ];
            
            // Add conversation history
            foreach ($conversationHistory as $historyMessage) {
                $messages[] = [
                    'role' => $historyMessage['role'],
                    'content' => $historyMessage['content']
                ];
            }
            
            // Add current user message
            $messages[] = [
                'role' => 'user',
                'content' => $message
            ];

            $response = $this->client->chat()->create([
                'model' => 'gpt-4o-mini',
                'messages' => $messages,
                'max_tokens' => 1000,
                'temperature' => 0.7,
            ]);

            return [
                'success' => true,
                'message' => $response->choices[0]->message->content,
                'usage' => [
                    'prompt_tokens' => $response->usage->promptTokens,
                    'completion_tokens' => $response->usage->completionTokens,
                    'total_tokens' => $response->usage->totalTokens,
                ]
            ];

        } catch (\Exception $e) {
            Log::error('OpenAI API Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Sorry, I encountered an error while processing your request. Please try again.',
                'debug_error' => $e->getMessage()
            ];
        }
    }

    /**
     * Check if the OpenAI API is properly configured
     *
     * @return bool
     */
    public function isConfigured(): bool
    {
        return !empty(config('services.openai.api_key'));
    }
}
