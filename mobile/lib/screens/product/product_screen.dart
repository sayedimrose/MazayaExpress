import 'package:flutter/material.dart';

import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_icons.dart';
import '../../core/app_locale.dart';
import '../../core/app_strings.dart';
import '../../core/cart_store.dart';
import '../../core/wishlist_store.dart';
import '../../models/home_models.dart';
import '../../widgets/app_drawer.dart';
import '../../widgets/app_top_bar.dart';
import '../../widgets/product_card.dart';
import '../account/account_options.dart';
import '../account/account_screen.dart';
import '../auth/login_screen.dart';
import '../help/help_support_screen.dart';

/// Product detail page - same header as home, image, description and related
/// product sections. Opened when a product tile is tapped.
class ProductScreen extends StatefulWidget {
  const ProductScreen({super.key, required this.product});

  final Product product;

  @override
  State<ProductScreen> createState() => _ProductScreenState();
}

class _ProductScreenState extends State<ProductScreen> {
  final GlobalKey<ScaffoldState> _scaffoldKey = GlobalKey<ScaffoldState>();

  List<Product> _related = [];
  List<Section> _moreSections = [];

  Product get p => widget.product;

  @override
  void initState() {
    super.initState();
    _loadRelated();
  }

  bool _isSame(Product a, Product b) =>
      a.itemNo == b.itemNo && a.unit == b.unit && a.barcode == b.barcode;

  Future<void> _loadRelated() async {
    final related = <Product>[];
    try {
      if (p.categoryCode.isNotEmpty) {
        final items = await ApiClient.fetchListing(category: p.categoryCode);
        for (final it in items) {
          if (_isSame(it, p)) continue;
          related.add(it);
          if (related.length >= 12) break;
        }
      }
    } catch (_) {}

    final sections = <Section>[];
    try {
      final home = await ApiClient.fetchHome();
      for (final s in home.sections) {
        final items = s.items.where((it) => !_isSame(it, p)).take(10).toList();
        if (items.isNotEmpty) {
          sections.add(Section(
            key: s.key,
            title: s.title,
            subtitle: s.subtitle,
            items: items,
          ));
        }
        if (sections.length >= 2) break;
      }
    } catch (_) {}

    if (!mounted) return;
    setState(() {
      _related = related;
      _moreSections = sections;
    });
  }

  void _push(Widget screen) {
    Navigator.of(context).push(
      MaterialPageRoute<void>(builder: (_) => screen),
    );
  }

  void _openLogin() => _push(const LoginScreen());

  void _openAccount() => _push(const AccountScreen());

  void _onDrawerSelect(String key) {
    switch (key) {
      case 'language':
        AppLocale.toggle();
        break;
      case 'help':
        _push(const HelpSupportScreen());
        break;
      case 'orders':
        _push(const OrdersScreen());
        break;
      case 'addresses':
        _push(const AddressesScreen());
        break;
      case 'payments':
        _push(const PaymentMethodsScreen());
        break;
      case 'terms':
        _push(const TermsScreen());
        break;
      default:
        break;
    }
  }

  double get _unitPrice =>
      p.priceValue ??
      double.tryParse(p.price.replaceAll(RegExp(r'[^0-9.]'), '')) ??
      0;

  String _money(double value) {
    var text = value.toStringAsFixed(2);
    if (text.contains('.')) {
      text = text.replaceAll(RegExp(r'0+$'), '');
      text = text.replaceAll(RegExp(r'\.$'), '');
    }
    return text;
  }

