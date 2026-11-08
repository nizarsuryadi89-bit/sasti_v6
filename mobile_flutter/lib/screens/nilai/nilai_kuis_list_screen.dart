import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

import 'nilai_siswa_list_screen.dart';

class NilaiKuisListScreen extends StatefulWidget {
  final ApiService api;
  final dynamic jadwalInfo;

  const NilaiKuisListScreen({super.key, required this.api, required this.jadwalInfo});

  @override
  State<NilaiKuisListScreen> createState() => _NilaiKuisListScreenState();
}

class _NilaiKuisListScreenState extends State<NilaiKuisListScreen> {
  bool _isLoading = true;
  List<dynamic> _kuisList = [];
  String? _errorMessage;

  @override
  void initState() {
    super.initState();
    _fetchKuis();
  }

  @override
  void reassemble() {
    super.reassemble();
    _fetchKuis();
  }

  Future<void> _fetchKuis() async {
    try {
      final data = await widget.api.getKuis(widget.jadwalInfo['id'].toString());
      if (!mounted) return;
      if (data['success'] == true) {
        setState(() {
          _kuisList = data['data'] ?? [];
          _errorMessage = null;
          _isLoading = false;
        });
      } else {
        throw Exception(data['message'] ?? 'Gagal memuat kuis');
      }
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _errorMessage = e.toString().replaceFirst('Exception: ', '');
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final namaMapel = widget.jadwalInfo['nama_mapel'] ?? 'Kuis';
    final rombelNama = widget.jadwalInfo['rombel_nama'] ?? '';

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              namaMapel,
              style: GoogleFonts.plusJakartaSans(
                fontWeight: FontWeight.bold,
                fontSize: 18,
                color: Colors.white,
              ),
            ),
            if (rombelNama.isNotEmpty)
              Text(
                'Nilai Kelas: $rombelNama',
                style: GoogleFonts.plusJakartaSans(
                  fontWeight: FontWeight.w500,
                  fontSize: 12,
                  color: Colors.white.withValues(alpha: 0.85),
                ),
              ),
          ],
        ),
        backgroundColor: const Color(0xFF0F766E),
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_ios_new_rounded, color: Colors.white, size: 20),
          onPressed: () => Navigator.pop(context),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded, color: Colors.white),
            tooltip: 'Segarkan',
            onPressed: () {
              setState(() => _isLoading = true);
              _fetchKuis();
            },
          ),
        ],
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    if (_isLoading) {
      return const Center(
        child: CircularProgressIndicator(color: Color(0xFF0F766E)),
      );
    }

    if (_errorMessage != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(28.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Container(
                padding: const EdgeInsets.all(18),
                decoration: BoxDecoration(
                  color: Colors.red.shade50,
                  shape: BoxShape.circle,
                ),
                child: Icon(Icons.error_outline_rounded, size: 54, color: Colors.red.shade600),
              ),
              const SizedBox(height: 18),
              Text(
                'Gagal Memuat Kuis',
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 18,
                  fontWeight: FontWeight.bold,
                  color: const Color(0xFF1E293B),
                ),
              ),
              const SizedBox(height: 8),
              Text(
                _errorMessage!,
                textAlign: TextAlign.center,
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 14,
                  color: const Color(0xFF64748B),
                ),
              ),
              const SizedBox(height: 24),
              ElevatedButton.icon(
                onPressed: () {
                  setState(() {
                    _isLoading = true;
                    _errorMessage = null;
                  });
                  _fetchKuis();
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF0F766E),
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                ),
                icon: const Icon(Icons.refresh_rounded, size: 18),
                label: const Text('Coba Lagi', style: TextStyle(fontWeight: FontWeight.w600)),
              ),
            ],
          ),
        ),
      );
    }

    if (_kuisList.isEmpty) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(32),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Container(
                width: 90,
                height: 90,
                decoration: BoxDecoration(
                  color: const Color(0xFF0F766E).withValues(alpha: 0.08),
                  shape: BoxShape.circle,
                ),
                child: const Icon(
                  Icons.assignment_outlined,
                  size: 44,
                  color: Color(0xFF0F766E),
                ),
              ),
              const SizedBox(height: 20),
              Text(
                'Belum Ada Kuis',
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 18,
                  fontWeight: FontWeight.bold,
                  color: const Color(0xFF1E293B),
                ),
              ),
              const SizedBox(height: 8),
              Text(
                'Belum ada kuis atau evaluasi yang dibuat pada kelas ini.',
                textAlign: TextAlign.center,
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 13,
                  color: const Color(0xFF64748B),
                ),
              ),
            ],
          ),
        ),
      );
    }

    return RefreshIndicator(
      color: const Color(0xFF0F766E),
      onRefresh: _fetchKuis,
      child: ListView.builder(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 20),
        itemCount: _kuisList.length,
        itemBuilder: (context, index) {
          final kuis = _kuisList[index];

          final now = DateTime.now();
          DateTime? waktuMulai = kuis['waktu_mulai'] != null ? DateTime.tryParse(kuis['waktu_mulai']) : null;
          DateTime? waktuSelesai = kuis['waktu_selesai'] != null ? DateTime.tryParse(kuis['waktu_selesai']) : null;

          bool isAktif = false;
          bool isMendatang = false;
          bool isBerakhir = false;

          if (waktuMulai != null && waktuSelesai != null) {
            if (now.isBefore(waktuMulai)) {
              isMendatang = true;
            } else if (now.isAfter(waktuSelesai)) {
              isBerakhir = true;
            } else {
              isAktif = true;
            }
          }

          Color statusColor = const Color(0xFF64748B);
          String statusText = 'Tidak Aktif';
          IconData statusIcon = Icons.sensors_off_rounded;

          if (isAktif) {
            statusColor = const Color(0xFF10B981);
            statusText = 'Aktif';
            statusIcon = Icons.sensors_rounded;
          } else if (isMendatang) {
            statusColor = Colors.blue;
            statusText = 'Mendatang';
            statusIcon = Icons.event_rounded;
          } else if (isBerakhir) {
            statusColor = Colors.red;
            statusText = 'Berakhir';
            statusIcon = Icons.stop_circle_outlined;
          }

          return Container(
            margin: const EdgeInsets.only(bottom: 14),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(20),
              border: Border.all(color: const Color(0xFFE2E8F0)),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.03),
                  blurRadius: 10,
                  offset: const Offset(0, 4),
                ),
              ],
            ),
            child: Material(
              color: Colors.transparent,
              borderRadius: BorderRadius.circular(20),
              child: InkWell(
                borderRadius: BorderRadius.circular(20),
                onTap: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => NilaiSiswaListScreen(
                        api: widget.api,
                        kuisInfo: kuis,
                      ),
                    ),
                  );
                },
                child: Padding(
                  padding: const EdgeInsets.all(18.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Expanded(
                            child: Text(
                              kuis['judul'] ?? 'Kuis',
                              style: GoogleFonts.plusJakartaSans(
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                                color: const Color(0xFF0F172A),
                              ),
                            ),
                          ),
                          const SizedBox(width: 12),
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                            decoration: BoxDecoration(
                              color: statusColor.withValues(alpha: 0.12),
                              borderRadius: BorderRadius.circular(20),
                            ),
                            child: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                Icon(statusIcon, size: 13, color: statusColor),
                                const SizedBox(width: 4),
                                Text(
                                  statusText,
                                  style: TextStyle(
                                    color: statusColor,
                                    fontWeight: FontWeight.bold,
                                    fontSize: 11,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 12),
                      Row(
                        children: [
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                            decoration: BoxDecoration(
                              color: const Color(0xFFF1F5F9),
                              borderRadius: BorderRadius.circular(8),
                            ),
                            child: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                const Icon(Icons.timer_outlined, size: 14, color: Color(0xFF64748B)),
                                const SizedBox(width: 5),
                                Text(
                                  '${kuis['durasi_menit'] ?? '0'} Menit',
                                  style: GoogleFonts.plusJakartaSans(
                                    color: const Color(0xFF475569),
                                    fontWeight: FontWeight.w600,
                                    fontSize: 12,
                                  ),
                                ),
                              ],
                            ),
                          ),
                          const SizedBox(width: 10),
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                            decoration: BoxDecoration(
                              color: Colors.amber.shade50,
                              borderRadius: BorderRadius.circular(8),
                            ),
                            child: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                Icon(Icons.key_rounded, size: 14, color: Colors.amber.shade800),
                                const SizedBox(width: 5),
                                Text(
                                  'Token: ${kuis['token'] ?? '-'}',
                                  style: GoogleFonts.plusJakartaSans(
                                    color: Colors.amber.shade900,
                                    fontWeight: FontWeight.bold,
                                    fontSize: 12,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 12),
                      Row(
                        crossAxisAlignment: CrossAxisAlignment.center,
                        children: [
                          const Icon(Icons.calendar_today_rounded, size: 13, color: Color(0xFF0F766E)),
                          const SizedBox(width: 6),
                          Expanded(
                            child: Text(
                              '${_formatDate(kuis['waktu_mulai'])} - ${_formatDate(kuis['waktu_selesai'])}',
                              style: GoogleFonts.plusJakartaSans(
                                color: const Color(0xFF0F766E),
                                fontWeight: FontWeight.w500,
                                fontSize: 12,
                              ),
                            ),
                          ),
                          const Icon(Icons.arrow_forward_ios_rounded, size: 14, color: Color(0xFF94A3B8)),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ),
          );
        },
      ),
    );
  }

  String _formatDate(dynamic dateString) {
    if (dateString == null || dateString.toString().isEmpty || dateString == '0000-00-00 00:00:00') {
      return 'Tidak ditentukan';
    }
    try {
      final date = DateTime.parse(dateString.toString());
      return DateFormat('dd MMM yyyy, HH:mm').format(date);
    } catch (e) {
      return dateString.toString();
    }
  }
}
