import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../../core/api_service.dart';
import '../../../core/app_theme.dart';

class KokuLiterasiBottomSheet extends StatefulWidget {
  final ApiService api;
  final String nim;
  final String nama;
  final String rombelId;
  final int mingguKe;
  final String rawText;
  final VoidCallback onSaved;

  const KokuLiterasiBottomSheet({
    Key? key,
    required this.api,
    required this.nim,
    required this.nama,
    required this.rombelId,
    required this.mingguKe,
    required this.rawText,
    required this.onSaved,
  }) : super(key: key);

  @override
  _KokuLiterasiBottomSheetState createState() =>
      _KokuLiterasiBottomSheetState();
}

class _KokuLiterasiBottomSheetState extends State<KokuLiterasiBottomSheet> {
  String paragraf = 'P1';
  final TextEditingController kelancaranController = TextEditingController();
  final TextEditingController pemahamanController = TextEditingController();
  String? menyalin;
  final TextEditingController pengujiController = TextEditingController();
  
  double skorAkhir = 0;
  bool isSaving = false;

  @override
  void initState() {
    super.initState();
    _parseData();
    
    kelancaranController.addListener(_calculateSkor);
    pemahamanController.addListener(_calculateSkor);
  }

  void _parseData() {
    try {
      if (widget.rawText.isNotEmpty && widget.rawText.startsWith('{')) {
        final data = jsonDecode(widget.rawText);
        paragraf = data['paragraf'] ?? 'P1';
        kelancaranController.text = data['kelancaran']?.toString() ?? '';
        pemahamanController.text = data['pemahaman']?.toString() ?? '';
        menyalin = data['menyalin']?.toString();
        if (menyalin != '100' && menyalin != '90' && menyalin != '80' && menyalin != '70') {
            menyalin = null;
        }
        pengujiController.text = data['penguji'] ?? '';
      }
    } catch (e) {
      // ignore parsing error
    }
    
    if (pengujiController.text.isEmpty) {
      _loadPenguji();
    }
    _calculateSkor();
  }

