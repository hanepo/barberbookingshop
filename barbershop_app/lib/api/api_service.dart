import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:intl/intl.dart';
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {
  // ==========================================================
  // ✅ Ensure your local IP matches your XAMPP server address
  // Example: http://192.168.100.140/NTBarbershop_Booking_System/api
  // ==========================================================
  static const String _baseUrl =
      'http://192.168.100.140/NTBarbershop_Booking_System/api';

  // ==========================================================
  // --- AUTHENTICATION ---
  // ==========================================================
  static Future<http.Response> login(String email, String password) {
    return http.post(
      Uri.parse('$_baseUrl/auth.php'),
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: {
        'action': 'login',
        'email': email,
        'password': password,
      },
    );
  }

  static Future<http.Response> register({
    required String firstName,
    required String lastName,
    required String phoneNumber,
    required String email,
    required String password,
  }) {
    return http.post(
      Uri.parse('$_baseUrl/auth.php'),
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: {
        'action': 'register',
        'first_name': firstName,
        'last_name': lastName,
        'phone_number': phoneNumber,
        'email': email,
        'password': password,
      },
    );
  }

  // ==========================================================
  // --- DATA FETCHING ---
  // ==========================================================
  static Future<Map<String, dynamic>> getHomeData() async {
    final response =
        await http.get(Uri.parse('$_baseUrl/data.php?action=home_data'));
    if (response.statusCode == 200) {
      return json.decode(response.body);
    } else {
      throw Exception('Failed to load home data');
    }
  }

  static Future<Map<String, dynamic>> getMyAppointments(int clientId) async {
    final response = await http.get(Uri.parse(
        '$_baseUrl/data.php?action=my_appointments&client_id=$clientId'));
    if (response.statusCode == 200) {
      return json.decode(response.body);
    } else {
      throw Exception('Failed to load appointments');
    }
  }

  // ✅ Fetch employee appointments for a specific date
  static Future<Map<String, dynamic>> getEmployeeAppointments(
      int employeeId, DateTime date) async {
    final formattedDate = DateFormat('yyyy-MM-dd').format(date);
    final response = await http.get(Uri.parse(
        '$_baseUrl/data.php?action=employee_appointments&employee_id=$employeeId&date=$formattedDate'));

    if (response.statusCode == 200) {
      return json.decode(response.body);
    } else {
      throw Exception('Failed to load employee appointments');
    }
  }

  // ✅ Get Receipt Data
  static Future<Map<String, dynamic>> getReceiptData(int appointmentId) async {
    final response = await http.get(
      Uri.parse('$_baseUrl/receipt.php?appointment_id=$appointmentId'),
    );
    if (response.statusCode == 200) {
      return json.decode(response.body);
    } else {
      throw Exception('Failed to load receipt data');
    }
  }

  // ==========================================================
  // --- BOOKING & AVAILABILITY ---
  // ==========================================================
  static Future<Map<String, dynamic>> getAvailability({
    required int employeeId,
    required String date,
    required int totalDuration,
  }) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/booking.php'),
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: {
        'action': 'get_availability',
        'employee_id': employeeId.toString(),
        'date': date,
        'total_duration': totalDuration.toString(),
      },
    );
    return json.decode(response.body);
  }

  static Future<Map<String, dynamic>> createAppointment({
    required int clientId,
    required int employeeId,
    required String startTime,
    required String endTimeExpected,
    required List<int> serviceIds,
    String? appointmentForName,
  }) async {
    final prefs = await SharedPreferences.getInstance();
    final realClientId = prefs.getInt('client_id') ?? clientId;

    final body = {
      'action': 'create_appointment',
      'client_id': realClientId.toString(),
      'employee_id': employeeId.toString(),
      'start_time': startTime,
      'end_time_expected': endTimeExpected,
      'service_ids': json.encode(serviceIds),
    };

    if (appointmentForName != null && appointmentForName.isNotEmpty) {
      body['appointment_for_name'] = appointmentForName;
    }

    final response = await http.post(
      Uri.parse('$_baseUrl/booking.php'),
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: body,
    );
    return json.decode(response.body);
  }

  static Future<Map<String, dynamic>> cancelAppointment({
    required int appointmentId,
    required int clientId,
  }) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/booking.php'),
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: {
        'action': 'cancel_appointment',
        'appointment_id': appointmentId.toString(),
        'client_id': clientId.toString(),
      },
    );
    return json.decode(response.body);
  }

  // ==========================================================
  // --- PAYMENT STATUS ---
  // ==========================================================
  static Future<Map<String, dynamic>> markAppointmentAsPaid(
      int appointmentId) async {
    final response = await http.post(
      Uri.parse('$_baseUrl/booking.php'),
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: {
        'action': 'mark_as_paid',
        'appointment_id': appointmentId.toString(),
      },
    );
    return json.decode(response.body);
  }
}
