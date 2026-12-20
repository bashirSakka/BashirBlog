<?php
// Control characters are not allowed in XML, even escaped.
$e = fn($text) => htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $text), ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE);
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:dc="http://purl.org/dc/elements/1.1/">
<channel>
<title>The.Blog</title>
<link><?= $e(ROOT) ?></link>
<description>The latest stories and opinions on The.Blog.</description>
<atom:link href="<?= $e(ROOT) ?>feed.xml" rel="self" type="application/rss+xml"/>
<?php foreach ($posts as $post): $url = ROOT . 'SinglePost?post_id=' . $post->getId(); ?>
<item>
<title><?= $e($post->getTitle()) ?></title>
<link><?= $e($url) ?></link>
<guid><?= $e($url) ?></guid>
<pubDate><?= (new DateTime($post->getCreatedAt()))->format(DATE_RSS) ?></pubDate>
<dc:creator><?= $e($post->author_name ?? 'Unknown') ?></dc:creator>
<category><?= $e($post->category_name ?? 'Uncategorized') ?></category>
<description><?= $e($post->getExcerpt()) ?></description>
</item>
<?php endforeach; ?>
</channel>
</rss>
