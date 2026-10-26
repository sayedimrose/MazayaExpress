import 'dart:async';

import 'package:flutter/material.dart';
import 'package:mobile_scanner/mobile_scanner.dart';

import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_strings.dart';
import '../product/product_screen.dart';

/// Floating "Scan Item" entry point.
///
/// Tapping the floating button offers two ways to identify a product — typing
/// the barcode / item code, or scanning it with the camera — and then opens the
/// product page of whatever was found.
Future<void> openScanItem(BuildContext context) async {
  final choice = await showModalBottomSheet<String>(
    context: context,
    backgroundColor: Colors.transparent,
    builder: (_) => const _ScanOptionsSheet(),
  );

  if (choice == null || !context.mounted) return;

  String? code;
  if (choice == 'manual') {
    code = await showDialog<String>(
      context: context,
      builder: (_) => const _BarcodeEntryDialog(),
    );
  } else if (choice == 'camera') {
    code = await Navigator.of(context).push<String>(
      MaterialPageRoute<String>(builder: (_) => const CameraScanScreen()),
    );
  }

  final value = (code ?? '').trim();
  if (value.isEmpty || !context.mounted) return;

  await _openScannedProduct(context, value);
}

Future<void> _openScannedProduct(BuildContext context, String code) async {
  try {
    final product = await ApiClient.lookupProduct(code);
    if (!context.mounted) return;
    if (product == null) {
      _toast(context, context.tr('scan_not_found'));
      return;
    }
    Navigator.of(context).push(
      MaterialPageRoute<void>(builder: (_) => ProductScreen(product: product)),
    );
  } catch (_) {
    if (!context.mounted) return;
    _toast(context, context.tr('error_network'));
  }
}

void _toast(BuildContext context, String message) {
  ScaffoldMessenger.of(context)
    ..hideCurrentSnackBar()
    ..showSnackBar(
      SnackBar(
        content: Text(message),
        duration: const Duration(milliseconds: 1600),
      ),
    );
}

/// Bottom sheet offering the two scanning options.
class _ScanOptionsSheet extends StatelessWidget {
  const _ScanOptionsSheet();

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: const BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.vertical(top: Radius.circular(18)),
      ),
      padding: const EdgeInsets.fromLTRB(18, 12, 18, 22),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Center(
            child: Container(
              width: 42,
              height: 4,
              decoration: BoxDecoration(
                color: AppColors.border,
                borderRadius: BorderRadius.circular(20),
              ),
            ),
          ),
          const SizedBox(height: 16),
          Text(
            context.tr('scan_item'),
            style: const TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.w800,
              color: AppColors.textPrimary,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            context.tr('scan_subtitle'),
            style: const TextStyle(fontSize: 12.5, color: AppColors.textMuted),
          ),
          const SizedBox(height: 16),
          _ScanOptionTile(
            icon: Icons.keyboard_alt_outlined,
            label: context.tr('scan_enter_barcode'),
            onTap: () => Navigator.of(context).pop('manual'),
          ),
          const SizedBox(height: 10),
          _ScanOptionTile(
            icon: Icons.qr_code_scanner_rounded,
            label: context.tr('scan_use_camera'),
            onTap: () => Navigator.of(context).pop('camera'),
          ),
        ],
      ),
    );
  }
}

class _ScanOptionTile extends StatelessWidget {
  const _ScanOptionTile({
    required this.icon,
    required this.label,
    required this.onTap,
  });

