import 'package:flutter/material.dart';
import '../../services/quran_service.dart';

class TadarusSheet extends StatefulWidget {
  final int? suratNomor;
  final String? suratNama;
  final String? rentangAyat;

  const TadarusSheet({
    super.key,
    this.suratNomor,
    this.suratNama,
    this.rentangAyat,
  });

  static Future<void> show(
    BuildContext context, {
    int? suratNomor,
    String? suratNama,
    String? rentangAyat,
  }) {
    return showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      useSafeArea: true,
      backgroundColor: Colors.transparent,
      builder: (context) => TadarusSheet(
        suratNomor: suratNomor,
        suratNama: suratNama,
        rentangAyat: rentangAyat,
      ),
    );
  }

  @override
  State<TadarusSheet> createState() => _TadarusSheetState();
}

class _TadarusSheetState extends State<TadarusSheet> {
  bool _isLoading = true;
  String? _errorMessage;

  int _currentSuratNomor = 1;
  String _currentSuratNama = 'Al-Fatihah';
  String _currentRentang = '';
  List<int> _targetAyatList = [];

  SuratItem? _suratDetail;
  List<AyatItem> _ayatList = [];
  bool _showOnlyScheduled = true;
  double _fontSizeArab = 24.0;

  @override
  void initState() {
    super.initState();
    _initParams();
  }

  void _initParams() {
    if (widget.suratNomor != null && widget.suratNomor! > 0) {
      _currentSuratNomor = widget.suratNomor!;
      _currentSuratNama = widget.suratNama ?? 'Surat $_currentSuratNomor';
      _currentRentang = widget.rentangAyat ?? '';
    } else {
      // Default Al-Fatihah jika belum diatur
      _currentSuratNomor = 1;
      _currentSuratNama = '1 - Al-Fatihah';
      _currentRentang = '1-7';
    }

    _targetAyatList = QuranService.parseRentangAyat(_currentRentang);
    _loadSuratData();
  }

  Future<void> _loadSuratData() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    final res = await QuranService.getDetailSurat(_currentSuratNomor);

    if (!mounted) return;

