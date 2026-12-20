<?= '<?xml version="1.0" encoding="UTF-8"?>' . "\n" ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<url><loc><?= htmlspecialchars(ROOT) ?></loc></url>
<url><loc><?= htmlspecialchars(ROOT) ?>news</loc></url>
<?php foreach ($posts as $post): ?>
<url><loc><?= htmlspecialchars(ROOT) ?>SinglePost?post_id=<?= (int) $post->getId() ?></loc></url>
<?php endforeach; ?>
<?php foreach ($authors as $id): ?>
<url><loc><?= htmlspecialchars(ROOT) ?>Author?id=<?= $id ?></loc></url>
<?php endforeach; ?>
</urlset>
