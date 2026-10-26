import 'package:flutter/material.dart';

/// Maps the backend category icon key to a Material icon.
IconData categoryIconData(String key) {
  switch (key) {
    case 'produce':
    case 'vegetables':
      return Icons.eco_outlined;
    case 'dairy':
      return Icons.local_drink_outlined;
    case 'meat':
      return Icons.set_meal_outlined;
    case 'bakery':
      return Icons.bakery_dining_outlined;
    case 'beverages':
      return Icons.local_cafe_outlined;
    case 'roastery':
      return Icons.coffee_outlined;
    case 'frozen':
      return Icons.ac_unit_outlined;
    case 'deli':
      return Icons.fastfood_outlined;
    case 'groceries':
      return Icons.shopping_basket_outlined;
    case 'health':
      return Icons.health_and_safety_outlined;
    case 'home':
      return Icons.home_outlined;
    case 'stationery':
      return Icons.edit_outlined;
    case 'toys':
      return Icons.toys_outlined;
    case 'travel':
      return Icons.luggage_outlined;
    case 'electronics':
      return Icons.devices_outlined;
    case 'appliances':
      return Icons.kitchen_outlined;
    case 'fashion':
      return Icons.checkroom_outlined;
    case 'local':
      return Icons.location_city_outlined;
    case 'gifts':
      return Icons.card_giftcard_outlined;
    default:
      return Icons.shopping_basket_outlined;
  }
}

/// Maps the backend feature icon key to a Material icon.
IconData featureIconData(String key) {
  switch (key) {
    case 'delivery':
      return Icons.local_shipping_outlined;
    case 'store':
      return Icons.storefront_outlined;
    case 'fresh':
      return Icons.verified_outlined;
    case 'app':
      return Icons.phone_android_outlined;
    default:
      return Icons.star_outline_rounded;
  }
}
