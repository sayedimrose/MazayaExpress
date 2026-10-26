/// One row of the customer's in-app notification feed (top-bar bell), served by
/// `GET /api/mobile/notifications`. No Firebase / push credentials needed.
class AppNotification {
  const AppNotification({
    required this.id,
    required this.type,
    required this.title,
    required this.message,
    required this.createdAt,
    required this.read,
    this.orderNumber,
    this.status,
    this.statusCode,
  });

  final int id;
  final String type;
  final String title;
  final String message;
  final DateTime? createdAt;
  final bool read;
  final String? orderNumber;
  final String? status;

  /// Machine status code (`confirmed`, `out_for_delivery`, …) used to render the
  /// update in the customer's own language instead of the stored English text.
  final String? statusCode;

  /// Order updates can send the customer straight to My Orders.
  bool get isOrderUpdate => type.startsWith('order');

  AppNotification copyWith({bool? read}) => AppNotification(
        id: id,
        type: type,
        title: title,
        message: message,
        createdAt: createdAt,
        read: read ?? this.read,
        orderNumber: orderNumber,
        status: status,
        statusCode: statusCode,
      );

  factory AppNotification.fromJson(Map<String, dynamic> json) {
    return AppNotification(
      id: (json['id'] as num?)?.toInt() ?? 0,
      type: json['type'] as String? ?? '',
      title: json['title'] as String? ?? '',
      message: json['message'] as String? ?? '',
      createdAt:
          DateTime.tryParse(json['created_at'] as String? ?? '')?.toLocal(),
      read: json['read'] == true,
      orderNumber: json['order_number'] as String?,
      status: json['status'] as String?,
      statusCode: json['status_code'] as String?,
    );
  }
}
