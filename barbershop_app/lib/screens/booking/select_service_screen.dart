import 'package:flutter/material.dart';
import 'package:barbershop_app/api/api_service.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:table_calendar/table_calendar.dart';
import 'package:intl/intl.dart';
import 'package:shared_preferences/shared_preferences.dart'; // ✅ Import shared_preferences

class SelectServiceScreen extends StatefulWidget {
  const SelectServiceScreen({Key? key}) : super(key: key);

  @override
  _SelectServiceScreenState createState() => _SelectServiceScreenState();
}

class _SelectServiceScreenState extends State<SelectServiceScreen> {
  final PageController _pageController = PageController();
  int _currentPage = 0;

  // Data Holders
  List<dynamic> _services = [];
  List<dynamic> _team = [];
  List<dynamic> _availableSlots = [];

  // Selections
  final Set<int> _selectedServiceIds = {};
  int? _selectedBarberId;
  DateTime _selectedDay = DateTime.now();
  String? _selectedTimeSlot;

  // Appointment For Feature
  bool _isForSomeoneElse = false;
  final TextEditingController _appointmentForNameController = TextEditingController();

  // Loading States
  bool _isLoading = true;
  bool _isSlotsLoading = false;
  bool _isBooking = false;

  @override
  void initState() {
    super.initState();
    _fetchInitialData();
  }

  @override
  void dispose() {
    _appointmentForNameController.dispose();
    super.dispose();
  }

  Future<void> _fetchInitialData() async {
    try {
      final response = await ApiService.getHomeData();
      if (response['status'] == 'success') {
        setState(() {
          _services = response['data']['services'];
          _team = response['data']['team'];
          _isLoading = false;
        });
      } else {
        _showErrorSnackBar(response['message'] ?? 'Failed to load data.');
      }
    } catch (e) {
      _showErrorSnackBar('An error occurred. Please check your connection.');
    }
  }

  Future<void> _fetchAvailableSlots() async {
    if (_selectedBarberId == null) return;
    setState(() {
      _isSlotsLoading = true;
      _availableSlots = [];
      _selectedTimeSlot = null;
    });

    try {
      final formattedDate = DateFormat('yyyy-MM-dd').format(_selectedDay);
      final totalDuration = _selectedServiceIds.fold<int>(0, (sum, serviceId) {
        final service =
            _services.firstWhere((s) => s['service_id'] == serviceId);
        return sum + (service['service_duration'] as int);
      });

      final response = await ApiService.getAvailability(
        employeeId: _selectedBarberId!,
        date: formattedDate,
        totalDuration: totalDuration,
      );

      if (response['status'] == 'success') {
        setState(() {
          _availableSlots = response['available_slots'];
          _isSlotsLoading = false;
        });
      } else {
        setState(() => _isSlotsLoading = false);
        _showErrorSnackBar(
            response['message'] ?? 'Could not fetch time slots.');
      }
    } catch (e) {
      setState(() => _isSlotsLoading = false);
      _showErrorSnackBar('An error occurred while fetching time slots.');
    }
  }

  void _onNextPage() {
    // Validation before moving to the next page
    if (_currentPage == 0 && _selectedServiceIds.isEmpty) {
      _showErrorSnackBar("Please select at least one service.");
      return;
    }
    if (_currentPage == 1 && _selectedBarberId == null) {
      _showErrorSnackBar("Please choose a barber.");
      return;
    }
    if (_currentPage == 2 && _selectedTimeSlot == null) {
      _showErrorSnackBar("Please select an available time slot.");
      return;
    }

    // If moving from barber selection (page 1) to date/time (page 2), fetch slots
    if (_currentPage == 1) {
      _fetchAvailableSlots();
    }

    _pageController.nextPage(
      duration: const Duration(milliseconds: 300),
      curve: Curves.easeIn,
    );
  }

