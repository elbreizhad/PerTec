<?php /** @var string $content */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaLoc</title>
    <link rel="stylesheet" href="<?= asset('/assets/style.css') ?>">
</head>
<body class="bare">
<div class="auth-box">
    <h1 class="auth-brand">🏠 MaLoc</h1>
    <?php foreach ((flash() ?: []) as $f): ?>
        <div class="flash flash-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
</div>
</body>
</html>