  Future<void> _loadPenguji() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final userStr = prefs.getString('user');
      if (userStr != null) {
        final user = jsonDecode(userStr);
        if (mounted) {
          setState(() {
            pengujiController.text = user['nama'] ?? user['username'] ?? '';
          });
        }
      }
    } catch (e) {}
  }

  void _calculateSkor() {
    double kelancaran = double.tryParse(kelancaranController.text) ?? 0;
    double pemahaman = double.tryParse(pemahamanController.text) ?? 0;
    double mny = double.tryParse(menyalin ?? '0') ?? 0;

    double skor = (0.3 * kelancaran) + (0.5 * pemahaman) + (0.2 * mny);
    setState(() {
      skorAkhir = skor;
    });
  }

  Future<void> _simpan() async {
    setState(() => isSaving = true);
    
    final diagData = {
      'paragraf': paragraf,
      'kelancaran': kelancaranController.text,
      'pemahaman': pemahamanController.text,
      'menyalin': menyalin ?? '',
      'skor_akhir': skorAkhir.toStringAsFixed(2).replaceAll('.00', ''),
      'penguji': pengujiController.text,
    };
    
    String textToSave = '';
    if (kelancaranController.text.isNotEmpty || pemahamanController.text.isNotEmpty || menyalin != null) {
        textToSave = jsonEncode(diagData);
    }

    try {
      final res = await widget.api.post('save_kokurikuler_nilai_mingguan', {
        'nim': widget.nim,
        'rombel_id': widget.rombelId,
        'minggu_ke': widget.mingguKe,
        'type': 'literasi',
        'value': textToSave,
      });
      if (res['success']) {
        widget.onSaved();
        Navigator.pop(context);
      } else {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Gagal menyimpan')));
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    } finally {
      if (mounted) setState(() => isSaving = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      constraints: BoxConstraints(maxHeight: MediaQuery.of(context).size.height * 0.90),
      decoration: const BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      padding: EdgeInsets.only(
        bottom: MediaQuery.of(context).viewInsets.bottom,
      ),
      child: SafeArea(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            // Header
            Container(
              padding: const EdgeInsets.all(16),
              decoration: const BoxDecoration(
                color: Color(0xFF1E293B),
                borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Form Diagnostik Literasi',
                    style: TextStyle(
                      color: Colors.white,
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  IconButton(
                    icon: const Icon(Icons.close, color: Colors.white),
                    onPressed: () => Navigator.pop(context),
                  ),
                ],
              ),
            ),
            
            Flexible(
              child: SingleChildScrollView(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text('NIM: ${widget.nim}', style: TextStyle(color: Colors.grey[600], fontSize: 12)),
                        Text('Minggu ${widget.mingguKe}', style: const TextStyle(fontWeight: FontWeight.bold, color: AppColors.primary)),
                      ],
                    ),
                    Text(widget.nama, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 16),
                    
                    Container(
                      padding: const EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        color: Colors.grey[50],
                        borderRadius: BorderRadius.circular(12),
                        border: Border.all(color: Colors.grey[200]!),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text('Paragraf', style: TextStyle(fontWeight: FontWeight.bold)),
                          const SizedBox(height: 8),
                          DropdownButtonFormField<String>(
                            value: paragraf,
                            decoration: const InputDecoration(
                              isDense: true,
                              border: OutlineInputBorder(),
                            ),
                            items: const [
                              DropdownMenuItem(value: 'P1', child: Text('Paragraf 1 (P1)')),
                              DropdownMenuItem(value: 'P2', child: Text('Paragraf 2 (P2)')),
                              DropdownMenuItem(value: 'P3', child: Text('Paragraf 3 (P3)')),
                            ],
                            onChanged: (val) {
                              if (val != null) setState(() => paragraf = val);
                            },
                          ),
                          const SizedBox(height: 16),
                          
                          const Text('Kelancaran Membaca (Fluency)', style: TextStyle(fontWeight: FontWeight.bold)),
                          const SizedBox(height: 8),
                          DropdownButtonFormField<String>(
                            value: ['100', '85', '60'].contains(kelancaranController.text) ? kelancaranController.text : null,
                            decoration: const InputDecoration(
                              isDense: true,
                              border: OutlineInputBorder(),
                            ),
                            hint: const Text('-- Pilih --'),
                            items: const [
                              DropdownMenuItem(value: '100', child: Text('Sangat Lancar (100)')),
                              DropdownMenuItem(value: '85', child: Text('Cukup Lancar (85)')),
                              DropdownMenuItem(value: '60', child: Text('Perlu Bimbingan (60)')),
                            ],
                            onChanged: (val) {
                              if (val != null) {
                                kelancaranController.text = val;
                              }
                            },
                          ),
                          const SizedBox(height: 16),
                          
                          const Text('Pemahaman Tertulis (0-100)', style: TextStyle(fontWeight: FontWeight.bold)),
                          const SizedBox(height: 8),
                          TextFormField(
                            controller: pemahamanController,
                            keyboardType: TextInputType.number,
                            decoration: const InputDecoration(
                              isDense: true,
                              border: OutlineInputBorder(),
                              hintText: '0 - 100',
                            ),
                          ),
                          const SizedBox(height: 16),
                          
                          const Text('Menyalin', style: TextStyle(fontWeight: FontWeight.bold)),
                          const SizedBox(height: 8),
                          DropdownButtonFormField<String>(
                            value: menyalin,
                            decoration: const InputDecoration(
                              isDense: true,
                              border: OutlineInputBorder(),
                              hintText: 'Pilih Nilai',
                            ),
                            items: const [
                              DropdownMenuItem(value: '100', child: Text('100 (Sangat Baik)')),
                              DropdownMenuItem(value: '90', child: Text('90 (Baik)')),
                              DropdownMenuItem(value: '80', child: Text('80 (Cukup Baik)')),
                              DropdownMenuItem(value: '70', child: Text('70 (Perlu Bimbingan)')),
                            ],
                            onChanged: (val) {
                              setState(() {
                                menyalin = val;
                                _calculateSkor();
                              });
                            },
                          ),
                        ],
                      ),
                    ),
                    
                    const SizedBox(height: 16),
                    Container(
                      padding: const EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        color: Colors.blue[50],
                        borderRadius: BorderRadius.circular(12),
                        border: Border.all(color: Colors.blue[200]!),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text('SKOR AKHIR DIAGNOSTIK', style: TextStyle(fontWeight: FontWeight.bold, color: Colors.blue)),
                          const SizedBox(height: 8),
                          Text(
                            skorAkhir.toStringAsFixed(2).replaceAll('.00', ''),
                            style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: Colors.blue),
                          ),
                          const SizedBox(height: 4),
                          const Text(
                            '*Rumus: 30% Kelancaran + 50% Pemahaman + 20% Menyalin',
                            style: TextStyle(fontSize: 10, color: Colors.grey),
                          ),
                        ],
                      ),
                    ),
                    
                    const SizedBox(height: 16),
                    const Text('Penguji', style: TextStyle(fontWeight: FontWeight.bold)),
                    const SizedBox(height: 8),
                    TextFormField(
                      controller: pengujiController,
                      decoration: const InputDecoration(
                        isDense: true,
                        border: OutlineInputBorder(),
                        hintText: 'Nama Penguji',
                      ),
                    ),
                  ],
                ),
              ),
            ),
            
            Padding(
              padding: const EdgeInsets.all(16),
              child: ElevatedButton(
                onPressed: isSaving ? null : _simpan,
                style: ElevatedButton.styleFrom(
                  backgroundColor: AppColors.primary,
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                child: isSaving
                    ? const SizedBox(
                        height: 20,
                        width: 20,
                        child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2),
                      )
                    : const Text('SIMPAN', style: TextStyle(fontWeight: FontWeight.bold)),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
