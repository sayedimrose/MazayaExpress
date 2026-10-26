/// Model for the in-app announcement / promotion popup shown on app open.
class Announcement {
  const Announcement({
    required this.id,
    required this.title,
    required this.body,
    required this.displayMode,
    this.type = 'post',
    this.image,
    this.actionLabel,
    this.actionUrl,
  });

  final int id;
  final String title;
  final String body;

  /// 'ad' — full image banner with a close button; 'post' — a card modal.
  final String type;

  /// 'once' — show once then skip; 'every_time' — always show.
  final String displayMode;

  final String? image;
  final String? actionLabel;
  final String? actionUrl;

  bool get showEveryTime => displayMode == 'every_time';
  bool get isAd => type == 'ad';

  factory Announcement.fromJson(Map<String, dynamic> json) => Announcement(
        id: (json['id'] as num?)?.toInt() ?? 0,
        title: json['title'] as String? ?? '',
        body: json['body'] as String? ?? '',
        type: json['type'] as String? ?? 'post',
        displayMode: json['display_mode'] as String? ?? 'once',
        image: json['image'] as String?,
        actionLabel: json['action_label'] as String?,
        actionUrl: json['action_url'] as String?,
      );
}
