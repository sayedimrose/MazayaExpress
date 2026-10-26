import 'package:flutter/material.dart';

/// Brand palette shared with the Hyper Mazaya web storefront / management panel.
///
/// While this flag is `true` the branded pattern in `assets/images/screen_bg.jpg`
/// is painted behind every screen (see `widgets/app_background.dart`) and every
/// screen uses the transparent [AppColors.scaffold] colour. Flip it to `false`
/// to go straight back to the flat grey [AppColors.background].
const bool kUseImageBackground = true;

class AppColors {
  AppColors._();

  // Brand greens (brand-50 .. brand-900 from the web theme)
  static const Color brand50 = Color(0xFFF0F7F3);
  static const Color brand100 = Color(0xFFDCECE2);
  static const Color brand200 = Color(0xFFB9D8C6);
  static const Color brand300 = Color(0xFF95D5B2);
  static const Color brand400 = Color(0xFF5F9A7F);
  static const Color brand500 = Color(0xFF40916C);
  static const Color brand600 = Color(0xFF2C634D);
  static const Color brand700 = Color(0xFF1B4332); // primary
  static const Color brand800 = Color(0xFF17382A);
  static const Color brand900 = Color(0xFF122C21);

  // Accent (orange)
  static const Color accent = Color(0xFFE08520);
  static const Color accentDark = Color(0xFFC77018);
  static const Color accentSoft = Color(0xFFFFE0B2);

  // Neutrals
  static const Color background = Color(0xFFF5F5F4);
  static const Color surface = Colors.white;
  static const Color border = Color(0xFFE8E6E1);
  static const Color textPrimary = Color(0xFF1A1A1A);
  static const Color textBody = Color(0xFF2D2D2D);
  static const Color textMuted = Color(0xFF6B7280);
  static const Color textFaint = Color(0xFF9CA3AF);

  /// Background painted by every `Scaffold` — transparent while the branded
  /// image background is enabled, the flat grey otherwise.
  static const Color scaffold =
      kUseImageBackground ? Colors.transparent : background;

  // Feedback
  static const Color success = Color(0xFF40916C);
  static const Color successSoft = Color(0xFFD4EDDA);
  static const Color danger = Color(0xFFEF4444);
  static const Color dangerSoft = Color(0xFFFEE2E2);
  static const Color dangerDark = Color(0xFFDC2626);

  // Order-status extras (see `core/status_colors.dart`)
  static const Color info = Color(0xFF0F766E); // teal — ready for pickup
  static const Color infoSoft = Color(0xFFD5EDE7);
  static const Color maroon = Color(0xFFB02A37); // deep red — returned
  static const Color maroonSoft = Color(0xFFF8D7DA);
}
