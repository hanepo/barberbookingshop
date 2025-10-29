import 'package:barbershop_app/screens/auth/login_screen.dart';
import 'package:barbershop_app/screens/barber/receipt_screen.dart';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:barbershop_app/api/api_service.dart';

class BarberDashboardScreen extends StatefulWidget {
  const BarberDashboardScreen({Key? key}) : super(key: key);

  @override
  _BarberDashboardScreenState createState() => _BarberDashboardScreenState();
}

class _BarberDashboardScreenState extends State<BarberDashboardScreen>
    with SingleTickerProviderStateMixin {
  String _employeeName = 'Barber';
  int? _employeeId;
  Future<List<Map<String, dynamic>>>? _appointmentsFuture;

  final Set<int> _paidAppointmentIds = {};

  late TabController _tabController;
  DateTime _selectedDate = DateTime.now();

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 3, vsync: this);
    _tabController.addListener(() {
      if (_tabController.indexIsChanging) {
        _onTabChanged();
      }
    });
    _loadData();
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  void _onTabChanged() {
    setState(() {
      if (_tabController.index == 0) {
        // Today tab
        _selectedDate = DateTime.now();
        _fetchAppointments();
      } else if (_tabController.index == 1) {
        // Upcoming tab
        _fetchUpcomingAppointments();
      } else {
        // History tab
        _fetchHistoryAppointments();
      }
    });
  }

  Future<void> _loadData() async {
    final prefs = await SharedPreferences.getInstance();
    if (mounted) {
      _employeeId = prefs.getInt('employee_id');
      _employeeName = prefs.getString('employee_name') ?? 'Barber';
      _fetchAppointments();
    }
  }

  void _fetchAppointments() {
    if (_employeeId == null) return;
    setState(() {
      _appointmentsFuture =
          ApiService.getEmployeeAppointments(_employeeId!, _selectedDate)
              .then((response) {
        if (response['status'] == 'success') {
          return List<Map<String, dynamic>>.from(response['appointments']);
        } else {
          throw Exception(response['message']);
        }
      });
    });
  }

  void _fetchUpcomingAppointments() {
    if (_employeeId == null) return;
    setState(() {
      _appointmentsFuture = _fetchMultipleDays(7, future: true);
    });
  }

  void _fetchHistoryAppointments() {
    if (_employeeId == null) return;
    setState(() {
      _appointmentsFuture = _fetchMultipleDays(30, future: false);
    });
  }

  Future<List<Map<String, dynamic>>> _fetchMultipleDays(int days,
      {required bool future}) async {
    List<Map<String, dynamic>> allAppointments = [];
    DateTime startDate = future
        ? DateTime.now()
        : DateTime.now().subtract(Duration(days: days));

    for (int i = 0; i <= days; i++) {
      DateTime date = future
          ? startDate.add(Duration(days: i))
          : startDate.add(Duration(days: i));

      try {
        final response =
            await ApiService.getEmployeeAppointments(_employeeId!, date);
        if (response['status'] == 'success') {
          List<Map<String, dynamic>> dayAppointments =
              List<Map<String, dynamic>>.from(response['appointments']);

          // For history, only show completed (paid) appointments
          if (!future) {
            dayAppointments = dayAppointments
                .where((a) => a['paid'].toString() == '1')
                .toList();
          }

          allAppointments.addAll(dayAppointments);
        }
      } catch (e) {
        // Continue with other days even if one fails
      }
    }

    // Sort by start_time
    allAppointments.sort((a, b) {
      DateTime dateA =
          DateFormat("yyyy-MM-dd HH:mm:ss").parse(a['start_time']);
      DateTime dateB =
          DateFormat("yyyy-MM-dd HH:mm:ss").parse(b['start_time']);
      return future ? dateA.compareTo(dateB) : dateB.compareTo(dateA);
    });

    return allAppointments;
  }

  Future<void> _markAsPaidAndShowReceipt(int appointmentId) async {
    try {
      final markResponse =
          await ApiService.markAppointmentAsPaid(appointmentId);
      if (markResponse['status'] == 'success') {
        final receiptResponse = await ApiService.getReceiptData(appointmentId);
        if (receiptResponse['status'] == 'success' && mounted) {
          setState(() {
            _paidAppointmentIds.add(appointmentId);
          });
          Navigator.of(context).push(
            MaterialPageRoute(
                builder: (context) =>
                    ReceiptScreen(receiptData: receiptResponse['data'])),
          );
          // Refresh the list
          _onTabChanged();
        } else {
          throw Exception(
              receiptResponse['message'] ?? 'Failed to fetch receipt data.');
        }
      } else {
        throw Exception(markResponse['message'] ?? 'Failed to mark as paid.');
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: $e'), backgroundColor: Colors.red),
        );
      }
    }
  }

  void _showClientDetailsDialog(Map<String, dynamic> appointment) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        backgroundColor: const Color(0xFF1c1c1c),
        title: const Text('Client Details',
            style: TextStyle(color: Colors.white)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
                'Name: ${appointment['client_first_name']} ${appointment['client_last_name']}',
                style: const TextStyle(color: Colors.white70)),
            const SizedBox(height: 8),
            Text('Phone: ${appointment['phone_number']}',
                style: const TextStyle(color: Colors.white70)),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(context).pop(),
            child: Text('Close', style: TextStyle(color: Colors.amber[600])),
          ),
        ],
      ),
    );
  }

  Future<void> _logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.clear();
    if (mounted) {
      Navigator.of(context).pushAndRemoveUntil(
        MaterialPageRoute(builder: (context) => const LoginScreen()),
        (route) => false,
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF0f0f0f),
      appBar: AppBar(
        backgroundColor: const Color(0xFF0b0b0b),
        elevation: 0,
        title: Text("Appointments",
            style: GoogleFonts.montserrat(fontWeight: FontWeight.bold)),
        actions: [
          IconButton(
              onPressed: _logout,
              icon: const Icon(Icons.logout),
              tooltip: 'Logout')
        ],
        bottom: TabBar(
          controller: _tabController,
          indicatorColor: Colors.amber[600],
          labelColor: Colors.amber[600],
          unselectedLabelColor: Colors.white70,
          tabs: const [
            Tab(text: "Today"),
            Tab(text: "Upcoming"),
            Tab(text: "History"),
          ],
        ),
      ),
      body: Column(
        children: [
          _buildHeader(),
          Expanded(
            child: RefreshIndicator(
              onRefresh: () async => _onTabChanged(),
              child: FutureBuilder<List<Map<String, dynamic>>>(
                future: _appointmentsFuture,
                builder: (context, snapshot) {
                  if (snapshot.connectionState == ConnectionState.waiting) {
                    return const Center(child: CircularProgressIndicator());
                  }
                  if (snapshot.hasError) {
                    return Center(
                        child: Text("Error: ${snapshot.error}",
                            style: const TextStyle(color: Colors.white70)));
                  }
                  if (!snapshot.hasData || snapshot.data!.isEmpty) {
                    return Center(
                        child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Icon(Icons.event_busy,
                            size: 64, color: Colors.white24),
                        const SizedBox(height: 16),
                        Text(_getEmptyMessage(),
                            style: const TextStyle(color: Colors.white70)),
                      ],
                    ));
                  }
                  final appointments = snapshot.data!;
                  return Column(
                    children: [
                      _buildStatsRow(appointments),
                      Expanded(child: _buildAppointmentsList(appointments)),
                    ],
                  );
                },
              ),
            ),
          ),
        ],
      ),
    );
  }

  String _getEmptyMessage() {
    if (_tabController.index == 0) {
      return "No appointments for today.";
    } else if (_tabController.index == 1) {
      return "No upcoming appointments.";
    } else {
      return "No completed appointments in history.";
    }
  }

  Widget _buildHeader() {
    return Padding(
      padding: const EdgeInsets.all(14.0),
      child: Row(
        children: [
          const CircleAvatar(
            radius: 24,
            backgroundImage: AssetImage('assets/images/team-1.jpg'),
          ),
          const SizedBox(width: 12),
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                'Welcome Back,',
                style:
                    GoogleFonts.montserrat(color: Colors.white70, fontSize: 14),
              ),
              Text(
                _employeeName,
                style: GoogleFonts.montserrat(
                    fontWeight: FontWeight.bold,
                    fontSize: 18,
                    color: Colors.white),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildStatsRow(List<Map<String, dynamic>> appointments) {
    final upcomingCount = appointments
        .where((a) =>
            a['paid'].toString() == '0' && a['canceled'].toString() == '0')
        .length;
    final completedCount =
        appointments.where((a) => a['paid'].toString() == '1').length;

    return Padding(
      padding: const EdgeInsets.fromLTRB(14.0, 0, 14.0, 14.0),
      child: Row(
        children: [
          Expanded(
            child: _buildStatCard(
              'Upcoming',
              upcomingCount.toString(),
              Colors.blue,
              Icons.calendar_today,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: _buildStatCard(
              'Completed',
              completedCount.toString(),
              Colors.green,
              Icons.check_circle,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildStatCard(
      String title, String value, Color color, IconData icon) {
    return Container(
      decoration: BoxDecoration(
        color: const Color(0xFF1c1c1c),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Row(
          children: [
            Icon(icon, size: 24, color: color),
            const SizedBox(width: 12),
            Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: GoogleFonts.montserrat(
                      color: Colors.white70, fontSize: 14),
                ),
                const SizedBox(height: 4),
                Text(
                  value,
                  style: GoogleFonts.montserrat(
                      color: Colors.white,
                      fontSize: 22,
                      fontWeight: FontWeight.bold),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildAppointmentsList(List<Map<String, dynamic>> appointments) {
    return ListView.builder(
      padding: const EdgeInsets.symmetric(horizontal: 8.0),
      itemCount: appointments.length,
      itemBuilder: (context, index) {
        final appt = appointments[index];
        final appointmentId = int.parse(appt['appointment_id'].toString());
        final startTime =
            DateFormat("yyyy-MM-dd HH:mm:ss").parse(appt['start_time']);
        final bool isPaid = appt['paid'].toString() == '1' ||
            _paidAppointmentIds.contains(appointmentId);
        final bool isCanceled = appt['canceled']?.toString() == '1';

        return Card(
          color: const Color(0xFF1c1c1c),
          margin: const EdgeInsets.symmetric(vertical: 6, horizontal: 6),
          child: ListTile(
            contentPadding:
                const EdgeInsets.symmetric(vertical: 12, horizontal: 16),
            leading: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Container(
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    color: isPaid
                        ? Colors.green.withAlpha(50)
                        : isCanceled
                            ? Colors.red.withAlpha(50)
                            : Colors.blue.withAlpha(50),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Text(
                    DateFormat('MMM\nd').format(startTime),
                    textAlign: TextAlign.center,
                    style: TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.bold,
                        color: isPaid
                            ? Colors.greenAccent
                            : isCanceled
                                ? Colors.redAccent
                                : Colors.blueAccent),
                  ),
                ),
              ],
            ),
            title: Row(
              children: [
                Expanded(
                  child: Text(
                      '${appt['client_first_name']} ${appt['client_last_name']}',
                      style: const TextStyle(
                          color: Colors.white, fontWeight: FontWeight.bold)),
                ),
                Text(
                  DateFormat('h:mm a').format(startTime),
                  style: const TextStyle(color: Colors.white70, fontSize: 12),
                ),
              ],
            ),
            subtitle: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const SizedBox(height: 4),
                Text(
                  appt['services_booked'] ?? 'No services listed',
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(color: Colors.white60),
                ),
                const SizedBox(height: 4),
                Text(
                  DateFormat('EEEE, MMM d, yyyy').format(startTime),
                  style: const TextStyle(color: Colors.white38, fontSize: 11),
                ),
              ],
            ),
            trailing: isPaid
                ? const Chip(
                    label: Text('Paid', style: TextStyle(fontSize: 11)),
                    backgroundColor: Colors.green,
                    padding: EdgeInsets.symmetric(horizontal: 8),
                  )
                : isCanceled
                    ? const Chip(
                        label: Text('Canceled', style: TextStyle(fontSize: 11)),
                        backgroundColor: Colors.red,
                        padding: EdgeInsets.symmetric(horizontal: 8),
                      )
                    : ElevatedButton(
                        onPressed: () => _markAsPaidAndShowReceipt(appointmentId),
                        style: ElevatedButton.styleFrom(
                            backgroundColor: Colors.green),
                        child: const Text('Complete'),
                      ),
            onTap: () => _showClientDetailsDialog(appt),
          ),
        );
      },
    );
  }
}
