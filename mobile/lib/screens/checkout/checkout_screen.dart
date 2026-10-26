import 'dart:async';

import 'package:flutter/material.dart';

import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_strings.dart';
import '../../core/auth_session.dart';
import '../../core/cart_store.dart';
import '../../models/account_models.dart';
import '../account/address_form_screen.dart';
import '../auth/login_screen.dart';
import '../account/account_options.dart';
import '../../core/app_nav.dart';
import 'payment_webview_screen.dart';

/// Checkout screen — UI only (no order is placed).
class CheckoutScreen extends StatefulWidget {
  const CheckoutScreen({super.key});

  @override
  State<CheckoutScreen> createState() => _CheckoutScreenState();
}

class _CheckoutScreenState extends State<CheckoutScreen> {
  List<Map<String, dynamic>> _cartItems = [];
  List<AddressItem> _addresses = [];
  bool _loading = true;
  bool _placing = false;

  static const List<_Branch> _branches = [
    _Branch('Majidiyah', '8981 Al Quds St, Al Qatif 32632', '8:00 AM – 11:00 PM'),
  ];

  List<DateTime> _dates = [];

  Timer? _refreshTimer;

  bool _pickup = false;
  int _addressIndex = 0;
  bool _selfReceiver = true;
  int _branchIndex = 0;
  int _dateIndex = 0;
  int _timeIndex = 0;
  String _payment = 'cod';
  int _step = 1;
  String? _placedRef;

  @override
  void initState() {
    super.initState();
    _dates = _buildDates();
    _refreshTimer = Timer.periodic(
      const Duration(minutes: 2),
      (_) => _revalidateSlots(),
    );
    _load();
  }

  @override
  void dispose() {
    _refreshTimer?.cancel();
    super.dispose();
  }

  Future<void> _load() async {
    try {
      final cart = await ApiClient.fetchCart(CartStore.guestId);
      final addresses = await ApiClient.fetchAddresses();
      if (!mounted) return;
      setState(() {
        _cartItems = (cart['items'] as List? ?? const [])
            .cast<Map<String, dynamic>>();
        _addresses = addresses.map(AddressItem.fromJson).toList();
        _loading = false;
      });
    } catch (_) {
      if (!mounted) return;
      setState(() => _loading = false);
    }
  }

  double get _subtotal => _cartItems.fold(
        0.0,
        (sum, e) =>
            sum +
            ((e['price'] as num?)?.toDouble() ?? 0) *
                ((e['qty'] as num?)?.toInt() ?? 0),
      );

  double get _shipping => _pickup || _subtotal >= 100 ? 0 : 10;

  double get _total => _subtotal + _shipping;

  bool get _hasPickupOnly => _cartItems.any((e) => e['pickup_only'] == true);
  bool get _hasDeliverable => _cartItems.any((e) => e['pickup_only'] != true);
  bool get _needsSplit => !_pickup && _hasPickupOnly && _hasDeliverable;
  bool get _allCold => !_pickup && _hasPickupOnly && !_hasDeliverable;

  String _dateLabel(int index) {
    if (index == 0) return context.tr('checkout_today');
    if (index == 1) return context.tr('checkout_tomorrow');
    final date = _dates[index];
    return '${date.day}/${date.month}';
  }

  List<DateTime> _buildDates() =>
      List.generate(4, (i) => DateTime.now().add(Duration(days: i)));

  String _fmtHour(int h) {
    final ap = h >= 12 ? 'PM' : 'AM';
    final hr = h % 12 == 0 ? 12 : h % 12;
    return '$hr:00 $ap';
  }

  String _slotLabel(int h) => '${_fmtHour(h)} \u2013 ${_fmtHour(h + 1)}';

  List<int> _slotHours() {
    final now = DateTime.now();
    final hours = <int>[for (var h = 9; h <= 22; h++) h];
    if (_dateIndex == 0) {
      hours.removeWhere((h) {
        final start = DateTime(now.year, now.month, now.day, h);
        return start.isBefore(now.add(const Duration(hours: 6)));
      });
    }
    return hours;
  }

