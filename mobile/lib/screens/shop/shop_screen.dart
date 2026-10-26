import 'dart:async';

import 'package:flutter/material.dart';

import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_icons.dart';
import '../../core/app_locale.dart';
import '../../core/app_strings.dart';
import '../../models/home_models.dart';
import 'search_results_screen.dart';
import '../../widgets/app_search_bar.dart';
import '../../widgets/delivery_address_bar.dart';
import '../../widgets/product_card.dart';
import '../product/product_screen.dart';

/// Home / Shop tab — dynamic storefront fed by the Laravel API.
class ShopScreen extends StatefulWidget {
  const ShopScreen({super.key});

  @override
  State<ShopScreen> createState() => _ShopScreenState();
}

class _ShopScreenState extends State<ShopScreen> {
  late Future<HomeData> _homeFuture;
  final TextEditingController _searchController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _homeFuture = ApiClient.fetchHome();
    AppLocale.notifier.addListener(_onLocaleChanged);
  }

  @override
  void dispose() {
    AppLocale.notifier.removeListener(_onLocaleChanged);
    _searchController.dispose();
    super.dispose();
  }

  void _reload() {
    setState(() => _homeFuture = ApiClient.fetchHome());
  }

  void _onLocaleChanged() {
    if (!mounted) return;
    setState(() => _homeFuture = ApiClient.fetchHome());
  }


  Future<void> _onSearch(String query) async {
    final q = query.trim();
    if (q.isEmpty) return;
    _searchController.text = q;
    await Navigator.of(context).push(
      MaterialPageRoute<void>(
        builder: (_) => SearchResultsScreen(
          title: q,
          category: 'all',
          initialQuery: q,
        ),
      ),
    );
    if (mounted) _searchController.clear();
  }

  @override
  Widget build(BuildContext context) {
    return FutureBuilder<HomeData>(
      future: _homeFuture,
      builder: (context, snapshot) {
        if (snapshot.connectionState != ConnectionState.done) {
          return const Center(child: CircularProgressIndicator());
        }
        if (snapshot.hasError || !snapshot.hasData) {
          return _buildError();
        }
        final home = snapshot.data!;
        return _buildHome(home);
      },
    );
  }

  Widget _buildError() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 32),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            const Icon(
              Icons.wifi_off_rounded,
              size: 40,
              color: AppColors.textFaint,
            ),
            const SizedBox(height: 16),
            Text(
              context.tr('error_network'),
              textAlign: TextAlign.center,
              style: const TextStyle(fontSize: 13, color: AppColors.textMuted),
            ),
            const SizedBox(height: 16),
            FilledButton(
              onPressed: _reload,
              style: FilledButton.styleFrom(
                backgroundColor: AppColors.brand700,
                foregroundColor: Colors.white,
              ),
              child: Text(context.tr('retry')),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildHome(HomeData home) {
    return ListView(
      padding: const EdgeInsets.fromLTRB(16, 14, 16, 28),
      children: [
        const DeliveryAddressBar(),
        const SizedBox(height: 12),
        AppSearchBar(controller: _searchController, onSubmitted: _onSearch),
        if (home.features.isNotEmpty) ...[
          const SizedBox(height: 16),
          _FeaturesCarousel(features: home.features),
        ],
        if (home.categories.isNotEmpty) ...[
          const SizedBox(height: 24),
          _CategoriesSection(categories: home.categories),
        ],
        for (var i = 0; i < home.sections.length; i++) ...[
          if (i > 0 || home.categories.isNotEmpty) const SizedBox(height: 24),
          _ProductSection(section: home.sections[i]),
        ],
      ],
    );
  }

}

class _FeaturesCarousel extends StatefulWidget {
  const _FeaturesCarousel({required this.features});

  final List<FeatureItem> features;

  @override
  State<_FeaturesCarousel> createState() => _FeaturesCarouselState();
}

class _FeaturesCarouselState extends State<_FeaturesCarousel> {
  final PageController _controller = PageController(viewportFraction: 0.9);
  Timer? _timer;
  int _page = 0;

  @override
  void initState() {
    super.initState();
    if (widget.features.length > 1) {
      _timer = Timer.periodic(const Duration(seconds: 5), (_) {
        if (!mounted || !_controller.hasClients) return;
        _controller.animateToPage(
          (_page + 1) % widget.features.length,
          duration: const Duration(milliseconds: 450),
          curve: Curves.easeOutCubic,
        );
      });
    }
  }

  @override
  void dispose() {
    _timer?.cancel();
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        SizedBox(
          height: 96,
          child: PageView.builder(
            controller: _controller,
            itemCount: widget.features.length,
            onPageChanged: (i) => setState(() => _page = i),
            itemBuilder: (context, i) => _FeatureSlide(
              feature: widget.features[i],
              index: i,
            ),
          ),
        ),
        if (widget.features.length > 1) ...[
          const SizedBox(height: 10),
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              for (var i = 0; i < widget.features.length; i++)
                AnimatedContainer(
                  duration: const Duration(milliseconds: 250),
                  margin: const EdgeInsets.symmetric(horizontal: 3),
                  width: i == _page ? 18 : 6,
                  height: 6,
                  decoration: BoxDecoration(
                    color: i == _page ? AppColors.brand700 : AppColors.border,
                    borderRadius: BorderRadius.circular(3),
                  ),
                ),
            ],
          ),
        ],
      ],
    );
  }
}

