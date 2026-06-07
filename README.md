# BriBooks Mini Book Writing Platform

This is a simplified backend for the BriBooks book creation and publishing platform, built with **Laravel 11**. It implements clean architecture, role-based access control, book versioning, asynchronous moderation, and event-driven workflows.

## Architecture Decisions & Highlights

- **Framework**: Laravel 11. Chosen for its robust MVC architecture, built-in queue system, event dispatcher, and excellent testing capabilities.
- **Authentication**: JWT (JSON Web Tokens) using `php-open-source-saver/jwt-auth` to ensure stateless and secure API authentication.
- **Service Pattern**: Core business logic is encapsulated in Services (`BookService`, `WorkflowService`, `VersionService`, `ModerationService`) to keep Controllers skinny and improve testability.
- **Version Snapshots**: Book versions are stored as JSON payloads (`snapshot_data`) in the `book_versions` table. This approach ensures atomic snapshots of the book metadata, chapters, and pages, making rollbacks and historical views highly efficient and less prone to relational integrity issues over time.
- **Event-Driven Architecture**: State transitions dispatch events (`BookSubmitted`, `BookApproved`, etc.), which are handled by dedicated listeners (e.g., `ModerationListener`, `NotificationListener`). This decouples side effects from the core workflow.
- **Background Queues**: Heavy operations like Document Conversion (mocked) and Content Moderation are pushed to Laravel Queues (`ConvertDocumentJob`, `ModerateBookJob`), preventing API blocking.
- **Dashboard Caching**: The author dashboard uses Redis/File caching to cache expensive aggregate statistics.

## Assumptions Made

- Roles are static (`author`, `reviewer`, `admin`) and set during registration for simplicity in this assignment.
- Document conversion is mocked; in a real scenario, a dedicated microservice or library (like PHPWord) would parse the DOC/DOCX files.
- Moderation relies on a predefined array of restricted words. In production, this would integrate with a third-party AI or a comprehensive database.
- Database queues are used by default for ease of setup, though Redis is recommended for production.

---

## Installation Steps

1. **Clone the repository** (or navigate to the project directory):
   ```bash
   cd bribook
   ```

2. **Install Dependencies**:
   ```bash
   composer install
   ```

3. **Environment Setup**:
   Copy the example environment file:
   ```bash
   cp .env.example .env
   ```
   Update the `.env` file with your database credentials (e.g., MySQL):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bribook
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Keys**:
   ```bash
   php artisan key:generate
   php artisan jwt:secret
   ```

5. **Run Migrations**:
   ```bash
   php artisan migrate
   ```

6. **Start the Server & Queue Worker**:
   ```bash
   php artisan serve
   ```
   In a separate terminal, start the queue worker to process moderation and conversions:
   ```bash
   php artisan queue:work
   ```

---

## How to Run Tests

The project includes a comprehensive suite of PHPUnit tests covering Authentication, Book Management, Versioning, Workflows, and Moderation.

Run the tests using Artisan:
```bash
php artisan test
```

---

## API Usage Instructions

All endpoints (except login/register) require a valid JWT token passed in the `Authorization` header:
`Authorization: Bearer <your_jwt_token>`

### 1. Authentication
- **Register**: `POST /api/auth/register` (Pass `name`, `email`, `password`, `role`)
- **Login**: `POST /api/auth/login` (Pass `email`, `password`)
- **Profile**: `GET /api/auth/profile`
- **Logout**: `POST /api/auth/logout`

### 2. Book Management (Authors)
- **Create Book**: `POST /api/books` (Pass `title`, `description`)
- **List Books**: `GET /api/books`
- **Update Book**: `PUT /api/books/{id}`
- **Delete Book**: `DELETE /api/books/{id}`

### 3. Chapters & Pages
- **Create Chapter**: `POST /api/books/{book_id}/chapters` (Pass `title`, `order`)
- **Create Page**: `POST /api/chapters/{chapter_id}/pages` (Pass `page_number`, `content`)

### 4. Versioning
- **Create Version Snapshot**: `POST /api/books/{book_id}/versions`
- **List Versions**: `GET /api/books/{book_id}/versions`
- **Get Version**: `GET /api/books/{book_id}/versions/{version_id}`

### 5. Workflow Transitions
- **Submit for Review (Author)**: `POST /api/books/{book_id}/submit`
  *(This triggers the asynchronous moderation job)*
- **Approve (Reviewer)**: `POST /api/books/{book_id}/approve`
- **Reject (Reviewer)**: `POST /api/books/{book_id}/reject`
- **Publish (Admin)**: `POST /api/books/{book_id}/publish`

### 6. File Upload
- **Upload Manuscript**: `POST /api/books/{book_id}/upload`
  *(Pass a `document` file. Triggers background conversion).*

### 7. Dashboard
- **Author Stats**: `GET /api/dashboard` (Returns cached counts of books by status).
