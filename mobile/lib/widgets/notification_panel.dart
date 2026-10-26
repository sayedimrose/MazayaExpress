import 'package:flutter/material.dart';

import '../core/api_client.dart';
import '../core/app_colors.dart';
import '../core/app_strings.dart';
import '../core/auth_session.dart';
import '../models/notification_models.dart';

/// Drop-down notification panel shown below the top-bar bell.
///
/// Fed by the real in-app notification feed (`GET /api/mobile/notifications`),
/// so it needs no Firebase / push credentials.
class NotificationPanel extends StatefulWidget {
  const NotificationPanel({
    super.key,
    required this.onClose,
    this.onSignIn,
    this.onOpenOrders,
    this.onUnreadChanged,
  });

  final VoidCallback onClose;
  final VoidCallback? onSignIn;
  final VoidCallback? onOpenOrders;
  final ValueChanged<int>? onUnreadChanged;

  @override
  State<NotificationPanel> createState() => _NotificationPanelState();
}

class _NotificationPanelState extends State<NotificationPanel> {
  bool _loading = true;
  bool _failed = false;
  List<AppNotification> _items = const [];

  bool get _hasUnread => _items.any((n) => !n.read);

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    if (!AuthSession.isLoggedIn) {
      setState(() {
        _items = const [];
        _loading = false;
        _failed = false;
      });
      widget.onUnreadChanged?.call(0);
      return;
    }

    setState(() {
      _loading = true;
      _failed = false;
    });

    try {
      final data = await ApiClient.fetchNotifications();
      final rows = (data['notifications'] as List? ?? const [])
          .map((e) =>
              AppNotification.fromJson((e as Map).cast<String, dynamic>()))
          .toList();
      if (!mounted) return;
      setState(() {
        _items = rows;
        _loading = false;
      });
      widget.onUnreadChanged
          ?.call((data['unread_count'] as num?)?.toInt() ?? 0);
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _failed = true;
      });
    }
  }

  Future<void> _markAllRead() async {
    final snapshot = _items;
    setState(() => _items = _items.map((n) => n.copyWith(read: true)).toList());
    widget.onUnreadChanged?.call(0);
    try {
      await ApiClient.markAllNotificationsRead();
    } catch (_) {
      // Put the dots back when the server did not accept the change.
      if (!mounted) return;
      setState(() => _items = snapshot);
      widget.onUnreadChanged?.call(snapshot.where((n) => !n.read).length);
    }
  }

  Future<void> _open(AppNotification n) async {
    if (!n.read) {
      setState(() => _items = _items
          .map((e) => e.id == n.id ? e.copyWith(read: true) : e)
          .toList());
      widget.onUnreadChanged?.call(_items.where((e) => !e.read).length);
      try {
        await ApiClient.markNotificationRead(n.id);
      } catch (_) {
        // Silent: the dot is already cleared locally.
      }
    }

    // An order update takes the customer to their orders list.
    if (n.isOrderUpdate && widget.onOpenOrders != null) {
      widget.onClose();
      widget.onOpenOrders!();
    }
  }

  /// "Just now" / "5m ago" / "3h ago" / "2d ago" — localised.
  String _relative(BuildContext context, DateTime? at) {
    if (at == null) return '';
    final diff = DateTime.now().difference(at);
    if (diff.inMinutes < 1) return context.tr('notif_just_now');
    if (diff.inMinutes < 60) {
      return context.tr('notif_min_ago').replaceAll('{n}', '${diff.inMinutes}');
    }
    if (diff.inHours < 24) {
      return context.tr('notif_hour_ago').replaceAll('{n}', '${diff.inHours}');
    }
    return context.tr('notif_day_ago').replaceAll('{n}', '${diff.inDays}');
  }
  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: AppColors.border),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.12),
            blurRadius: 18,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      clipBehavior: Clip.antiAlias,
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          _header(context),
          const Divider(height: 1),
          ConstrainedBox(
            constraints: BoxConstraints(
              maxHeight: MediaQuery.of(context).size.height * 0.5,
            ),
            child: _body(context),
          ),
        ],
      ),
    );
  }

  Widget _header(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 10, 8, 10),
      child: Row(
        children: [
          const Icon(
            Icons.notifications_none_rounded,
            size: 19,
            color: AppColors.brand700,
          ),
          const SizedBox(width: 8),
          Expanded(
            child: Text(
              context.tr('notif_title'),
              style: const TextStyle(
                fontSize: 15,
                fontWeight: FontWeight.w800,
                color: AppColors.textPrimary,
              ),
            ),
          ),
          if (_hasUnread)
            TextButton(
              onPressed: _markAllRead,
              style: TextButton.styleFrom(
                foregroundColor: AppColors.brand700,
                padding: const EdgeInsets.symmetric(horizontal: 8),
                textStyle: const TextStyle(
                  fontSize: 11.5,
                  fontWeight: FontWeight.w700,
                ),
              ),
              child: Text(context.tr('notif_mark_all')),
            ),
          InkWell(
            onTap: widget.onClose,
            borderRadius: BorderRadius.circular(20),
            child: const Padding(
              padding: EdgeInsets.all(6),
              child: Icon(
                Icons.close_rounded,
                size: 18,
                color: AppColors.textMuted,
              ),
            ),
          ),
        ],
      ),
    );
  }
  Widget _body(BuildContext context) {
    if (!AuthSession.isLoggedIn) {
      return _message(
        context,
        icon: Icons.lock_outline_rounded,
        title: context.tr('notif_signin_title'),
        text: context.tr('notif_signin_text'),
        actionLabel:
            widget.onSignIn == null ? null : context.tr('notif_signin_button'),
        onAction: widget.onSignIn,
      );
    }

    if (_loading) {
      return const Padding(
        padding: EdgeInsets.symmetric(vertical: 34),
        child: Center(
          child: SizedBox(
            width: 22,
            height: 22,
            child: CircularProgressIndicator(strokeWidth: 2.2),
          ),
        ),
      );
    }

    if (_failed) {
      return _message(
        context,
        icon: Icons.wifi_off_rounded,
        title: context.tr('notif_load_failed'),
        text: '',
        actionLabel: context.tr('notif_retry'),
        onAction: _load,
      );
    }

    if (_items.isEmpty) {
      return _message(
        context,
        icon: Icons.notifications_off_outlined,
        title: context.tr('notif_empty_title'),
        text: context.tr('notif_empty_text'),
      );
    }

    return ListView.separated(
      shrinkWrap: true,
      padding: EdgeInsets.zero,
      itemCount: _items.length,
      separatorBuilder: (context, index) =>
          const Divider(height: 1, indent: 16, endIndent: 16),
      itemBuilder: (context, i) => _NotificationTile(
        notification: _items[i],
        timeLabel: _relative(context, _items[i].createdAt),
        onTap: () => _open(_items[i]),
      ),
    );
  }

  Widget _message(
    BuildContext context, {
    required IconData icon,
    required String title,
    required String text,
    String? actionLabel,
    VoidCallback? onAction,
  }) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 26, 20, 26),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 30, color: AppColors.textFaint),
          const SizedBox(height: 10),
          Text(
            title,
            textAlign: TextAlign.center,
            style: const TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.w700,
              color: AppColors.textPrimary,
            ),
          ),
          if (text.isNotEmpty) ...[
            const SizedBox(height: 5),
            Text(
              text,
              textAlign: TextAlign.center,
              style: const TextStyle(
                fontSize: 11.5,
                height: 1.35,
                color: AppColors.textMuted,
              ),
            ),
          ],
          if (actionLabel != null && onAction != null) ...[
            const SizedBox(height: 12),
            TextButton(
              onPressed: onAction,
              style: TextButton.styleFrom(
                foregroundColor: AppColors.brand700,
                textStyle: const TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w700,
                ),
              ),
              child: Text(actionLabel),
            ),
          ],
        ],
      ),
    );
  }
}

