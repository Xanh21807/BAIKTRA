class MenuItem {
  final int id;
  final String name;
  final String? description;
  final String category;
  final double price;
  final String? imageUrl;
  final int preparationTime;
  final bool isVegetarian;
  final bool isSpicy;
  final bool isAvailable;
  final double rating;

  MenuItem({
    required this.id,
    required this.name,
    this.description,
    required this.category,
    required this.price,
    this.imageUrl,
    required this.preparationTime,
    required this.isVegetarian,
    required this.isSpicy,
    required this.isAvailable,
    required this.rating,
  });

  factory MenuItem.fromJson(Map<String, dynamic> json) {
    return MenuItem(
      id: json['id'],
      name: json['name'],
      description: json['description'],
      category: json['category'],
      price: double.parse(json['price'].toString()),
      imageUrl: json['image_url'],
      preparationTime: json['preparation_time'],
      isVegetarian: json['is_vegetarian'],
      isSpicy: json['is_spicy'],
      isAvailable: json['is_available'],
      rating: double.parse(json['rating'].toString()),
    );
  }
}
