# File Tree: haskon

**Generated:** 12/18/2026, 3:34:46 PM
**Root Path:** `/home/zul/intern/haskon`

```
├── app
│   ├── Exports
│   │   └── TransactionReportExport.php
│   ├── Http
│   │   ├── Controllers
│   │   │   ├── Admin
│   │   │   │   └── GroupController.php
│   │   │   ├── Auth
│   │   │   │   ├── AuthenticatedSessionController.php
│   │   │   │   ├── ConfirmablePasswordController.php
│   │   │   │   ├── EmailVerificationNotificationController.php
│   │   │   │   ├── EmailVerificationPromptController.php
│   │   │   │   ├── NewPasswordController.php
│   │   │   │   ├── PasswordController.php
│   │   │   │   ├── PasswordResetLinkController.php
│   │   │   │   ├── RegisteredUserController.php
│   │   │   │   └── VerifyEmailController.php
│   │   │   ├── BukuKasController.php
│   │   │   ├── Controller.php
│   │   │   ├── DailyReportController.php
│   │   │   ├── HomeController.php
│   │   │   ├── NotificationController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── ReportController.php
│   │   │   ├── TaskCommentController.php
│   │   │   ├── TaskController.php
│   │   │   └── TransactionController.php
│   │   ├── Middleware
│   │   │   ├── EnsureUserCanAccessBukuKas.php
│   │   │   └── EnsureUserIsAdmin.php
│   │   └── Requests
│   │       ├── Auth
│   │       │   └── LoginRequest.php
│   │       ├── DailyReportRequest.php
│   │       ├── ProfileUpdateRequest.php
│   │       ├── TaskRequest.php
│   │       └── TransactionRequest.php
│   ├── Models
│   │   ├── DailyReport.php
│   │   ├── DailyReportAttachment.php
│   │   ├── Group.php
│   │   ├── Task.php
│   │   ├── TaskComment.php
│   │   ├── Transaction.php
│   │   └── User.php
│   ├── Notifications
│   │   └── TaskActivityNotification.php
│   ├── Observers
│   │   └── TaskObserver.php
│   ├── Providers
│   │   └── AppServiceProvider.php
│   ├── Services
│   │   ├── CashBalanceService.php
│   │   └── ReportService.php
│   └── View
│       └── Components
│           ├── AppLayout.php
│           └── GuestLayout.php
├── bootstrap
│   ├── app.php
│   └── providers.php
├── config
│   ├── app.php
│   ├── auth.php
│   ├── cache.php
│   ├── database.php
│   ├── filesystems.php
│   ├── logging.php
│   ├── mail.php
│   ├── queue.php
│   ├── services.php
│   └── session.php
├── database
│   ├── factories
│   │   └── UserFactory.php
│   ├── migrations
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_09_09_012257_create_transactions_table.php
│   │   ├── 2026_09_18_082649_create_groups_table.php
│   │   ├── 2026_09_18_082714_create_group_user_table.php
│   │   ├── 2026_09_18_082725_add_role_to_users_table.php
│   │   ├── 2026_09_18_082740_create_tasks_table.php
│   │   ├── 2026_09_18_082754_create_task_comments_table.php
│   │   ├── 2026_09_21_083450_change_roles_in_users_table.php
│   │   ├── 2026_09_21_083734_change_task_status_enum.php
│   │   ├── 2026_09_28_031144_create_task_user_table.php
│   │   ├── 2026_09_28_031835_remove_assigned_to_from_tasks_table.php
│   │   ├── 2026_12_11_075627_create_notifications_table.php
│   │   ├── 2026_12_11_075639_add_notes_and_system_flag_to_tasks_and_comments.php
│   │   └── 2026_12_15_075533_create_daily_reports_tables.php
│   ├── seeders
│   │   └── DatabaseSeeder.php
│   └── .gitignore
├── docker
│   ├── nginx
│   │   └── default.conf
│   └── upload.ini
├── public
│   ├── .htaccess
│   ├── favicon.ico
│   ├── index.php
│   └── robots.txt
├── resources
│   ├── css
│   │   ├── modules
│   │   │   └── buku-kas.css
│   │   └── app.css
│   ├── images
│   │   └── logo_haskon.svg
│   ├── js
│   │   ├── modules
│   │   │   ├── buku-kas.js
│   │   │   ├── daily-report.js
│   │   │   └── task.js
│   │   └── app.js
│   └── views
│       ├── admin
│       │   └── groups
│       │       ├── create.blade.php
│       │       ├── edit.blade.php
│       │       └── index.blade.php
│       ├── auth
│       │   ├── confirm-password.blade.php
│       │   ├── forgot-password.blade.php
│       │   ├── login.blade.php
│       │   ├── register.blade.php
│       │   ├── reset-password.blade.php
│       │   └── verify-email.blade.php
│       ├── buku-kas
│       │   ├── components
│       │   │   ├── modals
│       │   │   │   ├── add.blade.php
│       │   │   │   ├── delete.blade.php
│       │   │   │   ├── detail.blade.php
│       │   │   │   ├── edit.blade.php
│       │   │   │   └── history.blade.php
│       │   │   ├── financial-activity.blade.php
│       │   │   ├── recent-transactions.blade.php
│       │   │   └── summary.blade.php
│       │   └── dashboard.blade.php
│       ├── components
│       │   ├── application-logo.blade.php
│       │   ├── auth-session-status.blade.php
│       │   ├── danger-button.blade.php
│       │   ├── dropdown-link.blade.php
│       │   ├── dropdown.blade.php
│       │   ├── input-error.blade.php
│       │   ├── input-label.blade.php
│       │   ├── modal.blade.php
│       │   ├── nav-link.blade.php
│       │   ├── primary-button.blade.php
│       │   ├── responsive-nav-link.blade.php
│       │   ├── secondary-button.blade.php
│       │   └── text-input.blade.php
│       ├── daily-reports
│       │   ├── components
│       │   │   ├── modals
│       │   │   │   ├── delete.blade.php
│       │   │   │   ├── detail.blade.php
│       │   │   │   └── form.blade.php
│       │   │   ├── report-table.blade.php
│       │   │   └── summary.blade.php
│       │   └── index.blade.php
│       ├── layouts
│       │   ├── app.blade.php
│       │   ├── guest.blade.php
│       │   └── navigation.blade.php
│       ├── profile
│       │   ├── partials
│       │   │   ├── delete-user-form.blade.php
│       │   │   ├── update-password-form.blade.php
│       │   │   └── update-profile-information-form.blade.php
│       │   └── edit.blade.php
│       ├── reports
│       │   ├── index.blade.php
│       │   └── pdf.blade.php
│       ├── tasks
│       │   ├── components
│       │   │   ├── modals
│       │   │   │   ├── add.blade.php
│       │   │   │   ├── comments.blade.php
│       │   │   │   ├── delete.blade.php
│       │   │   │   ├── detail.blade.php
│       │   │   │   ├── edit.blade.php
│       │   │   │   └── status-note.blade.php
│       │   │   ├── summary.blade.php
│       │   │   └── task-table.blade.php
│       │   └── index.blade.php
│       ├── home.blade.php
│       └── welcome.blade.php
├── routes
│   ├── auth.php
│   ├── console.php
│   └── web.php
├── storage
│   ├── app
│   │   ├── private
│   │   │   ├── daily-reports
│   │   │   ├── task-comments
│   │   │   └── .gitignore
│   │   ├── public
│   │   │   ├── task-comments
│   │   │   │   ├── 7V2Yuu81jy4yc7r1zSjxVLIMJzQYnyb6fhcvvZzR.pdf
│   │   │   │   ├── I5kM1kmDpERkoMQ5QWX7wb3CmHWqM0B5bxKJROpU.jpg
│   │   │   │   └── VtfCjFfRdNKXS4us5jBFXRuyPYKlEGe7DSAfPV5z.pdf
│   │   │   └── .gitignore
│   │   └── .gitignore
│   ├── framework
│   │   ├── sessions
│   │   │   └── .gitignore
│   │   ├── testing
│   │   │   └── .gitignore
│   │   ├── views
│   │   │   ├── .gitignore
│   │   │   ├── 07d2702f7537b83882b15077029a6009.php
│   │   │   ├── 08753f8b4c7bcd91c76536d3821618bd.php
│   │   │   ├── 0bb498133dd2fa29f1d606ce1b6f6842.php
│   │   │   ├── 0d84be4d950af9427ca9614eea145756.php
│   │   │   ├── 1499f4e0fd3e253473836cde1478bc09.php
│   │   │   ├── 14bd88157ee9a7c596e7605da639bebe.php
│   │   │   ├── 1cf5b6f4512e300b7f99b620932a6932.php
│   │   │   ├── 1e3eb23a4ae57eca312a38e73367c6e9.php
│   │   │   ├── 25a20abce77c44fca9067fbd2bffa054.php
│   │   │   ├── 2b82e3324ac4984e36d1eb9b0fe6e2f5.php
│   │   │   ├── 2ba140d3d2e10a5ae498561f14f26728.php
│   │   │   ├── 31c3770a3e58926b1a5ae6a4a6c3a342.php
│   │   │   ├── 37422ffb80460090c907197a73241c7b.php
│   │   │   ├── 430a92f4e254b0fc926215d4000c6fbc.php
│   │   │   ├── 4723eb06adb7dc8e53c44c8e4486fbcb.php
│   │   │   ├── 47b97d0e0a57efeafd36bcad6894b844.php
│   │   │   ├── 4dea64865b5c2955435966999744faf8.php
│   │   │   ├── 53ba829aac1211631a840d0d7e61e00c.php
│   │   │   ├── 5636f6e0e8f7e07f3e313b34a85f00bd.php
│   │   │   ├── 5cebb8f1b7383b1634d04ad171142ce7.php
│   │   │   ├── 60b76f081584c70ad2d7e4fd1f167138.php
│   │   │   ├── 6a0672ced708608de3b33423d0403229.php
│   │   │   ├── 6fb35d277c35620f6a6897ed7830d234.php
│   │   │   ├── 717ddaf6b1e47fcadf4ed34786cd54dd.php
│   │   │   ├── 7bff2eb1998073335c387a484af1d896.php
│   │   │   ├── 7c6155fcc60ca2681971f6e0118ddb56.php
│   │   │   ├── 849ba37b5f9deffe6418bec76a73c438.php
│   │   │   ├── 84cdb55e30fa69ec79332eba1aa3c3fd.php
│   │   │   ├── 857fb508eeb9b48f36905d4e59043718.php
│   │   │   ├── 89eaa5398984c207ce7248422987f167.php
│   │   │   ├── 8f5a757b2e15a0ee1a4adbb193bf8cbc.php
│   │   │   ├── 92cad3ffbc1b82b4bfccae14cf079183.php
│   │   │   ├── a39b6a72e7eb422ee830b08e7967967c.php
│   │   │   ├── aabd0f346a73f35d71fee6d43c7b1c29.php
│   │   │   ├── aacffc66acdf15daff0cae407ffcdfc9.php
│   │   │   ├── bc124b473c4b761624b502812883ddc1.php
│   │   │   ├── c0b7f0607d764e4a993f2367fcf8f3be.php
│   │   │   ├── c5e40010b51b2c7af7add2abee932204.php
│   │   │   ├── c79b03b44b206c900eabdbea4cd7a6ca.php
│   │   │   ├── c9270fede9dce183a8efc09ed18b3d39.php
│   │   │   ├── cb97ddebfee9b4b4b142d9eda436b54b.php
│   │   │   ├── ce0b458d27cc9955c33cdcd4b46dc3d5.php
│   │   │   ├── d2efc62517c52667773207663cb3c088.php
│   │   │   ├── d94eb0e082b2b487af8e1bf25321868c.php
│   │   │   ├── dab48f6ec59c29b7df9a8bce11f4f580.php
│   │   │   ├── dbb84313ac11f5807c35103f5e3b5b9a.php
│   │   │   ├── e0750c9c99074f91da3581613f6a8e9e.php
│   │   │   ├── e15808b59a05d1736766db7ea5b33934.php
│   │   │   ├── e3aa6c2fd900150247d6e06b29b5b3a5.php
│   │   │   ├── e63fa6f5b5b463444dd935ac3e4410bf.php
│   │   │   └── f188006733e517c44735563b2d2cad68.php
│   │   └── .gitignore
│   └── logs
│       └── .gitignore
├── tests
│   ├── Feature
│   │   ├── Auth
│   │   │   ├── AuthenticationTest.php
│   │   │   ├── EmailVerificationTest.php
│   │   │   ├── PasswordConfirmationTest.php
│   │   │   ├── PasswordResetTest.php
│   │   │   ├── PasswordUpdateTest.php
│   │   │   └── RegistrationTest.php
│   │   ├── ExampleTest.php
│   │   └── ProfileTest.php
│   ├── Unit
│   │   └── ExampleTest.php
│   ├── Pest.php
│   └── TestCase.php
├── .dockerignore
├── .editorconfig
├── .env.example
├── .gitattributes
├── .gitignore
├── .mcp.json
├── .npmrc
├── AGENTS.md
├── CLAUDE.md
├── Dockerfile
├── README.md
├── artisan
├── boost.json
├── composer.json
├── docker-compose.yml
├── package-lock.json
├── package.json
├── phpunit.xml
├── postcss.config.js
├── tailwind.config.js
└── vite.config.js
```

---
*Generated by FileTree Pro Extension*