class _NotificationTile extends StatelessWidget {
  const _NotificationTile({
    required this.notification,
    required this.timeLabel,
    required this.onTap,
  });

  final AppNotification notification;
  final String timeLabel;
  final VoidCallback onTap;

  bool get _isPromo =>
      notification.type.contains('marketing') ||
      notification.type.contains('promo');

  IconData get _icon {
    if (notification.isOrderUpdate) return Icons.local_shipping_outlined;
    if (_isPromo) return Icons.local_offer_outlined;
    return Icons.notifications_none_rounded;
  }

  Color get _color {
    if (notification.isOrderUpdate) return AppColors.brand700;
    if (_isPromo) return AppColors.accent;
    return AppColors.brand500;
  }

  /// The stored text is English; prefer the customer's language when the status
  /// code is known (`context.tr` returns the key itself when it is missing).
  String _localizedStatus(BuildContext context) {
    final code = notification.statusCode ?? '';
    if (code.isEmpty) return '';
    final key = 'st_$code';
    final label = context.tr(key);
    return label == key ? '' : label;
  }

  @override
  Widget build(BuildContext context) {
    final status = _localizedStatus(context);
    final orderNumber = notification.orderNumber;

    final title = status.isEmpty ? notification.title : status;
    final body = (status.isEmpty || orderNumber == null)
        ? notification.message
        : context
            .tr('notif_order_status')
            .replaceAll('{order}', orderNumber)
            .replaceAll('{status}', status);

    return InkWell(
      onTap: onTap,
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              width: 38,
              height: 38,
              decoration: BoxDecoration(
                color: _color.withValues(alpha: 0.12),
                shape: BoxShape.circle,
              ),
              child: Icon(_icon, size: 19, color: _color),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: const TextStyle(
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                      color: AppColors.textPrimary,
                    ),
                  ),
                  const SizedBox(height: 3),
                  Text(
                    body,
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                      fontSize: 12,
                      height: 1.35,
                      color: AppColors.textMuted,
                    ),
                  ),
                  const SizedBox(height: 5),
                  Text(
                    timeLabel,
                    style: const TextStyle(
                      fontSize: 10.5,
                      color: AppColors.textFaint,
                    ),
                  ),
                ],
              ),
            ),
            if (!notification.read) ...[
              const SizedBox(width: 8),
              Container(
                margin: const EdgeInsets.only(top: 4),
                width: 8,
                height: 8,
                decoration: const BoxDecoration(
                  color: AppColors.accent,
                  shape: BoxShape.circle,
                ),
              ),
            ],
          ],
        ),
      ),
    );
  }
}