  Widget _hero() {
    return Container(
      height: 260,
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: AppColors.border),
      ),
      clipBehavior: Clip.antiAlias,
      child: Stack(
        children: [
          Center(
            child: (p.image != null && p.image!.isNotEmpty)
                ? Image.network(
                    p.image!,
                    fit: BoxFit.contain,
                    errorBuilder: (c, e, s) => Icon(
                      categoryIconData(p.iconKey),
                      size: 96,
                      color: AppColors.brand500,
                    ),
                    loadingBuilder: (c, child, prog) => prog == null
                        ? child
                        : Icon(categoryIconData(p.iconKey),
                            size: 96, color: AppColors.brand500),
                  )
                : Icon(categoryIconData(p.iconKey),
                    size: 96, color: AppColors.brand500),
          ),
          if (p.offerBadge != null && p.offerBadge!.isNotEmpty)
            Positioned(
              top: 12,
              left: 12,
              child: Container(
                padding:
                    const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                decoration: BoxDecoration(
                  color: AppColors.accent,
                  borderRadius: BorderRadius.circular(6),
                ),
                child: Text(
                  p.offerBadge!,
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 10,
                    fontWeight: FontWeight.w800,
                  ),
                ),
              ),
            ),
          Positioned(
            top: 6,
            right: 6,
            child: ValueListenableBuilder<int>(
              valueListenable: WishlistStore.count,
              builder: (context, _, _) {
                final fav = WishlistStore.contains(p);
                return IconButton(
                  onPressed: () => WishlistStore.toggle(p),
                  icon: Icon(
                    fav
                        ? Icons.favorite_rounded
                        : Icons.favorite_border_rounded,
                    color: fav ? AppColors.accent : AppColors.textMuted,
                  ),
                );
              },
            ),
          ),
        ],
      ),
    );
  }

  Widget _priceRow() {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.end,
      children: [
        Text(
          p.price,
          style: const TextStyle(
            fontSize: 22,
            fontWeight: FontWeight.w800,
            color: AppColors.brand700,
          ),
        ),
        if (p.originalPrice != null) ...[
          const SizedBox(width: 8),
          Text(
            p.originalPrice!,
            style: const TextStyle(
              fontSize: 13,
              color: AppColors.textFaint,
              decoration: TextDecoration.lineThrough,
            ),
          ),
        ],
      ],
    );
  }

  Widget _carousel(String title, String? subtitle, List<Product> items) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          title,
          style: const TextStyle(
            fontSize: 15,
            fontWeight: FontWeight.w800,
            color: AppColors.textPrimary,
          ),
        ),
        if (subtitle != null && subtitle.isNotEmpty) ...[
          const SizedBox(height: 2),
          Text(
            subtitle,
            style: const TextStyle(fontSize: 12, color: AppColors.textMuted),
          ),
        ],
        const SizedBox(height: 12),
        SizedBox(
          height: 252,
          child: ListView.separated(
            scrollDirection: Axis.horizontal,
            itemCount: items.length,
            separatorBuilder: (context, index) => const SizedBox(width: 12),
            itemBuilder: (context, i) => ProductCard(
              product: items[i],
              onTap: () => _push(ProductScreen(product: items[i])),
            ),
          ),
        ),
      ],
    );
  }

  Widget _addBar() {
    final currency = context.tr('currency');
    return SafeArea(
      child: Container(
        padding: const EdgeInsets.fromLTRB(16, 10, 16, 10),
        decoration: const BoxDecoration(
          color: AppColors.surface,
          border: Border(top: BorderSide(color: AppColors.border)),
        ),
        child: ValueListenableBuilder<int>(
          valueListenable: CartStore.count,
          builder: (context, _, _) {
            final qty = CartStore.currentQty(p);
            return Row(
              children: [
                Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      qty > 0
                          ? context.tr('cart_total')
                          : context.tr('cart_price'),
                      style: const TextStyle(
                        fontSize: 11.5,
                        color: AppColors.textMuted,
                      ),
                    ),
                    Text(
                      '${_money(qty > 0 ? _unitPrice * qty : _unitPrice)} $currency',
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w800,
                        color: AppColors.textPrimary,
                      ),
                    ),
                  ],
                ),
                const Spacer(),
                if (qty <= 0)
                  SizedBox(
                    height: 48,
                    child: FilledButton.icon(
                      onPressed: () => CartStore.addWithFeedback(context, p),
                      style: FilledButton.styleFrom(
                        backgroundColor: AppColors.brand700,
                        foregroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(horizontal: 22),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                        textStyle: const TextStyle(
                          fontSize: 14,
                          fontWeight: FontWeight.w700,
                        ),
                      ),
                      icon: const Icon(Icons.add_shopping_cart_rounded,
                          size: 18),
                      label: Text(context.tr('add_to_cart')),
                    ),
                  )
                else
                  Container(
                    height: 48,
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(color: AppColors.brand700),
                      color: AppColors.brand50,
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        _QtyBtn(
                          icon: Icons.remove_rounded,
                          onTap: () async {
                            if (qty <= 1) {
                              await CartStore.remove(p);
                            } else {
                              await CartStore.update(p, qty - 1);
                            }
                          },
                        ),
                        SizedBox(
                          width: 42,
                          child: Center(
                            child: Text(
                              '$qty',
                              style: const TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w800,
                                color: AppColors.brand700,
                              ),
                            ),
                          ),
                        ),
                        _QtyBtn(
                          icon: Icons.add_rounded,
                          onTap: () async {
                            await CartStore.add(p);
                          },
                        ),
                      ],
                    ),
                  ),
              ],
            );
          },
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      key: _scaffoldKey,
      backgroundColor: AppColors.scaffold,
      drawer: AppDrawer(
        onSelect: _onDrawerSelect,
        onLogin: _openLogin,
        onAccount: _openAccount,
      ),
      appBar: AppTopBar(
        onMenuTap: () => _scaffoldKey.currentState?.openDrawer(),
      ),
      body: ListView(
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 24),
        children: [
          _hero(),
          const SizedBox(height: 16),
          Text(
            p.name,
            style: const TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w800,
              color: AppColors.textPrimary,
              height: 1.35,
            ),
          ),
          const SizedBox(height: 10),
          _priceRow(),
          if (p.description.isNotEmpty) ...[
            const SizedBox(height: 20),
            Text(
              context.tr('product_description'),
              style: const TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w800,
                color: AppColors.textPrimary,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              p.description,
              style: const TextStyle(
                fontSize: 13,
                height: 1.6,
                color: AppColors.textBody,
              ),
            ),
          ],
          if (_related.isNotEmpty) ...[
            const SizedBox(height: 26),
            _carousel(context.tr('related_products'), null, _related),
          ],
          for (final s in _moreSections) ...[
            const SizedBox(height: 26),
            _carousel(s.title, s.subtitle, s.items),
          ],
        ],
      ),
      bottomNavigationBar: _addBar(),
    );
  }
}

class _QtyBtn extends StatelessWidget {
  const _QtyBtn({required this.icon, required this.onTap});

  final IconData icon;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(12),
      child: SizedBox(
        width: 48,
        height: 48,
        child: Icon(icon, color: AppColors.brand700, size: 20),
      ),
    );
  }
}
