import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../core/app_theme.dart';
import '../../core/api_service.dart';
import 'package:url_launcher/url_launcher.dart';

class MateriResponListScreen extends StatefulWidget {
  final ApiService api;
  final Map<String, dynamic> materiInfo;
  final Map<String, dynamic> jadwalInfo;

  const MateriResponListScreen({
    super.key,
    required this.api,
    required this.materiInfo,
    required this.jadwalInfo,
  });

  @override
  State<MateriResponListScreen> createState() => _MateriResponListScreenState();
}

class _MateriResponListScreenState extends State<MateriResponListScreen> {
  bool _isLoading = true;
  String? _errorMessage;
  List<dynamic> _sudahRespon = [];
  List<dynamic> _belumRespon = [];

  @override
  void initState() {
    super.initState();
    _fetchRespon();
  }

  Future<void> _fetchRespon() async {
    try {
      final res = await widget.api.getMateriResponGuru(
        widget.materiInfo['id'].toString(),
        widget.jadwalInfo['rombel_id'].toString(),
      );
      
      setState(() {
        _sudahRespon = res['sudah_respon'] ?? [];
        _belumRespon = res['belum_respon'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() {
        _errorMessage = e.toString();
        _isLoading = false;
      });
    }
  }

  void _showPenilaianBottomSheet(Map<String, dynamic> respon) {
    final TextEditingController skorController = TextEditingController(text: respon['skor']?.toString() ?? '');
    final TextEditingController feedbackController = TextEditingController(text: respon['feedback']?.toString() ?? '');
    bool isSaving = false;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setModalState) {
            return Padding(
              padding: EdgeInsets.only(
                bottom: MediaQuery.of(context).viewInsets.bottom,
                left: 20,
                right: 20,
                top: 20,
              ),
              child: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text('Penilaian Tugas', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                        IconButton(
                          icon: const Icon(Icons.close),
                          onPressed: () => Navigator.pop(context),
                        )
                      ],
                    ),
                    const Divider(),
                    Text('Siswa: ${respon['nama']}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                    const SizedBox(height: 16),
                    const Text('Jawaban Siswa:', style: TextStyle(fontWeight: FontWeight.bold, color: AppColors.textSub)),
                    const SizedBox(height: 8),
                    Container(
                      width: double.infinity,
                      padding: const EdgeInsets.all(12),
                      decoration: BoxDecoration(
                        color: Colors.grey.withValues(alpha: 0.1),
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Text(
                        (respon['teks'] != null && respon['teks'].toString().isNotEmpty) 
                            ? respon['teks'] 
                            : 'Tidak ada teks jawaban.',
                        style: const TextStyle(fontSize: 14),
                      ),
                    ),
                    if (respon['file_path'] != null && respon['file_path'].toString().isNotEmpty) ...[
                      const SizedBox(height: 12),
                      OutlinedButton.icon(
                        onPressed: () async {
                          final url = Uri.parse('${widget.api.baseUrl}/assets/respon/${respon['file_path']}');
                          if (await canLaunchUrl(url)) {
                            await launchUrl(url, mode: LaunchMode.externalApplication);
                          } else {
                            if (mounted) {
                              ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Tidak dapat membuka file')));
                            }
                          }
                        },
                        icon: const Icon(Icons.download, size: 18),
                        label: const Text('Unduh Lampiran Siswa'),
                      )
                    ],
                    const SizedBox(height: 20),
                    TextField(
                      controller: skorController,
                      keyboardType: const TextInputType.numberWithOptions(decimal: true),
                      decoration: InputDecoration(
                        labelText: 'Skor / Nilai',
                        border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                        prefixIcon: const Icon(Icons.score),
                      ),
                    ),
                    const SizedBox(height: 12),
                    TextField(
                      controller: feedbackController,
                      maxLines: 3,
                      decoration: InputDecoration(
                        labelText: 'Komentar / Feedback (Opsional)',
                        border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                        alignLabelWithHint: true,
                      ),
                    ),
                    const SizedBox(height: 24),
                    SizedBox(
                      width: double.infinity,
                      height: 50,
                      child: ElevatedButton(
                        style: ElevatedButton.styleFrom(
                          backgroundColor: AppColors.primary,
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                        ),
                        onPressed: isSaving ? null : () async {
                          setModalState(() => isSaving = true);
                          try {
                            double? skor;
                            if (skorController.text.isNotEmpty) {
                              skor = double.tryParse(skorController.text.replaceAll(',', '.'));
                            }
                            
                            final res = await widget.api.updateResponMateriGuru(
                              int.parse(respon['id'].toString()), 
                              skor, 
                              feedbackController.text
                            );
                            
                            if (res['success'] == true) {
                              if (mounted) {
                                Navigator.pop(context);
                                ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Penilaian berhasil disimpan')));
                                _fetchRespon();
                              }
                            }
                          } catch (e) {
                            if (mounted) {
                              ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString()), backgroundColor: AppColors.error));
                            }
                          } finally {
                            setModalState(() => isSaving = false);
                          }
                        },
                        child: isSaving 
                            ? const SizedBox(width: 24, height: 24, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                            : const Text('Simpan Penilaian', style: TextStyle(fontSize: 16, color: Colors.white)),
                      ),
                    ),
                    const SizedBox(height: 24),
                  ],
                ),
              ),
            );
          }
        );
      }
    );
  }

  String _formatDate(dynamic dateString) {
    if (dateString == null || dateString.toString().isEmpty) {
      return '-';
    }
    try {
      final date = DateTime.parse(dateString.toString());
      return DateFormat('dd MMM yyyy HH:mm').format(date);
    } catch (e) {
      return dateString.toString();
    }
  }

  @override
  Widget build(BuildContext context) {
    return DefaultTabController(
      length: 2,
      child: Scaffold(
        backgroundColor: AppColors.background,
        appBar: AppBar(
          title: Text(widget.materiInfo['judul'] ?? 'Respon Materi'),
          bottom: const TabBar(
            labelColor: Colors.white,
            unselectedLabelColor: Colors.white70,
            indicatorColor: Colors.white,
            tabs: [
              Tab(text: 'Sudah Respon'),
              Tab(text: 'Belum Respon'),
            ],
          ),
        ),
        body: _isLoading
            ? const Center(child: CircularProgressIndicator())
            : _errorMessage != null
                ? Center(
                    child: Padding(
                      padding: const EdgeInsets.all(24.0),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          const Icon(Icons.error_outline, size: 60, color: AppColors.error),
                          const SizedBox(height: 16),
                          Text(_errorMessage!, textAlign: TextAlign.center),
                          const SizedBox(height: 24),
                          ElevatedButton(
                            onPressed: () {
                              setState(() {
                                _isLoading = true;
                                _errorMessage = null;
                              });
                              _fetchRespon();
                            },
                            child: const Text('Coba Lagi'),
                          ),
                        ],
                      ),
                    ),
                  )
                : TabBarView(
                    children: [
                      _buildSudahResponTab(),
                      _buildBelumResponTab(),
                    ],
                  ),
      ),
    );
  }

  Widget _buildSudahResponTab() {
    if (_sudahRespon.isEmpty) {
      return const Center(child: Text('Belum ada siswa yang merespon.', style: TextStyle(color: AppColors.textSub)));
    }

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: _sudahRespon.length,
      itemBuilder: (context, index) {
        final respon = _sudahRespon[index];
        bool sudahDinilai = respon['skor'] != null && respon['skor'].toString().isNotEmpty;

        return Card(
          margin: const EdgeInsets.only(bottom: 8),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          elevation: 0,
          child: InkWell(
            onTap: () => _showPenilaianBottomSheet(respon),
            borderRadius: BorderRadius.circular(12),
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 14.0, vertical: 12.0),
              child: Row(
                children: [
                  Container(
                    width: 40,
                    height: 40,
                    decoration: BoxDecoration(
                      color: AppColors.primary.withValues(alpha: 0.1),
                      shape: BoxShape.circle,
                    ),
                    child: Center(
                      child: Text(
                        '${index + 1}',
                        style: const TextStyle(fontWeight: FontWeight.bold, color: AppColors.primary),
                      ),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          respon['nama'] ?? '-',
                          style: const TextStyle(fontSize: 15, fontWeight: FontWeight.bold, color: AppColors.textMain),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                        const SizedBox(height: 4),
                        Row(
                          children: [
                            const Icon(Icons.person_outline, size: 12, color: AppColors.textSub),
                            const SizedBox(width: 4),
                            Text(
                              respon['siswa_nim'] ?? '-',
                              style: const TextStyle(fontSize: 12, color: AppColors.textSub),
                            ),
                          ],
                        ),
                        const SizedBox(height: 6),
                        Row(
                          children: [
                            const Icon(Icons.access_time, size: 12, color: Colors.blue),
                            const SizedBox(width: 4),
                            Text(
                              _formatDate(respon['created_at']),
                              style: const TextStyle(fontSize: 11, color: Colors.blue),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 12),
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.end,
                    children: [
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                        decoration: BoxDecoration(
                          color: sudahDinilai ? AppColors.success.withValues(alpha: 0.1) : Colors.orange.withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(10),
                        ),
                        child: Text(
                          sudahDinilai ? (respon['skor']?.toString() ?? '') : 'Nilai',
                          style: TextStyle(
                            color: sudahDinilai ? AppColors.success : Colors.orange,
                            fontWeight: FontWeight.bold,
                            fontSize: 14,
                          ),
                        ),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        sudahDinilai ? 'Sudah Dinilai' : 'Belum Dinilai',
                        style: TextStyle(
                          color: sudahDinilai ? AppColors.success : Colors.orange,
                          fontWeight: FontWeight.bold,
                          fontSize: 9,
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ),
        );
      },
    );
  }

  Widget _buildBelumResponTab() {
    if (_belumRespon.isEmpty) {
      return const Center(child: Text('Semua siswa sudah merespon.', style: TextStyle(color: AppColors.textSub)));
    }

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: _belumRespon.length,
      itemBuilder: (context, index) {
        final siswa = _belumRespon[index];
        return Card(
          margin: const EdgeInsets.only(bottom: 8),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          elevation: 0,
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 14.0, vertical: 12.0),
            child: Row(
              children: [
                Container(
                  width: 32,
                  height: 32,
                  decoration: BoxDecoration(
                    color: Colors.grey.withValues(alpha: 0.1),
                    shape: BoxShape.circle,
                  ),
                  child: Center(
                    child: Text(
                      '${index + 1}',
                      style: const TextStyle(fontWeight: FontWeight.bold, color: Colors.grey),
                    ),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        siswa['nama'] ?? '-',
                        style: const TextStyle(fontSize: 15, fontWeight: FontWeight.bold, color: AppColors.textMain),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                      const SizedBox(height: 4),
                      Text(
                        siswa['nim'] ?? '-',
                        style: const TextStyle(fontSize: 12, color: AppColors.textSub),
                      ),
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                  decoration: BoxDecoration(
                    color: AppColors.error.withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: const Text('Belum', style: TextStyle(color: AppColors.error, fontSize: 10, fontWeight: FontWeight.bold)),
                )
              ],
            ),
          ),
        );
      },
    );
  }
}
