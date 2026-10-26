# Push notifications (order status) — activation guide

The app is already wired for Firebase Cloud Messaging (FCM):

* `lib/core/push_service.dart` initialises Firebase, asks for permission, and
  registers the device token with `POST /api/mobile/push/token`.
* The backend stores tokens in the `push_tokens` table and sends a push every
  time an order status changes (`App\Support\PushNotifier`) — from the
  management panel **and** automatically when a card payment is confirmed.

Push stays **silent** (no crash, no error) until a Firebase project exists for
this app. Two files are needed:

## 1. App side — `google-services.json`

1. Create a project at <https://console.firebase.google.com>.
2. Add an **Android** app with package name `com.mazaya.express`
   (`android/app/build.gradle.kts` → `applicationId`).
3. Download `google-services.json` and drop it in `android/app/`.
4. Register the SHA-1 of the release keystore if you want Play-store installs.
5. **Add the google-services Gradle plugin** — it is *not* in this project yet,
   and without it the `google-services.json` values never reach the APK:

   `android/settings.gradle.kts` → `plugins { … }`
   ```kotlin
   id("com.google.gms.google-services") version "4.4.2" apply false
   ```

   `android/app/build.gradle.kts` → `plugins { … }`
   ```kotlin
   id("com.google.gms.google-services")
   ```

   (Running `flutterfire configure` instead does this wiring for you.)
6. Rebuild: `flutter build apk --release`.

## 2. Server side — service account

1. Firebase console → Project settings → **Service accounts** → *Generate new
   private key*.
2. Upload the JSON to the server as
   `storage/app/firebase/service-account.json`
   (or set `FCM_CREDENTIALS=/absolute/path.json` in `.env`).
3. Optional: `FCM_PROJECT_ID=your-project-id` in `.env`
   (otherwise it is read from the JSON).
4. `php artisan optimize:clear` on the server.

That is it — `PushNotifier::configured()` becomes true and every
`sendOrderStatus()` call starts delivering notifications.

## What is sent

| Trigger | Title | Body |
|---|---|---|
| Management updates the status | `Order HYM-26000001 • Out for delivery` | `Your order HYM-26000001 is now Out for delivery.` |
| Card payment confirmed (Moyasar) | `Order HYM-26000001 • Confirmed` | `Payment received — your order HYM-26000001 is confirmed.` |

Each send is also recorded through `NotificationRecorder` (channel `push`)
with status `sent` or `skipped`, so the admin sees exactly what went out.

## In-app feed (works **without** Firebase)

The app's top-bar bell is **not** dependent on FCM. Every status change also
writes a customer-facing row through `NotificationRecorder`
(channel `in_app`, type `order_update`), and the app reads it back from:

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/mobile/notifications` | feed (latest 50) + `unread_count` |
| POST | `/api/mobile/notifications/{id}/read` | mark one as read |
| POST | `/api/mobile/notifications/read-all` | clear every unread dot |

Only `channel = in_app` rows are returned, so OTP / password-reset audit
entries never leak into the customer's feed. The panel renders the status in
the customer's own language (the backend stores the English label plus the
machine `status_code`).

So order updates already reach signed-in customers on the bell today; adding
the Firebase files below simply adds the system-tray push on top of it.

## Without Firebase (today)

* The shell polls `GET /api/mobile/notifications` every **15 seconds** while the
  app is in the foreground, on resume, and right after login — so the bell's
  unread dot appears on its own, without the customer tapping it.
* When the unread count rises, an in-app banner slides up (with a *View* action
  that opens the bell panel).
* Traffic is tiny: one authenticated GET per 15 s; nothing runs while the app is
  backgrounded, and nothing at all once it is closed.

## What only Firebase can do

Notifications in the **system tray while the app is closed/killed** (Gmail /
Amazon style) are impossible without a push transport — Android only wakes a
terminated app through FCM. Polling cannot cover that case: the OS suspends all
timers once the app is backgrounded. Everything on the receiving side is already
written (`PushService` foreground/background/tap handlers + `PushNotifier` on
the server), so it starts working the moment the two files below exist.
