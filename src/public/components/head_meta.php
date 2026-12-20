<?php
// Title and preview tags for public pages, from $meta: title, description, url and optionally image, type, noindex.
$e = fn($text) => htmlspecialchars((string) $text);
?>
<title><?= $e($meta['title'] ? $meta['title'] . ' — The.Blog' : 'The.Blog') ?></title>
    <meta name="description" content="<?= $e($meta['description']) ?>">
    <?php if (!empty($meta['noindex'])): ?>
    <meta name="robots" content="noindex">
    <?php endif; ?>
    <link rel="canonical" href="<?= $e($meta['url']) ?>">
    <link rel="alternate" type="application/rss+xml" title="The.Blog" href="<?= ROOT ?>feed.xml">
    <meta property="og:site_name" content="The.Blog">
    <meta property="og:type" content="<?= $e($meta['type'] ?? 'website') ?>">
    <meta property="og:title" content="<?= $e($meta['title'] ?: 'The.Blog') ?>">
    <meta property="og:description" content="<?= $e($meta['description']) ?>">
    <meta property="og:url" content="<?= $e($meta['url']) ?>">
    <?php if (!empty($meta['image'])): ?>
    <meta property="og:image" content="<?= $e($meta['image']) ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="<?= ($meta['type'] ?? '') === 'article' ? 'summary_large_image' : 'summary' ?>">
