class ApiConfig {
  static const String baseUrl = 'http://localhost:8000/api';

  // Auth endpoints
  static const String login = '$baseUrl/auth/login';
  static const String register = '$baseUrl/auth/register';
  static const String logout = '$baseUrl/auth/logout';
  static const String me = '$baseUrl/auth/me';

  // Menu endpoints
  static const String menuItems = '$baseUrl/menu-items';

  // Reservation endpoints
  static const String reservations = '$baseUrl/reservations';

  // Customer endpoints
  static const String customers = '$baseUrl/customers';
}
