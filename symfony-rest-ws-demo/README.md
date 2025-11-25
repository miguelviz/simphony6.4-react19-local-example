# Symfony REST WS Demo

This is the backend for the OTP Demo application, built with Symfony 6.4.

## Requirements

- PHP 8.2 or higher
- Composer
- Symfony CLI (optional, but recommended)

## Installation

1. Navigate to the project directory:
   ```bash
   cd symfony-rest-ws-demo
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Configure the environment:
   - Copy `.env` to `.env.local` and adjust database settings if necessary.
   - Run migrations if applicable:
     ```bash
     php bin/console doctrine:migrations:migrate
     ```

## Running the Server

You can use the Symfony CLI or the built-in PHP server.

### Using Symfony CLI
```bash
symfony server:start
```

### Using PHP Built-in Server
```bash
php -S localhost:8000 -t public
```

## API Endpoints

- `POST /api/login/request-otp`: Request an OTP for a given email.
- `POST /api/login/verify-otp`: Verify the OTP and create a session.
- `GET /api/me`: Get the current authenticated user's profile.
- `GET /api/health`: Check the API health status.

## Serving the Frontend

The backend is configured to serve the React frontend for any non-API routes.
- The React build artifacts are located in `public/`.
- `src/Controller/SpaController.php` handles serving the `app.html` entry point.
- Ensure you have built the frontend and copied the assets to `public/` (or use the provided setup).
