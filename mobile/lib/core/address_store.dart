import 'package:flutter/foundation.dart';

/// Global notifier that bumps whenever the user's addresses change (add/edit/
/// delete/set-default), so widgets like the home address bar can refresh.
class AddressStore {
  AddressStore._();

  static final ValueNotifier<int> revision = ValueNotifier(0);

  static void bump() => revision.value++;
}
