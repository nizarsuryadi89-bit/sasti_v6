import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';
import '../mapel/absensi_mapel_screen.dart';
import '../ppp/ppp_screen.dart';

class JadwalPelajaranScreen extends StatefulWidget {
  final ApiService api;

  const JadwalPelajaranScreen({super.key, required this.api});

  @override
  State<JadwalPelajaranScreen> createState() => _JadwalPelajaranScreenState();
}

class _JadwalHarianItem {
  final dynamic rawJadwal;
  final String hari;
  final String jamMulai;
  final String jamSelesai;
  final String jamKe;
  final String rombelNama;
  final String namaMapel;
  final String kodeMapel;
  final int jmlAbsen;
  final bool isPpp;
  final Color color;

  _JadwalHarianItem({
    required this.rawJadwal,
    required this.hari,
    required this.jamMulai,
    required this.jamSelesai,
    required this.jamKe,
    required this.rombelNama,
    required this.namaMapel,
    required this.kodeMapel,
    required this.jmlAbsen,
    required this.isPpp,
    required this.color,
  });
}

class ScheduleCell {
  final dynamic jadwal;
  final int rowSpan;
  final bool isSkip;
  final String tipe;
  final Color color;

  ScheduleCell({
    this.jadwal,
    this.rowSpan = 1,
    this.isSkip = false,
    this.tipe = '',
    this.color = Colors.white,
  });
}

class _JadwalPelajaranScreenState extends State<JadwalPelajaranScreen> {
  bool _isLoading = true;
  String? _errorMessage;
  List<dynamic> _jadwalList = [];

  // View Mode: 'agenda' (daily cards) vs 'matriks' (table)
  bool _isAgendaView = true;

  final List<String> days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
  late String _selectedDay;

  // Items grouped by day
  Map<String, List<_JadwalHarianItem>> _dailyItems = {};

  // Grid for matrix table
  Map<String, List<ScheduleCell?>> _grid = {};

  final List<Map<String, dynamic>> timeSlots = [
    {'start': '06:30', 'end': '07:15', 'label': '1) 06.30 - 07.15'},
    {'start': '07:15', 'end': '08:00', 'label': '2) 07.15 - 08.00'},
    {'start': '08:00', 'end': '08:45', 'label': '3) 08.00 - 08.45'},
    {'start': '08:45', 'end': '09:30', 'label': '4) 08.45 - 09.30'},
    {'label': 'Istirahat Ke-1', 'is_break': true},
    {'start': '09:45', 'end': '10:30', 'label': '5) 09.45 - 10.30'},
    {'start': '10:30', 'end': '11:15', 'label': '6) 10.30 - 11.15'},
    {'label': 'Istirahat Ke-2', 'is_break': true},
    {'start': '12:00', 'end': '12:45', 'label': '7) 12.00 - 12.45'},
    {'start': '12:45', 'end': '13:30', 'label': '8) 12.45 - 13.30'},
    {'start': '13:30', 'end': '14:15', 'label': '9) 13.30 - 14.15'},
    {'start': '14:15', 'end': '15:00', 'label': '10) 14.15 - 15.00'},
  ];

  final List<Color> pastelColors = [
    const Color(0xFFDBEAFE),
    const Color(0xFFDCFCE7),
    const Color(0xFFFEF3C7),
    const Color(0xFFFFEDD5),
    const Color(0xFFFCE7F3),
    const Color(0xFFE0E7FF),
    const Color(0xFFCCFBF1),
    const Color(0xFFFAE8FF),
    const Color(0xFFF3E8FF),
    const Color(0xFFD1FAE5),
  ];

  final Map<String, Color> _rombelColorMap = {};
  int _colorIndex = 0;

  String get _todayDayName {
    final now = DateTime.now();
    switch (now.weekday) {
      case DateTime.monday:
        return 'Senin';
      case DateTime.tuesday:
        return 'Selasa';
      case DateTime.wednesday:
        return 'Rabu';
      case DateTime.thursday:
        return 'Kamis';
      case DateTime.friday:
        return 'Jumat';
      default:
        return 'Senin';
    }
  }

  @override
  void initState() {
    super.initState();
    _selectedDay = _todayDayName;
    _fetchJadwal();
  }