  bool _pickupSlotValid() {
    final hours = _slotHours();
    return _dateIndex < _dates.length &&
        _timeIndex >= 0 &&
        _timeIndex < hours.length;
  }

  String _pickupDateValue() {
    final d = _dates[_dateIndex];
    final m = d.month.toString().padLeft(2, '0');
    final day = d.day.toString().padLeft(2, '0');
    return '${d.year}-$m-$day';
  }

  String _pickupStartValue(int hour) => '${hour.toString().padLeft(2, '0')}:00';

  void _onDateSelected(int i) {
    setState(() {
      _dateIndex = i;
      _timeIndex = 0;
    });
  }

  void _revalidateSlots() {
    if (!mounted) return;
    setState(() {
      _dates = _buildDates();
      final hours = _slotHours();
      if (hours.isEmpty || _timeIndex >= hours.length) _timeIndex = 0;
    });
  }

  Future<void> _placeOrder() async {
    if (!AuthSession.isLoggedIn) {
      await Navigator.of(context).push(
        MaterialPageRoute<void>(builder: (_) => const LoginScreen()),
      );
      if (mounted) _load();
      return;
    }

    if (_cartItems.isEmpty) {
      _toast(context.tr('checkout_empty'));
      return;
    }
    if (_placing) return;
    if ((_pickup || _needsSplit || _allCold) && !_pickupSlotValid()) {
      _toast(context.tr('checkout_time_slot_expired'));
      _revalidateSlots();
      return;
    }
    setState(() => _placing = true);

    final body = <String, dynamic>{
      'delivery_type': _pickup ? 'pickup' : 'delivery',
      'payment_method': _payment,
    };
    if (!_pickup && !_allCold) {
      if (_addressIndex < _addresses.length) {
        body['address_id'] = _addresses[_addressIndex].id;
      }
      body['someone_else'] = !_selfReceiver;
    }
    if (_pickup || _needsSplit || _allCold) {
      final hours = _slotHours();
      body['branch_name'] = _branches[_branchIndex].name;
      body['pickup_date'] = _pickupDateValue();
      body['pickup_time'] = _slotLabel(hours[_timeIndex]);
      body['pickup_time_start'] = _pickupStartValue(hours[_timeIndex]);
    }

    try {
      final res = await ApiClient.placeOrder(body);
      if (!mounted) return;
      setState(() => _placing = false);
      if (res['success'] == true) {
        final orders = (res['orders'] as List? ?? const []).cast<Map<String, dynamic>>();
        final isSplit = res['is_split'] == true && orders.isNotEmpty;
        final orderNumber = isSplit
            ? orders.map((o) => '${o['order_number'] ?? ''}').where((s) => s.isNotEmpty).join(' + ')
            : '${res['order_number']}';
        final orderId = (res['order_id'] as num?)?.toInt();
        if (_payment == 'card' && orderId != null) {
          await _payByCard(orderId, orderNumber);
        } else {
          await CartStore.refresh();
          if (!mounted) return;
          _showSuccess(orderNumber);
        }
      } else {
        final msg = '${res['message'] ?? ''}';
        _toast(msg.isNotEmpty ? msg : context.tr('order_placed_failed'));
      }
    } catch (_) {
      if (!mounted) return;
      setState(() => _placing = false);
      _toast(context.tr('error_network'));
    }
  }

  Future<void> _payByCard(int orderId, String orderNumber) async {
    String url;
    try {
      final res = await ApiClient.paymentUrl(orderId);
      url = '${res['url'] ?? ''}';
    } catch (_) {
      if (!mounted) return;
      _toast(context.tr('error_network'));
      return;
    }
    if (url.isEmpty) {
      if (!mounted) return;
      _toast(context.tr('order_placed_failed'));
      return;
    }
    if (!mounted) return;
    await Navigator.of(context).push(
      MaterialPageRoute<bool>(
        builder: (_) => PaymentWebViewScreen(
          url: url,
          returnPath: '/payment/mobile-return',
        ),
      ),
    );
    if (!mounted) return;
    await _checkPayment(orderNumber);
  }

