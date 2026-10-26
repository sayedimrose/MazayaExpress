import 'package:flutter/material.dart';

import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_strings.dart';
import '../../models/home_models.dart';
import '../../widgets/product_card.dart';
import '../product/product_screen.dart';

/// Listing / search page.
///
/// Light header with only a search bar. Searching always spans ALL categories
/// (even when the page was opened from a category). Filters open in a side panel.
class SearchResultsScreen extends StatefulWidget {
  const SearchResultsScreen({
    super.key,
    required this.title,
    required this.category,
    this.initialQuery = '',
  });

  final String title;

  /// `all` shows every visible product; otherwise an ecommerce category code.
  final String category;
  final String initialQuery;

  @override
  State<SearchResultsScreen> createState() => _SearchResultsScreenState();
}

class _SearchResultsScreenState extends State<SearchResultsScreen> {
  final GlobalKey<ScaffoldState> _scaffoldKey = GlobalKey<ScaffoldState>();

  late final TextEditingController _queryCtrl;
  final TextEditingController _minCtrl = TextEditingController();
  final TextEditingController _maxCtrl = TextEditingController();

  List<Product> _all = [];
  List<Category> _categories = [];
  bool _loading = true;
  bool _error = false;

  String _sort = 'featured';
  String _category = '';
  String _initialCategory = '';
  double? _min;
  double? _max;

  @override
  void initState() {
    super.initState();
    _queryCtrl = TextEditingController(text: widget.initialQuery);
    _initialCategory =
        (widget.category.isNotEmpty && widget.category != 'all')
            ? widget.category
            : '';
    _category = _initialCategory;
    _loadCategories();
    _load();
  }

  @override
  void dispose() {
    _queryCtrl.dispose();
    _minCtrl.dispose();
    _maxCtrl.dispose();
    super.dispose();
  }

  Future<void> _loadCategories() async {
    try {
      final cats = await ApiClient.fetchCategories();
      if (!mounted) return;
      setState(() {
        _categories = cats;
        if (_category.isNotEmpty) {
          for (final c in cats) {
            if (c.code == _category || c.slug == _category) {
              _category = c.code;
              _initialCategory = c.code;
              break;
            }
          }
        }
      });
    } catch (_) {}
  }

