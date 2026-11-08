import 'package:flutter/material.dart';
import 'package:cached_network_image/cached_network_image.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';
import 'package:intl/intl.dart';
import 'package:intl/date_symbol_data_local.dart';
import 'asmaul_husna_sheet.dart';
import 'tadarus_sheet.dart';

class AbsensiPppScreen extends StatefulWidget {
  final ApiService api;
  final String jadwalId;
  final String rombelNama;
  final String hari;

  const AbsensiPppScreen({
    super.key,
    required this.api,
    required this.jadwalId,
    required this.rombelNama,
    required this.hari,
  });

  @override
  State<AbsensiPppScreen> createState() => _AbsensiPppScreenState();
}

class _AbsensiPppScreenState extends State<AbsensiPppScreen> {
  bool _isLoading = true;
  String? _errorMessage;

  DateTime _selectedDate = DateTime.now();
  List<dynamic> _siswaList = [];
  Map<String, String> _absensiStatus = {}; // nim -> status (Hadir, Tidak Hadir)

  // Kelengkapan
  List<dynamic> _listPelanggaran = [];
  List<dynamic> _recordedKelengkapan = [];

  // SOP & Tadarus info
  Map<String, dynamic>? _jadwalTadarus;
  String _hariSop = '';
  int _dayNumber = 0;

  // Jurnal state
  bool _membacaAlquran = false;
  bool _senam = false;
  bool _sarapan = false;
  bool _shalatDhuha = false;
  bool _pengajian = false;
  bool _berseka = false;

  bool _isSubmittingAbsensi = false;
  bool _isSubmittingJurnal = false;

  @override
  void initState() {
    super.initState();
    initializeDateFormatting('id_ID', null).then((_) {
      _loadData();
    });
  }

