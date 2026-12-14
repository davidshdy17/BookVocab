# Book & Vocabulary Tracker

A personal reading companion built with **Laravel 13**, **MySQL 8.x**, **Blade**, and **Vanilla JavaScript** (Fetch API) for tracking books, reading sessions, and English vocabulary.

## Features (v1.0)

- **Dashboard**: Total books, counts by status (`want_to_read`, `reading`, `completed`, `abandoned`), saved vocabulary count, recent reading activity, and 7-day reading/review summary.
- **My Library**: Create, view, edit, search (title/author), filter by status, paginate, and delete books (with cascade cleanup of reading logs and vocabulary).
- **Reading Tracker**: Record inclusive reading sessions (`started_page` to `ended_page`), view reading history, delete incorrect sessions, and track completion progress (`highest_page_reached / total_pages * 100`, capped at 100%) separately from total pages read across sessions.
- **Vocabulary Manager**: Create, edit, search by word, filter by source book, and delete vocabulary entries (with duplicate prevention per normalized word and book).
- **Vocabulary Review**: Random word flashcard prompt with reveal action (Indonesian meaning, English definition, optional example sentence) and `Known` / `Need Practice` outcome tracking.

## Tech Stack

- **Backend**: Laravel 13 (PHP 8.3+)
- **Database**: MySQL 8.x (tests use SQLite `:memory:`)
- **Frontend**: Blade templates, plain CSS (`public/css/app.css`), and modular Vanilla JavaScript (`public/js/*.js`) with no Node.js build step required.

## Setup & Installation

1. **Install PHP dependencies**:
   ```bash
   composer install
   ```

2. **Configure environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your MySQL credentials:
   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_books
   DB_USERNAME=your_user
   DB_PASSWORD=your_password
   ```

3. **Run migrations and seed sample data**:
   ```bash
   php artisan migrate --seed
   ```
   To reset from a clean database:
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Run the development server**:
   ```bash
   php artisan serve
   ```
   Open [http://localhost:8000](http://localhost:8000) in your browser.

## Running Tests

Automated feature tests cover book management, reading session progress/overlap rules, vocabulary CRUD and duplicate checks, review outcomes, dashboard metrics, and Blade page rendering:

```bash
php artisan test
```

## API Endpoints (`/api/v1`)

| Method | Endpoint | Purpose |
| --- | --- | --- |
| `GET` | `/api/v1/books` | List books (search, status filter, pagination) |
| `POST` | `/api/v1/books` | Create a book |
| `GET` | `/api/v1/books/{book}` | Show book details and progress summary |
| `PUT/PATCH` | `/api/v1/books/{book}` | Update book details or status |
| `DELETE` | `/api/v1/books/{book}` | Delete book and dependent records |
| `GET` | `/api/v1/books/{book}/reading-logs` | List reading sessions for a book |
| `POST` | `/api/v1/books/{book}/reading-logs` | Record a reading session |
| `DELETE` | `/api/v1/reading-logs/{readingLog}` | Delete a reading session |
| `GET` | `/api/v1/vocabularies` | List vocabulary (search, `book_id` filter, pagination) |
| `POST` | `/api/v1/vocabularies` | Create a vocabulary entry |
| `GET` | `/api/v1/vocabularies/{vocabulary}` | Show a vocabulary entry |
| `PUT/PATCH` | `/api/v1/vocabularies/{vocabulary}` | Update a vocabulary entry |
| `DELETE` | `/api/v1/vocabularies/{vocabulary}` | Delete a vocabulary entry |
| `GET` | `/api/v1/review/random` | Retrieve a random vocabulary entry for review |
| `POST` | `/api/v1/review/{vocabulary}/result` | Record `known` or `need_practice` review outcome |
| `GET` | `/api/v1/dashboard` | Retrieve dashboard summary metrics |

## Deployment Limitations (v1.0)

**Authentication is intentionally excluded in Version 1.0.** This application is designed as a single-user tool for local development or a restricted private environment. Do **not** deploy an unauthenticated instance to a public network without adding authentication and access control (e.g., Laravel Sanctum).
