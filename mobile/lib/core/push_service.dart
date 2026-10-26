import 'dart:async';

import 'package:firebase_core/firebase_core.dart';
import 'package:firebase_messaging/firebase_messaging.dart';
import 'package:flutter/foundation.dart';

import 'api_client.dart';
import 'auth_session.dart';

/// Firebase Cloud Messaging wiring for order-status push notifications.
///
/// Active once the Firebase project is wired into the build
/// (`android/app/google-services.json` + the `google-services` Gradle plugin).
/// [init] is deliberately fault-tolerant: if Firebase is unavailable the app
/// keeps working normally, it simply receives no pushes.
class PushService {
  PushService._();

  static bool _initialised = false;
  static bool _listenersAttached = false;

  static bool get isReady => _initialised;

  /// Title of the newest push that arrived **while the app was open**. Android
  /// draws no system notification for foreground messages, so the app shows its
  /// own banner instead.
  static final ValueNotifier<String?> foregroundTitle =
      ValueNotifier<String?>(null);

  /// Bumped whenever a push arrives or a tray notification is tapped, so the
  /// bell can refresh its unread count immediately.
  static final ValueNotifier<int> signal = ValueNotifier<int>(0);

  /// Order id carried by a tapped order-status notification. The shell consumes
  /// it and opens that order's tracking screen.
  static final ValueNotifier<int?> pendingOrderId = ValueNotifier<int?>(null);

  static Future<void> init() async {
    if (_initialised) return;
    try {
      if (Firebase.apps.isEmpty) {
        await Firebase.initializeApp();
      }
      final messaging = FirebaseMessaging.instance;
      _attachListeners(messaging);
      _initialised = true;

      // None of these is awaited: on Android 13+ the permission dialog can sit
      // unanswered behind the lock screen, and that must never hold back the
      // device token the server needs in order to send anything at all.
      unawaited(_registerToken(messaging));
      unawaited(_requestPermission(messaging));
      unawaited(_launchFromNotification(messaging));
    } catch (e) {
      debugPrint('[push] init failed: $e');
      _initialised = false;
    }
  }

  /// Called right after a successful sign-in / registration so the device token
  /// is attached to the account that just logged in.
  static Future<void> sync() async {
    if (!_initialised) {
      await init();
    }
    if (!_initialised) return;
    await _registerToken(FirebaseMessaging.instance);
  }

  static Future<void> _registerToken(FirebaseMessaging messaging) async {
    try {
      final token = await messaging.getToken();
      if (token == null || token.isEmpty) {
        debugPrint('[push] getToken() returned no token');
        return;
      }
      await _sendToken(token);
    } catch (e) {
      debugPrint('[push] getToken failed: $e');
    }
  }

  static Future<void> _requestPermission(FirebaseMessaging messaging) async {
    try {
      await messaging.requestPermission(alert: true, badge: true, sound: true);
    } catch (e) {
      debugPrint('[push] permission request failed: $e');
    }
  }

  /// Covers the case where the app was launched by tapping a tray notification
  /// while it was terminated.
  static Future<void> _launchFromNotification(
    FirebaseMessaging messaging,
  ) async {
    try {
      final launch = await messaging.getInitialMessage();
      if (launch != null) _handleTap(launch);
    } catch (e) {
      debugPrint('[push] getInitialMessage failed: $e');
    }
  }

  /// Foreground pushes, token refreshes and tray taps all need to poke the UI.
  /// Attached once so listeners never stack up.
  static void _attachListeners(FirebaseMessaging messaging) {
    if (_listenersAttached) return;
    _listenersAttached = true;

    messaging.onTokenRefresh.listen(_sendToken);

    FirebaseMessaging.onMessage.listen((message) {
      foregroundTitle.value = message.notification?.title;
      signal.value++;
    });

    FirebaseMessaging.onMessageOpenedApp.listen(_handleTap);
  }

  /// A notification was tapped: refresh the bell and, for order updates, hand
  /// the order id to the shell so it can open the tracking screen.
  static void _handleTap(RemoteMessage message) {
    final raw = message.data['order_id'];
    final orderId = raw is int ? raw : int.tryParse('${raw ?? ''}');
    if (orderId != null && orderId > 0) pendingOrderId.value = orderId;
    signal.value++;
  }

  static Future<void> _sendToken(String token) async {
    if (!AuthSession.isLoggedIn || token.isEmpty) return;
    try {
      await ApiClient.registerPushToken(token);
      debugPrint('[push] device token registered');
    } catch (e) {
      debugPrint('[push] token registration failed: $e');
    }
  }
}
