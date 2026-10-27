# 🚀 Mazaya Express — Project Handoff

> Read this first after cloning. It captures everything the last dev session established,
> so you (or a fresh Cline session) can pick up exactly where we left off.

## What this is (monorepo)
- `/` — Laravel 12 backend: storefront, checkout, management panel, mobile REST API
- `mobile/` — Flutter app (Android + iOS), package / bundle id `com.mazaya.express`
- Payments: Moyasar · SMS/OTP: MSGat · Push: Firebase Cloud Messaging (HTTP v1)

## Current state
- Android release AAB built for version `1.0.7+9` → kept in `release/` (NOT in git).
- iOS bundle id corrected to `com.mazaya.express` in `mobile/ios/Runner.xcodeproj/project.pbxproj`.
- Firebase iOS configured: `mobile/ios/Runner/GoogleService-Info.plist` is present and wired
  into the Xcode project. `Firebase.initializeApp()` lives in `mobile/lib/core/push_service.dart`
  (no SwiftUI AppDelegate init needed).
- Split checkout (backend + Flutter) implemented, not yet deployed / built.
- Announcement popup supports multiple announcements + action URLs.

## Next up — iOS build on macOS
1. In Xcode, open `mobile/ios/Runner.xcworkspace`, set your signing team, enable Push Notifications.
2. `cd mobile && flutter pub get`
3. `flutter build ipa --release`   # auto-generates ios/Podfile + runs pod install
4. For real device push: add an APNs key in Firebase Console → Cloud Messaging → APNs.

## Secrets (intentionally NOT in git — recreate/provide on each machine)
- `.env` — DB, mail, Moyasar (`MOYASAR_*`), MSGat (`MSGAT_*`), `APP_KEY`
- `storage/app/firebase/service-account.json` — Firebase admin key for FCM push
- `public/products-images/` — 2.5 GB product photos (only needed for local rendering)

## Fresh setup
```bash
git clone https://github.com/sayedimrose/MazayaExpress.git
cd MazayaExpress

# Backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve

# Mobile
cd mobile
flutter pub get
flutter build appbundle --release   # Android
flutter build ipa --release         # iOS (macOS only)
```

## Paste this into a new Cline session for full context
```
Continue Mazaya Express iOS setup. Monorepo: Laravel 12 (root) + Flutter app (mobile/).
iOS bundle id = com.mazaya.express (already fixed in project.pbxproj).
Firebase iOS already configured: ios/Runner/GoogleService-Info.plist is in place and
wired into the Xcode project; Firebase.initializeApp() lives in mobile/lib/core/push_service.dart
(no SwiftUI AppDelegate init needed). App version is 1.0.7+9.
Goal: get a local iOS build working - set the Xcode signing team, enable Push Notifications
capability, then run `flutter pub get` and `flutter build ipa --release`.
Secrets NOT in git (recreate locally): .env, and storage/app/firebase/service-account.json.
```
