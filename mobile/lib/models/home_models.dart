/// Data models for the home API payload (/api/mobile/home + /search).
class Product {
  const Product({
    required this.itemNo,
    required this.name,
    required this.price,
    required this.unit,
    required this.barcode,
    required this.iconKey,
    this.originalPrice,
    this.offerBadge,
    this.image,
    this.priceValue,
    this.minQty,
    this.maxQty,
    this.category = '',
    this.categoryCode = '',
    this.description = '',
  });

  final String itemNo;
  final String name;
  final String price;
  final String unit;
  final String barcode;
  final String iconKey;
  final String? originalPrice;
  final String? offerBadge;
  final String? image;

  /// Numeric price (when the API provides `price_value`), used for cart math.
  final double? priceValue;

  /// Per-line min/max qty (from active offer). null means no cap on this item.
  final int? minQty;
  final int? maxQty;

  /// Product category (label + ecommerce code) — used for related products.
  final String category;
  final String categoryCode;

  /// Product description shown on the product page.
  final String description;

  factory Product.fromJson(Map<String, dynamic> json) => Product(
        itemNo: json['item_no'] as String? ?? '',
        name: json['name'] as String? ?? '',
        price: json['price'] as String? ?? '',
        unit: json['unit'] as String? ?? '',
        barcode: json['barcode'] as String? ?? '',
        iconKey: json['icon'] as String? ?? 'default',
        originalPrice: json['original_price'] as String?,
        offerBadge: json['offer_badge'] as String?,
        image: json['image'] as String?,
        priceValue: (json['price_value'] as num?)?.toDouble(),
        minQty: (json['offer_min_qty'] as num?)?.toInt(),
        maxQty: (json['offer_max_qty'] as num?)?.toInt(),
        category: json['category'] as String? ?? '',
        categoryCode: json['category_code'] as String? ?? '',
        description: json['description'] as String? ?? '',
      );
}

class Category {
  const Category({
    required this.code,
    required this.name,
    required this.slug,
    required this.iconKey,
  });

  final String code;
  final String name;
  final String slug;
  final String iconKey;

  factory Category.fromJson(Map<String, dynamic> json) => Category(
        code: json['code'] as String? ?? '',
        name: json['name'] as String? ?? '',
        slug: json['slug'] as String? ?? '',
        iconKey: json['icon'] as String? ?? 'default',
      );
}

class HeroItem {
  const HeroItem({
    required this.badge,
    required this.headline,
    required this.subhead,
    required this.cta,
    required this.cta2,
    required this.tone,
  });

  final String badge;
  final String headline;
  final String subhead;
  final String cta;
  final String cta2;
  final String tone;

  factory HeroItem.fromJson(Map<String, dynamic> json) => HeroItem(
        badge: json['badge'] as String? ?? '',
        headline: json['headline'] as String? ?? '',
        subhead: json['subhead'] as String? ?? '',
        cta: json['cta'] as String? ?? '',
        cta2: json['cta2'] as String? ?? '',
        tone: json['tone'] as String? ?? 'green',
      );
}

class FeatureItem {
  const FeatureItem({
    required this.iconKey,
    required this.title,
    required this.subtitle,
  });

  final String iconKey;
  final String title;
  final String subtitle;

  factory FeatureItem.fromJson(Map<String, dynamic> json) => FeatureItem(
        iconKey: json['icon'] as String? ?? '',
        title: json['title'] as String? ?? '',
        subtitle: json['subtitle'] as String? ?? '',
      );
}

class Section {
  const Section({
    required this.key,
    required this.title,
    required this.items,
    this.subtitle,
  });

  final String key;
  final String title;
  final String? subtitle;
  final List<Product> items;

  factory Section.fromJson(Map<String, dynamic> json) => Section(
        key: json['key'] as String? ?? '',
        title: json['title'] as String? ?? '',
        subtitle: json['subtitle'] as String?,
        items: (json['items'] as List? ?? const [])
            .map((e) => Product.fromJson(e as Map<String, dynamic>))
            .toList(),
      );
}

class HomeData {
  const HomeData({
    required this.currency,
    required this.hero,
    required this.features,
    required this.categories,
    required this.sections,
  });

  final String currency;
  final List<HeroItem> hero;
  final List<FeatureItem> features;
  final List<Category> categories;
  final List<Section> sections;

  factory HomeData.fromJson(Map<String, dynamic> json) => HomeData(
        currency: json['currency'] as String? ?? 'SAR',
        hero: (json['hero'] as List? ?? const [])
            .map((e) => HeroItem.fromJson(e as Map<String, dynamic>))
            .toList(),
        features: (json['features'] as List? ?? const [])
            .map((e) => FeatureItem.fromJson(e as Map<String, dynamic>))
            .toList(),
        categories: (json['categories'] as List? ?? const [])
            .map((e) => Category.fromJson(e as Map<String, dynamic>))
            .toList(),
        sections: (json['sections'] as List? ?? const [])
            .map((e) => Section.fromJson(e as Map<String, dynamic>))
            .toList(),
      );
}
