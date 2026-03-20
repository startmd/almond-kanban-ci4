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

---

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

---

### 3. Filter Registration via sed

**Mistake:** Tried to modify `Config/Filters.php` with sed.

```bash
# ❌ Fragile, breaks on special characters
sed -i "s|\$aliases = \[|\$aliases = ['auth' => ...|g"
```

**Impact:** Filter not registered, auth didn't work, 1 hour debugging.  
**Fix:** Write the complete file directly with cat heredoc.

---

### 4. Route Order Matters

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

---

### 5. File Deletion Was an Afterthought

**Mistake:** Built upload functionality first, deletion later.

```php
// ❌ Initial code - files never deleted
$this->projectModel->delete($id);

// ✅ Fixed - delete files first
foreach ($files as $path) {
    $this->fileService->delete($path);
}
$this->projectModel->delete($id);
```

**Impact:** Orphaned files on server, storage bloat.  
**Fix:** Always plan deletion logic when building upload features.

---

### 6. AJAX CSRF Tokens Forgotten

**Mistake:** First Kanban drag-drop didn't include CSRF.

```javascript
// ❌ BROKEN - 403 errors
fetch('/api/kanban/task/move', { method: 'POST' })

// ✅ WORKS - Include CSRF token
fetch('/api/kanban/task/move', {
    method: 'POST',
    body: new URLSearchParams({
        'csrf_token': '<?= csrf_hash() ?>'
    })
})
```

**Impact:** Drag-drop silently failed, tasks didn't move.  
**Fix:** Always include CSRF in AJAX requests when CSRF filter is global.

---

### 7. Testing Was Left for "Later"

**Mistake:** Built 7 phases without systematic testing.

**Impact:** 
- Unknown bugs in production code
- No test checklist for QA
- Features may break silently

**Fix:** Should have created test cases per phase. See **Testing Plan** below.

---

### 8. Error Handling Was Inconsistent

**Mistake:** Some controllers return views, some return JSON, some redirect.

```php
// ❌ Inconsistent
return view('error');
return $this->response->setJSON(['error' => '...']);
return redirect()->back();

// ✅ Consistent pattern
if ($this->request->isAJAX()) {
    return $this->response->setJSON([...]);
}
return redirect()->back()->with('error', '...');
```

**Impact:** Hard to debug, inconsistent user experience.  
**Fix:** Establish response patterns early, document them.

---

### 9. Database Cascade Deletes Not Tested

**Mistake:** Assumed foreign keys would clean up related records.

**Impact:** 
- Tasks may remain after project delete
- Attachments may orphan
- Storage not cleaned

**Fix:** Verify CASCADE DELETE in MySQL, test deletion flow.

---

### 10. No Environment Separation

**Mistake:** Same .env for dev and production.

**Impact:** 
- Debug toolbar in production (security risk)
- Error details exposed
- Session cookies not secure

**Fix:** Use `CI_ENVIRONMENT = production` for deploy, configure accordingly.

---

## ✅ What We Got Right

### 1. Layout System First
Building `layouts/main.php`, `layouts/auth.php`, and `components/*` before views saved hundreds of lines of duplication.

### 2. Services Over Fat Controllers
Business logic in `app/Services/` keeps controllers thin and testable.

### 3. User Scoping Everywhere
All queries filter by `user_id` - prevents data leakage between users.

### 4. Progress Service
Weighted progress calculation is reusable and testable.

### 5. FileService Abstraction
Single service handles all uploads - easy to add S3 later.

### 6. Alpine.js for Interactivity
Lightweight, no build step in production, works with CI4 views.

### 7. Separate Template Repo
Almond template can be reused for future projects.

---

## 🧪 Testing Plan (NOT YET DONE)

### Phase 2: Authentication
```
[ ] Login with valid credentials → redirects to dashboard
[ ] Login with invalid credentials → shows error
[ ] Login 6 times → rate limited
[ ] Logout → session destroyed, redirects to login
[ ] Access / without login → redirects to login
[ ] Forgot password → email sent (or success message)
[ ] Reset password with expired token → error
[ ] Reset password with valid token → success
```

### Phase 4: Projects
```
[ ] Create project with all required fields → success
[ ] Create project without logo → validation error
[ ] Upload 5MB logo → success
[ ] Upload 10MB logo → size error
[ ] Upload .exe file → type error
[ ] Edit project → old files deleted, new files uploaded
[ ] Delete project → all files deleted from disk
[ ] View another user's project → not found (permission)
```

### Phase 5: Kanban
```
[ ] Drag task to new column → DB updates, page reloads
[ ] Create task via modal → appears in column
[ ] Edit task → changes persist
[ ] Delete task → removed from DB
[ ] AJAX requests include CSRF → no 403 errors
[ ] Access kanban without project → redirect to create
```

### Phase 6: Files
```
[ ] Upload PDF → success
[ ] Upload 15MB file → size error
[ ] Download file → correct file, ownership verified
[ ] Download another user's file → 404
[ ] Delete file → removed from DB and disk
[ ] View attachments on project edit → lists correctly
```

