@extends('chat.layout')

@section('content')
<div class="flex-1 flex flex-col bg-white">
    <!-- Chat Header -->
    <div class="border-b border-gray-200 p-4">
        <h2 class="text-lg font-semibold text-gray-800" id="conversation-title">{{ $conversation->title }}</h2>
        <p class="text-sm text-gray-500">Conversation started {{ $conversation->created_at->diffForHumans() }}</p>
    </div>

    <!-- Messages Container -->
    <div class="flex-1 overflow-y-auto p-4" id="messages-container">
        @if($conversation->messages->count() > 0)
            @foreach($conversation->messages as $message)
                <div class="mb-6 message-item" data-message-id="{{ $message->id }}">
                    @if($message->role === 'user')
                        <!-- User Message -->
                        <div class="flex justify-end">
                            <div class="max-w-3xl bg-blue-600 text-white rounded-lg p-4">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-1">
                                        <p class="whitespace-pre-wrap">{{ $message->content }}</p>
                                    </div>
                                    <div class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-sm font-medium">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                    </div>
                                </div>
                                <p class="text-xs text-blue-200 mt-2">{{ $message->created_at->format('M j, Y g:i A') }}</p>
                            </div>
                        </div>
                    @else
                        <!-- Assistant Message -->
                        <div class="flex justify-start">
                            <div class="max-w-3xl bg-gray-100 rounded-lg p-4">
                                <div class="flex items-start space-x-3">
                                    <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <div class="prose prose-sm max-w-none">
                                            {!! nl2br(e($message->content)) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <p class="text-xs text-gray-500">{{ $message->created_at->format('M j, Y g:i A') }}</p>
                                    @if($message->metadata && isset($message->metadata['total_tokens']))
                                        <p class="text-xs text-gray-400">{{ $message->metadata['total_tokens'] }} tokens</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        @else
            <!-- Empty State -->
            <div class="flex-1 flex items-center justify-center">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Start the conversation</h3>
                    <p class="text-gray-500">Send a message to begin chatting with AI</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Message Input -->
    <div class="border-t border-gray-200 p-4">
        <form id="chat-form" class="flex space-x-3">
            <div class="flex-1 relative">
                <textarea 
                    id="message-input" 
                    name="message" 
                    rows="1" 
                    placeholder="Type your message here..." 
                    class="w-full resize-none border border-gray-300 rounded-lg p-3 pr-12 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    maxlength="2000"
                    required></textarea>
                <div class="absolute right-3 bottom-3 text-xs text-gray-400">
                    <span id="char-count">0</span>/2000
                </div>
            </div>
            <button 
                type="submit" 
                id="send-btn"
                class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                Send
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const conversationId = {{ $conversation->id }};
    const messagesContainer = document.getElementById('messages-container');
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');
    const sendBtn = document.getElementById('send-btn');
    const charCount = document.getElementById('char-count');
    const conversationTitle = document.getElementById('conversation-title');

    // Auto-resize textarea
    messageInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
        
        // Update character count
        charCount.textContent = this.value.length;
        
        // Enable/disable send button
        sendBtn.disabled = this.value.trim().length === 0;
    });

    // Handle Enter key (send message) and Shift+Enter (new line)
    messageInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            chatForm.dispatchEvent(new Event('submit'));
        }
    });

    // Handle form submission
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        if (!message) return;

        // Disable form
        sendBtn.disabled = true;
        messageInput.disabled = true;
        
        // Show loading
        showLoading();
        
        // Add user message to UI immediately
        addMessageToUI('user', message, new Date());
        
        // Clear input
        messageInput.value = '';
        charCount.textContent = '0';
        messageInput.style.height = 'auto';
        
        // Scroll to bottom
        scrollToBottom();
        
        // Send to server
        fetch(`/chat/${conversationId}/message`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            
            if (data.success) {
                // Add assistant response to UI
                addMessageToUI('assistant', data.assistant_message.content, new Date(data.assistant_message.created_at), data.assistant_message.metadata);
                
                // Update conversation title if changed
                if (data.conversation_title && data.conversation_title !== conversationTitle.textContent) {
                    conversationTitle.textContent = data.conversation_title;
                    
                    // Update sidebar conversation title
                    const sidebarItem = document.querySelector(`a[href*="/chat/${conversationId}"] .text-sm`);
                    if (sidebarItem) {
                        sidebarItem.textContent = data.conversation_title;
                    }
                }
            } else {
                // Show error message
                addErrorMessage(data.error || 'An error occurred while sending your message.');
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error sending message:', error);
            addErrorMessage('Network error. Please check your connection and try again.');
        })
        .finally(() => {
            // Re-enable form
            sendBtn.disabled = false;
            messageInput.disabled = false;
            messageInput.focus();
        });
    });

    // Add message to UI
    function addMessageToUI(role, content, timestamp, metadata = null) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'mb-6 message-item';
        
        const timeStr = new Date(timestamp).toLocaleString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });
        
        if (role === 'user') {
            messageDiv.innerHTML = `
                <div class="flex justify-end">
                    <div class="max-w-3xl bg-blue-600 text-white rounded-lg p-4">
                        <div class="flex items-start space-x-3">
                            <div class="flex-1">
                                <p class="whitespace-pre-wrap">${escapeHtml(content)}</p>
                            </div>
                            <div class="w-8 h-8 bg-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-sm font-medium">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                        </div>
                        <p class="text-xs text-blue-200 mt-2">${timeStr}</p>
                    </div>
                </div>
            `;
        } else {
            const tokensInfo = metadata && metadata.total_tokens ? 
                `<p class="text-xs text-gray-400">${metadata.total_tokens} tokens</p>` : '';
            
            messageDiv.innerHTML = `
                <div class="flex justify-start">
                    <div class="max-w-3xl bg-gray-100 rounded-lg p-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <div class="prose prose-sm max-w-none">
                                    ${content.replace(/\n/g, '<br>')}
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <p class="text-xs text-gray-500">${timeStr}</p>
                            ${tokensInfo}
                        </div>
                    </div>
                </div>
            `;
        }
        
        messagesContainer.appendChild(messageDiv);
        scrollToBottom();
    }

    // Add error message
    function addErrorMessage(error) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'mb-6 message-item';
        messageDiv.innerHTML = `
            <div class="flex justify-start">
                <div class="max-w-3xl bg-red-100 border border-red-200 rounded-lg p-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-red-800">${escapeHtml(error)}</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        messagesContainer.appendChild(messageDiv);
        scrollToBottom();
    }

    // Scroll to bottom of messages
    function scrollToBottom() {
        setTimeout(() => {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }, 100);
    }

    // Escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Initial setup
    document.addEventListener('DOMContentLoaded', function() {
        messageInput.focus();
        scrollToBottom();
        
        // Check for initial message from category selection
        const initialMessage = sessionStorage.getItem('initial_message');
        if (initialMessage && {{ $conversation->messages->count() }} === 0) {
            messageInput.value = initialMessage;
            charCount.textContent = initialMessage.length;
            sendBtn.disabled = false;
            sessionStorage.removeItem('initial_message');
            
            // Auto-send the message after a short delay
            setTimeout(() => {
                chatForm.dispatchEvent(new Event('submit'));
            }, 500);
        }
    });

    // Auto-scroll to bottom on load
    scrollToBottom();
</script>
@endpush
@endsection
