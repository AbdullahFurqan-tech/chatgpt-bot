# ChatGPT Bot - Laravel Application

A modern, responsive ChatGPT bot built with PHP/Laravel, featuring user authentication, conversation management, and a beautiful Tailwind CSS interface.

## Features

- 🤖 **ChatGPT Integration**: Powered by OpenAI's GPT-3.5-turbo model
- 🔐 **User Authentication**: Secure login/registration with Laravel Breeze
- 💬 **Conversation Management**: Save, load, and manage chat conversations
- 🎨 **Modern UI**: Beautiful, responsive interface built with Tailwind CSS
- 📱 **Mobile Friendly**: Fully responsive design that works on all devices
- ⚡ **Real-time Chat**: AJAX-powered messaging for smooth user experience
- 📊 **Token Usage Tracking**: Monitor API usage with token count display
- 🗑️ **Conversation Control**: Create and delete conversations
- 🔍 **Message History**: Maintain conversation context across messages

## Installation

### Prerequisites

- PHP 8.1+
- Composer
- Node.js & NPM
- SQLite (default) or MySQL/PostgreSQL
- OpenAI API Key

### Step 1: Setup Dependencies

```bash
composer install
npm install
```

### Step 2: Environment Configuration

1. Copy the environment file:
```bash
copy .env.example .env  # Windows
cp .env.example .env    # Linux/Mac
```

2. Generate application key:
```bash
php artisan key:generate
```

3. Configure your OpenAI API key in `.env`:
```env
OPENAI_API_KEY=your_openai_api_key_here
OPENAI_ORGANIZATION=your_organization_id_optional
```

### Step 3: Database Setup

Run the migrations:
```bash
php artisan migrate
```

### Step 4: Build Assets

```bash
npm run build
```

### Step 5: Start the Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Usage

### Getting Started

1. **Register an Account**: Create a new account or login with existing credentials
2. **Start Chatting**: Click "New Chat" or "Start New Conversation" to begin
3. **Send Messages**: Type your message and press Enter or click Send
4. **Manage Conversations**: View all conversations in the sidebar, delete unwanted ones

### OpenAI API Setup

1. Sign up for an OpenAI account at [https://platform.openai.com/](https://platform.openai.com/)
2. Generate an API key from your dashboard
3. Add the key to your `.env` file
4. Optionally add your organization ID if you have one

## Architecture

### Backend (Laravel)
- **Controllers**: Handle HTTP requests and responses
- **Models**: Eloquent models for Users, Conversations, and Messages
- **Services**: OpenAI service for API integration
- **Migrations**: Database schema management
- **Authentication**: Laravel Breeze for user management

### Frontend
- **Tailwind CSS**: Utility-first CSS framework
- **Vanilla JavaScript**: For dynamic interactions
- **Blade Templates**: Server-side templating
- **AJAX**: For seamless message sending

### Database Schema
```sql
users
├── id
├── name
├── email
├── password
└── timestamps

conversations
├── id
├── user_id (foreign key)
├── title
└── timestamps

messages
├── id
├── conversation_id (foreign key)
├── role (user/assistant)
├── content (text)
├── metadata (json)
└── timestamps
```

## Security Features

- **CSRF Protection**: All forms protected with CSRF tokens
- **User Authorization**: Conversations are user-specific
- **Input Validation**: All user inputs are validated and sanitized
- **Password Hashing**: Secure password storage with bcrypt
- **Environment Variables**: Sensitive data stored in environment files

## Customization

### Modifying AI Behavior
Edit `app/Services/OpenAIService.php` to:
- Change the system message
- Adjust temperature and max_tokens
- Switch to different OpenAI models
- Modify conversation context handling

### UI Customization
- Tailwind CSS classes can be modified in blade templates
- Custom styles can be added to `resources/css/app.css`
- JavaScript behavior can be customized in the view files

## Troubleshooting

### Common Issues

1. **OpenAI API Errors**
   - Verify your API key is correct
   - Check your OpenAI account has credits
   - Ensure your API key has proper permissions

2. **Database Issues**
   - Run `php artisan migrate:fresh` to reset database
   - Check database connection settings in `.env`

3. **Asset Issues**
   - Run `npm run build` to rebuild assets
   - Clear browser cache

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

**Note**: Remember to set up your OpenAI API key to enable chat functionality. Without it, the application will show an appropriate error message.
