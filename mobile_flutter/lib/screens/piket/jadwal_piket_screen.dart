import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class JadwalPiketScreen extends StatefulWidget {
  final ApiService api;
  const JadwalPiketScreen({Key? key, required this.api}) : super(key: key);

  @override
  _JadwalPiketScreenState createState() => _JadwalPiketScreenState();
}

class _JadwalPiketScreenState extends State<JadwalPiketScreen> {
  bool isLoading = false;
  Map<String, dynamic> jadwalHari = {};

  final List<String> daysOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => isLoading = true);
    try {
      final res = await widget.api.get('get_jadwal_piket');
      if (res['success']) {
        setState(() {
          jadwalHari = res['data'] ?? {};
        });
      } else {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(res['message'] ?? 'Gagal memuat jadwal')));
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    } finally {
      setState(() => isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Jadwal Piket'),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
      ),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _loadData,
              child: jadwalHari.isEmpty
                  ? const Center(child: Text('Tidak ada jadwal piket'))
                  : ListView(
                      padding: const EdgeInsets.all(16),
                      children: daysOrder.where((hari) => jadwalHari.containsKey(hari)).map((hari) {
                        final listGuru = jadwalHari[hari] as List<dynamic>;
                        return Card(
                          margin: const EdgeInsets.only(bottom: 16),
                          elevation: 2,
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Container(
                                width: double.infinity,
                                padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                                decoration: BoxDecoration(
                                  color: AppColors.primary.withOpacity(0.1),
                                  borderRadius: const BorderRadius.vertical(top: Radius.circular(12)),
                                ),
                                child: Text(
                                  hari,
                                  style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 18, color: AppColors.primary),
                                ),
                              ),
                              ListView.builder(
                                shrinkWrap: true,
                                physics: const NeverScrollableScrollPhysics(),
                                itemCount: listGuru.length,
                                itemBuilder: (context, index) {
                                  final g = listGuru[index];
                                  return ListTile(
                                    leading: CircleAvatar(
                                      backgroundColor: AppColors.primary,
                                      child: const Icon(Icons.person, color: Colors.white),
                                    ),
                                    title: Text(g['nama_guru'] ?? '-', style: const TextStyle(fontWeight: FontWeight.bold)),
                                    subtitle: Text('Status: ${g['status']}'),
                                  );
                                },
                              ),
                            ],
                          ),
                        );
                      }).toList(),
                    ),
            ),
    );
  }
}
