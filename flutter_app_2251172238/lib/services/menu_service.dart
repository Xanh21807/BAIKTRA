import 'dart:convert';
import 'package:http/http.dart' as http;
import '../config/api_config.dart';
import '../models/menu_item.dart';
import 'auth_service.dart';

class MenuService {
  final AuthService _authService = AuthService();

  Future<List<MenuItem>> getMenuItems({
    String? search,
    String? category,
    bool? vegetarianOnly,
    bool? spicyOnly,
    bool? availableOnly,
    int page = 1,
    int limit = 20,
  }) async {
    try {
      // Build query parameters
      final queryParams = <String, String>{
        'page': page.toString(),
        'limit': limit.toString(),
      };

      if (search != null && search.isNotEmpty) {
        queryParams['search'] = search;
      }
      if (category != null && category.isNotEmpty) {
        queryParams['category'] = category;
      }
      if (vegetarianOnly == true) {
        queryParams['vegetarian_only'] = 'true';
      }
      if (spicyOnly == true) {
        queryParams['spicy_only'] = 'true';
      }
      if (availableOnly == true) {
        queryParams['available_only'] = 'true';
      }

      final uri = Uri.parse(
        ApiConfig.menuItems,
      ).replace(queryParameters: queryParams);

      final response = await http.get(
        uri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success'] == true) {
          final List<dynamic> itemsJson = data['data']['data'];
          return itemsJson.map((json) => MenuItem.fromJson(json)).toList();
        }
      }

      return [];
    } catch (e) {
      print('Error fetching menu items: $e');
      return [];
    }
  }

  Future<MenuItem?> getMenuItem(int id) async {
    try {
      final response = await http.get(
        Uri.parse('${ApiConfig.menuItems}/$id'),
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success'] == true) {
          return MenuItem.fromJson(data['data']);
        }
      }

      return null;
    } catch (e) {
      print('Error fetching menu item: $e');
      return null;
    }
  }
}
