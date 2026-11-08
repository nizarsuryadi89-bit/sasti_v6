import 'dart:convert';
import 'package:flutter/material.dart';
import '../../../core/api_service.dart';
import '../../../core/app_theme.dart';

class KokuNumerasiBottomSheet extends StatefulWidget {
  final ApiService api;
  final String nim;
  final String nama;
  final String rombelId;
  final int mingguKe;
  final String rawText;
  final VoidCallback onSaved;

  const KokuNumerasiBottomSheet({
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
  _KokuNumerasiBottomSheetState createState() =>
      _KokuNumerasiBottomSheetState();
}

class _KokuNumerasiBottomSheetState extends State<KokuNumerasiBottomSheet> {
  // Map of perkalian index (2..9) to a Map of values
  final Map<int, Map<String, dynamic>> _perkalianData = {};
  final TextEditingController _catatanController = TextEditingController();
  
  String _rekapHasil = '';
  bool isSaving = false;

  @override
  void initState() {
    super.initState();
    for (int i = 2; i <= 9; i++) {
      _perkalianData[i] = {'val': null, 'ket': TextEditingController()};
    }
    _parseData();
  }

  void _parseData() {
    try {
      if (widget.rawText.isNotEmpty && widget.rawText.startsWith('{')) {
        final data = jsonDecode(widget.rawText);
        
        final perkalian = data['perkalian'] as Map<String, dynamic>?;
        if (perkalian != null) {
          perkalian.forEach((key, value) {
            int i = int.tryParse(key) ?? 0;
            if (i >= 2 && i <= 9) {
              _perkalianData[i]!['val'] = value['val'];
              if (value['ket'] != null) {
                (_perkalianData[i]!['ket'] as TextEditingController).text = value['ket'].toString();
              }
            }
          });
        }
        
        if (data['catatan'] != null) {
          _catatanController.text = data['catatan'].toString();
        }
      }
    } catch (e) {
      // ignore
    }
    _calculateRekap();
  }

  void _calculateRekap() {
    int lancar = 0;
    int filled = 0;
    
    for (int i = 2; i <= 9; i++) {
      String? val = _perkalianData[i]!['val'];
      if (val != null && val.isNotEmpty) {
        filled++;
        if (val == 'L') lancar++;
      }
    }
    
    String rekap = '';
    if (filled == 8) {
      if (lancar >= 7) rekap = 'TUNTAS';
      else if (lancar >= 4) rekap = 'PERLU PENGUATAN';
      else rekap = 'PERLU PENDAMPINGAN';
    }
    
    setState(() {
      _rekapHasil = rekap;
    });
  }

  Future<void> _simpan() async {
    setState(() => isSaving = true);
    
    Map<String, dynamic> numData = {
      'perkalian': {},
      'catatan': _catatanController.text,
      'rekap': _rekapHasil,
    };
    
    bool hasData = false;
    
    for (int i = 2; i <= 9; i++) {
      String? val = _perkalianData[i]!['val'];
      String ket = (_perkalianData[i]!['ket'] as TextEditingController).text;
      
      if ((val != null && val.isNotEmpty) || ket.isNotEmpty) {
        hasData = true;
      }
      
      numData['perkalian'][i.toString()] = {
        'val': val ?? '',
        'ket': ket,
        'status_lancar': val ?? '',
        'keterangan': ket,
      };
    }
    
    String textToSave = hasData ? jsonEncode(numData) : '';

    try {
      final res = await widget.api.post('save_kokurikuler_nilai_mingguan', {
        'nim': widget.nim,
        'rombel_id': widget.rombelId,
        'minggu_ke': widget.mingguKe,
        'type': 'numerasi',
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

  Widget _buildOptionCircle(int index, String label, String value, Color color) {
    bool isSelected = _perkalianData[index]!['val'] == value;
    return GestureDetector(
      onTap: () {
        setState(() {
          _perkalianData[index]!['val'] = value;
        });
        _calculateRekap();
      },
      child: Column(
        children: [
          Container(
            width: 32,
            height: 32,
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              color: isSelected ? color.withOpacity(0.2) : Colors.grey[100],
              border: Border.all(
                color: isSelected ? color : Colors.grey[300]!,
                width: 2,
              ),
            ),
            child: isSelected 
              ? Icon(Icons.check, size: 20, color: color)
              : null,
          ),
          const SizedBox(height: 4),
          Text(label, style: const TextStyle(fontSize: 10)),
        ],
      ),
    );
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
                    'Instrumen Numerasi',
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
                    
                    for (int i = 2; i <= 9; i++) ...[
                      Container(
                        margin: const EdgeInsets.only(bottom: 12),
                        padding: const EdgeInsets.all(12),
                        decoration: BoxDecoration(
                          color: _perkalianData[i]!['val'] == 'L' ? Colors.green.withOpacity(0.05) :
                                 _perkalianData[i]!['val'] == 'C' ? Colors.orange.withOpacity(0.05) :
                                 _perkalianData[i]!['val'] == 'B' ? Colors.red.withOpacity(0.05) :
                                 Colors.grey[50],
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(color: Colors.grey[200]!),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text('Perkalian $i', style: const TextStyle(fontWeight: FontWeight.bold)),
                                    Text('($i x 1 s.d $i x 10)', style: TextStyle(fontSize: 12, color: Colors.grey[600])),
                                  ],
                                ),
                                Row(
                                  children: [
                                    _buildOptionCircle(i, 'Lancar', 'L', Colors.green),
                                    const SizedBox(width: 12),
                                    _buildOptionCircle(i, 'Cukup', 'C', Colors.orange),
                                    const SizedBox(width: 12),
                                    _buildOptionCircle(i, 'Belum', 'B', Colors.red),
                                  ],
                                ),
                              ],
                            ),
                            const SizedBox(height: 12),
                            TextFormField(
                              controller: _perkalianData[i]!['ket'] as TextEditingController,
                              decoration: const InputDecoration(
                                isDense: true,
                                border: OutlineInputBorder(),
                                hintText: 'Keterangan...',
                                contentPadding: EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                              ),
                              style: const TextStyle(fontSize: 14),
                            ),
                          ],
                        ),
                      ),
                    ],
                    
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
                          const Text('REKAP HASIL', style: TextStyle(fontWeight: FontWeight.bold, color: Colors.blue)),
                          const SizedBox(height: 8),
                          Text(
                            _rekapHasil.isEmpty ? '-' : _rekapHasil,
                            style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: Colors.blue),
                          ),
                          const SizedBox(height: 4),
                          const Text(
                            '*Tuntas: Min. 7 Lancar | Penguatan: 4-6 Lancar',
                            style: TextStyle(fontSize: 10, color: Colors.grey),
                          ),
                        ],
                      ),
                    ),
                    
                    const SizedBox(height: 16),
                    const Text('Catatan Guru', style: TextStyle(fontWeight: FontWeight.bold)),
                    const SizedBox(height: 8),
                    TextFormField(
                      controller: _catatanController,
                      maxLines: 3,
                      decoration: const InputDecoration(
                        border: OutlineInputBorder(),
                        hintText: 'Tulis catatan...',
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
