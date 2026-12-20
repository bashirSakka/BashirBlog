<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page not found</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap"
        rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        min-height: 100vh;
        background: var(--bg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--font-body);
    }

    .p404-inner {
        text-align: center;
        max-width: 460px;
        padding: 2rem 1.5rem;
    }

    .p404-illustration {
        margin: 0 auto 2rem;
        width: 220px;
    }

    .p404-number {
        font-family: var(--font-head);
        font-size: 96px;
        font-weight: 800;
        letter-spacing: -4px;
        color: var(--blue-deep);
        line-height: 1;
    }

    .p404-number::after {
        content: '';
        display: block;
        height: 4px;
        background: var(--blue-light);
        border-radius: 4px;
        margin-top: 4px;
    }

    .p404-title {
        font-family: var(--font-head);
        font-size: 22px;
        font-weight: 700;
        color: var(--ink);
        margin: 16px 0 10px;
    }

    .p404-desc {
        font-size: 15px;
        color: var(--muted);
        line-height: 1.65;
        margin: 0 0 2rem;
    }

    .p404-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .p404-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--blue-deep);
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        padding: 11px 22px;
        border-radius: 50px;
        text-decoration: none;
        box-shadow: var(--shadow-btn);
        transition: background var(--transition), transform var(--transition);
    }

    .p404-btn-primary:hover {
        background: var(--blue-mid);
        transform: translateY(-2px);
    }

    .p404-btn-ghost {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--blue-deep);
        font-size: 14px;
        font-weight: 500;
        padding: 10px 22px;
        border-radius: 50px;
        text-decoration: none;
        border: 1.5px solid var(--blue-light);
        transition: background var(--transition), transform var(--transition);
    }

    .p404-btn-ghost:hover {
        background: var(--blue-light);
        transform: translateY(-2px);
    }

    .p404-dots {
        display: flex;
        justify-content: center;
        gap: 6px;
        margin-top: 2.5rem;
    }

    .p404-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--blue-light);
    }

    .p404-dot.active {
        background: var(--blue-deep);
        width: 20px;
        border-radius: 3px;
    }
    </style>
</head>

<body>
    <div class="p404-inner">

        <div class="p404-illustration">
            <svg viewBox="0 0 220 160" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="30" y="30" width="160" height="110" rx="14" fill="#eaf0ff" />
                <rect x="30" y="30" width="160" height="28" rx="14" fill="#c7d4ff" />
                <rect x="30" y="44" width="160" height="14" fill="#c7d4ff" />
                <circle cx="48" cy="44" r="6" fill="#2652ff" opacity="0.25" />
                <circle cx="66" cy="44" r="6" fill="#2652ff" opacity="0.15" />
                <circle cx="84" cy="44" r="6" fill="#2652ff" opacity="0.1" />
                <rect x="50" y="76" width="52" height="8" rx="4" fill="#c7d4ff" />
                <rect x="50" y="92" width="80" height="6" rx="3" fill="#dde5ff" />
                <rect x="50" y="104" width="64" height="6" rx="3" fill="#dde5ff" />
                <circle cx="162" cy="110" r="22" fill="#2652ff" />
                <text x="162" y="116" text-anchor="middle" font-family="Sora,sans-serif" font-size="16"
                    font-weight="800" fill="#fff">?</text>
            </svg>
        </div>

        <div class="p404-number">404</div>
        <h1 class="p404-title">Page not found</h1>
        <p class="p404-desc">Looks like this page went on a hike and forgot to come back. The link might be broken, or
            the page may have been removed.</p>

        <div class="p404-actions">
            <a href="index.php" class="p404-btn-primary">
                <i class="ti ti-home"></i> Back to home
            </a>
            <a href="javascript:history.back()" class="p404-btn-ghost">
                <i class="ti ti-arrow-left"></i> Go back
            </a>
        </div>

        <div class="p404-dots">
            <div class="p404-dot"></div>
            <div class="p404-dot active"></div>
            <div class="p404-dot"></div>
        </div>

    </div>
</body>

</html>