# File Tree: lapor

**Generated:** 2/2/2026, 9:01:42 AM
**Root Path:** `c:\skripsi\lapor\lapor`

```
├── 📁 app
│   ├── 📁 Http
│   │   ├── 📁 Controllers
│   │   │   ├── 📁 Admin
│   │   │   │   ├── 🐘 DashboardController.php
│   │   │   │   ├── 🐘 MapController.php
│   │   │   │   ├── 🐘 ReportCategoryController.php
│   │   │   │   ├── 🐘 ReportController.php
│   │   │   │   ├── 🐘 ReportStatusController.php
│   │   │   │   └── 🐘 ResidentController.php
│   │   │   ├── 📁 Auth
│   │   │   │   ├── 🐘 LoginController.php
│   │   │   │   └── 🐘 RegisterController.php
│   │   │   ├── 📁 User
│   │   │   │   ├── 🐘 HomeController.php
│   │   │   │   ├── 🐘 MapDataController.php
│   │   │   │   ├── 🐘 ProfileController.php
│   │   │   │   └── 🐘 ReportController.php
│   │   │   └── 🐘 Controller.php
│   │   ├── 📁 Middleware
│   │   │   └── 🐘 AdminMiddleware.php
│   │   └── 📁 Requests
│   │       ├── 🐘 StoreLoginRequest.php
│   │       ├── 🐘 StoreRegisterRequest.php
│   │       ├── 🐘 StoreReportCategoryRequest.php
│   │       ├── 🐘 StoreReportRequest.php
│   │       ├── 🐘 StoreReportStatusRequest.php
│   │       ├── 🐘 StoreResidentRequest.php
│   │       ├── 🐘 UpdateReportCategoryRequest.php
│   │       ├── 🐘 UpdateReportRequest.php
│   │       ├── 🐘 UpdateReportStatusRequest.php
│   │       └── 🐘 UpdateResidentRequest.php
│   ├── 📁 Interfaces
│   │   ├── 🐘 AuthRepositoryInterface.php
│   │   ├── 🐘 ReportCategoryRepositoryInterface.php
│   │   ├── 🐘 ReportRepositoryInterface.php
│   │   ├── 🐘 ReportStatusRepositoryInterface.php
│   │   └── 🐘 ResidentRepositoryInterface.php
│   ├── 📁 Models
│   │   ├── 🐘 MCDAResult.php
│   │   ├── 🐘 Report.php
│   │   ├── 🐘 ReportCategory.php
│   │   ├── 🐘 ReportStatus.php
│   │   ├── 🐘 Resident.php
│   │   └── 🐘 User.php
│   ├── 📁 Notifications
│   │   └── 🐘 VerifyEmailNotification.php
│   ├── 📁 Providers
│   │   ├── 🐘 AppServiceProvider.php
│   │   └── 🐘 RepositoryServiceProvider.php
│   ├── 📁 Repositories
│   │   ├── 🐘 AuthRepository.php
│   │   ├── 🐘 ReportCategoryRepository.php
│   │   ├── 🐘 ReportRepository.php
│   │   ├── 🐘 ReportStatusRepository.php
│   │   └── 🐘 ResidentRepository.php
│   ├── 📁 Rules
│   │   └── 🐘 StrongPassword.php
│   └── 📁 Services
│       ├── 🐘 FirebaseAuthService.php
│       └── 🐘 MCDAService.php
├── 📁 bootstrap
│   ├── 🐘 app.php
│   └── 🐘 providers.php
├── 📁 config
│   ├── 🐘 app.php
│   ├── 🐘 auth.php
│   ├── 🐘 cache.php
│   ├── 🐘 database.php
│   ├── 🐘 filesystems.php
│   ├── 🐘 logging.php
│   ├── 🐘 mail.php
│   ├── 🐘 permission.php
│   ├── 🐘 queue.php
│   ├── 🐘 services.php
│   ├── 🐘 session.php
│   └── 🐘 sweetalert.php
├── 📁 database
│   ├── 📁 factories
│   │   └── 🐘 UserFactory.php
│   ├── 📁 migrations
│   │   ├── 🐘 0001_01_01_000000_create_users_table.php
│   │   ├── 🐘 0001_01_01_000001_create_cache_table.php
│   │   ├── 🐘 0001_01_01_000002_create_jobs_table.php
│   │   ├── 🐘 2025_12_31_121151_create_residents_table.php
│   │   ├── 🐘 2025_12_31_121736_create_report_categories_table.php
│   │   ├── 🐘 2025_12_31_121921_create_reports_table.php
│   │   ├── 🐘 2025_12_31_122717_create_report_statuses_table.php
│   │   ├── 🐘 2025_12_31_131621_create_permission_tables.php
│   │   ├── 🐘 2026_01_01_034218_add_deleted_at_to_residents_table.php
│   │   ├── 🐘 2026_01_16_052311_add_geom_to_reports_table.php
│   │   └── 🐘 2026_01_28_023852_create_mcda_results_table.php
│   ├── 📁 seeders
│   │   ├── 🐘 AdminSeeder.php
│   │   ├── 🐘 DatabaseSeeder.php
│   │   └── 🐘 RolePermissionSeeder.php
│   ├── ⚙️ .gitignore
│   └── 📄 database.sqlite
├── 📁 public
│   ├── 📁 assets
│   │   ├── 📁 admin
│   │   │   ├── 📁 css
│   │   │   │   └── 🎨 sb-admin-2.css
│   │   │   ├── 📁 img
│   │   │   │   ├── 🖼️ undraw_posting_photo.svg
│   │   │   │   ├── 🖼️ undraw_profile.svg
│   │   │   │   ├── 🖼️ undraw_profile_1.svg
│   │   │   │   ├── 🖼️ undraw_profile_2.svg
│   │   │   │   ├── 🖼️ undraw_profile_3.svg
│   │   │   │   └── 🖼️ undraw_rocket.svg
│   │   │   ├── 📁 js
│   │   │   │   ├── 📁 demo
│   │   │   │   │   ├── 📄 chart-area-demo.js
│   │   │   │   │   ├── 📄 chart-bar-demo.js
│   │   │   │   │   ├── 📄 chart-pie-demo.js
│   │   │   │   │   └── 📄 datatables-demo.js
│   │   │   │   └── 📄 sb-admin-2.js
│   │   │   └── 📁 scss
│   │   │       ├── 📁 navs
│   │   │       │   ├── 🎨 _global.scss
│   │   │       │   ├── 🎨 _sidebar.scss
│   │   │       │   └── 🎨 _topbar.scss
│   │   │       ├── 📁 utilities
│   │   │       │   ├── 🎨 _animation.scss
│   │   │       │   ├── 🎨 _background.scss
│   │   │       │   ├── 🎨 _border.scss
│   │   │       │   ├── 🎨 _display.scss
│   │   │       │   ├── 🎨 _progress.scss
│   │   │       │   ├── 🎨 _rotate.scss
│   │   │       │   └── 🎨 _text.scss
│   │   │       ├── 🎨 _buttons.scss
│   │   │       ├── 🎨 _cards.scss
│   │   │       ├── 🎨 _charts.scss
│   │   │       ├── 🎨 _dropdowns.scss
│   │   │       ├── 🎨 _error.scss
│   │   │       ├── 🎨 _footer.scss
│   │   │       ├── 🎨 _global.scss
│   │   │       ├── 🎨 _login.scss
│   │   │       ├── 🎨 _mixins.scss
│   │   │       ├── 🎨 _navs.scss
│   │   │       ├── 🎨 _utilities.scss
│   │   │       ├── 🎨 _variables.scss
│   │   │       └── 🎨 sb-admin-2.scss
│   │   └── 📁 app
│   │       ├── 📁 css
│   │       │   ├── 🎨 bootstrap.css
│   │       │   └── 🎨 style.css
│   │       ├── 📁 images
│   │       │   ├── 📁 category
│   │       │   │   ├── 🖼️ Bridge.png
│   │       │   │   ├── 🖼️ Heartbeat.png
│   │       │   │   ├── 🖼️ Shield.png
│   │       │   │   └── 🖼️ TreeEvergreen.png
│   │       │   ├── 📁 icons
│   │       │   │   ├── 🖼️ ArrowLeft.svg
│   │       │   │   ├── 🖼️ Checks.svg
│   │       │   │   ├── 🖼️ CircleNotch.svg
│   │       │   │   └── 🖼️ MapPin.png
│   │       │   ├── 📁 marker
│   │       │   │   ├── 🖼️ lamp.png
│   │       │   │   └── 🖼️ pin.png
│   │       │   ├── 🖼️ avatar.png
│   │       │   ├── 🖼️ report-1.png
│   │       │   └── 🖼️ report-2.jpg
│   │       ├── 📁 js
│   │       │   ├── 📄 report.js
│   │       │   └── 📄 take.js
│   │       └── 📁 lottie
│   │           ├── ⚙️ not-found.json
│   │           └── ⚙️ success.json
│   ├── ⚙️ .htaccess
│   ├── 📄 favicon.ico
│   ├── 🐘 index.php
│   └── 📄 robots.txt
├── 📁 resources
│   ├── 📁 css
│   │   └── 🎨 app.css
│   ├── 📁 js
│   │   ├── 📄 app.js
│   │   └── 📄 bootstrap.js
│   └── 📁 views
│       ├── 📁 includes
│       │   ├── 🐘 footer.blade.php
│       │   ├── 🐘 nav-mobile.blade.php
│       │   ├── 🐘 sidebar.blade.php
│       │   └── 🐘 topbar.blade.php
│       ├── 📁 layouts
│       │   ├── 🐘 admin.blade.php
│       │   ├── 🐘 app.blade.php
│       │   └── 🐘 no-nav.blade.php
│       ├── 📁 pages
│       │   ├── 📁 admin
│       │   │   ├── 📁 category
│       │   │   │   ├── 🐘 create.blade.php
│       │   │   │   ├── 🐘 edit.blade.php
│       │   │   │   ├── 🐘 index.blade.php
│       │   │   │   └── 🐘 show.blade.php
│       │   │   ├── 📁 report
│       │   │   │   ├── 🐘 create.blade.php
│       │   │   │   ├── 🐘 edit.blade.php
│       │   │   │   ├── 🐘 index.blade.php
│       │   │   │   └── 🐘 show.blade.php
│       │   │   ├── 📁 report-status
│       │   │   │   ├── 🐘 create.blade.php
│       │   │   │   ├── 🐘 edit.blade.php
│       │   │   │   └── 🐘 show.blade.php
│       │   │   ├── 📁 resident
│       │   │   │   ├── 🐘 create.blade.php
│       │   │   │   ├── 🐘 edit.blade.php
│       │   │   │   ├── 🐘 index.blade.php
│       │   │   │   └── 🐘 show.blade.php
│       │   │   └── 🐘 dashboard.blade.php
│       │   ├── 📁 app
│       │   │   ├── 📁 map
│       │   │   │   └── 🐘 index.blade.php
│       │   │   ├── 📁 profile
│       │   │   ├── 📁 report
│       │   │   │   ├── 🐘 create.blade.php
│       │   │   │   ├── 🐘 index.blade.php
│       │   │   │   ├── 🐘 my-report.blade.php
│       │   │   │   ├── 🐘 preview.blade.php
│       │   │   │   ├── 🐘 show.blade.php
│       │   │   │   ├── 🐘 success.blade.php
│       │   │   │   └── 🐘 take.blade.php
│       │   │   ├── 🐘 home.blade.php
│       │   │   └── 🐘 profile.blade.php
│       │   └── 📁 auth
│       │       ├── 🐘 login.blade.php
│       │       ├── 🐘 register.blade.php
│       │       └── 🐘 verify-email.blade.php
│       └── 🐘 welcome.blade.php
├── 📁 routes
│   ├── 🐘 console.php
│   └── 🐘 web.php
├── 📁 storage
│   ├── 📁 app
│   │   ├── 📁 private
│   │   │   └── ⚙️ .gitignore
│   │   ├── 📁 public
│   │   │   ├── 📁 assets
│   │   │   │   ├── 📁 avatars
│   │   │   │   │   ├── 🖼️ 0MqAPTJePe62bn3OyvDySkxcr2EMu7EjlHLq6cjl.jpg
│   │   │   │   │   ├── 🖼️ 2CrVG9cUvBpYV4IC8cAFdmqSpD4ERyPR2OhN2S2h.jpg
│   │   │   │   │   ├── 🖼️ 8nR0TuPhVnXaUfAW6HSFRs1908sKYnYEUVcITRAK.png
│   │   │   │   │   ├── 🖼️ I57cU9okUfhUPv6ff8NXCTkmbj8NrNZgSyu7KJ1T.png
│   │   │   │   │   ├── 🖼️ WkGbTsQQhkZHnfkGIZU8OLdIZVnt8tc6pWdsAG4r.jpg
│   │   │   │   │   ├── 🖼️ XYdkFaE5ilidUEAKYoBQFsZHlSp8OvOpsO3WWgBG.jpg
│   │   │   │   │   ├── 🖼️ YbZoOiMN251UZuBkX3znTE6c5bthgpzsTc8N2TtL.png
│   │   │   │   │   ├── 🖼️ YgfXKVwYXfG0AjufVaQJLorNnMQi4LGup7ja4srU.png
│   │   │   │   │   ├── 🖼️ Z8t1PTVH9ZU2eWlTdmkIYv8bR5x3jzcYA5qspuoI.jpg
│   │   │   │   │   ├── 🖼️ ZEXtz7mmlq5CO5UNSQSd5oxKo6kZMsjdCHYtKjyt.png
│   │   │   │   │   ├── 🖼️ gUGlRDAJRpHNKxmBkeHlW68FRvzXVky6wNkbEQnO.jpg
│   │   │   │   │   ├── 🖼️ jHr3o1pYaktTjnDrenZz51y1MHBA9cqtKnfbOz4g.jpg
│   │   │   │   │   ├── 🖼️ mKS7KLtV7gsrujOroqJuIrUssE2kpGni6QL65Djh.png
│   │   │   │   │   ├── 🖼️ pZ1NLhSEZDpzz3n0vVZCQDxfThA7yFI14U3otv2K.png
│   │   │   │   │   ├── 🖼️ rJIATlHgb3DHJVonPGfBAODfemY6HUmLxDSZyVCq.jpg
│   │   │   │   │   ├── 🖼️ rjPgvQUmOX9lR7SmAMwxk2A2WRXeRduJ5QRQopPG.png
│   │   │   │   │   └── 🖼️ rk9C9LmclMr1VKeTs42lquLpFuZWCghFH1clt7NB.jpg
│   │   │   │   ├── 📁 report
│   │   │   │   │   └── 📁 image
│   │   │   │   │       ├── 🖼️ 0FwraZ6k5UQ5cGdEhrWzUaLrkSyRaulRIUJpfgV2.png
│   │   │   │   │       ├── 🖼️ 0kCGN80uSkVtACcCKg7Z2ZpAXlM6GM2vqru0B9JU.png
│   │   │   │   │       ├── 🖼️ 3JSLLOtFjiIwggJ70hR3opvxBiIscQlRcr7EIfuz.png
│   │   │   │   │       ├── 🖼️ 4ZnbuQmawdFWHv0kW74tL7qUJBcaTVpz15NzykKN.png
│   │   │   │   │       ├── 🖼️ 5H9Hpa35puhLNZ3hnmoflAmN0f81gBeG4dPlVWYn.png
│   │   │   │   │       ├── 🖼️ 7lzZeMBgdrEw92qR2wWkbUsNOjMS6F04a1hXXmmg.png
│   │   │   │   │       ├── 🖼️ 87iAQIXczrucLLgSXnIkVMoyQtJXvfWvbNlXsNvM.png
│   │   │   │   │       ├── 🖼️ 8Fc7fzi0Jfhmw5OrJmN2EfO3kCuPg9XEMIer3zBT.png
│   │   │   │   │       ├── 🖼️ 9nAHKHFYd8AXe3ZOnjOPmJhq0pMqF7Losca9QBfe.png
│   │   │   │   │       ├── 🖼️ BUh7Rzx5bQ3d5bi9C70BxQS7rTceT6IdsWp1XZhK.png
│   │   │   │   │       ├── 🖼️ Dfbak5I0ZcFYZn0iT5ETh2oTwLFGDTuonlysSBn3.png
│   │   │   │   │       ├── 🖼️ ElKdHChp3I7AOMFzEjbAmb5EGlR4JRfknkXPXV5P.png
│   │   │   │   │       ├── 🖼️ GT2F5jn5IxYbTIm8wsBmMuNXRjeNStuoKLwdpddR.png
│   │   │   │   │       ├── 🖼️ HhyjpeUnscS4YUPFjrfPBMw03iVt4ABAFGH6ehds.png
│   │   │   │   │       ├── 📕 ILHXUBCnmHtukoAosTmpk1hI0F2vx24xqlHrD605.pdf
│   │   │   │   │       ├── 🖼️ Kuls06Ig8bYSAoNGtUfqMIMI3tgrmZa3NnX5ijKR.png
│   │   │   │   │       ├── 🖼️ LZpscNuIbsE56H6ubzF50N4yqBhq0Xoeio8pLwor.png
│   │   │   │   │       ├── 🖼️ V79OlCMsRM3mO6qbrlct2eViDQBm5OOYtttaChDZ.png
│   │   │   │   │       ├── 🖼️ Ww5N8SlIR8GR3ZSGZUTBlEt5Q5ugd43nMijNWrjc.png
│   │   │   │   │       ├── 🌐 ZUx6qDNTdU08CMULEqfIOf3QQJuY6Oe7ohcxNLdP.html
│   │   │   │   │       ├── 🖼️ bXqPs4mqzxRtjpK5FOpxFCKAD3YoaBIwNOFrwHZS.png
│   │   │   │   │       ├── 🖼️ bs6F5C2XPae94apjm8M8D6P3KhKsXhv2LEuZqO4L.png
│   │   │   │   │       ├── 🖼️ cbc2ZHmWjYMLbWc3ksZV3ZGLxMhj01pvkmSqAzEh.png
│   │   │   │   │       ├── 🖼️ d7paYq3T3V9agIgIBFulsqOOVHqId89AOx3uAZHs.png
│   │   │   │   │       ├── 🖼️ ejDxzKnBvqg7y84mlRSN49JERHxMtfIa6tspaWhF.png
│   │   │   │   │       ├── 🖼️ f5N269KN7hPYsG2C9SZ4Yn1izCGsdpFAHG3AyoFi.png
│   │   │   │   │       ├── 🖼️ kwGs3dee0ZJNYNf8ZBDYQ5ow0I3wu0otJnYRAksF.png
│   │   │   │   │       ├── 🖼️ mzB1ETkzN4vWZ717uIVT8uPk75KYksYHGzhRINEx.png
│   │   │   │   │       ├── 🖼️ nqodwoabAbvJGPm8SaQAQmhqSi6VCTtCXOcRLsJS.png
│   │   │   │   │       ├── 🖼️ oeW9FbZtyYDv2UKgy3qpn5XGDyOTF9oDXpc1fNYO.png
│   │   │   │   │       ├── 🖼️ rFrYGzlFmKZPMTv7rwogsjMjQdVN8bLMDJypphjK.png
│   │   │   │   │       ├── 🖼️ udYao6TxN3ryLnpUeixUMkzGRa2NkDKONT8PhDY8.png
│   │   │   │   │       ├── 🖼️ x9ainENZ7XCjPFSbYxyW6VjfSUmJGusy0fuGb5vm.png
│   │   │   │   │       ├── 🖼️ y1ndoalHmPyraEGnKIyxZ86UJEozJZaMFkyqnrA9.png
│   │   │   │   │       └── 🖼️ zZNKgAEQLygm2qxKLyofzsJx5nO4qEWyKodrMqWo.png
│   │   │   │   ├── 📁 report-category
│   │   │   │   │   └── 📁 image
│   │   │   │   │       ├── 🖼️ 5pBpgxOEqAKouhY922Wm9jRzMl4ufhStgRChHR6W.png
│   │   │   │   │       ├── 🖼️ Id4LPVIwYr9l4MgPmckmyQKp24QFYXdLAPKYr1B2.png
│   │   │   │   │       ├── 🖼️ IznsihbRVh092ypn0bXexxtNGyUcrQbJFFt6L0qX.png
│   │   │   │   │       ├── 🖼️ KyHjUvFBfMTvMZ1hpz0bZ0HN2pUWBYzfASgq4kju.png
│   │   │   │   │       ├── 🖼️ SBSC6IsFanR2QGu2Zm9FcsA6SGcOfmBHelJWoUwS.png
│   │   │   │   │       ├── 🖼️ SNvwVkEbTDfFvRINyZ7LUetpNVxCQZXACUME9m6E.png
│   │   │   │   │       ├── 🖼️ VY32B6kwXzpJOfCZhbNXOvMBJRnYAWkzP7A8GxwT.png
│   │   │   │   │       ├── 🖼️ WoUNLoVAaJ5sMw4NTovNFpiBxLy7rcnIu630It6L.jpg
│   │   │   │   │       ├── 🖼️ bsqbhwyrJm5dhqAZTdgEckHEw9xYoMcitvPrtVpm.png
│   │   │   │   │       ├── 🖼️ dCtswUjtQxOWyGVZF3QywwlLU0DBVDy72t7NND28.png
│   │   │   │   │       ├── 🖼️ jKaHnJWpLL9WT5eEFgABmf16uNggLoJVPG5jqdUq.png
│   │   │   │   │       ├── 🖼️ mZAq1O3kPmiiNgqw0Wy99NSvusmuYr4wtdesuLUw.png
│   │   │   │   │       ├── 🖼️ pcmXrmRhhwNL2Yt73iRR3FHSiHQBGjpPAs4uXwnP.png
│   │   │   │   │       └── 🖼️ tqrh6v8jvie2qLkp7P9EDzUorzAeyNJntWhoPnOT.png
│   │   │   │   └── 📁 report-status
│   │   │   │       └── 📁 image
│   │   │   │           ├── 🖼️ J7a4P4BRKM1NFulFqUKldsZQXlcZt2efuIbk9YYx.png
│   │   │   │           ├── 🖼️ m7vPdAYgLxojWl7LZh2xW2kPh8jJKhJxhKzkZdcX.png
│   │   │   │           └── 🖼️ zASrkVCh5pT8bSzDCtejjGLO59e527LvAsU4KQ7u.png
│   │   │   └── ⚙️ .gitignore
│   │   └── ⚙️ .gitignore
│   ├── 📁 framework
│   │   ├── 📁 sessions
│   │   │   └── ⚙️ .gitignore
│   │   ├── 📁 testing
│   │   │   └── ⚙️ .gitignore
│   │   ├── 📁 views
│   │   │   ├── ⚙️ .gitignore
│   │   │   ├── 🐘 05b2739ff95fff7167101c18b7c5a0f6.php
│   │   │   ├── 🐘 08fdd75f8213f50217ffc65641615828.php
│   │   │   ├── 🐘 198a9fbf8ed50069b93918c77b3a0c40.php
│   │   │   ├── 🐘 1a59d5431a79b5b1291bbd1b8aeeeb78.php
│   │   │   ├── 🐘 1d7412b5ecd632d5fd9d41d34b227f87.php
│   │   │   ├── 🐘 202a5a157b02e629b80a82b908a52c57.php
│   │   │   ├── 🐘 27ed7cb0623a0edaa312cf4d9df355a9.php
│   │   │   ├── 🐘 2a97a7a82444716174c027a509676220.php
│   │   │   ├── 🐘 315e1b337d718772e8786fdbf7f75734.php
│   │   │   ├── 🐘 32f5b04202553daa9f8b721879d14425.php
│   │   │   ├── 🐘 33d1901d58f934a21a375f9e7eb1638d.php
│   │   │   ├── 🐘 3565ff5eb48718cfeb4cb27df671cfc2.php
│   │   │   ├── 🐘 38fb0d2321c6d8206e96057200b5db2b.php
│   │   │   ├── 🐘 3b3b243d70697b418a3b9ae0880ea88a.php
│   │   │   ├── 🐘 3cf257afc18e6764193be2b222e73b25.php
│   │   │   ├── 🐘 3e7c2c4ce0b464e4f357e3a6332d828b.php
│   │   │   ├── 🐘 401651835062a8885ca79a849986287b.php
│   │   │   ├── 🐘 41409aa27ea39a7b62f8681a2d184a43.php
│   │   │   ├── 🐘 4586e82206d63fc96d4ae7ab82d1aa04.php
│   │   │   ├── 🐘 4a674fb022d4054ba709500dffea8c75.php
│   │   │   ├── 🐘 4c5aee805dc8eaecf7348b0890d6f322.php
│   │   │   ├── 🐘 52dc8c3bb95062f3a973f196d29163b7.php
│   │   │   ├── 🐘 552e8add73c38b1489aa5059b13a9afb.php
│   │   │   ├── 🐘 57222b9e74f76a626ee516cd2a596ff8.php
│   │   │   ├── 🐘 5c5e3cad36f1bf177df1c565773833c8.php
│   │   │   ├── 🐘 5cd287b8b6727577ed5c9e872af6002e.php
│   │   │   ├── 🐘 5ec8b371fc8dfdedb7debbb805679560.php
│   │   │   ├── 🐘 5f5cc1a4b55698ac8bc346ace9c274d6.php
│   │   │   ├── 🐘 5fd3c09126ffbee86a7f301b35d345e4.php
│   │   │   ├── 🐘 60e995c8085dadeac3ea94c614f1adb6.php
│   │   │   ├── 🐘 656ec9f51f798eb3f144c0ecef5319c9.php
│   │   │   ├── 🐘 6ae986e49b0aaab6befe2c6722657319.php
│   │   │   ├── 🐘 6e8895a1e371bcfdfe495a3949c3af3d.php
│   │   │   ├── 🐘 6f7a1b6f22b0d12664c1a5d242ecb876.php
│   │   │   ├── 🐘 730f044ab2aee81bbef8a2cf7ebf49d4.php
│   │   │   ├── 🐘 75409fd17c3cda4574ade742ea178a3a.php
│   │   │   ├── 🐘 762916ad5a1d5315f5a81f2b84f3f4a2.php
│   │   │   ├── 🐘 797847159415fadb139c1a1b72ae354e.php
│   │   │   ├── 🐘 7c49c829443290123f4a96a212c27e92.php
│   │   │   ├── 🐘 7dad76e1a29e654f45a6146f58da8645.php
│   │   │   ├── 🐘 7ea242e3ea33cb7347ab8b7524d4db99.php
│   │   │   ├── 🐘 8441938719803a044db94bec431367c0.php
│   │   │   ├── 🐘 846df2f238bb7beb882e51935ac4f48c.php
│   │   │   ├── 🐘 88fa30e21969bc194e7ee41972a26a06.php
│   │   │   ├── 🐘 8a49a6039a86b27e70197131dd03c058.php
│   │   │   ├── 🐘 8c1f88614b65b32b126325025c6b334e.php
│   │   │   ├── 🐘 8dc5a2cb946d81ba0ec7957a638c5778.php
│   │   │   ├── 🐘 8ee32246cd19f35746b17f90cfa4d9c7.php
│   │   │   ├── 🐘 90880119c9d0d9b84a33c3adc98ce0ec.php
│   │   │   ├── 🐘 91546240fc26fc982096e3862eec1e87.php
│   │   │   ├── 🐘 9952f21ac89e714498721f88596b6bf0.php
│   │   │   ├── 🐘 9fda3e6082dd49a55eabfdb5412a68d5.php
│   │   │   ├── 🐘 a153befbc1927ae48a1bac784a389515.php
│   │   │   ├── 🐘 a1704d96bf830700c57cc67cb4a1c1fe.php
│   │   │   ├── 🐘 a796ed17e26baa25a9d96f84f2a72bf8.php
│   │   │   ├── 🐘 a932cc2aea90b19cff417489dff846d1.php
│   │   │   ├── 🐘 abe28d9141eb5b8746c5b598cc7ad1ae.php
│   │   │   ├── 🐘 ac524e55802df56d68ad356d2caae152.php
│   │   │   ├── 🐘 ad8cb2ded6838b6bb20db56cb5a67625.php
│   │   │   ├── 🐘 b2af3e23a3dff3fdc96918c25d054601.php
│   │   │   ├── 🐘 b85adced7fbdef83eccfcc645269a2ad.php
│   │   │   ├── 🐘 c25bd2659becc37fb3a323c357713e28.php
│   │   │   ├── 🐘 c962012f67fd2eb201a36f0149e76863.php
│   │   │   ├── 🐘 c9f17302eccd727c03f550c8075db35a.php
│   │   │   ├── 🐘 d1842e73b513407fac319a2244ca9a86.php
│   │   │   ├── 🐘 d3cc9e5344e61c5aa2e0d72fda0f5eaf.php
│   │   │   ├── 🐘 d7dc7febb827ab057ce656cb8df71026.php
│   │   │   ├── 🐘 db0d60e0c3573b6ab20196593b77005d.php
│   │   │   ├── 🐘 dcae26d755c79bb19f82ab2c6671ed7e.php
│   │   │   ├── 🐘 dd7d21c661a5e0494e096edb6f586b2d.php
│   │   │   ├── 🐘 de389ce10eb0d6022a56e27d2d15e05d.php
│   │   │   ├── 🐘 e02be25436e4d42c3d4f0d9cc0a742c8.php
│   │   │   ├── 🐘 e3502abf1d091fc45ac8fa02435eff44.php
│   │   │   ├── 🐘 e45fbc41043cd4d355be28a3dd2727a5.php
│   │   │   ├── 🐘 f34757e467325fccb4500bfbb48c30a6.php
│   │   │   ├── 🐘 fbe25e2789779ef9e48e0b183d98e4f2.php
│   │   │   ├── 🐘 fc1ca22ce976962596a7562ac657b40d.php
│   │   │   └── 🐘 fc3c20f4f6593143e0915c5aa06cea6c.php
│   │   └── ⚙️ .gitignore
│   └── 📁 logs
│       └── ⚙️ .gitignore
├── 📁 tests
│   ├── 📁 Feature
│   │   └── 🐘 ExampleTest.php
│   ├── 📁 Unit
│   │   └── 🐘 ExampleTest.php
│   └── 🐘 TestCase.php
├── ⚙️ .editorconfig
├── ⚙️ .env.example
├── ⚙️ .gitattributes
├── ⚙️ .gitignore
├── 📝 README.md
├── 📄 artisan
├── ⚙️ composer.json
├── 🐘 debug_relations.php
├── 📄 modules.txt
├── ⚙️ package.json
├── ⚙️ phpunit.xml
└── 📄 vite.config.js
```

