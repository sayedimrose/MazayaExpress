import 'package:flutter/material.dart';

import '../../core/app_colors.dart';
import '../../core/app_strings.dart';
import '../../core/cart_store.dart';
import '../../core/wishlist_store.dart';
import '../../models/home_models.dart';
import '../../widgets/product_card.dart';
import '../product/product_screen.dart';

/// Wishlist tab — shows the products the user has hearted.
class WishlistScreen extends StatefulWidget {
  const WishlistScreen({super.key});

  @override
  State<WishlistScreen> createState() => _WishlistScreenState();
}

class _WishlistScreenState extends State<WishlistScreen> {
  @override
  void initState() {
    super.initState();
    WishlistStore.refresh();
  }

  Future<void> _reload() async {
    await WishlistStore.refresh();
    if (mounted) setState(() {});
  }

  @override
  Widget build(BuildContext context) {
    return ValueListenableBuilder<Map<String, dynamic>>(
      valueListenable: WishlistStore.wishlist,
      builder: (context, wishlist, _) {
        final items = (wishlist['items'] as List?) ?? const [];
        if (items.isEmpty) {
          return _buildEmpty(context);
        }
        final list = items
            .map((raw) => _wishlistItemToProduct(raw as Map))
            .toList();
        return RefreshIndicator(
          onRefresh: _reload,
          child: CustomScrollView(
            physics: const AlwaysScrollableScrollPhysics(),
            slivers: [
              SliverPadding(
                padding: const EdgeInsets.fromLTRB(16, 16, 16, 8),
                sliver: SliverToBoxAdapter(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        context.tr('wishlist_title'),
                        style: const TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w800,
                          color: AppColors.textPrimary,
                        ),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        '${items.length} ${context.tr('wishlist_items')}',
                        style: const TextStyle(
                          fontSize: 12,
                          color: AppColors.textMuted,
                        ),
                      ),
                    ],
                  ),
                ),
              ),
              SliverPadding(
                padding: const EdgeInsets.fromLTRB(12, 4, 12, 28),
                sliver: SliverGrid.builder(
                  gridDelegate:
                      const SliverGridDelegateWithFixedCrossAxisCount(
                    crossAxisCount: 2,
                    mainAxisSpacing: 12,
                    crossAxisSpacing: 12,
                    mainAxisExtent: 252,
                  ),
                  itemCount: list.length,
                  itemBuilder: (context, i) {
                    final p = list[i];
                    return ProductCard(
                      product: p,
                      width: double.infinity,
                      onAddToCart: () => CartStore.addWithFeedback(context, p),
                      onTap: () => Navigator.of(context).push(
                        MaterialPageRoute<void>(
                          builder: (_) => ProductScreen(product: p),
                        ),
                      ),
                    );
                  },
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildEmpty(BuildContext context) {
    return RefreshIndicator(
      onRefresh: _reload,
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
                      Icons.favorite_border_rounded,
                      size: 32,
                      color: AppColors.textFaint,
                    ),
                  ),
                  const SizedBox(height: 18),
                  Text(
                    context.tr('wishlist_empty_title'),
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.w800,
                      color: AppColors.textPrimary,
                    ),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    context.tr('wishlist_empty_text'),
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

  Product _wishlistItemToProduct(Map m) => Product(
        itemNo: m['item_no'] as String? ?? '',
        name: m['name'] as String? ?? '',
        price: m['price'] as String? ?? '',
        unit: m['uom'] as String? ?? '',
        barcode: m['barcode'] as String? ?? '',
        iconKey: m['icon'] as String? ?? 'default',
        originalPrice: m['original_price'] as String?,
        offerBadge: m['offer_badge'] as String?,
        image: m['image'] as String?,
        priceValue: (m['price_value'] as num?)?.toDouble(),
        minQty: (m['offer_min_qty'] as num?)?.toInt(),
        maxQty: (m['offer_max_qty'] as num?)?.toInt(),
      );
}