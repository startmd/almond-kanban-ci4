<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Almond') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <script src="<?= base_url('assets/js/app.js') ?>" defer></script>
</head>
<body class="bg-almond-50 min-h-screen flex flex-col">

    <nav class="bg-surface border-b border-almond-200">
        <div class="max-w-screen-xl mx-auto px-4 py-3">
            <a href="/" class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-primary-500 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-sm">A</span>
                </div>
                <span class="self-center text-xl font-semibold whitespace-nowrap text-text-main">Almond</span>
            </a>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <?= $this->include('components/flash') ?>
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <?= $this->include('components/footer') ?>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
