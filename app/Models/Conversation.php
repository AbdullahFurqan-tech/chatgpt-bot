<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'user_id',
        'title',
    ];

    /**
     * Get the user that owns the conversation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the messages for the conversation.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    /**
     * Get the latest message for the conversation.
     */
    public function latestMessage()
    {
        return $this->messages()->latest()->first();
    }

    /**
     * Generate a title for the conversation based on the first message.
     */
    public function generateTitle(): string
    {
        $firstUserMessage = $this->messages()->where('role', 'user')->first();
        
        if ($firstUserMessage) {
            $title = substr($firstUserMessage->content, 0, 50);
            return strlen($firstUserMessage->content) > 50 ? $title . '...' : $title;
        }
        
        return 'New Conversation';
    }
}
