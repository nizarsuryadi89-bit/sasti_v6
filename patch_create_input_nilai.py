import os

content = """import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class InputNilaiScreen extends StatefulWidget {
  final ApiService api;
  final Map<String, dynamic> jadwal;
  
  const InputNilaiScreen({
    Key? key,
    required this.api,
    required this.jadwal,
  }) : super(key: key);

  @override
  _InputNilaiScreenState createState() => _InputNilaiScreenState();
}

class _InputNilaiScreenState extends State<InputNilaiScreen> {
  bool _isLoading = true;
  bool _isSaving = false;
  List<dynamic> _students = [];
  
  // Controllers Map: nim -> { field -> TextEditingController }
  final Map<String, Map<String, TextEditingController>> _controllers = {};
  
  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => _isLoading = true);
    try {
      final res = await widget.api.getNilaiMapel(
        widget.jadwal['jadwal_id']?.toString() ?? '',
        widget.jadwal['rombel_id']?.toString() ?? '',
      );
      
      if (res['success'] == true && res['data'] != null) {
        _students = res['data'];
        
        // Initialize controllers
        for (var student in _students) {
          final nim = student['nim'].toString();
          _controllers[nim] = {
            'tugas1': TextEditingController(text: _formatValue(student['tugas1'])),
            'tugas2': TextEditingController(text: _formatValue(student['tugas2'])),
            'tugas3': TextEditingController(text: _formatValue(student['tugas3'])),
            'tugas4': TextEditingController(text: _formatValue(student['tugas4'])),
            'uh1': TextEditingController(text: _formatValue(student['uh1'])),
            'uh2': TextEditingController(text: _formatValue(student['uh2'])),
            'uts': TextEditingController(text: _formatValue(student['uts'])),
            'uas': TextEditingController(text: _formatValue(student['uas'])),
            'sikap': TextEditingController(text: _formatValue(student['sikap'])),
          };
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Gagal memuat data: $e'), backgroundColor: AppColors.error),
        );
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }
  
  String _formatValue(dynamic val) {
    if (val == null) return '';
    if (val is num && val == 0) return '';
    return val.toString();
  }

  Future<void> _simpanBatch() async {
    FocusScope.of(context).unfocus(); // Close keyboard
    setState(() => _isSaving = true);
    try {
      List<Map<String, dynamic>> payload = [];
      
      for (var student in _students) {
        final nim = student['nim'].toString();
        final ctrls = _controllers[nim]!;
        
        // Only include if at least one field is filled
        bool hasValue = ctrls.values.any((c) => c.text.isNotEmpty);
        if (hasValue) {
          payload.add({
            'jadwal_id': widget.jadwal['jadwal_id'],
            'siswa_nim': nim,
            'tugas1': ctrls['tugas1']!.text,
            'tugas2': ctrls['tugas2']!.text,
            'tugas3': ctrls['tugas3']!.text,
            'tugas4': ctrls['tugas4']!.text,
            'uh1': ctrls['uh1']!.text,
            'uh2': ctrls['uh2']!.text,
            'uts': ctrls['uts']!.text,
            'uas': ctrls['uas']!.text,
            'sikap': ctrls['sikap']!.text,
          });
        }
      }
      
      if (payload.isEmpty) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Tidak ada nilai yang diinputkan')),
        );
        setState(() => _isSaving = false);
        return;
      }

      final res = await widget.api.simpanNilaiMapel(payload);
      if (res['success'] == true) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Nilai berhasil disimpan'), backgroundColor: Colors.green),
          );
        }
      } else {
        throw Exception(res['message'] ?? 'Gagal menyimpan');
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: $e'), backgroundColor: AppColors.error),
        );
      }
    } finally {
      if (mounted) setState(() => _isSaving = false);
    }
  }

  Widget _buildInputField(String label, TextEditingController controller) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(label, style: TextStyle(fontSize: 12, color: Colors.grey[700], fontWeight: FontWeight.w600)),
        const SizedBox(height: 4),
        TextField(
          controller: controller,
          keyboardType: const TextInputType.numberWithOptions(decimal: true),
          decoration: InputDecoration(
            isDense: true,
            contentPadding: const EdgeInsets.symmetric(horizontal: 8, vertical: 10),
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(6),
              borderSide: BorderSide(color: Colors.grey.shade300),
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(6),
              borderSide: BorderSide(color: Colors.grey.shade300),
            ),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(6),
              borderSide: BorderSide(color: AppColors.primary),
            ),
            filled: true,
            fillColor: Colors.grey.shade50,
          ),
          style: const TextStyle(fontSize: 14),
        ),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.grey[100],
      appBar: AppBar(
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Input Rekap Nilai', style: TextStyle(fontSize: 16)),
            Text(
              '${widget.jadwal['nama_mapel']} • ${widget.jadwal['rombel_nama']}',
              style: const TextStyle(fontSize: 12, fontWeight: FontWeight.normal, color: Colors.white70),
            ),
          ],
        ),
        actions: [
          _isLoading 
            ? const SizedBox()
            : Padding(
                padding: const EdgeInsets.only(right: 12, top: 10, bottom: 10),
                child: ElevatedButton.icon(
                  onPressed: _isSaving ? null : _simpanBatch,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.orange.shade600,
                    foregroundColor: Colors.white,
                    elevation: 0,
                    padding: const EdgeInsets.symmetric(horizontal: 12),
                  ),
                  icon: _isSaving 
                      ? const SizedBox(width: 16, height: 16, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                      : const Icon(Icons.save_rounded, size: 16),
                  label: const Text('Simpan', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 13)),
                ),
              ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _students.isEmpty
              ? const Center(child: Text('Data siswa tidak ditemukan'))
              : ListView.builder(
                  padding: const EdgeInsets.all(12),
                  itemCount: _students.length,
                  itemBuilder: (context, index) {
                    final s = _students[index];
                    final nim = s['nim'].toString();
                    final ctrls = _controllers[nim]!;
                    
                    return Card(
                      margin: const EdgeInsets.only(bottom: 8),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                      elevation: 1,
                      child: ExpansionTile(
                        backgroundColor: Colors.transparent,
                        collapsedBackgroundColor: Colors.transparent,
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                        collapsedShape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                        tilePadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
                        leading: CircleAvatar(
                          backgroundColor: AppColors.primary.withOpacity(0.1),
                          backgroundImage: s['foto'] != null && s['foto'] != '' 
                              ? NetworkImage('http://localhost/sasti_v5/assets/img/siswa/${s['foto']}') 
                              : null,
                          child: s['foto'] == null || s['foto'] == '' 
                              ? Text(s['nama'].substring(0, 1).toUpperCase(), style: TextStyle(color: AppColors.primary, fontWeight: FontWeight.bold))
                              : null,
                        ),
                        title: Text(
                          s['nama'],
                          style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14),
                        ),
                        subtitle: Text(
                          nim,
                          style: TextStyle(fontSize: 12, color: Colors.grey[600]),
                        ),
                        children: [
                          Container(
                            padding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                const Divider(height: 1),
                                const SizedBox(height: 12),
                                // Tugas
                                const Text('Nilai Tugas (30%)', style: TextStyle(fontSize: 13, fontWeight: FontWeight.bold, color: Colors.blue)),
                                const SizedBox(height: 8),
                                Row(
                                  children: [
                                    Expanded(child: _buildInputField('T1', ctrls['tugas1']!)),
                                    const SizedBox(width: 8),
                                    Expanded(child: _buildInputField('T2', ctrls['tugas2']!)),
                                    const SizedBox(width: 8),
                                    Expanded(child: _buildInputField('T3', ctrls['tugas3']!)),
                                    const SizedBox(width: 8),
                                    Expanded(child: _buildInputField('T4', ctrls['tugas4']!)),
                                  ],
                                ),
                                const SizedBox(height: 16),
                                // UH
                                const Text('Nilai Ulangan Harian (30%)', style: TextStyle(fontSize: 13, fontWeight: FontWeight.bold, color: Colors.green)),
                                const SizedBox(height: 8),
                                Row(
                                  children: [
                                    Expanded(child: _buildInputField('H1', ctrls['uh1']!)),
                                    const SizedBox(width: 8),
                                    Expanded(child: _buildInputField('H2', ctrls['uh2']!)),
                                    const SizedBox(width: 8),
                                    Expanded(child: const SizedBox()),
                                    const SizedBox(width: 8),
                                    Expanded(child: const SizedBox()),
                                  ],
                                ),
                                const SizedBox(height: 16),
                                // Ujian & Sikap
                                const Text('Ujian (40%) & Sikap', style: TextStyle(fontSize: 13, fontWeight: FontWeight.bold, color: Colors.orange)),
                                const SizedBox(height: 8),
                                Row(
                                  children: [
                                    Expanded(child: _buildInputField('UTS', ctrls['uts']!)),
                                    const SizedBox(width: 8),
                                    Expanded(child: _buildInputField('UAS', ctrls['uas']!)),
                                    const SizedBox(width: 8),
                                    Expanded(child: _buildInputField('SIKAP', ctrls['sikap']!)),
                                  ],
                                ),
                              ],
                            ),
                          )
                        ],
                      ),
                    );
                  },
                ),
    );
  }
}
"""

with open("mobile_flutter/lib/screens/mapel/input_nilai_screen.dart", "w") as f:
    f.write(content)

