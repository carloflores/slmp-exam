# SLMP Backend Developer Exam

A Laravel 11 REST API built with Docker, featuring authentication via Sanctum, CRUD operations for posts/comments/users, and a data seeder that pulls from [JSONPlaceholder](https://jsonplaceholder.typicode.com).

## Tech Stack

- PHP 8.3 (FPM)
- Laravel 11 + Sanctum
- MySQL 8.0
- Nginx (Alpine)
- Docker & Docker Compose

## Setup & Installation

### Prerequisites

- Docker & Docker Compose installed
- [Bruno API Client](https://www.usebruno.com/) For API Testing

### 1. Clone and start containers

```bash
git clone https://github.com/carloflores/slmp-exam.git
cd slmp-exam
docker compose up -d --build
```

This spins up three containers:

- `laravel_app`: (internal) 
- `laravel_webserver`: `8000:80`
- `laravel_db`: `3307:3306`

### 2. Install dependencies & configure

```bash
docker exec -it laravel_app composer install
docker exec -it laravel_app cp .env.example .env
docker exec -it laravel_app php artisan key:generate
```

### 3. Configure `.env`

The `.env` is already set up for Docker. If starting fresh from `.env.example`, update the DB section:

```dotenv
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret
```

### 4. Run migrations

```bash
docker exec -it laravel_app php artisan migrate
```

### 5. Seed data from JSONPlaceholder

```bash
docker exec -it laravel_app php artisan fetch:placeholder
```

This fetches users, posts, comments, albums, photos, and todos from the JSONPlaceholder API and inserts them into the database. Seeded users all have the password `password`.

### 6. API Testing with Bruno

A pre-built [Bruno](https://www.usebruno.com/) collection is included in the `SLMP Exam/` folder at the project root.

1. Open Bruno and import the `SLMP Exam` collection
2. Select the `local` environment — it's pre-configured with `base_url` set to `http://localhost:8000/api`
3. Run the `login` request first — it automatically saves the token to the environment
4. All other requests will use the saved token via the `{{token}}` variable

The collection covers authentication (login, register, me, logout), posts (CRUD), comments (create, delete), and users (list, show, update, delete).


### Note:

The implementation is intentionally simple to align with the scope of the exam. The project structure and design can be further improved to meet a higher product level standards.