import os

screens = {
    "kokurikuler_screen.dart": """import 'package:flutter/material.dart';
import '../../services/api_service.dart';
import '../../theme/app_theme.dart';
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
""",

    "koku_presensi_screen.dart": """import 'package:flutter/material.dart';
import '../../services/api_service.dart';
import '../../theme/app_theme.dart';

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
""",

    "koku_jurnal_screen.dart": """import 'package:flutter/material.dart';
import '../../services/api_service.dart';
import '../../theme/app_theme.dart';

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
""",

    "koku_nilai_screen.dart": """import 'package:flutter/material.dart';
import '../../services/api_service.dart';
import '../../theme/app_theme.dart';

class KokuNilaiScreen extends StatefulWidget {
  final ApiService api;
  final Map<String, dynamic> rombel;
  const KokuNilaiScreen({Key? key, required this.api, required this.rombel}) : super(key: key);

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
      final res = await widget.api.get('get_kokurikuler_nilai?rombel_id=${widget.rombel['rombel_id']}');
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

  Future<void> _toggle(String nim, String type, bool value) async {
    try {
      final val = value ? 1 : 0;
      await widget.api.post('save_kokurikuler_nilai_mingguan', {
        'nim': nim,
        'rombel_id': widget.rombel['rombel_id'],
        'minggu_ke': mingguKe,
        'type': type,
        'value': val
      });
      _loadData(); // refresh quietly
    } catch (e) {
      // Error
    }
  }

  bool _getBool(dynamic s, String type) {
    if (s['jurnal_mingguan'] == null) return false;
    final map = s['jurnal_mingguan'][mingguKe.toString()];
    if (map == null) return false;
    return map[type] == '1' || map[type] == 1;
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
              items: List.generate(10, (i) => DropdownMenuItem(value: i+1, child: Text('${i+1}'))),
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
                      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
                      child: Padding(
                        padding: const EdgeInsets.all(12),
                        child: Row(
                          children: [
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(s['nama'], style: const TextStyle(fontWeight: FontWeight.bold)),
                                  Text(s['nim'], style: const TextStyle(color: Colors.grey)),
                                  const SizedBox(height: 4),
                                  Text('Hafalan Numerasi: ${s['hafalan_tuntas']} Tuntas', style: const TextStyle(fontSize: 12, color: Colors.blue)),
                                ],
                              )
                            ),
                            Column(
                              children: [
                                const Text('Literasi', style: TextStyle(fontSize: 10)),
                                Checkbox(
                                  value: _getBool(s, 'literasi'),
                                  onChanged: (val) => _toggle(s['nim'], 'literasi', val ?? false)
                                )
                              ],
                            ),
                            Column(
                              children: [
                                const Text('Numerasi', style: TextStyle(fontSize: 10)),
                                Checkbox(
                                  value: _getBool(s, 'numerasi'),
                                  onChanged: (val) => _toggle(s['nim'], 'numerasi', val ?? false)
                                )
                              ],
                            )
                          ],
                        )
                      )
                    );
                  },
                )
          )
        ],
      ),
    );
  }
}
""",

    "koku_rekap_screen.dart": """import 'package:flutter/material.dart';
import '../../services/api_service.dart';
import '../../theme/app_theme.dart';

class KokuRekapScreen extends StatefulWidget {
  final ApiService api;
  final Map<String, dynamic> rombel;
  const KokuRekapScreen({Key? key, required this.api, required this.rombel}) : super(key: key);

  @override
  _KokuRekapScreenState createState() => _KokuRekapScreenState();
}

class _KokuRekapScreenState extends State<KokuRekapScreen> {
  bool isLoading = true;
  List<dynamic> students = [];

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => isLoading = true);
    try {
      final res = await widget.api.get('get_kokurikuler_rekap?rombel_id=${widget.rombel['rombel_id']}');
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

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Rekap ${widget.rombel['rombel_name']}'),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
      ),
      body: isLoading 
        ? const Center(child: CircularProgressIndicator())
        : SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            child: SingleChildScrollView(
              child: DataTable(
                headingRowColor: WidgetStateProperty.all(AppColors.primary.withOpacity(0.1)),
                columns: [
                  const DataColumn(label: Text('No')),
                  const DataColumn(label: Text('Nama')),
                  ...List.generate(20, (i) => DataColumn(label: Text('P${i+1}')))
                ],
                rows: List.generate(students.length, (index) {
                  final s = students[index];
                  return DataRow(
                    cells: [
                      DataCell(Text('${index+1}')),
                      DataCell(Text(s['nama'])),
                      ...List.generate(20, (i) {
                        final stat = s['absensi'][(i+1).toString()] ?? '-';
                        return DataCell(Text(stat.toString()));
                      })
                    ]
                  );
                }),
              ),
            ),
          )
    );
  }
}
"""
}

base_path = "mobile_flutter/lib/screens/kokurikuler"
for fname, content in screens.items():
    with open(os.path.join(base_path, fname), "w") as f:
        f.write(content)

