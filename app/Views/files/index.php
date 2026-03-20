<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-text-main">Files</h1>
        <p class="text-text-muted mt-1">Manage all your project attachments</p>
    </div>
    <button @click="showUploadModal = true" class="mt-4 md:mt-0 bg-primary-500 hover:bg-primary-600 text-white font-medium px-5 py-2.5 rounded-lg transition-colors flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
        </svg>
        <span>Upload File</span>
    </button>
</div>

<!-- Filters -->
<div class="bg-surface rounded-xl border border-almond-200 p-4 mb-6">
    <div class="flex flex-wrap gap-4">
        <div>
            <label class="block text-xs font-medium text-text-muted mb-1">Project</label>
            <select onchange="window.location.href='<?= site_url('files') ?>?project=' + this.value" class="px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                <option value="">All Projects</option>
                <?php foreach ($projects as $project): ?>
                    <option value="<?= $project['id'] ?>" <?= ($currentProject['id'] ?? '') == $project['id'] ? 'selected' : '' ?>><?= esc($project['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-text-muted mb-1">Type</label>
            <select onchange="window.location.href='<?= site_url('files') ?>?type=' + this.value" class="px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                <option value="all" <?= ($type ?? 'all') === 'all' ? 'selected' : '' ?>>All Files</option>
                <option value="projects" <?= ($type ?? '') === 'projects' ? 'selected' : '' ?>>Projects Only</option>
                <option value="tasks" <?= ($type ?? '') === 'tasks' ? 'selected' : '' ?>>Tasks Only</option>
            </select>
        </div>
    </div>
</div>

<!-- Files Grid -->
<?php if (empty($attachments)): ?>
    <div class="bg-surface rounded-xl border border-almond-200 p-12 text-center">
        <svg class="w-16 h-16 text-text-muted mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
        </svg>
        <h3 class="text-lg font-medium text-text-main mb-2">No Files Yet</h3>
        <p class="text-text-muted mb-6">Upload files to your projects or tasks.</p>
        <button @click="showUploadModal = true" class="inline-block px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
            Upload File
        </button>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($attachments as $attachment): ?>
            <div class="bg-surface rounded-xl border border-almond-200 p-4 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-almond-100 rounded-lg flex items-center justify-center">
                            <?php if (strpos($attachment['mime_type'], 'image') === 0): ?>
                                <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            <?php elseif ($attachment['mime_type'] === 'application/pdf'): ?>
                                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                            <?php elseif (strpos($attachment['mime_type'], 'zip') !== false): ?>
                                <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                                </svg>
                            <?php else: ?>
                                <svg class="w-6 h-6 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h4 class="font-medium text-text-main text-sm truncate max-w-[150px]"><?= esc($attachment['file_name']) ?></h4>
                            <p class="text-xs text-text-muted"><?= format_filesize($attachment['size_bytes']) ?></p>
                        </div>
                    </div>
                    <button @click="deleteFile(<?= $attachment['id'] ?>)" class="text-text-muted hover:text-red-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="flex items-center justify-between text-xs text-text-muted mb-3">
                    <span>Uploaded <?= time_ago($attachment['created_at']) ?></span>
                    <a href="<?= $attachment['parent_link'] ?? '#' ?>" class="text-primary-500 hover:text-primary-600">
                        <?= esc($attachment['parent_type'] ?? 'Unknown') ?>
                    </a>
                </div>
                
                <a href="<?= site_url('files/' . $attachment['id'] . '/download') ?>" class="block w-full py-2 bg-almond-100 hover:bg-almond-200 text-text-main text-sm font-medium rounded-lg transition-colors text-center">
                    Download
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Upload Modal -->
<div x-show="showUploadModal" 
     @keydown.escape.window="showUploadModal = false"
     class="fixed inset-0 z-[60] overflow-y-auto" 
     style="display: none;"
     x-data="fileUpload()">
    
    <div class="fixed inset-0 bg-black bg-opacity-50" @click="showUploadModal = false"></div>
    
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative bg-surface rounded-xl shadow-2xl w-full max-w-md">
            <div class="flex items-center justify-between px-6 py-4 border-b border-almond-200">
                <h3 class="text-lg font-semibold text-text-main">Upload File</h3>
                <button @click="showUploadModal = false" class="text-text-muted hover:text-text-main">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form @submit.prevent="uploadFile()" class="px-6 py-4 space-y-4">
                
                <!-- Dropzone -->
                <div class="border-2 border-dashed border-almond-200 rounded-lg p-8 text-center hover:border-primary-500 transition-colors"
                     @dragover.prevent="dragOver = true"
                     @dragleave="dragOver = false"
                     @drop.prevent="onDrop($event)"
                     :class="dragOver ? 'border-primary-500 bg-primary-50' : ''">
                    
                    <input type="file" id="file-input" @change="onFileSelect($event)" class="hidden">
                    
                    <svg class="w-12 h-12 text-text-muted mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    
                    <p class="text-sm text-text-main mb-1">
                        <label for="file-input" class="cursor-pointer text-primary-500 hover:text-primary-600 font-medium">Click to upload</label> or drag and drop
                    </p>
                    <p class="text-xs text-text-muted">Max 10MB (PDF, ZIP, Images, Text)</p>
                    
                    <p x-show="selectedFile" class="text-sm text-green-600 mt-2" x-text="selectedFile?.name"></p>
                </div>
                
                <!-- Attach To -->
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Attach To</label>
                    <select x-model="attachableType" class="w-full px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="">Select project...</option>
                        <?php foreach ($projects as $project): ?>
                            <option value="<?= $project['id'] ?>"><?= esc($project['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
            
            <div class="flex items-center justify-end space-x-3 px-6 py-4 border-t border-almond-200 bg-almond-50 rounded-b-xl">
                <button type="button" @click="showUploadModal = false" class="px-4 py-2 text-sm font-medium text-text-muted hover:text-text-main">Cancel</button>
                <button type="submit" @click="uploadFile()" :disabled="!selectedFile || !attachableType || uploading" class="px-4 py-2 text-sm font-medium text-white bg-primary-500 hover:bg-primary-600 rounded-lg transition-colors disabled:opacity-50">
                    <span x-text="uploading ? 'Uploading...' : 'Upload'"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function fileUpload() {
    return {
        showUploadModal: false,
        selectedFile: null,
        attachableType: '',
        dragOver: false,
        uploading: false,
        
        onFileSelect(event) {
            this.selectedFile = event.target.files[0];
        },
        
        onDrop(event) {
            this.dragOver = false;
            const files = event.dataTransfer.files;
            if (files.length > 0) {
                this.selectedFile = files[0];
            }
        },
        
        async uploadFile() {
            if (!this.selectedFile || !this.attachableType) return;
            
            this.uploading = true;
            
            const formData = new FormData();
            formData.append('file', this.selectedFile);
            formData.append('attachable_type', 'App\Models\\Project');
            formData.append('attachable_id', this.attachableType);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
            
            try {
                const response = await fetch('<?= site_url('api/files/upload') ?>', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    window.location.reload();
                } else {
                    alert('Upload failed: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Upload failed');
            } finally {
                this.uploading = false;
            }
        },
        
        async deleteFile(id) {
            if (!confirm('Are you sure you want to delete this file?')) return;
            
            try {
                const response = await fetch('<?= site_url('api/files/delete/') ?>' + id, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    window.location.reload();
                } else {
                    alert('Delete failed: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Delete failed');
            }
        }
    }
}
</script>
<?= $this->endSection() ?>
