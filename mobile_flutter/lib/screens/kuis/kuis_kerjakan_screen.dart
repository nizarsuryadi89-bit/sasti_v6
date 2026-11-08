import 'dart:async';
import 'dart:convert';
import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';
import 'package:flutter_html/flutter_html.dart';
import 'dart:io';
import 'package:screen_protector/screen_protector.dart';

class KuisKerjakanScreen extends StatefulWidget {
  final ApiService api;
  final String kuisId;

  const KuisKerjakanScreen({super.key, required this.api, required this.kuisId});

  @override
  State<KuisKerjakanScreen> createState() => _KuisKerjakanScreenState();
}

class _KuisKerjakanScreenState extends State<KuisKerjakanScreen> with WidgetsBindingObserver {
  bool _isLoading = true;
  bool _isSubmitting = false;
  String? _errorMessage;

  Map<String, dynamic>? _kuis;
  List<dynamic> _soalList = [];
  Map<String, dynamic> _jawaban = {};
  
  int _currentIndex = 0;
  int _remainingSeconds = 0;
  Timer? _timer;
  Timer? _autosaveTimer;

  int _violationCount = 0;
  final int _maxViolations = 1;
  bool _isDisqualified = false;
  
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    ScreenProtector.preventScreenshotOn();
    _fetchKuisData();
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    ScreenProtector.preventScreenshotOff();
    _timer?.cancel();
    _autosaveTimer?.cancel();
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    if (state == AppLifecycleState.paused || state == AppLifecycleState.inactive) {
      _handleViolation();
    }
  }

  void _handleViolation() async {
    if (_isDisqualified || _isSubmitting || _isLoading || _soalList.isEmpty) return;
    
    _violationCount++;
    if (_violationCount >= _maxViolations) {
      _isDisqualified = true;
      _timer?.cancel();
      await _diskualifikasi();
    } else {
      if (mounted) {
        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (_) => AlertDialog(
            title: const Text('Peringatan Pelanggaran!'),
            content: Text(
              'Terdeteksi meninggalkan layar ujian.\nPelanggaran: $_violationCount dari $_maxViolations\n\nJika mencapai batas, kuis otomatis didiskualifikasi.',
              style: const TextStyle(color: Colors.red),
            ),
            actions: [
              TextButton(
                onPressed: () => Navigator.pop(context),
                child: const Text('Saya Mengerti'),
              ),
            ],
          ),
        );
      }
    }
  }

  Future<void> _diskualifikasi() async {
    setState(() => _isSubmitting = true);
    try {
      final res = await widget.api.diskualifikasiKuisMobile(widget.kuisId);
      if (mounted) {
        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (_) => AlertDialog(
            title: const Text('Didiskualifikasi'),
            content: Text(res['message'] ?? 'Anda telah didiskualifikasi.'),
            actions: [
              TextButton(
                onPressed: () {
                  Navigator.pop(context); // close dialog
                  Navigator.pop(context, true); // go back
                },
                child: const Text('Tutup'),
              )
            ],
          ),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
        Navigator.pop(context, true);
      }
    }
  }

  Future<void> _fetchKuisData() async {
    try {
      final res = await widget.api.getKerjakanKuis(widget.kuisId);
      if (res['success'] == true) {
        final data = res['data'];
        setState(() {
          _kuis = data['kuis'];
          _soalList = data['soal'];
          _remainingSeconds = data['remaining_seconds'] ?? 0;
          
          if (data['hasil'] != null && data['hasil']['jawaban'] != null) {
            try {
              final savedJawaban = jsonDecode(data['hasil']['jawaban']) as Map<String, dynamic>;
              _jawaban = savedJawaban;
            } catch (_) {}
          }
          
          _isLoading = false;
        });

        _startTimer();
        _startAutosave();
      } else {
        setState(() {
          _errorMessage = res['message'];
          _isLoading = false;
        });
      }
    } catch (e) {
      setState(() {
        _errorMessage = 'Gagal memuat kuis: $e';
        _isLoading = false;
      });
    }
  }

  void _startTimer() {
    _timer = Timer.periodic(const Duration(seconds: 1), (timer) {
      if (_remainingSeconds > 0) {
        setState(() => _remainingSeconds--);
      } else {
        timer.cancel();
        _submitKuis(isAutoSubmit: true);
      }
    });
  }

  void _startAutosave() {
    _autosaveTimer = Timer.periodic(const Duration(minutes: 1), (timer) async {
      if (!_isSubmitting && !_isDisqualified && _jawaban.isNotEmpty) {
        try {
          await widget.api.autosaveKuisMobile(widget.kuisId, jsonEncode(_jawaban));
        } catch (e) {
          debugPrint('Autosave failed: $e');
        }
      }
    });
  }

  Future<void> _submitKuis({bool isAutoSubmit = false}) async {
    if (_isSubmitting) return;
    
    if (!isAutoSubmit) {
      final confirm = await showDialog<bool>(
        context: context,
        builder: (context) => AlertDialog(
          title: const Text('Kumpulkan Kuis?'),
          content: const Text('Pastikan semua jawaban sudah terisi. Kuis yang sudah dikumpulkan tidak dapat diubah lagi.'),
          actions: [
            TextButton(
              onPressed: () => Navigator.pop(context, false),
              child: const Text('Batal'),
            ),
            ElevatedButton(
              onPressed: () => Navigator.pop(context, true),
              style: ElevatedButton.styleFrom(backgroundColor: AppColors.primary),
              child: const Text('Kumpulkan'),
            ),
          ],
        ),
      );

      if (confirm != true) return;
    }

    setState(() => _isSubmitting = true);
    _timer?.cancel();
    _autosaveTimer?.cancel();

    try {
      final res = await widget.api.submitKuisMobile(widget.kuisId, jsonEncode(_jawaban));
      if (mounted) {
        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (_) => AlertDialog(
            title: const Text('Selesai!'),
            content: Text(res['message'] ?? 'Kuis berhasil dikumpulkan.'),
            actions: [
              TextButton(
                onPressed: () {
                  Navigator.pop(context);
                  Navigator.pop(context, true);
                },
                child: const Text('OK'),
              )
            ],
          ),
        );
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isSubmitting = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Gagal mengirim: $e')));
      }
    }
  }

  String _formatTime(int seconds) {
    int h = seconds ~/ 3600;
    int m = (seconds % 3600) ~/ 60;
    int s = seconds % 60;
    if (h > 0) {
      return '${h.toString().padLeft(2, '0')}:${m.toString().padLeft(2, '0')}:${s.toString().padLeft(2, '0')}';
    }
    return '${m.toString().padLeft(2, '0')}:${s.toString().padLeft(2, '0')}';
  }

  void _showNavigationGrid() {
    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) {
        return Container(
          padding: const EdgeInsets.all(16),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Text('Navigasi Soal', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
              const SizedBox(height: 16),
              Expanded(
                child: GridView.builder(
                  gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                    crossAxisCount: 5,
                    crossAxisSpacing: 10,
                    mainAxisSpacing: 10,
                  ),
                  itemCount: _soalList.length,
                  itemBuilder: (context, index) {
                    final soal = _soalList[index];
                    final isAnswered = _jawaban[soal['id'].toString()] != null;
                    return InkWell(
                      onTap: () {
                        setState(() => _currentIndex = index);
                        Navigator.pop(context);
                      },
                      child: Container(
                        decoration: BoxDecoration(
                          color: _currentIndex == index ? AppColors.primary : (isAnswered ? Colors.green.shade100 : Colors.grey.shade200),
                          border: Border.all(color: _currentIndex == index ? AppColors.primary : (isAnswered ? Colors.green : Colors.grey)),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Center(
                          child: Text(
                            '${index + 1}',
                            style: TextStyle(
                              color: _currentIndex == index ? Colors.white : (isAnswered ? Colors.green.shade800 : Colors.black87),
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ),
                      ),
                    );
                  },
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return Scaffold(
        appBar: AppBar(title: const Text('Memuat Kuis')),
        body: const Center(child: CircularProgressIndicator()),
      );
    }

    if (_errorMessage != null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Error')),
        body: Center(
          child: Padding(
            padding: const EdgeInsets.all(20),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Icon(Icons.error_outline, color: Colors.red, size: 48),
                const SizedBox(height: 16),
                Text(_errorMessage!, textAlign: TextAlign.center, style: const TextStyle(fontSize: 16)),
                const SizedBox(height: 24),
                ElevatedButton(
                  onPressed: () => Navigator.pop(context),
                  child: const Text('Kembali'),
                )
              ],
            ),
          ),
        ),
      );
    }

    if (_soalList.isEmpty) {
       return Scaffold(
        appBar: AppBar(title: const Text('Kuis Kosong')),
        body: const Center(child: Text('Tidak ada soal pada kuis ini.')),
      );
    }

    final soal = _soalList[_currentIndex];
    final tipe = soal['tipe_soal'];
    final options = soal['opsi_list'] as List<dynamic>? ?? [];

    return PopScope(
      canPop: false,
      onPopInvoked: (didPop) {
        if (!didPop) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Anda tidak bisa keluar saat kuis berlangsung!')),
          );
        }
      },
      child: Scaffold(
        appBar: AppBar(
          automaticallyImplyLeading: false,
          title: Text(_kuis!['judul'] ?? 'Kuis'),
          backgroundColor: AppColors.primary,
          actions: [
            Center(
              child: Padding(
                padding: const EdgeInsets.only(right: 16.0),
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                  decoration: BoxDecoration(
                    color: _remainingSeconds < 60 ? Colors.red : Colors.black26,
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    _formatTime(_remainingSeconds),
                    style: const TextStyle(
                      fontFamily: 'monospace',
                      fontWeight: FontWeight.bold,
                      fontSize: 16,
                      color: Colors.white,
                    ),
                  ),
                ),
              ),
            ),
          ],
        ),
        body: Column(
          children: [
            LinearProgressIndicator(
              value: (_currentIndex + 1) / _soalList.length,
              backgroundColor: Colors.grey.shade200,
              color: AppColors.primary,
            ),
            Expanded(
              child: SingleChildScrollView(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          'Soal ${_currentIndex + 1} dari ${_soalList.length}',
                          style: TextStyle(color: Colors.grey.shade600, fontWeight: FontWeight.bold),
                        ),
                        InkWell(
                          onTap: _showNavigationGrid,
                          child: Row(
                            children: [
                              Icon(Icons.grid_view, size: 18, color: AppColors.primary),
                              const SizedBox(width: 4),
                              Text('Navigasi', style: TextStyle(color: AppColors.primary, fontWeight: FontWeight.bold)),
                            ],
                          ),
                        )
                      ],
                    ),
                    const SizedBox(height: 16),
                    if (soal['foto'] != null && soal['foto'].toString().isNotEmpty) ...[
                      ClipRRect(
                        borderRadius: BorderRadius.circular(12),
                        child: Image.network(
                          '${widget.api.baseUrl}/assets/kuis/${soal['foto']}',
                          width: double.infinity,
                          fit: BoxFit.cover,
                          errorBuilder: (_,__,___) => const SizedBox(),
                        ),
                      ),
                      const SizedBox(height: 16),
                    ],
                    Html(data: soal['pertanyaan'] ?? ''),
                    const SizedBox(height: 24),
                    _buildInputArea(soal, tipe, options),
                  ],
                ),
              ),
            ),
            _buildBottomNav(),
          ],
        ),
      ),
    );
  }

  Widget _buildInputArea(dynamic soal, String tipe, List<dynamic> options) {
    final soalId = soal['id'].toString();
    
    if (tipe == 'pilihan_ganda' || tipe == 'ceklis') {
      return Column(
        children: options.map((opt) {
          final isSelected = tipe == 'pilihan_ganda'
              ? _jawaban[soalId] == opt['key']
              : (_jawaban[soalId] is List && (_jawaban[soalId] as List).contains(opt['key']));
              
          return Material(
            color: Colors.transparent,
            child: InkWell(
              borderRadius: BorderRadius.circular(12),
              onTap: () {
                setState(() {
                  if (tipe == 'pilihan_ganda') {
                    _jawaban[soalId] = opt['key'];
                  } else {
                    List<String> current = [];
                    if (_jawaban[soalId] is List) {
                      current = List<String>.from(_jawaban[soalId]);
                    }
                    if (current.contains(opt['key'])) {
                      current.remove(opt['key']);
                    } else {
                      current.add(opt['key']);
                    }
                    _jawaban[soalId] = current;
                  }
                });
              },
              child: Container(
                margin: const EdgeInsets.only(bottom: 12),
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: isSelected ? AppColors.primary.withValues(alpha: 0.1) : Colors.white,
                  border: Border.all(
                    color: isSelected ? AppColors.primary : Colors.grey.shade300,
                    width: isSelected ? 2 : 1,
                  ),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Row(
                  children: [
                    Icon(
                      tipe == 'pilihan_ganda'
                          ? (isSelected ? Icons.radio_button_checked : Icons.radio_button_unchecked)
                          : (isSelected ? Icons.check_box : Icons.check_box_outline_blank),
                      color: isSelected ? AppColors.primary : Colors.grey.shade400,
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          if (opt['foto'] != null && opt['foto'].toString().isNotEmpty) ...[
                            ClipRRect(
                              borderRadius: BorderRadius.circular(8),
                              child: Image.network(
                                '${widget.api.baseUrl}/assets/kuis/${opt['foto']}',
                                height: 80,
                                fit: BoxFit.cover,
                                errorBuilder: (_,__,___) => const SizedBox(),
                              ),
                            ),
                            const SizedBox(height: 8),
                          ],
                          IgnorePointer(
                            child: Html(
                              data: opt['text'] ?? '',
                              style: {
                                "body": Style(margin: Margins.zero, padding: HtmlPaddings.zero),
                              },
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
            ),
          );
        }).toList(),
      );
    } else {
      return Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.amber.shade50,
          borderRadius: BorderRadius.circular(12),
          border: Border.all(color: Colors.amber.shade200),
        ),
        child: const Text('Tipe soal ini harus dikerjakan melalui web.'),
      );
    }
  }

  Widget _buildBottomNav() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.05), offset: const Offset(0, -4), blurRadius: 10)],
      ),
      child: Row(
        children: [
          Expanded(
            child: _currentIndex > 0
                ? OutlinedButton(
                    onPressed: () => setState(() => _currentIndex--),
                    style: OutlinedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      side: BorderSide(color: AppColors.primary),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                    child: Text('Sebelumnya', style: TextStyle(color: AppColors.primary, fontWeight: FontWeight.bold)),
                  )
                : const SizedBox(),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: _currentIndex < _soalList.length - 1
                ? ElevatedButton(
                    onPressed: () => setState(() => _currentIndex++),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppColors.primary,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                    child: const Text('Selanjutnya', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                  )
                : ElevatedButton(
                    onPressed: _isSubmitting ? null : () => _submitKuis(),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.green,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                    child: const Text('Selesai', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                  ),
          ),
        ],
      ),
    );
  }
}
