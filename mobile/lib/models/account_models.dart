/// Lightweight models for the My Account screens (orders / addresses /
/// payment methods) — all fed by the Laravel mobile API.
class OrderSummary {
  const OrderSummary({
    required this.id,
    required this.number,
    required this.status,
    required this.statusLabel,
    required this.total,
    required this.date,
    required this.deliveryType,
    required this.paymentMethod,
    required this.itemsCount,
  });

  final int id;
  final String number;
  final String status;
  final String statusLabel;
  final double total;
  final DateTime? date;
  final String deliveryType;
  final String paymentMethod;
  final int itemsCount;

  bool get isDelivered => status.toLowerCase() == 'delivered';

  factory OrderSummary.fromJson(Map<String, dynamic> json) {
    return OrderSummary(
      id: (json['id'] as num?)?.toInt() ?? 0,
      number: json['order_number'] as String? ?? '',
      status: json['status'] as String? ?? '',
      statusLabel: (json['status_label'] as String?)?.isNotEmpty == true
          ? json['status_label'] as String
          : (json['status'] as String? ?? ''),
      total: (json['total'] as num?)?.toDouble() ?? 0,
      date: DateTime.tryParse(json['created_at'] as String? ?? '')?.toLocal(),
      deliveryType: json['delivery_type'] as String? ?? 'delivery',
      paymentMethod: json['payment_method'] as String? ?? 'cod',
      itemsCount: (json['items_count'] as num?)?.toInt() ?? 0,
    );
  }
}

class AddressItem {
  const AddressItem({
    required this.id,
    required this.label,
    required this.line1,
    required this.city,
    required this.full,
    required this.isDefault,
    this.latitude,
    this.longitude,
    this.line2,
    this.state,
    this.postalCode,
    this.houseApt,
    this.roomOffice,
    this.landmark,
  });

  final int id;
  final String label;
  final String line1;
  final String city;
  final String full;
  final bool isDefault;
  final double? latitude;
  final double? longitude;
  final String? line2;
  final String? state;
  final String? postalCode;
  final String? houseApt;
  final String? roomOffice;
  final String? landmark;

  factory AddressItem.fromJson(Map<String, dynamic> json) {
    final line1 = json['line1'] as String? ?? '';
    final city = json['city'] as String? ?? '';
    return AddressItem(
      id: (json['id'] as num?)?.toInt() ?? 0,
      label: (json['label'] as String?)?.isNotEmpty == true
          ? json['label'] as String
          : 'Home',
      line1: line1,
      city: city,
      full: (json['full'] as String?)?.isNotEmpty == true
          ? json['full'] as String
          : [line1, city].where((e) => e.isNotEmpty).join(', '),
      isDefault: json['is_default'] == true,
      latitude: (json['latitude'] as num?)?.toDouble(),
      longitude: (json['longitude'] as num?)?.toDouble(),
      line2: json['line2'] as String?,
      state: json['state'] as String?,
      postalCode: json['postal_code'] as String?,
      houseApt: json['house_apt'] as String?,
      roomOffice: json['room_office'] as String?,
      landmark: json['landmark'] as String?,
    );
  }
}

class PaymentMethodItem {
  const PaymentMethodItem({
    required this.id,
    required this.brand,
    required this.masked,
    required this.expiry,
    required this.isDefault,
  });

  final int id;
  final String brand;
  final String masked;
  final String expiry;
  final bool isDefault;

  factory PaymentMethodItem.fromJson(Map<String, dynamic> json) {
    return PaymentMethodItem(
      id: (json['id'] as num?)?.toInt() ?? 0,
      brand: (json['brand'] as String?) ?? '',
      masked: (json['masked'] as String?) ?? '•••• ••••',
      expiry: (json['expiry'] as String?) ?? '',
      isDefault: json['is_default'] == true,
    );
  }
}