import 'package:flutter/material.dart';

import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_strings.dart';
import '../../core/address_store.dart';
import '../../models/account_models.dart';
import 'map_picker_screen.dart';

/// Add / edit the delivery address — mirrors the website address modal.
class AddressFormScreen extends StatefulWidget {
  const AddressFormScreen({super.key, this.initialAddress});

  final AddressItem? initialAddress;

  @override
  State<AddressFormScreen> createState() => _AddressFormScreenState();
}

class _AddressFormScreenState extends State<AddressFormScreen> {
  static const List<String> _labels = ['Home', 'Work', 'Office', 'Other'];

  late String _label;
  late final TextEditingController _houseApt;
  late final TextEditingController _roomOffice;
  late final TextEditingController _landmark;

  double? _latitude;
  double? _longitude;
  String _detected = '';
  String _line1 = '';
  String _city = '';
  String _state = '';
  String _postal = '';

  bool _isDefault = false;
  bool _saving = false;

  bool get _isEdit => widget.initialAddress != null;

  @override
  void initState() {
    super.initState();
    final a = widget.initialAddress;
    _label = a?.label ?? 'Home';
    _houseApt = TextEditingController(text: a?.houseApt ?? '');
    _roomOffice = TextEditingController(text: a?.roomOffice ?? '');
    _landmark = TextEditingController(text: a?.landmark ?? '');
    _line1 = a?.line1 ?? '';
    _city = a?.city ?? '';
    _state = a?.state ?? '';
    _postal = a?.postalCode ?? '';
    _latitude = a?.latitude;
    _longitude = a?.longitude;
    _detected = a?.full ?? '';
    _isDefault = a?.isDefault ?? false;
  }

  @override
  void dispose() {
    _houseApt.dispose();
    _roomOffice.dispose();
    _landmark.dispose();
    super.dispose();
  }

  bool get _geoReady => _line1.trim().isNotEmpty && _city.trim().isNotEmpty;

  Future<void> _openMap() async {
    final picked = await Navigator.of(context).push<Map<String, dynamic>>(
      MaterialPageRoute<Map<String, dynamic>>(
        builder: (_) => MapPickerScreen(
          initialLat: _latitude,
          initialLng: _longitude,
        ),
      ),
    );
    if (picked == null || !mounted) return;
    setState(() {
      _latitude = (picked['latitude'] as num?)?.toDouble();
      _longitude = (picked['longitude'] as num?)?.toDouble();
      _detected = (picked['full'] as String?) ?? '';
      _line1 = (picked['line1'] as String?) ?? _line1;
      _city = (picked['city'] as String?) ?? _city;
      _state = (picked['state'] as String?) ?? _state;
      _postal = (picked['postal_code'] as String?) ?? _postal;
    });
  }

  Future<void> _save() async {
    if (!_geoReady) {
      _toast(context.tr('address_required'));
      return;
    }
    setState(() => _saving = true);
    final body = <String, dynamic>{
      'label': _label,
      'type': 'both',
      'address_line1': _line1.trim(),
      'city': _city.trim(),
      'state': _state.trim().isEmpty ? null : _state.trim(),
      'postal_code': _postal.trim().isEmpty ? null : _postal.trim(),
      'country': 'Saudi Arabia',
      if (_latitude != null) 'latitude': _latitude,
      if (_longitude != null) 'longitude': _longitude,
      'is_default': _isDefault,
      'house_apt': _houseApt.text.trim().isEmpty ? null : _houseApt.text.trim(),
      'room_office':
          _roomOffice.text.trim().isEmpty ? null : _roomOffice.text.trim(),
      'landmark': _landmark.text.trim().isEmpty ? null : _landmark.text.trim(),
    };
    try {
      if (_isEdit) {
        await ApiClient.updateAddress(widget.initialAddress!.id, body);
      } else {
        await ApiClient.addAddress(body);
      }
      AddressStore.bump();
      if (!mounted) return;
      Navigator.of(context).pop(true);
    } catch (_) {
      if (!mounted) return;
      setState(() => _saving = false);
      _toast(context.tr('error_network'));
    }
  }

  void _toast(String message) {
    ScaffoldMessenger.of(context)
      ..hideCurrentSnackBar()
      ..showSnackBar(
        SnackBar(
          content: Text(message),
          duration: const Duration(milliseconds: 1400),
        ),
      );
  }

  String _labelKey(String label) => switch (label) {
        'Work' => 'address_work',
        'Office' => 'address_office',
        'Other' => 'address_other',
        _ => 'address_home',
      };

