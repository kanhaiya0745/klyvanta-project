# Klyvanta Solution website (Laravel)

## Requirements
PHP 8.2+, Composer, Node.js/npm, and SQLite PDO.

## Windows setup
`cd C:\wamp64\www\klyvanta-project-laravel`
`copy .env.example .env`
`C:\wamp64\bin\php\php8.2.36\php.exe C:\wamp64\bin\php\php8.2.36\composer.phar install`
`C:\wamp64\bin\php\php8.2.36\php.exe artisan key:generate`
`npm install`
`npm run build`
`C:\wamp64\bin\php\php8.2.36\php.exe artisan migrate`
`C:\wamp64\bin\php\php8.2.36\php.exe artisan serve`

Open http://127.0.0.1:8000. Run checks with `C:\wamp64\bin\php\php8.2.36\php.exe artisan test`.

## Placeholders to replace
- Phone and WhatsApp number: `config/site.php` keys `phone`, `phone_digits`, `whatsapp` (WhatsApp is country code plus digits only).
- Email, address, working hours and social URLs: `config/site.php`.
- Social URLs currently use `#`; set real profile links.
- Company name and tagline: `config/site.php`.
- Directors, project portfolio, stats and testimonial names/quotes: page views in `resources/views/pages/about.blade.php`, `projects.blade.php` and `home.blade.php`; update sample content before launch.
- Contact recipient uses `config('site.email')`; email delivery is logged with `MAIL_MAILER=log`.
