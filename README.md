# Secret Santa (Dockerized)

Minimal Secret Santa app in PHP using MVC + Twig. Docker Compose sets up Apache/PHP and MariaDB.

Quick start:

1. Build and start containers:

   docker compose up --build -d

2. Visit http://localhost:8080

Notes:
- The database init script creates basic tables and sample data.
- Run `composer install` in the project root (the PHP image contains composer; you can also exec into the container).
