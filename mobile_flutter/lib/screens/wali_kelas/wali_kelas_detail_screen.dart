import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class WaliKelasDetailScreen extends StatefulWidget {
  final ApiService api;
  final dynamic siswa;

  const WaliKelasDetailScreen({
    super.key,
    required this.api,
    required this.siswa,
  });

  @override
  State<WaliKelasDetailScreen> createState() => _WaliKelasDetailScreenState();
}

class _WaliKelasDetailScreenState extends State<WaliKelasDetailScreen> {
  // Form controllers
  final TextEditingController _namaAyahCtrl = TextEditingController();
  final TextEditingController _pekerjaanAyahCtrl = TextEditingController();
  final TextEditingController _namaIbuCtrl = TextEditingController();
  final TextEditingController _pekerjaanIbuCtrl = TextEditingController();
  final TextEditingController _noHpCtrl = TextEditingController();
  final TextEditingController _alamatLengkapCtrl = TextEditingController();

  final TextEditingController _jurnalCtrl = TextEditingController();

  bool _isSavingBiodata = false;
  
  bool _isLoadingJurnal = true;
  List<dynamic> _jurnalList = [];
  bool _isSavingJurnal = false;

  @override
  void initState() {
    super.initState();
    _populateBiodata();
    _fetchJurnal();
  }

  void _populateBiodata() {
    _namaAyahCtrl.text = widget.siswa['nama_ayah']?.toString() ?? '';
    _pekerjaanAyahCtrl.text = widget.siswa['pekerjaan_ayah']?.toString() ?? '';
    _namaIbuCtrl.text = widget.siswa['nama_ibu']?.toString() ?? '';
    _pekerjaanIbuCtrl.text = widget.siswa['pekerjaan_ibu']?.toString() ?? '';
    _noHpCtrl.text = widget.siswa['no_hp_ortu']?.toString() ?? '';
    _alamatLengkapCtrl.text = widget.siswa['alamat_lengkap']?.toString() ?? '';
  }

  Future<void> _fetchJurnal() async {
    setState(() => _isLoadingJurnal = true);
    try {
      final res = await widget.api.getJurnalWaliKelas(widget.siswa['nim']);
      if (res['success'] == true) {
        setState(() {
          _jurnalList = res['data'] ?? [];
        });
      }
    } catch (e) {
      debugPrint('Error fetch jurnal: $e');
    } finally {
      if (mounted) setState(() => _isLoadingJurnal = false);
    }
  }

