import 'package:flutter/material.dart';

import '../core/app_colors.dart';
import '../core/app_strings.dart';
import '../core/cart_store.dart';
import '../core/wishlist_store.dart';

/// Minimal bottom navigation — Shop · Offers · Cart · Wishlist · My Account.
class AppBottomNav extends StatelessWidget {
  const AppBottomNav({super.key, required this.index, required this.onTap});

  final int index;
  final ValueChanged<int> onTap;

  static const List<({IconData icon, IconData activeIcon, String labelKey})> items = [
    (
      icon: Icons.storefront_outlined,
      activeIcon: Icons.storefront_rounded,
      labelKey: 'nav_shop',
    ),
    (
      icon: Icons.local_offer_outlined,
      activeIcon: Icons.local_offer_rounded,
      labelKey: 'nav_offers',
    ),
    (
      icon: Icons.shopping_bag_outlined,
      activeIcon: Icons.shopping_bag_rounded,
      labelKey: 'nav_cart',
    ),
    (
      icon: Icons.favorite_border_rounded,
      activeIcon: Icons.favorite_rounded,
      labelKey: 'nav_wishlist',
    ),
    (
      icon: Icons.person_outline_rounded,
      activeIcon: Icons.person_rounded,
      labelKey: 'nav_account',
    ),
  ];

  @override
  Widget build(BuildContext context) {
    return ValueListenableBuilder<int>(
      valueListenable: CartStore.count,
      builder: (context, cartCount, _) {
        return ValueListenableBuilder<int>(
          valueListenable: WishlistStore.count,
          builder: (context, wishCount, _) {
            return Container(
              decoration: const BoxDecoration(
                color: AppColors.surface,
                border: Border(top: BorderSide(color: AppColors.border)),
              ),
              child: SafeArea(
                top: false,
                child: SizedBox(
                  height: 58,
                  child: Row(
                    children: [
                      for (var i = 0; i < items.length; i++)
                        Expanded(
                          child: _NavButton(
                            item: items[i],
                            active: i == index,
                            badge: _badgeFor(items[i].labelKey, cartCount, wishCount),
                            onTap: () => onTap(i),
                          ),
                        ),
                    ],
                  ),
                ),
              ),
            );
          },
        );
      },
    );
  }

  static int _badgeFor(String labelKey, int cartCount, int wishCount) {
    if (labelKey == 'nav_cart' && cartCount > 0) return cartCount;
    if (labelKey == 'nav_wishlist' && wishCount > 0) return wishCount;
    return 0;
  }
}

class _NavButton extends StatelessWidget {
  const _NavButton({
    required this.item,
    required this.active,
    required this.onTap,
    this.badge = 0,
  });

  final ({IconData icon, IconData activeIcon, String labelKey}) item;
  final bool active;
  final VoidCallback onTap;
  final int badge;

  @override
  Widget build(BuildContext context) {
    final color = active ? AppColors.brand700 : AppColors.textMuted;

    return InkWell(
      onTap: onTap,
      child: Container(
        decoration: active
            ? const BoxDecoration(
                border: Border(
                  top: BorderSide(color: AppColors.brand700, width: 2),
                ),
              )
            : null,
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Stack(
              clipBehavior: Clip.none,
              children: [
                Icon(
                  active ? item.activeIcon : item.icon,
                  size: 23,
                  color: color,
                ),
                if (badge > 0)
                  Positioned(
                    top: -6,
                    right: -14,
                    child: Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 5,
                        vertical: 1,
                      ),
                      constraints: const BoxConstraints(minWidth: 16),
                      decoration: BoxDecoration(
                        color: AppColors.accent,
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Text(
                        badge > 99 ? '99+' : '$badge',
                        textAlign: TextAlign.center,
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 10,
                          fontWeight: FontWeight.w800,
                        ),
                      ),
                    ),
                  ),
              ],
            ),
            const SizedBox(height: 3),
            Text(
              context.tr(item.labelKey),
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: TextStyle(
                fontSize: 11,
                fontWeight: active ? FontWeight.w700 : FontWeight.w500,
                color: color,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
