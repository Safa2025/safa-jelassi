# Symfony Library Manager

Web application to manage authors and books, built while learning Symfony 6.4 (ESPRIT, 2025).

## Features

- Create, list, edit and delete authors and books, with Symfony forms
- Author and book relation with Doctrine ORM and migrations
- Author search by number of books, written in DQL
- Services injected through the container: book statistics, e-mail notification, quote of the day
- Twig templates with a shared layout

## Stack

PHP 8.1+, Symfony 6.4, Doctrine ORM 3, Twig, MySQL or MariaDB, PHPUnit.

## Run

Requires PHP 8.1+, Composer and a MySQL or MariaDB server.

1. Install the dependencies:

   ```powershell
   composer install
   ```

2. Create a `.env.local` file (ignored by Git) with your own values:

   ```dotenv
   APP_SECRET=<random string>
   DATABASE_URL="mysql://<user>:<password>@127.0.0.1:3306/library?serverVersion=10.4.32-MariaDB&charset=utf8mb4"
   ```

3. Create the database and start the server:

   ```powershell
   php bin/console doctrine:database:create
   php bin/console doctrine:schema:create
   php -S localhost:8000 -t public
   ```

Then open http://localhost:8000/author/list or http://localhost:8000/book/list.

## Tests

```powershell
php bin/phpunit
```

The tests open the main pages and need an empty test database, set with `DATABASE_URL`. They recreate its tables on each run.

## Known limits

- `/book/count/romance` and `/book/between` are unfinished: they query fields the `Book` entity does not have, and their templates are missing.
- The migrations come from successive exercises and create the `author` table twice, so a new database is created from the entities instead.
- Delete and cleanup actions use GET requests without a CSRF token. This is a learning project, not a production application.

## License

[MIT](LICENSE)
