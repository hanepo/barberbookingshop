import 'package:barbershop_app/screens/auth/login_screen.dart';
import 'package:flutter/material.dart';
import 'package:barbershop_app/api/api_service.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';
import 'package:shared_preferences/shared_preferences.dart';

class MyAppointmentsScreen extends StatefulWidget {
  const MyAppointmentsScreen({Key? key}) : super(key: key);

  @override
  _MyAppointmentsScreenState createState() => _MyAppointmentsScreenState();
}

class _MyAppointmentsScreenState extends State<MyAppointmentsScreen> {
  Future<Map<String, dynamic>>? _appointmentsFuture;
  int? _clientId;

  @override
  void initState() {
    super.initState();
    _refreshAppointments();
  }

  Future<void> _refreshAppointments() async {
    final prefs = await SharedPreferences.getInstance();
    final clientId = prefs.getInt('client_id');
    if (clientId != null) {
      setState(() {
        _clientId = clientId;
        _appointmentsFuture = ApiService.getMyAppointments(clientId);
      });
    }
  }

  Future<void> _logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('client_id');
    if (mounted) {
      Navigator.of(context).pushAndRemoveUntil(
        MaterialPageRoute(builder: (context) => const LoginScreen()),
        (Route<dynamic> route) => false,
      );
    }
  }

  Future<void> _cancelAppointment(int appointmentId) async {
    if (_clientId == null) return;

    final bool? confirm = await showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        backgroundColor: const Color(0xFF1c1c1c),
        title: const Text('Confirm Cancellation',
            style: TextStyle(color: Colors.white)),
        content: const Text('Are you sure you want to cancel this appointment?',
            style: TextStyle(color: Colors.white70)),
        actions: [
          TextButton(
            child: const Text('No'),
            onPressed: () => Navigator.of(ctx).pop(false),
          ),
          TextButton(
            child:
                Text('Yes, Cancel', style: TextStyle(color: Colors.red[400])),
            onPressed: () => Navigator.of(ctx).pop(true),
          ),
        ],
      ),
    );

    if (confirm == true) {
      try {
        final response = await ApiService.cancelAppointment(
            appointmentId: appointmentId, clientId: _clientId!);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(response['message']),
            backgroundColor:
                response['status'] == 'success' ? Colors.green : Colors.red,
          ),
        );
        if (response['status'] == 'success') {
          _refreshAppointments();
        }
      } catch (e) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('An error occurred. Please try again.')),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title:
            Text('My Appointments', style: GoogleFonts.bebasNeue(fontSize: 28)),
        backgroundColor: const Color(0xFF1a1a1a),
      ),
      body: RefreshIndicator(
        onRefresh: _refreshAppointments,
        child: FutureBuilder<Map<String, dynamic>>(
          future: _appointmentsFuture,
          builder: (context, snapshot) {
            if (snapshot.connectionState == ConnectionState.waiting) {
              return const Center(child: CircularProgressIndicator());
            } else if (snapshot.hasError) {
              return _buildErrorState('Failed to load appointments.');
            } else if (!snapshot.hasData ||
                snapshot.data!['status'] != 'success') {
              return _buildErrorState(snapshot.data?['message'] ??
                  'Could not retrieve appointments.');
            }

            final List appointments = snapshot.data!['appointments'];

            if (appointments.isEmpty) {
              return _buildErrorState('You have no appointments booked yet.');
            }

            return ListView.builder(
              padding: const EdgeInsets.all(16.0),
              itemCount: appointments.length,
              itemBuilder: (context, index) {
                return _buildAppointmentCard(appointments[index]);
              },
            );
          },
        ),
      ),
    );
  }

  Widget _buildErrorState(String message) {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Text(message, style: const TextStyle(color: Colors.white70)),
          const SizedBox(height: 10),
          ElevatedButton(
              onPressed: _refreshAppointments, child: const Text("Try Again"))
        ],
      ),
    );
  }

  Widget _buildAppointmentCard(Map<String, dynamic> appointment) {
    final startTime =
        DateFormat("yyyy-MM-dd HH:mm:ss").parse(appointment['start_time']);
    final dateBooked = appointment['date_created'] != null
        ? DateFormat("yyyy-MM-dd HH:mm:ss").parse(appointment['date_created'])
        : null;

    bool isCanceled = appointment['canceled'].toString() == '1';
    bool isPaid = appointment['paid'].toString() == '1';
    bool isUpcoming = !isCanceled && startTime.isAfter(DateTime.now());

    String statusText;
    Color statusColor;

    if (isCanceled) {
      statusText = 'Canceled';
      statusColor = Colors.red.shade400;
    } else if (isPaid) {
      statusText = 'Completed';
      statusColor = Colors.green.shade400;
    } else if (isUpcoming) {
      statusText = 'Upcoming';
      statusColor = Colors.blue.shade400;
    } else {
      statusText = 'Pending Payment';
      statusColor = Colors.orange.shade400;
    }

    // Get appointment_for_name or default to client name
    String appointmentFor = appointment['appointment_for_name'] != null &&
            appointment['appointment_for_name'].toString().isNotEmpty
        ? appointment['appointment_for_name']
        : '${appointment['client_first_name'] ?? ''} ${appointment['client_last_name'] ?? ''}';

    return Card(
      color: const Color(0xFF1c1c1c),
      margin: const EdgeInsets.only(bottom: 16),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                // Queue Number
                Container(
                  padding:
                      const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                  decoration: BoxDecoration(
                    color: Colors.amber[600],
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    'NT00${appointment['appointment_id']}',
                    style: const TextStyle(
                      color: Colors.black,
                      fontWeight: FontWeight.bold,
                      fontSize: 14,
                    ),
                  ),
                ),
                Container(
                  padding:
                      const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                  decoration: BoxDecoration(
                    color: statusColor,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Text(statusText,
                      style: const TextStyle(
                          color: Colors.white,
                          fontSize: 12,
                          fontWeight: FontWeight.bold)),
                )
              ],
            ),
            const Divider(color: Colors.white24, height: 24),

            // Date Booked
            if (dateBooked != null) ...[
              _buildDetailRow(Icons.calendar_today,
                  'Booked: ${DateFormat('MMM d, yyyy h:mm a').format(dateBooked)}'),
              const SizedBox(height: 8),
            ],

            // Appointment For
            _buildDetailRow(Icons.person, 'For: $appointmentFor'),
            const SizedBox(height: 8),

            // Appointment Date
            _buildDetailRow(Icons.event,
                'Appointment: ${DateFormat('EEEE, MMM d, yyyy').format(startTime)}'),
            const SizedBox(height: 8),

            // Appointment Time
            _buildDetailRow(Icons.access_time_filled_rounded,
                'Time: ${DateFormat('h:mm a').format(startTime)}'),
            const SizedBox(height: 8),

            // Barber
            _buildDetailRow(Icons.person_rounded,
                'Barber: ${appointment['employee_first_name']} ${appointment['employee_last_name']}'),
            const SizedBox(height: 8),

            // Services
            _buildDetailRow(Icons.content_cut_rounded,
                'Services: ${appointment['services_booked'] ?? 'N/A'}'),
            const SizedBox(height: 8),

            // Total Price
            _buildDetailRow(Icons.attach_money,
                'Total: RM ${appointment['total_price'] ?? '0.00'}'),
            const SizedBox(height: 8),

            // Payment Status
            Row(
              children: [
                Icon(
                  isPaid ? Icons.check_circle : Icons.pending,
                  color: isPaid ? Colors.green : Colors.orange,
                  size: 16,
                ),
                const SizedBox(width: 8),
                Text(
                  'Payment: ${isPaid ? "Paid" : "Not Yet"}',
                  style: TextStyle(
                    color: isPaid ? Colors.green : Colors.orange,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ],
            ),

            // Action Buttons
            if (isUpcoming || isPaid) ...[
              const Divider(color: Colors.white24, height: 24),
              Row(
                children: [
                  if (isUpcoming)
                    Expanded(
                      child: TextButton(
                        onPressed: () => _cancelAppointment(
                            int.parse(appointment['appointment_id'])),
                        style: TextButton.styleFrom(
                          foregroundColor: Colors.red[400],
                          backgroundColor: Colors.red.withOpacity(0.1),
                        ),
                        child: const Text('Cancel'),
                      ),
                    ),
                  if (isUpcoming && isPaid) const SizedBox(width: 8),
                  if (isPaid)
                    Expanded(
                      child: ElevatedButton.icon(
                        onPressed: () {
                          ScaffoldMessenger.of(context).showSnackBar(
                            const SnackBar(
                                content:
                                    Text('Receipt feature coming soon!')),
                          );
                        },
                        icon: const Icon(Icons.receipt, size: 18),
                        label: const Text('Receipt'),
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Colors.amber[600],
                          foregroundColor: Colors.black,
                        ),
                      ),
                    ),
                ],
              ),
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildDetailRow(IconData icon, String text) {
    return Row(
      children: [
        Icon(icon, color: Colors.white54, size: 16),
        const SizedBox(width: 8),
        Expanded(
            child: Text(text, style: const TextStyle(color: Colors.white70))),
      ],
    );
  }
}
