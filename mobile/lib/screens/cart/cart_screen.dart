import 'package:flutter/material.dart';

import '../checkout/checkout_screen.dart';
import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_icons.dart';
import '../../core/app_strings.dart';
import '../../core/cart_store.dart';
import '../../models/home_models.dart';

/// Cart tab — backend-driven (mirrors `/api/mobile/cart`).
class CartScreen extends StatefulWidget {
  const CartScreen({super.key});

  @override
  State<CartScreen> createState() => _CartScreenState();
}

class _CartScreenState extends State<CartScreen> {
  @override
  void initState() {
    super.initState();
    CartStore.refresh();
  }

  Future<void> _reload() async {
    await CartStore.refresh();
    if (mounted) setState(() {});
  }

  Future<void> _goToCheckout() async {
    await Navigator.of(context).push(
      MaterialPageRoute<void>(builder: (_) => const CheckoutScreen()),
    );
    if (mounted) await _reload();
  }

  Future<void> _clearCart() async {
    final ok = await ApiClient.clearCart(CartStore.guestId);
    if (!mounted) return;
    if (ok['success'] == true) {
      await CartStore.refresh();
      if (!mounted) return;
      setState(() {});
      ScaffoldMessenger.of(context)
        ..hideCurrentSnackBar()
        ..showSnackBar(SnackBar(
          content: Text(context.tr('cart_clear')),
          duration: const Duration(milliseconds: 1100),
        ));
    }
  }

  @override
  Widget build(BuildContext context) {
    return ValueListenableBuilder<Map<String, dynamic>>(
      valueListenable: CartStore.cart,
      builder: (context, cart, _) {
        final items = (cart['items'] as List?) ?? const [];
        if (cart.isEmpty) {
          return const Center(child: CircularProgressIndicator());
        }
        if (items.isEmpty) {
          return _EmptyCart(onReset: _reload);
        }
        return RefreshIndicator(
          onRefresh: _reload,
          child: _buildCart(context, items, cart),
        );
      },
    );
  }

  Widget _buildCart(
    BuildContext context,
    List<dynamic> items,
    Map<String, dynamic> cart,
  ) {
    final currency = context.tr('currency');
    final subtotal = (cart['subtotal'] as num?)?.toDouble() ?? 0;
    final count = (cart['count'] as num?)?.toInt() ?? 0;
    final shipping = subtotal >= 100 ? 0.0 : 10.0;
    final total = subtotal + shipping;
    final lines = items.map((raw) => _CartLine.from(raw as Map)).toList();

    return ListView(
      padding: const EdgeInsets.fromLTRB(16, 16, 16, 28),
      children: [
        Row(
          children: [
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    context.tr('cart_title'),
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.w800,
                      color: AppColors.textPrimary,
                    ),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    '$count ${context.tr('cart_items')}',
                    style: const TextStyle(
                      fontSize: 12,
                      color: AppColors.textMuted,
                    ),
                  ),
                ],
              ),
            ),
            TextButton.icon(
              onPressed: _clearCart,
              icon: const Icon(Icons.delete_outline_rounded, size: 16),
              label: Text(context.tr('cart_clear')),
              style: TextButton.styleFrom(
                foregroundColor: AppColors.danger,
                textStyle: const TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w700,
                ),
              ),
            ),
          ],
        ),
        const SizedBox(height: 8),
        Container(
          decoration: BoxDecoration(
            color: AppColors.surface,
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: AppColors.border),
          ),
          clipBehavior: Clip.antiAlias,
          child: Column(
            children: [
              for (var i = 0; i < lines.length; i++)
                _CartLineTile(
                  line: lines[i],
                  currency: currency,
                  isLast: i == lines.length - 1,
                  onChanged: _reload,
                ),
            ],
          ),
        ),
        const SizedBox(height: 16),
        _SummaryCard(
          subtotal: subtotal,
          shipping: shipping,
          total: total,
          currency: currency,
          onCheckout: _goToCheckout,
        ),
        const SizedBox(height: 12),
        Center(
          child: TextButton.icon(
            onPressed: _reload,
            icon: const Icon(Icons.arrow_back_rounded, size: 16),
            label: Text(context.tr('cart_continue')),
            style: TextButton.styleFrom(
              foregroundColor: AppColors.brand700,
              textStyle: const TextStyle(
                fontSize: 13,
                fontWeight: FontWeight.w700,
              ),
            ),
          ),
        ),
      ],
    );
  }
}

class _CartLine {
  _CartLine({
    required this.itemNo,
    required this.uom,
    required this.barcode,
    required this.name,
    required this.unitPrice,
    required this.qty,
    required this.maxQty,
    required this.iconKey,
    required this.imageUrl,
    required this.offerBadge,
  });

  final String itemNo;
  final String uom;
  final String barcode;
  final String name;
  final double unitPrice;
  final int qty;
  final int? maxQty;
  final String iconKey;
  final String? imageUrl;
  final String? offerBadge;