  Future<void> _checkPayment(String orderNumber) async {
    for (var attempt = 0; attempt < 6; attempt++) {
      await Future<void>.delayed(const Duration(milliseconds: 1200));
      if (!mounted) return;
      try {
        final orders = await ApiClient.fetchOrders();
        Map<String, dynamic>? match;
        for (final o in orders) {
          if ('${o['order_number']}' == orderNumber) {
            match = o;
            break;
          }
        }
        if (match == null) continue;
        final paymentStatus = '${match['payment_status'] ?? ''}';
        if (paymentStatus == 'paid') {
          await CartStore.refresh();
          if (!mounted) return;
          _showSuccess(orderNumber);
          return;
        }
        if (paymentStatus == 'failed') {
          _showPaymentFailed('${match['payment_error'] ?? ''}');
          return;
        }
      } catch (_) {}
    }
    if (!mounted) return;
    _showPaymentFailed('');
  }

  void _showPaymentFailed(String reason) {
    showDialog<void>(
      context: context,
      builder: (dialogContext) => AlertDialog(
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(14),
        ),
        title: Text(context.tr('checkout_payment_failed_title')),
        content: Text(
          reason.isEmpty
              ? context.tr('checkout_payment_failed_desc')
              : '${context.tr('checkout_payment_failed_reason')} $reason',
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(dialogContext).pop(),
            style: TextButton.styleFrom(foregroundColor: AppColors.brand700),
            child: Text(context.tr('checkout_done')),
          ),
        ],
      ),
    );
  }

  void _toast(String message) {
    ScaffoldMessenger.of(context)
      ..hideCurrentSnackBar()
      ..showSnackBar(
        SnackBar(
          content: Text(message),
          duration: const Duration(milliseconds: 1400),
        ),
      );
  }

  Future<void> _addAddress() async {
    final created = await Navigator.of(context).push<bool>(
      MaterialPageRoute<bool>(builder: (_) => const AddressFormScreen()),
    );
    if (created == true) _load();
  }

  void _showSuccess(String ref) {
    CartStore.refresh();
    setState(() {
      _placedRef = ref;
      _cartItems = [];
      _step = 3;
    });
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return Scaffold(
        backgroundColor: AppColors.scaffold,
        appBar: AppBar(title: Text(context.tr('checkout_title'))),
        body: const Center(child: CircularProgressIndicator()),
      );
    }

    if (_step == 3) {
      return Scaffold(
        backgroundColor: AppColors.scaffold,
        appBar: AppBar(
          title: Text(context.tr('checkout_title')),
          backgroundColor: AppColors.brand700,
          foregroundColor: Colors.white,
        ),
        body: _buildSuccess(),
      );
    }

    if (_cartItems.isEmpty) {
      return Scaffold(
        backgroundColor: AppColors.scaffold,
        appBar: AppBar(title: Text(context.tr('checkout_title'))),
        body: Center(
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 32),
            child: Text(
              context.tr('checkout_empty'),
              textAlign: TextAlign.center,
              style: const TextStyle(
                fontSize: 14,
                color: AppColors.textMuted,
              ),
            ),
          ),
        ),
      );
    }
    return Scaffold(
      backgroundColor: AppColors.scaffold,
      appBar: AppBar(
        title: Text(context.tr('checkout_title')),
        backgroundColor: AppColors.brand700,
        foregroundColor: Colors.white,
      ),
      body: ListView(
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 24),
        children: [
          _buildSteps(),
          const SizedBox(height: 16),
          if (_step == 1) ...[
            _buildMethodToggle(),
            const SizedBox(height: 18),
            if (_allCold) ...[
              _buildSplitNotice(),
              const SizedBox(height: 14),
              ..._buildPickup(),
            ] else if (_needsSplit) ...[
              _buildSplitNotice(),
              const SizedBox(height: 14),
              ..._buildDelivery(),
              const SizedBox(height: 14),
              ..._buildPickup(),
            ] else if (_pickup) ...[
              ..._buildPickup(),
            ] else ...[
              ..._buildDelivery(),
            ],
          ],
          if (_step == 2) ...[
            _buildPayment(),
            const SizedBox(height: 18),
            _buildSummary(),
          ],
        ],
      ),
      bottomNavigationBar: _BottomBar(
        label: _step == 1
            ? context.tr('checkout_proceed_payment')
            : context.tr('checkout_place_order'),
        total: _total,
        currency: context.tr('currency'),
        onTap: _step == 1 ? _goToPayment : _placeOrder,
      ),
    );
  }

  void _goToPayment() {
    final needsAddress = !_pickup && !_allCold;
    if (needsAddress && _addresses.isEmpty) {
      _toast(context.tr('checkout_add_address_required'));
      return;
    }
    if ((_pickup || _needsSplit || _allCold) && !_pickupSlotValid()) {
      _toast(context.tr('checkout_time_slots_today_full'));
      return;
    }
    setState(() => _step = 2);
  }

  void _goHome() {
    AppNav.goHome();
    Navigator.of(context).popUntil((route) => route.isFirst);
  }

  void _goOrders() {
    AppNav.goHome();
    Navigator.of(context).pushReplacement(
      MaterialPageRoute<void>(builder: (_) => const OrdersScreen()),
    );
  }

  Widget _buildSteps() {
    Widget step(int n, String label) {
      final active = _step >= n;
      return Expanded(
        child: Column(
          children: [
            Container(
              width: 26,
              height: 26,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: active ? AppColors.brand700 : AppColors.background,
                border: Border.all(
                  color: active ? AppColors.brand700 : AppColors.border,
                ),
              ),
              child: Center(
                child: Text(
                  '$n',
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w800,
                    color: active ? Colors.white : AppColors.textMuted,
                  ),
                ),
              ),
            ),
            const SizedBox(height: 6),
            Text(
              label,
              textAlign: TextAlign.center,
              style: TextStyle(
                fontSize: 11,
                fontWeight: FontWeight.w700,
                color: active ? AppColors.brand700 : AppColors.textMuted,
              ),
            ),
          ],
        ),
      );
    }

    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        step(1, context.tr('checkout_step_details')),
        step(2, context.tr('checkout_step_payment')),
        step(3, context.tr('checkout_step_done')),
      ],
    );
  }

  Widget _buildSuccess() {
    return ListView(
      padding: const EdgeInsets.fromLTRB(24, 48, 24, 24),
      children: [
        Container(
          width: 84,
          height: 84,
          decoration: const BoxDecoration(
            color: AppColors.brand50,
            shape: BoxShape.circle,
          ),
          child: const Icon(
            Icons.check_rounded,
            size: 46,
            color: AppColors.brand700,
          ),
        ),
        const SizedBox(height: 20),
        Text(
          context.tr('checkout_order_placed'),
          textAlign: TextAlign.center,
          style: const TextStyle(
            fontSize: 18,
            fontWeight: FontWeight.w800,
            color: AppColors.textPrimary,
          ),
        ),
        const SizedBox(height: 8),
        Text(
          '${context.tr('checkout_order_reference')} ${_placedRef ?? ''}',
          textAlign: TextAlign.center,
          style: const TextStyle(fontSize: 13, color: AppColors.textMuted),
        ),
        const SizedBox(height: 30),
        SizedBox(
          height: 48,
          child: FilledButton(
            onPressed: _goHome,
            style: FilledButton.styleFrom(
              backgroundColor: AppColors.brand700,
              foregroundColor: Colors.white,
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(10),
              ),
              textStyle: const TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w700,
              ),
            ),
            child: Text(context.tr('checkout_continue_shopping')),
          ),
        ),
        const SizedBox(height: 12),
        SizedBox(
          height: 48,
          child: OutlinedButton(
            onPressed: _goOrders,
            style: OutlinedButton.styleFrom(
              foregroundColor: AppColors.brand700,
              side: const BorderSide(color: AppColors.brand700),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(10),
              ),
              textStyle: const TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w700,
              ),
            ),
            child: Text(context.tr('checkout_view_orders')),
          ),
        ),
      ],
    );
  }
  Widget _buildMethodToggle() {
    return Row(
      children: [
        Expanded(
          child: _MethodButton(
            icon: Icons.local_shipping_outlined,
            label: context.tr('checkout_delivery'),
            selected: !_pickup,
            onTap: () => setState(() => _pickup = false),
          ),
        ),
        const SizedBox(width: 10),
        Expanded(
          child: _MethodButton(
            icon: Icons.storefront_outlined,
            label: context.tr('checkout_pickup'),
            selected: _pickup,
            onTap: () => setState(() => _pickup = true),
          ),
        ),
      ],
    );
  }

  Widget _buildSplitNotice() {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: AppColors.accent.withValues(alpha: 0.08),
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: AppColors.accent),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            context.tr('checkout_split_notice_title'),
            style: const TextStyle(
              fontSize: 13.5,
              fontWeight: FontWeight.w800,
              color: AppColors.textPrimary,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            context.tr('checkout_split_notice_desc'),
            style: const TextStyle(
              fontSize: 12,
              height: 1.4,
              color: AppColors.textMuted,
            ),
          ),
        ],
      ),
    );
  }

  List<Widget> _buildDelivery() {
    return [
      _SectionCard(
        label: context.tr('checkout_delivery_details'),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            if (_addresses.isEmpty)
              Padding(
                padding: const EdgeInsets.only(bottom: 10),
                child: Text(
                  context.tr('addresses_empty'),
                  style: const TextStyle(
                    fontSize: 12.5,
                    color: AppColors.textMuted,
                  ),
                ),
              )
            else
              for (var i = 0; i < _addresses.length; i++)
                Padding(
                  padding: const EdgeInsets.only(bottom: 10),
                  child: _OptionTile(
                    title: _addresses[i].label,
                    subtitle: _addresses[i].full,
                    selected: _addressIndex == i,
                    onTap: () => setState(() => _addressIndex = i),
                  ),
                ),
            TextButton.icon(
              onPressed: _addAddress,
              icon: const Icon(Icons.add_rounded, size: 18),
              label: Text(context.tr('checkout_add_address')),
              style: TextButton.styleFrom(
                foregroundColor: AppColors.brand700,
                padding: EdgeInsets.zero,
                textStyle: const TextStyle(
                  fontSize: 12.5,
                  fontWeight: FontWeight.w700,
                ),
              ),
            ),
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 12),
              child: Divider(),
            ),
            _Label(text: context.tr('checkout_receiver')),
            const SizedBox(height: 8),
            Row(
              children: [
                Expanded(
                  child: _MethodButton(
                    icon: Icons.person_outline_rounded,
                    label: context.tr('checkout_myself'),
                    selected: _selfReceiver,
                    onTap: () => setState(() => _selfReceiver = true),
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: _MethodButton(
                    icon: Icons.people_outline_rounded,
                    label: context.tr('checkout_someone_else'),
                    selected: !_selfReceiver,
                    onTap: () => setState(() => _selfReceiver = false),
                  ),
                ),
              ],
            ),
            if (!_selfReceiver) ...[
              const SizedBox(height: 12),
              _InputField(hint: context.tr('checkout_receiver_name')),
              const SizedBox(height: 10),
              _InputField(
                hint: context.tr('checkout_receiver_phone'),
                keyboardType: TextInputType.phone,
              ),
            ],
            const SizedBox(height: 12),
            _InputField(hint: context.tr('checkout_landmark')),
          ],
        ),
      ),
    ];
  }

  List<Widget> _buildPickup() {
    return [
      _SectionCard(
        label: context.tr('checkout_pickup_details'),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _Label(text: context.tr('checkout_select_branch')),
            const SizedBox(height: 10),
            for (var i = 0; i < _branches.length; i++)
              Padding(
                padding: const EdgeInsets.only(bottom: 10),
                child: _OptionTile(
                  title: '${_branches[i].name} · ${_branches[i].hours}',
                  subtitle: _branches[i].address,
                  selected: _branchIndex == i,
                  onTap: () => setState(() => _branchIndex = i),
                ),
              ),
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 10),
              child: Divider(),
            ),
            _Label(text: context.tr('checkout_pickup_date')),
            const SizedBox(height: 10),
            SizedBox(
              height: 42,
              child: ListView.separated(
                scrollDirection: Axis.horizontal,
                itemCount: _dates.length,
                separatorBuilder: (context, index) => const SizedBox(width: 8),
                itemBuilder: (context, i) => _ChoiceChip(
                  label: _dateLabel(i),
                  selected: _dateIndex == i,
                  onTap: () => _onDateSelected(i),
                ),
              ),
            ),
            const SizedBox(height: 16),
            _Label(text: context.tr('checkout_pickup_time')),
            const SizedBox(height: 10),
            SizedBox(
              height: 42,
              child: ListView.separated(
                scrollDirection: Axis.horizontal,
                itemCount: _slotHours().length,
                separatorBuilder: (context, index) => const SizedBox(width: 8),
                itemBuilder: (context, i) => _ChoiceChip(
                  label: _slotLabel(_slotHours()[i]),
                  selected: _timeIndex == i,
                  onTap: () => setState(() => _timeIndex = i),
                ),
              ),
            ),
            if (_dateIndex == 0 && _slotHours().isEmpty) ...[
              const SizedBox(height: 10),
              Text(
                context.tr('checkout_time_slots_today_full'),
                style: const TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w600,
                  color: AppColors.accent,
                ),
              ),
            ],
            const SizedBox(height: 12),
            Row(
              children: [
                const Icon(
                  Icons.info_outline_rounded,
                  size: 16,
                  color: AppColors.textMuted,
                ),
                const SizedBox(width: 6),
                Flexible(
                  child: Text(
                    context.tr('checkout_preparation_note'),
                    style: const TextStyle(
                      fontSize: 11.5,
                      fontWeight: FontWeight.w500,
                      color: AppColors.textMuted,
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 14),
            Row(
              children: [
                const Icon(
                  Icons.local_shipping_outlined,
                  size: 16,
                  color: AppColors.success,
                ),
                const SizedBox(width: 6),
                Flexible(
                  child: Text(
                    context.tr('checkout_free_pickup'),
                    style: const TextStyle(
                      fontSize: 12,
                      fontWeight: FontWeight.w600,
                      color: AppColors.success,
                    ),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    ];
  }

  Widget _buildPayment() {
    return _SectionCard(
      label: context.tr('checkout_payment_method'),
      child: Column(
        children: [
          _OptionTile(
            title: context.tr('checkout_payment_cod'),
            subtitle: context.tr('checkout_payment_cod_desc'),
            selected: _payment == 'cod',
            onTap: () => setState(() => _payment = 'cod'),
          ),
          const SizedBox(height: 10),
          _OptionTile(
            title: context.tr('checkout_payment_card'),
            subtitle: context.tr('checkout_payment_card_desc'),
            selected: _payment == 'card',
            onTap: () => setState(() => _payment = 'card'),
          ),

        ],
      ),
    );
  }

  Widget _buildSummary() {
    final currency = context.tr('currency');
    return _SectionCard(
      label: context.tr('checkout_order_summary'),
      child: Column(
        children: [
          for (final item in _cartItems)
            _SummaryItemRow(
              name: '${item['name'] ?? ''}',
              qty: (item['qty'] as num?)?.toInt() ?? 1,
              amount:
                  '${_money(((item['price'] as num?)?.toDouble() ?? 0) * ((item['qty'] as num?)?.toInt() ?? 1))} $currency',
              pickupOnly: item['pickup_only'] == true,
            ),
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 10),
            child: Divider(),
          ),
          _SummaryLine(
            label: context.tr('cart_subtotal'),
            value: '${_money(_subtotal)} $currency',
          ),
          const SizedBox(height: 10),
          _SummaryLine(
            label: context.tr('cart_shipping'),
            value: _shipping == 0
                ? context.tr('cart_free_shipping')
                : '${_money(_shipping)} $currency',
            valueColor: _shipping == 0 ? AppColors.success : null,
          ),
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 12),
            child: Divider(),
          ),
          _SummaryLine(
            label: context.tr('cart_total'),
            value: '${_money(_total)} $currency',
            emphasized: true,
          ),
        ],
      ),
    );
  }
}

class _BottomBar extends StatelessWidget {
  const _BottomBar({
    required this.label,
    required this.total,
    required this.currency,
    required this.onTap,
  });

  final String label;
  final double total;
  final String currency;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: const BoxDecoration(
        color: AppColors.surface,
        border: Border(top: BorderSide(color: AppColors.border)),
      ),
      child: SafeArea(
        top: false,
        child: Padding(
          padding: const EdgeInsets.fromLTRB(16, 12, 16, 12),
          child: Row(
            children: [
              Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    context.tr('cart_total'),
                    style: const TextStyle(
                      fontSize: 11.5,
                      color: AppColors.textMuted,
                    ),
                  ),
                  Text(
                    '${_money(total)} $currency',
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.w800,
                      color: AppColors.textPrimary,
                    ),
                  ),
                ],
              ),
              const Spacer(),
              SizedBox(
                height: 48,
                child: FilledButton(
                  onPressed: onTap,
                  style: FilledButton.styleFrom(
                    backgroundColor: AppColors.accent,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(horizontal: 26),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(10),
                    ),
                    textStyle: const TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                  child: Text(label),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _SectionCard extends StatelessWidget {
  const _SectionCard({required this.label, required this.child});

  final String label;
  final Widget child;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: AppColors.border),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            label.toUpperCase(),
            style: const TextStyle(
              fontSize: 11,
              fontWeight: FontWeight.w800,
              letterSpacing: 0.6,
              color: AppColors.textFaint,
            ),
          ),
          const SizedBox(height: 12),
          child,
        ],
      ),
    );
  }
}

