import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class PiketScreen extends StatefulWidget {
  final ApiService api;
  const PiketScreen({Key? key, required this.api}) : super(key: key);

  @override
  _PiketScreenState createState() => _PiketScreenState();
}

class _PiketScreenState extends State<PiketScreen> {
  bool isLoading = false;
  List<dynamic> jenisKesiangan = [];
  List<dynamic> rombelList = [];
  List<dynamic> siswaList = [];
  List<dynamic> kesianganHariIni = [];

  String? selectedJenis;
  String? selectedRombel;
  String? selectedSiswa;
  bool isLoadingSiswa = false;
  bool isSaving = false;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => isLoading = true);
    try {
      final res = await widget.api.get('get_piket_data');
      if (res['success']) {
        setState(() {
          jenisKesiangan = res['data']['kesiangan_jenis'] ?? [];
          rombelList = res['data']['rombel'] ?? [];
          kesianganHariIni = res['data']['kesiangan_hari_ini'] ?? [];
          if (jenisKesiangan.isNotEmpty) {
            selectedJenis = jenisKesiangan[0]['pelanggaran_id'].toString();
          }
        });
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    } finally {
      setState(() => isLoading = false);
    }
  }

  Future<void> _loadSiswa(String rombelId) async {
    setState(() {
      isLoadingSiswa = true;
      siswaList = [];
      selectedSiswa = null;
    });
    try {
      final res = await widget.api.get('get_siswa_by_rombel?rombel_id=$rombelId');
      if (res['success']) {
        setState(() {
          siswaList = res['data'] ?? [];
        });
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error load siswa: $e')));
    } finally {
      setState(() => isLoadingSiswa = false);
    }
  }

  Future<void> _saveKesiangan() async {
    if (selectedJenis == null || selectedSiswa == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Pilih jenis kesiangan dan siswa!')));
      return;
    }
    setState(() => isSaving = true);
    try {
      final res = await widget.api.post('save_piket_kesiangan', {
        'nim': selectedSiswa,
        'pelanggaran_id': selectedJenis
      });
      if (res['success']) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(res['message'])));
        // Refresh data
        _loadData();
        setState(() {
          selectedSiswa = null;
        });
      } else {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(res['message'] ?? 'Gagal menyimpan')));
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    } finally {
      setState(() => isSaving = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Jurnal Piket'),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
      ),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('Jenis Kesiangan', style: TextStyle(fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  DropdownButtonFormField<String>(
                    decoration: const InputDecoration(border: OutlineInputBorder(), contentPadding: EdgeInsets.symmetric(horizontal: 12)),
                    value: selectedJenis,
                    isExpanded: true,
                    items: jenisKesiangan.map<DropdownMenuItem<String>>((jenis) {
                      return DropdownMenuItem<String>(
                        value: jenis['pelanggaran_id'].toString(),
                        child: Text(jenis['pelanggaran_nama']),
                      );
                    }).toList(),
                    onChanged: (val) {
                      setState(() => selectedJenis = val);
                    },
                  ),
                  const SizedBox(height: 16),
                  const Text('Pilih Berdasarkan Kelas', style: TextStyle(fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  DropdownButtonFormField<String>(
                    decoration: const InputDecoration(border: OutlineInputBorder(), contentPadding: EdgeInsets.symmetric(horizontal: 12)),
                    hint: const Text('-- Pilih Kelas --'),
                    value: selectedRombel,
                    isExpanded: true,
                    items: rombelList.map<DropdownMenuItem<String>>((r) {
                      return DropdownMenuItem<String>(
                        value: r['rombel_id'].toString(),
                        child: Text(r['rombel_nama'] ?? r['rombel_name'] ?? 'Rombel ${r['rombel_id']}'),
                      );
                    }).toList(),
                    onChanged: (val) {
                      if (val != null) {
                        setState(() => selectedRombel = val);
                        _loadSiswa(val);
                      }
                    },
                  ),
                  const SizedBox(height: 16),
                  if (isLoadingSiswa)
                    const Center(child: CircularProgressIndicator())
                  else if (siswaList.isNotEmpty) ...[
                    const Text('Daftar Siswa', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16, color: Colors.blue)),
                    const SizedBox(height: 8),
                    ListView.builder(
                      shrinkWrap: true,
                      physics: const NeverScrollableScrollPhysics(),
                      itemCount: siswaList.length,
                      itemBuilder: (context, index) {
                        final s = siswaList[index];
                        final nim = s['nim'].toString();
                        final bool isSavingThis = isSaving && selectedSiswa == nim;
                        
                        return Card(
                          margin: const EdgeInsets.only(bottom: 8),
                          child: Padding(
                            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 12),
                            child: Row(
                              children: [
                                Expanded(
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(s['nama'] ?? '-', style: const TextStyle(fontWeight: FontWeight.bold)),
                                      const SizedBox(height: 4),
                                      Text(nim, style: const TextStyle(color: Colors.grey)),
                                    ],
                                  ),
                                ),
                                OutlinedButton.icon(
                                  onPressed: isSavingThis ? null : () {
                                    setState(() => selectedSiswa = nim);
                                    _saveKesiangan();
                                  },
                                  icon: isSavingThis
                                      ? const SizedBox(width: 16, height: 16, child: CircularProgressIndicator(strokeWidth: 2))
                                      : const Icon(Icons.access_time, size: 18),
                                  label: const Text('Kesiangan'),
                                  style: OutlinedButton.styleFrom(
                                    foregroundColor: Colors.blue,
                                    side: const BorderSide(color: Colors.blue),
                                  ),
                                )
                              ],
                            ),
                          ),
                        );
                      },
                    ),
                  ],
                  const SizedBox(height: 24),
                  const Text('Siswa Kesiangan Hari Ini', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16, color: Colors.green)),
                  const SizedBox(height: 8),
                  if (kesianganHariIni.isEmpty)
                    const Text('Belum ada siswa yang tercatat kesiangan hari ini.')
                  else
                    ListView.builder(
                      shrinkWrap: true,
                      physics: const NeverScrollableScrollPhysics(),
                      itemCount: kesianganHariIni.length,
                      itemBuilder: (context, index) {
                        final k = kesianganHariIni[index];
                        return Card(
                          margin: const EdgeInsets.only(bottom: 8),
                          child: ListTile(
                            leading: const Icon(Icons.access_time, color: Colors.orange),
                            title: Text(k['nama'] ?? '-', style: const TextStyle(fontWeight: FontWeight.bold)),
                            subtitle: Text('${k['rombel_nama'] ?? '-'} | NIS: ${k['nim']}'),
                            trailing: Container(
                              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                              decoration: BoxDecoration(color: Colors.orange, borderRadius: BorderRadius.circular(4)),
                              child: Text('${k['pelanggaran_point']} Poin', style: const TextStyle(color: Colors.white, fontSize: 12, fontWeight: FontWeight.bold)),
                            ),
                          )
                        );
                      },
                    )
                ],
              ),
            ),
    );
  }
}
