import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';
import 'jurnal_7kahi_form_screen.dart';

class Jurnal7kahiScreen extends StatefulWidget {
  final ApiService api;

  const Jurnal7kahiScreen({Key? key, required this.api}) : super(key: key);

  @override
  _Jurnal7kahiScreenState createState() => _Jurnal7kahiScreenState();
}

class _Jurnal7kahiScreenState extends State<Jurnal7kahiScreen> {
  bool _isLoading = true;
  List<dynamic> _historyList = [];
  String? _error;
  bool _isFilledToday = false;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      final resStatus = await widget.api.check7KahiToday();
      final resHistory = await widget.api.get7KahiHistory();

      if (mounted) {
        setState(() {
          _isLoading = false;
          if (resStatus['success']) {
            _isFilledToday = resStatus['is_filled'];
          }
          if (resHistory['success']) {
            _historyList = resHistory['data'] ?? [];
          } else {
            _error = resHistory['message'] ?? 'Gagal memuat riwayat';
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

  void _navigateToForm() async {
    final result = await Navigator.push(
      context,
      MaterialPageRoute(
        builder: (_) => Jurnal7kahiFormScreen(api: widget.api),
      ),
    );

    if (result == true) {
      _loadData();
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Jurnal 7KAHI', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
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
                      Text(_error!, style: const TextStyle(color: Colors.red)),
                      const SizedBox(height: 16),
                      ElevatedButton(
                        onPressed: _loadData,
                        child: const Text('Coba Lagi'),
                      )
                    ],
                  ),
                )
              : Column(
                  children: [
                    Container(
                      width: double.infinity,
                      margin: const EdgeInsets.all(16),
                      padding: const EdgeInsets.all(20),
                      decoration: BoxDecoration(
                        gradient: LinearGradient(
                          colors: [AppColors.primary, AppColors.primary.withOpacity(0.8)],
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                        ),
                        borderRadius: BorderRadius.circular(20),
                        boxShadow: [
                          BoxShadow(
                            color: AppColors.primary.withOpacity(0.3),
                            blurRadius: 10,
                            offset: const Offset(0, 5),
                          ),
                        ],
                      ),
                      child: Column(
                        children: [
                          const Icon(Icons.star_rounded, color: Colors.yellow, size: 48),
                          const SizedBox(height: 8),
                          const Text(
                            '7 Kebiasaan Anak Hebat',
                            style: TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold),
                          ),
                          const SizedBox(height: 16),
                          ElevatedButton(
                            onPressed: _isFilledToday ? null : _navigateToForm,
                            style: ElevatedButton.styleFrom(
                              backgroundColor: Colors.white,
                              foregroundColor: AppColors.primary,
                              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                              padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                            ),
                            child: Text(
                              _isFilledToday ? 'Sudah Diisi Hari Ini' : 'Isi Jurnal Hari Ini',
                              style: const TextStyle(fontWeight: FontWeight.bold),
                            ),
                          )
                        ],
                      ),
                    ),
                    Expanded(
                      child: _historyList.isEmpty
                          ? Center(
                              child: Column(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Icon(Icons.history_rounded, size: 64, color: Colors.grey[300]),
                                  const SizedBox(height: 16),
                                  Text('Belum ada riwayat Jurnal 7KAHI', style: TextStyle(color: Colors.grey[500])),
                                ],
                              ),
                            )
                          : ListView.builder(
                              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                              itemCount: _historyList.length,
                              itemBuilder: (context, index) {
                                final item = _historyList[index];
                                final int totalCentang = 
                                    int.parse(item['kebiasaan_1'].toString()) +
                                    int.parse(item['kebiasaan_2'].toString()) +
                                    int.parse(item['kebiasaan_3'].toString()) +
                                    int.parse(item['kebiasaan_4'].toString()) +
                                    int.parse(item['kebiasaan_5'].toString()) +
                                    int.parse(item['kebiasaan_6'].toString()) +
                                    int.parse(item['kebiasaan_7'].toString());

                                return Card(
                                  margin: const EdgeInsets.only(bottom: 12),
                                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
                                  elevation: 2,
                                  child: Padding(
                                    padding: const EdgeInsets.all(16),
                                    child: Column(
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      children: [
                                        Row(
                                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                          children: [
                                            Text(
                                              item['tanggal'] ?? '-',
                                              style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                                            ),
                                            Container(
                                              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                              decoration: BoxDecoration(
                                                color: Colors.green.withOpacity(0.1),
                                                borderRadius: BorderRadius.circular(8),
                                              ),
                                              child: Text(
                                                '$totalCentang / 7',
                                                style: const TextStyle(color: Colors.green, fontWeight: FontWeight.bold),
                                              ),
                                            ),
                                          ],
                                        ),
                                        if (item['catatan_refleksi'] != null && item['catatan_refleksi'].toString().isNotEmpty) ...[
                                          const SizedBox(height: 8),
                                          Text(
                                            item['catatan_refleksi'],
                                            style: const TextStyle(color: AppColors.textSub, fontStyle: FontStyle.italic),
                                          ),
                                        ]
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
