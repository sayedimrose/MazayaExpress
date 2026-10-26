import 'package:flutter/foundation.dart';

/// Cross-screen navigation signals (e.g. jump straight to a bottom-nav tab).
class AppNav {
  AppNav._();

  /// Bottom-nav tab index (0 = Home/Shop, 1 = Offers, 2 = Cart, 3 = Wishlist).
  static final ValueNotifier<int> tab = ValueNotifier<int>(0);

  static void goHome() => tab.value = 0;
}