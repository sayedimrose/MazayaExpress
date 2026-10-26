import 'package:flutter/material.dart';

import '../core/app_colors.dart';
import '../core/app_strings.dart';

/// Rounded search field shown at the top of the Shop screen (UI only).
class AppSearchBar extends StatelessWidget {
  const AppSearchBar({
    super.key,
    this.controller,
    this.onTap,
    this.onSubmitted,
    this.readOnly = false,
  });

  final TextEditingController? controller;
  final VoidCallback? onTap;
  final ValueChanged<String>? onSubmitted;
  final bool readOnly;

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: AppColors.border),
      ),
      child: TextField(
        controller: controller,
        readOnly: readOnly,
        onTap: onTap,
        onSubmitted: onSubmitted,
        textInputAction: TextInputAction.search,
        style: const TextStyle(fontSize: 14, color: AppColors.textPrimary),
        decoration: InputDecoration(
          hintText: context.tr('search_hint'),
          hintStyle: const TextStyle(
            fontSize: 13.5,
            color: AppColors.textFaint,
          ),
          prefixIcon: const Icon(
            Icons.search_rounded,
            color: AppColors.textMuted,
            size: 21,
          ),
          suffixIcon: const Icon(
            Icons.tune_rounded,
            color: AppColors.brand700,
            size: 19,
          ),
          border: InputBorder.none,
          isDense: true,
          contentPadding: const EdgeInsets.symmetric(vertical: 14),
        ),
      ),
    );
  }
}
