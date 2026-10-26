import 'package:flutter/material.dart';

import '../core/api_client.dart';
import '../core/app_colors.dart';
import '../core/app_strings.dart';
import '../core/address_store.dart';
import '../core/auth_session.dart';
import '../core/location_service.dart';
import '../models/account_models.dart';
import '../screens/account/address_form_screen.dart';
import '../screens/auth/login_screen.dart';

/// Home delivery bar â€” shows the signed-in user's default address and lets
/// them pick / add one. Falls back to a sign-in prompt for guests.
class DeliveryAddressBar extends StatefulWidget {
  const DeliveryAddressBar({super.key});

  @override
  State<DeliveryAddressBar> createState() => _DeliveryAddressBarState();
}

class _DeliveryAddressBarState extends State<DeliveryAddressBar> {
  AddressItem? _address;
  bool _loading = false;

  @override
  void initState() {
    super.initState();
    AuthSession.revision.addListener(_onAuthChanged);
    LocationService.current.addListener(_onLocationChanged);
    AddressStore.revision.addListener(_onAddressChanged);
    _load();
  }

  @override
  void dispose() {
    AuthSession.revision.removeListener(_onAuthChanged);
    LocationService.current.removeListener(_onLocationChanged);
    AddressStore.revision.removeListener(_onAddressChanged);
    super.dispose();
  }

  void _onAuthChanged() {
    if (!mounted) return;
    _address = null;
    _load();
  }

  void _onAddressChanged() {
    if (!mounted) return;
    _load();
  }

  void _onLocationChanged() {
    if (!mounted) return;
    setState(() {});
  }

  Future<void> _load() async {
    if (!AuthSession.isLoggedIn) {
      setState(() {
        _address = null;
        _loading = false;
      });
      return;
    }
    setState(() => _loading = true);
    try {
      final json = await ApiClient.fetchDefaultAddress();
      if (!mounted) return;
      setState(() {
        _address = json == null ? null : AddressItem.fromJson(json);
        _loading = false;
      });
    } catch (_) {
      if (!mounted) return;
      setState(() => _loading = false);
    }
  }

  Future<void> _onTap() async {
    if (!AuthSession.isLoggedIn) {
      await Navigator.of(context).push(
        MaterialPageRoute<void>(builder: (_) => const LoginScreen()),
      );
      await _load();
      return;
    }
    await _openPicker();
  }

  Future<void> _openPicker() async {
    List<AddressItem> addresses;
    try {
      final rows = await ApiClient.fetchAddresses();
      addresses = rows.map(AddressItem.fromJson).toList();
    } catch (_) {
      if (!mounted) return;
      _snack(context.tr('error_network'));
      return;
    }
    if (!mounted) return;

    final selected = await showModalBottomSheet<Object>(
      context: context,
      backgroundColor: AppColors.surface,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(18)),
      ),
      builder: (_) => _AddressPickerSheet(addresses: addresses),
    );

    if (selected == null || !mounted) return;
    if (selected is AddressItem) {
      try {
        await ApiClient.setDefaultAddress(selected.id);
      } catch (_) {
        if (!mounted) return;
        _snack(context.tr('error_network'));
        return;
      }
      await _load();
      return;
    }
    final created = await Navigator.of(context).push<bool>(
      MaterialPageRoute<bool>(builder: (_) => const AddressFormScreen()),
    );
    if (created == true) await _load();
  }

  void _snack(String message) {}

  @override
  Widget build(BuildContext context) {
    final String value;
    final locAddr = LocationService.current.value?['address'];
    if (_address != null) {
      value = _address!.full;
    } else if (locAddr is String && locAddr.isNotEmpty) {
      value = locAddr;
    } else if (!AuthSession.isLoggedIn) {
      value = context.tr('sign_in');
    } else if (_loading) {
      value = context.tr('loading');
    } else {
      value = context.tr('no_address_set');
    }

    return InkWell(
      onTap: _onTap,
      borderRadius: BorderRadius.circular(12),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 9),
        decoration: BoxDecoration(
          color: AppColors.surface,
          borderRadius: BorderRadius.circular(12),
          border: Border.all(color: AppColors.border),
        ),
        child: Row(
          children: [
            const Icon(
              Icons.location_on_outlined,
              size: 19,
              color: AppColors.accent,
            ),
            const SizedBox(width: 8),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    context.tr('address_deliver_to'),
                    style: const TextStyle(
                      fontSize: 10,
                      fontWeight: FontWeight.w700,
                      letterSpacing: 0.4,
                      color: AppColors.textFaint,
                    ),
                  ),
                  const SizedBox(height: 1),
                  Text(
                    value,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                      fontSize: 12.5,
                      fontWeight: FontWeight.w700,
                      color: AppColors.textPrimary,
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(width: 8),
            Text(
              context.tr('address_change'),
              style: const TextStyle(
                fontSize: 11.5,
                fontWeight: FontWeight.w700,
                color: AppColors.brand700,
              ),
            ),
            const Icon(
              Icons.keyboard_arrow_down_rounded,
              size: 17,
              color: AppColors.brand700,
            ),
          ],
        ),
      ),
    );
  }
}

/// Bottom sheet listing saved addresses; pops the chosen [AddressItem],
/// the string `'add'`, or `null` when dismissed.
class _AddressPickerSheet extends StatelessWidget {
  const _AddressPickerSheet({required this.addresses});

  final List<AddressItem> addresses;

  static const String addValue = 'add';

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          const SizedBox(height: 14),
          Text(
            context.tr('select_address'),
            style: const TextStyle(
              fontSize: 15,
              fontWeight: FontWeight.w800,
              color: AppColors.textPrimary,
            ),
          ),
          const SizedBox(height: 8),
          if (addresses.isEmpty)
            Padding(
              padding: const EdgeInsets.symmetric(vertical: 18),
              child: Text(
                context.tr('addresses_empty'),
                style: const TextStyle(
                  fontSize: 13,
                  color: AppColors.textMuted,
                ),
              ),
            )
          else
            Flexible(
              child: ListView.builder(
                shrinkWrap: true,
                itemCount: addresses.length,
                itemBuilder: (context, i) {
                  final a = addresses[i];
                  return ListTile(
                    leading: const Icon(
                      Icons.location_on_outlined,
                      color: AppColors.accent,
                    ),
                    title: Text(
                      a.label,
                      style: const TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
                    subtitle: Text(
                      a.full,
                      style: const TextStyle(fontSize: 12),
                    ),
                    trailing: a.isDefault
                        ? const Icon(
                            Icons.check_circle_rounded,
                            color: AppColors.success,
                          )
                        : null,
                    onTap: () => Navigator.of(context).pop(a),
                  );
                },
              ),
            ),
          const Divider(height: 1),
          ListTile(
            leading: const Icon(Icons.add_rounded, color: AppColors.brand700),
            title: Text(
              context.tr('checkout_add_address'),
              style: const TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w700,
                color: AppColors.brand700,
              ),
            ),
            onTap: () => Navigator.of(context).pop(addValue),
          ),
        ],
      ),
    );
  }
}
