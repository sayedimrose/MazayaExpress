import 'package:flutter/material.dart';

import '../core/app_colors.dart';
import '../core/app_icons.dart';
import '../core/app_strings.dart';
import '../core/cart_store.dart';
import '../core/wishlist_store.dart';
import '../models/home_models.dart';

/// Storefront product tile — icon thumbnail, name, price and a context-aware
/// action row. When the product is already in the cart, the "Add to Cart"
/// button is replaced with an inline [-] qty [+] stepper (capped at the
/// offer max qty, if any).
class ProductCard extends StatefulWidget {
  const ProductCard({
    super.key,
    this.title,
    this.icon,
    this.imageUrl,
    this.originalPrice,
    this.discount,
    this.isNew = false,
    this.width = 166,
    this.onAddToCart,
    this.onFavorite,
    this.product,
    this.price,
    this.onTap,
  });

  final String? title;
  final IconData? icon;
  final String? imageUrl;
  final String? originalPrice;
  final String? discount;
  final bool isNew;
  final double width;

  /// Legacy callback form. Ignored when [product] is supplied.
  final VoidCallback? onAddToCart;

  /// Legacy callback form. Ignored when [product] is supplied.
  final VoidCallback? onFavorite;

  /// When supplied, the card subscribes to cart + wishlist stores.
  final Product? product;

  /// Display price for the legacy UI mode.
  final String? price;

  /// Optional tap on the whole card (opens the product page when provided).
  final VoidCallback? onTap;

  @override
  State<ProductCard> createState() => _ProductCardState();
}

class _ProductCardState extends State<ProductCard> {
  @override
  Widget build(BuildContext context) {
    final p = widget.product;
    final card = p != null ? _buildBound(context, p) : _buildLegacy(context);
    if (widget.onTap == null) return card;
    return GestureDetector(
      behavior: HitTestBehavior.opaque,
      onTap: widget.onTap,
      child: card,
    );
  }

  Widget _buildLegacy(BuildContext context) {
    final title = widget.title ?? '';
    final icon = widget.icon ?? Icons.shopping_bag_outlined;
    final price = widget.price ?? '';
    return Container(
      width: widget.width,
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: AppColors.border),
      ),
      clipBehavior: Clip.antiAlias,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          _thumb(context, imageUrl: widget.imageUrl, icon: icon),
          Expanded(
            child: Padding(
              padding: const EdgeInsets.all(10),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  _title(context, title),
                  _priceRow(
                    context,
                    price: price,
                    original: widget.originalPrice,
                  ),
                  const SizedBox(height: 8),
                  Row(
                    children: [
                      Expanded(
                        child: SizedBox(
                          height: 32,
                          child: OutlinedButton(
                            onPressed: widget.onAddToCart,
                            style: _addToCartStyle(),
                            child: Text(
                              context.tr('add_to_cart'),
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                            ),
                          ),
                        ),
                      ),
                      const SizedBox(width: 6),
                      _WishlistButton(onTap: widget.onFavorite),
                    ],
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
Widget _title(BuildContext context, String text) {
    return SizedBox(
      height: 34,
      child: Text(
        text,
        maxLines: 2,
        overflow: TextOverflow.ellipsis,
        style: const TextStyle(
          fontSize: 12.5,
          height: 1.3,
          fontWeight: FontWeight.w600,
          color: AppColors.brand700,
        ),
      ),
    );
  }

  Widget _priceRow(BuildContext context,
      {required String price, String? original}) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.end,
      children: [
        Text(
          price,
          style: const TextStyle(
            fontSize: 13,
            fontWeight: FontWeight.w800,
            color: AppColors.textPrimary,
          ),
        ),
        if (original != null) ...[
          const SizedBox(width: 5),
          Flexible(
            child: Text(
              original,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(
                fontSize: 11,
                color: AppColors.textFaint,
                decoration: TextDecoration.lineThrough,
              ),
            ),
          ),
        ],
      ],
    );
  }

  ButtonStyle _addToCartStyle() => OutlinedButton.styleFrom(
        padding: EdgeInsets.zero,
        foregroundColor: AppColors.brand700,
        side: const BorderSide(color: AppColors.brand700),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
        textStyle: const TextStyle(fontSize: 11.5, fontWeight: FontWeight.w700),
      );

  Widget _addOrStepper(
    BuildContext context,
    Product p, {
    required int qty,
    required int cap,
  }) {
    if (qty <= 0) {
      return SizedBox(
        height: 32,
        child: OutlinedButton(
          onPressed: () => CartStore.addWithFeedback(context, p),
          style: _addToCartStyle(),
          child: Text(
            context.tr('add_to_cart'),
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
          ),
        ),
      );
    }
    return _CardStepper(
      qty: qty,
      cap: cap,
      onIncrement: () async {
        await CartStore.add(p);
      },
      onDecrement: () async {
        if (qty <= 1) {
          await CartStore.remove(p);
        } else {
          await CartStore.update(p, qty - 1);
        }
      },
    );
  }

  Widget _thumb(
    BuildContext context, {
    String? imageUrl,
    required IconData icon,
    String? badge,
    bool isNew = false,
  }) {
    return Stack(
      children: [
        Container(
          height: 112,
          width: double.infinity,
          color: Colors.white,
          alignment: Alignment.center,
          child: imageUrl != null
              ? Image.network(
                  imageUrl,
                  fit: BoxFit.contain,
                  errorBuilder: (context, error, stack) =>
                      Icon(icon, size: 46, color: AppColors.brand500),
                  loadingBuilder: (context, child, progress) => progress == null
                      ? child
                      : Icon(icon, size: 46, color: AppColors.brand500),
                )
              : Icon(icon, size: 46, color: AppColors.brand500),
        ),
        if (badge != null)
          Positioned(
            top: 8,
            left: 8,
            child: _Badge(text: badge, color: AppColors.accent),
          ),
        if (isNew)
          const Positioned(
            top: 8,
            left: 8,
            child: _Badge(text: 'NEW', color: AppColors.brand600),
          ),
      ],
    );
  }
Widget _buildBound(BuildContext context, Product p) {
    return Container(
      width: widget.width,
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: AppColors.border),
      ),
      clipBehavior: Clip.antiAlias,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          _thumb(
            context,
            imageUrl: widget.imageUrl ?? p.image,
            icon: widget.icon ?? categoryIconData(p.iconKey),
            badge: widget.discount ?? p.offerBadge,
            isNew: widget.isNew,
          ),
          Expanded(
            child: Padding(
              padding: const EdgeInsets.all(10),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  _title(context, p.name),
                  _priceRow(
                    context,
                    price: p.price,
                    original: widget.originalPrice ?? p.originalPrice,
                  ),
                  const SizedBox(height: 8),
                  _boundActionRow(context, p),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _boundActionRow(BuildContext context, Product p) {
    return ValueListenableBuilder<Map<String, dynamic>>(
      valueListenable: CartStore.cart,
      builder: (context, cart, _) {
        final qty = CartStore.currentQty(p);
        final cap = CartStore.maxQtyFor(p);
        return Row(
          children: [
            Expanded(child: _addOrStepper(context, p, qty: qty, cap: cap)),
            const SizedBox(width: 6),
            ValueListenableBuilder<Map<String, dynamic>>(
              valueListenable: WishlistStore.wishlist,
              builder: (context, wishlist, _) {
                final saved = WishlistStore.contains(p);
                return _WishlistButton(
                  filled: saved,
                  onTap: () async {
                    await WishlistStore.toggle(p);
                  },
                );
              },
            ),
          ],
        );
      },
    );
  }
}

class _Badge extends StatelessWidget {
  const _Badge({required this.text, required this.color});

  final String text;
  final Color color;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 3),
      decoration: BoxDecoration(
        color: color,
        borderRadius: BorderRadius.circular(6),
      ),
      child: Text(
        text,
        style: const TextStyle(
          color: Colors.white,
          fontSize: 9.5,
          fontWeight: FontWeight.w800,
          letterSpacing: 0.2,
        ),
      ),
    );
  }
}

