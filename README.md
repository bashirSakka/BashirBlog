# BashirBlog
Blog System—A PHP MVC blog platform built from scratch on XAMPP Apache. Features post creation with image uploads, categories, comments, likes, saved posts, and separate user/admin dashboards. Uses a custom PSR-4 autoloaded architecture with a PDO database trait, Bootstrap 5 for the UI. No framework — just clean PHP with Composer autoloading.
# Blog System

A PHP-based blog platform built with a custom MVC architecture, served via XAMPP Apache. Supports post creation, categories, comments, likes, saved posts, and user/admin dashboards.

---

## Tech Stack

- **Backend**: PHP (custom MVC, PSR-4 autoloading via Composer)
- **Database**: MySQL
- **Frontend**: Bootstrap 5 and icon fonts (served from `node_modules/`)
- **Server**: XAMPP Apache (no build step required)

---

## Project Structure

```
Blog_System/
├── index.php                  # Entry point — bootstraps the app
├── .htaccess                  # Rewrites all requests to index.php
├── composer.json              # PSR-4 autoload config
├── package.json               # Bootstrap and icon fonts
├── dev-router.php             # Runs the blog on PHP's built-in server
├── tests/                     # PHPUnit tests and database schema
└── src/
    ├── app/
    │   ├── core/
    │   │   ├── config.php     # Default settings (override in config.local.php)
    │   │   ├── App.php        # Router — maps URL segments to controllers
    │   │   ├── Controller.php # Base controller with view() helper
    │   │   ├── Model.php      # Base model (uses Database trait)
    │   │   ├── Database.php   # PDO trait — get_row()
    │   │   └── Auth.php       # Sign-in, Remember me, password-reset links
    │   ├── controllers/       # One file per route (Home, News, SinglePost, Login…)
    │   ├── models/            # PostModel, UserModel, CategoryModel, StatsModel
    │   └── views/
    │       ├── home.view.php
    │       ├── 404.view.php
    │       ├── Auth/          # Login, SignUp, ForgotPassword, ResetPassword
    │       ├── post/          # singlePost.view.php
    │       └── dashboard/     # overview, news, history, saved, profile, settings, help
    └── public/
        ├── components/        # Reusable partials (post_card.php, single_card.php, dash_nav.php…)
        └── Posts/             # Uploaded post images stored here
```

---

## Setup

### Prerequisites

- Apache with `mod_rewrite`, and MySQL (XAMPP or Laragon both work)
- PHP 8.2 or newer
- Composer
- Node.js with npm (only to download Bootstrap and the icon fonts)

### Installation

1. Put the project in your web root as `Blog_System`: `htdocs/` for XAMPP, `www/` for Laragon.

2. Install the dependencies:
   ```bash
   composer install
   npm install
   ```

3. Create the database and its tables. **Only do this for a new, empty database: the schema file drops existing tables first.**
   ```bash
   mysql -u root -e "CREATE DATABASE blog CHARACTER SET utf8mb4;"
   mysql -u root blog -e "source tests/schema.sql"
   mysql -u root blog -e "ALTER TABLE accounts MODIFY dob DATE NULL DEFAULT NULL;"
   ```
   The last line lets birth dates be empty or earlier than 1970.

4. If your settings differ from the defaults, create `src/app/core/config.local.php` (see [Configuration](#configuration)).

5. Start Apache and MySQL, then open [http://localhost/Blog_System/](http://localhost/Blog_System/).

6. Sign up, then make yourself an admin and sign in again:
   ```sql
   UPDATE accounts SET status = 'admin' WHERE email = 'you@example.com';
   ```

### Without Apache

`dev-router.php` runs the blog on PHP's built-in server. Set `ROOT` to `http://localhost:8081/` in `config.local.php` first.

```bash
php -S localhost:8081 dev-router.php
```

### Tests

```bash
composer test
```

MySQL must be running. The tests create and wipe their own `blog_test` database and never touch `blog`. Set the `BLOG_TEST_*` environment variables listed in `tests/config.php` if your MySQL settings differ.

---

## Configuration

Defaults live in `src/app/core/config.php`. To change them, copy `config.local.example.php` to `config.local.php` in the same folder and edit the copy. Git ignores that file, so passwords stay out of the repo.

| Setting | Default | Description |
|---|---|---|
| `ROOT` | `http://localhost/Blog_System/` | Full site address with trailing slash, used for redirects and asset URLs |
| `DB_HOST` | `localhost` | For another port, use `127.0.0.1;port=3308` |
| `DB_NAME` | `blog` | |
| `DB_USER` | `root` | |
| `DB_PASS` | (empty) | |
| `MAIL_FROM` | `no-reply@localhost` | Sender of password-reset emails, which need a server that can send mail |

`FILELOAD`, the filesystem path to `src/public/`, is set automatically.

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
| `accounts` | `id`, `name`, `email`, `pass`, `gender`, `dob`, `profession`, `bio`, `status`, `avatar`, `avatar_style` |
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

Passwords are hashed with PHP's `password_hash()` and checked with `password_verify()`. Five wrong passwords for an account from the same address block it for 15 minutes.

Anyone can read posts. Writing, commenting, liking and saving need an account.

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
