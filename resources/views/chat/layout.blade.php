<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - ChatGPT Bot</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-900 text-white flex flex-col">
            <!-- Header -->
            <div class="p-4 border-b border-gray-700">
                <div class="flex items-center justify-between">
                    <h1 class="text-lg font-semibold">ChatGPT Bot</h1>
                    <button id="new-chat-btn" class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-sm">
                        New Chat
                    </button>
                </div>
            </div>

            <!-- Conversations List -->
            <div class="flex-1 overflow-y-auto">
                <div id="conversations-list" class="p-2 space-y-1">
                    @if(isset($conversations) && $conversations->count() > 0)
                        @foreach($conversations as $conv)
                            <a href="{{ route('chat.show', $conv) }}" 
                               class="conversation-item flex items-center justify-between p-3 rounded hover:bg-gray-700 transition-colors {{ isset($conversation) && $conversation->id === $conv->id ? 'bg-gray-700' : '' }}">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-200 truncate">
                                        {{ $conv->title ?: 'New Conversation' }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ $conv->updated_at->diffForHumans() }}
                                    </p>
                                </div>
                                <button class="delete-conversation-btn text-gray-400 hover:text-red-400 ml-2" 
                                        data-conversation-id="{{ $conv->id }}"
                                        onclick="event.preventDefault(); deleteConversation({{ $conv->id }})">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </a>
                        @endforeach
                    @else
                        <div class="p-4 text-center text-gray-400">
                            <p class="text-sm">No conversations yet</p>
                            <p class="text-xs">Start a new chat to begin</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- User Menu -->
            <div class="p-4 border-t border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-sm font-medium">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-200 truncate">{{ auth()->user()->name }}</p>
                        </div>
                    </div>
                    <div class="relative">
                        <button class="text-gray-400 hover:text-gray-200" onclick="toggleUserMenu()">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                            </svg>
                        </button>
                        <div id="user-menu" class="hidden absolute bottom-full right-0 mb-1 w-48 bg-white rounded-md shadow-lg py-1">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Chat Area -->
        <div class="flex-1 flex flex-col">
            @yield('content')
        </div>
    </div>

    <!-- Loading Indicator -->
    <div id="loading-indicator" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
            <span class="text-gray-700">AI is thinking...</span>
        </div>
    </div>

    <script>
        // CSRF Token Setup
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Toggle user menu
        function toggleUserMenu() {
            const menu = document.getElementById('user-menu');
            menu.classList.toggle('hidden');
        }

        // Close user menu when clicking outside
        document.addEventListener('click', function(e) {
            const menu = document.getElementById('user-menu');
            const button = e.target.closest('button');
            if (!button || !button.onclick) {
                menu.classList.add('hidden');
            }
        });

        // New chat functionality
        document.getElementById('new-chat-btn').addEventListener('click', function() {
            fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect_url;
                }
            })
            .catch(error => {
                console.error('Error creating new chat:', error);
                alert('Failed to create new chat. Please try again.');
            });
        });

        // Delete conversation functionality
        function deleteConversation(conversationId) {
            if (confirm('Are you sure you want to delete this conversation?')) {
                fetch(`/chat/${conversationId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Check if we're currently viewing the deleted conversation
                        const currentUrl = window.location.pathname;
                        if (currentUrl.includes(`/chat/${conversationId}`)) {
                            window.location.href = '/chat';
                        } else {
                            location.reload();
                        }
                    }
                })
                .catch(error => {
                    console.error('Error deleting conversation:', error);
                    alert('Failed to delete conversation. Please try again.');
                });
            }
        }

        // Show/hide loading indicator
        function showLoading() {
            document.getElementById('loading-indicator').classList.remove('hidden');
        }

        function hideLoading() {
            document.getElementById('loading-indicator').classList.add('hidden');
        }
    </script>
    
    @stack('scripts')
</body>
</html>
