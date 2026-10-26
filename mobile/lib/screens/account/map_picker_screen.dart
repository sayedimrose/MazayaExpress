import 'package:flutter/material.dart';
import 'package:flutter_map/flutter_map.dart';
import 'package:latlong2/latlong.dart';

import '../../core/app_colors.dart';
import '../../core/app_strings.dart';
import '../../core/location_service.dart';

/// Map picker — tap to drop a pin; the address is reverse-geocoded.
/// Pops `{'latitude': double, 'longitude': double, 'address': String}`.
class MapPickerScreen extends StatefulWidget {
  const MapPickerScreen({super.key, this.initialLat, this.initialLng});

  final double? initialLat;
  final double? initialLng;

  @override
  State<MapPickerScreen> createState() => _MapPickerScreenState();
}

class _MapPickerScreenState extends State<MapPickerScreen> {
  static const double _defaultLat = 24.7136;
  static const double _defaultLng = 46.6753;

  LatLng? _center;
  LatLng? _pin;
  bool _busy = true;
  String _address = '';

  @override
  void initState() {
    super.initState();
    _init();
  }

  Future<void> _init() async {
    LatLng start = LatLng(
      widget.initialLat ?? _defaultLat,
      widget.initialLng ?? _defaultLng,
    );
    if (widget.initialLat == null || widget.initialLng == null) {
      final loc = await LocationService.detect();
      final lat = loc?['latitude'];
      final lng = loc?['longitude'];
      if (lat is double && lng is double) {
        start = LatLng(lat, lng);
      }
    }
    if (!mounted) return;
    setState(() {
      _center = start;
      _pin = start;
      _busy = false;
    });
    _resolve(start);
  }

  Map<String, dynamic> _details = const {};

  Future<void> _resolve(LatLng point) async {
    final details =
        await LocationService.reverseGeocodeDetails(point.latitude, point.longitude);
    if (!mounted) return;
    setState(() {
      _details = details;
      _address = (details['full'] as String?) ?? '';
    });
  }

  Future<void> _useCurrent() async {
    final loc = await LocationService.detect();
    final lat = loc?['latitude'];
    final lng = loc?['longitude'];
    if (lat is double && lng is double) {
      final point = LatLng(lat, lng);
      setState(() {
        _center = point;
        _pin = point;
      });
      _resolve(point);
    }
  }

  void _confirm() {
    final pin = _pin;
    if (pin == null) return;
    Navigator.of(context).pop({
      'latitude': pin.latitude,
      'longitude': pin.longitude,
      'full': _details['full'] ?? _address,
      'line1': _details['line1'] ?? '',
      'city': _details['city'] ?? '',
      'state': _details['state'] ?? '',
      'postal_code': _details['postal_code'] ?? '',
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.scaffold,
      appBar: AppBar(title: Text(context.tr('map_select_location'))),
      body: _busy
          ? const Center(child: CircularProgressIndicator())
          : Column(
              children: [
                Expanded(
                  child: FlutterMap(
                    options: MapOptions(
                      initialCenter: _center!,
                      initialZoom: 16,
                      onTap: (tapPosition, point) {
                        setState(() => _pin = point);
                        _resolve(point);
                      },
                    ),
                    children: [
                      TileLayer(
                        urlTemplate:
                            'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                        userAgentPackageName: 'com.mazaya.express',
                      ),
                      MarkerLayer(
                        markers: [
                          if (_pin != null)
                            Marker(
                              point: _pin!,
                              width: 42,
                              height: 42,
                              child: const Icon(
                                Icons.location_pin,
                                color: AppColors.accent,
                                size: 42,
                              ),
                            ),
                        ],
                      ),
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.fromLTRB(16, 12, 16, 14),
                  decoration: const BoxDecoration(
                    color: AppColors.surface,
                    border: Border(top: BorderSide(color: AppColors.border)),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        _address.isEmpty
                            ? context.tr('map_tap_to_pick')
                            : _address,
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                        style: const TextStyle(
                          fontSize: 13,
                          height: 1.4,
                          color: AppColors.textBody,
                        ),
                      ),
                      const SizedBox(height: 10),
                      Row(
                        children: [
                          Expanded(
                            child: OutlinedButton.icon(
                              onPressed: _useCurrent,
                              icon: const Icon(Icons.my_location_rounded, size: 18),
                              label: Text(context.tr('map_use_current')),
                              style: OutlinedButton.styleFrom(
                                foregroundColor: AppColors.brand700,
                                side: const BorderSide(color: AppColors.brand700),
                                minimumSize: const Size(0, 46),
                              ),
                            ),
                          ),
                          const SizedBox(width: 10),
                          Expanded(
                            child: FilledButton(
                              onPressed: _confirm,
                              style: FilledButton.styleFrom(
                                backgroundColor: AppColors.brand700,
                                foregroundColor: Colors.white,
                                minimumSize: const Size(0, 46),
                              ),
                              child: Text(context.tr('map_confirm')),
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ],
            ),
    );
  }
}