class _FeatureSlide extends StatelessWidget {
  const _FeatureSlide({required this.feature, required this.index});

  final FeatureItem feature;
  final int index;

  static const List<List<Color>> _gradients = [
    [AppColors.brand900, AppColors.brand600],
    [AppColors.accentDark, AppColors.accent],
    [AppColors.brand700, AppColors.brand400],
    [AppColors.brand800, AppColors.brand500],
  ];

  @override
  Widget build(BuildContext context) {
    final colors = _gradients[index % _gradients.length];
    return Container(
      margin: const EdgeInsets.symmetric(horizontal: 5),
      padding: const EdgeInsets.symmetric(horizontal: 18),
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(14),
        gradient: LinearGradient(
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
          colors: colors,
        ),
      ),
      child: Row(
        children: [
          Container(
            width: 52,
            height: 52,
            decoration: BoxDecoration(
              color: Colors.white.withValues(alpha: 0.18),
              shape: BoxShape.circle,
            ),
            child: Icon(
              featureIconData(feature.iconKey),
              size: 26,
              color: Colors.white,
            ),
          ),
          const SizedBox(width: 14),
          Expanded(
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  feature.title,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 16,
                    fontWeight: FontWeight.w800,
                    height: 1.1,
                  ),
                ),
                const SizedBox(height: 3),
                Text(
                  feature.subtitle,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    color: Colors.white.withValues(alpha: 0.82),
                    fontSize: 12.5,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _CategoriesSection extends StatelessWidget {
  const _CategoriesSection({required this.categories});

  final List<Category> categories;

  void _openCategory(BuildContext context, {Category? category}) {
    final isAll = category == null;
    Navigator.of(context).push(
      MaterialPageRoute<void>(
        builder: (_) => SearchResultsScreen(
          title: isAll ? context.tr('all_categories') : category.name,
          category: isAll ? 'all' : category.code,
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _SectionHeader(title: context.tr('shop_by_category')),
        const SizedBox(height: 12),
        SizedBox(
          height: 96,
          child: ListView.separated(
            scrollDirection: Axis.horizontal,
            itemCount: categories.length + 1,
            separatorBuilder: (context, index) => const SizedBox(width: 14),
            itemBuilder: (context, i) {
              if (i == 0) {
                return _CategoryTile(
                  name: context.tr('all_categories'),
                  icon: Icons.grid_view_rounded,
                  onTap: () => _openCategory(context),
                );
              }
              final c = categories[i - 1];
              return _CategoryTile(
                name: c.name,
                icon: categoryIconData(c.iconKey),
                onTap: () => _openCategory(context, category: c),
              );
            },
          ),
        ),
      ],
    );
  }
}

class _CategoryTile extends StatelessWidget {
  const _CategoryTile({
    required this.name,
    required this.icon,
    required this.onTap,
  });

  final String name;
  final IconData icon;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return SizedBox(
      width: 74,
      child: Column(
        children: [
          InkWell(
            onTap: onTap,
            borderRadius: BorderRadius.circular(28),
            child: Container(
              width: 56,
              height: 56,
              decoration: BoxDecoration(
                color: AppColors.surface,
                shape: BoxShape.circle,
                border: Border.all(color: AppColors.border),
              ),
              child: Icon(
                icon,
                size: 25,
                color: AppColors.brand700,
              ),
            ),
          ),
          const SizedBox(height: 7),
          Text(
            name,
            maxLines: 2,
            textAlign: TextAlign.center,
            overflow: TextOverflow.ellipsis,
            style: const TextStyle(
              fontSize: 10.5,
              height: 1.2,
              fontWeight: FontWeight.w600,
              color: AppColors.textBody,
            ),
          ),
        ],
      ),
    );
  }
}

class _SectionHeader extends StatelessWidget {
  const _SectionHeader({required this.title, this.subtitle});

  final String title;
  final String? subtitle;

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          title,
          style: const TextStyle(
            fontSize: 16.5,
            fontWeight: FontWeight.w800,
            color: AppColors.textPrimary,
          ),
        ),
        if (subtitle != null && subtitle!.isNotEmpty) ...[
          const SizedBox(height: 2),
          Text(
            subtitle!,
            style: const TextStyle(fontSize: 12, color: AppColors.textMuted),
          ),
        ],
      ],
    );
  }
}

class _ProductSection extends StatelessWidget {
  const _ProductSection({required this.section});

  final Section section;

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _SectionHeader(title: section.title, subtitle: section.subtitle),
        const SizedBox(height: 12),
        SizedBox(
          height: 252,
          child: ListView.separated(
            scrollDirection: Axis.horizontal,
            itemCount: section.items.length,
            separatorBuilder: (context, index) => const SizedBox(width: 12),
            itemBuilder: (context, i) {
              final p = section.items[i];
              return ProductCard(
                product: p,
                onTap: () => Navigator.of(context).push(
                  MaterialPageRoute<void>(
                    builder: (_) => ProductScreen(product: p),
                  ),
                ),
              );
            },
          ),
        ),
      ],
    );
  }
}

