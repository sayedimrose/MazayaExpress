import 'package:flutter/material.dart';

import 'app_colors.dart';
import 'app_strings.dart';

/// Badge colours for each order status.
///
/// The palette follows the management panel (`order_statuses.badge_class`) so a
/// status looks the same in the app and on the website — with the "in progress"
/// and hand-over states pulled apart so they stay easy to tell apart at a
/// glance.
class StatusColors {
  const StatusColors(this.background, this.foreground);

  final Color background;
  final Color foreground;

  /// Pending — neutral grey (same tone as the management panel).
  static const StatusColors _pending =
      StatusColors(AppColors.border, AppColors.textMuted);

  /// Confirmed (and the internal "Preparing" step) — soft brand green.
  static const StatusColors _confirmed =
      StatusColors(AppColors.successSoft, AppColors.brand700);

  /// Out for delivery — amber.
  static const StatusColors _outForDelivery =
      StatusColors(AppColors.accentSoft, AppColors.accentDark);

  /// Ready for pickup — teal.
  static const StatusColors _readyForPickup =
      StatusColors(AppColors.infoSoft, AppColors.info);

  /// Delivered — solid brand green (the order is complete).
  static const StatusColors _delivered =
      StatusColors(AppColors.brand700, Colors.white);

  /// Cancelled — red.
  static const StatusColors _cancelled =
      StatusColors(AppColors.dangerSoft, AppColors.dangerDark);

  /// Returned — deep red.
  static const StatusColors _returned =
      StatusColors(AppColors.maroonSoft, AppColors.maroon);

  static const Map<String, StatusColors> _byCode = {
    'pending': _pending,
    'confirmed': _confirmed,
    // "Preparing" is an internal warehouse step — the customer sees Confirmed.
    'preparing': _confirmed,
    'out_for_delivery': _outForDelivery,
    'ready_for_pickup': _readyForPickup,
    'delivered': _delivered,
    'cancelled': _cancelled,
    'returned': _returned,
  };

  /// Badge colours for a status code — unknown codes fall back to the neutral
  /// grey used for [pending].
  static StatusColors of(String? code) =>
      _byCode[(code ?? '').toLowerCase().trim()] ?? _pending;
}

/// Localised label for an order-status [code] (e.g. `out_for_delivery`).
///
/// Uses the app's own strings so the label always follows the app language;
/// [fallback] — normally the label the API sent — is used for codes the app
/// does not know about.
String orderStatusLabel(BuildContext context, String code, String fallback) {
  final normalised = code.toLowerCase().trim();
  final key = 'status_$normalised';
  final localised = context.tr(key);
  if (localised != key) return localised;
  return fallback.isEmpty ? normalised : fallback;
}
