import 'package:flutter/material.dart';

import '../core/app_colors.dart';

/// Full-screen branded pattern painted behind every route.
///
/// Wired into `MaterialApp.builder` in `main.dart`, so it sits *behind* the
/// navigator: where a screen uses the transparent [AppColors.scaffold] colour
/// (which they all do while [kUseImageBackground] is `true`) the pattern shows
/// through, and white cards / headers still sit on top of it.
///
/// Reverting to the plain grey background is a one-line change: set
/// `kUseImageBackground = false` in `core/app_colors.dart`.
class AppBackground {
  AppBackground._();

  /// Asset painted behind the app (`pubspec.yaml` already ships `assets/images/`).
  static const String asset = 'assets/images/screen_bg.jpg';

  /// White veil laid over the artwork so the illustration reads as a light
  /// watermark instead of a full-strength pattern.
  ///
  /// The value is the *white* share of the blend, so `1 - veil` is the fraction
  /// of the artwork that survives: `0.0` keeps the image exactly as it is on
  /// disk, `0.93` leaves only 7 % of it (what a 7 %-opacity image on a white
  /// page would look like), and `1.0` washes it out to plain white. Lower the
  /// value to make the pattern more prominent, raise it to fade it further — no
  /// need to re-export the asset. Keep it in `0.90`–`0.95` for the intended
  /// "barely-there watermark" look (5–10 % of the artwork).
  static const double veil = 0.93;

  /// `MaterialApp.builder` hook — returns the app untouched when the branded
  /// background is switched off.
  static Widget wrap(BuildContext context, Widget? child) {
    final content = child ?? const SizedBox.shrink();
    if (!kUseImageBackground) return content;

    return Stack(
      fit: StackFit.expand,
      children: [
        Image.asset(
          asset,
          fit: BoxFit.cover,
          alignment: Alignment.topCenter,
          // The pattern is a flat illustration — cheaper decoding is fine.
          filterQuality: FilterQuality.medium,
        ),
        // Veil with white rather than setting an opacity on the image: the app
        // paints straight onto the window, so an alpha-blended asset would be
        // *darkened* by the unpainted page behind it. A white layer on top
        // lightens the pattern instead — which is what we actually want.
        if (veil > 0)
          ColoredBox(color: Colors.white.withValues(alpha: veil)),
        content,
      ],
    );
  }
}
