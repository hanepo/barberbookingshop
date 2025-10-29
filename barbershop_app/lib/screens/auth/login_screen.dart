import 'package:flutter/material.dart';
import 'package:barbershop_app/api/api_service.dart';
import 'package:barbershop_app/screens/main_screen.dart';
import 'package:barbershop_app/screens/auth/register_screen.dart';
import 'package:barbershop_app/screens/barber/barber_dashboard_screen.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'dart:convert';
import 'package:http/http.dart' as http;

class LoginScreen extends StatefulWidget {
  const LoginScreen({Key? key}) : super(key: key);

  @override
  _LoginScreenState createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _formKey = GlobalKey<FormState>();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  bool _isLoading = false;
  bool _obscurePassword = true;

  Future<void> _loginUser() async {
    if (_formKey.currentState!.validate()) {
      setState(() {
        _isLoading = true;
      });

      String errorMessage =
          'An unknown error occurred. Please check your connection.';

      try {
        final http.Response response = await ApiService.login(
          _emailController.text,
          _passwordController.text,
        );

        // ✅ Attempt to decode, but catch if it fails
        try {
          final responseData = json.decode(response.body);
          if (responseData['status'] == 'success') {
            final prefs = await SharedPreferences.getInstance();
            final userType = responseData['user_type'];

            if (userType == 'client') {
              await prefs.setInt('client_id', responseData['user_id']);
              await prefs.setString('user_type', 'client');
              if (mounted) {
                Navigator.of(context).pushReplacement(
                  MaterialPageRoute(builder: (context) => const MainScreen()),
                );
              }
            } else if (userType == 'employee') {
              await prefs.setInt('employee_id', responseData['user_id']);
              await prefs.setString(
                  'employee_name', responseData['employee_name']);
              await prefs.setString('user_type', 'employee');
              if (mounted) {
                Navigator.of(context).pushReplacement(
                  MaterialPageRoute(
                      builder: (context) => const BarberDashboardScreen()),
                );
              }
            }
            return; // Exit after successful navigation
          } else {
            errorMessage = responseData['message'] ?? 'Invalid credentials.';
          }
        } on FormatException catch (_) {
          // ✅ This block runs if the response is NOT valid JSON
          debugPrint("--- SERVER ERROR (RAW RESPONSE) ---");
          debugPrint(response.body);
          debugPrint("---------------------------------");
          errorMessage =
              'The server returned an invalid response. Please check server logs.';
        }
      } catch (e) {
        errorMessage = 'Failed to connect. Is the server running?';
        debugPrint("Login Connection Error: $e");
      }

      // Show error message if login failed for any reason
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(errorMessage)),
        );
        setState(() {
          _isLoading = false;
        });
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF101010),
      body: Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24.0),
          child: Form(
            key: _formKey,
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Image.asset('assets/images/barbershop_logo.png', height: 100),
                const SizedBox(height: 40),
                TextFormField(
                  controller: _emailController,
                  decoration: _buildInputDecoration('Email'),
                  validator: (value) => value!.isEmpty || !value.contains('@')
                      ? 'Enter a valid email'
                      : null,
                  keyboardType: TextInputType.emailAddress,
                  style: const TextStyle(color: Colors.white),
                ),
                const SizedBox(height: 20),
                TextFormField(
                  controller: _passwordController,
                  decoration: _buildPasswordInputDecoration('Password', _obscurePassword, () {
                    setState(() {
                      _obscurePassword = !_obscurePassword;
                    });
                  }),
                  obscureText: _obscurePassword,
                  validator: (value) => value!.isEmpty
                      ? 'Password must be at least 6 characters'
                      : null,
                  style: const TextStyle(color: Colors.white),
                ),
                const SizedBox(height: 40),
                _isLoading
                    ? const CircularProgressIndicator()
                    : SizedBox(
                        width: double.infinity,
                        child: ElevatedButton(
                          onPressed: _loginUser,
                          style: ElevatedButton.styleFrom(
                            backgroundColor: Colors.white,
                            foregroundColor: Colors.black,
                            padding: const EdgeInsets.symmetric(vertical: 16),
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(30),
                            ),
                          ),
                          child: const Text('Login'),
                        ),
                      ),
                const SizedBox(height: 20),
                TextButton(
                  onPressed: () {
                    Navigator.of(context).push(MaterialPageRoute(
                        builder: (context) => const RegisterScreen()));
                  },
                  child: const Text(
                    'Don\'t have an account? Register',
                    style: TextStyle(color: Colors.white70),
                  ),
                )
              ],
            ),
          ),
        ),
      ),
    );
  }

  InputDecoration _buildInputDecoration(String label) {
    return InputDecoration(
      labelText: label,
      labelStyle: const TextStyle(color: Colors.white70),
      filled: true,
      fillColor: Colors.white.withAlpha(25), // Adjusted for better contrast
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(30),
        borderSide: BorderSide.none,
      ),
    );
  }

  InputDecoration _buildPasswordInputDecoration(String label, bool obscureText, VoidCallback onToggle) {
    return InputDecoration(
      labelText: label,
      labelStyle: const TextStyle(color: Colors.white70),
      filled: true,
      fillColor: Colors.white.withAlpha(25),
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(30),
        borderSide: BorderSide.none,
      ),
      suffixIcon: IconButton(
        icon: Icon(
          obscureText ? Icons.visibility_off : Icons.visibility,
          color: Colors.white70,
        ),
        onPressed: onToggle,
      ),
    );
  }
}
