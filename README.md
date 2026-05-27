# BashirBlog
Blog System—A PHP MVC blog platform built from scratch on XAMPP Apache. Features post creation with image uploads, categories, comments, likes, saved posts, and separate user/admin dashboards. Uses a custom PSR-4 autoloaded architecture with a PDO database trait, Bootstrap 5 for the UI.No framework — just clean PHP with Composer autoloading.
# Blog System

A PHP-based blog platform built with a custom MVC architecture, served via XAMPP Apache. Supports post creation, categories, comments, likes, saved posts, and user/admin dashboards.

---

## Tech Stack

- **Backend**: PHP (custom MVC, PSR-4 autoloading via Composer)
- **Database**: MySQL
- **Frontend**: Bootstrap 5 (served from `node_modules/`)
- **Server**: XAMPP Apache (no build step required)

---

## Project Structure

```
Blog_System/
├── index.php                  # Entry point — bootstraps the app
├── .htaccess                  # Rewrites all requests to index.php
├── composer.json              # PSR-4 autoload config
├── blog (2).sql               # Partial DB dump (see Schema Notes)
├── node_modules/              # Bootstrap 5 CSS/JS only
└── src/
    ├── app/
    │   ├── core/
    │   │   ├── config.php     # ROOT, FILELOAD constants + DB credentials
    │   │   ├── App.php        # Router — maps URL segments to controllers
    │   │   ├── Controller.php # Base controller with view() helper
    │   │   ├── Model.php      # Base model (uses Database trait)
    │   │   └── Database.php   # PDO trait — get_row(), findById(), etc.
    │   ├── controllers/       # One file per route (Home, Post, Dashboard, Auth…)
    │   ├── models/            # PostModel, AccountModel, CommentModel, etc.
    │   └── views/
    │       ├── home.view.php
    │       ├── 404.view.php
    │       ├── Auth/          # Login, SignUp, logout
    │       ├── post/          # singlePost.view.php
    │       └── dashboard/     # overView, news, history, saved, profile, settings, help
    └── public/
        ├── components/        # Reusable partials (post_card.php, single_card.php, dash_nav.php…)
        └── Posts/             # Uploaded post images stored here
```

---

## Setup

### Prerequisites

- XAMPP (Apache + MySQL)
- PHP 7.4+
- Composer

### Installation

1. Clone or place the project under your XAMPP `htdocs`:
   ```
   htdocs/php_projects/Blog_System/
   ```

2. Install Composer dependencies:
   ```bash
   composer install
   ```

3. Create the `blog` database and import the schema:
   ```bash
   mysql -u root -e "CREATE DATABASE blog;"
   mysql -u root blog < "blog (2).sql"
   ```

4. **Manual schema additions** (not in the SQL dump — must be created manually):
   ```sql
   CREATE TABLE category (
     id INT AUTO_INCREMENT PRIMARY KEY,
     name VARCHAR(100) NOT NULL,
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   CREATE TABLE saved_posts (
     post_id INT NOT NULL,
     user_id INT NOT NULL,
     PRIMARY KEY (post_id, user_id)
   );

   ALTER TABLE accounts ADD COLUMN status VARCHAR(20) DEFAULT NULL;
   ```

5. Start Apache and MySQL from the XAMPP control panel.

6. Visit: [http://localhost:8080/php_projects/Blog_System/](http://localhost:8080/php_projects/Blog_System/)

---

## Configuration

All environment config lives in `src/app/core/config.php`:

| Constant | Description |
|---|---|
| `ROOT` | Full HTTP base URL with trailing slash — used for redirects and asset URLs |
| `FILELOAD` | Filesystem path to `src/public/` with trailing slash — used for `include`/`require` and file writes |
| DB constants | `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` |

Default DB credentials: host `localhost`, name `blog`, user `root`, no password.

---

## Request Lifecycle

```
Request
  └── .htaccess           rewrites to index.php?url=<path>
        └── index.php     session_start(), loads autoload + config, calls App::loadController()
              └── App     splits URL on "/", maps first segment → Blog\Controllers\<Name>::index()
                    └── Controller::view($name, $data)
                              extract($data) → require src/app/views/<name>.view.php
```

- No URL segment → `Blog\Controllers\Home`
- Unknown segment → `Blog\Controllers\_404`

---

## Database Schema

| Table | Key Columns |
|---|---|
| `accounts` | `id`, `name`, `email`, `pass`, `gender`, `dob`, `bio`, `skills`, `status` |
| `posts` | `id`, `title`, `content`, `excerpt`, `image_name`, `category_id`, `user_id`, `created_at` |
| `comments` | `id`, `post_id`, `user_id`, `author`, `body`, `created_at` |
| `likes` | `post_id`, `user_id` |
| `category` | `id`, `name`, `created_at` |
| `saved_posts` | `post_id`, `user_id` |

Post images are stored on disk at `src/public/Posts/<filename>`.

---

## Auth & Sessions

| Key | Value |
|---|---|
| `$_SESSION['id']` | Logged-in user's account ID |
| `$_SESSION['status']` | `"admin"` for admins; absent or other for regular users |

> ⚠️ **Passwords are stored and compared as plain text.** No hashing is implemented.

Admin check pattern:
```php
$isAdmin = isset($_SESSION['status']) && $_SESSION['status'] === 'admin';
```

---

## Key Patterns

### PRG (Post-Redirect-Get)

All mutating form submissions (comments, settings, post creation) follow PRG:
```php
// Handle POST, then redirect
header("Location: " . ROOT . "some/path?msg=success");
exit;
```

### Database Trait — Fetch Behavior

`get_row()` always uses `PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE` with `static::class`. This means every query returns objects of the *calling model's class*, regardless of the table queried. Columns that don't match a private property become public dynamic properties.

`get_row()` returns `false` (not an empty array) when there are no results.

### Component Rendering

`PostModel::genPosts()` and `PostModel::genPost()` inject variables into scope and `include` card components directly — IDE "undefined variable" warnings in component files are false positives.

---

## Namespaces

| Namespace | Path |
|---|---|
| `Blog\Core\` | `src/app/core/` |
| `Blog\Controllers\` | `src/app/controllers/` |
| `Blog\Models\` | `src/app/models/` |
