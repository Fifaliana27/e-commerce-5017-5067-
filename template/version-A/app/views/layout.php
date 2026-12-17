<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars((string) ($titre ?? 'Accueil'), ENT_QUOTES, 'UTF-8') ?> - HexaShop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,400;1,9..144,600&amp;family=DM+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body{margin:0}
        a{color:inherit;text-decoration:none}
        a:hover{color:#B4472B}
    </style>
</head>
<body>
<div style="background:#F5EFE6;color:#1F1B16;font-family:'DM Sans',system-ui,sans-serif;line-height:1.5">
    <?= $header ?? '' ?>
    <?= $contenu ?? '' ?>
    <?= $footer ?? '' ?>
</div>
</body>
</html>