class _MethodButton extends StatelessWidget {
  const _MethodButton({
    required this.icon,
    required this.label,
    required this.selected,
    required this.onTap,
  });

  final IconData icon;
  final String label;
  final bool selected;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return Material(
      color: selected ? AppColors.brand700 : AppColors.surface,
      borderRadius: BorderRadius.circular(10),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(10),
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 12),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(10),
            border: Border.all(
              color: selected ? AppColors.brand700 : AppColors.border,
            ),
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(
                icon,
                size: 17,
                color: selected ? Colors.white : AppColors.textMuted,
              ),
              const SizedBox(width: 6),
              Flexible(
                child: Text(
                  label,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    fontSize: 12.5,
                    fontWeight: FontWeight.w700,
                    color: selected ? Colors.white : AppColors.textMuted,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _OptionTile extends StatelessWidget {
  const _OptionTile({
    required this.title,
    required this.subtitle,
    required this.selected,
    required this.onTap,
  });

  final String title;
  final String subtitle;
  final bool selected;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    final active = selected;
    return Material(
      color: AppColors.surface,
      borderRadius: BorderRadius.circular(12),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(12),
        child: Container(
          padding: const EdgeInsets.all(14),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(12),
            border: Border.all(
              color: active ? AppColors.brand700 : AppColors.border,
              width: active ? 1.6 : 1,
            ),
          ),
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Padding(
                padding: const EdgeInsets.only(top: 2),
                child: Icon(
                  active
                      ? Icons.radio_button_checked_rounded
                      : Icons.radio_button_unchecked_rounded,
                  size: 19,
                  color: active ? AppColors.brand700 : AppColors.textFaint,
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      title,
                      style: TextStyle(
                        fontSize: 13.5,
                        fontWeight: FontWeight.w700,
                        color: AppColors.textPrimary,
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      subtitle,
                      style: const TextStyle(
                        fontSize: 12,
                        height: 1.35,
                        color: AppColors.textMuted,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _ChoiceChip extends StatelessWidget {
  const _ChoiceChip({
    required this.label,
    required this.selected,
    required this.onTap,
  });

  final String label;
  final bool selected;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return Material(
      color: selected ? AppColors.brand700 : AppColors.surface,
      borderRadius: BorderRadius.circular(20),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(20),
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 9),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(20),
            border: Border.all(
              color: selected ? AppColors.brand700 : AppColors.border,
            ),
          ),
          child: Text(
            label,
            style: TextStyle(
              fontSize: 12.5,
              fontWeight: FontWeight.w700,
              color: selected ? Colors.white : AppColors.textMuted,
            ),
          ),
        ),
      ),
    );
  }
}

class _Label extends StatelessWidget {
  const _Label({required this.text});

  final String text;

  @override
  Widget build(BuildContext context) {
    return Align(
      alignment: AlignmentDirectional.centerStart,
      child: Text(
        text,
        style: const TextStyle(
          fontSize: 12.5,
          fontWeight: FontWeight.w700,
          color: AppColors.textPrimary,
        ),
      ),
    );
  }
}

class _InputField extends StatelessWidget {
  const _InputField({required this.hint, this.keyboardType});

  final String hint;
  final TextInputType? keyboardType;

  @override
  Widget build(BuildContext context) {
    return SizedBox(
      height: 46,
      child: TextField(
        keyboardType: keyboardType,
        style: const TextStyle(fontSize: 13.5, color: AppColors.textPrimary),
        decoration: InputDecoration(
          hintText: hint,
          hintStyle: const TextStyle(fontSize: 13, color: AppColors.textFaint),
          filled: true,
          fillColor: AppColors.background,
          isDense: true,
          contentPadding: const EdgeInsets.symmetric(
            horizontal: 12,
            vertical: 14,
          ),
          border: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: const BorderSide(color: AppColors.border),
          ),
          enabledBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: const BorderSide(color: AppColors.border),
          ),
          focusedBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: const BorderSide(color: AppColors.brand700),
          ),
        ),
      ),
    );
  }
}

class _SummaryLine extends StatelessWidget {
  const _SummaryLine({
    required this.label,
    required this.value,
    this.valueColor,
    this.emphasized = false,
  });

