import 'package:flutter/material.dart';

import '../../core/app_colors.dart';
import '../../core/app_strings.dart';

/// Help & Support — list of support topics (UI only).
class HelpSupportScreen extends StatelessWidget {
  const HelpSupportScreen({super.key});

  static const List<({IconData icon, String titleKey, String descKey})>
      _topics = [
    (
      icon: Icons.help_outline_rounded,
      titleKey: 'help_center',
      descKey: 'help_center_desc',
    ),
    (
      icon: Icons.assignment_return_outlined,
      titleKey: 'help_returns',
      descKey: 'help_returns_desc',
    ),
    (
      icon: Icons.local_shipping_outlined,
      titleKey: 'help_delivery',
      descKey: 'help_delivery_desc',
    ),
    (
      icon: Icons.gavel_outlined,
      titleKey: 'help_terms',
      descKey: 'help_terms_desc',
    ),
  ];

  void _preview(BuildContext context) {
    ScaffoldMessenger.of(context)
      ..hideCurrentSnackBar()
      ..showSnackBar(
        SnackBar(
          content: Text(context.tr('ui_preview')),
          duration: const Duration(milliseconds: 1400),
        ),
      );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.scaffold,
      appBar: AppBar(title: Text(context.tr('help_title'))),
      body: ListView(
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 24),
        children: [
          for (final topic in _topics)
            Padding(
              padding: const EdgeInsets.only(bottom: 10),
              child: _TopicTile(
                icon: topic.icon,
                title: context.tr(topic.titleKey),
                description: context.tr(topic.descKey),
                onTap: () => _preview(context),
              ),
            ),
        ],
      ),
    );
  }
}

class _TopicTile extends StatelessWidget {
  const _TopicTile({
    required this.icon,
    required this.title,
    required this.description,
    required this.onTap,
  });

  final IconData icon;
  final String title;
  final String description;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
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
            border: Border.all(color: AppColors.border),
          ),
          child: Row(
            children: [
              Container(
                width: 42,
                height: 42,
                decoration: const BoxDecoration(
                  color: AppColors.brand50,
                  shape: BoxShape.circle,
                ),
                child: Icon(icon, size: 21, color: AppColors.brand700),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      title,
                      style: const TextStyle(
                        fontSize: 13.5,
                        fontWeight: FontWeight.w700,
                        color: AppColors.textPrimary,
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      description,
                      style: const TextStyle(
                        fontSize: 12,
                        height: 1.3,
                        color: AppColors.textMuted,
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 6),
              const Icon(
                Icons.chevron_right_rounded,
                size: 18,
                color: AppColors.textFaint,
              ),
            ],
          ),
        ),
      ),
    );
  }
}
