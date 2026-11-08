import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class NilaiSiswaListScreen extends StatefulWidget {
  final ApiService api;
  final dynamic kuisInfo;

  const NilaiSiswaListScreen({super.key, required this.api, required this.kuisInfo});

  @override
  State<NilaiSiswaListScreen> createState() => _NilaiSiswaListScreenState();
}

class _NilaiSiswaListScreenState extends State<NilaiSiswaListScreen> {
  bool _isLoading = true;
  List<dynamic> _siswaList = [];
  String? _errorMessage;

  @override
  void initState() {
    super.initState();
    _fetchNilai();
  }

  @override
  void reassemble() {
    super.reassemble();
    _fetchNilai();
  }

  Future<void> _fetchNilai() async {
    try {
      final res = await widget.api.getNilaiKuis(widget.kuisInfo['id'].toString());
      if (res['success'] == true) {
        setState(() {
          _siswaList = res['data'] ?? [];
          _isLoading = false;
        });
      } else {
        throw Exception(res['message'] ?? 'Gagal memuat nilai siswa');
      }
    } catch (e) {
      setState(() {
        _errorMessage = e.toString().replaceFirst('Exception: ', '');
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final judul = widget.kuisInfo['judul'] ?? 'Nilai Siswa';
    
    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: Text(
          judul,
          style: GoogleFonts.plusJakartaSans(
            fontWeight: FontWeight.bold,
            fontSize: 18,
            color: Colors.white,
          ),
        ),
        backgroundColor: const Color(0xFF0F766E),
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_ios_new_rounded, color: Colors.white, size: 20),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (_errorMessage != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, size: 60, color: AppColors.error),
              const SizedBox(height: 16),
              Text(
                _errorMessage!,
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 16, color: AppColors.textSub),
              ),
              const SizedBox(height: 24),
              ElevatedButton(
                onPressed: () {
                  setState(() {
                    _isLoading = true;
                    _errorMessage = null;
                  });
                  _fetchNilai();
                },
                child: const Text('Coba Lagi'),
              ),
            ],
          ),
        ),
      );
    }

    if (_siswaList.isEmpty) {
      return const Center(
        child: Text(
          'Belum ada siswa yang mengerjakan kuis ini.',
          style: TextStyle(color: AppColors.textSub, fontSize: 16),
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: _fetchNilai,
      child: ListView.builder(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 24),
        itemCount: _siswaList.length,
        itemBuilder: (context, index) {
          final siswa = _siswaList[index];
          
          final rank = index + 1;
          final nama = siswa['nama_siswa'] ?? 'Unknown';
          final nim = siswa['siswa_nim'] ?? '-';
          final skorRaw = siswa['skor']?.toString() ?? '0';
          final double skor = double.tryParse(skorRaw) ?? 0.0;
          final status = siswa['status'] ?? '';
          final isProses = status == 'proses';
          final isDiskualifikasi = status == 'diskualifikasi';

          DateTime? waktuMulai = siswa['waktu_mulai'] != null ? DateTime.tryParse(siswa['waktu_mulai']) : null;
          DateTime? waktuSelesai = siswa['waktu_selesai'] != null ? DateTime.tryParse(siswa['waktu_selesai']) : null;

          String waktuTeks = '-';
          String durasiTeks = '-';

          if (isProses) {
            waktuTeks = 'Berlangsung';
            durasiTeks = '-';
          } else if (waktuSelesai != null) {
            waktuTeks = DateFormat('dd/MM/yyyy HH:mm').format(waktuSelesai);
            if (waktuMulai != null) {
              final diff = waktuSelesai.difference(waktuMulai).inMinutes;
              durasiTeks = '$diff Menit';
            }
          }
          
          bool isLulus = skor >= 75;
          Color skorColor = isLulus ? AppColors.success : AppColors.error;
          
          return Card(
            margin: const EdgeInsets.only(bottom: 8),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            elevation: 0,
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 14.0, vertical: 12.0),
              child: Row(
                children: [
                  // Rank Badge
                  Container(
                    width: 32,
                    height: 32,
                    decoration: BoxDecoration(
                      color: rank <= 3 ? Colors.amber.withValues(alpha: 0.2) : Colors.grey.withValues(alpha: 0.1),
                      shape: BoxShape.circle,
                    ),
                    child: Center(
                      child: Text(
                        rank.toString(),
                        style: TextStyle(
                          fontWeight: FontWeight.bold,
                          color: rank <= 3 ? Colors.amber[700] : Colors.grey,
                          fontSize: 14,
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(width: 12),
                  
                  // Detail Siswa
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          nama,
                          style: const TextStyle(
                            fontSize: 15,
                            fontWeight: FontWeight.bold,
                            color: AppColors.textMain,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                        const SizedBox(height: 2),
                        Row(
                          children: [
                            const Icon(Icons.person_outline, size: 12, color: AppColors.textSub),
                            const SizedBox(width: 4),
                            Text(
                              nim,
                              style: const TextStyle(
                                fontSize: 12,
                                color: AppColors.textSub,
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 6),
                        Row(
                          children: [
                            const Icon(Icons.timer_outlined, size: 12, color: Colors.blue),
                            const SizedBox(width: 4),
                            Text(
                              durasiTeks,
                              style: const TextStyle(fontSize: 11, color: Colors.blue),
                            ),
                            const SizedBox(width: 10),
                            const Icon(Icons.check_circle_outline, size: 12, color: Colors.grey),
                            const SizedBox(width: 4),
                            Text(
                              waktuTeks,
                              style: const TextStyle(fontSize: 11, color: Colors.grey),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 12),
                  
                  // Skor
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.end,
                    children: [
                      if (isDiskualifikasi)
                        Container(
                          padding: const EdgeInsets.all(8),
                          decoration: BoxDecoration(
                            color: AppColors.error,
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: const Icon(Icons.warning_amber_rounded, color: Colors.white, size: 24),
                        )
                      else if (isProses)
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                          decoration: BoxDecoration(
                            color: Colors.amber.withValues(alpha: 0.2),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: const Text(
                            'PROSES',
                            style: TextStyle(
                              color: Colors.amber,
                              fontWeight: FontWeight.bold,
                              fontSize: 12,
                            ),
                          ),
                        )
                      else
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                          decoration: BoxDecoration(
                            color: skorColor.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(10),
                          ),
                          child: Text(
                            skor.toStringAsFixed(2),
                            style: TextStyle(
                              color: skorColor,
                              fontWeight: FontWeight.bold,
                              fontSize: 16,
                            ),
                          ),
                        ),
                      
                      const SizedBox(height: 4),
                      if (!isProses && !isDiskualifikasi)
                        Text(
                          isLulus ? 'LULUS' : 'REMIDI',
                          style: TextStyle(
                            color: skorColor,
                            fontWeight: FontWeight.bold,
                            fontSize: 9,
                          ),
                        ),
                      if (isDiskualifikasi)
                        const Text(
                          'DISKUALIFIKASI',
                          style: TextStyle(
                            color: AppColors.error,
                            fontWeight: FontWeight.bold,
                            fontSize: 10,
                          ),
                        ),
                    ],
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }
}
