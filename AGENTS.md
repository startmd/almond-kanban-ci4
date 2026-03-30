# 🌰 AGENTS.md - Project Learnings & Mistakes

---

## 📖 About This Document

This file documents the **real lessons learned** while building the Almond Kanban project. It's written for future AI agents (or humans) who will work on this codebase. 

**Read this before making changes.** We made many mistakes so you don't have to.

---

## 🎯 Project Overview

**Stack:** CodeIgniter 4.5 + PHP 8.2 + TailwindCSS + Alpine.js + MySQL  
**Template:** Almond (external Vite build → static CSS/JS)  
**Architecture:** MVC + Services + Helpers + Filters  

---

## ⚠️ Critical Mistakes Made

### 1. Shell Script Heredoc Escaping

**Mistake:** Using `<<EOF` without quotes caused PHP variables to be stripped.

```bash
# ❌ WRONG - Variables get interpreted by shell
cat <<EOF > file.php
<?php
protected $table = 'users';  // $table becomes empty!
EOF

# ✅ CORRECT - Use quoted EOF
cat <<'EOF' > file.php
<?php
protected $table = 'users';  // Preserved correctly
EOF
```

**Impact:** Corrupted 5+ model files, wasted 2 debugging sessions.  
**Fix:** Always use `<<'EOF'` (with single quotes) for PHP files.

### 2. Typed Property Syntax Compatibility

**Mistake:** Used PHP 8.2+ typed properties in config files.

```php
// ❌ BROKE on some PHP 8.2 setups
public array $aliases = [...];

// ✅ Works everywhere
public $aliases = [...];
```

**Impact:** FilterException, couldn't load auth filter.  
**Fix:** Use traditional property declarations in Config files.

### 3. Route Order Matters

**Mistake:** Protected routes before public routes.

```php
// ❌ WRONG - /login gets caught by auth filter
$routes->get('/', 'Home::index', ['filter' => 'auth']);
$routes->get('login', 'Auth::login');

// ✅ CORRECT - Public routes first
$routes->get('login', 'Auth::login');
$routes->get('/', 'Home::index', ['filter' => 'auth']);
```

**Impact:** Login page returned 404, couldn't authenticate.  
**Fix:** Always define public routes before protected routes.

### 4. Dynamic Field Mapping Complexity

**Mistake:** Initially assumed form field names would map 1:1 to database columns in the dynamic field system.

**Impact:** File uploads for `cover` were failing because the DB column was `cover_image_path`.  
**Fix:** Implemented a explicit mapping array in `ProgressService` and `ProjectsController` to bridge form names to DB columns.

---

## ✅ What We Got Right

### 1. JSON-Driven Dynamic Fields
We decoupled the "Additional Details" section of projects into `app/Config/project_fields.json`. This allows adding new fields (text, file, url) with custom weights for progress calculation without changing any PHP logic.

### 2. Service-Layer Progress Calculation
`ProgressService` dynamically reads the JSON config and fixed fields to calculate weighted completion percentage. This ensures the dashboard, index, and edit pages always show consistent data.

### 3. Registration with Verification
Implemented a robust registration flow including:
- **Email Verification:** 24-hour tokens required for activation.
- **Login Blocking:** Prevents pending or suspended users from accessing the system.
- **Resend Logic:** Dynamic UI provides "Resend Verification" only when needed.

### 4. User Scoping Everywhere
All queries in `ProjectsController`, `KanbanController`, and `FilesController` strictly filter by `user_id`.

---

## 🧪 Testing Status

- **Unit Tests:** 14/14 Passing.
- **Coverage:** Includes `AuthService` (registration/login) and `ProgressService` (dynamic fields).
- **Manual Verification:** Email flow and dynamic field rendering verified in browser.

---

## 📋 Known Bugs & Tasks

| Bug/Task | Severity | Phase | Status |
|-----|----------|-------|--------|
| Drag-drop reloads page (not smooth) | Medium | 5 | ✅ Fixed |
| No task comments | Low | 8 | ✅ Done |
| Email configured for Mailpit | Medium | 2 | ✅ Done |
| Cascade delete verified | High | 4 | ✅ Fixed |
| PermissionService logic fixed | High | 7 | ✅ Done |
| CSRF missing in some AJAX | High | 7 | ✅ Fixed |

---

🌰 *"We made mistakes so you don't have to."*
