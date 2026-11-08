import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';
import 'kuis_kerjakan_screen.dart';

class KuisListScreen extends StatefulWidget {
  final ApiService api;
  final dynamic jadwalInfo;

  const KuisListScreen({super.key, required this.api, required this.jadwalInfo});

  @override
  State<KuisListScreen> createState() => _KuisListScreenState();
}

class _KuisListScreenState extends State<KuisListScreen> {
  bool _isLoading = true;
  List<dynamic> _kuisList = [];
  String? _errorMessage;
  bool _isSiswa = false;

  @override
  void initState() {
    super.initState();
    _checkUserLevel();
    _fetchKuis();
  }

  Future<void> _checkUserLevel() async {
    final prefs = await SharedPreferences.getInstance();
    final userStr = prefs.getString('user');
    if (userStr != null) {
      try {
        final user = jsonDecode(userStr);
        if (mounted) {
          setState(() {
            _isSiswa = user['level'] == 'siswa';
          });
        }
      } catch (_) {}
    }
  }

  Future<void> _fetchKuis() async {
    try {
      final String targetId = widget.jadwalInfo['jadwal_ids']?.toString() ?? widget.jadwalInfo['id'].toString();
      final data = await widget.api.getKuis(targetId);
      if (data['success'] == true) {
        setState(() {
          _kuisList = data['data'] ?? [];
          _isLoading = false;
        });
      } else {
        throw Exception(data['message'] ?? 'Gagal memuat kuis');
      }
    } catch (e) {
      setState(() {
        _errorMessage = e.toString().replaceFirst('Exception: ', '');
        _isLoading = false;
      });
    }
  }

  void _showEditBottomSheet(BuildContext context, dynamic kuis) {
    final tokenController = TextEditingController(text: kuis['token'] ?? '');
    final durasiController = TextEditingController(text: kuis['durasi_menit']?.toString() ?? '');
    
    DateTime? waktuMulai = kuis['waktu_mulai'] != null ? DateTime.tryParse(kuis['waktu_mulai']) : null;
    DateTime? waktuSelesai = kuis['waktu_selesai'] != null ? DateTime.tryParse(kuis['waktu_selesai']) : null;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      useSafeArea: true,
      backgroundColor: Colors.transparent,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setModalState) {
            return Container(
              decoration: const BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
              ),
              padding: EdgeInsets.only(
                bottom: MediaQuery.of(context).viewInsets.bottom,
              ),
              child: ConstrainedBox(
                constraints: BoxConstraints(
                  maxHeight: MediaQuery.of(context).size.height * 0.85,
                ),
                child: SingleChildScrollView(
                  padding: const EdgeInsets.all(24.0),
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(
                            'Pengaturan Kuis',
                            style: GoogleFonts.outfit(
                              fontSize: 20,
                              fontWeight: FontWeight.bold,
                              color: AppColors.textMain,
                            ),
                          ),
                          IconButton(
                            icon: const Icon(Icons.close),
                            onPressed: () => Navigator.pop(context),
                          ),
                        ],
                      ),
                      const SizedBox(height: 16),
                      Text(
                        kuis['judul'] ?? 'Kuis',
                        style: const TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                          color: AppColors.primary,
                        ),
                      ),
                      const Divider(height: 32),
                      
