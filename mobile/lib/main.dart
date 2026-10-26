import 'package:flutter/material.dart';
import 'package:flutter_localizations/flutter_localizations.dart';

import 'core/app_locale.dart';
import 'core/app_theme.dart';
import 'core/auth_session.dart';
import 'core/cart_store.dart';
import 'core/location_service.dart';
import 'core/push_service.dart';
import 'core/wishlist_store.dart';
import 'screens/splash/splash_screen.dart';
import 'widgets/app_background.dart';

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await AuthSession.load();
  await WishlistStore.init();
  await CartStore.init();
  // Detect the current location in the background so the home address bar can
  // show it when the user has no saved default address.
  LocationService.detect();
  // Wire push notifications (silently does nothing until Firebase is set up).
  PushService.init();
  runApp(const HyperExpressApp());
}

/// Mazaya Express — customer storefront app (Android / iOS / tablet).
class HyperExpressApp extends StatelessWidget {
  const HyperExpressApp({super.key});

  @override
  Widget build(BuildContext context) {
    return ValueListenableBuilder<Locale>(
      valueListenable: AppLocale.notifier,
      builder: (context, locale, _) {
        return MaterialApp(
          title: 'Mazaya Express',
          debugShowCheckedModeBanner: false,
          theme: AppTheme.light,
          locale: locale,
          supportedLocales: AppLocale.supported,
          localizationsDelegates: const [
            GlobalMaterialLocalizations.delegate,
            GlobalWidgetsLocalizations.delegate,
            GlobalCupertinoLocalizations.delegate,
          ],
          // Branded pattern image behind every screen (one-line kill switch:
          // `kUseImageBackground` in core/app_colors.dart).
          builder: AppBackground.wrap,
          home: const SplashScreen(),
        );
      },
    );
  }
}
