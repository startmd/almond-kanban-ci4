<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-text-main">Create New Project</h1>
        <p class="text-text-muted mt-1">Fill in the required details to get started</p>
    </div>

    <form action="<?= site_url('projects') ?>" method="post" enctype="multipart/form-data" class="space-y-6">
        <?= csrf_field() ?>

        <!-- Basic Info -->
        <div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
            <div class="px-6 py-4 bg-almond-50 border-b border-almond-200">
                <h2 class="text-lg font-semibold text-text-main">Basic Information</h2>
                <p class="text-sm text-text-muted">Required fields for your project</p>
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">
                        Project Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" required value="<?= old('name') ?>"
                           class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                           placeholder="e.g., E-Commerce Platform">
                    <?php if (isset($validation) && $validation->hasError('name')): ?>
                        <p class="text-xs text-red-600 mt-1"><?= $validation->getError('name') ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">
                        Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" required value="<?= old('title') ?>"
                           class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                           placeholder="e.g., Online Store with Payment Gateway">
                    <?php if (isset($validation) && $validation->hasError('title')): ?>
                        <p class="text-xs text-red-600 mt-1"><?= $validation->getError('title') ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">
                        Short Description <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description" required rows="3"
                              class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                              placeholder="Brief description of your project..."><?= old('description') ?></textarea>
                    <?php if (isset($validation) && $validation->hasError('description')): ?>
                        <p class="text-xs text-red-600 mt-1"><?= $validation->getError('description') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Branding -->
        <div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
            <div class="px-6 py-4 bg-almond-50 border-b border-almond-200">
                <h2 class="text-lg font-semibold text-text-main">Branding</h2>
                <p class="text-sm text-text-muted">Logo and favicon (required)</p>
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-text-main mb-2">
                        Project Logo <span class="text-red-500">*</span>
                    </label>
                    <input type="file" name="logo" required accept="image/*"
                           class="w-full px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <p class="text-xs text-text-muted mt-1">PNG, JPG up to 2MB</p>
                    <?php if (isset($validation) && $validation->hasError('logo')): ?>
                        <p class="text-xs text-red-600 mt-1"><?= $validation->getError('logo') ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-medium text-text-main mb-2">
                        Favicon <span class="text-red-500">*</span>
                    </label>
                    <input type="file" name="favicon" required accept="image/*,.ico"
                           class="w-full px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <p class="text-xs text-text-muted mt-1">ICO, PNG up to 500KB</p>
                    <?php if (isset($validation) && $validation->hasError('favicon')): ?>
                        <p class="text-xs text-red-600 mt-1"><?= $validation->getError('favicon') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end space-x-4 pt-4">
            <a href="<?= site_url('projects') ?>" class="px-6 py-2.5 text-sm font-medium text-text-muted hover:text-text-main transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                Create Project
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
