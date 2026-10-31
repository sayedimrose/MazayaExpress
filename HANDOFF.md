# 🚀 Mazaya Express — COMPLETE Project Handoff (macOS / Cline)

> Single source of truth for handing this project to a new machine or a fresh Cline session.
> Includes credentials/secrets INTENTIONALLY — private repo, single owner.

## 1. Identity / branding
- E-commerce / web brand: **Hyper Mazaya** — live site https://hypermazaya.com
- Mobile app name (Play Store / App Store): **Mazaya Express**
- Package / bundle id: `com.mazaya.express`
- Support email: support@mazayahyper.com
- Mail domain: mazayahyper.com

## 2. Repo layout (monorepo)
- `/` — Laravel 12 backend: web storefront, checkout, management panel, mobile REST API (`routes/api.php`)
- `mobile/` — Flutter app (Android + iOS)
- `lang/` — EN/AR translations
- `additional_files/` — Firebase keys, DB dumps, app icons, reference assets
- `release/` — built APK/AAB files (v1.0.2 → v1.0.7)
- `graphic_design/` — design/source assets
- `public/products-images/` — product catalog images (~2.5 GB, 11,824 files)

## 3. Tech stack
- Backend: PHP 8.2+, Laravel 12, MySQL
- Web frontend: Blade + Tailwind CSS + Vite
- Mobile: Flutter / Dart, Firebase (push + analytics)
- Payments: Moyasar (currently TEST keys)
- SMS / OTP: MSGat (Msegat)
- Push: Firebase Cloud Messaging HTTP v1 — `app/Support/PushNotifier.php`

## 4. Environment & secrets (full .env values)
```
APP_NAME="Hyper Mazaya"
APP_ENV=local
APP_KEY=base64:UjLLcAFgaEG6JxK1RiuO8OHAEQfDs4ZR906KLAhM8hA=
APP_DEBUG=true
APP_URL=http://localhost            # production: https://hypermazaya.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mazaya_ecommerce
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=mail.mazayahyper.com
MAIL_PORT=465
MAIL_USERNAME=testmail@mazayahyper.com
MAIL_PASSWORD=Abbas@123
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="testmail@mazayahyper.com"
MAIL_FROM_NAME="${APP_NAME}"

MSGAT_ENABLED=true
MSGAT_BASE_URL=https://www.msegat.com/gw/sendsms.php
MSGAT_USERNAME=onlinemazaya
MSGAT_API_KEY=DE5380C0C6F8AC823204EE6B4480FDE8
MSGAT_SENDER="Mazaya Food"

MOYASAR_MODE=test
MOYASAR_PUBLISHABLE_KEY=pk_test_4zhqQZzZkUpjbqaMUZHg4j9uEGpfHqBqmp7PU4qj
MOYASAR_SECRET_KEY=sk_test_evNdVcTDAcgppYrvQQezjJXSZb8zR8wxihjEWZda
MOYASAR_CURRENCY=SAR
```

## 5. Firebase
- Project: `mazaya-express` (number 169384973114)
- Android app id: `1:169384973114:android:710813e777e7019910b603` (package com.mazaya.express)
- iOS app id: `1:169384973114:ios:4c6ac39cb25b7d1810b603` (bundle com.mazaya.express)
- Admin SDK: `additional_files/mazaya-express-firebase-adminsdk-fbsvc-268f6e4b41.json` (client_email firebase-adminsdk-fbsvc@mazaya-express.iam.gserviceaccount.com)
- Server FCM credentials path: `storage/app/firebase/service-account.json` (or set `FCM_CREDENTIALS` in .env)
- Flutter init: `Firebase.initializeApp()` in `mobile/lib/core/push_service.dart` — NO SwiftUI AppDelegate init needed.
- Android config: `mobile/android/app/google-services.json`
- iOS config: `mobile/ios/Runner/GoogleService-Info.plist` (already wired into project.pbxproj)

## 6. Database
- Local dev (XAMPP): MySQL, db `mazaya_ecommerce` (root, no password). Also `mazaya_system`, `mazaya_warehouse` (see config/database.php).
- Production (shared hosting): `u542108356_mz_ecom` + `u542108356_mz_system`
- Dumps (in additional_files/): u542108356_mz_ecom.sql (60 MB), u542108356_mz_system.sql (90 KB), mob_system.sql (187 KB), mob_ecom.sql (114 MB — NOT in git)

## 7. Hosting & deployment
- Shared hosting (SSH username format suggests Hostinger — confirm in hosting panel).
- SSH user: `u542108356` / password: `Mazaya@654`
- Web root: `htdocs/`
- Deploy method: base64-encode files, then over SSH: `echo '...' | base64 -d > htdocs/<path>`
- Deploy scripts: `_deploy_ssh.ps1` + `_deploy_*.txt` (Windows PowerShell; on Mac use `ssh` + `base64 -d` manually)
- Live domain: hypermazaya.com · SMTP: mail.mazayahyper.com

## 8. Versions & releases
- App version: `1.0.7+9` (mobile/pubspec.yaml)
- Latest Android build: `release/mazayaexpress-1.0.7.aab` (63.7 MB) — also at `mobile/build/app/outputs/bundle/release/app-release.aab`
- release/ contains 1.0.2 → 1.0.7 (each as .aab + .apk)

## 9. Build & publish
```bash
# Web (Laravel)
composer install
npm install && npm run build

# Android (AAB for Play Store)
cd mobile && flutter build appbundle --release

# iOS (macOS only)
cd mobile && flutter pub get && flutter build ipa --release
# then open ios/Runner.xcworkspace in Xcode: set signing team + enable Push Notifications
```

## 10. Large files NOT in git (copy manually once to the Mac)
- `MazayaEcommerce.zip` (3.27 GB) — full project backup
- `additional_files/mob_ecom.sql` (114 MB) — exceeds GitHub 100 MB/file limit
- `public/products-images/` (2.5 GB) — committed to git, but if push fails, copy folder manually

## 11. Fresh setup on macOS
```bash
git clone https://github.com/sayedimrose/MazayaExpress.git
cd MazayaExpress
composer install
cp .env.example .env    # .env is committed too, so this may already exist
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve

cd mobile
flutter pub get
flutter build ipa --release   # iOS
flutter build appbundle --release  # Android
```

## 12. Paste this into a fresh Cline session for full context
```
You are continuing the Mazaya Express project. Monorepo: Laravel 12 (root) + Flutter app (mobile/).
Brand: Hyper Mazaya (web https://hypermazaya.com); app name: Mazaya Express; package/bundle: com.mazaya.express.
Read HANDOFF.md in the repo root first — it contains full credentials, Firebase config, DB/hosting details,
and the current version 1.0.7+9. Next goal: build & publish iOS (set Xcode signing team + Push Notifications),
and continue web/Android releases. Firebase.initializeApp() is in mobile/lib/core/push_service.dart.
```