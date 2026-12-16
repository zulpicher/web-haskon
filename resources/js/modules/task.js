export default function taskManager(groups = [], tasksById = {}) {
    return {
        groups,
        tasksById,
        // 'add' | 'edit' | 'detail' | 'comments' | 'status_note' | 'delete'
        modal: null,

        task: null,

        // --- State Form Tambah ---
        addGroup: '',
        addUsers: [],

        // --- State Form Edit ---
        editGroup: '',
        editUsers: [],
        editAction: '',

        // --- State Form Delete ---
        deleteAction: '',

        // --- State Modal Catatan & Dokumentasi Status ---
        pendingStatus: '',
        statusNote: '',
        statusAction: '',
        activeSelectEl: null,

        init() {
            const params = new URLSearchParams(window.location.search);
            const targetId = params.get('task_id');
            const openMode = params.get('open');

            if (targetId && this.tasksById[targetId]) {
                if (openMode === 'comments') {
                    this.openComments(targetId);
                } else {
                    this.openDetail(targetId);
                }

                // Bersihkan parameter 'open' dari address bar agar saat halaman di-refresh modal tidak terus muncul ulang
                if (params.has('open')) {
                    params.delete('open');
                    const cleanQuery = params.toString();
                    const cleanUrl = window.location.pathname + (cleanQuery ? `?${cleanQuery}` : '');
                    window.history.replaceState({}, '', cleanUrl);
                }
            }
        },

        resolveTask(taskOrId) {
            if (!taskOrId) {
                return null;
            }
            if (typeof taskOrId === 'object') {
                return taskOrId;
            }
            return this.tasksById[taskOrId] || null;
        },

        get addMembers() {
            const group = this.groups.find(g => String(g.id) === String(this.addGroup));
            return group ? group.users : [];
        },

        get editMembers() {
            const group = this.groups.find(g => String(g.id) === String(this.editGroup));
            return group ? group.users : [];
        },

        changeAddGroup() {
            this.addUsers = [];
        },

        changeEditGroup() {
            this.editUsers = [];
        },

        openAdd() {
            this.addGroup = '';
            this.addUsers = [];
            this.modal = 'add';
        },

        openDetail(taskOrId) {
            const found = this.resolveTask(taskOrId);
            if (!found) return;

            this.task = found;
            this.modal = 'detail';
        },

        openComments(taskOrId) {
            const found = this.resolveTask(taskOrId);
            if (!found) return;

            this.task = found;
            this.modal = 'comments';
            this.scrollToLatestComment();
        },

        switchToComments() {
            this.modal = 'comments';
            this.scrollToLatestComment();
        },

        openEdit(taskOrId) {
            const found = this.resolveTask(taskOrId);
            if (!found) return;

            this.task = found;
            this.editGroup = found.group_id;
            this.editUsers = found.assignees ? found.assignees.map(u => u.id) : [];
            this.editAction = `/tasks/${found.id}`;
            this.modal = 'edit';
        },

        openDelete(taskOrId) {
            const found = this.resolveTask(taskOrId);
            if (!found) return;

            this.task = found;
            this.deleteAction = `/tasks/${found.id}`;
            this.modal = 'delete';
        },

        handleStatusChange(event, taskOrId) {
            const found = this.resolveTask(taskOrId);
            if (!found) return;

            const chosenStatus = event.target.value;

            if (chosenStatus === 'completed' || chosenStatus === 'cancelled') {
                this.task = found;
                this.pendingStatus = chosenStatus;
                this.statusNote = found.completion_note || '';
                this.statusAction = `/tasks/${found.id}/status`;
                this.activeSelectEl = event.target;
                this.clearStatusFileInput();
                this.modal = 'status_note';
                return;
            }

            event.target.form.submit();
        },

        clearStatusFileInput() {
            const fileInput = document.getElementById('status-note-attachment');
            if (fileInput) {
                fileInput.value = '';
            }
        },

        scrollToLatestComment() {
            this.$nextTick(() => {
                const container = document.getElementById('task-comments-scroll');
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        },

        closeModal() {
            if (this.modal === 'status_note' && this.activeSelectEl && this.task) {
                this.activeSelectEl.value = this.task.status;
            }

            this.clearStatusFileInput();
            this.modal = null;
            this.activeSelectEl = null;
            this.pendingStatus = '';
            this.statusNote = '';

            setTimeout(() => {
                if (!this.modal) {
                    this.task = null;
                }
            }, 300);
        }
    };
}