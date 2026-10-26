import 'dart:async';

import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

import '../core/app_nav.dart';
import '../core/api_client.dart';
import '../core/app_colors.dart';
import '../core/app_locale.dart';
import '../core/app_strings.dart';
import '../core/auth_session.dart';
import '../core/push_service.dart';
import '../widgets/announcement_popup.dart';
import '../widgets/app_bottom_nav.dart';
import '../widgets/app_drawer.dart';
import '../widgets/app_top_bar.dart';
import '../widgets/notification_panel.dart';
import 'account/account_screen.dart';
import 'account/account_options.dart';
import 'account/order_detail_screen.dart';
import 'account/profile_edit_screen.dart';
import 'auth/login_screen.dart';
import 'cart/cart_screen.dart';
import 'help/help_support_screen.dart';
import 'offers/offers_screen.dart';
import 'scan/scan_screen.dart';
import 'shop/shop_screen.dart';
import 'wishlist/wishlist_screen.dart';

/// App shell: top bar + bottom navigation (Shop · Offers · Cart · My Account).
/// The top-bar menu opens the drawer; the bell drops the notification panel.
class HomeShell extends StatefulWidget {
  const HomeShell({super.key});

  @override
  State<HomeShell> createState() => _HomeShellState();
}

class _HomeShellState extends State<HomeShell> with WidgetsBindingObserver {
  static const Duration _panelDuration = Duration(milliseconds: 180);

  /// Safety net only: pushes refresh the bell instantly, so this can stay slow.
  static const Duration _pollInterval = Duration(seconds: 60);

  final GlobalKey<ScaffoldState> _scaffoldKey = GlobalKey<ScaffoldState>();

  int _index = 0;
  bool _showNotifications = false;
  int _unread = 0;

  Timer? _pollTimer;

  /// Bumped on every open so the panel rebuilds with a fresh notification feed.
  int _panelEpoch = 0;

  /// Tracks the last back-press so a quick second press exits the app.
  DateTime? _lastBackPress;

  @override
  void initState() {
    super.initState();
    AppNav.tab.addListener(_onTabSignal);
    WidgetsBinding.instance.addObserver(this);
    PushService.signal.addListener(_onPushSignal);
    PushService.pendingOrderId.addListener(_onPendingOrder);
    // Warm the bell badge so unread updates show up without opening the panel.
    _refreshUnread();
    _startPolling();
    // The app may have been launched by tapping a tray notification.
    WidgetsBinding.instance.addPostFrameCallback((_) => _onPendingOrder());
    // Show any active launch popups (announcements / promotions) once ready.
    WidgetsBinding.instance.addPostFrameCallback((_) => _checkAnnouncements());
  }

  Future<void> _checkAnnouncements() async {
    final items = await ApiClient.fetchAnnouncements();
    if (!mounted || items.isEmpty) return;
    await AnnouncementPopup.maybeShow(context, items);
  }

  @override
  void dispose() {
    AppNav.tab.removeListener(_onTabSignal);
    WidgetsBinding.instance.removeObserver(this);
    PushService.signal.removeListener(_onPushSignal);
    PushService.pendingOrderId.removeListener(_onPendingOrder);
    _pollTimer?.cancel();
    super.dispose();
  }

