import 'package:flutter/material.dart';

import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_strings.dart';
import '../../core/status_colors.dart';

/// Order details for a single order plus its customer-facing status tracking.
class OrderDetailScreen extends StatefulWidget {
  const OrderDetailScreen({super.key, required this.orderId});

  final int orderId;

  @override
  State<OrderDetailScreen> createState() => _OrderDetailScreenState();
}

class _OrderDetailScreenState extends State<OrderDetailScreen> {
  late Future<Map<String, dynamic>?> _future;

  @override
  void initState() {
    super.initState();
    _future = ApiClient.fetchOrder(widget.orderId);
  }

  void _reload() =>
      setState(() => _future = ApiClient.fetchOrder(widget.orderId));

  String _returnStatusLabel(String status) {
    switch (status) {
      case 'pending_review':
        return context.tr('return_status_pending_review');
      case 'approved_pending_admin':
        return context.tr('return_status_approved_pending_admin');
      case 'refunded':
        return context.tr('return_status_refunded');
      case 'rejected':
        return context.tr('return_status_rejected');
      default:
        return status;
    }
  }

  Future<void> _showReturnSheet(Map<String, dynamic> order) async {
    final items = (order['items'] as List?) ?? const [];
    final selected = List<bool>.filled(items.length, true);
    final reasonCtrl = TextEditingController();
    bool busy = false;
    String? error;

    final done = await showModalBottomSheet<bool>(
      context: context,
      isScrollControlled: true,
      backgroundColor: AppColors.scaffold,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (sheetContext) {
        return StatefulBuilder(
          builder: (ctx, setSheet) {
            Future<void> submit() async {
              final picked = <Map<String, dynamic>>[];
              for (var i = 0; i < items.length; i++) {
                if (selected[i]) {
                  picked.add({
                    'item_no': '${(items[i] as Map)['item_no'] ?? ''}',
                    'qty': ((items[i] as Map)['qty'] as num?)?.toInt() ?? 1,
                  });
                }
              }
              if (picked.isEmpty) {
                setSheet(() => error = context.tr('return_no_items'));
                return;
              }
              final reason = reasonCtrl.text.trim();
              if (reason.isEmpty) {
                setSheet(() => error = context.tr('return_reason_required'));
                return;
              }
              setSheet(() => busy = true);
              final res = await ApiClient.requestReturn(
                (order['id'] as num?)?.toInt() ?? 0,
                reason,
                picked,
              );
              setSheet(() => busy = false);
              if (!sheetContext.mounted) return;
              if (res['success'] == true) {
                Navigator.of(sheetContext).pop(true);
              } else {
                setSheet(() =>
                    error = '${res['message'] ?? context.tr('error_network')}');
              }
            }

            return Padding(
              padding: EdgeInsets.only(
                left: 16,
                right: 16,
                top: 20,
                bottom: MediaQuery.of(ctx).viewInsets.bottom + 20,
              ),
              child: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      context.tr('return_title'),
                      style: const TextStyle(
                        fontSize: 17,
                        fontWeight: FontWeight.w800,
                        color: AppColors.textPrimary,
                      ),
                    ),
                    const SizedBox(height: 14),
                    for (var i = 0; i < items.length; i++) ...[
                      CheckboxListTile(
                        value: selected[i],
                        onChanged: (v) =>
                            setSheet(() => selected[i] = v ?? false),
                        activeColor: AppColors.brand700,
                        contentPadding: EdgeInsets.zero,
                        title: Text(
                          '${(items[i] as Map)['name'] ?? ''}',
                          style: const TextStyle(
                            fontSize: 13.5,
                            fontWeight: FontWeight.w600,
                            color: AppColors.textBody,
                          ),
                        ),
                        subtitle: Text(
                          '× ${(items[i] as Map)['qty'] ?? ''}',
                          style: const TextStyle(
                            fontSize: 12,
                            color: AppColors.textMuted,
                          ),
                        ),
                      ),
                    ],
                    const SizedBox(height: 10),
                    Text(
                      context.tr('return_reason_label'),
                      style: const TextStyle(
                        fontSize: 13,
                        fontWeight: FontWeight.w700,
                        color: AppColors.textPrimary,
                      ),
                    ),
                    const SizedBox(height: 8),
                    TextField(
                      controller: reasonCtrl,
                      minLines: 2,
                      maxLines: 4,
                      decoration: InputDecoration(
                        hintText: context.tr('return_reason_hint'),
                        border: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(10),
                          borderSide: const BorderSide(color: AppColors.border),
                        ),
                        enabledBorder: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(10),
                          borderSide: const BorderSide(color: AppColors.border),
                        ),
                      ),
                    ),
                    if (error != null) ...[
                      const SizedBox(height: 10),
                      Text(
                        error!,
                        style: const TextStyle(
                          fontSize: 12.5,
                          color: AppColors.danger,
                        ),
                      ),
                    ],
                    const SizedBox(height: 16),
                    Row(
                      children: [
                        Expanded(
                          child: OutlinedButton(
                            onPressed: () =>
                                Navigator.of(sheetContext).pop(false),
                            style: OutlinedButton.styleFrom(
                              foregroundColor: AppColors.textMuted,
                              side: const BorderSide(color: AppColors.border),
                            ),
                            child: Text(context.tr('return_cancel')),
                          ),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: FilledButton(
                            onPressed: busy ? null : submit,
                            style: FilledButton.styleFrom(
                              backgroundColor: AppColors.brand700,
                              foregroundColor: Colors.white,
                            ),
                            child: Text(
                              busy
                                  ? context.tr('return_submitting')
                                  : context.tr('return_submit'),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            );
          },
        );
      },
    );

    reasonCtrl.dispose();
    if (done == true && mounted) {
      ScaffoldMessenger.of(context)
        ..hideCurrentSnackBar()
        ..showSnackBar(SnackBar(content: Text(context.tr('return_success'))));
      _reload();
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.scaffold,
      appBar: AppBar(title: Text(context.tr('order_details'))),
      body: FutureBuilder<Map<String, dynamic>?>(
        future: _future,
        builder: (context, snapshot) {
          if (snapshot.connectionState != ConnectionState.done) {
            return const Center(child: CircularProgressIndicator());
          }
          if (snapshot.hasError) {
            return _Message(
              icon: Icons.wifi_off_rounded,
              text: context.tr('error_network'),
              onRetry: _reload,
            );
          }
          final order = snapshot.data;
          if (order == null) {
            return _Message(
              icon: Icons.receipt_long_outlined,
              text: context.tr('order_not_found'),
            );
          }
          return _buildBody(order);
        },
      ),
    );
  }

  Widget _buildBody(Map<String, dynamic> order) {
    final items = (order['items'] as List?) ?? const [];
    final status = (order['status'] as String?) ?? '';
    final paid = (order['payment_status'] as String?) == 'paid';
    final deliveryType = (order['delivery_type'] as String?) ?? 'delivery';
    final discount = (order['discount'] as num?)?.toDouble() ?? 0;
    final badge = StatusColors.of(status);
    final timeline = _visibleTimeline(
      (order['timeline'] as List?) ?? const [],
      status,
      deliveryType,
    );

    return ListView(
      padding: const EdgeInsets.fromLTRB(16, 16, 16, 28),
      children: [
        _Card(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Expanded(
                    child: Text(
                      (order['order_number'] as String?) ?? '',
                      style: const TextStyle(
                        fontSize: 15.5,
                        fontWeight: FontWeight.w800,
                        color: AppColors.textPrimary,
                      ),
                    ),
                  ),
                  _Chip(
                    label: orderStatusLabel(
                      context,
                      status,
                      (order['status_label'] as String?) ?? status,
                    ),
                    background: badge.background,
                    foreground: badge.foreground,
                  ),
                ],
              ),
              const SizedBox(height: 6),
              Text(
                _formatDate(order['created_at'] as String?),
                style: const TextStyle(
                  fontSize: 12,
                  color: AppColors.textMuted,
                ),
              ),
              const SizedBox(height: 10),
              Row(
                children: [
                  _Chip(
                    label: context.tr(paid ? 'order_paid' : 'order_unpaid'),
                    background:
                        paid ? AppColors.successSoft : AppColors.brand50,
                    foreground:
                        paid ? AppColors.success : AppColors.textMuted,
                  ),
                  const SizedBox(width: 8),
                  _Chip(
                    label: deliveryType == 'pickup'
                        ? context.tr('checkout_pickup')
                        : context.tr('checkout_delivery'),
                    background: AppColors.brand50,
                    foreground: AppColors.brand700,
                  ),
                ],
              ),
            ],
          ),
        ),
        const SizedBox(height: 14),
        if (timeline.isNotEmpty) ...[
          _sectionTitle(context.tr('order_tracking')),
          const SizedBox(height: 8),
          _Card(child: _trackingList(timeline)),
          const SizedBox(height: 14),
        ],
        _sectionTitle(context.tr('order_items')),
        const SizedBox(height: 8),
        _Card(
          child: Column(
            children: [
              for (var i = 0; i < items.length; i++) ...[
                _itemRow(items[i] as Map),
                if (i != items.length - 1)
                  const Divider(height: 18, color: AppColors.border),
              ],
            ],
          ),
        ),
        const SizedBox(height: 14),
        _sectionTitle(context.tr('order_summary')),
        const SizedBox(height: 8),
        _Card(
          child: Column(
            children: [
              _totalRow(
                context.tr('cart_subtotal'),
                (order['subtotal'] as num?)?.toDouble() ?? 0,
              ),
              const SizedBox(height: 6),
              _totalRow(
                context.tr('cart_shipping'),
                (order['shipping'] as num?)?.toDouble() ?? 0,
              ),
              if (discount > 0) ...[
                const SizedBox(height: 6),
                _totalRow('Discount', -discount, highlight: true),
              ],
              const Divider(height: 20, color: AppColors.border),
              _totalRow(
                context.tr('cart_total'),
                (order['total'] as num?)?.toDouble() ?? 0,
                bold: true,
              ),
            ],
          ),
        ),
        const SizedBox(height: 14),
        _sectionTitle(
          deliveryType == 'pickup'
              ? context.tr('order_pickup')
              : context.tr('order_delivery'),
        ),
        const SizedBox(height: 8),
        _Card(child: _deliveryBlock(order, deliveryType)),
        if ((order['can_return'] as bool?) == true) ...[
          const SizedBox(height: 16),
          SizedBox(
            width: double.infinity,
            height: 50,
            child: FilledButton.icon(
              onPressed: () => _showReturnSheet(order),
              icon: const Icon(Icons.assignment_return_outlined, size: 18),
              label: Text(context.tr('return_request')),
              style: FilledButton.styleFrom(
                backgroundColor: AppColors.accent,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                textStyle: const TextStyle(
                  fontSize: 14,
                  fontWeight: FontWeight.w700,
                ),
              ),
            ),
          ),
        ] else if ((order['return_status'] as String?)?.isNotEmpty == true) ...[
          const SizedBox(height: 16),
          _Card(
            child: Row(
              children: [
                const Icon(
                  Icons.assignment_return_outlined,
                  size: 18,
                  color: AppColors.brand700,
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    '${context.tr('order_return_status')}: ${_returnStatusLabel('${order['return_status']}')}',
                    style: const TextStyle(
                      fontSize: 13,
                      fontWeight: FontWeight.w600,
                      color: AppColors.textPrimary,
                    ),
                  ),
                ),
              ],
            ),
          ),
        ],
      ],
    );
  }

  /// The steps a customer sees on the tracking timeline:
  /// Pending → Confirmed → Out for Delivery / Ready for Pickup (whichever suits
  /// the delivery type) → Delivered, plus Returned once the parcel came back —
  /// or a single Cancelled step as soon as the order is cancelled.
  List<Map<String, dynamic>> _visibleTimeline(
    List<dynamic> raw,
    String status,
    String deliveryType,
  ) {
    // Index the API steps by code, swapping in the app's own label for each.
    final byCode = <String, Map<String, dynamic>>{};
    for (final entry in raw) {
      if (entry is Map) {
        final code = '${entry['code']}'.toLowerCase();
        byCode[code] = {
          ...entry.cast<String, dynamic>(),
          'label': orderStatusLabel(context, code, '${entry['label'] ?? ''}'),
        };
      }
    }

    // A cancelled order shows nothing but the cancellation itself.
    if (status == 'cancelled') {
      final cancelled = byCode['cancelled'];
      return cancelled == null
          ? const []
          : [
              {...cancelled, 'done': true, 'current': true},
            ];
    }

    // "Preparing" is an internal warehouse step — it reads as Confirmed.
    final current = status == 'preparing' ? 'confirmed' : status;

    // Hand-over step: decided by the delivery type, unless the order already
    // sits on the other one.
    var handover =
        deliveryType == 'pickup' ? 'ready_for_pickup' : 'out_for_delivery';
    if (status == 'out_for_delivery' || status == 'ready_for_pickup') {
      handover = status;
    }

    final codes = <String>['pending', 'confirmed', handover, 'delivered'];
    if (status == 'returned') codes.add('returned');

    return [
      for (final code in codes)
        if (byCode[code] != null)
          {...byCode[code]!, 'current': code == current},
    ];
  }

  Widget _trackingList(List<dynamic> timeline) {
    return Column(
      children: [
        for (var i = 0; i < timeline.length; i++)
          Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Column(
                children: [
                  Container(
                    width: 14,
                    height: 14,
                    decoration: BoxDecoration(
                      shape: BoxShape.circle,
                      color: (timeline[i] as Map)['done'] == true
                          ? AppColors.brand700
                          : AppColors.surface,
                      border: Border.all(color: AppColors.brand700, width: 2),
                    ),
                  ),
                  if (i != timeline.length - 1)
                    Container(
                      width: 2,
                      height: 26,
                      color: (timeline[i] as Map)['done'] == true
                          ? AppColors.brand200
                          : AppColors.border,
                    ),
                ],
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Padding(
                  padding: const EdgeInsets.only(bottom: 10),
                  child: Text(
                    ((timeline[i] as Map)['label'] as String?) ?? '',
                    style: TextStyle(
                      fontSize: 13,
                      fontWeight: (timeline[i] as Map)['current'] == true
                          ? FontWeight.w800
                          : FontWeight.w600,
                      color: (timeline[i] as Map)['done'] == true
                          ? AppColors.textPrimary
                          : AppColors.textFaint,
                    ),
                  ),
                ),
              ),
            ],
          ),
      ],
    );
  }

  Widget _itemRow(Map item) {
    final image = item['image'] as String?;
    final qty = (item['qty'] as num?)?.toInt() ?? 0;
    final price = (item['price'] as num?)?.toDouble() ?? 0;
    final subtotal = (item['subtotal'] as num?)?.toDouble() ?? 0;

    return Row(
      children: [
        Container(
          width: 46,
          height: 46,
          clipBehavior: Clip.antiAlias,
          decoration: BoxDecoration(
            color: AppColors.background,
            borderRadius: BorderRadius.circular(10),
            border: Border.all(color: AppColors.border),
          ),
          child: image != null && image.isNotEmpty
              ? Image.network(
                  image,
                  fit: BoxFit.cover,
                  errorBuilder: (_, _, _) => const Icon(
                    Icons.shopping_bag_outlined,
                    size: 20,
                    color: AppColors.textFaint,
                  ),
                )
              : const Icon(
                  Icons.shopping_bag_outlined,
                  size: 20,
                  color: AppColors.textFaint,
                ),
        ),
        const SizedBox(width: 12),
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                (item['name'] as String?) ?? '',
                maxLines: 2,
                overflow: TextOverflow.ellipsis,
                style: const TextStyle(
                  fontSize: 13,
                  fontWeight: FontWeight.w700,
                  color: AppColors.textPrimary,
                ),
              ),
              const SizedBox(height: 3),
              Text(
                '$qty × ${price.toStringAsFixed(2)} ${context.tr('currency')}',
                style: const TextStyle(
                  fontSize: 12,
                  color: AppColors.textMuted,
                ),
              ),
            ],
          ),
        ),
        const SizedBox(width: 8),
        Text(
          '${subtotal.toStringAsFixed(2)} ${context.tr('currency')}',
          style: const TextStyle(
            fontSize: 13,
            fontWeight: FontWeight.w800,
            color: AppColors.brand700,
          ),
        ),
      ],
    );
  }

  Widget _totalRow(
    String label,
    double value, {
    bool bold = false,
    bool highlight = false,
  }) {
    final style = TextStyle(
      fontSize: bold ? 15 : 13,
      fontWeight: bold ? FontWeight.w800 : FontWeight.w600,
      color: bold
          ? AppColors.brand700
          : (highlight ? AppColors.success : AppColors.textMuted),
    );
    return Row(
      children: [
        Expanded(child: Text(label, style: style)),
        Text(
          '${value.toStringAsFixed(2)} ${context.tr('currency')}',
          style: style,
        ),
      ],
    );
  }

  Widget _deliveryBlock(Map<String, dynamic> order, String deliveryType) {
    final rows = <({IconData icon, String label, String value})>[];
    if (deliveryType == 'pickup') {
      rows.add((
        icon: Icons.storefront_outlined,
        label: context.tr('checkout_select_branch'),
        value: (order['branch_name'] as String?) ?? '',
      ));
      final date = order['pickup_date'] as String?;
      final time = order['pickup_time'] as String?;
      if ((date ?? '').isNotEmpty || (time ?? '').isNotEmpty) {
        rows.add((
          icon: Icons.schedule_outlined,
          label: context.tr('checkout_pickup_time'),
          value: [date, time].where((e) => (e ?? '').isNotEmpty).join(' • '),
        ));
      }
    } else {
      rows.add((
        icon: Icons.location_on_outlined,
        label: context.tr('order_delivery'),
        value: (order['address_full'] as String?) ?? '',
      ));
      final landmark = order['landmark'] as String?;
      if ((landmark ?? '').isNotEmpty) {
        rows.add((
          icon: Icons.place_outlined,
          label: context.tr('landmark'),
          value: landmark!,
        ));
      }
    }

    final name = order['recipient_name'] as String?;
    final phone = order['recipient_phone'] as String?;
    if ((name ?? '').isNotEmpty) {
      rows.add((
        icon: Icons.person_outline_rounded,
        label: context.tr('checkout_receiver'),
        value: [name, phone].where((e) => (e ?? '').isNotEmpty).join(' • '),
      ));
    }

    return Column(
      children: [
        for (var i = 0; i < rows.length; i++) ...[
          Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Icon(rows[i].icon, size: 18, color: AppColors.brand700),
              const SizedBox(width: 10),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      rows[i].label,
                      style: const TextStyle(
                        fontSize: 11.5,
                        fontWeight: FontWeight.w700,
                        color: AppColors.textMuted,
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      rows[i].value,
                      style: const TextStyle(
                        fontSize: 13,
                        color: AppColors.textPrimary,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
          if (i != rows.length - 1) const SizedBox(height: 12),
        ],
      ],
    );
  }

  Widget _sectionTitle(String text) => Text(
        text,
        style: const TextStyle(
          fontSize: 14,
          fontWeight: FontWeight.w800,
          color: AppColors.textPrimary,
        ),
      );

  static String _formatDate(String? iso) {
    if (iso == null || iso.isEmpty) return '';
    final date = DateTime.tryParse(iso)?.toLocal();
    if (date == null) return '';
    const months = [
      'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
      'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
    ];
    final hour = date.hour.toString().padLeft(2, '0');
    final minute = date.minute.toString().padLeft(2, '0');
    return '${date.day} ${months[date.month - 1]} ${date.year} • $hour:$minute';
  }
}

/// Rounded white card used across the order screens.
class _Card extends StatelessWidget {
  const _Card({required this.child});

  final Widget child;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: AppColors.border),
      ),
      child: child,
    );
  }
}

class _Chip extends StatelessWidget {
  const _Chip({
    required this.label,
    required this.background,
    required this.foreground,
  });

  final String label;
  final Color background;
  final Color foreground;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
      decoration: BoxDecoration(
        color: background,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Text(
        label,
        style: TextStyle(
          fontSize: 10.5,
          fontWeight: FontWeight.w800,
          color: foreground,
        ),
      ),
    );
  }
}

class _Message extends StatelessWidget {
  const _Message({required this.icon, required this.text, this.onRetry});

  final IconData icon;
  final String text;
  final VoidCallback? onRetry;

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(icon, size: 42, color: AppColors.textFaint),
            const SizedBox(height: 12),
            Text(
              text,
              textAlign: TextAlign.center,
              style: const TextStyle(
                fontSize: 13.5,
                color: AppColors.textMuted,
              ),
            ),
            if (onRetry != null) ...[
              const SizedBox(height: 14),
              SizedBox(
                height: 44,
                child: FilledButton(
                  onPressed: onRetry,
                  style: FilledButton.styleFrom(
                    backgroundColor: AppColors.brand700,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(10),
                    ),
                  ),
                  child: Text(context.tr('retry')),
                ),
              ),
            ],
          ],
        ),
      ),
    );
  }
}
