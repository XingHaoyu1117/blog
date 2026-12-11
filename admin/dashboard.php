<?php
require __DIR__.'/../inc/bootstrap.php';
require_admin();

$posts = load_json('posts.json', array());
$links = load_json('links.json', array());
$downloads = load_json('downloads.json', array());
$uploadDir = __DIR__ . '/../uploads';
$fileCount = 0;

if (is_dir($uploadDir)) {
    foreach (array_diff(scandir($uploadDir), array('.', '..')) as $entry) {
        $path = $uploadDir . '/' . $entry;
        if (is_file($path) && !is_link($path)) {
            $fileCount++;
        }
    }
}
?>
<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>DASHBOARD</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="container">
    <div class="card">
        <div class="status blink">● COMMAND CENTER ONLINE</div>
        <h1>TACTICAL DASHBOARD</h1>
        <div class="stats">
            <div class="stat"><b><?=count($posts)?></b><span>ARTICLES</span></div>
            <div class="stat"><b><?=$fileCount?></b><span>FILES</span></div>
            <div class="stat"><b><?=count($links)?></b><span>LINKS</span></div>
            <div class="stat"><b><?=count($downloads)?></b><span>DOWNLOADS</span></div>
        </div>
        <nav class="admin-nav">
            <a href="posts.php">[ ARTICLES ]</a>
            <a href="post_edit.php">[ NEW LOG ]</a>
            <a href="files.php">[ FILE MANAGER ]</a>
            <a href="settings.php">[ SETTINGS ]</a>
            <form method="post" action="logout.php" style="display:inline"><?=csrf_field()?><button type="submit">[ LOGOUT ]</button></form>
        </nav>
        <p><a href="../index.php">← RETURN TO SITE</a></p>
    </div>
</main>
</body>
</html>
