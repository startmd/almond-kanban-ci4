# 🌰 Almond Kanban

A modern, self-hosted project management and Kanban board application built with CodeIgniter 4, TailwindCSS, and Alpine.js.

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php&logoColor=white)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.5-EF4223?style=flat&logo=codeigniter&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.4-38B2AC?style=flat&logo=tailwindcss&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat)

---

## ✨ Features

### 📊 Project Management
- Create and manage multiple projects
- Weighted progress tracking (0-100%)
- File uploads (logos, favicons, covers, documents)
- Project templates with auto-created Kanban columns

### 📋 Kanban Board
- 5 default columns (Waiting, Pending, In Progress, Testing, Completed)
- Drag-and-drop task management with AJAX
- Create, edit, and delete tasks via modals
- Real-time database synchronization

### 📁 File Management
- Polymorphic attachments (projects & tasks)
- Secure file uploads with validation
- Download with ownership verification
- Automatic cleanup on deletion

### 🔐 Security
- Session-based authentication
- CSRF protection on all forms & AJAX
- Rate limiting on login (5 attempts/15 min)
- Password hashing with bcrypt
- User ownership verification
- Role-based hierarchy (Admin, Manager, User)

### 🎨 UI/UX
- Clean, minimal Almond design system
- Responsive (mobile-friendly)
- Dark brown secondary navigation
- Dismissible flash messages
- Custom 404/500 error pages

---

## 🚀 Tech Stack

| Layer | Technology |
|-------|------------|
| **Backend** | CodeIgniter 4.5, PHP 8.2+ |
| **Frontend** | TailwindCSS 3.4, Alpine.js 3.13, Flowbite |
| **Database** | MySQL 8.0+ |
| **Build Tool** | Vite 5 (external template repo) |
| **Email** | PHPMailer |
| **Server** | Apache with mod_rewrite |

---

## 📦 Installation

### Prerequisites

- PHP 8.2 or higher
- Composer 2.0+
- MySQL 8.0 or higher
- Apache with mod_rewrite enabled
- Node.js 18+ (for building Almond template)

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/almond-kanban.git
cd almond-kanban
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
cp env .env
cp .env.security .env.local
```

Edit `.env` with your configuration:

```env
CI_ENVIRONMENT = development
app.baseURL = 'http://kanban.test/'

database.default.hostname = localhost
database.default.database = almond_kanban
database.default.username = root
database.default.password = your_password

encryption.key = hex2bin:YOUR_GENERATED_KEY
```

Generate encryption key:

```bash
php spark key:generate --show
```

### 4. Create Database

```sql
CREATE DATABASE almond_kanban CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Import the schema:

```bash
mysql -u root -p almond_kanban < database.sql
```

### 5. Build Almond Template (Optional)

If you want to modify the CSS/JS:

```bash
cd ../almond-template
npm install
npm run build
cp dist/css/style.css ../almond-kanban/public/assets/css/
cp dist/js/main.js ../almond-kanban/public/assets/js/
```

### 6. Set Permissions

```bash
chmod -R 777 writable
chmod -R 777 public/uploads
```

### 7. Create Test User

Visit in browser:

```
http://kanban.test/create-test-user
```

Credentials:
- **Email:** `admin@almond.com`
- **Password:** `password`

### 8. Access Application

```
http://kanban.test/login
```

---

## 📁 Project Structure

```
almond-kanban/
├── app/
│   ├── Controllers/
│   │   ├── Auth/          # Login, logout, password reset
│   │   ├── Projects/      # Project CRUD
│   │   ├── Kanban/        # Kanban board & tasks
│   │   └── Files/         # File uploads & downloads
│   ├── Models/            # Database models
│   ├── Services/          # Business logic
│   ├── Helpers/           # Utility functions
│   ├── Filters/           # Auth middleware
│   └── Views/
│       ├── layouts/       # Main & auth layouts
│       ├── components/    # Reusable UI components
│       ├── auth/          # Login, reset password
│       ├── dashboard/     # Home dashboard
│       ├── projects/      # Project forms & lists
│       ├── kanban/        # Kanban board
│       └── files/         # File management
├── public/
│   ├── assets/
│   │   ├── css/style.css  # Compiled Tailwind
│   │   └── js/app.js      # Compiled Alpine + Flowbite
│   └── uploads/           # User uploaded files
├── writable/              # Cache, logs, sessions
├── database.sql           # Database schema
├── .env                   # Environment config
└── AGENTS.md              # Developer learnings & mistakes
```

---

## 🔌 API Endpoints

All API endpoints require authentication and CSRF token.

