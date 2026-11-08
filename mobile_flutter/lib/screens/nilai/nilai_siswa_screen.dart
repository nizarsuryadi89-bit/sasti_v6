import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class NilaiSiswaScreen extends StatefulWidget {
  final ApiService api;
  
  const NilaiSiswaScreen({Key? key, required this.api}) : super(key: key);

  @override
  _NilaiSiswaScreenState createState() => _NilaiSiswaScreenState();
}

class _NilaiSiswaScreenState extends State<NilaiSiswaScreen> {
  bool _isLoading = true;
  List<dynamic> _nilaiList = [];
  String? _error;

  @override
  void initState() {
    super.initState();
    _loadNilai();
  }

  Future<void> _loadNilai() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      final res = await widget.api.getNilaiSiswa();
      if (mounted) {
        setState(() {
          _isLoading = false;
          if (res['success'] == true) {
            _nilaiList = res['data'] ?? [];
          } else {
            _error = res['message'] ?? 'Gagal memuat nilai';
          }
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _isLoading = false;
          _error = 'Terjadi kesalahan jaringan';
        });
      }
    }
  }

  Widget _buildNilaiRow(String label, dynamic nilai) {
    String displayValue = (nilai == null || nilai.toString().isEmpty || nilai.toString() == '0') ? '-' : nilai.toString();
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(color: AppColors.textSub)),
          Text(
            displayValue,
            style: TextStyle(
              fontWeight: FontWeight.bold,
              color: displayValue == '-' ? Colors.grey : AppColors.textMain,
            ),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Nilai Saya', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
        backgroundColor: AppColors.primary,
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      const Icon(Icons.error_outline, size: 64, color: Colors.red),
                      const SizedBox(height: 16),
                      Text(_error!, style: const TextStyle(color: Colors.red, fontSize: 16)),
                      const SizedBox(height: 16),
                      ElevatedButton(
                        onPressed: _loadNilai,
                        child: const Text('Coba Lagi'),
                      )
                    ],
                  ),
                )
              : _nilaiList.isEmpty
                  ? Center(
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Icon(Icons.assignment_turned_in, size: 80, color: Colors.grey.shade300),
                          const SizedBox(height: 16),
                          Text('Belum ada nilai yang dimasukkan', style: TextStyle(color: Colors.grey.shade500, fontSize: 16)),
                        ],
                      ),
                    )
                  : ListView.builder(
                      padding: const EdgeInsets.all(16),
                      itemCount: _nilaiList.length,
                      itemBuilder: (context, index) {
                        final item = _nilaiList[index];
                        return Card(
                          margin: const EdgeInsets.only(bottom: 16),
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
                          elevation: 2,
                          child: Padding(
                            padding: const EdgeInsets.all(16),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Row(
                                  children: [
                                    Container(
                                      padding: const EdgeInsets.all(8),
                                      decoration: BoxDecoration(
                                        color: AppColors.primary.withOpacity(0.1),
                                        borderRadius: BorderRadius.circular(8),
                                      ),
                                      child: const Icon(Icons.menu_book_rounded, color: AppColors.primary),
                                    ),
                                    const SizedBox(width: 12),
                                    Expanded(
                                      child: Text(
                                        item['nama_mapel'] ?? 'Mata Pelajaran',
                                        style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: AppColors.textMain),
                                      ),
                                    ),
                                  ],
                                ),
                                const Divider(height: 24),
                                Row(
                                  children: [
                                    Expanded(
                                      child: Column(
                                        children: [
                                          _buildNilaiRow('UH 1', item['uh1']),
                                          _buildNilaiRow('UH 2', item['uh2']),
                                          _buildNilaiRow('UTS', item['uts']),
                                          _buildNilaiRow('UAS', item['uas']),
                                        ],
                                      ),
                                    ),
                                    const SizedBox(width: 24),
                                    Expanded(
                                      child: Column(
                                        children: [
                                          _buildNilaiRow('Tugas 1', item['tugas1']),
                                          _buildNilaiRow('Tugas 2', item['tugas2']),
                                          _buildNilaiRow('Tugas 3', item['tugas3']),
                                          _buildNilaiRow('Tugas 4', item['tugas4']),
                                        ],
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