  Color _getColorForRombel(String rombel) {
    if (_rombelColorMap.containsKey(rombel)) {
      return _rombelColorMap[rombel]!;
    }
    Color color = pastelColors[_colorIndex % pastelColors.length];
    _rombelColorMap[rombel] = color;
    _colorIndex++;
    return color;
  }

  String _formatTime(dynamic t) {
    if (t == null) return '';
    final s = t.toString().trim();
    if (s.isEmpty) return '';
    final parts = s.split(':');
    if (parts.length >= 2) {
      return '${parts[0].padLeft(2, '0')}.${parts[1].padLeft(2, '0')}';
    }
    return s;
  }

  void _parseDailyItems() {
    _dailyItems = {};
    for (var d in days) {
      _dailyItems[d] = [];
    }

    for (var j in _jadwalList) {
      final namaMapel = (j['nama_mapel'] ?? '').toString();
      final isPpp = namaMapel.toLowerCase().contains('pembiasaan') ||
          namaMapel.toLowerCase().contains('ppp');
      final rombelNama = (j['rombel_nama'] ?? 'Kelas').toString();
      final kodeMapel = (j['kode_mapel'] ?? '').toString();
      final jmlAbsen = int.tryParse(j['jml_absen']?.toString() ?? '0') ?? 0;
      final color = _getColorForRombel(rombelNama);

      // Sesi 1
      final hari1 = (j['hari'] ?? '').toString().trim();
      final jamMulai1 = _formatTime(j['jam_mulai']);
      final jamSelesai1 = _formatTime(j['jam_selesai']);
      final jamKe1 = (j['jam_ke'] ?? '').toString().trim();

      if (hari1.isNotEmpty && days.contains(hari1)) {
        _dailyItems[hari1]!.add(_JadwalHarianItem(
          rawJadwal: j,
          hari: hari1,
          jamMulai: jamMulai1,
          jamSelesai: jamSelesai1,
          jamKe: jamKe1,
          rombelNama: rombelNama,
          namaMapel: namaMapel,
          kodeMapel: kodeMapel,
          jmlAbsen: jmlAbsen,
          isPpp: isPpp,
          color: color,
        ));
      }

      // Sesi 2
      final hari2 = (j['hari_2'] ?? '').toString().trim();
      final jamMulai2 = _formatTime(j['jam_mulai_2']);
      final jamSelesai2 = _formatTime(j['jam_selesai_2']);
      final jamKe2 = (j['jam_ke_2'] ?? '').toString().trim();

      if (hari2.isNotEmpty && days.contains(hari2)) {
        _dailyItems[hari2]!.add(_JadwalHarianItem(
          rawJadwal: j,
          hari: hari2,
          jamMulai: jamMulai2,
          jamSelesai: jamSelesai2,
          jamKe: jamKe2,
          rombelNama: rombelNama,
          namaMapel: namaMapel,
          kodeMapel: kodeMapel,
          jmlAbsen: jmlAbsen,
          isPpp: isPpp,
          color: color,
        ));
      }
    }

    // Sort items by jamMulai in each day
    for (var d in days) {
      _dailyItems[d]!.sort((a, b) {
        if (a.jamMulai.isEmpty) return 1;
        if (b.jamMulai.isEmpty) return -1;
        return a.jamMulai.compareTo(b.jamMulai);
      });
    }
  }

  List<int> _getSlotsForTime(String startStr, String endStr) {
    if (startStr.length >= 5) startStr = startStr.substring(0, 5);
    if (endStr.length >= 5) endStr = endStr.substring(0, 5);

    List<int> slots = [];
    if (startStr == '07:00' && endStr == '07:30') {
      return [0, 1];
    }

    for (int i = 0; i < timeSlots.length; i++) {
      var slot = timeSlots[i];
      if (slot.containsKey('is_break') && slot['is_break'] == true) continue;

      String slotStart = slot['start'];
      String slotEnd = slot['end'];

      if (startStr.compareTo(slotEnd) < 0 && endStr.compareTo(slotStart) > 0) {
        slots.add(i);
      }
    }
    return slots;
  }

