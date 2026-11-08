import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class Jurnal7kahiFormScreen extends StatefulWidget {
  final ApiService api;

  const Jurnal7kahiFormScreen({Key? key, required this.api}) : super(key: key);

  @override
  _Jurnal7kahiFormScreenState createState() => _Jurnal7kahiFormScreenState();
}

class _Jurnal7kahiFormScreenState extends State<Jurnal7kahiFormScreen> {
  bool _isSubmitting = false;

  final Map<int, bool> _kebiasaan = {
    1: false,
    2: false,
    3: false,
    4: false,
    5: false,
    6: false,
    7: false,
  };

  final TextEditingController _refleksiController = TextEditingController();

  final List<Map<String, String>> _habitLabels = [
    {
      'title': '1. Bangun Pagi Tepat Waktu',
      'desc': 'Bangun pagi, Subuh / Doa Pagi tepat waktu.'
    },
    {
      'title': '2. Beribadah Tepat Waktu',
      'desc': 'Menjalankan ibadah 5 waktu / harian.'
    },
    {
      'title': '3. Berolahraga & Fisik',
      'desc': 'Aktivitas fisik / olahraga rutin 15-30 menit.'
    },
    {
      'title': '4. Makan Sehat & Bergizi',
      'desc': 'Makan makanan bergizi seimbang & air cukup.'
    },
    {
      'title': '5. Gemar Membaca & Belajar',
      'desc': 'Membaca buku / mengulang pelajaran sekolah.'
    },
    {
      'title': '6. Membantu Orang Tua',
      'desc': 'Bantu pekerjaan rumah & berbuat kebaikan.'
    },
    {
      'title': '7. Tidur Tepat Waktu',
      'desc': 'Istirahat cukup dan tidak begadangan di malam hari.'
    },
  ];

  @override
  void dispose() {
    _refleksiController.dispose();
    super.dispose();
  }

  void _submit() async {
    setState(() => _isSubmitting = true);

    Map<String, dynamic> data = {
      'kebiasaan_1': _kebiasaan[1] == true ? 1 : 0,
      'kebiasaan_2': _kebiasaan[2] == true ? 1 : 0,
      'kebiasaan_3': _kebiasaan[3] == true ? 1 : 0,
      'kebiasaan_4': _kebiasaan[4] == true ? 1 : 0,
      'kebiasaan_5': _kebiasaan[5] == true ? 1 : 0,
      'kebiasaan_6': _kebiasaan[6] == true ? 1 : 0,
      'kebiasaan_7': _kebiasaan[7] == true ? 1 : 0,
      'catatan_refleksi': _refleksiController.text,
    };

    try {
      final res = await widget.api.submit7Kahi(data);
      if (res['success']) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text(res['message'] ?? 'Berhasil disimpan'), backgroundColor: Colors.green),
          );
          Navigator.pop(context, true); // true indicates success
        }
      } else {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text(res['message'] ?? 'Gagal menyimpan'), backgroundColor: Colors.red),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Terjadi kesalahan jaringan'), backgroundColor: Colors.red),
        );
      }
    } finally {
      if (mounted) setState(() => _isSubmitting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Isi Jurnal 7KAHI', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
        backgroundColor: AppColors.primary,
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.blue.withOpacity(0.1),
                borderRadius: BorderRadius.circular(12),
                border: Border.all(color: Colors.blue.withOpacity(0.3)),
              ),
              child: const Row(
                children: [
                  Icon(Icons.info_outline, color: Colors.blue),
                  SizedBox(width: 12),
                  Expanded(
                    child: Text(
                      'Centang kebiasaan yang sudah kamu lakukan hari ini dengan jujur ya!',
                      style: TextStyle(color: Colors.blue, fontWeight: FontWeight.w600),
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 24),
            const Text(
              '7 Kebiasaan Anak Hebat',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: AppColors.textMain),
            ),
            const SizedBox(height: 12),
            ...List.generate(_habitLabels.length, (index) {
              int habitIndex = index + 1;
              return Card(
                elevation: 0,
                margin: const EdgeInsets.only(bottom: 8),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                  side: BorderSide(color: Colors.grey.shade300),
                ),
                child: CheckboxListTile(
                  value: _kebiasaan[habitIndex],
                  onChanged: (val) {
                    setState(() {
                      _kebiasaan[habitIndex] = val ?? false;
                    });
                  },
                  activeColor: AppColors.primary,
                  title: Text(
                    _habitLabels[index]['title']!,
                    style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14),
                  ),
                  subtitle: Text(
                    _habitLabels[index]['desc']!,
                    style: const TextStyle(fontSize: 12, color: Colors.grey),
                  ),
                ),
              );
            }),
            const SizedBox(height: 24),
            const Text(
              'Catatan Refleksi (Opsional)',
              style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: AppColors.textMain),
            ),
            const SizedBox(height: 8),
            TextField(
              controller: _refleksiController,
              maxLines: 3,
              decoration: InputDecoration(
                hintText: 'Tulis hal baik apa yang kamu pelajari hari ini...',
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                filled: true,
                fillColor: Colors.grey.shade50,
              ),
            ),
            const SizedBox(height: 32),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _isSubmitting ? null : _submit,
                style: ElevatedButton.styleFrom(
                  backgroundColor: AppColors.primary,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                ),
                child: _isSubmitting
                    ? const CircularProgressIndicator(color: Colors.white)
                    : const Text('Simpan Jurnal', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white)),
              ),
            ),
            const SizedBox(height: 24),
          ],
        ),
      ),
    );
  }
}
