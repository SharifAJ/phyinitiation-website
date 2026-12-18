# Initiation of Physics

A Laravel learning website for senior-secondary physics students, based on the supplied screen designs.

## Run locally

Requirements: PHP 8.3+ with OpenSSL, cURL, Fileinfo, Mbstring and SQLite PDO extensions, Composer, and Node.js/npm if you want to build frontend assets.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000`. SQLite is the local default. The seeded content includes four detailed study notes, four lesson guides, three timed quizzes with 20 questions and explanations, three blog articles and nine original physics diagrams.

## Features

- Public home, about, notes, recorded-class guides, gallery, blog and contact pages.
- Student registration with learning level, login and private quiz history.
- Timed quizzes scored on the server, with saved responses and answer explanations.
- Notes are readable without an account; PDF downloads require a student login.
- Admin pages for creating and removing notes, classes, quizzes, questions, blog posts and gallery images; admins can review enquiries and manage student accounts.
- Configurable academy and teacher details via the `ACADEMY_*`, `TEACHER_*`, `CONTACT_*`, `CLASS_TIMES` and `GOOGLE_MAPS_URL` environment variables.

To grant admin access, first register the account, then run `php artisan admin:promote name@example.com` and confirm the prompt. Never add a default admin password to source control.

## Deploy from GitHub to Railway

1. In Railway, create a project from the GitHub repository and deploy the Laravel service using the included `Dockerfile`.
2. Add a PostgreSQL service to the project. Set these variables on the Laravel service, referencing the database service named `initiation-of-physics-db` (replace that name if Railway assigned another one):

   ```text
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-public-domain
   APP_KEY=<generate with php artisan key:generate --show; keep it private>
   DB_CONNECTION=pgsql
   DB_HOST=${{initiation-of-physics-db.PGHOST}}
   DB_PORT=${{initiation-of-physics-db.PGPORT}}
   DB_DATABASE=${{initiation-of-physics-db.PGDATABASE}}
   DB_USERNAME=${{initiation-of-physics-db.PGUSER}}
   DB_PASSWORD=${{initiation-of-physics-db.PGPASSWORD}}
   ```

   Use Railway's service-variable reference picker if the database service has a different name. The host must resolve to the PostgreSQL service's `PGHOST`, not be left empty. The container runs migrations on startup.
3. Generate a public domain for the Laravel service and set `APP_URL` to that HTTPS address. Add the academy and teacher environment values before publishing; do not invent teacher credentials, contact details, class times, or a map location.
4. On the first deployment, open the Laravel service shell and run:

   ```sh
   php artisan db:seed --class=PhysicsContentSeeder
   ```

   Register the intended administrator account on the website, then use the service shell to run `php artisan admin:promote name@example.com` and confirm the prompt.
5. Add a Railway volume mounted at `/var/www/html/storage/app` if admins will upload PDFs, article covers or gallery images. Without persistent storage, uploaded files can be lost when the service is replaced. YouTube lesson recordings are managed by adding their URLs from the admin panel.

Keep `.env`, `APP_KEY`, database credentials and uploaded files out of GitHub. Do not use the example contact details as real contact information. Add the academy's approved teacher profile, contact information and recording links before calling the site fully ready for public launch.

## Render

The repository also retains its Render Blueprint and Docker configuration. Review the selected database and web-service plans and pricing before deploying there.