  void _processGrid() {
    _grid = {};
    for (String day in days) {
      _grid[day] = List.generate(timeSlots.length, (index) => null);
    }

    for (var j in _jadwalList) {
      String namaMapel = (j['nama_mapel'] ?? '').toString().toLowerCase();
      String tipe = (namaMapel.contains('pembiasaan') || namaMapel.contains('ppp')) ? 'PPP' : 'REGULER';
      String rombelNama = j['rombel_nama'] ?? '';

      // Sesi 1
      String hari = j['hari'] ?? '';
      String jamMulai = j['jam_mulai'] ?? '';
      String jamSelesai = j['jam_selesai'] ?? '';

      if (hari.isNotEmpty && jamMulai.isNotEmpty && jamSelesai.isNotEmpty && days.contains(hari)) {
        List<int> slots = _getSlotsForTime(jamMulai, jamSelesai);
        if (slots.isNotEmpty) {
          int firstSlot = slots.first;
          _grid[hari]![firstSlot] = ScheduleCell(
            jadwal: j,
            rowSpan: slots.length,
            tipe: tipe,
            color: (tipe == 'REGULER') ? _getColorForRombel(rombelNama) : const Color(0xFFFEF3C7),
          );
          for (int i = 1; i < slots.length; i++) {
            _grid[hari]![slots[i]] = ScheduleCell(isSkip: true, jadwal: j);
          }
        }
      }

      // Sesi 2
      String hari2 = j['hari_2'] ?? '';
      String jamMulai2 = j['jam_mulai_2'] ?? '';
      String jamSelesai2 = j['jam_selesai_2'] ?? '';

      if (hari2.isNotEmpty && jamMulai2.isNotEmpty && jamSelesai2.isNotEmpty && days.contains(hari2)) {
        List<int> slots = _getSlotsForTime(jamMulai2, jamSelesai2);
        if (slots.isNotEmpty) {
          int firstSlot = slots.first;
          _grid[hari2]![firstSlot] = ScheduleCell(
            jadwal: j,
            rowSpan: slots.length,
            tipe: tipe,
            color: (tipe == 'REGULER') ? _getColorForRombel(rombelNama) : const Color(0xFFFEF3C7),
          );
          for (int i = 1; i < slots.length; i++) {
            _grid[hari2]![slots[i]] = ScheduleCell(isSkip: true, jadwal: j);
          }
        }
      }
    }
  }

