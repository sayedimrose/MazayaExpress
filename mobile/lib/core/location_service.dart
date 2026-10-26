import 'dart:convert';

import 'package:flutter/foundation.dart';
import 'package:geolocator/geolocator.dart';
import 'package:http/http.dart' as http;

/// Location helpers — current position + free reverse geocoding (OSM Nominatim).
class LocationService {
  LocationService._();

  /// Last detected location {latitude, longitude, address}.
  static final ValueNotifier<Map<String, dynamic>?> current = ValueNotifier(null);

  /// Request permission and detect the device position, reverse-geocoded to a
  /// human-readable address. Returns null when unavailable/denied.
  static Future<Map<String, dynamic>?> detect() async {
    try {
      var permission = await Geolocator.checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await Geolocator.requestPermission();
      }
      if (permission == LocationPermission.denied ||
          permission == LocationPermission.deniedForever) {
        return null;
      }
      final enabled = await Geolocator.isLocationServiceEnabled();
      if (!enabled) return null;

      final position = await Geolocator.getCurrentPosition(
        locationSettings: const LocationSettings(accuracy: LocationAccuracy.high),
      );
      final address = await reverseGeocode(position.latitude, position.longitude);
      final result = <String, dynamic>{
        'latitude': position.latitude,
        'longitude': position.longitude,
        'address': address,
      };
      current.value = result;
      return result;
    } catch (_) {
      return null;
    }
  }

  /// Reverse-geocode coordinates to a street address (OpenStreetMap Nominatim).
  static Future<String> reverseGeocode(double lat, double lng) async {
    final d = await reverseGeocodeDetails(lat, lng);
    final full = d['full'] as String? ?? '';
    return full.isNotEmpty ? full : (d['line1'] as String? ?? '');
  }

  /// Structured reverse geocode mirroring the web address modal: returns
  /// `{full, line1, city, state, postal_code}` parsed from Nominatim.
  static Future<Map<String, dynamic>> reverseGeocodeDetails(
    double lat,
    double lng,
  ) async {
    final empty = <String, dynamic>{
      'full': '',
      'line1': '',
      'city': '',
      'state': '',
      'postal_code': '',
    };
    try {
      final uri = Uri.parse(
        'https://nominatim.openstreetmap.org/reverse?lat=$lat&lon=$lng&format=json&addressdetails=1&accept-language=en',
      );
      final res = await http.get(uri, headers: {
        'User-Agent': 'HyperMazayaMobile/1.0',
        'Accept': 'application/json',
      });
      if (res.statusCode != 200) return empty;
      final data = jsonDecode(res.body) as Map<String, dynamic>;
      final display = data['display_name'] as String? ?? '';
      final address = (data['address'] as Map?)?.cast<String, dynamic>() ??
          const <String, dynamic>{};
      final parts =
          display.split(',').map((s) => s.trim()).where((s) => s.isNotEmpty).toList();

      var line1 = (address['road'] as String?) ?? (parts.isNotEmpty ? parts[0] : '');
      final house = address['house_number'] as String?;
      if (house != null && house.isNotEmpty) line1 = '$house $line1';

      final city = (address['city'] ??
              address['town'] ??
              address['village'] ??
              address['county'] ??
              (parts.length > 1 ? parts[1] : '')) as String? ??
          '';

      final state =
          (address['state'] ?? (parts.length > 2 ? parts[2] : '')) as String? ??
              '';
      final postal = (address['postcode'] as String?) ?? '';

      final full = parts.length >= 4
          ? parts.sublist(0, 4).join(', ')
          : (display.isNotEmpty ? display : [line1, city, state].where((e) => e.isNotEmpty).join(', '));

      return <String, dynamic>{
        'full': full.trim(),
        'line1': line1.trim(),
        'city': city.trim(),
        'state': state.trim(),
        'postal_code': postal.trim(),
      };
    } catch (_) {
      return empty;
    }
  }
}
