# Book Library REST API — documented automatically with Scramble

Part 1 of the deliverable "Automatic API Documentation in Laravel with Scramble".

## Versions used

| Tool | Version |
|---|---|
| PHP | 8.2 or newer (8.3 recommended) |
| Laravel | 11.x (`laravel/laravel:^11.0`) |
| Scramble | `dedoc/scramble:^0.13` (latest is v0.13.55, Nov 2026) |
| Sanctum | `laravel/sanctum:^4.0` (installed by `php artisan install:api`) |
| PHPUnit | 11.x (comes with Laravel 11) |
| Database | SQLite (default). MySQL also works, see step 2. |

Run `composer show dedoc/scramble laravel/framework` to see the exact versions you got. Put those numbers in your report.

---

## Step 1: Create the project

```bash
composer create-project laravel/laravel:^11.0 book-library-api
cd book-library-api
php artisan --version          # should print "Laravel Framework 11.x.x"
```

## Step 2: Database

SQLite is the default in Laravel 11, and `database/database.sqlite` already exists. You don't need to do anything.

For MySQL, create a database called `book_library` and change `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=book_library
DB_USERNAME=root
DB_PASSWORD=
```

Also set these lines in `.env`:

```env
APP_URL=http://127.0.0.1:8000
API_DOCS_EMAILS=admin@library.test
```

## Step 3: Install the API routes and Sanctum

```bash
php artisan install:api
```

This installs `laravel/sanctum`, creates `routes/api.php` and adds the `personal_access_tokens` migration. When it asks *"Would you like to run all pending database migrations?"*, answer **yes**.

## Step 4: Install Scramble and publish its config

```bash
composer require dedoc/scramble:^0.13
php artisan vendor:publish --provider="Dedoc\Scramble\ScrambleServiceProvider" --tag="scramble-config"
```

## Step 5: Generate the files (optional, then replace their content)

You can create the files with artisan and paste the code from this folder into them. Or skip this step and copy the folders straight from the zip (step 6).

```bash
php artisan make:model Author -f
php artisan make:model Book -f
php artisan make:middleware ForceJsonResponse
php artisan make:policy BookPolicy --model=Book
php artisan make:request Auth/RegisterRequest
php artisan make:request Auth/LoginRequest
php artisan make:request Book/IndexBookRequest
php artisan make:request Book/StoreBookRequest
php artisan make:request Book/UpdateBookRequest
php artisan make:request Author/StoreAuthorRequest
php artisan make:request Author/UpdateAuthorRequest
php artisan make:resource UserResource
php artisan make:resource AuthorResource
php artisan make:resource BookResource
php artisan make:controller Api/AuthController
php artisan make:controller Api/BookController
php artisan make:controller Api/AuthorController
php artisan make:test AuthApiTest
php artisan make:test BookApiTest
php artisan make:test ApiDocsTest
```

> The migrations are already in the zip with fixed names (`2026_11_24_000001_...` and `..._000002_...`). Don't also run `make:migration` for them, or you'll get two `authors` tables.

## Step 6: Copy the project files

Copy these files from the zip into your project, replacing any that already exist:

```
app/Http/Controllers/Api/AuthController.php
app/Http/Controllers/Api/AuthorController.php
app/Http/Controllers/Api/BookController.php
app/Http/Middleware/ForceJsonResponse.php
app/Http/Requests/Auth/LoginRequest.php
app/Http/Requests/Auth/RegisterRequest.php
app/Http/Requests/Author/StoreAuthorRequest.php
app/Http/Requests/Author/UpdateAuthorRequest.php
app/Http/Requests/Book/IndexBookRequest.php
app/Http/Requests/Book/StoreBookRequest.php
app/Http/Requests/Book/UpdateBookRequest.php
app/Http/Resources/AuthorResource.php
app/Http/Resources/BookResource.php
app/Http/Resources/UserResource.php
app/Models/Author.php
app/Models/Book.php
app/Models/User.php
app/Policies/BookPolicy.php
app/Providers/AppServiceProvider.php
bootstrap/app.php
config/library.php
database/factories/AuthorFactory.php
database/factories/BookFactory.php
database/migrations/2026_11_24_000001_create_authors_table.php
database/migrations/2026_11_24_000002_create_books_table.php
database/seeders/DatabaseSeeder.php
routes/api.php
tests/Feature/ApiDocsTest.php
tests/Feature/AuthApiTest.php
tests/Feature/BookApiTest.php
phpunit.xml
```

## Step 7: Edit `config/scramble.php` (3 small changes)

Keep the file that step 4 published, because it matches your exact Scramble version. Change only these three parts:

**a) The text on the docs home page**

