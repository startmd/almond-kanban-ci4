# 🌰 Almond Kanban — Documentation

A project management & Kanban board application built with **CodeIgniter 4.5**, **PHP 8.2**, **TailwindCSS**, and **Alpine.js**.

---

## Table of Contents

1. [Requirements](#requirements)
2. [Installation](#installation)
3. [Configuration](#configuration)
4. [Database Setup](#database-setup)
5. [Email Setup](#email-setup)
6. [Running the Application](#running-the-application)
7. [Authentication Workflow](#authentication-workflow)
8. [Project Management](#project-management)
9. [Kanban Board](#kanban-board)
10. [File Management](#file-management)
11. [Activity Log](#activity-log)
12. [Roles & Permissions](#roles--permissions)
13. [Dynamic Field System](#dynamic-field-system)
14. [Progress Scoring](#progress-scoring)
15. [API Reference](#api-reference)
16. [Testing](#testing)
17. [Folder Structure](#folder-structure)
18. [Security](#security)
19. [Troubleshooting](#troubleshooting)

---

## Requirements

| Dependency       | Version         |
| :--------------- | :-------------- |
| PHP              | >= 8.2          |
| Composer         | >= 2.x          |
| MySQL / MariaDB  | >= 5.7 / 10.3   |
| Apache / Nginx   | with `mod_rewrite` |
| Node.js (optional) | >= 18 (for Vite/Tailwind rebuild) |

### PHP Extensions Required
- `intl`, `mbstring`, `json`, `mysqlnd`, `curl`

---

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url> kanban
cd kanban
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Create Environment File

```bash
cp env .env
```

> **Note:** The `env` file (no dot) is the template. The `.env` file is your local config and is git-ignored.

### 4. Set File Permissions

```bash
chmod -R 777 writable/
mkdir -p public/uploads && chmod -R 777 public/uploads/
```

### 5. Import the Database

```bash
mysql -u root -p < database.sql
```

Or create the database first and then import:

```bash
mysql -u root -p -e "CREATE DATABASE almond_kanban;"
mysql -u root -p almond_kanban < database.sql
```

### 6. Create a Test User (Quick Start)

Visit `http://your-domain/create-test-user` in a browser, or run:

```bash
php spark serve
# Then open: http://localhost:8080/create-test-user
```

This creates a default admin account:
- **Email:** `admin@almond.com`
- **Password:** `password`

---

## Configuration

Edit the `.env` file with your local settings:

### Application

```ini
CI_ENVIRONMENT = development          # development | production
app.baseURL = 'http://kanban.test/'   # Your local domain
```

### Database

```ini
database.default.hostname = localhost
database.default.database = almond_kanban
database.default.username = admin
database.default.password = mysql
database.default.port = 3306
```

### Session & Encryption

```ini
# Generate a key: php spark key:generate --show
encryption.key = 'hex2bin:YOUR_KEY'

session.driver = 'CodeIgniter\Session\Handlers\FileHandler'
session.expiration = 7200
```

---

## Database Setup

The schema is defined in `database.sql`. It creates the following tables:

| Table              | Purpose                                  |
| :----------------- | :--------------------------------------- |
| `roles`            | User roles (Admin, Manager, User)        |
| `users`            | User accounts with verification tokens   |
| `projects`         | Projects with metadata and file paths    |
| `kanban_columns`   | Board columns per project                |
| `tasks`            | Tasks within columns                     |
| `attachments`      | Polymorphic file attachments             |
| `task_comments`    | Comments on tasks                        |
| `activity_log`     | Audit trail for all actions              |

### Key Relationships
- Deleting a **user** cascades to their projects, attachments, comments, and activity logs.
- Deleting a **project** cascades to its columns, tasks, and their comments.
- Deleting a **column** cascades to its tasks.

---

## Email Setup

The application uses **PHPMailer** (not CI4's built-in mailer) for sending emails.

### Local Development with Mailpit

[Mailpit](https://github.com/axllent/mailpit) is recommended for local development. It captures all outgoing emails:

```bash
# Install Mailpit (Linux)
sudo bash < <(curl -sL https://raw.githubusercontent.com/axllent/mailpit/develop/install.sh)

# Run Mailpit
mailpit
```

Then configure `.env`:

```ini
email.SMTPHost = localhost
email.SMTPPort = 1025
email.fromEmail = noreply@almond.com
```

Mailpit UI is at `http://localhost:8025` — all sent emails appear here.

### Production SMTP

```ini
email.SMTPHost = smtp.gmail.com
email.SMTPPort = 587
email.SMTPUser = your-email@gmail.com
email.SMTPPass = your-app-password
email.SMTPCrypto = tls
email.fromEmail = noreply@yourdomain.com
```

### Email Types Sent

| Email                | Trigger                          | Expiry   |
| :------------------- | :------------------------------- | :------- |
| Verification Email   | User registration                | 24 hours |
| Password Reset Email | Forgot password request          | 1 hour   |
| Welcome Email        | After email verification         | N/A      |

---

## Running the Application

### Using PHP's Built-in Server

```bash
php spark serve
# App available at http://localhost:8080
```

### Using Apache Virtual Host

Create a vhost pointing to the `public/` directory:

```apache
<VirtualHost *:80>
    ServerName kanban.test
    DocumentRoot /var/www/html/ci/kanban/public

    <Directory /var/www/html/ci/kanban/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Add `kanban.test` to your `/etc/hosts`:

```
127.0.0.1  kanban.test
```

---

## Authentication Workflow

### Registration Flow

```
User fills form → POST /register → AuthService::registerUser()
    ↓ Creates user with status='pending'
    ↓ Generates 64-char hex token (valid 24h)
    ↓ EmailService sends verification email
    ↓ User clicks link → GET /verify-email?token=xxx
    ↓ AuthService::verifyEmail() sets [x] Attempt login unverified
 [x] Attempt login verified
 [x] Resend verification

Example Database
 [x] Model find all
 [x] Soft delete leaves row

Example Session
 [x] Session simple

Health
 [x] Is defined app path
 [x] Base url has been set

Progress Service (Tests\Unit\ProgressService)
 [x] Calculate progress empty project
 [x] Calculate progress full project
 [x] Calculate progress partia status='active'
    ↓ Redirect to login with success message
```

### Login Flow

```
User submits credentials → POST /login → AuthService::attemptLogin()
    ↓ Checks: email exists? password matches?
    ↓ Checks: status == 'pending'? → Block + offer "Resend Verification"
    ↓ Checks: status == 'suspended'? → Block
    ↓ Sets session: isLoggedIn, userId, email, roleId, avatar_path
    ↓ Redirect to dashboard
```

### Password Reset Flow

```
User requests reset → POST /forgot-password → generates reset_token (1h expiry)
    ↓ EmailService sends reset link
    ↓ User clicks → GET /reset-password?token=xxx → shows form
    ↓ POST /reset-password → verifies token, updates password_hash
    ↓ Clears reset_token, redirect to login
```

### Session Data Stored

| Key           | Value                    |
| :------------ | :----------------------- |
| `isLoggedIn`  | `true` or `false`        |
| `userId`      | User's database ID       |
| `email`       | User's email             |
| `roleId`      | Role ID (1=Admin, 3=User)|
| `avatar_path` | Avatar filename          |

### Auth Filter

All protected routes use the `auth` filter (`AuthFilter.php`), which checks `session('isLoggedIn')` and redirects to `/login` if not set.

---

## Project Management

### Creating a Project

**Route:** `GET /projects/create` → `POST /projects`

A project requires at minimum:
- **Name** (3–100 chars)
- **Excerpt** (3–150 chars)
- **Logo** (required, image, max 5MB)

Additional optional fields are loaded from `app/Config/project_fields.json` (see [Dynamic Field System](#dynamic-field-system)).

When a project is created, 5 default Kanban columns are automatically added:
1. Waiting for Approval
2. Pending
3. In Progress
4. Testing
5. Completed

### Editing a Project

**Route:** `GET /projects/{id}/edit` → `POST /projects/{id}/update`

All fields can be updated. File replacements automatically delete the old file from disk.

### Deleting a Project

**Route:** `GET /projects/{id}/delete`

- Deletes the entire `public/uploads/projects/{id}/` directory.
- Database cascade handles columns, tasks, comments.
- Activity is logged.

### User Scoping

All project queries are filtered by `user_id` — users can only see/edit/delete their own projects.

---

## Kanban Board

**Route:** `GET /kanban` or `GET /kanban/{project_id}`

### Features
- **Drag & Drop:** Tasks can be moved between columns via AJAX.
- **Create Task:** Click "+" on any column — title + optional description.
- **Edit Task:** Click a task card to open edit modal.
- **Delete Task:** Remove via the task modal.
- **Comments:** Expandable comment section per task with real-time add/delete.
- **Project Switcher:** Dropdown to switch between projects without leaving the board.

### AJAX Endpoints

All Kanban operations are AJAX-based (no page reload):

| Endpoint                            | Method | Purpose               |
| :---------------------------------- | :----- | :-------------------- |
| `POST /api/kanban/task/create`      | POST   | Create a new task     |
| `POST /api/kanban/task/move`        | POST   | Move / reorder task   |
| `POST /api/kanban/task/update`      | POST   | Edit task title/desc  |
| `POST /api/kanban/task/delete/{id}` | POST   | Delete a task         |
| `GET  /api/kanban/comments/{id}`    | GET    | Fetch task comments   |
| `POST /api/kanban/comment/add`      | POST   | Add a comment         |
| `POST /api/kanban/comment/delete/{id}` | POST| Delete own comment    |

Every AJAX request checks that the task/column belongs to the current user's project.

---

## File Management

**Route:** `GET /files`

### Upload

**Endpoint:** `POST /api/files/upload`

Files are stored in `public/uploads/` with randomized filenames (32-char hex) to prevent collisions and path traversal. The `attachments` table stores metadata:
- `attachable_type` / `attachable_id` — polymorphic relation
- `file_name` — original name for display
- `file_path` — stored path
- `mime_type` / `size_bytes` — metadata

### Download

**Route:** `GET /files/{id}/download`

### Delete

**Endpoint:** `POST /api/files/delete/{id}`

Deletes both the physical file and the database record.

---

## Activity Log

**Route:** `GET /activity`

Tracks all user actions with timestamps, IP addresses, and JSON metadata:

| Action              | Logged When                         |
| :------------------ | :---------------------------------- |
| `user.login`        | Successful login                    |
| `project.created`   | New project created                 |
| `project.updated`   | Project details updated             |
| `project.deleted`   | Project deleted                     |
| `task.created`      | New task added to board             |
| `task.moved`        | Task dragged between columns        |
| `task.updated`      | Task title/description edited       |
| `task.deleted`      | Task removed                        |
| `file.uploaded`     | File attachment uploaded            |
| `file.deleted`      | File attachment removed             |

---

## Roles & Permissions

### Role Levels

| Role    | Level | ID | Capabilities                        |
| :------ | :---- | :- | :---------------------------------- |
| Admin   | 100   | 1  | Full access, can manage all users   |
| Manager | 50    | 2  | Can view/edit lower-level projects  |
| User    | 10    | 3  | Can only manage own projects        |

### Permission Logic (`PermissionService`)

- **View:** Viewer level >= Owner level (Admins see everyone's work)
- **Edit:** User level > Owner level, OR is the owner
- **Delete:** Only the owner OR Admins (level >= 100)

### Helper Functions (`auth_helper.php`)

```php
is_logged_in()         // bool — checks session
has_role(int $roleId)  // bool — exact role check
can_access(int $min)   // bool — minimum level check
current_user()         // array — id, email, role_id, avatar_path
current_user_id()      // int — shorthand for user ID
```

---

## Dynamic Field System

Project "Additional Details" are configured in `app/Config/project_fields.json`. This allows adding/removing/reweighting fields **without changing any PHP code**.

### Field Schema

```json
{
  "name": "demo_link",
  "label": "Demo Link",
  "type": "url",
  "placeholder": "https://demo.example.com",
  "validation": "permit_empty|valid_url",
  "weight": 10
}
```

### Supported Types

| Type       | Stored As            | Example Fields             |
| :--------- | :------------------- | :------------------------- |
| `textarea` | DB text column       | Description, README        |
| `file`     | Uploaded file path   | Cover Image, Landing ZIP   |
| `url`      | DB varchar column    | Demo Link                  |

### Form Name → DB Column Mapping

Since form field names don't always match database column names, a mapping is used:

| Form Name    | DB Column           |
| :----------- | :------------------ |
| `cover`      | `cover_image_path`  |
| `landing_zip`| `landing_zip_path`  |
| `doc_zip`    | `doc_zip_path`      |
| `readme`     | `readme_content`    |
| `demo_link`  | `demo_link`         |
| `description`| `description`       |

### Adding a New Field

1. Add an entry to `project_fields.json`
2. Add the corresponding column to the `projects` table
3. Add the mapping entry in `ProgressService` and `ProjectsController` (both `store` and `update` methods)

---

## Progress Scoring

Each project has a `progress_score` (0–100%) calculated by `ProgressService`.

### How It Works

The service combines **fixed fields** and **dynamic fields**, each with a configurable weight:

**Fixed Fields:**
| Field          | Weight | Required |
| :------------- | :----- | :------- |
| `name`         | 10     | Yes      |
| `excerpt`      | 10     | Yes      |
| `logo_path`    | 15     | Yes      |
| `favicon_path` | 5      | No       |

**Dynamic Fields** (from JSON): Each has `weight: 10` by default.

**Formula:** `progress = (earned_weight / total_weight) × 100`

A project with all 10 fields filled = 100%. Progress is recalculated on every create/update.

---

## API Reference

### Public Routes (No Auth Required)

| Method | Route                  | Action                  |
| :----- | :--------------------- | :---------------------- |
| GET    | `/login`               | Login form              |
| POST   | `/login`               | Attempt login           |
| GET    | `/register`            | Registration form       |
| POST   | `/register`            | Create account          |
| GET    | `/verify-email`        | Verify email token      |
| POST   | `/resend-verification` | Resend verification     |
| GET    | `/forgot-password`     | Forgot password form    |
| POST   | `/forgot-password`     | Send reset link         |
| GET    | `/reset-password`      | Reset password form     |
| POST   | `/reset-password`      | Process password reset  |
| GET    | `/logout`              | Destroy session         |
| GET    | `/create-test-user`    | Create default admin    |

### Protected Routes (Auth Required)

| Method | Route                             | Action                 |
| :----- | :-------------------------------- | :--------------------- |
| GET    | `/`                               | Dashboard              |
| GET    | `/projects`                       | List projects          |
| GET    | `/projects/create`                | New project form       |
| POST   | `/projects`                       | Store project          |
| GET    | `/projects/{id}/edit`             | Edit project form      |
| POST   | `/projects/{id}/update`           | Update project         |
| GET    | `/projects/{id}/delete`           | Delete project         |
| GET    | `/kanban`                         | Kanban board           |
| GET    | `/kanban/{project_id}`            | Kanban for project     |
| GET    | `/activity`                       | Activity log           |
| GET    | `/files`                          | File manager           |
| GET    | `/files/{id}/download`            | Download file          |

### AJAX API (Auth Required)

| Method | Route                                 | Payload                             |
| :----- | :------------------------------------ | :---------------------------------- |
| POST   | `/api/kanban/task/create`             | `column_id`, `title`, `description` |
| POST   | `/api/kanban/task/move`               | `task_id`, `column_id`, `sort_order`|
| POST   | `/api/kanban/task/update`             | `task_id`, `title`, `description`   |
| POST   | `/api/kanban/task/delete/{id}`        | —                                   |
| GET    | `/api/kanban/comments/{task_id}`      | —                                   |
| POST   | `/api/kanban/comment/add`             | `task_id`, `comment`                |
| POST   | `/api/kanban/comment/delete/{id}`     | —                                   |
| POST   | `/api/files/upload`                   | `file` (multipart)                  |
| POST   | `/api/files/delete/{id}`              | —                                   |

---

## Testing

### Run Tests

```bash
composer test
# or
vendor/bin/phpunit
```

### Test Coverage

- **14/14 tests passing**
- Covers `AuthService` (registration, login, verification, resend) and `ProgressService` (dynamic fields, scoring)

### Test Files

Located in `tests/unit/`:
- `AuthServiceTest.php`
- `ProgressServiceTest.php`

---

## Folder Structure

```
kanban/
├── app/
│   ├── Config/
│   │   ├── Routes.php              # All route definitions
│   │   ├── Filters.php             # Auth + CSRF filter config
│   │   └── project_fields.json     # Dynamic project field config
│   ├── Controllers/
│   │   ├── Auth/AuthController.php # Login, register, verify, reset
│   │   ├── Projects/ProjectsController.php  # CRUD projects
│   │   ├── Kanban/KanbanController.php      # Board + task API
│   │   ├── Files/FilesController.php        # File manager
│   │   ├── Activity/ActivityController.php  # Activity log
│   │   └── Home.php                # Dashboard + test user
│   ├── Filters/
│   │   └── AuthFilter.php          # Session-based auth gate
│   ├── Helpers/
│   │   ├── auth_helper.php         # is_logged_in(), user_id(), etc.
│   │   └── validation_helper.php   # clean(), rate_limit(), etc.
│   ├── Models/                     # Eloquent-style CI4 models
│   ├── Services/
│   │   ├── AuthService.php         # Auth logic (login, register, verify)
│   │   ├── EmailService.php        # PHPMailer SMTP + HTML templates
│   │   ├── ProgressService.php     # Dynamic field progress scoring
│   │   ├── FileService.php         # Upload, delete, directory cleanup
│   │   ├── ActivityService.php     # Action logging
│   │   └── PermissionService.php   # Role-based access control
│   └── Views/                      # PHP templates with Tailwind
├── public/
│   ├── assets/                     # Static CSS/JS (Vite-built)
│   ├── uploads/                    # User file uploads
│   └── index.php                   # Front controller
├── tests/                          # PHPUnit tests
├── writable/                       # Cache, logs, sessions
├── database.sql                    # Full database schema
├── composer.json                   # PHP dependencies
├── logo.png                        # Project logo
└── .env                            # Local environment config (git-ignored)
```

---

## Security

### Implemented Measures

- **CSRF Protection:** Global via `Filters.php` (except API routes which handle CSRF via headers)
- **Password Hashing:** `password_hash()` with `PASSWORD_DEFAULT` (bcrypt)
- **Rate Limiting:** Login attempts limited to 5 per 15 minutes per IP
- **Input Sanitization:** `clean()` helper escapes output with `htmlspecialchars()`
- **Token Expiration:** Verification tokens expire in 24h, reset tokens in 1h
- **File Upload Security:** MIME type + size validation, randomized filenames (no user-controlled paths)
- **User Scoping:** Every query filters by `user_id` — no cross-user data access
- **Auth Filter:** All protected routes require active session
- **Cascade Deletes:** Prevents orphaned data via foreign keys

### Production Checklist

1. Set `CI_ENVIRONMENT = production`
2. Generate encryption key: `php spark key:generate`
3. Enable HTTPS and set `app.baseURL` to your domain
4. Disable the debug toolbar in `Filters.php`
5. Set proper database user privileges (no `GRANT ALL`)
6. Review `SECURITY_CHECKLIST.md` for the full list

---

## Troubleshooting

### Common Issues

**"CSRF token mismatch" on forms**
Make sure every `<form>` includes `<?= csrf_field() ?>`. For AJAX requests, include the CSRF token in the request header.

**Blank page or 500 error**
Check `writable/logs/` for error files. Ensure `writable/` has `777` permissions.

**Email not sending**
- **Dev:** Use Mailpit on port 1025, check the Mailpit UI at `:8025`
- **Prod:** Verify SMTP credentials in `.env`, check PHP error logs

**Login says "verify your email" but you're using the test user**
The test user route (`/create-test-user`) creates an admin with `status='active'`. If you registered normally, you need to verify via email or manually update the `status` column in the database.

**File uploads failing**
Ensure `public/uploads/` exists and has write permissions: `chmod -R 777 public/uploads/`

**Routes returning 404**
Make sure Apache's `mod_rewrite` is enabled and the `.htaccess` in `public/` is not being ignored. Check your Apache config has `AllowOverride All`.

---

*🌰 Built with care by the Almond team.*
