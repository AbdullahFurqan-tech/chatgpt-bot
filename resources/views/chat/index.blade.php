@extends('chat.layout')

@section('content')
<div class="flex-1 flex flex-col items-center justify-center bg-white">
    <div class="max-w-2xl mx-auto text-center">
        <div class="mb-8">
            <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome to ChatGPT Bot</h1>
            <p class="text-lg text-gray-600">Start a conversation with AI to get answers to your questions</p>
        </div>

        <div class="bg-gray-50 rounded-lg p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">What can I help you with?</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <button class="category-btn bg-white p-4 rounded-lg shadow-sm border hover:shadow-md hover:border-blue-300 transition-all text-left" data-category="writing">
                    <h3 class="font-medium text-gray-800 mb-2">📝 Writing & Content</h3>
                    <p class="text-sm text-gray-600">Get help with writing, editing, and content creation</p>
                </button>
                <button class="category-btn bg-white p-4 rounded-lg shadow-sm border hover:shadow-md hover:border-blue-300 transition-all text-left" data-category="problem-solving">
                    <h3 class="font-medium text-gray-800 mb-2">💡 Problem Solving</h3>
                    <p class="text-sm text-gray-600">Find solutions to complex problems and challenges</p>
                </button>
                <button class="category-btn bg-white p-4 rounded-lg shadow-sm border hover:shadow-md hover:border-blue-300 transition-all text-left" data-category="learning">
                    <h3 class="font-medium text-gray-800 mb-2">🎓 Learning & Education</h3>
                    <p class="text-sm text-gray-600">Get explanations and learn new concepts</p>
                </button>
                <button class="category-btn bg-white p-4 rounded-lg shadow-sm border hover:shadow-md hover:border-blue-300 transition-all text-left" data-category="programming">
                    <h3 class="font-medium text-gray-800 mb-2">💻 Programming</h3>
                    <p class="text-sm text-gray-600">Code help, debugging, and technical guidance</p>
                </button>
            </div>
        </div>

        <div class="space-y-4">
            <button id="start-chat-btn" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                Start New Conversation
            </button>
            
            @if($conversations->count() > 0)
                <p class="text-sm text-gray-500">
                    Or continue one of your existing conversations from the sidebar
                </p>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('start-chat-btn').addEventListener('click', function() {
        document.getElementById('new-chat-btn').click();
    });
    
    // Add click handlers for category buttons
    document.querySelectorAll('.category-btn').forEach(button => {
        button.addEventListener('click', function() {
            const category = this.dataset.category;
            
            // Create a new conversation with a category-specific initial message
            const initialMessages = {
                'writing': 'I need help with writing and content creation. Can you assist me?',
                'problem-solving': 'I have a problem that needs solving. Can you help me think through it?',
                'learning': 'I want to learn something new. Can you help me understand a concept?',
                'programming': 'I need help with programming. Can you provide technical guidance?'
            };
            
            // Create new conversation
            fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken || document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Store the initial message in sessionStorage to use after redirect
                    sessionStorage.setItem('initial_message', initialMessages[category]);
                    window.location.href = data.redirect_url;
                }
            })
            .catch(error => {
                console.error('Error creating new chat:', error);
                alert('Failed to create new chat. Please try again.');
            });
        });
    });
</script>
@endpush
@endsection
