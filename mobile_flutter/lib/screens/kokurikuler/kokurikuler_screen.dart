import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';
import 'koku_presensi_screen.dart';
import 'koku_jurnal_screen.dart';
import 'koku_nilai_screen.dart';
import 'koku_rekap_screen.dart';

class KokurikulerScreen extends StatefulWidget {
  final ApiService api;
  const KokurikulerScreen({Key? key, required this.api}) : super(key: key);

  @override
  _KokurikulerScreenState createState() => _KokurikulerScreenState();
}

class _KokurikulerScreenState extends State<KokurikulerScreen> {
  bool isLoading = true;
  List<dynamic> rombels = [];

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => isLoading = true);
    try {
      final res = await widget.api.get('get_kokurikuler_rombels');
      if (res['success']) {
        setState(() {
          rombels = res['data'];
        });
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
        title: const Text('Penilaian Ko-Kurikuler'),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
      ),
      body: isLoading 
        ? const Center(child: CircularProgressIndicator())
        : rombels.isEmpty 
          ? const Center(child: Text('Tidak ada kelas yang ditugaskan.'))
          : ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: rombels.length,
              itemBuilder: (context, index) {
                final r = rombels[index];
                return Card(
                  margin: const EdgeInsets.only(bottom: 16),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(16),
                    side: BorderSide(color: AppColors.primary, width: 2),
                  ),
                  child: Padding(
                    padding: const EdgeInsets.all(16),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(r['rombel_name'], style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                            Row(
                              children: [
                                if (r['is_coordinator'] == true) 
                                  Container(
                                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                    decoration: BoxDecoration(color: Colors.purple.shade100, borderRadius: BorderRadius.circular(8)),
                                    child: const Text('Koor', style: TextStyle(fontSize: 12, color: Colors.purple)),
                                  ),
                                const SizedBox(width: 4),
                                if (r['is_facilitator'] == true)
                                  Container(
                                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                    decoration: BoxDecoration(color: Colors.green.shade100, borderRadius: BorderRadius.circular(8)),
                                    child: const Text('Fasil', style: TextStyle(fontSize: 12, color: Colors.green)),
                                  ),
                              ],
                            )
                          ],
                        ),
                        const Divider(),
                        const Text('KOORDINATOR KELAS', style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Colors.grey)),
                        ...(r['coordinators'] as List).map((c) => Text('• $c', style: const TextStyle(fontSize: 14))),
                        if ((r['coordinators'] as List).isEmpty) const Text('Belum ditunjuk', style: TextStyle(color: Colors.red, fontStyle: FontStyle.italic)),
                        const SizedBox(height: 8),
                        const Text('FASILITATOR KELAS', style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Colors.grey)),
                        ...(r['facilitators'] as List).map((f) => Text('• $f', style: const TextStyle(fontSize: 14))),
                        if ((r['facilitators'] as List).isEmpty) const Text('Belum ditunjuk', style: TextStyle(color: Colors.red, fontStyle: FontStyle.italic)),
                        const SizedBox(height: 16),
                        
                        SizedBox(
                          width: double.infinity,
                          child: ElevatedButton.icon(
                            icon: const Icon(Icons.edit_square),
                            label: const Text('Mulai Penilaian'),
                            style: ElevatedButton.styleFrom(
                              backgroundColor: Colors.blue,
                              foregroundColor: Colors.white,
                              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8))
                            ),
                            onPressed: () {
                              Navigator.push(context, MaterialPageRoute(builder: (_) => KokuNilaiScreen(api: widget.api, rombel: r)));
                            },
                          ),
                        ),
                        const SizedBox(height: 8),
                        Row(
                          children: [
                            Expanded(
                              child: ElevatedButton.icon(
                                icon: const Icon(Icons.person, size: 16),
                                label: const Text('Presensi', style: TextStyle(fontSize: 12)),
                                style: ElevatedButton.styleFrom(backgroundColor: Colors.green, foregroundColor: Colors.white),
                                onPressed: () {
                                  Navigator.push(context, MaterialPageRoute(builder: (_) => KokuPresensiScreen(api: widget.api, rombel: r)));
                                },
                              ),
                            ),
                            const SizedBox(width: 8),
                            Expanded(
                              child: ElevatedButton.icon(
                                icon: const Icon(Icons.book, size: 16),
                                label: const Text('Jurnal', style: TextStyle(fontSize: 12)),
                                style: ElevatedButton.styleFrom(backgroundColor: Colors.lightBlue, foregroundColor: Colors.white),
                                onPressed: () {
                                  Navigator.push(context, MaterialPageRoute(builder: (_) => KokuJurnalScreen(api: widget.api, rombel: r)));
                                },
                              ),
                            ),
                            const SizedBox(width: 8),
                            Expanded(
                              child: ElevatedButton.icon(
                                icon: const Icon(Icons.table_chart, size: 16),
                                label: const Text('Rekap', style: TextStyle(fontSize: 12)),
                                style: ElevatedButton.styleFrom(backgroundColor: Colors.orange, foregroundColor: Colors.white),
                                onPressed: () {
                                  Navigator.push(context, MaterialPageRoute(builder: (_) => KokuRekapScreen(api: widget.api, rombel: r)));
                                },
                              ),
                            ),
                          ],
                        )
                      ],
                    )
                  )
                );
              }
          )
    );
  }
}
