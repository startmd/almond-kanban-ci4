<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-text-main">Edit Project</h1>
        <p class="text-text-muted mt-1">Update project details and track completion</p>
    </div>

    <!-- Progress Bar -->
    <div class="bg-surface rounded-xl border border-almond-200 p-6 mb-6">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-semibold text-text-main">Project Completion</h2>
            <span class="text-2xl font-bold <?= $progress >= 100 ? 'text-green-500' : 'text-primary-500' ?>"><?= $progress ?>%</span>
        </div>
        <div class="w-full bg-almond-100 rounded-full h-3">
            <div class="h-3 rounded-full transition-all duration-500 <?= $progress >= 100 ? 'bg-green-500' : 'bg-primary-500' ?>" style="width: <?= $progress ?>%"></div>
        </div>
    </div>

    <form action="<?= site_url('projects/' . $project['id'] . '/update') ?>" method="post" enctype="multipart/form-data" class="space-y-6">
        <?= csrf_field() ?>

        <!-- Basic Info -->
        <div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
            <div class="px-6 py-4 bg-almond-50 border-b border-almond-200">
                <h2 class="text-lg font-semibold text-text-main">Basic Information</h2>
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Project Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required value="<?= old('name', $project['name']) ?>"
                           class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required value="<?= old('title', $project['title']) ?>"
                           class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Description <span class="text-red-500">*</span></label>
                    <textarea name="description" required rows="3"
                              class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"><?= old('description', $project['description']) ?></textarea>
                </div>
            </div>
        </div>

        <!-- Optional Assets -->
        <div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
            <div class="px-6 py-4 bg-almond-50 border-b border-almond-200">
                <h2 class="text-lg font-semibold text-text-main">Optional Assets</h2>
                <p class="text-sm text-text-muted">Add these to increase completion percentage</p>
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-text-main mb-2">Cover Image</label>
                    <input type="file" name="cover" accept="image/*"
                           class="w-full px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <?php if (!empty($project['cover_image_path'])): ?>
                        <p class="text-xs text-green-600 mt-1">✓ Current: <?= esc($project['cover_image_path']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-text-main mb-1">Landing Page (ZIP)</label>
                        <input type="file" name="landing_zip" accept=".zip"
                               class="w-full px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-text-main mb-1">Documentation (ZIP)</label>
                        <input type="file" name="doc_zip" accept=".zip"
                               class="w-full px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">README Content</label>
                    <textarea name="readme" rows="4"
                              class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-primary-500"><?= old('readme', $project['readme_content']) ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Demo Link</label>
                    <input type="url" name="demo_link" value="<?= old('demo_link', $project['demo_link']) ?>"
                           class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                           placeholder="https://demo.example.com">
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between pt-4">
            <a href="<?= site_url('projects/' . $project['id'] . '/delete') ?>" 
               onclick="return confirm('Are you sure you want to delete this project?')"
               class="px-6 py-2.5 text-sm font-medium text-red-600 hover:text-red-700 transition-colors">
                Delete Project
            </a>
            <div class="flex items-center space-x-4">
                <a href="<?= site_url('projects') ?>" class="px-6 py-2.5 text-sm font-medium text-text-muted hover:text-text-main transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                    Save Changes
                </button>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

<!-- Attachments Section -->
<div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
    <div class="px-6 py-4 bg-almond-50 border-b border-almond-200">
        <h2 class="text-lg font-semibold text-text-main">Attachments</h2>
        <p class="text-sm text-text-muted">Additional files for this project</p>
    </div>
    <div class="p-6">
        <div x-data="projectAttachments(<?= $project['id'] ?>)" class="space-y-4">
            <button @click="showUploadModal = true" type="button" class="w-full py-3 border-2 border-dashed border-almond-200 rounded-lg text-text-muted hover:text-primary-500 hover:border-primary-500 transition-colors flex items-center justify-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Add Attachment</span>
            </button>
            
            <div x-show="attachments.length > 0" class="space-y-2">
                <template x-for="attachment in attachments" :key="attachment.id">
                    <div class="flex items-center justify-between p-3 bg-almond-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span class="text-sm text-text-main" x-text="attachment.file_name"></span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <a :href="'<?= site_url('files') ?>/' + attachment.id + '/download'" class="text-xs text-primary-500 hover:text-primary-600">Download</a>
                            <button @click="deleteAttachment(attachment.id)" class="text-xs text-red-500 hover:text-red-600">Delete</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
