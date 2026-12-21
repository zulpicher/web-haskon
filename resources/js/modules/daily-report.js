export default function dailyReport() {
    return {
        modal: null,
        isEdit: false,
        formAction: '',
        storeUrl: '',
        baseUrl: '',
        todayDate: '',
        todayTasks: [],

        form: {
            id: null,
            report_date: '',
            location: '',
            activities: '',
            obstacles: '',
            next_plan: '',
            existing_attachments: [],
            remove_attachments: [],
        },

        detail: null,
        deleteTarget: null,

        init() {
            this.storeUrl = this.$root.dataset.storeUrl || '/daily-reports';
            this.baseUrl = this.$root.dataset.baseUrl || '/daily-reports';
            this.todayDate = this.$root.dataset.today || '';

            try {
                this.todayTasks = JSON.parse(this.$root.dataset.todayTasks || '[]');
            } catch (e) {
                this.todayTasks = [];
            }

            if (this.$root.dataset.hasErrors === '1') {
                this.isEdit = false;
                this.formAction = this.storeUrl;
                this.form.report_date = this.$root.dataset.oldDate || this.todayDate;
                this.form.location = this.$root.dataset.oldLocation || '';
                this.form.activities = this.$root.dataset.oldActivities || '';
                this.form.obstacles = this.$root.dataset.oldObstacles || '';
                this.form.next_plan = this.$root.dataset.oldNextPlan || '';
                this.modal = 'form';
            }
        },

        openCreate(defaultDate = null) {
            this.isEdit = false;
            this.formAction = this.storeUrl;
            this.form = {
                id: null,
                report_date: defaultDate || this.todayDate,
                location: '',
                activities: '',
                obstacles: '',
                next_plan: '',
                existing_attachments: [],
                remove_attachments: [],
            };
            this.modal = 'form';
        },

        openEdit(report) {
            this.isEdit = true;
            this.formAction = `${this.baseUrl}/${report.id}`;
            this.form = {
                id: report.id,
                report_date: report.report_date,
                location: report.location || '',
                activities: report.activities || '',
                obstacles: report.obstacles || '',
                next_plan: report.next_plan || '',
                existing_attachments: report.attachments || [],
                remove_attachments: [],
            };
            this.modal = 'form';
        },

        openDetail(report) {
            this.detail = report;
            this.modal = 'detail';
        },

        openDelete(report) {
            this.deleteTarget = report;
            this.modal = 'delete';
        },

        toggleRemoveAttachment(id) {
            const idx = this.form.remove_attachments.indexOf(id);
            if (idx === -1) {
                this.form.remove_attachments.push(id);
            } else {
                this.form.remove_attachments.splice(idx, 1);
            }
        },

        isMarkedForRemoval(id) {
            return this.form.remove_attachments.includes(id);
        },

        pullTodayTasks() {
            if (!this.todayTasks.length) return;

            const currentText = (this.form.activities || '').trim();
            const linesToAdd = [];

            this.todayTasks.forEach((task) => {
                const badge = task.status === 'completed' ? '[Completed]' : '[In Progress]';
                const line = `- ${badge} ${task.title}`;
                if (!currentText.includes(task.title)) {
                    linesToAdd.push(line);
                }
            });

            if (!linesToAdd.length) return;

            this.form.activities = currentText
                ? `${currentText}\n${linesToAdd.join('\n')}`
                : linesToAdd.join('\n');
        },

        closeModal() {
            this.modal = null;
        },
    };
}