  @override
  Widget build(BuildContext context) {
    final isEdit = _isEdit;
    return Scaffold(
      backgroundColor: AppColors.scaffold,
      appBar: AppBar(
        title: Text(context.tr(isEdit ? 'edit' : 'checkout_add_address')),
      ),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          _labelField(context),
          const SizedBox(height: 14),
          _mapSection(context),
          const SizedBox(height: 14),
          _OptionalField(
            controller: _houseApt,
            labelKey: 'house_apt',
            icon: Icons.apartment_rounded,
          ),
          const SizedBox(height: 12),
          _OptionalField(
            controller: _roomOffice,
            labelKey: 'room_office',
            icon: Icons.meeting_room_outlined,
          ),
          const SizedBox(height: 12),
          _OptionalField(
            controller: _landmark,
            labelKey: 'landmark',
            icon: Icons.place_outlined,
          ),
          const SizedBox(height: 12),
          SwitchListTile(
            value: _isDefault,
            onChanged: (v) => setState(() => _isDefault = v),
            title: Text(
              context.tr('set_default'),
              style: const TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w600,
                color: AppColors.textPrimary,
              ),
            ),
            contentPadding: EdgeInsets.zero,
            activeThumbColor: AppColors.brand700,
          ),
          const SizedBox(height: 16),
          SizedBox(
            height: 50,
            child: FilledButton(
              onPressed: _saving ? null : _save,
              style: FilledButton.styleFrom(
                backgroundColor: AppColors.brand700,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(10),
                ),
              ),
              child: _saving
                  ? const SizedBox(
                      width: 20,
                      height: 20,
                      child: CircularProgressIndicator(
                        strokeWidth: 2,
                        color: Colors.white,
                      ),
                    )
                  : Text(
                      context.tr('save'),
                      style: const TextStyle(
                        fontSize: 14.5,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _labelField(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          context.tr('address_label'),
          style: const TextStyle(
            fontSize: 12.5,
            fontWeight: FontWeight.w600,
            color: AppColors.textMuted,
          ),
        ),
        const SizedBox(height: 8),
        Container(
          padding: const EdgeInsets.symmetric(horizontal: 14),
          decoration: BoxDecoration(
            color: AppColors.surface,
            borderRadius: BorderRadius.circular(10),
            border: Border.all(color: AppColors.border),
          ),
          child: DropdownButton<String>(
            value: _label,
            isExpanded: true,
            underline: const SizedBox.shrink(),
            borderRadius: BorderRadius.circular(10),
            items: [
              for (final l in _labels)
                DropdownMenuItem(
                  value: l,
                  child: Text(context.tr(_labelKey(l))),
                ),
            ],
            onChanged: (v) => setState(() => _label = v ?? 'Home'),
          ),
        ),
      ],
    );
  }

  Widget _mapSection(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          context.tr('map_detected_address'),
          style: const TextStyle(
            fontSize: 12.5,
            fontWeight: FontWeight.w600,
            color: AppColors.textMuted,
          ),
        ),
        const SizedBox(height: 8),
        InkWell(
          onTap: _openMap,
          borderRadius: BorderRadius.circular(10),
          child: Container(
            width: double.infinity,
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 14),
            decoration: BoxDecoration(
              color: AppColors.surface,
              borderRadius: BorderRadius.circular(10),
              border: Border.all(color: AppColors.border),
            ),
            child: Row(
              children: [
                const Icon(Icons.map_outlined, color: AppColors.brand700),
                const SizedBox(width: 10),
                Expanded(
                  child: Text(
                    _detected.isEmpty
                        ? context.tr('map_select_location')
                        : _detected,
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                    style: TextStyle(
                      fontSize: 13,
                      height: 1.4,
                      color: _detected.isEmpty
                          ? AppColors.textMuted
                          : AppColors.textBody,
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                const Icon(
                  Icons.chevron_right_rounded,
                  color: AppColors.textFaint,
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }
}

class _OptionalField extends StatelessWidget {
  const _OptionalField({
    required this.controller,
    required this.labelKey,
    required this.icon,
  });

  final TextEditingController controller;
  final String labelKey;
  final IconData icon;

  @override
  Widget build(BuildContext context) {
    return TextField(
      controller: controller,
      decoration: InputDecoration(
        labelText: context.tr(labelKey),
        prefixIcon: Icon(icon, size: 19),
        filled: true,
        fillColor: AppColors.surface,
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
          borderSide: const BorderSide(color: AppColors.border),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
          borderSide: const BorderSide(color: AppColors.border),
        ),
      ),
    );
  }
}
