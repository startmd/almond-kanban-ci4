<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div x-data="kanbanBoard()">
<!-- Board Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center space-x-3 mb-1">
            <a href="<?= site_url('projects') ?>" class="text-text-muted hover:text-primary-500 text-sm">Projects</a>
            <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-text-main text-sm font-medium"><?= esc($project['name']) ?></span>
        </div>
        <h1 class="text-2xl font-bold text-text-main">Kanban Board</h1>
    </div>
    <div class="flex items-center space-x-3">
        <select id="project-selector" class="px-4 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500" onchange="window.location.href='<?= site_url('kanban') ?>/' + this.value">
            <?php foreach ($projects as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $p['id'] == $project['id'] ? 'selected' : '' ?>><?= esc($p['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<!-- Kanban Board -->
<div class="overflow-x-auto pb-4">
    <div class="flex space-x-4 min-w-max">
        
        <?php foreach ($columns as $column): ?>
        <div class="w-80 flex-shrink-0" data-column-id="<?= $column['id'] ?>">
            <div class="<?= $column['color_class'] ?> rounded-xl border overflow-hidden">
                <!-- Column Header -->
                <div class="px-4 py-3 border-b border-current border-opacity-20 flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-current rounded-full opacity-60"></div>
                        <h3 class="font-semibold text-text-main text-sm"><?= esc($column['title']) ?></h3>
                        <span class="bg-current bg-opacity-20 text-text-main text-xs font-medium px-2 py-0.5 rounded-full"><?= count($column['tasks']) ?></span>
                    </div>
                </div>
                
                <!-- Tasks Container -->
                <div class="p-3 space-y-3 min-h-[300px]" 
                     data-column-id="<?= $column['id'] ?>"
                     @dragover.prevent="onDragOver($event)"
                     @dragleave="onDragLeave($event)"
                     @drop="onDrop($event, <?= $column['id'] ?>)">
                    
                    <?php foreach ($column['tasks'] as $task): ?>
                    <div class="bg-surface rounded-lg border border-almond-200 shadow-sm p-4 cursor-grab active:cursor-grabbing hover:shadow-md transition-shadow"
                         draggable="true"
                         data-task-id="<?= $task['id'] ?>"
                         @dragstart="onDragStart($event, <?= $task['id'] ?>)"
                         @dragend="onDragEnd($event)">
                        
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-medium text-text-main text-sm task-title"><?= esc($task['title']) ?></h4>
                            <button @click="deleteTask(<?= $task['id'] ?>)" class="text-text-muted hover:text-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <?php if (!empty($task['description'])): ?>
                        <p class="text-text-muted text-xs mb-3 line-clamp-2"><?= esc($task['description']) ?></p>
                        <?php endif; ?>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <span class="text-text-muted text-xs">Updated <?= time_ago($task['updated_at']) ?></span>
                                <button @click="openComments(<?= $task['id'] ?>)" class="text-text-muted hover:text-primary-500 text-xs flex items-center space-x-1 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                    <?php if (!empty($task['comments_count'])): ?>
                                    <span class="bg-almond-200 text-text-main px-1.5 py-0.5 rounded-full text-[10px] font-medium"><?= $task['comments_count'] ?></span>
                                    <?php endif; ?>
                                </button>
                            </div>
                            <button @click="editTask(<?= $task['id'] ?>, '<?= esc($task['title'], 'js') ?>', '<?= esc($task['description'], 'js') ?>')" class="text-primary-500 hover:text-primary-600 text-xs font-medium">Edit</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <!-- Add Task Button -->
                    <button @click="openAddModal(<?= $column['id'] ?>)" class="w-full py-2 text-text-muted hover:text-text-main hover:bg-black hover:bg-opacity-5 rounded-lg text-sm transition-colors flex items-center justify-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Add Task</span>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
    </div>
</div>

<!-- Add Task Modal -->
<div x-show="showAddModal" 
     @keydown.escape.window="closeAddModal()"
     class="fixed inset-0 z-[60] overflow-y-auto" 
     style="display: none;">
    
    <div class="fixed inset-0 bg-black bg-opacity-50" @click="closeAddModal()"></div>
    
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative bg-surface rounded-xl shadow-2xl w-full max-w-md">
            <div class="flex items-center justify-between px-6 py-4 border-b border-almond-200">
                <h3 class="text-lg font-semibold text-text-main">Add New Task</h3>
                <button @click="closeAddModal()" class="text-text-muted hover:text-text-main">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form @submit.prevent="submitTask()" class="px-6 py-4 space-y-4">
                <input type="hidden" x-model="currentColumnId">
                
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Title *</label>
                    <input type="text" x-model="taskTitle" required
                           class="w-full px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                           placeholder="Task title">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Description</label>
                    <textarea x-model="taskDescription" rows="3"
                              class="w-full px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                              placeholder="Add details..."></textarea>
                </div>
            </form>
            
            <div class="flex items-center justify-end space-x-3 px-6 py-4 border-t border-almond-200 bg-almond-50 rounded-b-xl">
                <button type="button" @click="closeAddModal()" class="px-4 py-2 text-sm font-medium text-text-muted hover:text-text-main">Cancel</button>
                <button type="submit" @click="submitTask()" :disabled="saving" class="px-4 py-2 text-sm font-medium text-white bg-primary-500 hover:bg-primary-600 rounded-lg transition-colors disabled:opacity-50">
                    <span x-text="saving ? 'Adding...' : 'Add Task'"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Task Modal -->
<div x-show="showEditModal" 
     @keydown.escape.window="closeEditModal()"
     class="fixed inset-0 z-[60] overflow-y-auto" 
     style="display: none;">
    
    <div class="fixed inset-0 bg-black bg-opacity-50" @click="closeEditModal()"></div>
    
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative bg-surface rounded-xl shadow-2xl w-full max-w-md">
            <div class="flex items-center justify-between px-6 py-4 border-b border-almond-200">
                <h3 class="text-lg font-semibold text-text-main">Edit Task</h3>
                <button @click="closeEditModal()" class="text-text-muted hover:text-text-main">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form @submit.prevent="submitEdit()" class="px-6 py-4 space-y-4">
                <input type="hidden" x-model="editingTaskId">
                
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Title *</label>
                    <input type="text" x-model="editTitle" required
                           class="w-full px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-text-main mb-1">Description</label>
                    <textarea x-model="editDescription" rows="3"
                              class="w-full px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"></textarea>
                </div>
            </form>
            
            <div class="flex items-center justify-end space-x-3 px-6 py-4 border-t border-almond-200 bg-almond-50 rounded-b-xl">
                <button type="button" @click="closeEditModal()" class="px-4 py-2 text-sm font-medium text-text-muted hover:text-text-main">Cancel</button>
                <button type="submit" @click="submitEdit()" :disabled="saving" class="px-4 py-2 text-sm font-medium text-white bg-primary-500 hover:bg-primary-600 rounded-lg transition-colors disabled:opacity-50">
                    <span x-text="saving ? 'Saving...' : 'Save Changes'"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Comments Modal -->
<div x-show="showCommentsModal" 
     @keydown.escape.window="closeComments()"
     class="fixed inset-0 z-[60] overflow-y-auto" 
     style="display: none;">
    
    <div class="fixed inset-0 bg-black bg-opacity-50" @click="closeComments()"></div>
    
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative bg-surface rounded-xl shadow-2xl w-full max-w-lg">
            <div class="flex items-center justify-between px-6 py-4 border-b border-almond-200">
                <h3 class="text-lg font-semibold text-text-main">Comments</h3>
                <button @click="closeComments()" class="text-text-muted hover:text-text-main">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Comments List -->
            <div class="max-h-80 overflow-y-auto px-6 py-4 space-y-4" id="comments-list">
                <template x-if="comments.length === 0 && !loadingComments">
                    <p class="text-text-muted text-sm text-center py-4">No comments yet</p>
                </template>
                <template x-for="comment in comments" :key="comment.id">
                    <div class="flex space-x-3">
                        <img class="w-8 h-8 rounded-full flex-shrink-0" :src="'https://ui-avatars.com/api/?name=' + encodeURIComponent(comment.email) + '&background=2F855A&color=fff'" alt="">
                        <div class="flex-1 bg-almond-50 rounded-lg p-3">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-medium text-text-main" x-text="comment.email"></span>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-text-muted" x-text="comment.created_at"></span>
                                    <button x-show="comment.user_id == <?= user_id() ?>" @click="deleteComment(comment.id)" class="text-text-muted hover:text-red-500 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <p class="text-sm text-text-main" x-text="comment.comment"></p>
                        </div>
                    </div>
                </template>
                <div x-show="loadingComments" class="text-center py-4">
                    <span class="text-text-muted text-sm">Loading...</span>
                </div>
            </div>
            
            <!-- Add Comment -->
            <div class="px-6 py-4 border-t border-almond-200">
                <div class="flex space-x-3">
                    <input type="text" x-model="newComment" @keydown.enter="submitComment()" placeholder="Write a comment..." 
                           class="flex-1 px-3 py-2 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <button @click="submitComment()" :disabled="!newComment.trim() || submittingComment" 
                            class="px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white text-sm font-medium rounded-lg transition-colors disabled:opacity-50">
                        <span x-text="submittingComment ? 'Sending...' : 'Send'"></span>
                    </button>
                </div>
            </div>
    </div>
</div>
</div><!-- end x-data kanbanBoard -->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function kanbanBoard() {
    return {
        draggedTaskId: null,
        showAddModal: false,
        showEditModal: false,
        showCommentsModal: false,
        saving: false,
        currentColumnId: null,
        editingTaskId: null,
        taskTitle: '',
        taskDescription: '',
        editTitle: '',
        editDescription: '',
        comments: [],
        newComment: '',
        loadingComments: false,
        submittingComment: false,
        currentCommentTaskId: null,
        
        onDragStart(event, taskId) {
            this.draggedTaskId = taskId;
            event.target.classList.add('opacity-50');
            event.dataTransfer.effectAllowed = 'move';
        },
        
        onDragEnd(event) {
            event.target.classList.remove('opacity-50');
            this.draggedTaskId = null;
        },
        
        onDragOver(event) {
            event.preventDefault();
            event.currentTarget.classList.add('bg-black', 'bg-opacity-5');
        },
        
        onDragLeave(event) {
            event.currentTarget.classList.remove('bg-black', 'bg-opacity-5');
        },
        
        async onDrop(event, columnId) {
            event.preventDefault();
            event.currentTarget.classList.remove('bg-black', 'bg-opacity-5');
            
            if (!this.draggedTaskId) return;

            const taskElement = document.querySelector(`[data-task-id="${this.draggedTaskId}"]`);
            if (!taskElement) return;
            
            // Get new sort order (place at end of column)
            const tasksInColumn = event.currentTarget.querySelectorAll('[data-task-id]');
            const newOrder = tasksInColumn.length;
            
            // Optimistic UI update
            const buttonElement = event.currentTarget.querySelector('button[\\@click^="openAddModal"]');
            if (buttonElement) {
                event.currentTarget.insertBefore(taskElement, buttonElement);
            } else {
                event.currentTarget.appendChild(taskElement);
            }

            try {
                const response = await fetch('<?= site_url('api/kanban/task/move') ?>', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        task_id: this.draggedTaskId,
                        column_id: columnId,
                        sort_order: newOrder,
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    })
                });
                
                const result = await response.json();
                
                if (!result.success) {
                    alert('Failed to move task: ' + result.error);
                    window.location.reload(); // Reload to rollback
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to move task');
                window.location.reload(); // Reload to rollback
            }
        },
        
        openAddModal(columnId) {
            this.currentColumnId = columnId;
            this.taskTitle = '';
            this.taskDescription = '';
            this.showAddModal = true;
        },
        
        closeAddModal() {
            this.showAddModal = false;
            this.currentColumnId = null;
        },
        
        async submitTask() {
            if (!this.taskTitle.trim()) return;
            
            this.saving = true;
            
            try {
                const response = await fetch('<?= site_url('api/kanban/task/create') ?>', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        column_id: this.currentColumnId,
                        title: this.taskTitle,
                        description: this.taskDescription,
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    window.location.reload();
                } else {
                    alert('Failed to create task: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to create task');
            } finally {
                this.saving = false;
            }
        },
        
        editTask(taskId, title, description) {
            this.editingTaskId = taskId;
            this.editTitle = title;
            this.editDescription = description;
            this.showEditModal = true;
        },
        
        closeEditModal() {
            this.showEditModal = false;
            this.editingTaskId = null;
        },
        
        async submitEdit() {
            if (!this.editTitle.trim()) return;
            
            this.saving = true;
            
            try {
                const response = await fetch('<?= site_url('api/kanban/task/update') ?>', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        task_id: this.editingTaskId,
                        title: this.editTitle,
                        description: this.editDescription,
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    window.location.reload();
                } else {
                    alert('Failed to update task: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to update task');
            } finally {
                this.saving = false;
            }
        },
        
        async deleteTask(taskId) {
            if (!confirm('Are you sure you want to delete this task?')) return;
            
            try {
                const response = await fetch('<?= site_url('api/kanban/task/delete/') ?>' + taskId, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    window.location.reload();
                } else {
                    alert('Failed to delete task: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to delete task');
            }
        },
        
        async openComments(taskId) {
            this.currentCommentTaskId = taskId;
            this.comments = [];
            this.newComment = '';
            this.showCommentsModal = true;
            this.loadingComments = true;
            
            try {
                const response = await fetch('<?= site_url('api/kanban/comments/') ?>' + taskId, {
                    credentials: 'same-origin',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const result = await response.json();
                if (result.success) {
                    this.comments = result.comments;
                }
            } catch (error) {
                console.error('Error:', error);
            } finally {
                this.loadingComments = false;
            }
        },
        
        closeComments() {
            this.showCommentsModal = false;
            this.currentCommentTaskId = null;
            this.comments = [];
            this.newComment = '';
        },
        
        async submitComment() {
            if (!this.newComment.trim() || !this.currentCommentTaskId) return;
            this.submittingComment = true;
            
            try {
                const response = await fetch('<?= site_url('api/kanban/comment/add') ?>', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        task_id: this.currentCommentTaskId,
                        comment: this.newComment,
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    })
                });
                
                const result = await response.json();
                if (result.success) {
                    this.comments.push(result.comment);
                    this.newComment = '';
                    const list = document.getElementById('comments-list');
                    if (list) list.scrollTop = list.scrollHeight;
                } else {
                    alert('Failed to add comment: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to add comment');
            } finally {
                this.submittingComment = false;
            }
        },
        
        async deleteComment(commentId) {
            if (!confirm('Delete this comment?')) return;
            
            try {
                const response = await fetch('<?= site_url('api/kanban/comment/delete/') ?>' + commentId, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new URLSearchParams({
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    })
                });
                
                const result = await response.json();
                if (result.success) {
                    this.comments = this.comments.filter(c => c.id !== commentId);
                } else {
                    alert('Failed to delete comment: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to delete comment');
            }
        }
    }
}
</script>
<?= $this->endSection() ?>
