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

    <?= $this->include('components/navbar') ?>
    <?= $this->include('components/secondary-nav') ?>

    <main class="flex-grow pt-[120px] pb-10 px-4">
        <div class="<?= isset($wideLayout) && $wideLayout ? '' : 'max-w-screen-xl' ?> mx-auto" <?= isset($wideLayout) && $wideLayout ? 'style="max-width: 90%;"' : '' ?>>
            <?= $this->include('components/flash') ?>
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <?= $this->include('components/footer') ?>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
