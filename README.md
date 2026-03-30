# <img src="logo.png" width="40" align="absmiddle" /> Almond Kanban

A modern, self-hosted project management and Kanban board application built with CodeIgniter 4, TailwindCSS, and Alpine.js.

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php&logoColor=white)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.5-EF4223?style=flat&logo=codeigniter&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.4-38B2AC?style=flat&logo=tailwindcss&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat)

---

## ✨ Features

### 👤 Authentication & User Management
- **Full Registration Flow**: Users can sign up and receive a 24-hour verification token.
- **Email Verification**: Required to activate pending accounts.
- **Random Avatars**: New users are automatically assigned a random avatar from the internal asset library.
- **Secure Login**: Session-based, backed by bcrypt password hashing.

### 📊 Dynamic Project Management
- **JSON-Driven Configurations**: Customize the "Additional Details" section of your projects directly from `app/Config/project_fields.json` without modifying PHP controllers or models!
- **Weighted Progress Tracking**: Completion percentage (0-100%) dynamically calculated based on the weights defined in your JSON config.
- **Fixed & Flexible Fields**: Core fields (Name, Excerpt, Logo) are protected, while allowing infinite flexibility for descriptions, cover images, and documentation zips.

### 📋 Kanban Board
- 5 default columns (Waiting, Pending, In Progress, Testing, Completed).
- **Expansive Layout**: Uses a flexible 90% width container (`wideLayout`) to maximize horizontal screen real estate for your workflow.
- **Drag-and-Drop**: Alpine.js powered task management synchronized with AJAX.
- **Task Modals**: Create, edit, and delete tasks instantly.
- **Comments**: Full task commenting system included.

### 📁 File Management
- Polymorphic attachments (projects & tasks).
- Secure file uploads with MIME type and size validation.
- Downloads securely scoped with ownership verification.
- Automatic cleanup of physical files on record deletion.

### 🔐 Hardened Security
- **Global CSRF Protection**: Required on all forms and AJAX requests.
- **Authentication Throttling**: Rate limits login, register, reset, and resend operations to 5 attempts per minute per IP via CI4 `Throttler`.
- **Session IP Matching**: Locks sessions to the originating IP to prevent hijacking.
- **Honeypot & Secure Headers**: Enabled globally for robust anti-bot and anti-XSS protection.
- **Ownership Scoping**: All database queries strictly filter by `user_id`.

---

## 🚀 Tech Stack

| Layer | Technology |
|-------|------------|
| **Backend** | CodeIgniter 4.5, PHP 8.2+ |
| **Frontend** | TailwindCSS 3.4, Alpine.js 3.13 |
| **Database** | MySQL 8.0+ (Production) / SQLite3 (Testing) |
| **Email** | PHPMailer / Mailpit (Local Testing) |
| **Server** | Apache with mod_rewrite |

---

## 📦 Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer 2.0+
- MySQL 8.0+
- Mailpit (Optional, for local email testing)
- Node.js 18+ (If compiling TailwindCSS)

### 1. Clone & Install Dependencies

```bash
git clone https://github.com/yourusername/almond-kanban.git
cd almond-kanban
composer install
```

### 2. Environment Configuration

```bash
cp env .env
```

Edit your `.env` to match your local setup:

```env
CI_ENVIRONMENT = development
app.baseURL = 'http://kanban.test/'

database.default.hostname = localhost
database.default.database = almond_kanban
database.default.username = root
database.default.password = your_password

# Email configuration for Mailpit testing
email.SMTPHost = localhost
email.SMTPPort = 1025
email.fromEmail = noreply@almond.com
# Keep SMTPAuth/Crypto disabled/empty for simple local Mailpit forwarding
```

### 3. Database Migration

Create the database in your SQL client, then run migrations:

```bash
php spark migrate
```

### 4. Permissions

Ensure the server can write to specific directories:

```bash
chmod -R 777 writable public/uploads
```

---

## ⚙️ Configuration Guides

### Dynamic Project Fields
You can add or modify project fields (like description, cover image, documentation zip, or URLs) via `app/Config/project_fields.json`.

**Example:**
```json
[
  {
    "name": "demo_link",
    "label": "Demo Link",
    "type": "url",
    "placeholder": "https://demo.example.com",
    "validation": "permit_empty|valid_url",
    "weight": 10
  }
]
```
The system will automatically map the input, generate validation rules, and factor the `weight` into the project's completion percentage!

### Mailpit for Email Testing
To test the email verification and forgot password flows locally:
1. Run [Mailpit](https://mailpit.axllent.org/).
2. Point your `.env` `email.SMTPHost` to `localhost` and `email.SMTPPort` to `1025`.
3. Create an account on the application.
4. Check Mailpit's web UI (usually `http://localhost:8025`) to click the verification link.

---

## 🧪 Testing

The project utilizes PHPUnit for backend stability. **Ensure the SQLite3 PHP extension is installed** as the test suite utilizes an in-memory database to prevent test contamination.

```bash
# Run all tests (Auth, Progress, Database checks)
vendor/bin/phpunit
```

*Note: Tests run against a separate `tests` database group utilizing `SQLite3`.*

---

## 📁 Project Structure

```
almond-kanban/
├── app/
│   ├── Config/
│   │   ├── project_fields.json # Dynamic fields config
│   │   └── Filters.php         # Security & Rate Limiting
│   ├── Controllers/            # Auth, Projects, Kanban, Files
│   ├── Services/               # Core business & progress logic
│   └── Views/                  # Tailwind + Alpine.js templates
├── public/
│   └── uploads/                # User uploaded assets
├── tests/                      # PHPUnit unit & database tests
├── .env                        # Environment settings
└── AGENTS.md                   # Critical dev documentation & learnings
```

---

## 🚨 Development Guidelines

If you're continuing development on this codebase, **please refer to `AGENTS.md`**. It documents the critical mistakes, lessons learned, and architectural guidelines formulated during the initial build (e.g., proper CSRF scoping, layout strategies, shell heredoc escapes).

---

## 📄 License

This project is open-sourced software licensed under the [MIT License](LICENSE).

---

**Built with ❤️ using CodeIgniter + TailwindCSS + Alpine.js**

<img src="logo.png" width="20" align="absmiddle" /> *"Simple, secure, self-hosted project management."*
