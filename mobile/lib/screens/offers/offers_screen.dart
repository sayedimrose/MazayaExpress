import 'package:flutter/material.dart';

import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_strings.dart';
import '../../models/home_models.dart';
import '../../widgets/product_card.dart';
import '../product/product_screen.dart';

/// Offers tab — shows products that have an active offer (from the API).
class OffersScreen extends StatefulWidget {
  const OffersScreen({super.key});

  @override
  State<OffersScreen> createState() => _OffersScreenState();
}

class _OffersScreenState extends State<OffersScreen> {
  late Future<List<Product>> _offersFuture;

  @override
  void initState() {
    super.initState();
    _offersFuture = ApiClient.fetchOffers();
  }

  void _reload() {
    setState(() => _offersFuture = ApiClient.fetchOffers());
  }

  @override
  Widget build(BuildContext context) {
    return FutureBuilder<List<Product>>(
      future: _offersFuture,
      builder: (context, snapshot) {
        if (snapshot.connectionState != ConnectionState.done) {
          return const Center(child: CircularProgressIndicator());
        }
        if (snapshot.hasError || !snapshot.hasData) {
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
                    style: const TextStyle(
                      fontSize: 13,
                      color: AppColors.textMuted,
                    ),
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
        final offers = snapshot.data!;
        if (offers.isEmpty) {
          return Center(
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 32),
              child: Text(
                context.tr('search_no_results'),
                textAlign: TextAlign.center,
                style: const TextStyle(
                  fontSize: 13.5,
                  color: AppColors.textMuted,
                ),
              ),
            ),
          );
        }
        return GridView.builder(
          padding: const EdgeInsets.fromLTRB(16, 16, 16, 28),
          gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: 2,
            mainAxisSpacing: 12,
            crossAxisSpacing: 12,
            mainAxisExtent: 252,
          ),
          itemCount: offers.length,
          itemBuilder: (context, i) {
            final p = offers[i];
            return ProductCard(
              product: p,
              width: double.infinity,
              onTap: () => Navigator.of(context).push(
                MaterialPageRoute<void>(
                  builder: (_) => ProductScreen(product: p),
                ),
              ),
            );
          },
        );
      },
    );
  }
}
