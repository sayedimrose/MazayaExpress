import 'dart:async';

import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:url_launcher/url_launcher.dart';

import '../core/api_client.dart';
import '../core/app_colors.dart';
import '../core/app_strings.dart';
import '../models/announcement_models.dart';

/// Resolves an announcement action URL (absolute or site-relative) and opens it
/// in the device browser. Relative paths are resolved against the live site.
Future<void> _openActionUrl(String? url) async {
  if (url == null || url.isEmpty) return;

  var target = url.trim();
  if (!target.contains('://')) {
    target = target.startsWith('www.')
        ? 'https://$target'
        : '${ApiClient.baseUrl}${target.startsWith('/') ? '' : '/'}$target';
  }

  final uri = Uri.tryParse(target);
  if (uri == null) return;
  if (uri.scheme != 'http' && uri.scheme != 'https') return;

  try {
    await launchUrl(uri, mode: LaunchMode.externalApplication);
  } catch (_) {
    // Best-effort: never crash the app on an unopenable URL.
  }
}

/// Shows the active launch announcements as dialogs on app open.
///
/// Two visual styles are supported:
///  - `ad`   — a full image with a close (X) button.
///  - `post` — a card with an image (height adapts to the image dimensions),
///             title, body, a Skip link and an optional action button.
///
/// `display_mode == 'once'` announcements are remembered in SharedPreferences
/// so they are skipped on subsequent launches; `'every_time'` ones always show.
class AnnouncementPopup {
  AnnouncementPopup._();

  static const String _kSeenKey = 'seen_announcement_ids';

  /// Shows every active announcement one by one (in the order provided).
  /// `once` announcements are remembered so they are skipped on later launches.
  static Future<void> maybeShow(
    BuildContext context,
    List<Announcement> announcements,
  ) async {
    if (announcements.isEmpty) return;

    final prefs = await SharedPreferences.getInstance();
    final seen = (prefs.getStringList(_kSeenKey) ?? const <String>[]).toSet();

    for (final a in announcements) {
      final idKey = a.id.toString();
      if (!a.showEveryTime && seen.contains(idKey)) continue;

      if (!context.mounted) return;
      await _show(context, a);

      if (!a.showEveryTime) {
        seen.add(idKey);
        await prefs.setStringList(_kSeenKey, seen.toList());
      }
    }
  }

  static Future<void> _show(BuildContext context, Announcement a) async {
    // Preload the image first so the popup only appears once its content is
    // fully loaded (no spinner or blank image flash).
    Size? imageSize;
    final url = a.image;
    if (url != null && url.isNotEmpty) {
      imageSize = await _preloadImage(url);
      if (imageSize == Size.zero) imageSize = null;
    }
    if (!context.mounted) return;

    await showDialog<void>(
      context: context,
      barrierColor: Colors.black87,
      builder: (ctx) => a.isAd
          ? _AdPopup(a: a, imageSize: imageSize)
          : _PostPopup(a: a, imageSize: imageSize),
    );
  }

  /// Resolves [url], waits until its pixels are decoded and cached, and
  /// returns the intrinsic dimensions (or [Size.zero] on error).
  static Future<Size> _preloadImage(String url) {
    final completer = Completer<Size>();
    final provider = NetworkImage(url);
    final stream = provider.resolve(const ImageConfiguration());
    late ImageStreamListener listener;
    listener = ImageStreamListener(
      (ImageInfo info, bool sync) {
        if (!completer.isCompleted) {
          completer.complete(
            Size(info.image.width.toDouble(), info.image.height.toDouble()),
          );
        }
        stream.removeListener(listener);
      },
      onError: (Object e, StackTrace? s) {
        if (!completer.isCompleted) completer.complete(Size.zero);
        stream.removeListener(listener);
      },
    );
    stream.addListener(listener);
    return completer.future;
  }
}

/// Returns the largest size with the same aspect ratio as [intrinsic] that
/// fits within [maxWidth] x [maxHeight].
Size _fitWithin(Size intrinsic, double maxWidth, double maxHeight) {
  if (intrinsic.width <= 0 || intrinsic.height <= 0) {
    return const Size(0, 0);
  }
  final ratio = intrinsic.width / intrinsic.height;
  var w = maxWidth;
  var h = w / ratio;
  if (h > maxHeight) {
    h = maxHeight;
    w = h * ratio;
  }
  return Size(w, h);
}

/// Neutral placeholder shown when an announcement image is missing or fails.
Widget _imageFallback({required double width, required double height}) {
  return Container(
    width: width,
    height: height,
    color: AppColors.brand100,
    alignment: Alignment.center,
    child: const Icon(
      Icons.campaign_rounded,
      size: 40,
      color: AppColors.brand500,
    ),
  );
}

/// Full image with a floating close button (ad banner style). The box
/// shrink-wraps to the image so the close button sits tight on the corner.
class _AdPopup extends StatelessWidget {
  const _AdPopup({required this.a, required this.imageSize});

  final Announcement a;
  final Size? imageSize;