  Future<void> _loadData() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    try {
      final formattedDate = DateFormat('yyyy-MM-dd').format(_selectedDate);
      final response = await widget.api.getPppDetail(widget.jadwalId, formattedDate);

      final data = response['data'] ?? {};

      setState(() {
        _siswaList = data['siswa'] ?? [];
        _listPelanggaran = data['list_pelanggaran'] ?? [];
        _recordedKelengkapan = data['recorded_kelengkapan'] ?? [];

        // Tadarus & SOP data
        if (data['jadwal_tadarus'] is Map) {
          _jadwalTadarus = Map<String, dynamic>.from(data['jadwal_tadarus']);
        } else {
          _jadwalTadarus = null;
        }

        _hariSop = data['hari_sop']?.toString() ?? widget.hari;
        _dayNumber = data['day_number'] is int
            ? data['day_number']
            : int.tryParse(data['day_number']?.toString() ?? '0') ?? _selectedDate.weekday;

        final rawAbsensi = data['absensi'];
        final Map<dynamic, dynamic> absensiData = rawAbsensi is Map ? rawAbsensi : {};

        _absensiStatus = {};
        for (var siswa in _siswaList) {
          final nim = siswa['nim'].toString();
          _absensiStatus[nim] = absensiData[nim]?.toString() ?? 'Hadir'; // Default Hadir
        }

        final rawJurnal = data['jurnal'];
        final Map<dynamic, dynamic> jurnalData = rawJurnal is Map ? rawJurnal : {};

        _membacaAlquran = (jurnalData['membaca_alquran']?.toString() == '1');
        _senam = (jurnalData['senam']?.toString() == '1');
        _sarapan = (jurnalData['sarapan']?.toString() == '1');
        _shalatDhuha = (jurnalData['shalat_dhuha']?.toString() == '1');
        _pengajian = (jurnalData['pengajian']?.toString() == '1');
        _berseka = (jurnalData['berseka']?.toString() == '1');

        _isLoading = false;
      });
    } catch (e) {
      setState(() {
        _errorMessage = e.toString().replaceFirst('Exception: ', '');
        _isLoading = false;
      });
    }
  }

  Future<void> _pilihTanggal() async {
    final picked = await showDatePicker(
      context: context,
      initialDate: _selectedDate,
      firstDate: DateTime(2020),
      lastDate: DateTime(2030),
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: const ColorScheme.light(
              primary: AppColors.primary,
              onPrimary: Colors.white,
              onSurface: AppColors.textMain,
            ),
          ),
          child: child!,
        );
      },
    );

    if (picked != null && picked != _selectedDate) {
      setState(() {
        _selectedDate = picked;
      });
      _loadData();
    }
  }

  void _bukaAsmaulHusna() {
    AsmaulHusnaSheet.show(context);
  }

  void _bukaTadarus() {
    int? suratNomor;
    String suratNama = 'Al-Qur\'an';
    String rentangAyat = '';

    if (_jadwalTadarus != null && _jadwalTadarus!['surat'] != null) {
      final suratStr = _jadwalTadarus!['surat'].toString();
      suratNama = suratStr;
      final parts = suratStr.split(' - ');
      if (parts.isNotEmpty) {
        suratNomor = int.tryParse(parts[0].trim());
      }
      rentangAyat = _jadwalTadarus!['ayat']?.toString() ?? '';
    }

    TadarusSheet.show(
      context,
      suratNomor: suratNomor,
      suratNama: suratNama,
      rentangAyat: rentangAyat,
    );
  }

  Future<void> _simpanAbsensi() async {
    setState(() => _isSubmittingAbsensi = true);
    try {
      final formattedDate = DateFormat('yyyy-MM-dd').format(_selectedDate);
      await widget.api.simpanAbsensiPpp({
        'jadwal_id': widget.jadwalId,
        'tanggal': formattedDate,
        'absensi': _absensiStatus,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Absensi berhasil disimpan!'), backgroundColor: AppColors.success),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Gagal menyimpan absensi: $e'), backgroundColor: AppColors.error),
        );
      }
    } finally {
      if (mounted) {
        setState(() => _isSubmittingAbsensi = false);
      }
    }
  }

  Future<void> _simpanJurnal() async {
    setState(() => _isSubmittingJurnal = true);
    try {
      final formattedDate = DateFormat('yyyy-MM-dd').format(_selectedDate);
      await widget.api.simpanJurnalPpp({
        'jadwal_id': widget.jadwalId,
        'tanggal': formattedDate,
        'membaca_alquran': _membacaAlquran,
        'senam': _senam,
        'sarapan': _sarapan,
        'shalat_dhuha': _shalatDhuha,
        'pengajian': _pengajian,
        'berseka': _berseka,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Jurnal berhasil disimpan!'), backgroundColor: AppColors.success),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Gagal menyimpan jurnal: $e'), backgroundColor: AppColors.error),
        );
      }
    } finally {
      if (mounted) {
        setState(() => _isSubmittingJurnal = false);
      }
    }
  }

  Future<void> _simpanKelengkapan(String nim, List<int> pelanggaranIds) async {
    try {
      final formattedDate = DateFormat('yyyy-MM-dd').format(_selectedDate);
      await widget.api.simpanKelengkapanPpp({
        'nim': nim,
        'tanggal': formattedDate,
        'pelanggaran_ids': pelanggaranIds,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Kelengkapan berhasil disimpan!'), backgroundColor: AppColors.success),
        );
        setState(() {
          if (!_recordedKelengkapan.contains(nim)) {
            _recordedKelengkapan.add(nim);
          }
        });
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Gagal menyimpan kelengkapan: $e'), backgroundColor: AppColors.error),
        );
      }
    }
  }

  void _showKelengkapanBottomSheet(String nim, String nama, String? fotoUrl) {
    List<int> selectedIds = [];

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setModalState) {
            return Container(
              margin: const EdgeInsets.only(top: 60),
              decoration: const BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
              ),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  // Header Merah
                  Container(
                    padding: const EdgeInsets.all(16),
                    decoration: const BoxDecoration(
                      color: Color(0xFFDC3545),
                      borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
                    ),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Row(
                          children: [
                            Icon(Icons.assignment_ind, color: Colors.white, size: 20),
                            SizedBox(width: 8),
                            Text('Cek Kelengkapan', style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
                          ],
                        ),
                        InkWell(
                          onTap: () => Navigator.pop(context),
                          child: const Icon(Icons.close, color: Colors.white, size: 20),
                        ),
                      ],
                    ),
                  ),
                  Flexible(
                    child: SingleChildScrollView(
                      padding: EdgeInsets.only(
                        bottom: MediaQuery.of(context).viewInsets.bottom + 24,
                        left: 24,
                        right: 24,
                        top: 24,
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.center,
                        children: [
                          if (fotoUrl != null && fotoUrl.isNotEmpty) ...[
                            CircleAvatar(
                              radius: 36,
                              backgroundColor: Colors.grey.shade200,
                              backgroundImage: CachedNetworkImageProvider(fotoUrl),
                            ),
                            const SizedBox(height: 8),
                          ],
                          const Text('Siswa:', style: TextStyle(color: Colors.grey, fontSize: 12)),
                          const SizedBox(height: 4),
                          Text(nama.toUpperCase(), style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold), textAlign: TextAlign.center),
                          const SizedBox(height: 24),

                          Container(
                            padding: const EdgeInsets.all(16),
                            decoration: BoxDecoration(
                              color: Colors.red.shade50.withValues(alpha: 0.3),
                              border: Border.all(color: Colors.red.shade100),
                              borderRadius: BorderRadius.circular(12),
                            ),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                const Text('Tandai kelengkapan yang TIDAK ADA / MELANGGAR:', style: TextStyle(color: Color(0xFFDC3545), fontWeight: FontWeight.bold, fontSize: 13)),
                                const SizedBox(height: 12),
                                ..._listPelanggaran.map((p) {
                                  final id = int.tryParse(p['pelanggaran_id'].toString()) ?? 0;
                                  final isSelected = selectedIds.contains(id);

                                  int poin = int.tryParse(p['pelanggaran_point']?.toString() ?? '0') ?? 0;
                                  if (poin == 0 && p['point_1'] != null) {
                                    poin = int.tryParse(p['point_1'].toString()) ?? 0;
                                  }

                                  return CheckboxListTile(
                                    contentPadding: EdgeInsets.zero,
                                    controlAffinity: ListTileControlAffinity.leading,
                                    title: Row(
                                      children: [
                                        Expanded(
                                          child: Text(p['pelanggaran_nama'], style: const TextStyle(fontSize: 13)),
                                        ),
                                        Container(
                                          margin: const EdgeInsets.only(left: 8),
                                          padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                          decoration: BoxDecoration(
                                            color: Colors.red.shade100,
                                            borderRadius: BorderRadius.circular(4),
                                          ),
                                          child: Text('$poin Poin', style: const TextStyle(color: Colors.red, fontSize: 10, fontWeight: FontWeight.bold)),
                                        ),
                                      ],
                                    ),
                                    value: isSelected,
                                    activeColor: const Color(0xFFDC3545),
                                    dense: true,
                                    visualDensity: VisualDensity.compact,
                                    onChanged: (bool? val) {
                                      setModalState(() {
                                        if (val == true) {
                                          selectedIds.add(id);
                                        } else {
                                          selectedIds.remove(id);
                                        }
                                      });
                                    },
                                  );
                                }),
                              ],
                            ),
                          ),
                          const SizedBox(height: 24),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.end,
                            children: [
                              ElevatedButton(
                                onPressed: () => Navigator.pop(context),
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: Colors.grey.shade600,
                                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
                                  padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                                ),
                                child: const Text('Batal', style: TextStyle(color: Colors.white)),
                              ),
                              const SizedBox(width: 12),
                              ElevatedButton.icon(
                                onPressed: selectedIds.isEmpty ? null : () {
                                  Navigator.pop(context);
                                  _simpanKelengkapan(nim, selectedIds);
                                },
                                icon: const Icon(Icons.save_alt, color: Colors.white, size: 16),
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: const Color(0xFFDC3545),
                                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
                                  padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                                ),
                                label: const Text('Simpan', style: TextStyle(color: Colors.white)),
                              ),
                            ],
                          )
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            );
          },
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: Text('PPP: ${widget.rombelNama}'),
        elevation: 0,
        backgroundColor: Colors.white,
        foregroundColor: AppColors.textMain,
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    return SingleChildScrollView(
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: _isLoading
            ? const Center(
                child: Padding(
                  padding: EdgeInsets.all(40.0),
                  child: CircularProgressIndicator(),
                ),
              )
            : Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  _buildDatePickerCard(),
                  const SizedBox(height: 16),
                  if (_errorMessage != null)
                    Container(
                      padding: const EdgeInsets.all(12),
                      margin: const EdgeInsets.only(bottom: 16),
                      decoration: BoxDecoration(color: Colors.red.shade100, borderRadius: BorderRadius.circular(8)),
                      child: Text(_errorMessage!, style: const TextStyle(color: Colors.red)),
                    ),
                  _buildSopCard(),
                  const SizedBox(height: 16),
                  _buildAbsensiCard(),
                  const SizedBox(height: 16),
                  _buildJurnalCard(),
                  const SizedBox(height: 40),
                ],
              ),
      ),
    );
  }

  // Card Tanggal Pelaksanaan
  Widget _buildDatePickerCard() {
    final formattedDate = DateFormat('dd/MM/yyyy').format(_selectedDate);
    final fullDateText = DateFormat('EEEE, d MMMM yyyy', 'id_ID').format(_selectedDate);

    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Tanggal Pelaksanaan',
                  style: TextStyle(fontWeight: FontWeight.bold, fontSize: 15, color: Color(0xFF1E293B)),
                ),
                const SizedBox(height: 2),
                Text(
                  fullDateText,
                  style: TextStyle(fontSize: 12, color: Colors.grey.shade600),
                ),
              ],
            ),
          ),
          InkWell(
            onTap: _pilihTanggal,
            borderRadius: BorderRadius.circular(20),
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
              decoration: BoxDecoration(
                color: const Color(0xFFEFF6FF),
                borderRadius: BorderRadius.circular(20),
                border: Border.all(color: const Color(0xFFBFDBFE)),
              ),
              child: Row(
                children: [
                  const Icon(Icons.calendar_today_rounded, size: 14, color: AppColors.primary),
                  const SizedBox(width: 6),
                  Text(
                    formattedDate,
                    style: const TextStyle(
                      color: AppColors.primary,
                      fontSize: 13,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  // Card SOP PPP Hari [Hari]
  Widget _buildSopCard() {
    final namaHari = _hariSop.isNotEmpty ? _hariSop : widget.hari;
    final hasTadarus = _jadwalTadarus != null && _jadwalTadarus!['surat'] != null;

    String kegiatanUtama = 'Kegiatan Pembiasaan Pagi';
    if (_dayNumber == 2) kegiatanUtama = 'Senam Anak Indonesia Hebat di Lapang';
    if (_dayNumber == 3) kegiatanUtama = 'Shalat Dhuha (Atau Pengajian Bulanan)';
    if (_dayNumber == 4) kegiatanUtama = 'Berseka';
    if (_dayNumber == 5) kegiatanUtama = 'Shalat Dhuha / Pengajian Bersama';

    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Header Card
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 16, 16, 12),
            child: Row(
              children: [
                const Icon(Icons.format_list_bulleted_rounded, color: AppColors.primary, size: 20),
                const SizedBox(width: 8),
                Text(
                  'SOP PPP Hari $namaHari',
                  style: const TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                    color: Color(0xFF1E293B),
                  ),
                ),
              ],
            ),
          ),
          const Divider(height: 1, color: Color(0xFFF1F5F9)),

          Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Item 1: Pembukaan (06.30 - 07.00)
                Row(
                  crossAxisAlignment: CrossAxisAlignment.center,
                  children: [
                    const Text(
                      '06.30 - 07.00',
                      style: TextStyle(
                        fontSize: 17,
                        fontWeight: FontWeight.w800,
                        color: Color(0xFF0F172A),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 2),
                      decoration: BoxDecoration(
                        color: const Color(0xFF3B82F6),
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: const Text(
                        'Pembukaan',
                        style: TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.bold),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 4),
                const Text(
                  'Asmaul Husna, Tadarus, Pengabsenan, Pengecekan Kelengkapan attribut',
                  style: TextStyle(color: Color(0xFF64748B), fontSize: 13),
                ),
                const SizedBox(height: 12),

                // Tombol Aksi Pembukaan: Asmaul Husna & Tadarus
                Wrap(
                  spacing: 8,
                  runSpacing: 8,
                  children: [
                    // Tombol Asmaul Husna (Cyan)
                    ElevatedButton.icon(
                      onPressed: _bukaAsmaulHusna,
                      icon: const Icon(Icons.menu_book_rounded, size: 16, color: Colors.white),
                      label: const Text(
                        'Asmaul Husna',
                        style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 12),
                      ),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFF0EA5E9),
                        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
                        elevation: 0,
                      ),
                    ),

                    // Tombol Tadarus (Hijau jika ada jadwal, Abu jika belum)
                    ElevatedButton.icon(
                      onPressed: _bukaTadarus,
                      icon: const Icon(Icons.auto_stories_rounded, size: 16, color: Colors.white),
                      label: Text(
                        hasTadarus
                            ? 'Tadarus (${_jadwalTadarus!['surat']}: ${_jadwalTadarus!['ayat']})'
                            : 'Tadarus (Pilih Surat / Bebas)',
                        style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 12),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: hasTadarus ? const Color(0xFF10B981) : Colors.grey.shade500,
                        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
                        elevation: 0,
                      ),
                    ),
                  ],
                ),

                const Padding(
                  padding: EdgeInsets.symmetric(vertical: 14),
                  child: Divider(height: 1, color: Color(0xFFF1F5F9)),
                ),

                // Item 2: Kegiatan Utama (07.00 - 07.30)
                Row(
                  crossAxisAlignment: CrossAxisAlignment.center,
                  children: [
                    const Text(
                      '07.00 - 07.30',
                      style: TextStyle(
                        fontSize: 17,
                        fontWeight: FontWeight.w800,
                        color: Color(0xFF0F172A),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 2),
                      decoration: BoxDecoration(
                        color: const Color(0xFF10B981),
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: const Text(
                        'Kegiatan Utama',
                        style: TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.bold),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 4),
                Text(
                  kegiatanUtama,
                  style: const TextStyle(color: Color(0xFF64748B), fontSize: 13),
                ),

                const Padding(
                  padding: EdgeInsets.symmetric(vertical: 14),
                  child: Divider(height: 1, color: Color(0xFFF1F5F9)),
                ),

                // Item 3: Sarapan (07.30 - 08.00)
                Row(
                  crossAxisAlignment: CrossAxisAlignment.center,
                  children: [
                    const Text(
                      '07.30 - 08.00',
                      style: TextStyle(
                        fontSize: 17,
                        fontWeight: FontWeight.w800,
                        color: Color(0xFF0F172A),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 2),
                      decoration: BoxDecoration(
                        color: const Color(0xFFF59E0B),
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: const Text(
                        'Sarapan',
                        style: TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.bold),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 4),
                const Text(
                  'Sarapan Bersama (MBG) di Kelas',
                  style: TextStyle(color: Color(0xFF64748B), fontSize: 13),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  // Card Absensi Siswa
  Widget _buildAbsensiCard() {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 16, 16, 12),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Row(
                  children: [
                    Icon(Icons.people_alt_rounded, color: AppColors.primary, size: 20),
                    SizedBox(width: 8),
                    Text(
                      'Absensi Siswa',
                      style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Color(0xFF1E293B)),
                    ),
                  ],
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
                  decoration: BoxDecoration(
                    color: const Color(0xFF3B82F6),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    '${_siswaList.length} Siswa',
                    style: const TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.bold),
                  ),
                ),
              ],
            ),
          ),
          const Divider(height: 1, color: Color(0xFFF1F5F9)),

          Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              children: [
                ..._siswaList.asMap().entries.map((entry) {
                  int idx = entry.key + 1;
                  var siswa = entry.value;
                  String nim = siswa['nim'].toString();
                  String status = _absensiStatus[nim] ?? 'Hadir';
                  bool isKelengkapanChecked = _recordedKelengkapan.contains(nim);
                  String? foto = siswa['foto']?.toString();
                  String? fotoUrl = (foto != null && foto.isNotEmpty)
                      ? '${widget.api.baseUrl}/assets/foto_siswa/$foto'
                      : null;

                  return Container(
                    margin: const EdgeInsets.only(bottom: 12),
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      border: Border.all(color: const Color(0xFFE2E8F0)),
                      borderRadius: BorderRadius.circular(14),
                    ),
                    child: Column(
                      children: [
                        Row(
                          crossAxisAlignment: CrossAxisAlignment.center,
                          children: [
                            // Nomor Bulat
                            Container(
                              width: 26,
                              height: 26,
                              alignment: Alignment.center,
                              decoration: BoxDecoration(
                                color: const Color(0xFFF1F5F9),
                                shape: BoxShape.circle,
                              ),
                              child: Text(
                                '$idx',
                                style: const TextStyle(fontWeight: FontWeight.bold, color: Color(0xFF64748B), fontSize: 11),
                              ),
                            ),
                            const SizedBox(width: 10),

                            // Foto Siswa
                            CircleAvatar(
                              radius: 18,
                              backgroundColor: const Color(0xFFE2E8F0),
                              backgroundImage: (fotoUrl != null && fotoUrl.isNotEmpty)
                                  ? CachedNetworkImageProvider(fotoUrl)
                                  : null,
                              child: (fotoUrl == null || fotoUrl.isEmpty)
                                  ? Text(
                                      (siswa['nama'] ?? '?').toString().substring(0, 1).toUpperCase(),
                                      style: const TextStyle(fontWeight: FontWeight.bold, color: Color(0xFF475569), fontSize: 13),
                                    )
                                  : null,
                            ),
                            const SizedBox(width: 10),

                            // Nama Siswa & NIM
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    siswa['nama'] ?? '',
                                    style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13, color: Color(0xFF0F172A)),
                                  ),
                                  const SizedBox(height: 2),
                                  Row(
                                    children: [
                                      Text(nim, style: const TextStyle(fontSize: 11, color: Color(0xFF64748B))),
                                      const SizedBox(width: 6),
                                      Container(
                                        padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 1),
                                        decoration: BoxDecoration(
                                          color: const Color(0xFFF1F5F9),
                                          borderRadius: BorderRadius.circular(4),
                                        ),
                                        child: Text(
                                          (siswa['jenis_kelamin'] ?? '-').toString().toUpperCase().substring(0, 1),
                                          style: const TextStyle(fontSize: 10, fontWeight: FontWeight.bold, color: Color(0xFF475569)),
                                        ),
                                      ),
                                    ],
                                  ),
                                ],
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 10),
                        const Divider(height: 1, color: Color(0xFFF1F5F9)),
                        const SizedBox(height: 10),

                        // Tombol Kelengkapan & Tombol Hadir/Tidak Hadir
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            // Tombol Cek Kelengkapan
                            InkWell(
                              onTap: () => _showKelengkapanBottomSheet(nim, siswa['nama'] ?? '', fotoUrl),
                              borderRadius: BorderRadius.circular(20),
                              child: Container(
                                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                                decoration: BoxDecoration(
                                  color: isKelengkapanChecked ? const Color(0xFFDC2626) : Colors.white,
                                  border: Border.all(color: const Color(0xFFDC2626)),
                                  borderRadius: BorderRadius.circular(20),
                                ),
                                child: Row(
                                  children: [
                                    Icon(
                                      isKelengkapanChecked ? Icons.check_circle_rounded : Icons.search,
                                      size: 13,
                                      color: isKelengkapanChecked ? Colors.white : const Color(0xFFDC2626),
                                    ),
                                    const SizedBox(width: 4),
                                    Text(
                                      isKelengkapanChecked ? 'Dicatat' : 'Cek',
                                      style: TextStyle(
                                        color: isKelengkapanChecked ? Colors.white : const Color(0xFFDC2626),
                                        fontSize: 11,
                                        fontWeight: FontWeight.bold,
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            ),

                            // Tombol Hadir / Tidak Hadir
                            Row(
                              children: [
                                // Hadir
                                InkWell(
                                  onTap: () {
                                    setState(() {
                                      _absensiStatus[nim] = 'Hadir';
                                    });
                                  },
                                  borderRadius: BorderRadius.circular(20),
                                  child: Container(
                                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                                    decoration: BoxDecoration(
                                      color: status == 'Hadir' ? const Color(0xFF10B981) : Colors.white,
                                      border: Border.all(
                                        color: status == 'Hadir' ? const Color(0xFF10B981) : const Color(0xFFCBD5E1),
                                      ),
                                      borderRadius: BorderRadius.circular(20),
                                    ),
                                    child: Row(
                                      children: [
                                        Icon(
                                          Icons.check,
                                          size: 13,
                                          color: status == 'Hadir' ? Colors.white : const Color(0xFF94A3B8),
                                        ),
                                        const SizedBox(width: 4),
                                        Text(
                                          'Hadir',
                                          style: TextStyle(
                                            color: status == 'Hadir' ? Colors.white : const Color(0xFF64748B),
                                            fontSize: 11,
                                            fontWeight: FontWeight.bold,
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                                const SizedBox(width: 8),

                                // Tidak Hadir
                                InkWell(
                                  onTap: () {
                                    setState(() {
                                      _absensiStatus[nim] = 'Tidak Hadir';
                                    });
                                  },
                                  borderRadius: BorderRadius.circular(20),
                                  child: Container(
                                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                                    decoration: BoxDecoration(
                                      color: status == 'Tidak Hadir' ? const Color(0xFFEF4444) : Colors.white,
                                      border: Border.all(
                                        color: status == 'Tidak Hadir' ? const Color(0xFFEF4444) : const Color(0xFFCBD5E1),
                                      ),
                                      borderRadius: BorderRadius.circular(20),
                                    ),
                                    child: Row(
                                      children: [
                                        Icon(
                                          Icons.close,
                                          size: 13,
                                          color: status == 'Tidak Hadir' ? Colors.white : const Color(0xFF94A3B8),
                                        ),
                                        const SizedBox(width: 4),
                                        Text(
                                          'Tidak Hadir',
                                          style: TextStyle(
                                            color: status == 'Tidak Hadir' ? Colors.white : const Color(0xFF64748B),
                                            fontSize: 11,
                                            fontWeight: FontWeight.bold,
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          ],
                        ),
                      ],
                    ),
                  );
                }),

                const SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    onPressed: _isSubmittingAbsensi ? null : _simpanAbsensi,
                    icon: _isSubmittingAbsensi
                        ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                        : const Icon(Icons.save_rounded, color: Colors.white),
                    label: const Text(
                      'Simpan Absensi',
                      style: TextStyle(color: Colors.white, fontSize: 15, fontWeight: FontWeight.bold),
                    ),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppColors.primary,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(24)),
                    ),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  // Card Jurnal Kegiatan
  Widget _buildJurnalCard() {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Padding(
            padding: EdgeInsets.fromLTRB(16, 16, 16, 12),
            child: Row(
              children: [
                Icon(Icons.fact_check_rounded, color: Color(0xFF10B981), size: 20),
                SizedBox(width: 8),
                Text(
                  'Jurnal Kegiatan',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Color(0xFF1E293B)),
                ),
              ],
            ),
          ),
          const Divider(height: 1, color: Color(0xFFF1F5F9)),

          Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Info Jadwal Tadarus jika ada
                if (_jadwalTadarus != null && _jadwalTadarus!['surat'] != null) ...[
                  Container(
                    padding: const EdgeInsets.all(12),
                    margin: const EdgeInsets.only(bottom: 16),
                    decoration: BoxDecoration(
                      color: const Color(0xFFE0F2FE),
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(color: const Color(0xFFBAE6FD)),
                    ),
                    child: Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(8),
                          decoration: const BoxDecoration(
                            color: Color(0xFF0284C7),
                            shape: BoxShape.circle,
                          ),
                          child: const Icon(Icons.book_rounded, color: Colors.white, size: 16),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const Text(
                                'Jadwal Tadarus Hari Ini',
                                style: TextStyle(fontWeight: FontWeight.bold, fontSize: 13, color: Color(0xFF0369A1)),
                              ),
                              Text(
                                'Surat: ${_jadwalTadarus!['surat']} • Ayat: ${_jadwalTadarus!['ayat']}',
                                style: const TextStyle(fontSize: 12, color: Color(0xFF0C4A6E)),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                ],

                const Text(
                  'Ceklis kegiatan yang terlaksana hari ini:',
                  style: TextStyle(color: Color(0xFF64748B), fontSize: 13),
                ),
                const SizedBox(height: 12),

                _buildCheckItem('Membaca Al-Quran', _membacaAlquran, (val) => setState(() => _membacaAlquran = val!)),
                if (_dayNumber == 2 || widget.hari.toLowerCase() == 'selasa') ...[
                  _buildCheckItem('Senam Anak Indonesia Hebat', _senam, (val) => setState(() => _senam = val!)),
                  _buildCheckItem('Sarapan Bersama', _sarapan, (val) => setState(() => _sarapan = val!)),
                ],
                if (_dayNumber == 3 || widget.hari.toLowerCase() == 'rabu') ...[
                  _buildCheckItem('Shalat Dhuha', _shalatDhuha, (val) => setState(() => _shalatDhuha = val!)),
                  _buildCheckItem('Sarapan Bersama', _sarapan, (val) => setState(() => _sarapan = val!)),
                  _buildCheckItem('Pengajian Bulanan (1 Bulan 1x)', _pengajian, (val) => setState(() => _pengajian = val!)),
                ],
                if (_dayNumber == 4 || widget.hari.toLowerCase() == 'kamis') ...[
                  _buildCheckItem('Kegiatan Berseka', _berseka, (val) => setState(() => _berseka = val!)),
                  _buildCheckItem('Sarapan Bersama', _sarapan, (val) => setState(() => _sarapan = val!)),
                ],
                if (_dayNumber == 5 || widget.hari.toLowerCase() == 'jumat' || widget.hari.toLowerCase() == 'jum\'at') ...[
                  _buildCheckItem('Shalat Dhuha', _shalatDhuha, (val) => setState(() => _shalatDhuha = val!)),
                  _buildCheckItem('Sarapan Bersama', _sarapan, (val) => setState(() => _sarapan = val!)),
                ],

                const SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    onPressed: _isSubmittingJurnal ? null : _simpanJurnal,
                    icon: _isSubmittingJurnal
                        ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                        : const Icon(Icons.check_circle_outline_rounded, color: Colors.white),
                    label: const Text('Simpan Jurnal', style: TextStyle(color: Colors.white, fontSize: 15, fontWeight: FontWeight.bold)),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: const Color(0xFF10B981),
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(24)),
                    ),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCheckItem(String title, bool value, Function(bool?) onChanged) {
    return Container(
      margin: const EdgeInsets.only(bottom: 8),
      decoration: BoxDecoration(
        color: value ? const Color(0xFFECFDF5) : Colors.transparent,
        border: Border.all(
          color: value ? const Color(0xFF10B981) : const Color(0xFFE2E8F0),
        ),
        borderRadius: BorderRadius.circular(12),
      ),
      child: CheckboxListTile(
        title: Text(
          title,
          style: TextStyle(
            fontSize: 13,
            fontWeight: value ? FontWeight.bold : FontWeight.normal,
            color: value ? const Color(0xFF047857) : const Color(0xFF1E293B),
          ),
        ),
        value: value,
        onChanged: onChanged,
        controlAffinity: ListTileControlAffinity.leading,
        activeColor: const Color(0xFF10B981),
        contentPadding: const EdgeInsets.symmetric(horizontal: 8),
        dense: true,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      ),
    );
  }
}