### Kanban Tasks

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/kanban/task/create` | POST | Create new task |
| `/api/kanban/task/move` | POST | Move task to column/order |
| `/api/kanban/task/update` | POST | Update task title/description |
| `/api/kanban/task/delete/:id` | POST | Delete task |

### Files

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/files/upload` | POST | Upload attachment |
| `/files/:id/download` | GET | Download file |
| `/api/files/delete/:id` | POST | Delete attachment |

### Example AJAX Request

```javascript
const response = await fetch('/api/kanban/task/move', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-Requested-With': 'XMLHttpRequest'
    },
    body: new URLSearchParams({
        'task_id': 1,
        'column_id': 3,
        'sort_order': 2,
        'csrf_token': '<?= csrf_hash() ?>'
    })
});

const result = await response.json();
```

---

## 🔐 Security Features

| Feature | Implementation |
|---------|----------------|
| **Password Hashing** | bcrypt via `password_hash()` |
| **CSRF Protection** | Global filter + AJAX tokens |
| **Rate Limiting** | 5 login attempts per 15 minutes |
| **Session Security** | IP matching, secure cookies |
| **Input Validation** | Server-side + sanitization helpers |
| **File Uploads** | MIME type + size validation |
| **Ownership Checks** | All queries filtered by `user_id` |
| **Role Hierarchy** | Admin (100) > Manager (50) > User (10) |
| **Secure Redirects** | `safe_redirect()` helper prevents open redirects |
| **Error Pages** | Custom 404/500 (no stack traces in prod) |

---

## 🧪 Testing

### Manual Test Checklist

See `SECURITY_CHECKLIST.md` for full security testing guide.

**Authentication:**
```
[ ] Login with valid credentials
[ ] Login with invalid credentials
[ ] Rate limiting (6+ failed attempts)
[ ] Logout destroys session
[ ] Protected routes redirect to login
```

**Projects:**
```
[ ] Create project with required fields
[ ] Upload logo/favicon (validation)
[ ] Edit project (old files deleted)
[ ] Delete project (all files cleaned)
[ ] Cannot view another user's project
```

**Kanban:**
```
[ ] Drag task between columns
[ ] Create task via modal
[ ] Edit task details
[ ] Delete task
[ ] AJAX includes CSRF token
```

**Files:**
```
[ ] Upload file (type/size validation)
[ ] Download file (ownership verified)
[ ] Delete file (DB + disk cleanup)
[ ] Cannot download another user's file
```

---

## 🚨 Known Issues

See `AGENTS.md` for complete list of mistakes and lessons learned.

| Issue | Priority | Status |
|-------|----------|--------|
| Drag-drop reloads page | Medium | ⏳ Pending |
| No pagination on files | Low | ⏳ Pending |
| Mobile menu not implemented | Medium | ⏳ Pending |
| Cascade delete not verified | High | ⏳ Pending |
| Email not configured by default | Medium | ⏳ Pending |

---

## 🛠️ Development

### Running Locally

```bash
# Apache virtual host (recommended)
# Or use PHP built-in server:
php spark serve --port 8080
```

### Building Almond Template

```bash
cd almond-template
npm install
npm run dev      # Development with hot reload
npm run build    # Production build
```

### Code Style

- **PHP:** PSR-12
- **Controllers:** Thin, use services for business logic
- **Services:** No direct request/response access
- **Views:** Escape all output with `esc()`
- **Models:** Define `allowedFields` explicitly

---

## 📄 License

This project is open-sourced software licensed under the [MIT License](LICENSE).

---

## 🙏 Credits

- **CodeIgniter** - PHP Framework
- **TailwindCSS** - Utility-first CSS
- **Alpine.js** - Lightweight JavaScript
- **Flowbite** - UI Components
- **PHPMailer** - Email sending

---

## 📞 Support

- **Issues:** [GitHub Issues](https://github.com/yourusername/almond-kanban/issues)
- **Documentation:** See `AGENTS.md` for developer notes
- **Security:** Report vulnerabilities via email

---

## 🎯 Roadmap

### Phase 8: Nice-to-Have
- [ ] Task comments
- [ ] Task attachments
- [ ] Activity log/audit trail
- [ ] Project templates
- [ ] Export projects (ZIP)
- [ ] Dark mode toggle
- [ ] REST API for external integrations

### Future Versions
- [ ] Real-time updates (WebSockets)
- [ ] Team collaboration features
- [ ] Gantt chart view
- [ ] Time tracking
- [ ] Mobile app (React Native)

---

**Built with ❤️ using CodeIgniter + TailwindCSS + Alpine.js**

🌰 *"Simple, secure, self-hosted project management."*