  Future<void> _confirmBooking() async {
    if (_isBooking) return;

    setState(() => _isBooking = true);

    try {
      // ✅ Get the logged-in client's ID from SharedPreferences
      final prefs = await SharedPreferences.getInstance();
      final clientId = prefs.getInt('client_id');
      if (clientId == null) {
        _showErrorSnackBar("You are not logged in. Please restart the app.");
        setState(() => _isBooking = false);
        return;
      }

      final totalDuration = _selectedServiceIds.fold<int>(0, (sum, serviceId) {
        final service =
            _services.firstWhere((s) => s['service_id'] == serviceId);
        return sum + (service['service_duration'] as int);
      });

      final startTime = DateFormat("yyyy-MM-dd HH:mm").parse(
          '${DateFormat('yyyy-MM-dd').format(_selectedDay)} $_selectedTimeSlot');
      final endTime = startTime.add(Duration(minutes: totalDuration));

      final response = await ApiService.createAppointment(
        clientId: clientId, // ✅ Use the actual client ID from storage
        employeeId: _selectedBarberId!,
        serviceIds: _selectedServiceIds.toList(),
        startTime: DateFormat("yyyy-MM-dd HH:mm:ss").format(startTime),
        endTimeExpected: DateFormat("yyyy-MM-dd HH:mm:ss").format(endTime),
        appointmentForName: _isForSomeoneElse ? _appointmentForNameController.text : null,
      );

      if (response['status'] == 'success') {
        _showSuccessDialog();
      } else {
        _showErrorSnackBar(response['message'] ?? "Booking failed.");
      }
    } catch (e) {
      _showErrorSnackBar("An unexpected error occurred during booking.");
    } finally {
      if (mounted) {
        setState(() => _isBooking = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF101010),
      appBar: AppBar(
        title: Text('Book an Appointment',
            style: GoogleFonts.bebasNeue(fontSize: 28)),
        backgroundColor: const Color(0xFF1a1a1a),
        leading: _currentPage == 0
            ? null
            : IconButton(
                icon: const Icon(Icons.arrow_back),
                onPressed: () => _pageController.previousPage(
                  duration: const Duration(milliseconds: 300),
                  curve: Curves.easeOut,
                ),
              ),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : Column(
              children: [
                _buildStepper(),
                Expanded(
                  child: PageView(
                    controller: _pageController,
                    onPageChanged: (page) =>
                        setState(() => _currentPage = page),
                    physics: const NeverScrollableScrollPhysics(),
                    children: [
                      _buildServiceSelectionPage(),
                      _buildBarberSelectionPage(),
                      _buildDateTimeSelectionPage(),
                      _buildConfirmationPage(),
                    ],
                  ),
                ),
              ],
            ),
    );
  }

  // --- UI WIDGETS ---

  Widget _buildStepper() {
    final steps = ['Services', 'Barber', 'Date & Time', 'Confirm'];
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 16),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceEvenly,
        children: List.generate(steps.length, (index) {
          final bool isActive = index <= _currentPage;
          return Column(
            children: [
              CircleAvatar(
                radius: 16,
                backgroundColor:
                    isActive ? Colors.amber[600] : Colors.grey[800],
                child: Text('${index + 1}',
                    style: TextStyle(
                        color: isActive ? Colors.black : Colors.white)),
              ),
              const SizedBox(height: 4),
              Text(steps[index],
                  style: TextStyle(
                      color: isActive ? Colors.white : Colors.grey,
                      fontSize: 12)),
            ],
          );
        }),
      ),
    );
  }

  Widget _buildServiceSelectionPage() {
    final Map<String, List> groupedServices = {};
    for (var service in _services) {
      String category = service['category_name'];
      if (!groupedServices.containsKey(category)) {
        groupedServices[category] = [];
      }
      groupedServices[category]!.add(service);
    }

    return Column(
      children: [
        Expanded(
          child: ListView(
            padding: const EdgeInsets.all(16),
            children: groupedServices.entries.map((entry) {
              return Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Padding(
                    padding: const EdgeInsets.only(top: 16.0, bottom: 8.0),
                    child: Text(entry.key.toUpperCase(),
                        style: GoogleFonts.montserrat(
                            color: Colors.white70,
                            fontWeight: FontWeight.bold)),
                  ),
                  ...entry.value.map((service) {
                    final bool isSelected =
                        _selectedServiceIds.contains(service['service_id']);
                    return Card(
                      color: isSelected
                          ? const Color(0xFF333333)
                          : const Color(0xFF1c1c1c),
                      child: CheckboxListTile(
                        value: isSelected,
                        onChanged: (bool? value) {
                          setState(() {
                            if (value == true) {
                              _selectedServiceIds.add(service['service_id']);
                            } else {
                              _selectedServiceIds.remove(service['service_id']);
                            }
                          });
                        },
                        title: Text(service['service_name'],
                            style: const TextStyle(color: Colors.white)),
                        subtitle: Text('RM${service['service_price']}',
                            style: TextStyle(color: Colors.amber[600])),
                        activeColor: Colors.amber[600],
                        checkColor: Colors.black,
                      ),
                    );
                  }).toList(),
                ],
              );
            }).toList(),
          ),
        ),
        _buildNextButton(),
      ],
    );
  }

  Widget _buildBarberSelectionPage() {
    return Column(
      children: [
        Expanded(
          child: ListView.builder(
            padding: const EdgeInsets.all(16),
            itemCount: _team.length,
            itemBuilder: (context, index) {
              final barber = _team[index];
              final imagePath = 'assets/images/team-${index + 1}.jpg';
              final bool isSelected =
                  _selectedBarberId == barber['employee_id'];

              return Card(
                color: isSelected
                    ? const Color(0xFF333333)
                    : const Color(0xFF1c1c1c),
                child: ListTile(
                  leading: CircleAvatar(backgroundImage: AssetImage(imagePath)),
                  title: Text('${barber['first_name']} ${barber['last_name']}',
                      style: const TextStyle(color: Colors.white)),
                  trailing: Radio<int>(
                    value: barber['employee_id'],
                    groupValue: _selectedBarberId,
                    onChanged: (int? value) {
                      setState(() => _selectedBarberId = value);
                    },
                    activeColor: Colors.amber[600],
                  ),
                  onTap: () {
                    setState(() => _selectedBarberId = barber['employee_id']);
                  },
                ),
              );
            },
          ),
        ),
        _buildNextButton(),
      ],
    );
  }

  Widget _buildDateTimeSelectionPage() {
    return Column(
      children: [
        _buildCalendar(),
        _buildTimeSlotGrid(),
        _buildNextButton(),
      ],
    );
  }

  Widget _buildCalendar() {
    return TableCalendar(
      firstDay: DateTime.now(),
      lastDay: DateTime.now().add(const Duration(days: 60)),
      focusedDay: _selectedDay,
      selectedDayPredicate: (day) => isSameDay(_selectedDay, day),
      onDaySelected: (selectedDay, focusedDay) {
        setState(() {
          _selectedDay = selectedDay;
        });
        _fetchAvailableSlots();
      },
      calendarStyle: CalendarStyle(
        defaultTextStyle: const TextStyle(color: Colors.white),
        weekendTextStyle: TextStyle(color: Colors.amber[200]!),
        selectedDecoration:
            BoxDecoration(color: Colors.amber[600]!, shape: BoxShape.circle),
        todayDecoration: BoxDecoration(
            color: Colors.white.withAlpha(70), shape: BoxShape.circle),
      ),
      headerStyle: const HeaderStyle(
        formatButtonVisible: false,
        titleCentered: true,
        titleTextStyle: TextStyle(color: Colors.white, fontSize: 18),
        leftChevronIcon: Icon(Icons.chevron_left, color: Colors.white),
        rightChevronIcon: Icon(Icons.chevron_right, color: Colors.white),
      ),
    );
  }

  Widget _buildTimeSlotGrid() {
    if (_isSlotsLoading) {
      return const Expanded(child: Center(child: CircularProgressIndicator()));
    }
    if (_availableSlots.isEmpty) {
      return const Expanded(
          child: Center(
              child: Text("No slots available for this day.",
                  style: TextStyle(color: Colors.white70))));
    }

    return Expanded(
      child: GridView.builder(
        padding: const EdgeInsets.all(16),
        gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: 4,
            childAspectRatio: 2.5,
            mainAxisSpacing: 10,
            crossAxisSpacing: 10),
        itemCount: _availableSlots.length,
        itemBuilder: (context, index) {
          final slot = _availableSlots[index];
          final isSelected = _selectedTimeSlot == slot;
          return GestureDetector(
            onTap: () => setState(() => _selectedTimeSlot = slot),
            child: Container(
              alignment: Alignment.center,
              decoration: BoxDecoration(
                color: isSelected ? Colors.amber[600] : const Color(0xFF1c1c1c),
                borderRadius: BorderRadius.circular(8),
              ),
              child: Text(slot,
                  style: TextStyle(
                      color: isSelected ? Colors.black : Colors.white)),
            ),
          );
        },
      ),
    );
  }

  Widget _buildConfirmationPage() {
    final barber = _team.firstWhere(
        (b) => b['employee_id'] == _selectedBarberId,
        orElse: () => null);
    final services = _services
        .where((s) => _selectedServiceIds.contains(s['service_id']))
        .toList();
    final totalPrice = services.fold<double>(
        0.0, (sum, item) => sum + double.parse(item['service_price']));

    if (barber == null) {
      return const Center(
          child: Text("Something went wrong. Please go back.",
              style: TextStyle(color: Colors.white)));
    }

    return SingleChildScrollView(
      padding: const EdgeInsets.all(24),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          _buildConfirmationDetail(
              "Barber:", '${barber['first_name']} ${barber['last_name']}'),
          _buildConfirmationDetail(
              "Date:", DateFormat('EEEE, MMMM d, yyyy').format(_selectedDay)),
          _buildConfirmationDetail("Time:", _selectedTimeSlot ?? 'N/A'),
          const Divider(color: Colors.white24, height: 40),
          Text("Selected Services",
              style: GoogleFonts.montserrat(
                  color: Colors.white,
                  fontSize: 18,
                  fontWeight: FontWeight.bold)),
          const SizedBox(height: 10),
          ...services
              .map((s) => ListTile(
                    title: Text(s['service_name'],
                        style: const TextStyle(color: Colors.white70)),
                    trailing: Text('RM${s['service_price']}',
                        style: const TextStyle(color: Colors.white70)),
                  ))
              .toList(),
          const Divider(color: Colors.white24, height: 40),
          _buildConfirmationDetail(
              "Total Price:", 'RM${totalPrice.toStringAsFixed(2)}',
              isTotal: true),
          const SizedBox(height: 30),

          // Appointment For Section
          Card(
            color: const Color(0xFF1c1c1c),
            child: Padding(
              padding: const EdgeInsets.all(16.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text("Is this booking for yourself?",
                      style: GoogleFonts.montserrat(
                          color: Colors.white,
                          fontSize: 16,
                          fontWeight: FontWeight.w600)),
                  const SizedBox(height: 12),
                  RadioListTile<bool>(
                    title: const Text("Yes, for myself",
                        style: TextStyle(color: Colors.white70)),
                    value: false,
                    groupValue: _isForSomeoneElse,
                    onChanged: (value) => setState(() {
                      _isForSomeoneElse = value!;
                      if (!value) _appointmentForNameController.clear();
                    }),
                    activeColor: Colors.amber[600],
                    contentPadding: EdgeInsets.zero,
                  ),
                  RadioListTile<bool>(
                    title: const Text("No, for someone else",
                        style: TextStyle(color: Colors.white70)),
                    value: true,
                    groupValue: _isForSomeoneElse,
                    onChanged: (value) => setState(() => _isForSomeoneElse = value!),
                    activeColor: Colors.amber[600],
                    contentPadding: EdgeInsets.zero,
                  ),
                  if (_isForSomeoneElse) ...[
                    const SizedBox(height: 16),
                    TextField(
                      controller: _appointmentForNameController,
                      style: const TextStyle(color: Colors.white),
                      decoration: InputDecoration(
                        labelText: "Name for this booking",
                        labelStyle: const TextStyle(color: Colors.white70),
                        hintText: "Enter the person's name",
                        hintStyle: const TextStyle(color: Colors.white38),
                        filled: true,
                        fillColor: const Color(0xFF2c2c2c),
                        border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(8),
                            borderSide: BorderSide.none),
                        focusedBorder: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(8),
                            borderSide: BorderSide(color: Colors.amber[600]!)),
                      ),
                    ),
                  ],
                ],
              ),
            ),
          ),
          const SizedBox(height: 30),

          _isBooking
              ? const Center(child: CircularProgressIndicator())
              : SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    onPressed: _confirmBooking,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.amber[600],
                      foregroundColor: Colors.black,
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(30)),
                    ),
                    child: const Text('Confirm & Book Now'),
                  ),
                ),
        ],
      ),
    );
  }

  Widget _buildConfirmationDetail(String label, String value,
      {bool isTotal = false}) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label,
              style:
                  GoogleFonts.montserrat(color: Colors.white70, fontSize: 16)),
          Text(value,
              style: GoogleFonts.montserrat(
                  color: Colors.white,
                  fontSize: isTotal ? 22 : 16,
                  fontWeight: isTotal ? FontWeight.bold : FontWeight.normal)),
        ],
      ),
    );
  }

  Widget _buildNextButton() {
    return Padding(
      padding: const EdgeInsets.all(16.0),
      child: SizedBox(
        width: double.infinity,
        child: ElevatedButton(
          onPressed: _onNextPage,
          style: ElevatedButton.styleFrom(
            backgroundColor: Colors.white,
            foregroundColor: Colors.black,
            padding: const EdgeInsets.symmetric(vertical: 16),
            shape:
                RoundedRectangleBorder(borderRadius: BorderRadius.circular(30)),
          ),
          child: Text(_currentPage < 3 ? 'Next' : 'Review Appointment'),
        ),
      ),
    );
  }

  void _showErrorSnackBar(String message) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(
      content: Text(message),
      backgroundColor: Colors.red,
    ));
  }

  void _showSuccessDialog() {
    if (!mounted) return;
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        backgroundColor: const Color(0xFF1c1c1c),
        title: const Text('Success!', style: TextStyle(color: Colors.white)),
        content: const Text('Your appointment has been booked successfully.',
            style: TextStyle(color: Colors.white70)),
        actions: [
          TextButton(
            onPressed: () {
              Navigator.of(ctx).pop(); // Close the dialog
              // Reset the state and go back to the first page
              setState(() {
                _selectedServiceIds.clear();
                _selectedBarberId = null;
                _selectedTimeSlot = null;
                _isForSomeoneElse = false;
                _appointmentForNameController.clear();
                _pageController.jumpToPage(0);
              });
            },
            child: Text('OK', style: TextStyle(color: Colors.amber[600])),
          ),
        ],
      ),
    );
  }
}