  Future<void> _fetchJadwal() async {
    try {
      final data = await widget.api.getMapel();
      setState(() {
        _jadwalList = data['jadwal'] ?? [];
        _parseDailyItems();
        _processGrid();
        _isLoading = false;
      });
    } catch (e) {
      setState(() {
        _errorMessage = e.toString().replaceFirst('Exception: ', '');
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: const Text('Jadwal Pelajaran Anda'),
        leading: IconButton(
          icon: const Icon(
            Icons.arrow_back_ios_new_rounded,
            color: Colors.white,
            size: 20,
          ),
          onPressed: () {
            if (Navigator.canPop(context)) {
              Navigator.pop(context);
            }
          },
        ),
        actions: [
          // View Switcher (Agenda vs Matriks)
          IconButton(
            icon: Icon(
              _isAgendaView
                  ? Icons.table_chart_outlined
                  : Icons.view_agenda_outlined,
              color: Colors.white,
            ),
            tooltip: _isAgendaView
                ? 'Tampilan Tabel Mingguan'
                : 'Tampilan Agenda Harian',
            onPressed: () {
              setState(() {
                _isAgendaView = !_isAgendaView;
              });
            },
          ),
          IconButton(
            icon: const Icon(Icons.refresh_rounded, color: Colors.white),
            tooltip: 'Muat Ulang',
            onPressed: () {
              setState(() {
                _isLoading = true;
                _errorMessage = null;
              });
              _fetchJadwal();
            },
          ),
        ],
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    if (_isLoading) {
      return const Center(
        child: CircularProgressIndicator(
          valueColor: AlwaysStoppedAnimation<Color>(Color(0xFF0F766E)),
        ),
      );
    }

    if (_errorMessage != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, size: 56, color: AppColors.error),
              const SizedBox(height: 16),
              Text(
                _errorMessage!,
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 15, color: Color(0xFF64748B)),
              ),
              const SizedBox(height: 20),
              ElevatedButton.icon(
                onPressed: () {
                  setState(() {
                    _isLoading = true;
                    _errorMessage = null;
                  });
                  _fetchJadwal();
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF0F766E),
                  padding:
                      const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
                ),
                icon: const Icon(Icons.refresh, color: Colors.white, size: 16),
                label: const Text(
                  'Coba Lagi',
                  style: TextStyle(color: Colors.white),
                ),
              ),
            ],
          ),
        ),
      );
    }

    return _isAgendaView ? _buildAgendaView() : _buildMatrixView();
  }

  // ===========================================================================
  // 1. TAMPILAN AGENDA HARIAN (MOBILE-FIRST CARD VIEW)
  // ===========================================================================

  Widget _buildAgendaView() {
    final currentItems = _dailyItems[_selectedDay] ?? [];

    return Column(
      children: [
        // Top Info & Switch Bar
        Container(
          color: Colors.white,
          padding: const EdgeInsets.fromLTRB(16, 12, 16, 10),
          child: Column(
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Row(
                    children: [
                      const Icon(
                        Icons.calendar_month_rounded,
                        size: 16,
                        color: Color(0xFF0F766E),
                      ),
                      const SizedBox(width: 6),
                      Text(
                        'JADWAL HARI ${_selectedDay.toUpperCase()}',
                        style: const TextStyle(
                          fontSize: 12.5,
                          fontWeight: FontWeight.bold,
                          color: Color(0xFF0F766E),
                          letterSpacing: 0.5,
                        ),
                      ),
                    ],
                  ),
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 8,
                      vertical: 3,
                    ),
                    decoration: BoxDecoration(
                      color: const Color(0xFF0F766E).withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Text(
                      '${currentItems.length} Sesi',
                      style: const TextStyle(
                        fontSize: 11,
                        fontWeight: FontWeight.bold,
                        color: Color(0xFF0F766E),
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              // Day Selector Horizontal Bar
              SizedBox(
                height: 48,
                child: ListView.separated(
                  scrollDirection: Axis.horizontal,
                  itemCount: days.length,
                  separatorBuilder: (_, __) => const SizedBox(width: 8),
                  itemBuilder: (context, index) {
                    final day = days[index];
                    final isSelected = day == _selectedDay;
                    final isToday = day == _todayDayName;
                    final count = _dailyItems[day]?.length ?? 0;

                    return InkWell(
                      onTap: () {
                        setState(() {
                          _selectedDay = day;
                        });
                      },
                      borderRadius: BorderRadius.circular(12),
                      child: AnimatedContainer(
                        duration: const Duration(milliseconds: 200),
                        padding: const EdgeInsets.symmetric(horizontal: 14),
                        decoration: BoxDecoration(
                          color: isSelected
                              ? const Color(0xFF0F766E)
                              : (isToday
                                  ? const Color(0xFF0F766E).withValues(alpha: 0.08)
                                  : const Color(0xFFF1F5F9)),
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(
                            color: isSelected
                                ? const Color(0xFF0F766E)
                                : (isToday
                                    ? const Color(0xFF0F766E).withValues(alpha: 0.3)
                                    : const Color(0xFFE2E8F0)),
                            width: isSelected ? 1.5 : 1,
                          ),
                        ),
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Text(
                              day,
                              style: TextStyle(
                                fontSize: 13,
                                fontWeight: isSelected
                                    ? FontWeight.bold
                                    : FontWeight.w600,
                                color: isSelected
                                    ? Colors.white
                                    : (isToday
                                        ? const Color(0xFF0F766E)
                                        : const Color(0xFF334155)),
                              ),
                            ),
                            if (isToday)
                              Text(
                                'Hari ini',
                                style: TextStyle(
                                  fontSize: 9.5,
                                  fontWeight: FontWeight.bold,
                                  color: isSelected
                                      ? Colors.white.withValues(alpha: 0.9)
                                      : const Color(0xFF0F766E),
                                ),
                              )
                            else
                              Text(
                                '$count kelas',
                                style: TextStyle(
                                  fontSize: 9.5,
                                  color: isSelected
                                      ? Colors.white.withValues(alpha: 0.8)
                                      : const Color(0xFF94A3B8),
                                ),
                              ),
                          ],
                        ),
                      ),
                    );
                  },
                ),
              ),
            ],
          ),
        ),

        // Schedule Cards List
        Expanded(
          child: currentItems.isEmpty
              ? _buildEmptyDayState()
              : ListView.separated(
                  padding: const EdgeInsets.all(16),
                  itemCount: currentItems.length,
                  separatorBuilder: (_, __) => const SizedBox(height: 12),
                  itemBuilder: (context, index) {
                    final item = currentItems[index];
                    return _buildAgendaCard(item);
                  },
                ),
        ),
      ],
    );
  }

  Widget _buildEmptyDayState() {
    return Center(
      child: SingleChildScrollView(
        padding: const EdgeInsets.all(32),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Container(
              padding: const EdgeInsets.all(22),
              decoration: BoxDecoration(
                color: const Color(0xFF0F766E).withValues(alpha: 0.08),
                shape: BoxShape.circle,
              ),
              child: const Icon(
                Icons.weekend_outlined,
                size: 52,
                color: Color(0xFF0F766E),
              ),
            ),
            const SizedBox(height: 16),
            Text(
              'Tidak Ada Jam Mengajar Hari $_selectedDay',
              textAlign: TextAlign.center,
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 16,
                color: Color(0xFF1E293B),
              ),
            ),
            const SizedBox(height: 6),
            const Text(
              'Anda tidak memiliki jadwal tatap muka di hari ini. Manfaatkan waktu untuk evaluasi, perencanaan bahan ajar, atau administrasi sekolah.',
              textAlign: TextAlign.center,
              style: TextStyle(
                fontSize: 13,
                color: Color(0xFF64748B),
                height: 1.4,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildAgendaCard(_JadwalHarianItem item) {
    final hasTime = item.jamMulai.isNotEmpty && item.jamSelesai.isNotEmpty;
    final timeStr = hasTime ? '${item.jamMulai} - ${item.jamSelesai}' : '-';
    final isPpp = item.isPpp;

    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(
          color: isPpp ? const Color(0xFFFDE68A) : const Color(0xFFE2E8F0),
          width: 1.2,
        ),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 10,
            offset: const Offset(0, 3),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Top Header Line
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
            decoration: BoxDecoration(
              color: isPpp
                  ? const Color(0xFFFFFBEB)
                  : const Color(0xFFF8FAFC),
              borderRadius: const BorderRadius.only(
                topLeft: Radius.circular(15),
                topRight: Radius.circular(15),
              ),
              border: Border(
                bottom: BorderSide(
                  color: isPpp
                      ? const Color(0xFFFDE68A)
                      : const Color(0xFFE2E8F0),
                ),
              ),
            ),
            child: Row(
              children: [
                Icon(
                  Icons.access_time_rounded,
                  size: 14,
                  color: isPpp ? const Color(0xFFD97706) : const Color(0xFF0F766E),
                ),
                const SizedBox(width: 6),
                Text(
                  timeStr,
                  style: TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 12.5,
                    color: isPpp ? const Color(0xFFB45309) : const Color(0xFF0F766E),
                  ),
                ),
                if (item.jamKe.isNotEmpty) ...[
                  const SizedBox(width: 6),
                  Text(
                    '•  Jam ke ${item.jamKe}',
                    style: const TextStyle(
                      fontSize: 11.5,
                      color: Color(0xFF64748B),
                    ),
                  ),
                ],
                const Spacer(),
                Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 8,
                    vertical: 3,
                  ),
                  decoration: BoxDecoration(
                    color: isPpp
                        ? const Color(0xFFF59E0B)
                        : const Color(0xFF0F766E),
                    borderRadius: BorderRadius.circular(6),
                  ),
                  child: Text(
                    isPpp ? 'PPP' : 'KBM',
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 10,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
              ],
            ),
          ),

          // Main Card Content
          Padding(
            padding: const EdgeInsets.all(14),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Container(
                      padding: const EdgeInsets.all(12),
                      decoration: BoxDecoration(
                        color: isPpp
                            ? const Color(0xFFFEF3C7)
                            : item.color.withValues(alpha: 0.35),
                        borderRadius: BorderRadius.circular(14),
                      ),
                      child: Icon(
                        isPpp
                            ? Icons.wb_sunny_rounded
                            : Icons.groups_rounded,
                        color: isPpp
                            ? const Color(0xFFD97706)
                            : const Color(0xFF0F766E),
                        size: 26,
                      ),
                    ),
                    const SizedBox(width: 14),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            item.rombelNama,
                            style: const TextStyle(
                              fontSize: 17,
                              fontWeight: FontWeight.bold,
                              color: Color(0xFF1E293B),
                            ),
                          ),
                          const SizedBox(height: 3),
                          Text(
                            item.namaMapel,
                            style: const TextStyle(
                              fontSize: 13.5,
                              fontWeight: FontWeight.w600,
                              color: Color(0xFF475569),
                            ),
                          ),
                          if (item.kodeMapel.isNotEmpty) ...[
                            const SizedBox(height: 2),
                            Text(
                              'Kode: ${item.kodeMapel}',
                              style: const TextStyle(
                                fontSize: 11,
                                color: Color(0xFF94A3B8),
                              ),
                            ),
                          ],
                        ],
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 14),
                // Attendance Summary & Action Button
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                  decoration: BoxDecoration(
                    color: const Color(0xFFF8FAFC),
                    borderRadius: BorderRadius.circular(10),
                    border: Border.all(color: const Color(0xFFF1F5F9)),
                  ),
                  child: Row(
                    children: [
                      Icon(
                        Icons.fact_check_outlined,
                        size: 15,
                        color: item.jmlAbsen > 0
                            ? const Color(0xFF10B981)
                            : const Color(0xFF94A3B8),
                      ),
                      const SizedBox(width: 6),
                      Text(
                        item.jmlAbsen > 0
                            ? 'Tercatat ${item.jmlAbsen} pertemuan'
                            : 'Belum ada absensi',
                        style: TextStyle(
                          fontSize: 11.5,
                          fontWeight: FontWeight.w600,
                          color: item.jmlAbsen > 0
                              ? const Color(0xFF10B981)
                              : const Color(0xFF64748B),
                        ),
                      ),
                      const Spacer(),
                      ElevatedButton.icon(
                        onPressed: () {
                          if (isPpp) {
                            Navigator.push(
                              context,
                              MaterialPageRoute(
                                builder: (_) => PppScreen(api: widget.api),
                              ),
                            );
                          } else {
                            Navigator.push(
                              context,
                              MaterialPageRoute(
                                builder: (_) => AbsensiMapelScreen(
                                  api: widget.api,
                                  jadwalInfo: item.rawJadwal,
                                ),
                              ),
                            ).then((res) {
                              if (res == true) _fetchJadwal();
                            });
                          }
                        },
                        style: ElevatedButton.styleFrom(
                          backgroundColor: isPpp
                              ? const Color(0xFFD97706)
                              : const Color(0xFF0F766E),
                          padding: const EdgeInsets.symmetric(
                            horizontal: 12,
                            vertical: 8,
                          ),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(8),
                          ),
                          elevation: 0,
                        ),
                        icon: const Icon(
                          Icons.arrow_forward_rounded,
                          color: Colors.white,
                          size: 13,
                        ),
                        label: Text(
                          isPpp ? 'Buka PPP' : 'Input Absen',
                          style: const TextStyle(
                            color: Colors.white,
                            fontSize: 11.5,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  // ===========================================================================
  // 2. TAMPILAN MATRIKS TABEL (OVERVIEW MINGGUAN)
  // ===========================================================================

  final double _cellHeight = 46.0;
  final double _timeColumnWidth = 110.0;
  final double _dayColumnWidth = 105.0;

  Widget _buildMatrixView() {
    return Column(
      children: [
        Container(
          color: Colors.white,
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
          child: Row(
            children: const [
              Icon(Icons.info_outline, size: 15, color: Color(0xFF0F766E)),
              SizedBox(width: 8),
              Expanded(
                child: Text(
                  'Geser ke kanan untuk melihat jadwal hari lainnya. Ketuk kelas untuk detail.',
                  style: TextStyle(
                    fontSize: 11.5,
                    color: Color(0xFF475569),
                  ),
                ),
              ),
            ],
          ),
        ),
        Expanded(
          child: SingleChildScrollView(
            scrollDirection: Axis.vertical,
            child: SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Container(
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(14),
                    border: Border.all(color: const Color(0xFFCBD5E1)),
                    color: Colors.white,
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withValues(alpha: 0.04),
                        blurRadius: 10,
                        offset: const Offset(0, 3),
                      ),
                    ],
                  ),
                  clipBehavior: Clip.antiAlias,
                  child: Row(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _buildTimeColumn(),
                      ...days.map((day) => _buildDayColumn(day)).toList(),
                    ],
                  ),
                ),
              ),
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildTimeColumn() {
    return Container(
      width: _timeColumnWidth,
      decoration: const BoxDecoration(
        color: Color(0xFFF8FAFC),
        border: Border(right: BorderSide(color: Color(0xFFCBD5E1))),
      ),
      child: Column(
        children: [
          // Header
          Container(
            height: _cellHeight,
            alignment: Alignment.center,
            decoration: const BoxDecoration(
              color: Color(0xFF0F766E),
              border: Border(bottom: BorderSide(color: Color(0xFFCBD5E1))),
            ),
            child: const Text(
              'WAKTU',
              style: TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 12,
                color: Colors.white,
                letterSpacing: 0.5,
              ),
            ),
          ),
          // Slots
          ...timeSlots.asMap().entries.map((entry) {
            int index = entry.key;
            var slot = entry.value;
            bool isBreak = slot['is_break'] == true;

            return Container(
              height: isBreak ? _cellHeight * 0.7 : _cellHeight,
              alignment: Alignment.center,
              decoration: BoxDecoration(
                border: index < timeSlots.length - 1
                    ? const Border(bottom: BorderSide(color: Color(0xFFE2E8F0)))
                    : null,
                color: isBreak ? const Color(0xFFF1F5F9) : Colors.white,
              ),
              child: Text(
                slot['label'],
                textAlign: TextAlign.center,
                style: TextStyle(
                  fontWeight: isBreak ? FontWeight.w600 : FontWeight.bold,
                  fontSize: isBreak ? 10.5 : 11,
                  color: isBreak
                      ? const Color(0xFF64748B)
                      : const Color(0xFF1E293B),
                ),
              ),
            );
          }).toList(),
        ],
      ),
    );
  }

  Widget _buildDayColumn(String day) {
    List<Widget> children = [];
    final isToday = day == _todayDayName;

    // Header
    children.add(
      Container(
        height: _cellHeight,
        width: _dayColumnWidth,
        alignment: Alignment.center,
        decoration: BoxDecoration(
          color: isToday ? const Color(0xFF115E59) : const Color(0xFF0F766E),
          border: const Border(
            bottom: BorderSide(color: Color(0xFFCBD5E1)),
            right: BorderSide(color: Color(0xFFCBD5E1)),
          ),
        ),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Text(
              day.toUpperCase(),
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 12,
                color: Colors.white,
              ),
            ),
            if (isToday)
              const Text(
                'HARI INI',
                style: TextStyle(
                  fontWeight: FontWeight.bold,
                  fontSize: 8.5,
                  color: Color(0xFF5EEAD4),
                ),
              ),
          ],
        ),
      ),
    );

    // Slots
    List<ScheduleCell?> daySlots =
        _grid[day] ?? List.generate(timeSlots.length, (_) => null);

    for (int index = 0; index < timeSlots.length; index++) {
      var slotDef = timeSlots[index];
      bool isBreak = slotDef['is_break'] == true;
      double baseHeight = isBreak ? _cellHeight * 0.7 : _cellHeight;

      if (isBreak) {
        children.add(
          Container(
            height: baseHeight,
            width: _dayColumnWidth,
            decoration: BoxDecoration(
              border: index < timeSlots.length - 1
                  ? const Border(bottom: BorderSide(color: Color(0xFFE2E8F0)))
                  : null,
              color: const Color(0xFFF1F5F9),
            ),
          ),
        );
        continue;
      }

      ScheduleCell? cell = daySlots[index];

      if (cell != null && cell.isSkip) {
        continue;
      }

      if (cell != null) {
        int startIdx = index;
        int endIdx = index;
        for (int k = index + 1; k < timeSlots.length; k++) {
          if (daySlots[k] != null &&
              daySlots[k]!.isSkip &&
              daySlots[k]!.jadwal == cell.jadwal) {
            endIdx = k;
          } else if (timeSlots[k]['is_break'] == true) {
            if (k + 1 < timeSlots.length &&
                daySlots[k + 1] != null &&
                daySlots[k + 1]!.isSkip &&
                daySlots[k + 1]!.jadwal == cell.jadwal) {
              endIdx = k + 1;
            } else {
              break;
            }
          } else {
            break;
          }
        }

        double actualHeight = 0;
        for (int s = startIdx; s <= endIdx; s++) {
          if (timeSlots[s]['is_break'] == true) {
            actualHeight += _cellHeight * 0.7;
          } else {
            actualHeight += _cellHeight;
          }
        }

        children.add(
          InkWell(
            onTap: () => _showCellDetail(cell),
            child: Container(
              height: actualHeight,
              width: _dayColumnWidth,
              alignment: Alignment.center,
              decoration: BoxDecoration(
                border: endIdx < timeSlots.length - 1
                    ? const Border(bottom: BorderSide(color: Color(0xFFE2E8F0)))
                    : null,
                color: cell.color,
              ),
              padding: const EdgeInsets.symmetric(horizontal: 4, vertical: 2),
              child: cell.tipe == 'PPP'
                  ? Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Container(
                          padding: const EdgeInsets.symmetric(
                            horizontal: 5,
                            vertical: 1.5,
                          ),
                          decoration: BoxDecoration(
                            color: const Color(0xFFF59E0B),
                            borderRadius: BorderRadius.circular(4),
                          ),
                          child: const Text(
                            'PPP',
                            style: TextStyle(
                              fontSize: 9,
                              fontWeight: FontWeight.bold,
                              color: Colors.white,
                            ),
                          ),
                        ),
                        const SizedBox(height: 2),
                        Text(
                          cell.jadwal['rombel_nama'] ?? '',
                          style: const TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 13,
                            color: Color(0xFF1E293B),
                          ),
                        ),
                      ],
                    )
                  : Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Text(
                          cell.jadwal['rombel_nama'] ?? '',
                          textAlign: TextAlign.center,
                          style: const TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 13,
                            color: Color(0xFF1E293B),
                          ),
                        ),
                        const SizedBox(height: 2),
                        Text(
                          cell.jadwal['nama_mapel'] ?? '',
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(
                            fontSize: 10,
                            color: Color(0xFF64748B),
                          ),
                        ),
                      ],
                    ),
            ),
          ),
        );

        index = endIdx;
      } else {
        children.add(
          Container(
            height: _cellHeight,
            width: _dayColumnWidth,
            decoration: BoxDecoration(
              border: index < timeSlots.length - 1
                  ? const Border(bottom: BorderSide(color: Color(0xFFE2E8F0)))
                  : null,
              color: Colors.white,
            ),
          ),
        );
      }
    }

    return Container(
      width: _dayColumnWidth,
      decoration: const BoxDecoration(
        border: Border(right: BorderSide(color: Color(0xFFCBD5E1))),
      ),
      child: Column(
        children: children,
      ),
    );
  }

  void _showCellDetail(ScheduleCell cell) {
    final j = cell.jadwal;
    final isPpp = cell.tipe == 'PPP';
    final rombel = j['rombel_nama'] ?? 'Kelas';
    final mapel = j['nama_mapel'] ?? 'Mata Pelajaran';

    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return Padding(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(10),
                    decoration: BoxDecoration(
                      color: isPpp
                          ? const Color(0xFFFEF3C7)
                          : const Color(0xFF0F766E).withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Icon(
                      isPpp ? Icons.wb_sunny_rounded : Icons.class_outlined,
                      color: isPpp
                          ? const Color(0xFFD97706)
                          : const Color(0xFF0F766E),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          rombel,
                          style: const TextStyle(
                            fontSize: 17,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        Text(
                          mapel,
                          style: const TextStyle(
                            fontSize: 13,
                            color: Color(0xFF64748B),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 16),
              const Divider(),
              const SizedBox(height: 12),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  onPressed: () {
                    Navigator.pop(context);
                    if (isPpp) {
                      Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (_) => PppScreen(api: widget.api),
                        ),
                      );
                    } else {
                      Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (_) => AbsensiMapelScreen(
                            api: widget.api,
                            jadwalInfo: j,
                          ),
                        ),
                      ).then((res) {
                        if (res == true) _fetchJadwal();
                      });
                    }
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFF0F766E),
                    padding: const EdgeInsets.symmetric(vertical: 12),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),
                  icon: const Icon(
                    Icons.arrow_forward_rounded,
                    color: Colors.white,
                    size: 16,
                  ),
                  label: Text(
                    isPpp ? 'Buka Absensi PPP' : 'Input Absensi KBM',
                    style: const TextStyle(
                      color: Colors.white,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
              ),
              const SizedBox(height: 10),
            ],
          ),
        );
      },
    );
  }
}