  factory _CartLine.from(Map m) => _CartLine(
        itemNo: m['item_no']?.toString() ?? '',
        uom: m['uom']?.toString() ?? '',
        barcode: m['barcode']?.toString() ?? '',
        name: m['name']?.toString() ?? '',
        unitPrice: (m['price'] as num?)?.toDouble() ?? 0,
        qty: (m['qty'] as num?)?.toInt() ?? 0,
        maxQty: (m['max_qty'] as num?)?.toInt(),
        iconKey: m['icon']?.toString() ?? 'default',
        imageUrl: m['image'] as String?,
        offerBadge: m['offer_badge'] as String?,
      );

  Product toProduct() => Product(
        itemNo: itemNo,
        name: name,
        price: _money(unitPrice),
        unit: uom,
        barcode: barcode,
        iconKey: iconKey,
        image: imageUrl,
        offerBadge: offerBadge,
        maxQty: maxQty,
        priceValue: unitPrice,
      );
}

class _CartLineTile extends StatelessWidget {
  const _CartLineTile({
    required this.line,
    required this.currency,
    required this.isLast,
    required this.onChanged,
  });

  final _CartLine line;
  final String currency;
  final bool isLast;
  final Future<void> Function() onChanged;

  @override
  Widget build(BuildContext context) {
    final p = line.toProduct();
    final cap = CartStore.maxQtyFor(p);
    final atCap = cap > 0 && line.qty >= cap;
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        border: isLast
            ? null
            : const Border(bottom: BorderSide(color: AppColors.border)),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            width: 62,
            height: 62,
            decoration: BoxDecoration(
              color: AppColors.brand50,
              borderRadius: BorderRadius.circular(10),
              border: Border.all(color: AppColors.border),
            ),
            clipBehavior: Clip.antiAlias,
            child: line.imageUrl != null && line.imageUrl!.isNotEmpty
                ? Image.network(
                    line.imageUrl!,
                    fit: BoxFit.contain,
                    errorBuilder: (context, error, stack) => Icon(
                      categoryIconData(line.iconKey),
                      size: 28,
                      color: AppColors.brand500,
                    ),
                  )
                : Icon(
                    categoryIconData(line.iconKey),
                    size: 28,
                    color: AppColors.brand500,
                  ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  line.name,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(
                    fontSize: 13,
                    height: 1.3,
                    fontWeight: FontWeight.w600,
                    color: AppColors.textPrimary,
                  ),
                ),
                const SizedBox(height: 2),
                Text(
                  '${_money(line.unitPrice)} $currency · ${line.uom}',
                  style: const TextStyle(
                    fontSize: 11.5,
                    color: AppColors.textMuted,
                  ),
                ),
                if (line.offerBadge != null) ...[
                  const SizedBox(height: 4),
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 6,
                      vertical: 2,
                    ),
                    decoration: BoxDecoration(
                      color: AppColors.accentSoft,
                      borderRadius: BorderRadius.circular(4),
                    ),
                    child: Text(
                      line.offerBadge!,
                      style: const TextStyle(
                        fontSize: 10,
                        fontWeight: FontWeight.w700,
                        color: AppColors.accentDark,
                      ),
                    ),
                  ),
                ],
                const SizedBox(height: 10),
                Row(
                  children: [
                    _Stepper(
                      qty: line.qty,
                      atCap: atCap,
                      onIncrement: () async {
                        final outcome = await CartStore.add(p);
                        if (!context.mounted) return;
                        if (outcome.kind == AddOutcomeKind.blocked) {
                          ScaffoldMessenger.of(context)
                            ..hideCurrentSnackBar()
                            ..showSnackBar(SnackBar(
                              content:
                                  Text(context.tr('cart_max_qty_reached')),
                              duration:
                                  const Duration(milliseconds: 1400),
                            ));
                        }
                        await onChanged();
                      },
                      onDecrement: () async {
                        if (line.qty <= 1) {
                          await CartStore.remove(p);
                        } else {
                          await CartStore.update(p, line.qty - 1);
                        }
                        await onChanged();
                      },
                    ),
                    const Spacer(),
                    Text(
                      '${_money(line.unitPrice * line.qty)} $currency',
                      style: const TextStyle(
                        fontSize: 13,
                        fontWeight: FontWeight.w800,
                        color: AppColors.textPrimary,
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(width: 4),
          InkWell(
            onTap: () async {
              await CartStore.remove(p);
              await onChanged();
            },
            borderRadius: BorderRadius.circular(6),
            child: const Padding(
              padding: EdgeInsets.all(4),
              child: Icon(
                Icons.close_rounded,
                size: 18,
                color: AppColors.textFaint,
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _Stepper extends StatelessWidget {
  const _Stepper({
    required this.qty,
    required this.onIncrement,
    required this.onDecrement,
    required this.atCap,
  });

  final int qty;
  final VoidCallback onIncrement;
  final VoidCallback onDecrement;
  final bool atCap;

  @override
  Widget build(BuildContext context) {
    return Container(
      height: 30,
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(8),
        border: Border.all(color: AppColors.brand700),
        color: AppColors.brand50,
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          InkWell(
            onTap: onDecrement,
            borderRadius: BorderRadius.circular(6),
            child: const SizedBox(
              width: 30,
              height: double.infinity,
              child: Icon(
                Icons.remove_rounded,
                size: 16,
                color: AppColors.brand700,
              ),
            ),
          ),
          SizedBox(
            width: 28,
            height: double.infinity,
            child: Center(
              child: Text(
                '$qty',
                style: const TextStyle(
                  fontSize: 13,
                  fontWeight: FontWeight.w800,
                  color: AppColors.brand700,
                ),
              ),
            ),
          ),
          InkWell(
            onTap: atCap ? null : onIncrement,
            borderRadius: BorderRadius.circular(6),
            child: SizedBox(
              width: 30,
              height: double.infinity,
              child: Icon(
                atCap ? Icons.block_rounded : Icons.add_rounded,
                size: 16,
                color: atCap ? AppColors.textFaint : AppColors.brand700,
              ),
            ),
          ),
        ],
      ),
    );
  }
}

String _money(double value) {
  var text = value.toStringAsFixed(2);
  if (text.contains('.')) {
    text = text.replaceAll(RegExp(r'0+$'), '');
    text = text.replaceAll(RegExp(r'\.$'), '');
  }
  return text;
}

class _SummaryCard extends StatelessWidget {
  const _SummaryCard({
    required this.subtotal,
    required this.shipping,
    required this.total,
    required this.currency,
    required this.onCheckout,
  });

  final double subtotal;
  final double shipping;
  final double total;
  final String currency;
  final VoidCallback onCheckout;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: AppColors.border),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          _row(context.tr('cart_subtotal'), '${_money(subtotal)} $currency'),
          const SizedBox(height: 6),
          _row(
            context.tr('cart_shipping'),
            shipping == 0
                ? context.tr('cart_free_shipping')
                : '${_money(shipping)} $currency',
          ),
          const Divider(height: 18),
          _row(
            context.tr('cart_total'),
            '${_money(total)} $currency',
            bold: true,
          ),
          const SizedBox(height: 6),
          Text(
            context.tr('cart_free_note'),
            textAlign: TextAlign.center,
            style:
                const TextStyle(fontSize: 11, color: AppColors.textFaint),
          ),
          const SizedBox(height: 12),
          SizedBox(
            height: 46,
            child: FilledButton(
              onPressed: onCheckout,
              style: FilledButton.styleFrom(
                backgroundColor: AppColors.brand700,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(10),
                ),
                textStyle: const TextStyle(
                  fontSize: 14,
                  fontWeight: FontWeight.w800,
                ),
              ),
              child: Text(context.tr('cart_proceed')),
            ),
          ),
        ],
      ),
    );
  }

  Widget _row(String l, String r, {bool bold = false}) => Row(
        children: [
          Expanded(
            child: Text(
              l,
              style: TextStyle(
                fontSize: bold ? 14 : 12.5,
                fontWeight: bold ? FontWeight.w800 : FontWeight.w500,
                color: bold ? AppColors.textPrimary : AppColors.textMuted,
              ),
            ),
          ),
          Text(
            r,
            style: TextStyle(
              fontSize: bold ? 14 : 12.5,
              fontWeight: bold ? FontWeight.w800 : FontWeight.w600,
              color: bold ? AppColors.textPrimary : AppColors.textBody,
            ),
          ),
        ],
      );
}

class _EmptyCart extends StatelessWidget {
  const _EmptyCart({required this.onReset});

  final Future<void> Function() onReset;

  @override
  Widget build(BuildContext context) {
    return RefreshIndicator(
      onRefresh: onReset,
      child: ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        children: [
          const SizedBox(height: 80),
          Center(
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 32),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Container(
                    width: 72,
                    height: 72,
                    decoration: BoxDecoration(
                      color: AppColors.surface,
                      shape: BoxShape.circle,
                      border: Border.all(color: AppColors.border),
                    ),
                    child: const Icon(
                      Icons.shopping_bag_outlined,
                      size: 32,
                      color: AppColors.textFaint,
                    ),
                  ),
                  const SizedBox(height: 18),
                  Text(
                    context.tr('cart_empty_title'),
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.w800,
                      color: AppColors.textPrimary,
                    ),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    context.tr('cart_empty_text'),
                    textAlign: TextAlign.center,
                    style: const TextStyle(
                      fontSize: 13,
                      height: 1.5,
                      color: AppColors.textMuted,
                    ),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}