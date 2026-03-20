<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-8">
    <h1 class="text-2xl font-bold text-text-main">Activity Log</h1>
    <p class="text-text-muted mt-1">Recent activity across your projects</p>
</div>

<div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
    <?php if (empty($activity)): ?>
        <div class="p-12 text-center">
            <svg class="w-16 h-16 text-text-muted mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-text-muted">No activity yet</p>
        </div>
    <?php else: ?>
        <div class="divide-y divide-almond-200">
            <?php foreach ($activity as $item): ?>
            <div class="p-4 hover:bg-almond-50 transition-colors">
                <div class="flex items-start space-x-3">
                    <?php
                    $iconColor = 'bg-blue-100 text-blue-600';
                    $iconPath = 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z';
                    if (str_contains($item['action'], 'created')) {
                        $iconColor = 'bg-green-100 text-green-600';
                        $iconPath = 'M12 4v16m8-8H4';
                    } elseif (str_contains($item['action'], 'deleted')) {
                        $iconColor = 'bg-red-100 text-red-600';
                        $iconPath = 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16';
                    } elseif (str_contains($item['action'], 'moved')) {
                        $iconColor = 'bg-yellow-100 text-yellow-600';
                        $iconPath = 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4';
                    } elseif (str_contains($item['action'], 'updated')) {
                        $iconColor = 'bg-yellow-100 text-yellow-600';
                        $iconPath = 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z';
                    } elseif (str_contains($item['action'], 'login')) {
                        $iconColor = 'bg-primary-100 text-primary-600';
                        $iconPath = 'M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1';
                    } elseif (str_contains($item['action'], 'uploaded')) {
                        $iconColor = 'bg-blue-100 text-blue-600';
                        $iconPath = 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12';
                    }
                    ?>
                    <div class="w-8 h-8 <?= $iconColor ?> rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $iconPath ?>"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-text-main"><?= esc($item['description']) ?></p>
                        <div class="flex items-center space-x-3 mt-1">
                            <span class="text-xs text-text-muted"><?= esc($item['email']) ?></span>
                            <span class="text-xs text-text-muted">&bull;</span>
                            <span class="text-xs text-text-muted"><?= time_ago($item['created_at']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
