<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'PhpMicro') ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; background: #f5f5f5; color: #333; }
        header { background: #4f46e5; color: white; padding: 1rem 2rem; }
        header h1 { font-size: 1.4rem; }
        main { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        footer { text-align: center; padding: 2rem; color: #888; font-size: .85rem; }
    </style>
</head>
<body>
    <header>
        <h1>🚀 <?= htmlspecialchars($title ?? 'PhpMicro') ?></h1>
    </header>
    <main>
        <?= $content ?? '' ?>
    </main>
    <footer>PhpMicro Framework &mdash; feito com ❤️</footer>
</body>
</html>