### Phase 7: Security
```
[ ] CSRF token missing → 403 error
[ ] SQL injection in search → sanitized
[ ] XSS in project title → escaped
[ ] Session hijacking → IP match prevents
[ ] 404 page → custom template loads
[ ] 500 error → no stack trace in production
```

---

## 📋 Known Bugs (To Fix)

| Bug | Severity | Phase | Status |
|-----|----------|-------|--------|
| File upload doesn't show progress | Low | 6 | ⏳ Pending |
| Drag-drop reloads page (not smooth) | Medium | 5 | ⏳ Pending |
| No task comments | Low | 8 | ⏳ Not Started |
| Email not configured by default | Medium | 2 | ⏳ Pending |
| No pagination on files list | Low | 6 | ⏳ Pending |
| Mobile menu not implemented | Medium | 3 | ⏳ Pending |
| No activity log/audit trail | Low | 8 | ⏳ Not Started |
| Cascade delete not verified | High | 4 | ⏳ Pending |
| Rate limit cache not tested | High | 7 | ⏳ Pending |
| PermissionService not used in controllers | High | 7 | ⏳ Pending |

---

## 🔧 Refactoring Needed

### 1. API Response Standardization
```php
// Create a base API response trait
trait ApiResponse
{
    protected function success($data = []) {
        return $this->response->setJSON(['success' => true, ...$data]);
    }
    
    protected function error($message, $code = 400) {
        return $this->response->setStatusCode($code)
            ->setJSON(['success' => false, 'error' => $message]);
    }
}
```

### 2. Form Request Validation
```php
// Create validation classes instead of inline rules
class StoreProjectRequest extends FormRequest
{
    public function rules() {
        return [
            'name' => 'required|min_length[3]',
            'logo' => 'uploaded[logo]|max_size[logo,2048]'
        ];
    }
}
```

### 3. Event System for File Deletion
```php
// Instead of manual deletion in every controller
Events::on('project.deleted', function($project) {
    $this->fileService->deleteAll($project->files);
});
```

### 4. Queue for Email Sending
```php
// Don't block on email send
EmailJob::dispatch($user, $template);
```

---

## 📚 Code Style Guidelines

### Controllers
```php
✅ Use services for business logic
✅ Validate input at top of method
✅ Return consistent response types
✅ Check ownership/permissions early
❌ Don't put business logic in controllers
❌ Don't access $_POST directly
```

### Services
```php
✅ Single responsibility per service
✅ Return arrays or objects, not views
✅ Handle exceptions internally
✅ Log errors appropriately
❌ Don't access request/response directly
❌ Don't redirect or set flashdata
```

### Views
```php
✅ Use helpers for formatting
✅ Escape all output with esc()
✅ Keep logic minimal (use view cells if needed)
✅ Extend layouts, don't duplicate
❌ Don't query database in views
❌ Don't access $_SESSION directly
```

### Models
```php
✅ Define allowedFields explicitly
✅ Use timestamps
✅ Add validation rules if needed
✅ Add custom query methods
❌ Don't put business logic in models
❌ Don't handle file uploads in models
```

---

## 🚀 Deployment Checklist

```bash
# Environment
[ ] CI_ENVIRONMENT = production
[ ] app.baseURL = https://yourdomain.com
[ ] encryption.key is set
[ ] Database credentials updated

# Security
[ ] HTTPS enabled
[ ] Session cookies secure
[ ] CSRF enabled
[ ] DebugToolbar disabled
[ ] Error logging enabled

# Files
[ ] writable/ permissions (777)
[ ] uploads/ permissions (777)
[ ] .env not in git
[ ] .gitignore complete

# Database
[ ] Migrations run
[ ] Backup strategy configured
[ ] User has minimal privileges

# Monitoring
[ ] Error logs monitored
[ ] Uptime monitoring enabled
[ ] Database backup automated
```

---

## 🎓 Key Takeaways for Future Projects

1. **Test as you build** - Don't leave testing for "Phase 8"
2. **Quote your heredocs** - `<<'EOF'` not `<<EOF` for PHP files
3. **Write complete config files** - Don't sed-modify critical configs
4. **Plan deletion logic early** - File cleanup is hard to add later
5. **Standardize responses** - AJAX vs forms need consistent patterns
6. **Document assumptions** - Like route order, filter registration
7. **Use services** - Keep controllers thin from day one
8. **CSRF everywhere** - Include in AJAX from the start
9. **Verify cascade deletes** - Don't assume foreign keys work
10. **Security first** - Rate limiting, validation, permissions early

---

## 📞 For Future AI Agents

If you're working on this codebase:

1. **Read this file first** - Learn from our mistakes
2. **Run the test checklist** - Verify existing functionality
3. **Check SECURITY_CHECKLIST.md** - Don't introduce vulnerabilities
4. **Test in browser** - Don't trust code without manual testing
5. **Update this file** - Add new lessons as you find them

---

**Last Updated:** Phase 7 Completion  
**Project Status:** Feature Complete, Testing Pending  
**Next Priority:** Bug Fixes + Test Coverage

---

🌰 *"We made mistakes so you don't have to."*
