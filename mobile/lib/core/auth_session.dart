import 'dart:convert';

import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';

/// Auth state — persists the token and user across app restarts.
class AuthSession {
  AuthSession._();

  static const String _kToken = 'auth_token';
  static const String _kUser = 'auth_user';

  /// Bumped whenever the session changes so listeners (e.g. the home address
  /// bar) can refresh without a full app reload.
  static final ValueNotifier<int> revision = ValueNotifier(0);

  static String? token;
  static String? name;
  static String? email;
  static String? phone;
  static String? age;
  static String? gender;
  static bool phoneVerified = false;
  static bool emailVerified = false;

  static bool get isLoggedIn => token != null && token!.isNotEmpty;

  static Future<void> load() async {
    final prefs = await SharedPreferences.getInstance();
    final storedToken = prefs.getString(_kToken);
    token = (storedToken != null && storedToken.isNotEmpty) ? storedToken : null;
    final raw = prefs.getString(_kUser);
    if (raw != null) {
      final user = jsonDecode(raw) as Map<String, dynamic>;
      name = user['name'] as String?;
      email = user['email'] as String?;
      phone = user['phone'] as String?;
      age = user['age']?.toString();
      gender = user['gender'] as String?;
      phoneVerified = (user['phone_verified'] as bool?) ?? false;
      emailVerified = (user['email_verified'] as bool?) ?? false;
    }
    revision.value++;
  }

  static Future<void> save(String newToken, Map<String, dynamic> user) async {
    token = newToken;
    name = user['name'] as String?;
    email = user['email'] as String?;
    phone = user['phone'] as String?;
    age = user['age']?.toString();
    gender = user['gender'] as String?;
    phoneVerified = (user['phone_verified'] as bool?) ?? false;
    emailVerified = (user['email_verified'] as bool?) ?? false;
    await _persist();
    revision.value++;
  }

  static Future<void> updateUser(Map<String, dynamic> user) async {
    name = user['name'] as String? ?? name;
    email = user['email'] as String? ?? email;
    phone = user['phone'] as String? ?? phone;
    if (user.containsKey('age')) age = user['age']?.toString();
    if (user.containsKey('gender')) gender = user['gender'] as String?;
    phoneVerified = (user['phone_verified'] as bool?) ?? phoneVerified;
    emailVerified = (user['email_verified'] as bool?) ?? emailVerified;
    await _persist();
    revision.value++;
  }

  static Future<void> clear() async {
    token = null;
    name = null;
    email = null;
    phone = null;
    age = null;
    gender = null;
    phoneVerified = false;
    emailVerified = false;
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(_kToken);
    await prefs.remove(_kUser);
    revision.value++;
  }

  static Future<void> _persist() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_kToken, token ?? '');
    await prefs.setString(
      _kUser,
      jsonEncode({
        'name': name,
        'email': email,
        'phone': phone,
        'age': age,
        'gender': gender,
        'phone_verified': phoneVerified,
        'email_verified': emailVerified,
      }),
    );
  }
}
