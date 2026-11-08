import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class AbsenEkskulScreen extends StatefulWidget {
  final ApiService api;
  final Map<String, dynamic> user;

  const AbsenEkskulScreen({super.key, required this.api, required this.user});

  @override
  State<AbsenEkskulScreen> createState() => _AbsenEkskulScreenState();
}

class _AbsenEkskulScreenState extends State<AbsenEkskulScreen> {
  String? _scanResult;
  bool _isProcessing = false;

  void _showScanModal() {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) => Container(
        height: MediaQuery.of(context).size.height * 0.7,
        decoration: BoxDecoration(
          color: Colors.grey.shade900,
          borderRadius: const BorderRadius.vertical(top: Radius.circular(20)),
        ),
        child: Column(
          children: [
            // Header
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Row(
                    children: [
                      const Icon(Icons.qr_code_scanner, color: Colors.white),
                      const SizedBox(width: 12),
                      const Text(
                        'Scan QR Absensi',
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ],
                  ),
                  IconButton(
                    icon: const Icon(Icons.close, color: Colors.white),
                    onPressed: () => Navigator.pop(context),
                  ),
                ],
              ),
            ),
            const Divider(color: Colors.white24, height: 1),

            // Scanner
            Expanded(
              child: Stack(
                children: [
                  Container(
                    color: Colors.black,
                    child: const Center(
                      child: Text(
                        'Kamera dinonaktifkan sementara\n(Simulator Mode)',
                        textAlign: TextAlign.center,
                        style: TextStyle(color: Colors.white70),
                      ),
                    ),
                  ),
                  Center(
                    child: Container(
                      width: 250,
                      height: 250,
                      decoration: BoxDecoration(
                        border: Border.all(color: Colors.white, width: 2),
                        borderRadius: BorderRadius.circular(12),
                      ),
                    ),
                  ),
                ],
              ),
            ),

            // Footer instruction
            Padding(
              padding: const EdgeInsets.all(20),
              child: Row(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Icon(Icons.info_outline, color: Colors.white54, size: 20),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Text(
                      'Arahkan kamera ke QR Code yang ditampilkan oleh guru pembina.',
                      style: TextStyle(color: Colors.white.withValues(alpha: 0.7)),
                    ),
                  ),
                ],
              ),
            ),
            SizedBox(height: MediaQuery.of(context).padding.bottom),
          ],
        ),
      ),
    );
  }

  void _handleScan(String result) async {
    if (_isProcessing) return;
    
    // Tutup scanner
    Navigator.pop(context);
    
    setState(() {
      _scanResult = result;
      _isProcessing = true;
    });

    // TODO: Connect to actual API endpoint
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text('Processing QR: $result')),
    );

    await Future.delayed(const Duration(seconds: 1));

    setState(() {
      _isProcessing = false;
    });
  }

  @override
  Widget build(BuildContext context) {
    final now = DateTime.now();
    final formattedDate = DateFormat('dd MMM yyyy').format(now);
    final formattedTime = DateFormat('HH:mm').format(now);
    final nama = widget.user['nama'] ?? '-';
    final nim = widget.user['nim'] ?? widget.user['username'] ?? '-';
    final rombel = widget.user['rombel_nama'] ?? '-';

    return Scaffold(
      appBar: AppBar(
        title: const Text('Absensi Ekskul', style: TextStyle(color: Colors.black)),
        backgroundColor: Colors.transparent,
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.black),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                const Icon(Icons.check_circle_outline, color: Colors.blue, size: 28),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Absensi Ekskul',
                        style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        'Absensi kehadiran ekskul hari ini',
                        style: TextStyle(color: Colors.grey.shade600),
                      ),
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                  decoration: BoxDecoration(
                    color: AppColors.primary,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Row(
                    children: [
                      const Icon(Icons.calendar_month, color: Colors.white, size: 16),
                      const SizedBox(width: 8),
                      Text(
                        formattedDate,
                        style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 24),
            
            // Student Card
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                color: const Color(0xFF1E3A8A), // Dark blue like screenshot
                borderRadius: BorderRadius.circular(16),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      const Icon(Icons.account_circle_outlined, color: Colors.white, size: 24),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Text(
                          nama.toUpperCase(),
                          style: const TextStyle(
                            color: Colors.white,
                            fontSize: 16,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      const Icon(Icons.business, color: Colors.white54, size: 16),
                      const SizedBox(width: 6),
                      Text(
                        rombel,
                        style: const TextStyle(color: Colors.white70),
                      ),
                      const SizedBox(width: 12),
                      const Text('|', style: TextStyle(color: Colors.white30)),
                      const SizedBox(width: 12),
                      const Icon(Icons.badge_outlined, color: Colors.white54, size: 16),
                      const SizedBox(width: 6),
                      Text(
                        'NIM: $nim',
                        style: const TextStyle(color: Colors.white70),
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),
                  Container(
                    width: 120,
                    height: 28,
                    decoration: BoxDecoration(
                      color: Colors.white.withValues(alpha: 0.2),
                      borderRadius: BorderRadius.circular(8),
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 24),

            // Scan Button
            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                onPressed: _showScanModal,
                icon: const Icon(Icons.camera_alt),
                label: const Text(
                  'Buka Kamera & Scan QR Absensi',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF4C1D95), // Deep purple
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
              ),
            ),

            if (_scanResult != null) ...[
              const SizedBox(height: 24),
              Text('Hasil Scan: $_scanResult'),
            ],
          ],
        ),
      ),
    );
  }
}
