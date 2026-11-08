import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class KokuJurnalScreen extends StatefulWidget {
  final ApiService api;
  final Map<String, dynamic> rombel;
  const KokuJurnalScreen({Key? key, required this.api, required this.rombel}) : super(key: key);

  @override
  _KokuJurnalScreenState createState() => _KokuJurnalScreenState();
}

class _KokuJurnalScreenState extends State<KokuJurnalScreen> {
  bool isLoading = false;
  int pertemuanKe = 1;
  DateTime selectedDate = DateTime.now();
  
  final txtMateri = TextEditingController();
  final txtKegiatan = TextEditingController();
  final txtKendala = TextEditingController();
  final txtSolusi = TextEditingController();

  List<dynamic> jurnals = [];

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => isLoading = true);
    try {
      final res = await widget.api.get('get_kokurikuler_jurnal?rombel_id=${widget.rombel['rombel_id']}');
      if (res['success']) {
        setState(() {
          jurnals = res['data'];
        });
      }
    } catch (e) {
      // Error
    } finally {
      setState(() => isLoading = false);
    }
  }

  Future<void> _save() async {
    setState(() => isLoading = true);
    try {
      final res = await widget.api.post('save_kokurikuler_jurnal', {
        'rombel_id': widget.rombel['rombel_id'],
        'pertemuan_ke': pertemuanKe,
        'tanggal': "${selectedDate.year}-${selectedDate.month.toString().padLeft(2,'0')}-${selectedDate.day.toString().padLeft(2,'0')}",
        'materi': txtMateri.text,
        'kegiatan': txtKegiatan.text,
        'kendala': txtKendala.text,
        'solusi': txtSolusi.text
      });
      if (res['success']) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Jurnal berhasil disimpan')));
        _loadData();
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
        title: Text('Jurnal ${widget.rombel['rombel_name']}'),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Expanded(
                  child: DropdownButtonFormField<int>(
                    value: pertemuanKe,
                    decoration: const InputDecoration(labelText: 'Pertemuan Ke'),
                    items: List.generate(20, (i) => DropdownMenuItem(value: i+1, child: Text('${i+1}'))),
                    onChanged: (val) {
                      if (val != null) setState(() => pertemuanKe = val);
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
            ),
            const SizedBox(height: 16),
            TextField(controller: txtMateri, decoration: const InputDecoration(labelText: 'Materi'), maxLines: 2),
            const SizedBox(height: 16),
            TextField(controller: txtKegiatan, decoration: const InputDecoration(labelText: 'Kegiatan'), maxLines: 2),
            const SizedBox(height: 16),
            TextField(controller: txtKendala, decoration: const InputDecoration(labelText: 'Kendala'), maxLines: 2),
            const SizedBox(height: 16),
            TextField(controller: txtSolusi, decoration: const InputDecoration(labelText: 'Solusi'), maxLines: 2),
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                style: ElevatedButton.styleFrom(backgroundColor: AppColors.primary, foregroundColor: Colors.white, padding: const EdgeInsets.all(16)),
                onPressed: isLoading ? null : _save,
                child: const Text('Simpan Jurnal'),
              ),
            ),
            const SizedBox(height: 32),
            const Text('Riwayat Jurnal', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            if (jurnals.isEmpty) const Text('Belum ada riwayat.'),
            ...jurnals.map((j) => Card(
              margin: const EdgeInsets.only(bottom: 8),
              child: ListTile(
                title: Text('Pertemuan Ke-${j['pertemuan_ke']} (${j['tanggal']})'),
                subtitle: Text('Materi: ${j['materi']}'),
                isThreeLine: true,
              ),
            )).toList()
          ],
        ),
      ),
    );
  }
}