  Future<void> _load() async {
    setState(() {
      _loading = true;
      _error = false;
    });
    try {
      final items = await ApiClient.fetchListing(
        query: _queryCtrl.text,
        // An empty category means all. The API needs either a query or a
        // category to return anything, so always send a scope.
        category: _category.isEmpty ? 'all' : _category,
      );
      if (!mounted) return;
      setState(() {
        _all = items;
        _loading = false;
      });
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _error = true;
        _loading = false;
      });
    }
  }

  /// A free-text search always spans every category, so the category filter is
  /// cleared (the user can narrow it again from the filter panel).
  void _submitSearch() {
    setState(() => _category = '');
    _load();
  }

  /// Only counts filters the user actually changed (not the category the page
  /// was opened with), so the badge/reset stay hidden until then.
  int get _activeFilterCount {
    var n = 0;
    if (_category != _initialCategory) n++;
    if (_sort != 'featured') n++;
    if (_min != null || _max != null) n++;
    return n;
  }

  double? _num(Product p) =>
      p.priceValue ??
      double.tryParse(p.price.replaceAll(RegExp(r'[^0-9.]'), ''));

  List<Product> get _visible {
    var items = List<Product>.from(_all);
    if (_min != null) {
      items = items.where((p) => (_num(p) ?? 0) >= _min!).toList();
    }
    if (_max != null) {
      items = items.where((p) => (_num(p) ?? 0) <= _max!).toList();
    }
    switch (_sort) {
      case 'price_low':
        items.sort((a, b) => (_num(a) ?? 0).compareTo(_num(b) ?? 0));
        break;
      case 'price_high':
        items.sort((a, b) => (_num(b) ?? 0).compareTo(_num(a) ?? 0));
        break;
      case 'name':
        items.sort(
            (a, b) => a.name.toLowerCase().compareTo(b.name.toLowerCase()));
        break;
    }
    return items;
  }

  void _openFilterPanel() {
    _minCtrl.text = _min?.toStringAsFixed(0) ?? '';
    _maxCtrl.text = _max?.toStringAsFixed(0) ?? '';
    _scaffoldKey.currentState?.openEndDrawer();
  }

  void _resetFilters() {
    _queryCtrl.clear();
    _minCtrl.clear();
    _maxCtrl.clear();
    setState(() {
      _sort = 'featured';
      _min = null;
      _max = null;
      _category = _initialCategory;
    });
    _load();
  }

  void _applyPrice() {
    setState(() {
      _min = double.tryParse(_minCtrl.text.trim());
      _max = double.tryParse(_maxCtrl.text.trim());
    });
  }

  Widget _searchField() {
    return TextField(
      controller: _queryCtrl,
      textInputAction: TextInputAction.search,
      onChanged: (_) => setState(() {}),
      onSubmitted: (_) => _submitSearch(),
      decoration: InputDecoration(
        isDense: true,
        hintText: context.tr('search_hint'),
        prefixIcon: const Icon(Icons.search_rounded, size: 20),
        suffixIcon: _queryCtrl.text.isEmpty
            ? null
            : IconButton(
                icon: const Icon(Icons.close_rounded, size: 18),
                onPressed: () {
                  _queryCtrl.clear();
                  _load();
                },
              ),
        filled: true,
        fillColor: AppColors.background,
        contentPadding: const EdgeInsets.symmetric(vertical: 11),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
          borderSide: BorderSide(color: AppColors.border),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
          borderSide: BorderSide(color: AppColors.border),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
          borderSide: const BorderSide(color: AppColors.brand700),
        ),
      ),
    );
  }

  String _sortLabel() {
    switch (_sort) {
      case 'price_low':
        return context.tr('sort_price_low');
      case 'price_high':
        return context.tr('sort_price_high');
      case 'name':
        return context.tr('sort_name');
      default:
        return context.tr('sort_featured');
    }
  }

  String _priceLabel() {
    if (_min == null && _max == null) return context.tr('filter_price');
    final a = _min?.toStringAsFixed(0) ?? '';
    final b = _max?.toStringAsFixed(0) ?? '';
    return '$a - $b';
  }
  Widget _headerFilterButton() {
    final active = _activeFilterCount > 0;
    return Padding(
      padding: const EdgeInsets.only(right: 6),
      child: TextButton.icon(
        onPressed: _openFilterPanel,
        style: TextButton.styleFrom(
          foregroundColor: active ? Colors.white : AppColors.brand700,
          backgroundColor: active ? AppColors.brand700 : AppColors.brand50,
          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 9),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(20),
          ),
        ),
        icon: const Icon(Icons.filter_alt_outlined, size: 17),
        label: Text(
          active
              ? '${context.tr('filter_button')} ($_activeFilterCount)'
              : context.tr('filter_button'),
          style: const TextStyle(fontSize: 12.5, fontWeight: FontWeight.w800),
        ),
      ),
    );
  }

  String _categoryName() {
    for (final c in _categories) {
      if (c.code == _category) return c.name;
    }
    return _category;
  }

  Widget _appliedChip(String text) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
      decoration: BoxDecoration(
        color: AppColors.brand50,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: AppColors.brand700),
      ),
      child: Text(
        text,
        style: const TextStyle(
          fontSize: 11.5,
          fontWeight: FontWeight.w700,
          color: AppColors.brand700,
        ),
      ),
    );
  }

  /// Hidden until the user has actually applied filters.
  Widget _appliedFiltersBar() {
    if (_activeFilterCount == 0) return const SizedBox.shrink();
    return Container(
      color: AppColors.surface,
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
      child: Row(
        children: [
          Expanded(
            child: SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              child: Row(
                children: [
                  if (_category.isNotEmpty) ...[
                    _appliedChip(
                        '${context.tr('filter_category')}: ${_categoryName()}'),
                    const SizedBox(width: 8),
                  ],
                  if (_min != null || _max != null) ...[
                    _appliedChip(_priceLabel()),
                    const SizedBox(width: 8),
                  ],
                  if (_sort != 'featured') _appliedChip(_sortLabel()),
                ],
              ),
            ),
          ),
          TextButton(
            onPressed: _resetFilters,
            style: TextButton.styleFrom(
              foregroundColor: AppColors.brand700,
              padding: const EdgeInsets.symmetric(horizontal: 8),
            ),
            child: Text(
              context.tr('filter_reset'),
              style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w700),
            ),
          ),
        ],
      ),
    );
  }
  Widget _panelLabel(String text) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 14, 16, 6),
      child: Text(
        text,
        style: const TextStyle(
          fontSize: 12,
          fontWeight: FontWeight.w900,
          color: AppColors.textPrimary,
        ),
      ),
    );
  }

  Widget _panelRadio(String label, bool selected, VoidCallback onTap) {
    return InkWell(
      onTap: onTap,
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
        child: Row(
          children: [
            Container(
              width: 18,
              height: 18,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                border: Border.all(
                  color: selected ? AppColors.brand700 : AppColors.border,
                  width: 2,
                ),
              ),
              child: selected
                  ? Center(
                      child: Container(
                        width: 9,
                        height: 9,
                        decoration: const BoxDecoration(
                          shape: BoxShape.circle,
                          color: AppColors.brand700,
                        ),
                      ),
                    )
                  : null,
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Text(
                label,
                style: TextStyle(
                  fontSize: 13,
                  fontWeight: selected ? FontWeight.w800 : FontWeight.w500,
                  color: selected ? AppColors.brand700 : AppColors.textBody,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _filterPanel() {
    return Drawer(
      backgroundColor: AppColors.surface,
      child: SafeArea(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Padding(
              padding: const EdgeInsets.fromLTRB(16, 14, 8, 6),
              child: Row(
                children: [
                  Expanded(
                    child: Text(
                      context.tr('filters_title'),
                      style: const TextStyle(
                        fontSize: 17,
                        fontWeight: FontWeight.w900,
                        color: AppColors.textPrimary,
                      ),
                    ),
                  ),
                  TextButton(
                    onPressed: _resetFilters,
                    style: TextButton.styleFrom(
                      foregroundColor: AppColors.brand700,
                    ),
                    child: Text(context.tr('filter_reset')),
                  ),
                ],
              ),
            ),
            const Divider(height: 1),
            Expanded(
              child: ListView(
                padding: const EdgeInsets.only(bottom: 12),
                children: [
                  _panelLabel(context.tr('filter_category')),
                  _panelRadio(
                    context.tr('all_categories'),
                    _category.isEmpty,
                    () => setState(() => _category = ''),
                  ),
                  for (final c in _categories)
                    _panelRadio(
                      c.name,
                      _category == c.code,
                      () => setState(() => _category = c.code),
                    ),
                  const Divider(height: 24),
                  _panelLabel(context.tr('filter_sort')),
                  _panelRadio(
                    context.tr('sort_featured'),
                    _sort == 'featured',
                    () => setState(() => _sort = 'featured'),
                  ),
                  _panelRadio(
                    context.tr('sort_price_low'),
                    _sort == 'price_low',
                    () => setState(() => _sort = 'price_low'),
                  ),
                  _panelRadio(
                    context.tr('sort_price_high'),
                    _sort == 'price_high',
                    () => setState(() => _sort = 'price_high'),
                  ),
                  _panelRadio(
                    context.tr('sort_name'),
                    _sort == 'name',
                    () => setState(() => _sort = 'name'),
                  ),
                  const Divider(height: 24),
                  _panelLabel(context.tr('filter_price')),
                  Padding(
                    padding: const EdgeInsets.fromLTRB(16, 0, 16, 8),
                    child: Row(
                      children: [
                        Expanded(
                          child: TextField(
                            controller: _minCtrl,
                            keyboardType: TextInputType.number,
                            decoration: InputDecoration(
                              labelText: context.tr('price_min'),
                              border: const OutlineInputBorder(),
                              isDense: true,
                            ),
                          ),
                        ),
                        const SizedBox(width: 10),
                        Expanded(
                          child: TextField(
                            controller: _maxCtrl,
                            keyboardType: TextInputType.number,
                            decoration: InputDecoration(
                              labelText: context.tr('price_max'),
                              border: const OutlineInputBorder(),
                              isDense: true,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
            Padding(
              padding: const EdgeInsets.all(12),
              child: SizedBox(
                width: double.infinity,
                height: 46,
                child: FilledButton(
                  onPressed: () {
                    _applyPrice();
                    Navigator.of(context).pop();
                    _load();
                  },
                  style: FilledButton.styleFrom(
                    backgroundColor: AppColors.brand700,
                    foregroundColor: Colors.white,
                  ),
                  child: Text(context.tr('filter_apply')),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _body() {
    if (_loading) {
      return const Center(child: CircularProgressIndicator());
    }
    if (_error) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 32),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.wifi_off_rounded,
                  size: 40, color: AppColors.textFaint),
              const SizedBox(height: 16),
              Text(
                context.tr('error_network'),
                textAlign: TextAlign.center,
                style: const TextStyle(
                    fontSize: 13, color: AppColors.textMuted),
              ),
              const SizedBox(height: 16),
              FilledButton(
                onPressed: _load,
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

    final items = _visible;
    if (items.isEmpty) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 32),
          child: Text(
            context.tr('search_no_results'),
            textAlign: TextAlign.center,
            style: const TextStyle(fontSize: 13.5, color: AppColors.textMuted),
          ),
        ),
      );
    }

    return GridView.builder(
      padding: const EdgeInsets.fromLTRB(16, 14, 16, 24),
      gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
        crossAxisCount: 2,
        mainAxisSpacing: 12,
        crossAxisSpacing: 12,
        mainAxisExtent: 252,
      ),
      itemCount: items.length,
      itemBuilder: (context, i) => ProductCard(
        product: items[i],
        width: double.infinity,
        onTap: () => Navigator.of(context).push(
          MaterialPageRoute<void>(
            builder: (_) => ProductScreen(product: items[i]),
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      key: _scaffoldKey,
      backgroundColor: AppColors.scaffold,
      endDrawer: _filterPanel(),
      appBar: AppBar(
        backgroundColor: Colors.white,
        foregroundColor: AppColors.textPrimary,
        elevation: 0,
        scrolledUnderElevation: 0,
        automaticallyImplyActions: false,
        titleSpacing: 0,
        title: Padding(
          padding: const EdgeInsets.only(right: 8),
          child: _searchField(),
        ),
        actions: [
          _headerFilterButton(),
          const SizedBox(width: 4),
        ],
      ),
      body: Column(
        children: [
          _appliedFiltersBar(),
          Expanded(child: _body()),
        ],
      ),
    );
  }
}
