# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Running the project

Served by Apache (XAMPP or Laragon), or by `php -S localhost:8081 dev-router.php` — no build step. Needs PHP 8.2+. Run `composer install` (`--no-dev` on a live host) and `npm install` first.

**Tests**: `composer test` (PHPUnit, in `tests/`). Needs MySQL running; it creates and wipes its own `blog_test` database, set through the `BLOG_TEST_*` variables in `tests/config.php`.

- **URL**: `http://localhost/Blog_System/`
- **Database**: MySQL at `localhost`, dbname `blog`, user `root`, no password
- **Config**: `src/app/core/config.php` — defines `ROOT`, `FILELOAD`, `MAIL_FROM` and the DB constants. The values above are defaults; override them in the git-ignored `config.local.php`
- **Schema**: `tests/schema.sql` — drops every table first, so never run it on a database with real data. `accounts.dob` there is still a `TIMESTAMP`; the live column is `DATE NULL`

`node_modules/` contains Bootstrap 5 and icon fonts, referenced directly by path in views.

## Request lifecycle

```
.htaccess           rewrites all non-file requests to index.php?url=<path>
index.php           session_start(), loads vendor/autoload.php + config.php, calls App::loadController()
App::loadController()  splits $GET["url"] on "/", maps first segment to Blog\Controllers\<Name>, calls index()
Controller::view()  extract($data) into scope, require src/app/views/<name>.view.php
```

The default controller when no URL segment is given is `Blog\Controllers\Home`. Unknown controllers resolve to `Blog\Controllers\_404`.

## Namespaces and autoloading

PSR-4 via Composer (`composer.json`):
- `Blog\Core\` → `src/app/core/`
- `Blog\Controllers\` → `src/app/controllers/`
- `Blog\Models\` → `src/app/models/`

## Constants

Defined in `src/app/core/config.php`:
- `ROOT` — full HTTP URL with trailing slash (e.g. `http://localhost/Blog_System/`). Use for redirects and asset URLs in HTML.
- `FILELOAD` — filesystem path to `src/public/` with trailing slash. Use for `include`/`require` of components and for file writes.

## Database trait — critical behavior

`Database` is a trait (not a class) in `src/app/core/Database.php`, used by `Model`. Its only public method is `get_row($sql, $data = [])`.

**`get_row` always fetches with `PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, static::class`.**

This means every query — regardless of what table it hits — returns objects of the *calling model's class*. When `PostModel` calls `get_row("SELECT * FROM comments ...")`, the results are `PostModel` objects. Columns that don't match a private property on that class become **public dynamic properties**, accessible directly (e.g. `$c->author`, `$c->body`) rather than through getters.

`get_row` returns `false` (not an empty array) when there are no results.

## Models

Each model extends `Model` (which uses the `Database` trait) and declares private properties whose names **must exactly match the DB column names**. All access is through hand-written getters.

`Model` provides:
- `findById($id, $table)` — returns array of objects or false
- `deleteById($id, $table)` — DELETE by id
- `where($data, $data_not)` — builds a simple WHERE clause (basic, not fully implemented)

## Rendering components from models

`PostModel` has two rendering methods that `include` card components directly, injecting variables into scope:

- `genPosts(bool $admin, ?array $posts, array $feedQuery)` — loops posts, sets `$post_id`, `$title`, `$post_content`, `$src`, `$likes`, `$category`, `$commentCount`, `$liked`, `$saved`, `$authorName`, `$isAuthorAdmin`, `$delete`, then `include`s `post_card.php`
- `genPost(int $id)` — sets `$post_id`, `$title`, `$contentHtml` (Markdown rendered by `PostFormatter`, already safe to print), `$src`, `$likes`, `$commentCount`, `$authorName`, `$liked`, `$category`, `$date`, `$wordCount`, `$readTime`, then `include`s `single_card.php`

Components in `src/public/components/` receive variables purely through the `include` scope of the method that includes them. IDE "undefined variable" warnings on component files are false positives.

## Views

`Controller::view($name, $data)` resolves to `src/app/views/<name>.view.php` and `extract($data)` before requiring it.

View subdirectories:
- `dashboard/` — full-page views for authenticated dashboard sections (overview, news, history, saved, profile, settings, help). Each includes `dash_nav.php` and Bootstrap JS.
- `post/` — `singlePost.view.php`
- `Auth/` — Login, SignUp, ForgotPassword, ResetPassword, logout
- Root — `home.view.php`, `404.view.php`

## Auth and sessions

`news` and `SinglePost` are readable without an account (`$user` is null there); every write action calls `authGuard()`.

- `$_SESSION['id']` — logged-in user's account ID
- `$_SESSION['status']` — `"admin"` or absent/other for regular users

Passwords are hashed with `password_hash()` and checked with `password_verify()`. Never store or compare them as plain text. `LoginThrottle` blocks an account and address for 15 minutes after five wrong passwords.

`Blog\Core\Auth` handles sign-in, the 30-day "Remember me" cookie and password-reset links. Cookies and links are signed with the key in `src/app/core/secret.local.php` (created on first use, git-ignored), not stored in the database. Reset emails go out through PHP `mail()` from `MAIL_FROM` in the config.

Admin check pattern used throughout: `$isAdmin = isset($_SESSION['status']) && $_SESSION['status'] === 'admin'`

## Database schema

The live schema:

| Table | Key columns |
|---|---|
| `accounts` | `id`, `name`, `email`, `pass`, `gender`, `dob`, `profession`, `bio`, `status`, `avatar`, `avatar_style` |
| `posts` | `id`, `title`, `content`, `excerpt`, `image_name`, `category_id`, `user_id`, `created_at` |
| `comments` | `id`, `post_id`, `user_id`, `author`, `body`, `created_at` |
| `likes` | `post_id`, `user_id` |
| `category` | `id`, `name`, `created_at` |
| `saved_posts` | `post_id`, `user_id` |

Post images are stored on disk at `src/public/Posts/<filename>`.

## PRG pattern

All form submissions that mutate state (comments, settings, post creation) follow Post-Redirect-Get: handle the POST, then `header("Location: ...")` + `exit`. Success feedback is passed as `?msg=<key>` in the redirect URL.
