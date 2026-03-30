<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-text-main">Dashboard</h1>
        <p class="text-text-muted mt-1">Welcome back! Here's your project overview.</p>
    </div>
    <a href="<?= site_url('projects/create') ?>" class="mt-4 md:mt-0 bg-primary-500 hover:bg-primary-600 text-white font-medium px-5 py-2.5 rounded-lg transition-colors flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        <span>New Project</span>
    </a>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-surface rounded-xl p-6 border border-almond-200 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-text-muted">Total Projects</p>
                <p class="text-3xl font-bold text-text-main mt-1"><?= $stats['total'] ?></p>
            </div>
            <div class="w-12 h-12 bg-almond-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-surface rounded-xl p-6 border border-almond-200 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-text-muted">In Progress</p>
                <p class="text-3xl font-bold text-text-main mt-1"><?= $stats['in_progress'] ?></p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-surface rounded-xl p-6 border border-almond-200 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-text-muted">Completed</p>
                <p class="text-3xl font-bold text-text-main mt-1"><?= $stats['completed'] ?></p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-surface rounded-xl p-6 border border-almond-200 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-text-muted">Pending Tasks</p>
                <p class="text-3xl font-bold text-text-main mt-1"><?= $stats['pending_tasks'] ?></p>
            </div>
            <div class="w-12 h-12 bg-yellow-50 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Task Stats Ribbon -->
<div class="grid grid-cols-4 gap-4 mb-8">
    <div class="bg-primary-500 rounded-xl p-5 text-center">
        <p class="text-sm text-white">Total Tasks</p>
        <p class="text-2xl font-bold text-white mt-1"><?= $stats['total_tasks'] ?></p>
    </div>
    <div class="bg-green-500 rounded-xl p-5 text-center">
        <p class="text-sm text-white">Done Today</p>
        <p class="text-2xl font-bold text-white mt-1"><?= $stats['done_today'] ?></p>
    </div>
    <div class="bg-blue-500 rounded-xl p-5 text-center">
        <p class="text-sm text-white">In Progress</p>
        <p class="text-2xl font-bold text-white mt-1"><?= $stats['in_progress_tasks'] ?></p>
    </div>
    <div class="bg-gray-800 rounded-xl p-5 text-center">
        <p class="text-sm text-white">Pending</p>
        <p class="text-2xl font-bold text-white mt-1"><?= $stats['pending_tasks'] ?></p>
    </div>
</div>

<!-- Projects Grid -->
<div class="mb-8">
    <?php if (!empty($projects)): ?>
    <h2 class="text-lg font-semibold text-text-main mb-4">Your Projects</h2>
    <?php endif; ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-start">
        <?php foreach (array_slice($projects, 0, 6) as $project): ?>
        <div class="bg-surface rounded-xl border border-almond-200 shadow-sm hover:shadow-md transition-shadow overflow-hidden">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <?php if (!empty($project['logo_path'])): ?>
                            <img src="<?= base_url('uploads/' . $project['logo_path']) ?>" alt="Logo" class="w-12 h-12 rounded-lg object-cover">
                        <?php else: ?>
                            <div class="w-12 h-12 bg-almond-100 rounded-lg flex items-center justify-center">
                                <span class="text-xl font-bold text-primary-500"><?= strtoupper(substr($project['name'], 0, 1)) ?></span>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h3 class="font-semibold text-text-main"><?= esc($project['name']) ?></h3>
                            <p class="text-sm text-text-muted"><?= esc(truncate($project['excerpt'], 30)) ?></p>
                        </div>
                    </div>
                    <?php
                    $progressClass = 'bg-green-100 text-green-700';
                    $progressLabel = 'Completed';
                    if ($project['progress_score'] < 100) {
                        $progressClass = 'bg-blue-100 text-blue-700';
                        $progressLabel = 'In Progress';
                    }
                    if ($project['progress_score'] == 0) {
                        $progressClass = 'bg-yellow-100 text-yellow-700';
                        $progressLabel = 'Pending';
                    }
                    ?>
                    <span class="px-2.5 py-1 <?= $progressClass ?> text-xs font-medium rounded-full"><?= $progressLabel ?></span>
                </div>
                <div class="mb-4">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-text-muted">Progress</span>
                        <span class="font-medium text-text-main"><?= format_percent($project['progress_score']) ?></span>
                    </div>
                    <div class="w-full bg-almond-100 rounded-full h-2">
                        <div class="<?= $project['progress_score'] >= 100 ? 'bg-green-500' : 'bg-primary-500' ?> h-2 rounded-full" style="width: <?= min($project['progress_score'], 100) ?>%"></div>
                    </div>
                </div>
                <?php if (!empty($project['column_distribution'])): ?>
                <div class="flex flex-wrap gap-1.5 mb-4">
                    <?php foreach ($project['column_distribution'] as $col): ?>
                    <?php if ($col['count'] > 0): ?>
                    <span class="px-2 py-0.5 <?= get_column_pill_color($col['title']) ?> text-xs font-medium rounded-full"><?= esc($col['title']) ?>: <?= $col['count'] ?></span>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-text-muted">Updated <?= time_ago($project['updated_at']) ?></span>
                </div>
            </div>
            <div class="px-6 py-3 bg-almond-50 border-t border-almond-200 flex items-center justify-between">
                <a href="<?= site_url('projects/' . $project['id'] . '/edit') ?>" class="text-text-muted hover:text-text-main text-sm font-medium">Edit</a>
                <a href="<?= site_url('kanban/' . $project['id']) ?>" class="text-primary-500 hover:text-primary-600 text-sm font-medium">View Board &rarr;</a>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (empty($projects)): ?>
        <!-- Ghost card matching project card structure -->
        <div class="bg-surface rounded-xl border border-almond-200 border-dashed shadow-sm hover:shadow-md transition-shadow overflow-hidden">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-almond-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-text-main">No projects yet</h3>
                            <p class="text-sm text-text-muted">Create your first project</p>
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-text-muted">Progress</span>
                        <span class="font-medium text-text-muted">--</span>
                    </div>
                    <div class="w-full bg-almond-100 rounded-full h-2">
                        <div class="bg-almond-200 h-2 rounded-full" style="width: 0%"></div>
                    </div>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-text-muted">Get started by adding a project</span>
                </div>
            </div>
            <div class="px-6 py-3 bg-almond-50 border-t border-almond-200 flex items-center justify-center">
                <a href="<?= site_url('projects/create') ?>" class="bg-primary-500 hover:bg-primary-600 text-white font-medium px-5 py-2.5 rounded-lg transition-colors inline-flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Create Project</span>
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