  /// Stop polling while backgrounded; catch up and resume when the customer
  /// comes back to the app.
  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    if (state == AppLifecycleState.resumed) {
      _refreshUnread();
      _startPolling();
    } else {
      _pollTimer?.cancel();
      _pollTimer = null;
    }
  }

  void _startPolling() {
    _pollTimer?.cancel();
    if (!AuthSession.isLoggedIn) return;
    _pollTimer = Timer.periodic(_pollInterval, (_) => _refreshUnread());
  }

  /// A push arrived (or was tapped from the tray) — refresh the badge at once.
  void _onPushSignal() {
    if (!mounted) return;
    _refreshUnread();
  }

  /// A tray notification was tapped — open that order's tracking screen.
  void _onPendingOrder() {
    if (!mounted) return;
    final id = PushService.pendingOrderId.value;
    if (id == null) return;
    PushService.pendingOrderId.value = null; // consume it
    _push(OrderDetailScreen(orderId: id));
  }

  void _onTabSignal() {
    if (!mounted) return;
    if (AppNav.tab.value != _index) {
      setState(() => _index = AppNav.tab.value);
    }
  }

  void _toggleNotifications() => setState(() {
        _showNotifications = !_showNotifications;
        if (_showNotifications) _panelEpoch++;
      });

  void _closeNotifications() => setState(() => _showNotifications = false);

  /// Keep the bell badge in sync with the in-app notification feed.
  Future<void> _refreshUnread() async {
    if (!AuthSession.isLoggedIn) return;
    try {
      final data = await ApiClient.fetchNotifications();
      if (!mounted) return;
      setState(() => _unread = (data['unread_count'] as num?)?.toInt() ?? 0);
    } catch (_) {
      // Offline — leave the badge as it is.
    }
  }

  void _openLogin() {
    Navigator.of(context)
        .push(
          MaterialPageRoute<void>(builder: (_) => const LoginScreen()),
        )
        .then((_) {
      _startPolling();
      _refreshUnread();
    });
  }

  void _openAccount() {
    Navigator.of(context).push(
      MaterialPageRoute<void>(builder: (_) => const AccountScreen()),
    );
  }

  void _onDrawerSelect(String key) {
    switch (key) {
      case 'language':
        AppLocale.toggle();
        break;
      case 'help':
        _push(const HelpSupportScreen());
        break;
      case 'orders':
        _push(const OrdersScreen());
        break;
      case 'addresses':
        _push(const AddressesScreen());
        break;
      case 'profile':
        _push(const ProfileEditScreen());
        break;
      case 'terms':
        _push(const TermsScreen());
        break;
      default:
        break;
    }
  }

  void _push(Widget screen) {
    Navigator.of(context).push(
      MaterialPageRoute<void>(builder: (_) => screen),
    );
  }

  Future<void> _onNavTap(int index) async {
    if (_showNotifications) _closeNotifications();
    if (index == 4) {
      await Navigator.of(context).push(
        MaterialPageRoute<void>(
          builder: (_) => AuthSession.isLoggedIn
              ? const AccountScreen()
              : const LoginScreen(),
        ),
      );
      return;
    }
    if (index != _index) {
      setState(() => _index = index);
    }
  }

  /// Shows "press back again to exit" on the first back press; a second press
  /// within two seconds closes the app (standard Android bottom-nav behaviour).
  void _handlePop(bool didPop) {
    if (didPop) return;
    final now = DateTime.now();
    if (_lastBackPress == null ||
        now.difference(_lastBackPress!) > const Duration(seconds: 2)) {
      _lastBackPress = now;
      ScaffoldMessenger.of(context)
        ..hideCurrentSnackBar()
        ..showSnackBar(
          SnackBar(
            content: Text(context.tr('press_back_again')),
            duration: const Duration(seconds: 2),
            behavior: SnackBarBehavior.floating,
          ),
        );
      return;
    }
    SystemNavigator.pop();
  }

  @override
  Widget build(BuildContext context) {
    return PopScope(
      canPop: false,
      onPopInvokedWithResult: (didPop, result) => _handlePop(didPop),
      child: Scaffold(
        key: _scaffoldKey,
      backgroundColor: AppColors.scaffold,
      drawer: AppDrawer(
        onSelect: _onDrawerSelect,
        onLogin: _openLogin,
        onAccount: _openAccount,
      ),
      appBar: AppTopBar(
        onMenuTap: () => _scaffoldKey.currentState?.openDrawer(),
        onNotificationsTap: _toggleNotifications,
        showUnreadBadge: _unread > 0,
      ),
      body: SafeArea(
        top: false,
        child: Stack(
          children: [
            IndexedStack(
              index: _index,
              children: const [
                ShopScreen(),
                OffersScreen(),
                CartScreen(),
                WishlistScreen(),
              ],
            ),
            _buildScrim(),
            _buildPanel(),
          ],
        ),
      ),
      floatingActionButton: (_index == 0 || _index == 1)
          ? FloatingActionButton.extended(
              onPressed: () => openScanItem(context),
              backgroundColor: AppColors.brand700,
              foregroundColor: Colors.white,
              icon: const Icon(Icons.qr_code_scanner_rounded, size: 20),
              label: Text(context.tr('scan_item')),
            )
          : null,
      bottomNavigationBar: AppBottomNav(index: _index, onTap: _onNavTap),
      ),
    );
  }

  Widget _buildScrim() {
    return Positioned.fill(
      child: IgnorePointer(
        ignoring: !_showNotifications,
        child: AnimatedOpacity(
          opacity: _showNotifications ? 1 : 0,
          duration: _panelDuration,
          child: GestureDetector(
            onTap: _closeNotifications,
            child: Container(color: Colors.black.withValues(alpha: 0.28)),
          ),
        ),
      ),
    );
  }

  Widget _buildPanel() {
    return Positioned(
      top: 8,
      left: 12,
      right: 12,
      child: IgnorePointer(
        ignoring: !_showNotifications,
        child: AnimatedSlide(
          offset: _showNotifications ? Offset.zero : const Offset(0, -0.06),
          duration: _panelDuration,
          curve: Curves.easeOutCubic,
          child: AnimatedOpacity(
            opacity: _showNotifications ? 1 : 0,
            duration: _panelDuration,
            child: NotificationPanel(
              key: ValueKey('notif_$_panelEpoch'),
              onClose: _closeNotifications,
              onSignIn: _openLogin,
              onOpenOrders: () => _push(const OrdersScreen()),
              onUnreadChanged: (count) {
                if (mounted) setState(() => _unread = count);
              },
            ),
          ),
        ),
      ),
    );
  }
}
