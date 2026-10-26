import 'package:flutter/material.dart';

import '../core/app_colors.dart';
import '../core/app_locale.dart';
import '../core/app_strings.dart';
import '../core/auth_session.dart';

/// Side menu drawer — user header + quick shortcuts.
class AppDrawer extends StatelessWidget {
  const AppDrawer({
    super.key,
    required this.onSelect,
    required this.onLogin,
    required this.onAccount,
  });

  final ValueChanged<String> onSelect;
  final VoidCallback onLogin;
  final VoidCallback onAccount;

  static const List<({String key, IconData icon, String labelKey})> _items = [
    (
      key: 'profile',
      icon: Icons.person_outline_rounded,
      labelKey: 'drawer_profile',
    ),
    (
      key: 'orders',
      icon: Icons.receipt_long_outlined,
      labelKey: 'drawer_orders',
    ),
    (
      key: 'addresses',
      icon: Icons.location_on_outlined,
      labelKey: 'drawer_addresses',
    ),
  ];

  static const List<({String key, IconData icon, String labelKey})>
      _secondaryItems = [
    (
      key: 'language',
      icon: Icons.language_rounded,
      labelKey: 'drawer_language',
    ),
    (key: 'terms', icon: Icons.gavel_outlined, labelKey: 'drawer_terms'),
  ];

  void _closeThen(BuildContext context, VoidCallback action) {
    Navigator.of(context).pop();
    action();
  }

  @override
  Widget build(BuildContext context) {
    return Drawer(
      child: SafeArea(
        child: Column(
          children: [
            _buildHeader(context),
            const Divider(height: 1),
            Expanded(
              child: ListView(
                padding: const EdgeInsets.fromLTRB(8, 10, 8, 16),
                children: [
                  for (final item in _items)
                    Padding(
                      padding: const EdgeInsets.only(bottom: 4),
                      child: _DrawerItem(
                        icon: item.icon,
                        labelKey: item.labelKey,
                        onTap: () =>
                            _closeThen(context, () => onSelect(item.key)),
                      ),
                    ),
                  const Padding(
                    padding: EdgeInsets.symmetric(vertical: 10),
                    child: Divider(height: 1),
                  ),
                  for (final item in _secondaryItems)
                    Padding(
                      padding: const EdgeInsets.only(bottom: 4),
                      child: _DrawerItem(
                        icon: item.icon,
                        labelKey: item.labelKey,
                        trailing: item.key == 'language'
                            ? context.tr(
                                AppLocale.isArabic
                                    ? 'lang_arabic'
                                    : 'lang_english',
                              )
                            : null,
                        onTap: () =>
                            _closeThen(context, () => onSelect(item.key)),
                      ),
                    ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildHeader(BuildContext context) {
    return InkWell(
      onTap: () => _closeThen(
        context,
        AuthSession.isLoggedIn ? onAccount : onLogin,
      ),
      child: Container(
        padding: const EdgeInsets.fromLTRB(18, 22, 18, 20),
        decoration: const BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
            colors: [AppColors.brand600, AppColors.brand700],
          ),
        ),
        child: Row(
          children: [
            Container(
              width: 58,
              height: 58,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                gradient: const LinearGradient(
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                  colors: [AppColors.accent, AppColors.accentDark],
                ),
                border: Border.all(
                  color: Colors.white.withValues(alpha: 0.7),
                  width: 2,
                ),
              ),
              child: const Icon(
                Icons.person_rounded,
                color: Colors.white,
                size: 30,
              ),
            ),
            const SizedBox(width: 14),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    (AuthSession.name?.isNotEmpty ?? false)
                        ? AuthSession.name!
                        : context.tr('drawer_guest_name'),
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 15,
                      fontWeight: FontWeight.w800,
                    ),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    (AuthSession.email ?? AuthSession.phone ?? '').isNotEmpty
                        ? (AuthSession.email ?? AuthSession.phone)!
                        : context.tr('drawer_guest_hint'),
                    style: TextStyle(
                      color: Colors.white.withValues(alpha: 0.75),
                      fontSize: 12,
                    ),
                  ),
                ],
              ),
            ),
            Icon(
              Icons.chevron_right_rounded,
              color: Colors.white.withValues(alpha: 0.8),
            ),
          ],
        ),
      ),
    );
  }
}

class _DrawerItem extends StatelessWidget {
  const _DrawerItem({
    required this.icon,
    required this.labelKey,
    required this.onTap,
    this.trailing,
  });

  final IconData icon;
  final String labelKey;
  final VoidCallback onTap;
  final String? trailing;

  @override
  Widget build(BuildContext context) {
    return ListTile(
      onTap: onTap,
      dense: false,
      contentPadding: const EdgeInsets.symmetric(horizontal: 14),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
      ),
      tileColor: AppColors.surface,
      leading: Container(
        width: 38,
        height: 38,
        decoration: const BoxDecoration(
          color: AppColors.brand50,
          shape: BoxShape.circle,
        ),
        child: Icon(icon, size: 20, color: AppColors.brand700),
      ),
      title: Text(
        context.tr(labelKey),
        style: const TextStyle(
          fontSize: 14,
          fontWeight: FontWeight.w700,
          color: AppColors.textPrimary,
        ),
      ),
      trailing: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          if (trailing != null)
            Text(
              trailing!,
              style: const TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.w700,
                color: AppColors.brand700,
              ),
            ),
          const SizedBox(width: 6),
          const Icon(
            Icons.chevron_right_rounded,
            size: 20,
            color: AppColors.textFaint,
          ),
        ],
      ),
    );
  }
}