  final String label;
  final String value;
  final Color? valueColor;
  final bool emphasized;

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Text(
          label,
          style: TextStyle(
            fontSize: emphasized ? 14 : 13,
            fontWeight: emphasized ? FontWeight.w800 : FontWeight.w500,
            color: emphasized ? AppColors.textPrimary : AppColors.textMuted,
          ),
        ),
        const Spacer(),
        Text(
          value,
          style: TextStyle(
            fontSize: emphasized ? 15 : 13,
            fontWeight: emphasized ? FontWeight.w800 : FontWeight.w600,
            color: valueColor ?? AppColors.textPrimary,
          ),
        ),
      ],
    );
  }
}

class _SummaryItemRow extends StatelessWidget {
  const _SummaryItemRow({
    required this.name,
    required this.qty,
    required this.amount,
    this.pickupOnly = false,
  });

  final String name;
  final int qty;
  final String amount;
  final bool pickupOnly;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            '$qty×',
            style: const TextStyle(
              fontSize: 12.5,
              fontWeight: FontWeight.w800,
              color: AppColors.brand700,
            ),
          ),
          const SizedBox(width: 8),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  name,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(
                    fontSize: 12.5,
                    height: 1.35,
                    color: AppColors.textBody,
                  ),
                ),
                if (pickupOnly) ...[
                  const SizedBox(height: 3),
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 6,
                      vertical: 1.5,
                    ),
                    decoration: BoxDecoration(
                      color: AppColors.accent.withValues(alpha: 0.15),
                      borderRadius: BorderRadius.circular(4),
                    ),
                    child: Text(
                      context.tr('checkout_badge_pickup'),
                      style: const TextStyle(
                        fontSize: 10,
                        fontWeight: FontWeight.w700,
                        color: AppColors.accent,
                      ),
                    ),
                  ),
                ],
              ],
            ),
          ),
          const SizedBox(width: 8),
          Text(
            amount,
            style: const TextStyle(
              fontSize: 12.5,
              fontWeight: FontWeight.w700,
              color: AppColors.textPrimary,
            ),
          ),
        ],
      ),
    );
  }
}

class _Branch {
  const _Branch(this.name, this.address, this.hours);

  final String name;
  final String address;
  final String hours;
}

String _money(double value) {
  var text = value.toStringAsFixed(2);
  if (text.contains('.')) {
    text = text.replaceAll(RegExp(r'0+$'), '');
    text = text.replaceAll(RegExp(r'\.$'), '');
  }
  return text;
}
