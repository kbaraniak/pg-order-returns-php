# Stack

- PHP 8.3
- Laravel 13
- Livewire
- PostgreSQL 18
- Tailwind CSS 4
- Vite

## Development with Docker

This project includes a simple `docker-compose.yml` and `Dockerfile` to run the Laravel app together with PostgreSQL and Redis for local development.

Requirements:
- Docker and Docker Compose installed

Quick start:

```bash
# build images and start services
docker-compose up --build -d

# copy example .env if needed
cp .env.example .env

# generate app key (inside container)
docker-compose exec app php artisan key:generate

# run migrations and seeders (optional)
docker-compose exec app php artisan migrate --seed

# open app at http://localhost:8000
```

Stopping:

```bash
docker-compose down
```

Notes:
- Database connection in `.env` should match the compose settings: `DB_HOST=db`, `DB_PORT=5432`, `DB_DATABASE=orders`, `DB_USERNAME=postgres`, `DB_PASSWORD=postgres`.
- Redis is available at host `redis:6379` inside the Docker network.

If you prefer a more production-like setup, replace the `app` service with `nginx+php-fpm` and add worker / queue services.

