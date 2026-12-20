# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Running the project

Served by Apache (XAMPP or Laragon), or by `php -S localhost:8081 dev-router.php` — no build step. Needs PHP 8.2+. Run `composer install` first (`--no-dev` on a live host).

**Tests**: `composer test` (PHPUnit, in `tests/`). Needs MySQL running; it creates and wipes its own `blog_test` database, set through the `BLOG_TEST_*` variables in `tests/config.php`.

- **URL**: `http://localhost/Blog_System/`
- **Database**: MySQL at `localhost`, dbname `blog`, user `root`, no password
- **Config**: `src/app/core/config.php` — defines `ROOT`, `FILELOAD`, `MAIL_FROM`, `VERIFY_EMAIL` and the DB constants. The values above are defaults; override them in the git-ignored `config.local.php`
- **Schema**: `database/schema.sql` creates a new database and is also what the tests use. A schema change goes there and, as a step that is skipped when already done, in `database/upgrade.php` for existing blogs

Bootstrap 5 and the Tabler icons load from a CDN. `package.json` and `node_modules/` are not used by any page.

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

- `genPosts(bool $admin, array $posts, array $feedQuery)` — loops rows from `getFeedPage()`, sets `$post_id`, `$title`, `$post_content`, `$src`, `$likes`, `$category`, `$commentCount`, `$liked`, `$saved`, `$authorId`, `$authorName`, `$isAuthorAdmin`, `$delete`, then `include`s `post_card.php`
- `genPost(int $id)` — sets `$post_id`, `$title`, `$contentHtml` (Markdown rendered by `PostFormatter`, already safe to print), `$src`, `$likes`, `$commentCount`, `$authorId`, `$authorName`, `$isDraft`, `$liked`, `$category`, `$date`, `$wordCount`, `$readTime`, then `include`s `single_card.php`

Components in `src/public/components/` receive variables purely through the `include` scope of the method that includes them. IDE "undefined variable" warnings on component files are false positives.

## Views

`Controller::view($name, $data)` resolves to `src/app/views/<name>.view.php` and `extract($data)` before requiring it.

View subdirectories:
- `dashboard/` — full-page views for the dashboard sections (overview, users, news, author, history, saved, profile, settings, help). Each includes `dash_nav.php` and Bootstrap JS.
- `post/` — `singlePost.view.php`
- `Auth/` — Login, SignUp, ForgotPassword, ResetPassword, VerifyEmail, logout
- `xml/` — RSS feed and sitemap, reached as `feed.xml` and `sitemap.xml` through `App::ALIASES`

Public pages pass `$meta` to `components/head_meta.php` for the title and preview tags. Lists use `Pager` with `components/pagination.php`
- Root — `home.view.php`, `404.view.php`

## Auth and sessions

`news`, `Author` and `SinglePost` are readable without an account (`$user` is null there); every write action calls `authGuard()`, and posting and commenting call `verifiedGuard()`.

Drafts (`posts.is_draft = 1`) are visible only to their author. Any new query that lists posts publicly must filter them out.

`Auth::restore()` reloads the account on every request, so role changes, bans (`status = 'banned'`) and deletions take effect at once.

- `$_SESSION['id']` — logged-in user's account ID
- `$_SESSION['status']` — `"admin"` or absent/other for regular users

Passwords are hashed with `password_hash()` and checked with `password_verify()`. Never store or compare them as plain text. `LoginThrottle` blocks an account and address for 15 minutes after five wrong passwords.

`Blog\Core\Auth` handles sign-in, the 30-day "Remember me" cookie and the password-reset and email-confirmation links. Cookies and links are signed with the key in `src/app/core/secret.local.php` (created on first use, git-ignored), not stored in the database. Emails go out through `Mailer`, which uses PHP `mail()`, from `MAIL_FROM` in the config.

Admin check pattern used throughout: `$isAdmin = isset($_SESSION['status']) && $_SESSION['status'] === 'admin'`

## Database schema

The live schema:

| Table | Key columns |
|---|---|
| `accounts` | `id`, `name`, `email`, `pass`, `gender`, `dob`, `profession`, `bio`, `status`, `avatar`, `avatar_style`, `email_verified_at` |
| `posts` | `id`, `title`, `content`, `excerpt`, `image_name`, `category_id`, `user_id`, `is_draft`, `created_at` |
| `comments` | `id`, `post_id`, `user_id`, `author`, `body`, `created_at` |
| `likes` | `post_id`, `user_id` |
| `category` | `id`, `name`, `created_at` |
| `saved_posts` | `post_id`, `user_id` |

Post images are stored on disk at `src/public/Posts/<filename>`.

## PRG pattern

All form submissions that mutate state (comments, settings, post creation) follow Post-Redirect-Get: handle the POST, then `header("Location: ...")` + `exit`. Success feedback is passed as `?msg=<key>` in the redirect URL.
