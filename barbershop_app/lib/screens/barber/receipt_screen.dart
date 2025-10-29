import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';

class ReceiptScreen extends StatelessWidget {
  final Map<String, dynamic> receiptData;

  const ReceiptScreen({Key? key, required this.receiptData}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    final List<String> serviceNames =
        List<String>.from(receiptData['service_names'] ?? []);
    final List<String> servicePrices =
        List<String>.from(receiptData['service_prices'] ?? []);
    final totalPrice = receiptData['total_price']?.toString() ?? '0.00';
    final appointmentTime =
        DateFormat("yyyy-MM-dd HH:mm:ss").parse(receiptData['start_time']);

    return Scaffold(
      backgroundColor: const Color(0xFF0f0f0f),
      appBar: AppBar(
        title: const Text('Appointment Receipt'),
        backgroundColor: const Color(0xFF1c1c1c),
      ),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Card(
          color: const Color(0xFF1c1c1c),
          shape:
              RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          child: Padding(
            padding: const EdgeInsets.all(20.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisSize: MainAxisSize.min,
              children: [
                Center(
                  child: Text(
                    'RECEIPT',
                    style: GoogleFonts.montserrat(
                      fontSize: 24,
                      fontWeight: FontWeight.bold,
                      letterSpacing: 2,
                    ),
                  ),
                ),
                const SizedBox(height: 10),
                Center(
                  child: Text(
                    'Appointment #${receiptData['appointment_id']}',
                    style: GoogleFonts.montserrat(color: Colors.white70),
                  ),
                ),
                const Divider(color: Colors.white24, height: 40),
                _buildInfoRow('Client:',
                    '${receiptData['client_first_name']} ${receiptData['client_last_name']}'),
                _buildInfoRow('Barber:',
                    '${receiptData['employee_first_name']} ${receiptData['employee_last_name']}'),
                _buildInfoRow('Date:',
                    DateFormat('EEEE, MMM d, yyyy').format(appointmentTime)),
                const SizedBox(height: 20),
                Text(
                  'Services Rendered:',
                  style: GoogleFonts.montserrat(
                      fontWeight: FontWeight.bold, fontSize: 16),
                ),
                const Divider(color: Colors.white24),
                for (int i = 0; i < serviceNames.length; i++)
                  _buildServiceRow(serviceNames[i], servicePrices[i]),
                const Divider(color: Colors.white24),
                const SizedBox(height: 10),
                Row(
                  mainAxisAlignment: MainAxisAlignment.end,
                  children: [
                    Text(
                      'Total:',
                      style: GoogleFonts.montserrat(
                          fontWeight: FontWeight.bold, fontSize: 18),
                    ),
                    const SizedBox(width: 20),
                    Text(
                      'RM $totalPrice',
                      style: GoogleFonts.montserrat(
                          fontWeight: FontWeight.bold,
                          fontSize: 20,
                          color: Colors.greenAccent),
                    ),
                  ],
                ),
                const Spacer(),
                Center(
                    child: Text("Thank you for your business!",
                        style: GoogleFonts.montserrat(color: Colors.white70))),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildInfoRow(String title, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(title, style: GoogleFonts.montserrat(color: Colors.white70)),
          Text(value,
              style: GoogleFonts.montserrat(fontWeight: FontWeight.bold)),
        ],
      ),
    );
  }

  Widget _buildServiceRow(String name, String price) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 6.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(name, style: GoogleFonts.montserrat()),
          Text('RM $price', style: GoogleFonts.montserrat()),
        ],
      ),
    );
  }
}
