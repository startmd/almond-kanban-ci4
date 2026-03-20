<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-text-main">Create New Project</h1>
        <p class="text-text-muted mt-1">Fill in the required details to get started</p>
    </div>

    <form action="<?= site_url('projects') ?>" method="post" enctype="multipart/form-data" class="space-y-6">
        <?= csrf_field() ?>

        <!-- Basic Information -->
        <div class="bg-surface rounded-xl border border-almond-200 overflow-hidden">
            <div class="px-6 py-4 bg-almond-50 border-b border-almond-200">
                <h2 class="text-lg font-semibold text-text-main">Basic Information</h2>
                <p class="text-sm text-text-muted">Required fields for your project</p>
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Project Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required value="<?= old('name') ?>"
                           class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                           placeholder="e.g., E-Commerce Platform">
                    <?php if (isset($validation) && $validation->hasError('name')): ?>
                        <p class="text-xs text-red-600 mt-1"><?= $validation->getError('name') ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required value="<?= old('title') ?>"
                           class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                           placeholder="e.g., Online Store with Payment Gateway">
                    <?php if (isset($validation) && $validation->hasError('title')): ?>
                        <p class="text-xs text-red-600 mt-1"><?= $validation->getError('title') ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Short Description <span class="text-red-500">*</span></label>
                    <textarea name="description" required rows="3" id="description"
                              class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                              placeholder="Brief description of your project..."
                              oninput="updateCharCount(this, 'desc-count', 10)"><?= old('description') ?></textarea>
                    <div class="flex items-center justify-between mt-1">
                        <p class="text-xs text-text-muted">Minimum 10 characters</p>
                        <p id="desc-count" class="text-xs text-text-muted">0/10</p>
                    </div>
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
                <p class="text-sm text-text-muted">Logo and favicon for your project</p>
            </div>
            <div class="p-6 space-y-5">
                <!-- Logo Upload -->
                <div>
                    <label class="block text-sm font-medium text-text-main mb-2">Project Logo <span class="text-red-500">*</span></label>
                    <div class="flex items-center space-x-4">
                        <div id="logo-preview" class="w-20 h-20 border-2 border-dashed border-almond-200 rounded-lg flex items-center justify-center bg-almond-50 overflow-hidden">
                            <svg id="logo-placeholder" class="w-8 h-8 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <img id="logo-img" class="w-full h-full object-cover hidden">
                        </div>
                        <div>
                            <input type="file" name="logo" id="logo-input" required accept="image/*" class="hidden" onchange="previewImage(this, 'logo')">
                            <label for="logo-input" class="cursor-pointer px-4 py-2 bg-almond-100 hover:bg-almond-200 text-text-main text-sm font-medium rounded-lg transition-colors inline-block">Upload Logo</label>
                            <p class="text-xs text-text-muted mt-1">PNG, JPG up to 2MB</p>
                        </div>
                    </div>
                    <?php if (isset($validation) && $validation->hasError('logo')): ?>
                        <p class="text-xs text-red-600 mt-1"><?= $validation->getError('logo') ?></p>
                    <?php endif; ?>
                </div>
                <!-- Favicon Upload -->
                <div>
                    <label class="block text-sm font-medium text-text-main mb-2">Favicon <span class="text-red-500">*</span></label>
                    <div class="flex items-center space-x-4">
                        <div id="favicon-preview" class="w-12 h-12 border-2 border-dashed border-almond-200 rounded-lg flex items-center justify-center bg-almond-50 overflow-hidden">
                            <svg id="favicon-placeholder" class="w-6 h-6 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <img id="favicon-img" class="w-full h-full object-cover hidden">
                        </div>
                        <div>
                            <input type="file" name="favicon" id="favicon-input" required accept="image/*,.ico" class="hidden" onchange="previewImage(this, 'favicon')">
                            <label for="favicon-input" class="cursor-pointer px-4 py-2 bg-almond-100 hover:bg-almond-200 text-text-main text-sm font-medium rounded-lg transition-colors inline-block">Upload Favicon</label>
                            <p class="text-xs text-text-muted mt-1">ICO, PNG up to 500KB</p>
                        </div>
                    </div>
                    <?php if (isset($validation) && $validation->hasError('favicon')): ?>
                        <p class="text-xs text-red-600 mt-1"><?= $validation->getError('favicon') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Project Assets (Optional) -->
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
                        <div id="cover-preview" class="w-32 h-20 border-2 border-dashed border-almond-200 rounded-lg flex items-center justify-center bg-almond-50 overflow-hidden">
                            <svg id="cover-placeholder" class="w-8 h-8 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <img id="cover-img" class="w-full h-full object-cover hidden">
                        </div>
                        <div>
                            <input type="file" name="cover" id="cover-input" accept="image/*" class="hidden" onchange="previewImage(this, 'cover')">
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
                              placeholder="# Project Name&#10;&#10;Description here..."><?= old('readme') ?></textarea>
                    <p class="text-xs text-text-muted mt-1">Markdown supported</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Demo Link</label>
                    <input type="url" name="demo_link" value="<?= old('demo_link') ?>"
                           class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                           placeholder="https://demo.example.com">
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end space-x-4 pt-4">
            <a href="<?= site_url('projects') ?>" class="px-6 py-2.5 text-sm font-medium text-text-muted hover:text-text-main transition-colors">Cancel</a>
            <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">Create Project</button>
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
            img.src = e.target.result;
            img.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
}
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

<?= $this->endSection() ?>
