import 'package:flutter/material.dart';

/// App-wide locale controller — English / Arabic (Arabic renders RTL).
class AppLocale {
  AppLocale._();

  static const List<Locale> supported = [Locale('en'), Locale('ar')];

  static final ValueNotifier<Locale> notifier =
      ValueNotifier<Locale>(const Locale('en'));

  static Locale get locale => notifier.value;

  static bool get isArabic => locale.languageCode == 'ar';

  static void setLanguage(String languageCode) {
    if (locale.languageCode == languageCode) return;
    notifier.value = Locale(languageCode);
  }

  static void toggle() => setLanguage(isArabic ? 'en' : 'ar');
}