  Future<void> _simpanBiodata() async {
    setState(() => _isSavingBiodata = true);
    try {
      final data = {
        'nim': widget.siswa['nim'],
        'nama_ayah': _namaAyahCtrl.text,
        'pekerjaan_ayah': _pekerjaanAyahCtrl.text,
        'nama_ibu': _namaIbuCtrl.text,
        'pekerjaan_ibu': _pekerjaanIbuCtrl.text,
        'no_hp_ortu': _noHpCtrl.text,
        'alamat_lengkap': _alamatLengkapCtrl.text,
      };
      final res = await widget.api.simpanBiodataWaliKelas(data);
      if (res['success'] == true && mounted) {
        widget.siswa['nama_ayah'] = _namaAyahCtrl.text;
        widget.siswa['pekerjaan_ayah'] = _pekerjaanAyahCtrl.text;
        widget.siswa['nama_ibu'] = _namaIbuCtrl.text;
        widget.siswa['pekerjaan_ibu'] = _pekerjaanIbuCtrl.text;
        widget.siswa['no_hp_ortu'] = _noHpCtrl.text;
        widget.siswa['alamat_lengkap'] = _alamatLengkapCtrl.text;
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Biodata berhasil disimpan'), backgroundColor: Colors.green),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Gagal menyimpan biodata'), backgroundColor: Colors.red),
        );
      }
    } finally {
      if (mounted) setState(() => _isSavingBiodata = false);
    }
  }

  Future<void> _simpanJurnal() async {
    if (_jurnalCtrl.text.trim().isEmpty) return;

    setState(() => _isSavingJurnal = true);
    try {
      final data = {
        'nim': widget.siswa['nim'],
        'catatan': _jurnalCtrl.text.trim(),
      };
      final res = await widget.api.simpanJurnalWaliKelas(data);
      if (res['success'] == true) {
        _jurnalCtrl.clear();
        _fetchJurnal(); // Refresh list
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Jurnal berhasil disimpan'), backgroundColor: Colors.green),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Gagal menyimpan jurnal'), backgroundColor: Colors.red),
        );
      }
    } finally {
      if (mounted) setState(() => _isSavingJurnal = false);
    }
  }

  Future<void> _hapusJurnal(int id) async {
    // Show confirmation dialog first
    final confirm = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Hapus Jurnal?'),
        content: const Text('Anda yakin ingin menghapus catatan ini?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: const Text('Batal'),
          ),
          TextButton(
            onPressed: () => Navigator.pop(context, true),
            style: TextButton.styleFrom(foregroundColor: Colors.red),
            child: const Text('Hapus'),
          ),
        ],
      ),
    );

    if (confirm != true) return;

    try {
      final res = await widget.api.hapusJurnalWaliKelas(id);
      if (res['success'] == true) {
        _fetchJurnal(); // Refresh list
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Jurnal berhasil dihapus'), backgroundColor: Colors.green),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Gagal menghapus jurnal'), backgroundColor: Colors.red),
        );
      }
    }
  }

  String _getInitials(String name) {
    if (name.trim().isEmpty) return '?';
    List<String> words = name.trim().split(RegExp(r'\s+'));
    if (words.length > 1) {
      return '${words[0][0]}${words[1][0]}'.toUpperCase();
    } else {
      return words[0][0].toUpperCase();
    }
  }

  @override
  Widget build(BuildContext context) {
    final nama = widget.siswa['nama']?.toString().toUpperCase() ?? 'UNKNOWN';
    final nim = widget.siswa['nim'] ?? '-';
    final imagePath = widget.siswa['image'];
    
    String? imageUrl;
    if (imagePath != null && imagePath.toString().isNotEmpty) {
      final pathStr = imagePath.toString();
      if (pathStr.startsWith('http')) {
        imageUrl = pathStr;
      } else if (pathStr.startsWith('assets/')) {
        imageUrl = '${widget.api.baseUrl}/$pathStr';
      } else {
        imageUrl = '${widget.api.baseUrl}/assets/foto_siswa/$pathStr';
      }
    }

    return DefaultTabController(
      length: 2,
      child: Scaffold(
        backgroundColor: AppColors.background,
        appBar: AppBar(
          title: const Text('Detail & Jurnal Siswa'),
        ),
        body: Column(
          children: [
            // Header Info
            Container(
              color: Colors.white,
              width: double.infinity,
              padding: const EdgeInsets.symmetric(vertical: 24),
              child: Column(
                children: [
                  Container(
                    width: 100,
                    height: 100,
                    decoration: const BoxDecoration(
                      shape: BoxShape.circle,
                      color: Color(0xFF0D675D),
                    ),
                    alignment: Alignment.center,
                    child: imageUrl != null
                        ? ClipOval(
                            child: Image.network(
                              imageUrl,
                              width: 100,
                              height: 100,
                              fit: BoxFit.cover,
                              errorBuilder: (context, error, stackTrace) {
                                return Text(
                                  _getInitials(nama),
                                  style: const TextStyle(
                                    color: Colors.white,
                                    fontSize: 36,
                                    fontWeight: FontWeight.bold,
                                  ),
                                );
                              },
                            ),
                          )
                        : Text(
                            _getInitials(nama),
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 36,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                  ),
                  const SizedBox(height: 16),
                  Text(
                    nama,
                    textAlign: TextAlign.center,
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                      color: AppColors.textMain,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    nim,
                    style: const TextStyle(
                      fontSize: 14,
                      color: AppColors.textSub,
                    ),
                  ),
                ],
              ),
            ),
            
            // TabBar
            Container(
              color: Colors.white,
              child: const TabBar(
                labelColor: AppColors.primary,
                unselectedLabelColor: AppColors.textSub,
                indicatorColor: AppColors.primary,
                tabs: [
                  Tab(text: 'Biodata'),
                  Tab(text: 'Jurnal Kewalikelasan'),
                ],
              ),
            ),
            
            // TabBarView
            Expanded(
              child: TabBarView(
                children: [
                  _buildBiodataTab(),
                  _buildJurnalTab(),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildBiodataTab() {
    final tempatLahir = widget.siswa['tempat_lahir'] ?? '-';
    final tglLahir = widget.siswa['tgl_lahir'] ?? '0000-00-00';

    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(12),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildInfoRow('Tempat, Tgl Lahir', '$tempatLahir, $tglLahir'),
            const SizedBox(height: 24),
            
            const Text(
              'Data Biodata (Dapat Diedit)',
              style: TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 14,
              ),
            ),
            const Divider(height: 24),
            
            _buildTextField('Alamat Lengkap', _alamatLengkapCtrl, maxLines: 3),
            const SizedBox(height: 16),
            _buildTextField('Nama Ayah', _namaAyahCtrl),
            const SizedBox(height: 16),
            _buildTextField('Pekerjaan Ayah', _pekerjaanAyahCtrl),
            const SizedBox(height: 16),
            _buildTextField('Nama Ibu', _namaIbuCtrl),
            const SizedBox(height: 16),
            _buildTextField('Pekerjaan Ibu', _pekerjaanIbuCtrl),
            const SizedBox(height: 16),
            _buildTextField('No HP Orang Tua / Wali', _noHpCtrl, isPhone: true),
            
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              height: 48,
              child: ElevatedButton.icon(
                onPressed: _isSavingBiodata ? null : _simpanBiodata,
                icon: _isSavingBiodata 
                    ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                    : const Icon(Icons.save),
                label: Text(_isSavingBiodata ? 'Menyimpan...' : 'Simpan Biodata'),
                style: ElevatedButton.styleFrom(
                  backgroundColor: AppColors.primary,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(8),
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildInfoRow(String label, String value) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        SizedBox(
          width: 130,
          child: Text(
            label,
            style: const TextStyle(
              fontWeight: FontWeight.w600,
              color: AppColors.textMain,
              fontSize: 13,
            ),
          ),
        ),
        const Text(': ', style: TextStyle(fontWeight: FontWeight.bold)),
        Expanded(
          child: Text(
            value,
            style: const TextStyle(
              color: AppColors.textMain,
              fontSize: 13,
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildTextField(String label, TextEditingController controller, {bool isPhone = false, int maxLines = 1}) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            fontSize: 12,
            fontWeight: FontWeight.w600,
            color: AppColors.textSub,
          ),
        ),
        const SizedBox(height: 6),
        TextField(
          controller: controller,
          maxLines: maxLines,
          keyboardType: isPhone ? TextInputType.phone : (maxLines > 1 ? TextInputType.multiline : TextInputType.text),
          style: const TextStyle(fontSize: 14),
          decoration: InputDecoration(
            contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 12),
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(8),
              borderSide: const BorderSide(color: Colors.black12),
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(8),
              borderSide: const BorderSide(color: Colors.black12),
            ),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(8),
              borderSide: const BorderSide(color: AppColors.primary),
            ),
          ),
        ),
      ],
    );
  }

  String _formatTanggalIndo(String datetimeStr) {
    if (datetimeStr.isEmpty || datetimeStr == '-') return '-';
    try {
      final dt = DateTime.parse(datetimeStr);
      final days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
      final months = [
        '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
      ];
      final dayName = days[dt.weekday % 7];
      final day = dt.day;
      final monthName = months[dt.month];
      final year = dt.year;
      final hour = dt.hour.toString().padLeft(2, '0');
      final minute = dt.minute.toString().padLeft(2, '0');
      final second = dt.second.toString().padLeft(2, '0');
      
      return '$dayName, $day $monthName $year Jam : $hour.$minute.$second';
    } catch (e) {
      return datetimeStr;
    }
  }

  Widget _buildJurnalTab() {
    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Input Form Area
          const Text(
            'Tambah Jurnal Baru:',
            style: TextStyle(
              fontWeight: FontWeight.bold,
              fontSize: 14,
              color: AppColors.textMain,
            ),
          ),
          const SizedBox(height: 8),
          TextField(
            controller: _jurnalCtrl,
            maxLines: 4,
            minLines: 3,
            decoration: InputDecoration(
              hintText: 'Tuliskan catatan khusus, jurnal perilaku, dll...',
              hintStyle: const TextStyle(fontSize: 14),
              contentPadding: const EdgeInsets.all(12),
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(8),
                borderSide: const BorderSide(color: Colors.black12),
              ),
              enabledBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(8),
                borderSide: const BorderSide(color: Colors.black12),
              ),
              focusedBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(8),
                borderSide: const BorderSide(color: AppColors.primary),
              ),
            ),
          ),
          const SizedBox(height: 12),
          Align(
            alignment: Alignment.centerRight,
            child: ElevatedButton.icon(
              onPressed: _isSavingJurnal ? null : _simpanJurnal,
              icon: _isSavingJurnal
                  ? const SizedBox(width: 16, height: 16, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                  : const Icon(Icons.send, size: 18),
              label: Text(_isSavingJurnal ? 'Mengirim...' : 'Kirim Jurnal'),
              style: ElevatedButton.styleFrom(
                backgroundColor: AppColors.primary,
                foregroundColor: Colors.white,
                padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(24),
                ),
              ),
            ),
          ),
          const SizedBox(height: 24),
          const Divider(height: 1),
          const SizedBox(height: 16),
          
          // Riwayat Jurnal Section
          const Text(
            'Riwayat Jurnal',
            style: TextStyle(
              fontWeight: FontWeight.bold,
              fontSize: 16,
              color: AppColors.textMain,
            ),
          ),
          const SizedBox(height: 12),
          
          _isLoadingJurnal
              ? const Center(child: Padding(
                  padding: EdgeInsets.all(20.0),
                  child: CircularProgressIndicator(),
                ))
              : _jurnalList.isEmpty
                  ? const Padding(
                      padding: EdgeInsets.all(20.0),
                      child: Center(
                        child: Text(
                          'Belum ada jurnal/catatan.',
                          style: TextStyle(color: AppColors.textSub),
                        ),
                      ),
                    )
                  : ListView.builder(
                      shrinkWrap: true,
                      physics: const NeverScrollableScrollPhysics(),
                      itemCount: _jurnalList.length,
                      itemBuilder: (context, index) {
                        final jurnal = _jurnalList[index];
                        final tanggal = _formatTanggalIndo(jurnal['tanggal'] ?? '-');
                        final catatan = jurnal['catatan'] ?? '';
                        final id = int.tryParse(jurnal['id'].toString()) ?? 0;
                        
                        return Card(
                          elevation: 0,
                          margin: const EdgeInsets.only(bottom: 12),
                          color: const Color(0xFFF9FAFB),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(8),
                            side: BorderSide(color: Colors.grey.shade200),
                          ),
                          child: Padding(
                            padding: const EdgeInsets.all(16),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    Row(
                                      children: [
                                        const Icon(Icons.event_note, size: 16, color: AppColors.textSub),
                                        const SizedBox(width: 8),
                                        Text(
                                          tanggal,
                                          style: const TextStyle(
                                            fontSize: 12,
                                            fontWeight: FontWeight.w600,
                                            color: AppColors.textSub,
                                          ),
                                        ),
                                      ],
                                    ),
                                    InkWell(
                                      onTap: () => _hapusJurnal(id),
                                      child: Row(
                                        children: const [
                                          Icon(Icons.delete_outline, size: 16, color: Colors.red),
                                          SizedBox(width: 4),
                                          Text(
                                            'Hapus',
                                            style: TextStyle(
                                              fontSize: 12,
                                              color: Colors.red,
                                              fontWeight: FontWeight.w500,
                                            ),
                                          ),
                                        ],
                                      ),
                                    ),
                                  ],
                                ),
                                const SizedBox(height: 12),
                                Text(
                                  catatan,
                                  style: const TextStyle(
                                    fontSize: 14,
                                    color: AppColors.textMain,
                                    height: 1.4,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        );
                      },
                    ),
        ],
      ),
    );
  }
}
