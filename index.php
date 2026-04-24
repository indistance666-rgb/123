<?php

declare(strict_types=1);

$contentFile = __DIR__ . '/content.json';
$contentRaw = file_exists($contentFile) ? file_get_contents($contentFile) : false;
$content = $contentRaw ? json_decode($contentRaw, true) : null;

if (!is_array($content)) {
    http_response_code(500);
    echo '内容配置无效，请检查 content.json';
    exit;
}

function slugify(string $text): string
{
    $text = trim($text);

    if ($text === '') {
        return 'section';
    }

    $slug = preg_replace('/[^\p{L}\p{N}]+/u', '-', $text);
    $slug = is_string($slug) ? trim($slug, '-') : '';

    return $slug !== '' ? strtolower($slug) : 'section';
}

$title = (string)($content['title'] ?? '我的图文单页');
$subtitle = (string)($content['subtitle'] ?? '一个可持续迭代的 PHP 图文页');
$description = (string)($content['description'] ?? $subtitle);
$baseUrl = rtrim((string)($content['base_url'] ?? ''), '/');
$path = strtok((string)($_SERVER['REQUEST_URI'] ?? '/index.php'), '?') ?: '/index.php';
$canonicalUrl = $baseUrl !== '' ? $baseUrl . $path : '';
$ogImage = (string)($content['og_image'] ?? '');
$sections = is_array($content['sections'] ?? null) ? $content['sections'] : [];

?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($canonicalUrl !== ''): ?>
        <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
        <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <?php if ($ogImage !== ''): ?>
        <meta property="og:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="hero" id="top">
    <div class="container">
        <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
</header>

<?php if (count($sections) > 0): ?>
<nav class="anchor-nav">
    <div class="container anchor-nav__inner">
        <?php foreach ($sections as $index => $section): ?>
            <?php
            $heading = (string)($section['heading'] ?? '未命名模块');
            $id = (string)($section['id'] ?? '');
            $anchor = $id !== '' ? slugify($id) : slugify($heading . '-' . (string)$index);
            ?>
            <a href="#<?= htmlspecialchars($anchor, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?>
            </a>
        <?php endforeach; ?>
    </div>
</nav>
<?php endif; ?>

<main class="container">
    <?php foreach ($sections as $index => $section): ?>
        <?php
        $heading = (string)($section['heading'] ?? '未命名模块');
        $text = (string)($section['text'] ?? '');
        $image = (string)($section['image'] ?? '');
        $alt = (string)($section['alt'] ?? $heading);
        $id = (string)($section['id'] ?? '');
        $anchor = $id !== '' ? slugify($id) : slugify($heading . '-' . (string)$index);
        $reverse = $index % 2 === 1 ? ' section--reverse' : '';
        ?>
        <section class="section<?= $reverse ?>" id="<?= htmlspecialchars($anchor, ENT_QUOTES, 'UTF-8') ?>">
            <div class="section__text">
                <h2><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h2>
                <p><?= nl2br(htmlspecialchars($text, ENT_QUOTES, 'UTF-8')) ?></p>
            </div>
            <?php if ($image !== ''): ?>
                <div class="section__image">
                    <img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <small>Powered by PHP · Step 2</small>
        <a href="#top">回到顶部 ↑</a>
    </div>
</footer>
</body>
</html>
