# ChatGPT Bot - Setup Instructions

## ⚠️ IMPORTANT: Before You Start

**You MUST have an OpenAI API key to use this application!**

1. Go to [https://platform.openai.com/](https://platform.openai.com/)
2. Create an account or sign in
3. Navigate to API keys section
4. Create a new API key
5. Copy the key and add it to your `.env` file

## Quick Start

1. **Install Dependencies**
```bash
composer install
npm install
```

2. **Set up Environment**
```bash
php artisan key:generate
```

3. **Add your OpenAI API key to `.env`:**
```env
OPENAI_API_KEY=your_actual_api_key_here
```

4. **Set up Database**
```bash
php artisan migrate
```

5. **Build Assets**
```bash
npm run build
```

6. **Start the Server**
```bash
php artisan serve
```

7. **Visit** `http://localhost:8000`

## File Structure Overview

```
chatgpt/
├── app/
│   ├── Http/Controllers/
│   │   └── ChatController.php          # Main chat functionality
│   ├── Models/
│   │   ├── User.php                    # User model with conversations
│   │   ├── Conversation.php            # Conversation model
│   │   └── Message.php                 # Message model
│   └── Services/
│       └── OpenAIService.php           # OpenAI API integration
├── database/
│   └── migrations/                     # Database schema
├── resources/
│   └── views/
│       └── chat/                       # Chat interface views
├── routes/
│   └── web.php                         # Application routes
└── config/
    └── services.php                    # OpenAI configuration
```

## Key Features Implemented

✅ **Complete Authentication System**
- User registration and login (Laravel Breeze)
- Password reset functionality
- Secure session management

✅ **ChatGPT Integration**
- OpenAI GPT-3.5-turbo integration
- Conversation context preservation
- Token usage tracking
- Error handling for API failures

✅ **Conversation Management**
- Create new conversations
- Save and load chat history
- Delete conversations
- Auto-generate conversation titles

✅ **Modern UI/UX**
- Responsive design with Tailwind CSS
- Real-time messaging interface
- Mobile-friendly layout
- Loading indicators and error states

✅ **Security Features**
- CSRF protection
- User authorization (users can only access their own chats)
- Input validation and sanitization
- Secure password hashing

## Database Schema

The application uses three main tables:

1. **users** - User accounts (from Laravel Breeze)
2. **conversations** - Chat conversations linked to users
3. **messages** - Individual messages in conversations with role (user/assistant)

## API Integration Details

The `OpenAIService` class handles all OpenAI API interactions:
- Supports conversation history for context
- Configurable system messages
- Token usage tracking
- Comprehensive error handling

## Customization Options

### Change AI Model
In `app/Services/OpenAIService.php`, modify:
```php
'model' => 'gpt-4', // Change from gpt-3.5-turbo
```

### Adjust AI Settings
```php
'max_tokens' => 2000,    // Increase response length
'temperature' => 0.9,    // More creative responses
```

### Modify System Message
```php
$messages[] = [
    'role' => 'system',
    'content' => 'Your custom system message here'
];
```

## Troubleshooting

### OpenAI API Issues
- Ensure API key is correct and active
- Check your OpenAI account has sufficient credits
- Verify API key permissions

### Database Issues
- Run `php artisan migrate:fresh` to reset database
- Check file permissions for SQLite database

### Asset Issues
- Run `npm run build` to rebuild CSS/JS
- Clear browser cache
- Check for JavaScript console errors

## Production Deployment

Before deploying to production:

1. Set `APP_DEBUG=false` in `.env`
2. Run `php artisan config:cache`
3. Run `php artisan route:cache`
4. Run `php artisan view:cache`
5. Set up proper database (MySQL/PostgreSQL)
6. Configure web server (Apache/Nginx)
7. Set up SSL certificate
8. Configure environment variables securely

## Support

If you encounter any issues:

1. Check this setup file first
2. Review the main README.md
3. Check Laravel documentation
4. Verify OpenAI API documentation

## What's Working

✅ User registration and authentication
✅ Chat interface with real-time messaging
✅ Conversation creation and management
✅ OpenAI API integration with context
✅ Token usage display
✅ Responsive design
✅ Error handling
✅ Database relationships
✅ AJAX-powered interactions

## Next Steps After Setup

1. Register a user account
2. Add your OpenAI API key to `.env`
3. Start a new conversation
4. Begin chatting with the AI!

The application is fully functional and ready to use once you add your OpenAI API key.
