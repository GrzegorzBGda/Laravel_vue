# Toedoe List

Portfolio demo of a task app: a Vue 3 SPA in front of a versioned Laravel REST API.

The interface is a small task list (add, edit, complete, delete, hide finished items). The backend shows the same resource in two generations: a public CRUD API, then an authenticated API where each user only sees and changes their own tasks.

## Stack

| Layer | Tools |
| --- | --- |
| API | PHP 8.3, Laravel 13, Sanctum, Eloquent, Form Requests, API Resources, Policies |
| SPA | Vue 3, Vite, Vue Router, Pinia, Axios |
| Data | MySQL |
| Tests | PHPUnit feature tests on in-memory SQLite |

## What it shows

- REST resource design with explicit API versioning (`/api/v1`, `/api/v2`)
- Validation in Form Requests and consistent JSON via `TaskResource`
- Two auth styles with Sanctum: cookie sessions for the SPA, personal access tokens for other clients
- Authorization with a policy (a user cannot read, update, complete, or delete someone else's task)
- Route guards on the client and a Pinia auth store
- Feature tests for the public API, the protected API, ownership, and token auth

## App

| Route | Access | Purpose |
| --- | --- | --- |
| `/` | public | Landing page |
| `/register`, `/login` | guests | Account |
| `/tasks` | signed in | Task list |
| `/summary` | signed in | Summary placeholder |

The Vue app runs on Vite (default `http://localhost:5173`) and talks to Laravel on `http://localhost:8000`. Login uses a Sanctum CSRF cookie and a session. Task requests go to `VITE_API_PATH` (default `/api/v1`). Set that to `/api/v2` to use the per-user API; the same session cookie satisfies `auth:sanctum`.

## API

### Session (SPA)

| Method | Path | Notes |
| --- | --- | --- |
| `GET` | `/sanctum/csrf-cookie` | CSRF cookie before login or register |
| `POST` | `/auth/register` | Creates the user and starts a session |
| `POST` | `/auth/login` | Session login |
| `POST` | `/auth/logout` | Ends the session. Requires auth |
| `GET` | `/api/user` | Current user. Requires auth |

### Tokens

| Method | Path | Notes |
| --- | --- | --- |
| `POST` | `/api/auth/register` | `201` with `user` and `token` |
| `POST` | `/api/auth/login` | `200` with `user` and `token` |
| `POST` | `/api/auth/logout` | Revokes the current token. `Authorization: Bearer {token}` |

Register body: `name`, `email`, `password`, `password_confirmation` (minimum 8 characters). Invalid input returns `422`.

### Tasks

Both versions expose the same routes. Responses use `TaskResource`: `id`, `name`, `is_completed`, `updated_at`.

| Method | Path | Body |
| --- | --- | --- |
| `GET` | `/api/v1/tasks` or `/api/v2/tasks` | |
| `POST` | `.../tasks` | `name` |
| `GET` | `.../tasks/{task}` | |
| `PUT`/`PATCH` | `.../tasks/{task}` | `name` |
| `PATCH` | `.../tasks/{task}/complete` | `is_completed` |
| `DELETE` | `.../tasks/{task}` | `204` |

**v1** is public. Any client can list and change every task.

**v2** requires Sanctum (`session` or `Bearer` token). The index and create actions are limited to the signed-in user. View, update, complete, and delete are checked in `TaskPolicy` and return `403` for another user's task. Missing tasks return `404`.

```http
POST /api/v2/tasks
Authorization: Bearer {token}
Content-Type: application/json

{ "name": "Write the README" }
```

## Run locally

Requirements: PHP 8.3+, Composer, Node.js `^22.18` or `>=24.12`, and MySQL.

The app uses MySQL. PHPUnit overrides that and runs against SQLite in memory, so `php artisan test` does not touch the MySQL database.

**API** (repository root):

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database named `laravel` (user `root`, empty password on a local XAMPP install), then:

```bash
php artisan migrate --seed
php artisan serve
```

`php artisan serve` listens on `http://localhost:8000`. Seeding creates 5 users with 10 tasks each. Every seeded password is `password`. Emails are random; list them with:

```bash
php artisan tinker --execute="echo App\Models\User::pluck('email')->join(PHP_EOL);"
```

You can also register a new account in the SPA.

**SPA:**

```bash
cd frontend
npm install
npm run dev
```

Open the Vite URL (usually `http://localhost:5173`). `frontend/vite.config.js` reads `VITE_*` from the Laravel `.env`.

Useful values in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=

APP_URL=http://localhost:8000
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:5173,127.0.0.1,127.0.0.1:5173
VITE_BASE_URL=http://localhost:8000
VITE_API_PATH=/api/v1
```

## Tests

```bash
php artisan test
```

`phpunit.xml` sets `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`. Coverage includes v1 CRUD, v2 CRUD, cross-user `403` responses, and token login, register, and logout.

## Layout

```text
app/Http/Controllers/Api/V1   public task API
app/Http/Controllers/Api/V2   authenticated, owner-scoped task API
app/Http/Controllers/Api/Auth token login, register, logout
app/Http/Controllers/Auth     session login, register, logout
app/Http/Requests             validation
app/Http/Resources            TaskResource
app/Policies/TaskPolicy.php   ownership checks
routes/api.php                version and auth prefixes
frontend/src                  Vue pages, Pinia stores, Axios clients
tests/Feature/Api             PHPUnit feature tests
```

## License

MIT.
