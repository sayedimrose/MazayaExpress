import 'dart:math';

import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../core/api_client.dart';
import '../core/app_strings.dart';
import '../models/home_models.dart';

/// Guest cart identity + live cart count, and add-to-cart helper.
class CartStore {
  CartStore._();

  /// Hard ceiling applied client-side; backend enforces the same.
  static const int absoluteMax = 99;

  /// Live notifier of `cart.count` (number of units across the cart).
  static final ValueNotifier<int> count = ValueNotifier(0);

  /// Snapshot of the structured cart payload (items + subtotal).
  static final ValueNotifier<Map<String, dynamic>> cart = ValueNotifier(const {});

  static String guestId = '';

  static Future<void> init() async {
    final prefs = await SharedPreferences.getInstance();
    guestId = prefs.getString('guest_id') ?? '';
    if (guestId.isEmpty) {
      guestId =
          'g${DateTime.now().microsecondsSinceEpoch}${Random().nextInt(99999)}';
      await prefs.setString('guest_id', guestId);
    }
    ApiClient.guestId = guestId;
    await refresh();
  }

  static Future<void> refresh() async {
    try {
      final c = await ApiClient.fetchCart(guestId);
      cart.value = c;
      count.value = (c['count'] as num?)?.toInt() ?? 0;
    } catch (_) {}
  }

  /// Effective max qty for a given product on this device:
  /// the offer cap (if any) or [absoluteMax].
  static int maxQtyFor(Product product) =>
      product.maxQty != null && product.maxQty! > 0
          ? (product.maxQty! < absoluteMax ? product.maxQty! : absoluteMax)
          : absoluteMax;

  /// Current qty of [product] in the live cart snapshot (0 if not present).
  static int currentQty(Product product) {
    final items = (cart.value['items'] as List?) ?? const [];
    for (final raw in items) {
      final m = raw as Map;
      if (m['item_no'] == product.itemNo &&
          m['uom'] == product.unit &&
          (m['barcode'] ?? '') == product.barcode) {
        return (m['qty'] as num?)?.toInt() ?? 0;
      }
    }
    return 0;
  }

  /// Add one unit, capped at [maxQtyFor]. Returns the AddOutcome describing
  /// what actually happened.
  static Future<AddOutcome> add(Product product, {int qty = 1}) async {
    final cap = maxQtyFor(product);
    final cur = currentQty(product);
    final desired = cur + qty;
    if (cur >= cap) {
      return AddOutcome.blocked(maxQty: cap);
    }
    try {
      final res = await ApiClient.addToCart(
        guestId,
        product.itemNo,
        product.unit,
        product.barcode,
        qty: qty,
      );
      if (res['success'] == true) {
        cart.value = ((res['cart'] as Map?) ?? const {}).cast<String, dynamic>();
        count.value = ((cart.value['count'] as num?)?.toInt() ?? 0);
        return AddOutcome.added(qty: desired.clamp(0, cap));
      }
      if (res['reason'] == 'max_qty') {
        return AddOutcome.blocked(maxQty: (res['max_qty'] as num?)?.toInt() ?? cap);
      }
      return AddOutcome.error();
    } catch (_) {
      return AddOutcome.error();
    }
  }

  /// Update an existing cart line to [qty]. Silently caps at [maxQtyFor].
  static Future<bool> update(Product product, int qty) async {
    final cap = maxQtyFor(product);
    final clamped = qty.clamp(0, cap);
    try {
      final res = await ApiClient.updateCart(
        guestId,
        product.itemNo,
        product.unit,
        product.barcode,
        clamped,
      );
      if (res['success'] == true) {
        cart.value = ((res['cart'] as Map?) ?? const {}).cast<String, dynamic>();
        count.value = ((cart.value['count'] as num?)?.toInt() ?? 0);
        return true;
      }
    } catch (_) {}
    return false;
  }

  /// Remove [product] from the cart entirely.
  static Future<bool> remove(Product product) async {
    try {
      final res = await ApiClient.removeFromCart(
        guestId,
        product.itemNo,
        product.unit,
        product.barcode,
      );
      if (res['success'] == true) {
        cart.value = ((res['cart'] as Map?) ?? const {}).cast<String, dynamic>();
        count.value = ((cart.value['count'] as num?)?.toInt() ?? 0);
        return true;
      }
    } catch (_) {}
    return false;
  }

  static Future<void> addWithFeedback(
    BuildContext context,
    Product product,
  ) async {
    await add(product);
  }
}

enum AddOutcomeKind { added, blocked, error }

class AddOutcome {
  AddOutcome._(this.kind, {this.maxQty, this.qty});

  factory AddOutcome.added({required int qty}) => AddOutcome._(AddOutcomeKind.added, qty: qty);
  factory AddOutcome.blocked({required int maxQty}) => AddOutcome._(AddOutcomeKind.blocked, maxQty: maxQty);
  factory AddOutcome.error() => AddOutcome._(AddOutcomeKind.error);

  final AddOutcomeKind kind;
  final int? maxQty;
  final int? qty;
}
