# Symfony OTP UI

This is the frontend for the OTP Demo application, built with React 19, TypeScript, and Vite.

## Requirements

- Node.js (LTS recommended)
- npm or yarn

## Installation

1. Navigate to the project directory:
   ```bash
   cd symfony-otp-ui
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

## Configuration

Create a `.env` file (or `.env.local`) if you need to override the API URL.
Default: `VITE_API_BASE_URL=http://localhost:8000`

## Running the Development Server

```bash
npm run dev
```

The application will be available at `http://localhost:5173` (or the port shown in the terminal).

## Features

- **Request OTP**: Enter your email to receive a One-Time Password.
- **Verify OTP**: Enter the received OTP to authenticate.
- **Session Management**: Secure session handling with the backend.
