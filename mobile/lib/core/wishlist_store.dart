import 'dart:math';

import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../core/api_client.dart';
import '../models/home_models.dart';

/// Guest wishlist identity + live count, add/remove helpers.
class WishlistStore {
  WishlistStore._();

  /// Bumped whenever the wishlist changes so listeners (cards, screens,
  /// bottom-nav badge) can refresh without a full reload.
  static final ValueNotifier<int> count = ValueNotifier(0);

  /// Snapshot of the structured payload from `/api/mobile/wishlist`.
  static final ValueNotifier<Map<String, dynamic>> wishlist =
      ValueNotifier(const {});

  static String guestId = '';

  static Future<void> init() async {
    final prefs = await SharedPreferences.getInstance();
    guestId = prefs.getString('wishlist_guest_id') ?? '';
    if (guestId.isEmpty) {
      guestId =
          'w${DateTime.now().microsecondsSinceEpoch}${Random().nextInt(99999)}';
      await prefs.setString('wishlist_guest_id', guestId);
    }
    ApiClient.wishlistGuestId = guestId;
    await refresh();
  }

  static Future<void> refresh() async {
    try {
      final res = await ApiClient.getWishlist(guestId);
      final w = ((res['wishlist'] as Map?) ?? const {}).cast<String, dynamic>();
      wishlist.value = w;
      count.value = (w['count'] as num?)?.toInt() ?? 0;
    } catch (_) {}
  }

  /// True if [product] is currently saved.
  static bool contains(Product p) {
    final items = (wishlist.value['items'] as List?) ?? const [];
    for (final raw in items) {
      final m = raw as Map;
      if (m['item_no'] == p.itemNo &&
          m['uom'] == p.unit &&
          (m['barcode'] ?? '') == p.barcode) {
        return true;
      }
    }
    return false;
  }

  /// Add [product] to the wishlist.
  static Future<bool> add(Product p) async {
    try {
      final res = await ApiClient.addToWishlist(
        guestId,
        p.itemNo,
        p.unit,
        p.barcode,
      );
      if (res['success'] == true) {
        wishlist.value =
            ((res['wishlist'] as Map?) ?? const {}).cast<String, dynamic>();
        count.value =
            ((wishlist.value['count'] as num?)?.toInt() ?? count.value);
        return true;
      }
    } catch (_) {}
    return false;
  }

  /// Remove [product] from the wishlist.
  static Future<bool> remove(Product p) async {
    try {
      final res = await ApiClient.removeFromWishlist(
        guestId,
        p.itemNo,
        p.unit,
        p.barcode,
      );
      if (res['success'] == true) {
        wishlist.value =
            ((res['wishlist'] as Map?) ?? const {}).cast<String, dynamic>();
        count.value =
            ((wishlist.value['count'] as num?)?.toInt() ?? count.value);
        return true;
      }
    } catch (_) {}
    return false;
  }

  /// Toggle a product's wishlist membership. Returns the new state.
  static Future<bool> toggle(Product p) async {
    if (contains(p)) {
      final ok = await remove(p);
      return ok ? false : true; // unchanged on failure
    }
    final ok = await add(p);
    return ok ? true : false;
  }
}