import 'package:flutter/material.dart';

import '../core/app_colors.dart';
import '../core/app_locale.dart';
import '../core/app_strings.dart';

/// Top bar:  [ app icon + name ]  ·  [ language ] [ notifications ]
class AppTopBar extends StatelessWidget implements PreferredSizeWidget {
  const AppTopBar({
    super.key,
    this.onMenuTap,
    this.onNotificationsTap,
    this.showUnreadBadge = false,
  });

  final VoidCallback? onMenuTap;
  final VoidCallback? onNotificationsTap;

  /// Draws a small unread dot on the bell (in-app notification feed).
  final bool showUnreadBadge;

  static const double height = 58;

  @override
  Size get preferredSize => const Size.fromHeight(height);

  @override
  Widget build(BuildContext context) {
    return AppBar(
      automaticallyImplyLeading: false,
      leadingWidth: 46,
      leading: IconButton(
        key: const ValueKey('menu_button'),
        tooltip: context.tr('tooltip_menu'),
        onPressed: onMenuTap,
        icon: const Icon(Icons.menu_rounded, color: Colors.white, size: 22),
      ),
      toolbarHeight: height,
      titleSpacing: 2,
      title: Row(
        children: [
          Container(
            width: 34,
            height: 34,
            padding: const EdgeInsets.all(3),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(10),
            ),
            child: Image.asset(
              'assets/images/app_icon.png',
              fit: BoxFit.contain,
              filterQuality: FilterQuality.high,
            ),
          ),
          const SizedBox(width: 10),
          Expanded(
            child: Text(
              context.tr('app_name'),
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(
                color: Colors.white,
                fontSize: 16.5,
                fontWeight: FontWeight.w700,
                letterSpacing: 0.2,
              ),
            ),
          ),
        ],
      ),
      actions: [
        const _LanguageButton(),
        IconButton(
          key: const ValueKey('notifications_button'),
          tooltip: context.tr('tooltip_notifications'),
          onPressed: onNotificationsTap ?? () {},
          icon: Stack(
            clipBehavior: Clip.none,
            children: [
              const Icon(
                Icons.notifications_none_rounded,
                color: Colors.white,
              ),
              if (showUnreadBadge)
                Positioned(
                  right: -1,
                  top: -1,
                  child: Container(
                    width: 9,
                    height: 9,
                    decoration: BoxDecoration(
                      color: AppColors.accent,
                      shape: BoxShape.circle,
                      border: Border.all(color: Colors.white, width: 1.5),
                    ),
                  ),
                ),
            ],
          ),
        ),
        const SizedBox(width: 6),
      ],
    );
  }
}

class _LanguageButton extends StatelessWidget {
  const _LanguageButton();

  @override
  Widget build(BuildContext context) {
    return Tooltip(
      message: context.tr('tooltip_language'),
      child: InkWell(
        key: const ValueKey('language_button'),
        onTap: AppLocale.toggle,
        borderRadius: BorderRadius.circular(20),
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
          decoration: BoxDecoration(
            color: Colors.white.withValues(alpha: 0.14),
            borderRadius: BorderRadius.circular(20),
          ),
          child: Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.language_rounded, size: 15, color: Colors.white),
              const SizedBox(width: 5),
              Text(
                AppLocale.locale.languageCode.toUpperCase(),
                style: const TextStyle(
                  color: Colors.white,
                  fontSize: 12,
                  fontWeight: FontWeight.w700,
                  letterSpacing: 0.4,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