  final IconData icon;
  final String label;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return Material(
      color: AppColors.background,
      borderRadius: BorderRadius.circular(12),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(12),
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: AppColors.border),
          ),
          child: Row(
            children: [
              Container(
                width: 38,
                height: 38,
                decoration: const BoxDecoration(
                  color: AppColors.brand50,
                  shape: BoxShape.circle,
                ),
                child: Icon(icon, size: 20, color: AppColors.brand700),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Text(
                  label,
                  style: const TextStyle(
                    fontSize: 13.5,
                    fontWeight: FontWeight.w700,
                    color: AppColors.textPrimary,
                  ),
                ),
              ),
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


/// Manual barcode / item-code entry dialog.
class _BarcodeEntryDialog extends StatefulWidget {
  const _BarcodeEntryDialog();

  @override
  State<_BarcodeEntryDialog> createState() => _BarcodeEntryDialogState();
}

class _BarcodeEntryDialogState extends State<_BarcodeEntryDialog> {
  final TextEditingController _code = TextEditingController();

  @override
  void dispose() {
    _code.dispose();
    super.dispose();
  }

  void _submit() => Navigator.of(context).pop(_code.text.trim());

  @override
  Widget build(BuildContext context) {
    return AlertDialog(
      backgroundColor: AppColors.surface,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
      title: Text(
        context.tr('scan_enter_barcode'),
        style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w800),
      ),
      content: TextField(
        controller: _code,
        autofocus: true,
        textInputAction: TextInputAction.search,
        onSubmitted: (_) => _submit(),
        decoration: InputDecoration(
          hintText: context.tr('scan_barcode_hint'),
          hintStyle: const TextStyle(fontSize: 13, color: AppColors.textFaint),
          prefixIcon: const Icon(
            Icons.qr_code_2_rounded,
            size: 20,
            color: AppColors.textMuted,
          ),
          filled: true,
          fillColor: AppColors.background,
          isDense: true,
          contentPadding:
              const EdgeInsets.symmetric(vertical: 14, horizontal: 12),
          enabledBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: const BorderSide(color: AppColors.border),
          ),
          focusedBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: const BorderSide(color: AppColors.brand700, width: 1.6),
          ),
        ),
      ),
      actions: [
        TextButton(
          onPressed: () => Navigator.of(context).pop(),
          style: TextButton.styleFrom(foregroundColor: AppColors.textMuted),
          child: Text(context.tr('cancel')),
        ),
        FilledButton(
          onPressed: _submit,
          style: FilledButton.styleFrom(
            backgroundColor: AppColors.brand700,
            foregroundColor: Colors.white,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(10),
            ),
          ),
          child: Text(context.tr('scan_submit')),
        ),
      ],
    );
  }
}


/// Full-screen camera scanner — pops with the first barcode it reads.
class CameraScanScreen extends StatefulWidget {
  const CameraScanScreen({super.key});

  @override
  State<CameraScanScreen> createState() => _CameraScanScreenState();
}

class _CameraScanScreenState extends State<CameraScanScreen> {
  final MobileScannerController _controller = MobileScannerController();
  StreamSubscription<BarcodeCapture>? _subscription;
  bool _handled = false;

  @override
  void initState() {
    super.initState();
    _subscription = _controller.barcodes.listen(_onBarcode);
  }

  @override
  void dispose() {
    _subscription?.cancel();
    _controller.dispose();
    super.dispose();
  }

  void _onBarcode(BarcodeCapture capture) {
    if (_handled) return;
    String value = '';
    for (final barcode in capture.barcodes) {
      final raw = (barcode.rawValue ?? barcode.displayValue ?? '').trim();
      if (raw.isNotEmpty) {
        value = raw;
        break;
      }
    }
    if (value.isEmpty) return;
    _handled = true;
    Navigator.of(context).pop(value);
  }

  Future<void> _enterManually() async {
    final code = await showDialog<String>(
      context: context,
      builder: (_) => const _BarcodeEntryDialog(),
    );
    final value = (code ?? '').trim();
    if (value.isEmpty || !mounted) return;
    Navigator.of(context).pop(value);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.black,
      appBar: AppBar(
        backgroundColor: Colors.black,
        foregroundColor: Colors.white,
        elevation: 0,
        title: Text(context.tr('scan_item')),
      ),
      body: Stack(
        children: [
          MobileScanner(controller: _controller),
          Positioned(
            left: 0,
            right: 0,
            bottom: 26,
            child: Column(
              children: [
                Container(
                  margin: const EdgeInsets.symmetric(horizontal: 40),
                  padding:
                      const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
                  decoration: BoxDecoration(
                    color: Colors.black.withValues(alpha: 0.55),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    context.tr('scan_camera_hint'),
                    textAlign: TextAlign.center,
                    style: const TextStyle(color: Colors.white, fontSize: 13),
                  ),
                ),
                const SizedBox(height: 14),
                TextButton.icon(
                  onPressed: _enterManually,
                  style: TextButton.styleFrom(foregroundColor: Colors.white),
                  icon: const Icon(Icons.keyboard_alt_outlined, size: 18),
                  label: Text(context.tr('scan_enter_barcode')),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

