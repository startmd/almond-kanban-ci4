<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto">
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
                    <textarea name="description" required rows="3" id="description"
                              class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                              oninput="updateCharCount(this, 'desc-count', 10)"><?= old('description', $project['description']) ?></textarea>
                    <div class="flex items-center justify-between mt-1">
                        <p class="text-xs text-text-muted">Minimum 10 characters</p>
                        <p id="desc-count" class="text-xs text-green-600"><?= strlen($project['description']) ?>/10</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Branding -->
        <div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
            <div class="px-6 py-4 bg-almond-50 border-b border-almond-200">
                <h2 class="text-lg font-semibold text-text-main">Branding</h2>
                <p class="text-sm text-text-muted">Logo and favicon for your project</p>
            </div>
            <div class="p-6 space-y-5">
                <!-- Logo -->
                <div>
                    <label class="block text-sm font-medium text-text-main mb-2">Project Logo</label>
                    <div class="flex items-center space-x-4">
                        <div class="w-20 h-20 border-2 border-dashed border-almond-200 rounded-lg flex items-center justify-center bg-almond-50 overflow-hidden">
                            <?php if (!empty($project['logo_path'])): ?>
                                <img src="<?= base_url('uploads/' . $project['logo_path']) ?>" class="w-full h-full object-cover" id="logo-current">
                            <?php else: ?>
                                <svg class="w-8 h-8 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div>
                            <input type="file" name="logo" id="logo-input" accept="image/*" class="hidden">
                            <label for="logo-input" class="cursor-pointer px-4 py-2 bg-almond-100 hover:bg-almond-200 text-text-main text-sm font-medium rounded-lg transition-colors inline-block">Upload Logo</label>
                            <p class="text-xs text-text-muted mt-1">PNG, JPG up to 2MB</p>
                        </div>
                    </div>
                </div>
                <!-- Favicon -->
                <div>
                    <label class="block text-sm font-medium text-text-main mb-2">Favicon</label>
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 border-2 border-dashed border-almond-200 rounded-lg flex items-center justify-center bg-almond-50 overflow-hidden">
                            <?php if (!empty($project['favicon_path'])): ?>
                                <img src="<?= base_url('uploads/' . $project['favicon_path']) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <svg class="w-6 h-6 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div>
                            <input type="file" name="favicon" id="favicon-input" accept="image/*,.ico" class="hidden">
                            <label for="favicon-input" class="cursor-pointer px-4 py-2 bg-almond-100 hover:bg-almond-200 text-text-main text-sm font-medium rounded-lg transition-colors inline-block">Upload Favicon</label>
                            <p class="text-xs text-text-muted mt-1">ICO, PNG up to 500KB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Project Assets -->
        <div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
            <div class="px-6 py-4 bg-almond-50 border-b border-almond-200">
                <h2 class="text-lg font-semibold text-text-main">Project Assets</h2>
                <p class="text-sm text-text-muted">Optional files and resources</p>
            </div>
            <div class="p-6 space-y-5">
                <!-- Cover Image -->
                <div>
                    <label class="block text-sm font-medium text-text-main mb-2">Cover Image</label>
                    <div class="flex items-center space-x-4">
                        <div class="w-32 h-20 border-2 border-dashed border-almond-200 rounded-lg flex items-center justify-center bg-almond-50 overflow-hidden">
                            <?php if (!empty($project['cover_image_path'])): ?>
                                <img src="<?= base_url('uploads/' . $project['cover_image_path']) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <svg class="w-8 h-8 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div>
                            <input type="file" name="cover" id="cover-input" accept="image/*" class="hidden">
                            <label for="cover-input" class="cursor-pointer px-4 py-2 bg-almond-100 hover:bg-almond-200 text-text-main text-sm font-medium rounded-lg transition-colors inline-block">Upload Cover</label>
                            <p class="text-xs text-text-muted mt-1">1200x630 recommended</p>
                        </div>
                    </div>
                </div>
                <!-- ZIP Uploads -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-text-main mb-1.5">Landing Page (ZIP)</label>
                        <input type="file" name="landing_zip" id="landing-zip" accept=".zip" class="hidden" onchange="showFileName(this, 'landing-zip-name')">
                        <label for="landing-zip" class="cursor-pointer inline-flex items-center px-4 py-2 bg-brown-800 hover:bg-brown-900 text-cream-50 text-sm font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            Choose File
                        </label>
                        <p id="landing-zip-name" class="text-xs text-green-600 mt-1.5 hidden"></p>
                        <?php if (!empty($project['landing_zip_path'])): ?>
                            <p class="text-xs text-green-600 mt-1.5"><?= esc(basename($project['landing_zip_path'])) ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-text-main mb-1.5">Documentation (ZIP)</label>
                        <input type="file" name="doc_zip" id="doc-zip" accept=".zip" class="hidden" onchange="showFileName(this, 'doc-zip-name')">
                        <label for="doc-zip" class="cursor-pointer inline-flex items-center px-4 py-2 bg-brown-800 hover:bg-brown-900 text-cream-50 text-sm font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            Choose File
                        </label>
                        <p id="doc-zip-name" class="text-xs text-green-600 mt-1.5 hidden"></p>
                        <?php if (!empty($project['doc_zip_path'])): ?>
                            <p class="text-xs text-green-600 mt-1.5"><?= esc(basename($project['doc_zip_path'])) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documentation -->
        <div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
            <div class="px-6 py-4 bg-almond-50 border-b border-almond-200">
                <h2 class="text-lg font-semibold text-text-main">Documentation</h2>
                <p class="text-sm text-text-muted">Readme and demo information</p>
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">README Content</label>
                    <textarea name="readme" rows="6"
                              class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-primary-500"
                              placeholder="# Project Name&#10;&#10;Description here..."><?= old('readme', $project['readme_content']) ?></textarea>
                    <p class="text-xs text-text-muted mt-1">Markdown supported</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Demo Link</label>
                    <input type="url" name="demo_link" value="<?= old('demo_link', $project['demo_link']) ?>"
                           class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                           placeholder="https://demo.example.com">
                </div>
            </div>
        </div>

        <!-- Attachments -->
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

        <!-- Actions -->
        <div class="flex items-center justify-between pt-4">
            <a href="<?= site_url('projects/' . $project['id'] . '/delete') ?>" 
               onclick="return confirm('Are you sure you want to delete this project?')"
               class="px-6 py-2.5 text-sm font-medium text-red-600 hover:text-red-700 transition-colors">
                Delete Project
            </a>
            <div class="flex items-center space-x-4">
                <a href="<?= site_url('projects') ?>" class="px-6 py-2.5 text-sm font-medium text-text-muted hover:text-text-main transition-colors">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">Save Changes</button>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

<script>
function showFileName(input, targetId) {
    const el = document.getElementById(targetId);
    if (input.files[0]) {
        el.textContent = '\u2713 ' + input.files[0].name;
        el.classList.remove('hidden');
    }
}
function updateCharCount(textarea, countId, min) {
    const count = textarea.value.length;
    const el = document.getElementById(countId);
    el.textContent = count + '/' + min;
    if (count >= min) {
        el.className = 'text-xs text-green-600';
    } else {
        el.className = 'text-xs text-red-500';
    }
}
</script>
