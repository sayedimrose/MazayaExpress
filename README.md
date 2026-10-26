# Mazaya Express

E-commerce platform for Mazaya: a Laravel web backend (storefront, checkout, management panel, REST API) plus a Flutter mobile app for Android and iOS.

## Repository layout (monorepo)

- `/` - Laravel 12 backend (web storefront, checkout, management panel, mobile REST API)
- `mobile/` - Flutter app (package/bundle id `com.mazaya.express`)
- `lang/` - translations (English / Arabic)

## Tech stack

- Backend: PHP 8.2+, Laravel 12, MySQL
- Mobile: Flutter (Dart), Firebase (push + analytics)
- Payments: Moyasar
- SMS / OTP: MSGat

## Prerequisites

- PHP 8.2+, Composer, Node.js + npm
- MySQL
- Flutter SDK (mobile app)
- Xcode + CocoaPods (iOS builds, macOS only)

## Backend setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

> `.env` is intentionally NOT committed. Copy `.env.example` and fill in your local DB, mail, Moyasar and MSGat credentials.

## Mobile setup

```bash
cd mobile
flutter pub get
flutter run
```

Firebase config files are already included in the repo:

- `mobile/android/app/google-services.json`
- `mobile/ios/Runner/GoogleService-Info.plist`

### iOS (macOS only)

```bash
flutter pub get
flutter build ipa --release   # auto-generates ios/Podfile and runs pod install
```

Open `ios/Runner.xcworkspace` in Xcode to set your signing team and enable the Push Notifications capability.

## Firebase push notifications (server side)

Push delivery uses FCM HTTP v1. Drop the Firebase service-account JSON at:

```
storage/app/firebase/service-account.json
```

...or set `FCM_CREDENTIALS` / `FCM_PROJECT_ID` in `.env`. The service-account file contains a private key and is NOT committed - share it to each machine/server manually. Until it is present, order-status push notifications silently no-op (the in-app bell still works).

## Secrets (kept out of git)

The following are excluded via `.gitignore` and must be provided manually on each machine:

- `.env` (DB, mail, Moyasar, MSGat credentials)
- `storage/app/firebase/service-account.json` (Firebase admin key)
- `additional_files/` (contains the Firebase admin SDK key + DB dumps)

## Build / release

- Android: `cd mobile && flutter build appbundle --release` -> `build/app/outputs/bundle/release/app-release.aab`
- iOS: `flutter build ipa --release`