  @override
  Widget build(BuildContext context) {
    final screen = MediaQuery.of(context).size;
    final fitted = imageSize == null
        ? null
        : _fitWithin(imageSize!, screen.width * 0.86, screen.height * 0.72);

    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 24, vertical: 24),
      child: Stack(
        children: [
          if (fitted != null && fitted.width > 0)
            ClipRRect(
              borderRadius: BorderRadius.circular(18),
              child: GestureDetector(
                onTap: (a.actionUrl != null && a.actionUrl!.isNotEmpty)
                    ? () {
                        Navigator.of(context).pop();
                        _openActionUrl(a.actionUrl);
                      }
                    : null,
                child: Image.network(
                  a.image!,
                  width: fitted.width,
                  height: fitted.height,
                  fit: BoxFit.cover,
                  errorBuilder: (context, error, stack) =>
                      _imageFallback(width: fitted.width, height: fitted.height),
                ),
              ),
            )
          else
            _imageFallback(width: screen.width * 0.8, height: 220),
          Positioned(
            top: 8,
            right: 8,
            child: _CloseButton(onTap: () => Navigator.of(context).pop()),
          ),
        ],
      ),
    );
  }
}

/// Card modal with an adaptive image, title, body and buttons. The box height
/// adapts to its content (capped to the screen) and the action button is
/// optional.
class _PostPopup extends StatelessWidget {
  const _PostPopup({required this.a, required this.imageSize});

  final Announcement a;
  final Size? imageSize;

  @override
  Widget build(BuildContext context) {
    final screen = MediaQuery.of(context).size;
    final cardWidth = (screen.width - 48.0).clamp(0.0, 420.0).toDouble();

    final hasImage = a.image != null &&
        a.image!.isNotEmpty &&
        imageSize != null &&
        imageSize!.width > 0 &&
        imageSize!.height > 0;
    final showAction = a.actionLabel != null &&
        a.actionLabel!.isNotEmpty &&
        a.actionUrl != null &&
        a.actionUrl!.isNotEmpty;

    double imageHeight = 0;
    if (hasImage) {
      final ratio = imageSize!.width / imageSize!.height;
      imageHeight = cardWidth / ratio;
      if (imageHeight > 300) imageHeight = 300;
    }

    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 24, vertical: 24),
      child: ConstrainedBox(
        constraints: BoxConstraints(maxHeight: screen.height * 0.82),
        child: Container(
          width: cardWidth,
          constraints: const BoxConstraints(maxWidth: 420),
          clipBehavior: Clip.antiAlias,
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(20),
          ),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              if (hasImage)
                Image.network(
                  a.image!,
                  width: cardWidth,
                  height: imageHeight,
                  fit: BoxFit.cover,
                  errorBuilder: (context, error, stack) =>
                      _imageFallback(width: cardWidth, height: imageHeight),
                ),
              Flexible(
                child: SingleChildScrollView(
                  padding: const EdgeInsets.fromLTRB(20, 20, 20, 8),
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      if (a.title.isNotEmpty)
                        Text(
                          a.title,
                          style: const TextStyle(
                            fontSize: 20,
                            fontWeight: FontWeight.w800,
                            color: AppColors.textPrimary,
                            height: 1.25,
                          ),
                        ),
                      if (a.body.isNotEmpty) ...[
                        const SizedBox(height: 8),
                        Text(
                          a.body,
                          style: const TextStyle(
                            fontSize: 13.5,
                            color: AppColors.textMuted,
                            height: 1.5,
                          ),
                        ),
                      ],
                    ],
                  ),
                ),
              ),
              Padding(
                padding: const EdgeInsets.fromLTRB(12, 4, 12, 12),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.end,
                  children: [
                    TextButton(
                      onPressed: () => Navigator.of(context).pop(),
                      style: TextButton.styleFrom(
                        foregroundColor: AppColors.brand700,
                        padding: const EdgeInsets.symmetric(
                          horizontal: 16,
                          vertical: 12,
                        ),
                      ),
                      child: Text(context.tr('announcement_skip')),
                    ),
                    if (showAction) ...[
                      const SizedBox(width: 8),
                      FilledButton(
                        onPressed: () {
                          Navigator.of(context).pop();
                          _openActionUrl(a.actionUrl);
                        },
                        style: FilledButton.styleFrom(
                          backgroundColor: AppColors.brand700,
                          foregroundColor: Colors.white,
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(12),
                          ),
                          padding: const EdgeInsets.symmetric(
                            horizontal: 20,
                            vertical: 12,
                          ),
                        ),
                        child: Text(a.actionLabel!),
                      ),
                    ],
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _CloseButton extends StatelessWidget {
  const _CloseButton({required this.onTap});

  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return Material(
      color: Colors.black45,
      shape: const CircleBorder(),
      child: InkWell(
        onTap: onTap,
        customBorder: const CircleBorder(),
        child: const Padding(
          padding: EdgeInsets.all(8),
          child: Icon(Icons.close_rounded, color: Colors.white, size: 22),
        ),
      ),
    );
  }
}
