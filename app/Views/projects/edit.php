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

        <!-- Core Information -->
        <div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
            <div class="px-6 py-4 bg-almond-50 border-b border-almond-200">
                <h2 class="text-lg font-semibold text-text-main">Core Information</h2>
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Project Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required value="<?= old('name', $project['name']) ?>"
                           class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Excerpt <span class="text-red-500">*</span></label>
                    <input type="text" name="excerpt" required value="<?= old('excerpt', $project['excerpt']) ?>"
                           class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                    <!-- Logo -->
                    <div>
                        <label class="block text-sm font-medium text-text-main mb-2">Project Logo</label>
                        <div class="flex items-center space-x-4">
                            <div class="w-32 h-32 max-w-full max-h-full border-2 border-dashed border-almond-200 rounded-lg flex shrink-0 items-center justify-center bg-almond-50 overflow-hidden">
                                <?php if (!empty($project['logo_path'])): ?>
                                    <img src="<?= base_url('uploads/' . $project['logo_path']) ?>" class="w-full h-full max-w-full max-h-full object-contain" id="logo-img">
                                <?php else: ?>
                                    <svg id="logo-placeholder" class="w-8 h-8 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <img id="logo-img" class="w-full h-full max-w-full max-h-full object-contain hidden">
                                <?php endif; ?>
                            </div>
                            <div>
                                <input type="file" name="logo" id="logo-input" accept="image/*" class="hidden" onchange="previewImage(this, 'logo')">
                                <label for="logo-input" class="cursor-pointer px-4 py-2 bg-almond-100 hover:bg-almond-200 text-text-main text-sm font-medium rounded-lg transition-colors inline-block text-center">Change Logo</label>
                            </div>
                        </div>
                    </div>
                    <!-- Favicon -->
                    <div>
                        <label class="block text-sm font-medium text-text-main mb-2">Favicon</label>
                        <div class="flex items-center space-x-4">
                            <div class="w-32 h-32 max-w-full max-h-full border-2 border-dashed border-almond-200 rounded-lg flex shrink-0 items-center justify-center bg-almond-50 overflow-hidden">
                                <?php if (!empty($project['favicon_path'])): ?>
                                    <img src="<?= base_url('uploads/' . $project['favicon_path']) ?>" class="w-full h-full max-w-full max-h-full object-contain" id="favicon-img">
                                <?php else: ?>
                                    <svg id="favicon-placeholder" class="w-6 h-6 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <img id="favicon-img" class="w-full h-full max-w-full max-h-full object-contain hidden">
                                <?php endif; ?>
                            </div>
                            <div>
                                <input type="file" name="favicon" id="favicon-input" accept="image/*,.ico" class="hidden" onchange="previewImage(this, 'favicon')">
                                <label for="favicon-input" class="cursor-pointer px-4 py-2 bg-almond-100 hover:bg-almond-200 text-text-main text-sm font-medium rounded-lg transition-colors inline-block text-center">Change Favicon</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic Fields -->
        <div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
            <div class="px-6 py-4 bg-almond-50 border-b border-almond-200">
                <h2 class="text-lg font-semibold text-text-main">Additional Details</h2>
            </div>
            <div class="p-6 space-y-6">
                <?php 
                $mapping = [
                    'cover' => 'cover_image_path',
                    'landing_zip' => 'landing_zip_path',
                    'doc_zip' => 'doc_zip_path',
                    'readme' => 'readme_content',
                    'demo_link' => 'demo_link',
                    'description' => 'description'
                ];
                ?>
                <?php foreach ($dynamicFields as $field): ?>
                    <?php $dbKey = $mapping[$field['name']] ?? $field['name']; ?>
                    <div>
                        <label class="block text-sm font-medium text-text-main mb-1.5">
                            <?= esc($field['label']) ?>
                            <?php if (strpos($field['validation'], 'required') !== false): ?>
                                <span class="text-red-500">*</span>
                            <?php endif; ?>
                        </label>

                        <?php if ($field['type'] === 'textarea'): ?>
                            <textarea name="<?= esc($field['name']) ?>" rows="4"
                                      class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"><?= old($field['name'], $project[$dbKey]) ?></textarea>

                        <?php elseif ($field['type'] === 'file'): ?>
                            <div class="flex items-center space-x-4">
                                <?php if (strpos($field['validation'], 'image') !== false): ?>
                                    <div id="<?= esc($field['name']) ?>-preview" class="w-32 h-32 max-w-full max-h-full border-2 border-dashed border-almond-200 rounded-lg flex shrink-0 items-center justify-center bg-almond-50 overflow-hidden">
                                        <?php if (!empty($project[$dbKey])): ?>
                                            <img src="<?= base_url('uploads/' . $project[$dbKey]) ?>" class="w-full h-full max-w-full max-h-full object-contain" id="<?= esc($field['name']) ?>-img">
                                        <?php else: ?>
                                            <svg id="<?= esc($field['name']) ?>-placeholder" class="w-6 h-6 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <img id="<?= esc($field['name']) ?>-img" class="w-full h-full max-w-full max-h-full object-contain hidden">
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <input type="file" name="<?= esc($field['name']) ?>" id="<?= esc($field['name']) ?>-input" 
                                           class="hidden" onchange="<?= strpos($field['validation'], 'image') !== false ? "previewImage(this, '" . esc($field['name'], 'js') . "')" : "showFileName(this, '" . esc($field['name'], 'js') . "-name')" ?>">
                                    <label for="<?= esc($field['name']) ?>-input" class="cursor-pointer px-4 py-2 bg-brown-800 hover:bg-brown-900 text-cream-50 text-sm font-medium rounded-lg transition-colors inline-block text-center">
                                        <?= !empty($project[$dbKey]) ? 'Change File' : esc($field['placeholder']) ?>
                                    </label>
                                    <p id="<?= esc($field['name']) ?>-name" class="text-xs text-green-600 mt-1.5 <?= !empty($project[$dbKey]) ? '' : 'hidden' ?>">
                                        <?= !empty($project[$dbKey]) ? esc(basename($project[$dbKey])) : '' ?>
                                    </p>
                                </div>
                            </div>

                        <?php else: ?>
                            <input type="<?= esc($field['type']) ?>" name="<?= esc($field['name']) ?>" 
                                   value="<?= old($field['name'], $project[$dbKey]) ?>"
                                   class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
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
                    <!-- Attachment list logic here (simplified for space) -->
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

<script>
function previewImage(input, type) {
    const file = input.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById(type + '-img');
            const placeholder = document.getElementById(type + '-placeholder');
            if (img) {
                img.src = e.target.result;
                img.classList.remove('hidden');
            }
            if (placeholder) placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
}
function showFileName(input, targetId) {
    const el = document.getElementById(targetId);
    if (input.files[0]) {
        el.textContent = input.files[0].name;
        el.classList.remove('hidden');
    }
}
</script>

<?= $this->endSection() ?>
