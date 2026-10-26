import 'dart:convert';
import 'dart:io' show Platform;

import 'package:http/http.dart' as http;
import 'package:package_info_plus/package_info_plus.dart';

import '../core/app_locale.dart';
import '../core/auth_session.dart';
import '../models/announcement_models.dart';
import '../models/home_models.dart';

/// Thin client for the Laravel mobile API (guest home + search).
class ApiClient {
  ApiClient._();

  /// API base URL — points at the live server. Override for local dev with:
  /// `flutter run --dart-define=API_BASE_URL=http://10.0.2.2/MazayaEcommerce/public`
  static const String _apiBase = String.fromEnvironment('API_BASE_URL');

  static String get baseUrl =>
      _apiBase.isNotEmpty ? _apiBase : 'https://hypermazaya.com';

  /// Returns true if the current app version meets the server minimum.
  /// Call once at startup; if false the app must force-update.
  ///
  /// The version is read from the installed app via [PackageInfo] (the value in
  /// pubspec.yaml), never hard-coded, so it can never drift from the build.
  static Future<bool> checkVersion() async {
    try {
      final res = await http.get(
        _uri('/api/mobile/version', const {}),
      );
      if (res.statusCode != 200) return true; // server error → allow
      final data = jsonDecode(res.body) as Map<String, dynamic>;
      final min = (data['min_version'] as String?) ?? '0.0.0';
      final info = await PackageInfo.fromPlatform();
      return _versionAtLeast(info.version, min);
    } catch (_) {
      return true; // any failure → allow (fails open, never blocks users)
    }
  }

  /// Compares dotted version strings (`1.2.3`) segment by segment.
  static bool _versionAtLeast(String current, String minimum) {
    final cur = current.split('.').map(int.tryParse).toList();
    final min = minimum.split('.').map(int.tryParse).toList();
    for (int i = 0; i < 3; i++) {
      final c = i < cur.length ? (cur[i] ?? 0) : 0;
      final m = i < min.length ? (min[i] ?? 0) : 0;
      if (c > m) return true;
      if (c < m) return false;
    }
    return true;
  }

  static String get _locale => AppLocale.isArabic ? 'ar' : 'en';

  static Uri _uri(String path, Map<String, String> query) =>
      Uri.parse('$baseUrl$path').replace(queryParameters: query);

  static Future<HomeData> fetchHome() async {
    final res = await http.get(_uri('/api/mobile/home', {'locale': _locale}));
    if (res.statusCode != 200) {
      throw Exception('Failed to load home (${res.statusCode})');
    }
    return HomeData.fromJson(jsonDecode(res.body) as Map<String, dynamic>);
  }

  /// Active launch popups / announcements to show when the app opens.
  static Future<List<Announcement>> fetchAnnouncements() async {
    try {
      final res = await http.get(
        _uri('/api/mobile/announcements', {'locale': _locale}),
      );
      if (res.statusCode != 200) return const [];
      final data = jsonDecode(res.body) as Map<String, dynamic>;
      final items = data['announcements'] as List? ?? const [];
      return items
          .map((e) => Announcement.fromJson(e as Map<String, dynamic>))
          .toList();
    } catch (_) {
      return const [];
    }
  }

  static Future<List<Product>> search(String query) async {
    final res = await http.get(
      _uri('/api/mobile/search', {'q': query, 'locale': _locale}),
    );
    if (res.statusCode != 200) {
      throw Exception('Search failed (${res.statusCode})');
    }
    final data = jsonDecode(res.body) as Map<String, dynamic>;
    final items = data['items'] as List? ?? const [];
    return items
        .map((e) => Product.fromJson(e as Map<String, dynamic>))
        .toList();
  }

  static Future<List<Product>> fetchCategoryProducts(String category) async {
    final res = await http.get(
      _uri('/api/mobile/search', {'category': category, 'locale': _locale}),
    );
    if (res.statusCode != 200) {
      throw Exception('Category browse failed (${res.statusCode})');
    }
    final data = jsonDecode(res.body) as Map<String, dynamic>;
    final items = data['items'] as List? ?? const [];
    return items
        .map((e) => Product.fromJson(e as Map<String, dynamic>))
        .toList();
  }

  /// Category list used by the listing filter sheet.
  static Future<List<Category>> fetchCategories() async {
    final res = await http.get(_uri('/api/mobile/categories', {'locale': _locale}));
    if (res.statusCode != 200) {
      throw Exception('Categories failed (${res.statusCode})');
    }
    final data = jsonDecode(res.body) as Map<String, dynamic>;
    final items = data['categories'] as List? ?? const [];
    return items
        .map((e) => Category.fromJson(e as Map<String, dynamic>))
        .toList();
  }

