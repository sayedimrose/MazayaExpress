import 'cart_store.dart';
import 'push_service.dart';
import 'wishlist_store.dart';

/// Refreshes the account-scoped stores right after a successful sign-in or
/// registration, so the guest cart & wishlist that the backend just merged
/// into the account appear immediately.
class StoreSync {
  StoreSync._();

  static Future<void> afterAuth() async {
    await CartStore.refresh();
    await WishlistStore.refresh();
    await PushService.sync();
  }
}
