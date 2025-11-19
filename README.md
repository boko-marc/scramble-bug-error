# Minimal reproduction for Scramble issue

## Installation

1. Clone the repository
2. Run `composer install`
3. Run `cp .env.example .env`
4. Run `php artisan key:generate`
5. Start server: `php artisan serve`

## Endpoint to reproduce the issue

GET http://127.0.0.1:8000/api/payments
# scramble-bug-error
