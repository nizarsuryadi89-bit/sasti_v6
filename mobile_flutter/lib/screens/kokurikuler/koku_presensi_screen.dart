import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class KokuPresensiScreen extends StatefulWidget {
  final ApiService api;
  final Map<String, dynamic> rombel;
  const KokuPresensiScreen({Key? key, required this.api, required this.rombel}) : super(key: key);

  @override
  _KokuPresensiScreenState createState() => _KokuPresensiScreenState();
}

class _KokuPresensiScreenState extends State<KokuPresensiScreen> {
  bool isLoading = false;
  List<dynamic> students = [];
  int pertemuanKe = 1;
  DateTime selectedDate = DateTime.now();

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => isLoading = true);
    try {
      final res = await widget.api.get('get_kokurikuler_presensi?rombel_id=${widget.rombel['rombel_id']}&pertemuan_ke=$pertemuanKe');
      if (res['success']) {
        setState(() {
          students = res['data'];
        });
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    } finally {
      setState(() => isLoading = false);
    }
  }

  Future<void> _save() async {
    setState(() => isLoading = true);
    try {
      List<Map<String, dynamic>> absensi = students.map((s) => {
        'nim': s['nim'],
        'status': s['status'] ?? 'H'
      }).toList();

      final res = await widget.api.post('save_kokurikuler_presensi', {
        'rombel_id': widget.rombel['rombel_id'],
        'pertemuan_ke': pertemuanKe,
        'tanggal': "${selectedDate.year}-${selectedDate.month.toString().padLeft(2,'0')}-${selectedDate.day.toString().padLeft(2,'0')}",
        'absensi': absensi
      });
      if (res['success']) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Berhasil disimpan', style: TextStyle(color: Colors.white)), backgroundColor: Colors.green));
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
        title: Text('Presensi ${widget.rombel['rombel_name']}'),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
      ),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(16),
            child: Row(
              children: [
                Expanded(
                  child: DropdownButtonFormField<int>(
                    value: pertemuanKe,
                    decoration: const InputDecoration(labelText: 'Pertemuan Ke'),
                    items: List.generate(20, (i) => DropdownMenuItem(value: i+1, child: Text('${i+1}'))),
                    onChanged: (val) {
                      if (val != null) {
                        setState(() => pertemuanKe = val);
                        _loadData();
                      }
                    },
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: InkWell(
                    onTap: () async {
                      final picked = await showDatePicker(
                        context: context,
                        initialDate: selectedDate,
                        firstDate: DateTime(2020),
                        lastDate: DateTime(2030)
                      );
                      if (picked != null) setState(() => selectedDate = picked);
                    },
                    child: InputDecorator(
                      decoration: const InputDecoration(labelText: 'Tanggal'),
                      child: Text("${selectedDate.day}/${selectedDate.month}/${selectedDate.year}"),
                    ),
                  ),
                )
              ],
            )
          ),
          Expanded(
            child: isLoading 
              ? const Center(child: CircularProgressIndicator())
              : ListView.builder(
                  itemCount: students.length,
                  itemBuilder: (context, index) {
                    final s = students[index];
                    if (s['status'] == null || s['status'] == '') s['status'] = 'H';
                    return Card(
                      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
                      child: Padding(
                        padding: const EdgeInsets.all(12),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(s['nama'], style: const TextStyle(fontWeight: FontWeight.bold)),
                            Text(s['nim'], style: const TextStyle(color: Colors.grey)),
                            const SizedBox(height: 8),
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceAround,
                              children: ['H', 'S', 'I', 'A'].map((opt) => Row(
                                children: [
                                  Radio<String>(
                                    value: opt,
                                    groupValue: s['status'],
                                    onChanged: (val) {
                                      setState(() => s['status'] = val);
                                    },
                                  ),
                                  Text(opt)
                                ],
                              )).toList(),
                            )
                          ],
                        )
                      )
                    );
                  },
                )
          ),
          Container(
            padding: const EdgeInsets.all(16),
            width: double.infinity,
            child: ElevatedButton(
              style: ElevatedButton.styleFrom(backgroundColor: AppColors.primary, foregroundColor: Colors.white, padding: const EdgeInsets.all(16)),
              onPressed: isLoading ? null : _save,
              child: const Text('Simpan Presensi'),
            ),
          )
        ],
      ),
    );
  }
}
