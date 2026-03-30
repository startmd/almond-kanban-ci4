<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-text-main">Projects</h1>
        <p class="text-text-muted mt-1">Manage all your projects</p>
    </div>
    <a href="<?= site_url('projects/create') ?>" class="mt-4 md:mt-0 bg-primary-500 hover:bg-primary-600 text-white font-medium px-5 py-2.5 rounded-lg transition-colors flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        <span>New Project</span>
    </a>
</div>

<?php if (empty($projects)): ?>
    <div class="bg-surface rounded-xl border border-almond-200 p-12 text-center">
        <svg class="w-16 h-16 text-text-muted mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
        </svg>
        <h3 class="text-lg font-medium text-text-main mb-2">No Projects Yet</h3>
        <p class="text-text-muted mb-6">Create your first project to get started.</p>
        <a href="<?= site_url('projects/create') ?>" class="inline-block px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
            Create Project
        </a>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($projects as $project): ?>
            <div class="bg-surface rounded-xl border border-almond-200 shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <?php if (!empty($project['logo_path'])): ?>
                                <img src="<?= base_url('uploads/' . $project['logo_path']) ?>" alt="Logo" class="w-12 h-12 rounded-lg object-cover">
                            <?php else: ?>
                                <div class="w-12 h-12 bg-almond-100 rounded-lg flex items-center justify-center">
                                    <span class="text-primary-500 font-bold text-lg"><?= strtoupper(substr($project['name'], 0, 1)) ?></span>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h3 class="font-semibold text-text-main"><?= esc($project['name']) ?></h3>
                                <p class="text-sm text-text-muted"><?= esc($project['excerpt']) ?></p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 <?= get_project_status_color($project['progress_score']) ?> text-xs font-medium rounded-full">
                            <?= get_project_status($project['progress_score']) ?>
                        </span>
                    </div>
                    
                    <div class="mb-4">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-text-muted">Progress</span>
                            <span class="font-medium text-text-main"><?= $project['progress_score'] ?>%</span>
                        </div>
                        <div class="w-full bg-almond-100 rounded-full h-2">
                            <div class="bg-primary-500 h-2 rounded-full" style="width: <?= $project['progress_score'] ?>%"></div>
                        </div>
                    </div>

                    <p class="text-sm text-text-muted mb-4 line-clamp-2"><?= esc($project['description']) ?></p>
                </div>
                <div class="px-6 py-3 bg-almond-50 border-t border-almond-200 flex items-center justify-between">
                    <span class="text-xs text-text-muted">Updated <?= time_ago($project['updated_at']) ?></span>
                    <div class="flex items-center space-x-3">
                        <a href="<?= site_url('kanban/' . $project['id']) ?>" class="text-primary-500 hover:text-primary-600 text-sm font-medium">Kanban</a>
                        <a href="<?= site_url('projects/' . $project['id'] . '/edit') ?>" class="text-text-muted hover:text-text-main text-sm font-medium">Edit</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
