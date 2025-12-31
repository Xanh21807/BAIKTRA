class Customer {
  final int id;
  final String email;
  final String fullName;
  final String? phoneNumber;
  final String? address;
  final int loyaltyPoints;
  final bool isActive;
  final bool isAdmin;

  Customer({
    required this.id,
    required this.email,
    required this.fullName,
    this.phoneNumber,
    this.address,
    required this.loyaltyPoints,
    required this.isActive,
    required this.isAdmin,
  });

  factory Customer.fromJson(Map<String, dynamic> json) {
    return Customer(
      id: json['id'],
      email: json['email'],
      fullName: json['full_name'],
      phoneNumber: json['phone_number'],
      address: json['address'],
      loyaltyPoints: json['loyalty_points'],
      isActive: json['is_active'],
      isAdmin: json['is_admin'] ?? false,
    );
  }
}
