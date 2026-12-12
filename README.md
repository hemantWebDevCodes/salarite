# Salarite

Salarite is a Laravel 11 application for candidate profile management and an employer dashboard, built with Blade, Bootstrap, jQuery and Vite.

## Documentation

- [Complete codebase and folder structure](docs/CODEBASE-AND-FOLDER-STRUCTURE.md)
- [Manager-friendly complete project and UI guide](docs/MANAGER-PROJECT-GUIDE.md)
- [Employer implementation documentation](docs/SALARITE-EMPLOYER-PROJECT-DOCUMENTATION.md)

## Local setup

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
```

Use `npm run build` for a production frontend build.
