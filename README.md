# FocusForge `

> AI-powered study session manager. Built with Laravel 12, MySQL, Tailwind CSS v4 \& OpenRouter API.

## Features

- Pomodoro Timer with SVG circular countdown \& auto-complete
- Subject management with difficulty levels (Easy / Medium / Hard) \& color coding
- Real-time distraction logger during sessions
- AI Session Debrief powered by LLaMA 3.1 (OpenRouter)
- AI Weekly Planner — generates a Mon-Fri study schedule
- Session history with 7-day bar chart
- Dark theme UI (Tailwind CSS v4)

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12 (PHP 8.2) |
| Database | MySQL |
| Frontend | Blade + Tailwind CSS v4 + Vanilla JS |
| AI | OpenRouter API (meta-llama/llama-3.1-8b-instruct:free) |
| Build | Vite 7 |

## Setup

\\\ash
git clone https://github.com/umarshakir1/FocusForge.git
cd FocusForge
composer install
cp .env.example .env
php artisan key:generate
\\\

Edit \.env\ — set your DB credentials and OpenRouter API key:

\\\
DB_DATABASE=focusforge
DB_USERNAME=root
DB_PASSWORD=

OPENROUTER_API_KEY=your_key_here
OPENROUTER_MODEL=meta-llama/llama-3.1-8b-instruct:free
\\\

\\\ash
php artisan migrate
npm install \&\& npm run build
php artisan serve
\\\

Open http://127.0.0.1:8000

## License

MIT