class _WishlistButton extends StatelessWidget {
  const _WishlistButton({this.onTap, this.filled = false});

  final VoidCallback? onTap;
  final bool filled;

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(8),
      child: Container(
        width: 34,
        height: 32,
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(8),
          border: Border.all(
            color: filled ? AppColors.accent : AppColors.border,
          ),
        ),
        child: Icon(
          filled ? Icons.favorite_rounded : Icons.favorite_border_rounded,
          size: 16,
          color: filled ? AppColors.accent : AppColors.textFaint,
        ),
      ),
    );
  }
}

class _CardStepper extends StatelessWidget {
  const _CardStepper({
    required this.qty,
    required this.cap,
    required this.onIncrement,
    required this.onDecrement,
  });

  final int qty;
  final int cap;
  final VoidCallback onIncrement;
  final VoidCallback onDecrement;

  @override
  Widget build(BuildContext context) {
    final atCap = cap > 0 && qty >= cap;
    return Container(
      height: 32,
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(8),
        border: Border.all(color: AppColors.brand700),
        color: AppColors.brand50,
      ),
      child: Row(
        children: [
          _StepperBtn(icon: Icons.remove_rounded, onTap: onDecrement),
          Expanded(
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
          _StepperBtn(
            icon: Icons.add_rounded,
            onTap: onIncrement,
            disabled: atCap,
            disabledHint: atCap ? Icons.block_rounded : null,
          ),
        ],
      ),
    );
  }
}

class _StepperBtn extends StatelessWidget {
  const _StepperBtn({
    required this.icon,
    required this.onTap,
    this.disabled = false,
    this.disabledHint,
  });

  final IconData icon;
  final VoidCallback onTap;
  final bool disabled;
  final IconData? disabledHint;

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: disabled ? null : onTap,
      borderRadius: BorderRadius.circular(6),
      child: SizedBox(
        width: 30,
        height: double.infinity,
        child: Icon(
          disabled ? (disabledHint ?? icon) : icon,
          size: 16,
          color: disabled ? AppColors.textFaint : AppColors.brand700,
        ),
      ),
    );
  }
}