  /// Listing endpoint used by the search/filters screen.
  static Future<List<Product>> fetchListing({
    String query = '',
    String category = '',
  }) async {
    final params = <String, String>{'locale': _locale};
    if (query.trim().isNotEmpty) params['q'] = query.trim();
    if (category.trim().isNotEmpty) params['category'] = category.trim();

    final res = await http.get(_uri('/api/mobile/search', params));
    if (res.statusCode != 200) {
      throw Exception('Listing failed (${res.statusCode})');
    }
    final data = jsonDecode(res.body) as Map<String, dynamic>;
    final items = data['items'] as List? ?? const [];
    return items
        .map((e) => Product.fromJson(e as Map<String, dynamic>))
        .toList();
  }

  static Future<List<Product>> fetchOffers() async {
    final res =
        await http.get(_uri('/api/mobile/offers', {'locale': _locale}));
    if (res.statusCode != 200) {
      throw Exception('Failed to load offers (${res.statusCode})');
    }
    final data = jsonDecode(res.body) as Map<String, dynamic>;
    final items = data['items'] as List? ?? const [];
    return items
        .map((e) => Product.fromJson(e as Map<String, dynamic>))
        .toList();
  }

  static const Map<String, String> _json = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  };

  /// Guest identities (cart + wishlist) — sent on sign-in so the backend can
  /// carry whatever the shopper did as a guest into their account.
  static String guestId = '';
  static String wishlistGuestId = '';

  static Map<String, String> get _authMergeHeaders => {
        ..._json,
        if (guestId.isNotEmpty) 'X-Guest-Id': guestId,
        if (wishlistGuestId.isNotEmpty) 'X-Wishlist-Guest-Id': wishlistGuestId,
      };

  static Map<String, String> get _authHeaders => {
        ..._json,
        'Authorization': 'Bearer ${AuthSession.token ?? ''}',
      };

  static Map<String, dynamic> _decode(http.Response res) =>
      jsonDecode(res.body) as Map<String, dynamic>;

  static Future<Map<String, dynamic>> login(
      String credential, String password) async {
    final res = await http.post(
      _uri('/api/mobile/login', const {}),
      headers: _authMergeHeaders,
      body: jsonEncode({
        'credential': credential,
        'password': password,
        'device_name': 'mobile',
      }),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> verify2fa(
      String pendingId, String otp) async {
    final res = await http.post(
      _uri('/api/mobile/login/2fa', const {}),
      headers: _authMergeHeaders,
      body: jsonEncode({
        'pending_id': pendingId,
        'otp': otp,
        'device_name': 'mobile',
      }),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> resend2fa(String pendingId) async {
    final res = await http.post(
      _uri('/api/mobile/login/2fa/resend', const {}),
      headers: _json,
      body: jsonEncode({'pending_id': pendingId}),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> forgotPassword(String email) async {
    final res = await http.post(
      _uri('/api/mobile/forgot-password', const {}),
      headers: _json,
      body: jsonEncode({'email': email}),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> register({
    required String phone,
    required String password,
    String? name,
    String? email,
  }) async {
    final res = await http.post(
      _uri('/api/mobile/register', const {}),
      headers: _authMergeHeaders,
      body: jsonEncode({
        'phone': phone,
        'password': password,
        'password_confirmation': password,
        'name': name,
        'email': email,
        'device_name': 'mobile',
      }),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> sendPhoneOtp() async {
    final res = await http.post(
      _uri('/api/mobile/verify-phone/send', const {}),
      headers: _authHeaders,
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> confirmPhoneOtp(String otp) async {
    final res = await http.post(
      _uri('/api/mobile/verify-phone/confirm', const {}),
      headers: _authHeaders,
      body: jsonEncode({'otp': otp}),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> sendEmailOtp(String email) async {
    final res = await http.post(
      _uri('/api/mobile/verify-email/send', const {}),
      headers: _authHeaders,
      body: jsonEncode({'email': email}),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> confirmEmailOtp(String otp) async {
    final res = await http.post(
      _uri('/api/mobile/verify-email/confirm', const {}),
      headers: _authHeaders,
      body: jsonEncode({'otp': otp}),
    );
    return _decode(res);
  }

  static Map<String, String> _cartHeaders(String guestId) => {
        ..._json,
        if (guestId.isNotEmpty) 'X-Guest-Id': guestId,
        if (AuthSession.isLoggedIn)
          'Authorization': 'Bearer ${AuthSession.token}',
      };

  static Future<Map<String, dynamic>> getCart(String guestId) async {
    final res = await http.get(
      _uri('/api/mobile/cart', {'locale': _locale}),
      headers: _cartHeaders(guestId),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> addToCart(
    String guestId,
    String itemNo,
    String uom,
    String barcode, {
    int qty = 1,
  }) async {
    final res = await http.post(
      _uri('/api/mobile/cart/add', {'locale': _locale}),
      headers: _cartHeaders(guestId),
      body: jsonEncode({
        'item_no': itemNo,
        'uom': uom,
        'barcode': barcode,
        'qty': qty,
      }),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> updateCart(
    String guestId,
    String itemNo,
    String uom,
    String barcode,
    int qty,
  ) async {
    final res = await http.post(
      _uri('/api/mobile/cart/update', {'locale': _locale}),
      headers: _cartHeaders(guestId),
      body: jsonEncode({
        'item_no': itemNo,
        'uom': uom,
        'barcode': barcode,
        'qty': qty,
      }),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> removeFromCart(
    String guestId,
    String itemNo,
    String uom,
    String barcode,
  ) async {
    final res = await http.post(
      _uri('/api/mobile/cart/remove', {'locale': _locale}),
      headers: _cartHeaders(guestId),
      body: jsonEncode({'item_no': itemNo, 'uom': uom, 'barcode': barcode}),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> clearCart(String guestId) async {
    final res = await http.post(
      _uri('/api/mobile/cart/clear', {'locale': _locale}),
      headers: _cartHeaders(guestId),
    );
    return _decode(res);
  }

  // ─── Wishlist ───────────────────────────────────────────────────────────

  static Map<String, String> _wishlistHeaders(String guestId) => {
        ..._json,
        'X-Guest-Id': guestId,
        if (AuthSession.isLoggedIn) 'Authorization': 'Bearer ${AuthSession.token!}',
      };

  static Future<Map<String, dynamic>> getWishlist(String guestId) async {
    final res = await http.get(
      _uri('/api/mobile/wishlist', const {}),
      headers: _wishlistHeaders(guestId),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> addToWishlist(
    String guestId,
    String itemNo,
    String uom,
    String barcode,
  ) async {
    final res = await http.post(
      _uri('/api/mobile/wishlist/add', const {}),
      headers: _wishlistHeaders(guestId),
      body: jsonEncode({
        'item_no': itemNo,
        'uom': uom,
        'barcode': barcode,
      }),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> removeFromWishlist(
    String guestId,
    String itemNo,
    String uom,
    String barcode,
  ) async {
    final res = await http.post(
      _uri('/api/mobile/wishlist/remove', const {}),
      headers: _wishlistHeaders(guestId),
      body: jsonEncode({
        'item_no': itemNo,
        'uom': uom,
        'barcode': barcode,
      }),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> clearWishlist(String guestId) async {
    final res = await http.post(
      _uri('/api/mobile/wishlist/clear', const {}),
      headers: _wishlistHeaders(guestId),
    );
    return _decode(res);
  }

  /// Fetch the structured cart (items, count, subtotal) instead of just count.
  static Future<Map<String, dynamic>> fetchCart(String guestId) async {
    final res = await http.get(
      _uri('/api/mobile/cart', {'locale': _locale}),
      headers: _cartHeaders(guestId),
    );
    final data = _decode(res);
    return ((data['cart'] as Map?) ?? const {}).cast<String, dynamic>();
  }

  // ─── Account / Profile ──────────────────────────────────────────────

  static Future<Map<String, dynamic>> updateProfile({
    String? name,
    String? email,
    String? phone,
    String? gender,
    String? age,
  }) async {
    final body = <String, dynamic>{};
    if (name != null) body['name'] = name;
    if (email != null) body['email'] = email;
    if (phone != null) body['phone'] = phone;
    body['gender'] = (gender == null || gender.isEmpty) ? null : gender;
    body['age'] = (age == null || age.isEmpty) ? null : age;
    final res = await http.put(
      _uri('/api/mobile/profile', const {}),
      headers: _authHeaders,
      body: jsonEncode(body),
    );
    return _decode(res);
  }

  static Future<List<Map<String, dynamic>>> fetchOrders() async {
    final res = await http.get(
      _uri('/api/mobile/account/orders', const {}),
      headers: _authHeaders,
    );
    if (res.statusCode == 401 && AuthSession.token != null) {
      // Token is no longer valid — drop it so the app falls back to the
      // signed-out state instead of showing an empty account.
      await AuthSession.clear();
    }
    final data = _decode(res);
    return (data['orders'] as List? ?? const []).cast<Map<String, dynamic>>();
  }

  static Future<List<Map<String, dynamic>>> fetchAddresses() async {
    final res = await http.get(
      _uri('/api/mobile/account/addresses', const {}),
      headers: _authHeaders,
    );
    final data = _decode(res);
    return (data['addresses'] as List? ?? const [])
        .cast<Map<String, dynamic>>();
  }

  static Future<Map<String, dynamic>?> fetchDefaultAddress() async {
    final res = await http.get(
      _uri('/api/mobile/account/addresses/default', const {}),
      headers: _authHeaders,
    );
    final data = _decode(res);
    return (data['address'] as Map?)?.cast<String, dynamic>();
  }

  static Future<Map<String, dynamic>> addAddress(
    Map<String, dynamic> body,
  ) async {
    final res = await http.post(
      _uri('/api/mobile/account/addresses', const {}),
      headers: _authHeaders,
      body: jsonEncode(body),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> setDefaultAddress(int id) async {
    final res = await http.post(
      _uri('/api/mobile/account/addresses/$id/default', const {}),
      headers: _authHeaders,
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> updateAddress(
    int id,
    Map<String, dynamic> body,
  ) async {
    final res = await http.put(
      _uri('/api/mobile/account/addresses/$id', const {}),
      headers: _authHeaders,
      body: jsonEncode(body),
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> deleteAddress(int id) async {
    final res = await http.delete(
      _uri('/api/mobile/account/addresses/$id', const {}),
      headers: _authHeaders,
    );
    return _decode(res);
  }

  static Future<List<Map<String, dynamic>>> fetchPaymentMethods() async {
    final res = await http.get(
      _uri('/api/mobile/account/payment-methods', const {}),
      headers: _authHeaders,
    );
    final data = _decode(res);
    return (data['methods'] as List? ?? const [])
        .cast<Map<String, dynamic>>();
  }

  static Future<Map<String, dynamic>> placeOrder(
    Map<String, dynamic> body,
  ) async {
    final res = await http.post(
      _uri('/api/mobile/checkout', {'locale': _locale}),
      headers: _authHeaders,
      body: jsonEncode(body),
    );
    return _decode(res);
  }

  /// Signed URL of the hosted Moyasar card form (opened in a WebView).
  static Future<Map<String, dynamic>> paymentUrl(int orderId) async {
    final res = await http.get(
      _uri('/api/mobile/orders/$orderId/payment-url', const {}),
      headers: _authHeaders,
    );
    return _decode(res);
  }

  /// Full details + tracking timeline for a single order.
  static Future<Map<String, dynamic>?> fetchOrder(int id) async {
    final res = await http.get(
      _uri('/api/mobile/account/orders/$id', const {}),
      headers: _authHeaders,
    );
    final data = _decode(res);
    if (data['success'] != true) return null;
    return (data['order'] as Map?)?.cast<String, dynamic>();
  }

  /// Push every line of a past order back into the customer's cart.
  static Future<Map<String, dynamic>> reorder(int id) async {
    final res = await http.post(
      _uri('/api/mobile/account/orders/$id/reorder', const {}),
      headers: _authHeaders,
    );
    return _decode(res);
  }

  /// Request a return for a delivered order (full or partial items).
  static Future<Map<String, dynamic>> requestReturn(
    int orderId,
    String reason,
    List<Map<String, dynamic>> items,
  ) async {
    final res = await http.post(
      _uri('/api/mobile/account/returns', const {}),
      headers: _authHeaders,
      body: jsonEncode({
        'order_id': orderId,
        'reason': reason,
        'items': items,
      }),
    );
    return _decode(res);
  }

  /// Barcode / item-code lookup used by the "Scan Item" flow.
  static Future<Product?> lookupProduct(String code) async {
    final res = await http.get(
      _uri('/api/mobile/product', {'code': code, 'locale': _locale}),
    );
    final data = _decode(res);
    if (data['success'] != true) return null;
    final product = (data['product'] as Map?)?.cast<String, dynamic>();
    return product == null ? null : Product.fromJson(product);
  }

  // ─── In-app notifications (top-bar bell) ──────────────────────────────

  /// The customer's in-app notification feed plus the unread count.
  static Future<Map<String, dynamic>> fetchNotifications() async {
    final res = await http.get(
      _uri('/api/mobile/notifications', const {}),
      headers: _authHeaders,
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> markNotificationRead(int id) async {
    final res = await http.post(
      _uri('/api/mobile/notifications/$id/read', const {}),
      headers: _authHeaders,
    );
    return _decode(res);
  }

  static Future<Map<String, dynamic>> markAllNotificationsRead() async {
    final res = await http.post(
      _uri('/api/mobile/notifications/read-all', const {}),
      headers: _authHeaders,
    );
    return _decode(res);
  }

  /// Hand this device's push token to the backend for the signed-in customer.
  static Future<Map<String, dynamic>> registerPushToken(String token) async {
    final res = await http.post(
      _uri('/api/mobile/push/token', const {}),
      headers: _authHeaders,
      body: jsonEncode({
        'token': token,
        'platform': Platform.isIOS ? 'ios' : 'android',
      }),
    );
    return _decode(res);
  }
}
