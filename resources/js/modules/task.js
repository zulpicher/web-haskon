export default function taskManager(groups = []) {
    return {
        groups,
        // 'add' | 'edit' | 'detail' | 'comments' | 'status_note' | 'delete'
        modal: null,

        // Data Task aktif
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

        // --- State Modal Catatan Status (Completed / Cancelled) ---
        pendingStatus: '',
        statusNote: '',
        statusAction: '',
        activeSelectEl: null,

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

        // --- Modal Actions ---
        openAdd() {
            this.addGroup = '';
            this.addUsers = [];
            this.modal = 'add';
        },

        openDetail(taskData) {
            this.task = taskData;
            this.modal = 'detail';
        },

        openComments(taskData) {
            this.task = taskData;
            this.modal = 'comments';
            this.scrollToLatestComment();
        },

        switchToComments() {
            this.modal = 'comments';
            this.scrollToLatestComment();
        },

        openEdit(taskData) {
            this.task = taskData;
            this.editGroup = taskData.group_id;
            this.editUsers = taskData.assignees ? taskData.assignees.map(u => u.id) : [];
            this.editAction = `/tasks/${taskData.id}`;
            this.modal = 'edit';
        },

        openDelete(taskData) {
            this.task = taskData;
            this.deleteAction = `/tasks/${taskData.id}`;
            this.modal = 'delete';
        },

        handleStatusChange(event, taskData) {
            const chosenStatus = event.target.value;

            if (chosenStatus === 'completed' || chosenStatus === 'cancelled') {
                this.task = taskData;
                this.pendingStatus = chosenStatus;
                this.statusNote = taskData.completion_note || '';
                this.statusAction = `/tasks/${taskData.id}/status`;
                this.activeSelectEl = event.target;
                this.modal = 'status_note';
                return;
            }

            // Untuk To Do & In Progress langsung submit tanpa modal tambahan
            event.target.form.submit();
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
            // Kembalikan nilai dropdown jika modal konfirmasi status dibatalkan
            if (this.modal === 'status_note' && this.activeSelectEl && this.task) {
                this.activeSelectEl.value = this.task.status;
            }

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