                      // Token
                      const Text('Token Kuis', style: TextStyle(fontWeight: FontWeight.bold)),
                      const SizedBox(height: 8),
                      TextField(
                        controller: tokenController,
                        decoration: InputDecoration(
                          hintText: 'Masukkan Token',
                          prefixIcon: const Icon(Icons.key, color: Colors.grey),
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(12),
                            borderSide: BorderSide(color: Colors.grey.withValues(alpha: 0.3)),
                          ),
                          filled: true,
                          fillColor: AppColors.background,
                        ),
                      ),
                      const SizedBox(height: 16),

                      // Durasi
                      const Text('Durasi (Menit)', style: TextStyle(fontWeight: FontWeight.bold)),
                      const SizedBox(height: 8),
                      TextField(
                        controller: durasiController,
                        keyboardType: TextInputType.number,
                        decoration: InputDecoration(
                          hintText: 'Contoh: 30',
                          prefixIcon: const Icon(Icons.timer, color: Colors.grey),
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(12),
                            borderSide: BorderSide(color: Colors.grey.withValues(alpha: 0.3)),
                          ),
                          filled: true,
                          fillColor: AppColors.background,
                        ),
                      ),
                      const SizedBox(height: 16),

                      // Waktu Mulai
                      const Text('Waktu Mulai', style: TextStyle(fontWeight: FontWeight.bold)),
                      const SizedBox(height: 8),
                      InkWell(
                        onTap: () async {
                          final date = await showDatePicker(
                            context: context,
                            initialDate: waktuMulai ?? DateTime.now(),
                            firstDate: DateTime(2000),
                            lastDate: DateTime(2100),
                          );
                          if (date != null) {
                            if (!context.mounted) return;
                            final time = await showTimePicker(
                              context: context,
                              initialTime: TimeOfDay.fromDateTime(waktuMulai ?? DateTime.now()),
                            );
                            if (time != null) {
                              setModalState(() {
                                waktuMulai = DateTime(date.year, date.month, date.day, time.hour, time.minute);
                              });
                            }
                          }
                        },
                        child: Container(
                          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 16),
                          decoration: BoxDecoration(
                            color: AppColors.background,
                            borderRadius: BorderRadius.circular(12),
                            border: Border.all(color: Colors.grey.withValues(alpha: 0.3)),
                          ),
                          child: Row(
                            children: [
                              const Icon(Icons.calendar_today, color: Colors.grey, size: 20),
                              const SizedBox(width: 12),
                              Text(
                                waktuMulai != null ? DateFormat('dd MMM yyyy HH:mm').format(waktuMulai!) : 'Pilih Waktu Mulai',
                                style: TextStyle(color: waktuMulai != null ? AppColors.textMain : Colors.grey),
                              ),
                            ],
                          ),
                        ),
                      ),
                      const SizedBox(height: 16),

                      // Waktu Selesai
                      const Text('Waktu Selesai', style: TextStyle(fontWeight: FontWeight.bold)),
                      const SizedBox(height: 8),
                      InkWell(
                        onTap: () async {
                          final date = await showDatePicker(
                            context: context,
                            initialDate: waktuSelesai ?? DateTime.now(),
                            firstDate: DateTime(2000),
                            lastDate: DateTime(2100),
                          );
                          if (date != null) {
                            if (!context.mounted) return;
                            final time = await showTimePicker(
                              context: context,
                              initialTime: TimeOfDay.fromDateTime(waktuSelesai ?? DateTime.now()),
                            );
                            if (time != null) {
                              setModalState(() {
                                waktuSelesai = DateTime(date.year, date.month, date.day, time.hour, time.minute);
                              });
                            }
                          }
                        },
                        child: Container(
                          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 16),
                          decoration: BoxDecoration(
                            color: AppColors.background,
                            borderRadius: BorderRadius.circular(12),
                            border: Border.all(color: Colors.grey.withValues(alpha: 0.3)),
                          ),
                          child: Row(
                            children: [
                              const Icon(Icons.calendar_today, color: Colors.grey, size: 20),
                              const SizedBox(width: 12),
                              Text(
                                waktuSelesai != null ? DateFormat('dd MMM yyyy HH:mm').format(waktuSelesai!) : 'Pilih Waktu Selesai',
                                style: TextStyle(color: waktuSelesai != null ? AppColors.textMain : Colors.grey),
                              ),
                            ],
                          ),
                        ),
                      ),
                      const SizedBox(height: 32),
                      
                      SizedBox(
                        width: double.infinity,
                        child: ElevatedButton(
                          onPressed: () async {
                            final formatter = DateFormat('yyyy-MM-dd HH:mm:ss');
                            final data = {
                              'id': kuis['id'].toString(),
                              'token': tokenController.text,
                              'durasi_menit': durasiController.text,
                              'waktu_mulai': waktuMulai != null ? formatter.format(waktuMulai!) : '',
                              'waktu_selesai': waktuSelesai != null ? formatter.format(waktuSelesai!) : '',
                            };
                            
                            Navigator.pop(context);
                            
                            setState(() {
                              _isLoading = true;
                            });
                            
                            try {
                              final res = await widget.api.updateKuisPengaturan(data);
                              if (res['success'] == true) {
                                if (context.mounted) {
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    const SnackBar(content: Text('Pengaturan kuis berhasil disimpan')),
                                  );
                                }
                                _fetchKuis();
                              } else {
                                throw Exception(res['message'] ?? 'Gagal menyimpan pengaturan');
                              }
                            } catch (e) {
                              if (context.mounted) {
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(content: Text(e.toString().replaceFirst('Exception: ', '')), backgroundColor: AppColors.error),
                                );
                              }
                              setState(() {
                                _isLoading = false;
                              });
                            }
                          },
                          style: ElevatedButton.styleFrom(
                            backgroundColor: AppColors.primary,
                            padding: const EdgeInsets.symmetric(vertical: 16),
                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                          ),
                          child: const Text('Simpan Pengaturan', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            );
          },
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    final namaMapel = widget.jadwalInfo['nama_mapel'] ?? 'Kuis';
    
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: Text(namaMapel),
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
                  _fetchKuis();
                },
                child: const Text('Coba Lagi'),
              ),
            ],
          ),
        ),
      );
    }

    if (_kuisList.isEmpty) {
      return const Center(
        child: Text(
          'Belum ada kuis pada kelas ini.',
          style: TextStyle(color: AppColors.textSub, fontSize: 16),
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: _fetchKuis,
      child: ListView.builder(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 24),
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

          bool isSelesai = _isSiswa && (kuis['status_pengerjaan'] == 'selesai' || kuis['status_pengerjaan'] == 'diskualifikasi');

          Color statusColor = Colors.grey;
          String statusText = 'Tidak Aktif';
          IconData statusIcon = Icons.sensors_off;

          if (isSelesai) {
            statusColor = Colors.blue;
            statusText = kuis['status_pengerjaan'] == 'selesai' ? 'Selesai' : 'Diskualifikasi';
            statusIcon = Icons.check_circle;
          } else if (isAktif) {
            statusColor = AppColors.success;
            statusText = 'Aktif';
            statusIcon = Icons.sensors;
          } else if (isMendatang) {
            statusColor = AppColors.primary;
            statusText = 'Mendatang';
            statusIcon = Icons.calendar_today;
          } else if (isBerakhir) {
            statusColor = AppColors.error;
            statusText = 'Berakhir';
            statusIcon = Icons.stop_circle;
          }
          
          return Card(
            margin: const EdgeInsets.only(bottom: 16),
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(16),
              side: isAktif ? BorderSide(color: statusColor, width: 2) : BorderSide.none,
            ),
            elevation: 0,
            child: InkWell(
              onTap: () {
                if (isSelesai) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(content: Text('Anda sudah ${kuis['status_pengerjaan'] == 'selesai' ? 'menyelesaikan' : 'didiskualifikasi dari'} kuis ini.')),
                  );
                  return;
                }

                if (_isSiswa) {
                  final kuisToken = kuis['token']?.toString() ?? '';
                  
                  void navigateToKuis() async {
                    final result = await Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (_) => KuisKerjakanScreen(
                          api: widget.api,
                          kuisId: kuis['id'].toString(),
                        ),
                      ),
                    );
                    if (result == true) {
                      _fetchKuis(); // Refresh list if needed
                    }
                  }

                  if (kuisToken.trim().isNotEmpty) {
                    final tokenController = TextEditingController();
                    final actualToken = kuisToken.replaceAll(' ', '').toUpperCase();
                    
                    showDialog(
                      context: context,
                      builder: (ctx) {
                        return AlertDialog(
                          title: const Text('Masukkan Token Kuis', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 18)),
                          content: TextField(
                            controller: tokenController,
                            decoration: InputDecoration(
                              hintText: 'Token Kuis',
                              border: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(12),
                              ),
                              contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                            ),
                            textCapitalization: TextCapitalization.characters,
                          ),
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
                          actions: [
                            TextButton(
                              onPressed: () => Navigator.pop(ctx),
                              child: Text('Batal', style: TextStyle(color: Colors.grey.shade600)),
                            ),
                            ElevatedButton(
                              onPressed: () {
                                final input = tokenController.text.replaceAll(' ', '').toUpperCase();
                                if (input == actualToken) {
                                  Navigator.pop(ctx);
                                  navigateToKuis();
                                } else {
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    const SnackBar(content: Text('Token salah!'), backgroundColor: Colors.red),
                                  );
                                }
                              },
                              style: ElevatedButton.styleFrom(
                                backgroundColor: AppColors.primary,
                                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                              ),
                              child: const Text('Lanjut', style: TextStyle(color: Colors.white)),
                            ),
                          ],
                        );
                      },
                    );
                  } else {
                    navigateToKuis();
                  }
                } else {
                  _showEditBottomSheet(context, kuis);
                }
              },
              borderRadius: BorderRadius.circular(16),
              child: Padding(
                padding: const EdgeInsets.all(20.0),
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
                            style: const TextStyle(
                              fontSize: 18,
                              fontWeight: FontWeight.bold,
                              color: AppColors.textMain,
                            ),
                          ),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                          decoration: BoxDecoration(
                            color: statusColor.withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(20),
                          ),
                          child: Row(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              Icon(
                                statusIcon,
                                size: 14,
                                color: statusColor,
                              ),
                              const SizedBox(width: 4),
                              Text(
                                statusText,
                                style: TextStyle(
                                  color: statusColor,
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
                      children: [
                        const Icon(Icons.timer_outlined, size: 16, color: AppColors.textSub),
                        const SizedBox(width: 6),
                        Text(
                          '${kuis['durasi_menit'] ?? '0'} Menit',
                          style: const TextStyle(color: AppColors.textSub, fontSize: 13),
                        ),
                        if (!_isSiswa && kuis['token'] != null && kuis['token'].toString().isNotEmpty) ...[
                          const SizedBox(width: 16),
                          const Icon(Icons.vpn_key_outlined, size: 16, color: Colors.orange),
                          const SizedBox(width: 6),
                          Text(
                            kuis['token'],
                            style: const TextStyle(color: Colors.orange, fontWeight: FontWeight.bold, fontSize: 13),
                          ),
                        ] else if (_isSiswa && kuis['token'] != null && kuis['token'].toString().trim().isNotEmpty) ...[
                          const SizedBox(width: 16),
                          const Icon(Icons.lock_outline, size: 16, color: Colors.orange),
                          const SizedBox(width: 6),
                          const Text(
                            'Membutuhkan Token',
                            style: TextStyle(color: Colors.orange, fontWeight: FontWeight.bold, fontSize: 13),
                          ),
                        ],
                      ],
                    ),
                    const SizedBox(height: 12),
                    Row(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Icon(Icons.calendar_today, size: 16, color: Colors.blue),
                        const SizedBox(width: 6),
                        Expanded(
                          child: Text(
                            '${_formatDate(kuis['waktu_mulai'])} - ${_formatDate(kuis['waktu_selesai'])}',
                            style: const TextStyle(color: Colors.blue, fontSize: 12),
                          ),
                        ),
                      ],
                    ),
                  ],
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
      return DateFormat('dd MMM yyyy HH:mm').format(date);
    } catch (e) {
      return dateString.toString();
    }
  }
}