    if (res['success'] == true) {
      setState(() {
        _suratDetail = res['surat'];
        _ayatList = (res['ayat'] as List<AyatItem>);
        _isLoading = false;
      });
    } else {
      setState(() {
        _errorMessage = res['message'] ?? 'Gagal memuat data surat.';
        _isLoading = false;
      });
    }
  }

  void _pilihSuratModal() async {
    final listSurat = await QuranService.getDaftarSurat();
    if (!mounted) return;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) {
        String searchQuery = '';
        return StatefulBuilder(
          builder: (context, setModalState) {
            final filtered = listSurat.where((s) {
              return s.namaLatin.toLowerCase().contains(searchQuery.toLowerCase()) ||
                  s.nomor.toString() == searchQuery ||
                  s.arti.toLowerCase().contains(searchQuery.toLowerCase());
            }).toList();

            return Container(
              height: MediaQuery.of(context).size.height * 0.75,
              decoration: const BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
              ),
              child: Column(
                children: [
                  Container(
                    padding: const EdgeInsets.all(16),
                    decoration: const BoxDecoration(
                      color: Color(0xFF059669),
                      borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
                    ),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text(
                          'Pilih Surat Al-Qur\'an',
                          style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold),
                        ),
                        InkWell(
                          onTap: () => Navigator.pop(ctx),
                          child: const Icon(Icons.close, color: Colors.white),
                        ),
                      ],
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.all(12),
                    child: TextField(
                      decoration: InputDecoration(
                        hintText: 'Cari nama surat...',
                        prefixIcon: const Icon(Icons.search, size: 20),
                        contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
                        filled: true,
                        fillColor: const Color(0xFFF1F5F9),
                        border: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(12),
                          borderSide: BorderSide.none,
                        ),
                      ),
                      onChanged: (val) {
                        setModalState(() => searchQuery = val);
                      },
                    ),
                  ),
                  Expanded(
                    child: ListView.separated(
                      padding: const EdgeInsets.symmetric(horizontal: 16),
                      itemCount: filtered.length,
                      separatorBuilder: (context, index) => const Divider(height: 1),
                      itemBuilder: (ctx, i) {
                        final s = filtered[i];
                        final isSelected = s.nomor == _currentSuratNomor;
                        return ListTile(
                          contentPadding: const EdgeInsets.symmetric(vertical: 4, horizontal: 8),
                          leading: CircleAvatar(
                            radius: 16,
                            backgroundColor: isSelected ? const Color(0xFF059669) : const Color(0xFFE2E8F0),
                            child: Text(
                              '${s.nomor}',
                              style: TextStyle(
                                fontSize: 11,
                                fontWeight: FontWeight.bold,
                                color: isSelected ? Colors.white : Colors.black87,
                              ),
                            ),
                          ),
                          title: Text(s.namaLatin, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14)),
                          subtitle: Text('${s.arti} • ${s.jumlahAyat} Ayat', style: const TextStyle(fontSize: 12, color: Colors.grey)),
                          trailing: Text(
                            s.nama,
                            textDirection: TextDirection.rtl,
                            style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Color(0xFF059669)),
                          ),
                          onTap: () {
                            Navigator.pop(ctx);
                            setState(() {
                              _currentSuratNomor = s.nomor;
                              _currentSuratNama = '${s.nomor} - ${s.namaLatin}';
                              _currentRentang = ''; // Bebas semua ayat
                              _targetAyatList = [];
                              _showOnlyScheduled = false;
                            });
                            _loadSuratData();
                          },
                        );
                      },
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
    final mediaQuery = MediaQuery.of(context);
    final topPadding = mediaQuery.padding.top;
    final availableHeight = mediaQuery.size.height - (topPadding > 0 ? topPadding + 16 : 50);
    final height = (mediaQuery.size.height * 0.84).clamp(300.0, availableHeight);

    List<AyatItem> displayAyat = _ayatList;
    if (_showOnlyScheduled && _targetAyatList.isNotEmpty) {
      displayAyat = _ayatList.where((a) => _targetAyatList.contains(a.nomorAyat)).toList();
    }

    return Container(
      height: height,
      decoration: const BoxDecoration(
        color: Color(0xFFF8FAFC),
        borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
      ),
      child: Column(
        children: [
          // Header Hijau Emerald Gradient
          Container(
            decoration: const BoxDecoration(
              gradient: LinearGradient(
                colors: [Color(0xFF065F46), Color(0xFF10B981)],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
            ),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                // Handle pill
                Center(
                  child: Container(
                    margin: const EdgeInsets.only(top: 10, bottom: 4),
                    width: 36,
                    height: 4,
                    decoration: BoxDecoration(
                      color: Colors.white.withValues(alpha: 0.35),
                      borderRadius: BorderRadius.circular(2),
                    ),
                  ),
                ),
                Padding(
                  padding: const EdgeInsets.fromLTRB(10, 4, 16, 12),
                  child: Row(
                    children: [
                      // Tombol Back
                      IconButton(
                        icon: const Icon(Icons.arrow_back_ios_new_rounded, color: Colors.white, size: 20),
                        tooltip: 'Kembali',
                        onPressed: () => Navigator.pop(context),
                      ),
                      Container(
                        padding: const EdgeInsets.all(7),
                        decoration: BoxDecoration(
                          color: Colors.white.withValues(alpha: 0.2),
                          shape: BoxShape.circle,
                        ),
                        child: const Icon(Icons.auto_stories_rounded, color: Colors.white, size: 18),
                      ),
                      const SizedBox(width: 10),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              'Tadarus: $_currentSuratNama',
                              style: const TextStyle(
                                color: Colors.white,
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                              ),
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                            ),
                            Text(
                              _targetAyatList.isNotEmpty
                                  ? 'Jadwal PPP: Ayat $_currentRentang${_suratDetail != null ? " • ${_suratDetail!.arti}" : ""}'
                                  : 'Tadarus PPP${_suratDetail != null ? " • ${_suratDetail!.arti} (${_suratDetail!.jumlahAyat} Ayat)" : ""}',
                              style: const TextStyle(color: Colors.white70, fontSize: 11),
                            ),
                          ],
                        ),
                      ),
                      IconButton(
                        icon: const Icon(Icons.close, color: Colors.white),
                        tooltip: 'Tutup',
                        onPressed: () => Navigator.pop(context),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),

          // Action Toolbar (Filter & Ganti Surat & Font Size)
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            color: Colors.white,
            child: Row(
              children: [
                // Tombol Ganti Surat
                OutlinedButton.icon(
                  onPressed: _pilihSuratModal,
                  icon: const Icon(Icons.swap_horiz, size: 16, color: Color(0xFF059669)),
                  label: const Text('Ganti Surat', style: TextStyle(color: Color(0xFF059669), fontSize: 12, fontWeight: FontWeight.bold)),
                  style: OutlinedButton.styleFrom(
                    side: const BorderSide(color: Color(0xFF10B981)),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
                    visualDensity: VisualDensity.compact,
                  ),
                ),
                const Spacer(),

                // Toggle Sesuai Jadwal jika ada rentang
                if (_targetAyatList.isNotEmpty) ...[
                  InkWell(
                    onTap: () {
                      setState(() => _showOnlyScheduled = !_showOnlyScheduled);
                    },
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                      decoration: BoxDecoration(
                        color: _showOnlyScheduled ? const Color(0xFFECFDF5) : Colors.grey.shade100,
                        border: Border.all(color: _showOnlyScheduled ? const Color(0xFF10B981) : Colors.grey.shade300),
                        borderRadius: BorderRadius.circular(16),
                      ),
                      child: Row(
                        children: [
                          Icon(
                            _showOnlyScheduled ? Icons.filter_alt_rounded : Icons.filter_alt_off_rounded,
                            size: 14,
                            color: _showOnlyScheduled ? const Color(0xFF059669) : Colors.grey,
                          ),
                          const SizedBox(width: 4),
                          Text(
                            _showOnlyScheduled ? 'Hanya Jadwal' : 'Semua Ayat',
                            style: TextStyle(
                              fontSize: 11,
                              fontWeight: FontWeight.bold,
                              color: _showOnlyScheduled ? const Color(0xFF059669) : Colors.grey.shade700,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                  const SizedBox(width: 8),
                ],

                // Font Size Button
                IconButton(
                  icon: const Icon(Icons.text_fields_rounded, size: 20, color: Color(0xFF059669)),
                  tooltip: 'Ubah Ukuran Tulisan',
                  visualDensity: VisualDensity.compact,
                  onPressed: () {
                    setState(() {
                      if (_fontSizeArab >= 32.0) {
                        _fontSizeArab = 20.0;
                      } else {
                        _fontSizeArab += 4.0;
                      }
                    });
                  },
                ),
              ],
            ),
          ),

          // Content Body
          Expanded(
            child: _isLoading
                ? const Center(
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        CircularProgressIndicator(color: Color(0xFF10B981)),
                        SizedBox(height: 12),
                        Text('Memuat ayat-ayat suci Al-Qur\'an...', style: TextStyle(color: Colors.grey, fontSize: 13)),
                      ],
                    ),
                  )
                : _errorMessage != null
                    ? Center(
                        child: Padding(
                          padding: const EdgeInsets.all(24.0),
                          child: Column(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              const Icon(Icons.wifi_off_rounded, size: 48, color: Colors.orange),
                              const SizedBox(height: 12),
                              Text(
                                _errorMessage!,
                                textAlign: TextAlign.center,
                                style: const TextStyle(color: Colors.black87),
                              ),
                              const SizedBox(height: 16),
                              ElevatedButton(
                                onPressed: _loadSuratData,
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: const Color(0xFF10B981),
                                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
                                ),
                                child: const Text('Coba Lagi', style: TextStyle(color: Colors.white)),
                              ),
                            ],
                          ),
                        ),
                      )
                    : displayAyat.isEmpty
                        ? Center(
                            child: Padding(
                              padding: const EdgeInsets.all(24.0),
                              child: Column(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  const Icon(Icons.warning_amber_rounded, size: 48, color: Colors.orange),
                                  const SizedBox(height: 12),
                                  Text(
                                    'Ayat rentang "$_currentRentang" tidak ditemukan dalam surat ini.',
                                    textAlign: TextAlign.center,
                                  ),
                                  const SizedBox(height: 12),
                                  TextButton(
                                    onPressed: () {
                                      setState(() => _showOnlyScheduled = false);
                                    },
                                    child: const Text('Tampilkan Semua Ayat Surat Ini'),
                                  ),
                                ],
                              ),
                            ),
                          )
                        : ListView.separated(
                            padding: const EdgeInsets.all(16),
                            itemCount: displayAyat.length,
                            separatorBuilder: (context, index) => const SizedBox(height: 12),
                            itemBuilder: (context, index) {
                              final ayat = displayAyat[index];
                              return Container(
                                padding: const EdgeInsets.all(16),
                                decoration: BoxDecoration(
                                  color: Colors.white,
                                  borderRadius: BorderRadius.circular(16),
                                  boxShadow: [
                                    BoxShadow(
                                      color: Colors.black.withValues(alpha: 0.03),
                                      blurRadius: 8,
                                      offset: const Offset(0, 2),
                                    ),
                                  ],
                                  border: Border.all(color: const Color(0xFFE2E8F0)),
                                ),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.stretch,
                                  children: [
                                    // Header Ayat (Nomor Badge)
                                    Row(
                                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                      children: [
                                        Container(
                                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                          decoration: BoxDecoration(
                                            color: const Color(0xFFECFDF5),
                                            borderRadius: BorderRadius.circular(20),
                                            border: Border.all(color: const Color(0xFFA7F3D0)),
                                          ),
                                          child: Text(
                                            'Ayat ${ayat.nomorAyat}',
                                            style: const TextStyle(
                                              color: Color(0xFF047857),
                                              fontWeight: FontWeight.bold,
                                              fontSize: 12,
                                            ),
                                          ),
                                        ),
                                      ],
                                    ),
                                    const SizedBox(height: 12),

                                    // Teks Arab (RTL)
                                    Text(
                                      ayat.teksArab,
                                      textDirection: TextDirection.rtl,
                                      textAlign: TextAlign.right,
                                      style: TextStyle(
                                        fontSize: _fontSizeArab,
                                        fontWeight: FontWeight.bold,
                                        height: 2.0,
                                        color: const Color(0xFF1E293B),
                                        letterSpacing: 0.5,
                                      ),
                                    ),
                                    const SizedBox(height: 12),
                                    const Divider(height: 1, color: Color(0xFFF1F5F9)),
                                    const SizedBox(height: 10),

                                    // Teks Latin (jika ada)
                                    if (ayat.teksLatin.isNotEmpty) ...[
                                      Text(
                                        ayat.teksLatin,
                                        style: const TextStyle(
                                          fontSize: 13,
                                          fontStyle: FontStyle.italic,
                                          color: Color(0xFF059669),
                                        ),
                                      ),
                                      const SizedBox(height: 6),
                                    ],

                                    // Terjemahan Bahasa Indonesia
                                    Text(
                                      '"${ayat.teksIndonesia}"',
                                      style: TextStyle(
                                        fontSize: 13,
                                        color: Colors.grey.shade700,
                                        height: 1.4,
                                      ),
                                    ),
                                  ],
                                ),
                              );
                            },
                          ),
          ),
        ],
      ),
    );
  }
}
