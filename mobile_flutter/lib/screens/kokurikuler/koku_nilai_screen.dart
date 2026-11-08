import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';
import 'dart:convert';
import 'widgets/koku_literasi_bottom_sheet.dart';
import 'widgets/koku_numerasi_bottom_sheet.dart';

class KokuNilaiScreen extends StatefulWidget {
  final ApiService api;
  final Map<String, dynamic> rombel;
  const KokuNilaiScreen({Key? key, required this.api, required this.rombel})
    : super(key: key);

  @override
  _KokuNilaiScreenState createState() => _KokuNilaiScreenState();
}

class _KokuNilaiScreenState extends State<KokuNilaiScreen> {
  bool isLoading = false;
  List<dynamic> students = [];
  int mingguKe = 1;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => isLoading = true);
    try {
      final res = await widget.api.get(
        'get_kokurikuler_nilai?rombel_id=${widget.rombel['rombel_id']}',
      );
      if (res['success']) {
        setState(() {
          students = res['data'];
        });
      }
    } catch (e) {
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text('Error: $e')));
    } finally {
      setState(() => isLoading = false);
    }
  }

  Future<void> _toggle(String nim, String type, bool value) async {
    try {
      final val = value ? 1 : 0;
      await widget.api.post('save_kokurikuler_nilai_mingguan', {
        'nim': nim,
        'rombel_id': widget.rombel['rombel_id'],
        'minggu_ke': mingguKe,
        'type': type,
        'value': val,
      });
      _loadData(); // refresh quietly
    } catch (e) {
      // Error
    }
  }

    String _getRawText(dynamic s, String type) {
    if (s['jurnal_mingguan'] == null || s['jurnal_mingguan'] is List)
      return '';
    final map = s['jurnal_mingguan'][mingguKe.toString()];
    if (map == null) return '';
    return map[type]?.toString() ?? '';
  }

  bool _getBool(dynamic s, String type) {
    if (s['jurnal_mingguan'] == null || s['jurnal_mingguan'] is List)
      return false;
    final map = s['jurnal_mingguan'][mingguKe.toString()];
    if (map == null) return false;
    return map[type] == '1' || map[type] == 1;
  }


  void _openLiterasiSheet(dynamic s, String rawText) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      useSafeArea: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => KokuLiterasiBottomSheet(
        api: widget.api,
        nim: s['nim'],
        nama: s['nama'],
        rombelId: widget.rombel['rombel_id'],
        mingguKe: mingguKe,
        rawText: rawText,
        onSaved: () => _loadData(),
      ),
    );
  }

  void _openNumerasiSheet(dynamic s, String rawText) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      useSafeArea: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => KokuNumerasiBottomSheet(
        api: widget.api,
        nim: s['nim'],
        nama: s['nama'],
        rombelId: widget.rombel['rombel_id'],
        mingguKe: mingguKe,
        rawText: rawText,
        onSaved: () => _loadData(),
      ),
    );
  }


  Widget _buildNilaiColumn(dynamic s, String type, String label) {
    if (mingguKe == 1 || mingguKe == 2) {
      String rawText = _getRawText(s, type);
      Color starColor = Colors.grey[400]!;
      Color starBg = Colors.transparent;
      bool isFilled = false;
      
      try {
        if (rawText.isNotEmpty && rawText.startsWith('{')) {
          final data = jsonDecode(rawText);
          if (type == 'literasi') {
            if (data['kelancaran'] != null && data['kelancaran'].toString().isNotEmpty && 
                data['pemahaman'] != null && data['pemahaman'].toString().isNotEmpty && 
                data['menyalin'] != null && data['menyalin'].toString().isNotEmpty) {
              isFilled = true;
              double skor = double.tryParse(data['skor_akhir']?.toString() ?? '0') ?? 0;
              if (skor >= 85) { starColor = Colors.green; starBg = Colors.green.withOpacity(0.1); }
              else if (skor >= 70) { starColor = Colors.orange; starBg = Colors.orange.withOpacity(0.1); }
              else { starColor = Colors.red; starBg = Colors.red.withOpacity(0.1); }
            }
          } else if (type == 'numerasi') {
            final perkalian = data['perkalian'] as Map<String, dynamic>?;
            if (perkalian != null) {
              int fCount = 0;
              int lCount = 0;
              perkalian.forEach((k, v) {
                if (v['val'] != null && v['val'].toString().isNotEmpty) {
                  fCount++;
                  if (v['val'] == 'L') lCount++;
                }
              });
              if (fCount >= 8) {
                isFilled = true;
                if (lCount >= 7) { starColor = Colors.green; starBg = Colors.green.withOpacity(0.1); }
                else if (lCount >= 4) { starColor = Colors.orange; starBg = Colors.orange.withOpacity(0.1); }
                else { starColor = Colors.red; starBg = Colors.red.withOpacity(0.1); }
              }
            }
          }
        }
      } catch (e) {}

      return Column(
        children: [
          Text(label, style: const TextStyle(fontSize: 10)),
          const SizedBox(height: 4),
          InkWell(
            onTap: () {
              if (type == 'literasi') _openLiterasiSheet(s, rawText);
              else _openNumerasiSheet(s, rawText);
            },
            borderRadius: BorderRadius.circular(20),
            child: Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: starBg,
                border: Border.all(color: isFilled ? starColor : Colors.grey[300]!, width: 2),
              ),
              child: Icon(
                isFilled ? Icons.star : Icons.star_border,
                color: starColor,
                size: 24,
              ),
            ),
          ),
        ],
      );
    } else {
      // Minggu 3 - 20 (Normal Checkbox)
      return Column(
        children: [
          Text(label, style: const TextStyle(fontSize: 10)),
          Checkbox(
            value: _getBool(s, type),
            onChanged: (val) => _toggle(s['nim'], type, val ?? false),
          ),
        ],
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Nilai ${widget.rombel['rombel_name']}'),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
      ),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(16),
            child: DropdownButtonFormField<int>(
              value: mingguKe,
              decoration: const InputDecoration(labelText: 'Jurnal Minggu Ke-'),
              items: List.generate(
                10,
                (i) => DropdownMenuItem(value: i + 1, child: Text('${i + 1}')),
              ),
              onChanged: (val) {
                if (val != null) {
                  setState(() => mingguKe = val);
                }
              },
            ),
          ),
          Expanded(
            child: isLoading && students.isEmpty
                ? const Center(child: CircularProgressIndicator())
                : ListView.builder(
                    itemCount: students.length,
                    itemBuilder: (context, index) {
                      final s = students[index];
                      return Card(
                        margin: const EdgeInsets.symmetric(
                          horizontal: 16,
                          vertical: 4,
                        ),
                        child: Padding(
                          padding: const EdgeInsets.all(12),
                          child: Row(
                            children: [
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      s['nama'],
                                      style: const TextStyle(
                                        fontWeight: FontWeight.bold,
                                      ),
                                    ),
                                    Text(
                                      s['nim'],
                                      style: const TextStyle(
                                        color: Colors.grey,
                                      ),
                                    ),
                                    const SizedBox(height: 4),
                                    Text(
                                      'Hafalan Numerasi: ${s['hafalan_tuntas']} Tuntas',
                                      style: const TextStyle(
                                        fontSize: 12,
                                        color: Colors.blue,
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                              _buildNilaiColumn(s, 'literasi', 'Literasi'),
                              const SizedBox(width: 8),
                              _buildNilaiColumn(s, 'numerasi', 'Numerasi'),
                            ],
                          ),
                        ),
                      );
                    },
                  ),
          ),
        ],
      ),
    );
  }
}