---
*Generated by FileTree Pro Extension*


lapor/
├── app/                          # Logika utama aplikasi (backend)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/            # Controller untuk pengelolaan sistem
│   │   │   ├── User/             # Controller untuk pengguna umum
│   │   │   └── Auth/             # Controller autentikasi
│   │   ├── Middleware/           # Pengaturan hak akses
│   │   └── Requests/             # Validasi data masukan
│   ├── Models/                   # Representasi tabel basis data
│   ├── Repositories/             # Akses dan pengelolaan data
│   ├── Interfaces/               # Kontrak repository
│   └── Services/                 # Layanan khusus (MCDA, autentikasi)
│
├── database/                     # Pengelolaan basis data
│   ├── migrations/               # Definisi struktur tabel
│   └── seeders/                  # Data awal sistem
│
├── public/                       # Aset publik & PWA
│   ├── assets/
│   │   ├── admin/                # Aset antarmuka admin
│   │   └── app/                  # Aset antarmuka pengguna
│   └── index.php                 # Entry point aplikasi
│
├── resources/                    # Antarmuka pengguna
│   ├── views/
│   │   ├── admin/                # Halaman administrator
│   │   ├── app/                  # Halaman pengguna
│   │   └── auth/                 # Halaman autentikasi
│   ├── css/                      # Stylesheet
│   └── js/                       # Script frontend
│
├── routes/                       # Routing aplikasi
│   └── web.php
│
├── storage/                      # Penyimpanan file & log
│   └── app/public/               # File unggahan pengguna
│
├── config/                       # Konfigurasi sistem
├── bootstrap/                    # Inisialisasi aplikasi
└── tests/                        # Pengujian aplikasi
