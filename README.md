# Initiation of Physics

A Laravel learning site for clear physics explanations, student accounts, practice quizzes and class enquiries.

Physics Initiation website for a client project, built with Laravel and PHP.

## Run locally

Requirements: PHP 8.3+ with the OpenSSL, cURL, Fileinfo, Mbstring and SQLite PDO extensions, plus Composer.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Open `http://127.0.0.1:8000`. The app uses SQLite by default.

## What is included

- Responsive home, about, notes, classes, gallery, blog and contact pages.
- Student registration, login and a private learning dashboard.
- A timed, five-question foundations quiz with saved scores and answer explanations.
- A contact form that stores enquiries in the database.

The notes, classes and gallery currently use starter copy. Add the approved course materials, schedules, images and contact details before publishing those sections as final content.

## Deploy to Render

The repository includes a Dockerfile and `render.yaml` Blueprint. The Blueprint creates a web service and a PostgreSQL database; the database uses Render's `basic-256mb` plan, which may incur a charge. Review the plan and pricing in Render before creating the services.

1. Push this project to a GitHub repository.
2. In Render, choose **New > Blueprint**, connect the GitHub repository and apply `render.yaml`.
3. Set the generated web service's `APP_URL` to its public `https://...onrender.com` address.
4. Wait for the Docker build and health check at `/up` to complete.

Render account authorization and the GitHub repository connection are completed in your own accounts. Keep `.env` and production secrets out of GitHub; Render generates `APP_KEY` and injects the database credentials.