```php
'info' => [
    'version' => env('API_VERSION', '1.0.0'),

    'description' => 'REST API for a small book library. '
        .'Public endpoints let anyone read books and authors. '
        .'Write endpoints need a Sanctum Bearer token: call **POST /login**, copy the token, '
        .'then click **Authorize**.',
],

'ui' => [
    'title' => 'Book Library API',
    // keep the other keys that are already here
],
```

**b) Protect the docs page in production**

Find the `'middleware'` key and replace it with:

```php
'middleware' => array_values(array_filter([
    'web',
    // In production the browser asks for e-mail + password (HTTP Basic login).
    // Then the viewApiDocs gate (AppServiceProvider) checks the e-mail.
    env('APP_ENV') === 'production' ? 'auth.basic' : null,
    RestrictedDocsAccess::class,
])),
```

**c) Leave `security_strategy` as `null`**

We set up Bearer security by hand in `AppServiceProvider`. If you also turn on the automatic strategy, the docs will show the security scheme twice.

## Step 8: Migrate, seed, and run

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Open these pages:

- Docs UI: http://127.0.0.1:8000/docs/api
- OpenAPI JSON: http://127.0.0.1:8000/docs/api.json

Seeded logins (password is `password` for both):

| E-mail | Role |
|---|---|
| admin@library.test | Owns all 30 seeded books and can open the docs in production |
| reader@library.test | Normal user. Use it to see 403 when editing the admin's books |

## Step 9: Run the tests

```bash
php artisan test
```

There are 18 feature tests in 3 files (`AuthApiTest`, `BookApiTest`, `ApiDocsTest`) plus Laravel's two example tests.

## Step 10: Export the OpenAPI file and import it into Postman

```bash
php artisan scramble:export --path=storage/app/book-library-openapi.json
```

In Postman:

1. Click **Import** and choose `storage/app/book-library-openapi.json`.
2. Select **Postman Collection**, then click **Import**. You get one folder per group (Authentication, Books, Authors).
3. Open the collection, go to the **Variables** tab, and check that `baseUrl` is `http://127.0.0.1:8000/api`.
4. Send **Log in** with `admin@library.test` / `password`. Copy the `token`.
5. Open the collection's **Authorization** tab, choose **Bearer Token**, and paste the token. Every request now sends it.
6. In every request, check that the **Headers** tab has `Accept: application/json`. The API forces JSON anyway, but this is good practice.

You can also import by URL: **Import → Link** → `http://127.0.0.1:8000/docs/api.json` (only while `php artisan serve` is running and you are in the local environment).

---

## Endpoints

| Method | URL | Auth | Description |
|---|---|---|---|
| POST | /api/register | – | Register, returns a token |
| POST | /api/login | – | Log in, returns a token (rate-limited to 5/min) |
| GET | /api/user | Bearer | Current user |
| POST | /api/logout | Bearer | Delete the current token |
| GET | /api/books | – | List books (pagination, filters, sorting) |
| GET | /api/books/{id} | – | One book with its author |
| POST | /api/books | Bearer | Create a book (you become the owner) |
| PUT | /api/books/{id} | Bearer + owner | Update a book |
| DELETE | /api/books/{id} | Bearer + owner | Delete a book |
| GET | /api/authors | – | List authors with `books_count` |
| GET | /api/authors/{id} | – | One author with their books |
| POST | /api/authors | Bearer | Create an author |
| PUT | /api/authors/{id} | Bearer | Update an author |
| DELETE | /api/authors/{id} | Bearer | Delete an author and their books |

Query parameters for `GET /api/books`:

| Parameter | Example | Meaning |
|---|---|---|
| search | `laravel` | Title contains this text |
| author_id | `3` | Only this author |
| genre | `technology` | One of: fiction, science, history, technology, biography, poetry |
| year_from / year_to | `2000` / `2024` | Range of published years |
| sort | `-published_year` | `title`, `published_year` or `created_at`. Add `-` for descending |
| per_page | `5` | 1–50 (default 10) |
| page | `2` | Page number |

Example: `GET /api/books?genre=technology&year_from=2000&sort=-published_year&per_page=5`

## Error responses

| Code | When | Example body |
|---|---|---|
| 401 | No token or a wrong token | `{"message": "Unauthenticated. Please send a valid Bearer token."}` |
| 401 | Wrong password at /login | `{"message": "Invalid e-mail or password."}` |
| 403 | Editing or deleting someone else's book | `{"message": "You can only update books that you added."}` |
| 404 | ID does not exist | `{"message": "Resource not found."}` |
| 422 | Validation failed | `{"message": "...", "errors": {"title": ["The title field is required."]}}` |
| 429 | Too many login attempts | `{"message": "Too Many Attempts."}` |
