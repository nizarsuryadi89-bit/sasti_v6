import 'package:flutter/material.dart';
import '../../core/app_theme.dart';
import '../../core/api_service.dart';
import '../ppp/ppp_screen.dart';
import '../mapel/mapel_screen.dart';
import '../jadwal/jadwal_pelajaran_screen.dart';
import '../rekap/rekap_screen.dart';

class HistoryScreen extends StatefulWidget {
  const HistoryScreen({super.key, required this.api, this.user});

  final ApiService api;
  final Map<String, dynamic>? user;

  @override
  State<HistoryScreen> createState() => _HistoryScreenState();
}

class _HistoryScreenState extends State<HistoryScreen>
    with SingleTickerProviderStateMixin {
  late TabController _tabController;

  bool _loading = false;
  String? _error;
  List<dynamic> _items = [];

  bool get _isGuruOrStaff {
    final level = (widget.user?['level'] ?? widget.api.user?['level'] ?? '')
        .toString()
        .toLowerCase();
    return level != 'siswa';
  }

  String get _currentRoleLabel {
    final role = (widget.api.currentRole ??
            widget.user?['current_role'] ??
            widget.user?['level'] ??
            '')
        .toString()
        .toLowerCase();

    if (role.contains('admin')) {
      return 'Sesi Administrator • Supervisi Log Sekolah';
    } else if (role.contains('wali')) {
      return 'Sesi Wali Kelas • Monitoring Aktivitas Kelas';
    } else if (role.contains('guru')) {
      return 'Sesi Guru • Log KBM, PPP & Catatan Siswa';
    } else {
      return 'Sesi Siswa • Rekapitulasi Mandiri';
    }
  }

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 3, vsync: this);
    _tabController.addListener(_onTabChanged);
    _loadData(0);
  }

  @override
  void dispose() {
    _tabController.removeListener(_onTabChanged);
    _tabController.dispose();
    super.dispose();
  }

  void _onTabChanged() {
    if (_tabController.indexIsChanging) {
      _loadData(_tabController.index);
    }
  }

  Future<void> _loadData(int index) async {
    setState(() {
      _loading = true;
      _error = null;
      _items = [];
    });

    try {
      if (_isGuruOrStaff) {
        // Mode GURU / STAFF / ADMIN
        switch (index) {
          case 0:
            // Jurnal KBM / Mengajar
            final res = await widget.api.getAbsensi();
            var list = (res['items'] as List?) ?? [];
            if (list.isEmpty) {
              // Fallback: Ambil dari daftar mapel jika belum ada catatan KBM
              try {
                final mapelRes = await widget.api.getMapel();
                final mapelList = (mapelRes['data'] as List?) ?? [];
                list = mapelList.map((m) {
                  return {
                    'type': 'jadwal_kbm',
                    'rombel_nama': m['rombel_nama'] ?? 'Kelas',
                    'nama_mapel': m['nama_mapel'] ?? 'Mata Pelajaran',
                    'hari': m['hari'] ?? '',
                    'jam_ke': m['jam_ke'] ?? '',
                    'jml_absen': m['jml_absen'] ?? 0,
                    'tanggal': 'Jadwal Aktif',
                  };
                }).toList();
              } catch (_) {}
            }
            setState(() {
              _items = list;
              _loading = false;
            });
            break;

          case 1:
            // Jurnal PPP
            final res = await widget.api.getRiwayatPpp();
            setState(() {
              _items = (res['items'] as List?) ?? [];
              _loading = false;
            });
            break;

          case 2:
            // Reward & Kasus yang pernah di-input
            final rew = await widget.api.getReward();
            final pel = await widget.api.getPelanggaran();

            final List<Map<String, dynamic>> combined = [];
            for (var r in (rew['items'] as List?) ?? []) {
              final map = Map<String, dynamic>.from(r as Map);
              map['is_reward'] = true;
              combined.add(map);
            }
            for (var p in (pel['items'] as List?) ?? []) {
              final map = Map<String, dynamic>.from(p as Map);
              map['is_reward'] = false;
              combined.add(map);
            }

            setState(() {
              _items = combined;
              _loading = false;
            });
            break;
        }
      } else {
        // Mode SISWA
        Map<String, dynamic> res;
        switch (index) {
          case 0:
            res = await widget.api.getAbsensi();
            break;
          case 1:
            res = await widget.api.getReward();
            break;
          case 2:
            res = await widget.api.getPelanggaran();
            break;
          default:
            return;
        }
        setState(() {
          _items = (res['items'] as List?) ?? [];
          _loading = false;
        });
      }
    } catch (e) {
      setState(() {
        _error = e.toString().replaceFirst('Exception: ', '');
        _loading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        // Role Info Banner
        Container(
          color: Colors.white,
          padding: const EdgeInsets.fromLTRB(16, 10, 16, 4),
          child: Container(
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 7),
            decoration: BoxDecoration(
              color: const Color(0xFF0F766E).withValues(alpha: 0.08),
              borderRadius: BorderRadius.circular(10),
              border: Border.all(
                color: const Color(0xFF0F766E).withValues(alpha: 0.18),
              ),
            ),
            child: Row(
              children: [
                Icon(
                  _isGuruOrStaff
                      ? Icons.verified_user_rounded
                      : Icons.school_rounded,
                  size: 15,
                  color: const Color(0xFF0F766E),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    _currentRoleLabel,
                    style: const TextStyle(
                      color: Color(0xFF0F766E),
                      fontSize: 11.5,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
                InkWell(
                  onTap: () => _loadData(_tabController.index),
                  borderRadius: BorderRadius.circular(8),
                  child: const Padding(
                    padding: EdgeInsets.all(2),
                    child: Icon(
                      Icons.refresh_rounded,
                      size: 16,
                      color: Color(0xFF0F766E),
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),

        // Custom TabBar
        Container(
          color: Colors.white,
          child: TabBar(
            controller: _tabController,
            labelColor: const Color(0xFF0F766E),
            unselectedLabelColor: const Color(0xFF64748B),
            indicatorColor: const Color(0xFF0F766E),
            indicatorWeight: 3,
            labelStyle: const TextStyle(
              fontWeight: FontWeight.bold,
              fontSize: 12.5,
            ),
            unselectedLabelStyle: const TextStyle(
              fontWeight: FontWeight.normal,
              fontSize: 12.5,
            ),
            tabs: _isGuruOrStaff
                ? const [
                    Tab(
                      text: 'Jurnal KBM',
                      icon: Icon(Icons.class_outlined, size: 20),
                    ),
                    Tab(
                      text: 'Jurnal PPP',
                      icon: Icon(Icons.wb_sunny_outlined, size: 20),
                    ),
                    Tab(
                      text: 'Reward & Kasus',
                      icon: Icon(Icons.workspace_premium_outlined, size: 20),
                    ),
                  ]
                : const [
                    Tab(
                      text: 'Absensi',
                      icon: Icon(Icons.calendar_month, size: 20),
                    ),
                    Tab(
                      text: 'Reward',
                      icon: Icon(Icons.emoji_events, size: 20),
                    ),
                    Tab(
                      text: 'Pelanggaran',
                      icon: Icon(Icons.warning_amber_rounded, size: 20),
                    ),
                  ],
          ),
        ),

        // Tab View Body
        Expanded(
          child: _loading
              ? const Center(
                  child: CircularProgressIndicator(
                    valueColor: AlwaysStoppedAnimation<Color>(
                      Color(0xFF0F766E),
                    ),
                  ),
                )
              : _error != null
              ? Center(
                  child: Padding(
                    padding: const EdgeInsets.all(24),
                    child: Column(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        const Icon(
                          Icons.error_outline,
                          size: 44,
                          color: AppColors.error,
                        ),
                        const SizedBox(height: 12),
                        Text(
                          _error!,
                          textAlign: TextAlign.center,
                          style: const TextStyle(color: AppColors.error),
                        ),
                        const SizedBox(height: 16),
                        ElevatedButton.icon(
                          onPressed: () => _loadData(_tabController.index),
                          style: ElevatedButton.styleFrom(
                            backgroundColor: const Color(0xFF0F766E),
                          ),
                          icon: const Icon(
                            Icons.refresh,
                            color: Colors.white,
                            size: 16,
                          ),
                          label: const Text(
                            'Coba Lagi',
                            style: TextStyle(color: Colors.white),
                          ),
                        ),
                      ],
                    ),
                  ),
                )
              : _items.isEmpty
              ? _buildEmptyState(_tabController.index)
              : RefreshIndicator(
                  onRefresh: () => _loadData(_tabController.index),
                  color: const Color(0xFF0F766E),
                  child: ListView.separated(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 16,
                      vertical: 14,
                    ),
                    itemCount: _items.length,
                    separatorBuilder: (c, i) => const SizedBox(height: 12),
                    itemBuilder: (c, i) {
                      final item = _items[i] as Map<String, dynamic>;
                      return _buildCard(item, _tabController.index);
                    },
                  ),
                ),
        ),
      ],
    );
  }

  Widget _buildEmptyState(int index) {
    String title = 'Data tidak ditemukan';
    String desc = 'Belum ada riwayat aktivitas yang tercatat pada sesi ini.';
    IconData icon = Icons.inbox_outlined;
    Widget? actionButton;

    if (_isGuruOrStaff) {
      switch (index) {
        case 0:
          title = 'Belum Ada Jurnal KBM';
          desc =
              'Anda belum mengisi jurnal dan absensi mata pelajaran. Mulai isi melalui Jadwal atau Mapel.';
          icon = Icons.menu_book_outlined;
          actionButton = ElevatedButton.icon(
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(
                  builder: (_) => JadwalPelajaranScreen(api: widget.api),
                ),
              );
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: const Color(0xFF0F766E),
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(12),
              ),
            ),
            icon: const Icon(Icons.calendar_month, color: Colors.white, size: 16),
            label: const Text(
              'Buka Jadwal Mengajar',
              style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
            ),
          );
          break;
        case 1:
          title = 'Belum Ada Jurnal PPP';
          desc =
              'Catatan Pembiasaan Positif Pagi belum diisi. Anda dapat menginput absensi dan jurnal kelas tugas.';
          icon = Icons.wb_sunny_outlined;
          actionButton = ElevatedButton.icon(
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(
                  builder: (_) => PppScreen(api: widget.api),
                ),
              );
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: const Color(0xFF0F766E),
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(12),
              ),
            ),
            icon: const Icon(Icons.wb_sunny, color: Colors.white, size: 16),
            label: const Text(
              'Buka Absensi PPP',
              style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
            ),
          );
          break;
        case 2:
          title = 'Belum Ada Catatan Siswa';
          desc =
              'Anda belum mencatat Reward (prestasi) maupun Kasus (pelanggaran) siswa.';
          icon = Icons.workspace_premium_outlined;
          actionButton = ElevatedButton.icon(
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(
                  builder: (_) => RekapScreen(api: widget.api, type: 'reward'),
                ),
              );
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: const Color(0xFF0F766E),
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(12),
              ),
            ),
            icon: const Icon(Icons.list_alt, color: Colors.white, size: 16),
            label: const Text(
              'Lihat Rekap Siswa',
              style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
            ),
          );
          break;
      }
    }

    return Center(
      child: SingleChildScrollView(
        padding: const EdgeInsets.all(28),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                color: const Color(0xFF0F766E).withValues(alpha: 0.08),
                shape: BoxShape.circle,
              ),
              child: Icon(icon, size: 48, color: const Color(0xFF0F766E)),
            ),
            const SizedBox(height: 16),
            Text(
              title,
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 16,
                color: Color(0xFF1E293B),
              ),
            ),
            const SizedBox(height: 6),
            Text(
              desc,
              textAlign: TextAlign.center,
              style: const TextStyle(
                fontSize: 13,
                color: Color(0xFF64748B),
                height: 1.4,
              ),
            ),
            if (actionButton != null) ...[
              const SizedBox(height: 20),
              actionButton,
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildCard(Map<String, dynamic> item, int index) {
    if (_isGuruOrStaff) {
      switch (index) {
        case 0:
          return _buildGuruKbmCard(item);
        case 1:
          return _buildGuruPppCard(item);
        case 2:
          return _buildGuruRewardKasusCard(item);
        default:
          return const SizedBox();
      }
    } else {
      // Mode Siswa
      switch (index) {
        case 0:
          return _HistoryCard(
            title: item['absen_status'] ?? 'Absen',
            subtitle: item['absen_tgl'] ?? '-',
            point: null,
            icon: Icons.event_available,
            color: _getAbsenColor(item['absen_status'] ?? ''),
          );
        case 1:
          return _HistoryCard(
            title: item['jk_reward'] ?? 'Reward Prestasi',
            subtitle: item['reward_tgl'] ?? '-',
            point: '+${item['reward_point'] ?? 0}',
            icon: Icons.emoji_events,
            color: AppColors.success,
          );
        case 2:
          return _HistoryCard(
            title: item['jk_pelanggaran'] ?? 'Catatan Ketertiban',
            subtitle: item['pelanggaran_tgl'] ?? '-',
            point: '-${item['pelanggaran_point'] ?? 0}',
            icon: Icons.warning_amber_rounded,
            color: AppColors.error,
          );
        default:
          return const SizedBox();
      }
    }
  }

  // Card Jurnal KBM untuk Guru
  Widget _buildGuruKbmCard(Map<String, dynamic> item) {
    final rombel = item['rombel_nama']?.toString() ?? 'Kelas';
    final mapel = item['nama_mapel']?.toString() ?? 'Mata Pelajaran';
    final tanggal = item['tanggal']?.toString() ?? '-';
    final pertemuan = item['pertemuan_ke']?.toString() ?? '';
    final materi = item['materi']?.toString() ?? '';
    final isJadwalOnly = item['type'] == 'jadwal_kbm';

    final hadir = int.tryParse(item['hadir']?.toString() ?? '0') ?? 0;
    final sakit = int.tryParse(item['sakit']?.toString() ?? '0') ?? 0;
    final izin = int.tryParse(item['izin']?.toString() ?? '0') ?? 0;
    final alpa = int.tryParse(item['alpa']?.toString() ?? '0') ?? 0;

    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: const Color(0xFFE2E8F0)),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.03),
            blurRadius: 8,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      padding: const EdgeInsets.all(14),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                decoration: BoxDecoration(
                  color: const Color(0xFF0F766E).withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Text(
                  rombel,
                  style: const TextStyle(
                    color: Color(0xFF0F766E),
                    fontWeight: FontWeight.bold,
                    fontSize: 11,
                  ),
                ),
              ),
              if (pertemuan.isNotEmpty) ...[
                const SizedBox(width: 6),
                Container(
                  padding:
                      const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                  decoration: BoxDecoration(
                    color: Colors.blue.withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Text(
                    'Pertemuan $pertemuan',
                    style: const TextStyle(
                      color: Colors.blue,
                      fontWeight: FontWeight.bold,
                      fontSize: 11,
                    ),
                  ),
                ),
              ],
              const Spacer(),
              Row(
                children: [
                  const Icon(
                    Icons.calendar_today,
                    size: 11,
                    color: Color(0xFF94A3B8),
                  ),
                  const SizedBox(width: 4),
                  Text(
                    tanggal,
                    style: const TextStyle(
                      fontSize: 11,
                      color: Color(0xFF64748B),
                    ),
                  ),
                ],
              ),
            ],
          ),
          const SizedBox(height: 10),
          Text(
            mapel,
            style: const TextStyle(
              fontSize: 15,
              fontWeight: FontWeight.bold,
              color: Color(0xFF1E293B),
            ),
          ),
          if (materi.isNotEmpty) ...[
            const SizedBox(height: 4),
            Text(
              'Materi: $materi',
              maxLines: 2,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(
                fontSize: 12,
                color: Color(0xFF475569),
              ),
            ),
          ],
          const SizedBox(height: 12),
          if (!isJadwalOnly) ...[
            Row(
              children: [
                _buildStatPill('Hadir', hadir, const Color(0xFF10B981)),
                const SizedBox(width: 6),
                _buildStatPill('Sakit', sakit, const Color(0xFF3B82F6)),
                const SizedBox(width: 6),
                _buildStatPill('Izin', izin, const Color(0xFFF59E0B)),
                const SizedBox(width: 6),
                _buildStatPill('Alpa', alpa, const Color(0xFFEF4444)),
              ],
            ),
          ] else ...[
            Row(
              children: [
                const Icon(
                  Icons.access_time_rounded,
                  size: 13,
                  color: Color(0xFF64748B),
                ),
                const SizedBox(width: 4),
                Text(
                  '${item['hari']} • Jam ke ${item['jam_ke']}',
                  style: const TextStyle(
                    fontSize: 12,
                    color: Color(0xFF64748B),
                  ),
                ),
                const Spacer(),
                InkWell(
                  onTap: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (_) => MapelScreen(api: widget.api),
                      ),
                    );
                  },
                  child: const Row(
                    children: [
                      Text(
                        'Input Absensi',
                        style: TextStyle(
                          color: Color(0xFF0F766E),
                          fontWeight: FontWeight.bold,
                          fontSize: 12,
                        ),
                      ),
                      Icon(
                        Icons.chevron_right_rounded,
                        size: 16,
                        color: Color(0xFF0F766E),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ],
        ],
      ),
    );
  }

  // Card Jurnal PPP untuk Guru
  Widget _buildGuruPppCard(Map<String, dynamic> item) {
    final rombel = item['rombel_nama']?.toString() ?? 'Kelas';
    final tanggal = item['tanggal']?.toString() ?? '-';
    final hari = item['hari']?.toString() ?? '';
    final totalAbsen = int.tryParse(item['total_absen']?.toString() ?? '0') ?? 0;
    final hadirAbsen = int.tryParse(item['hadir_absen']?.toString() ?? '0') ?? 0;
    final mengaji = item['mengaji'] == 1 || item['mengaji'] == '1';
    final senam = item['senam'] == 1 || item['senam'] == '1';
    final sarapan = item['sarapan'] == 1 || item['sarapan'] == '1';
    final ket = item['keterangan']?.toString() ?? '';

    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: const Color(0xFFE2E8F0)),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.03),
            blurRadius: 8,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      padding: const EdgeInsets.all(14),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                decoration: BoxDecoration(
                  color: const Color(0xFF0F766E).withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(
                      Icons.wb_sunny_rounded,
                      size: 12,
                      color: Color(0xFF0F766E),
                    ),
                    const SizedBox(width: 4),
                    Text(
                      rombel,
                      style: const TextStyle(
                        color: Color(0xFF0F766E),
                        fontWeight: FontWeight.bold,
                        fontSize: 11,
                      ),
                    ),
                  ],
                ),
              ),
              const Spacer(),
              Text(
                hari.isNotEmpty ? '$hari, $tanggal' : tanggal,
                style: const TextStyle(
                  fontSize: 11,
                  color: Color(0xFF64748B),
                ),
              ),
            ],
          ),
          const SizedBox(height: 10),
          const Text(
            'Pembiasaan Positif Pagi (PPP)',
            style: TextStyle(
              fontSize: 14.5,
              fontWeight: FontWeight.bold,
              color: Color(0xFF1E293B),
            ),
          ),
          const SizedBox(height: 8),
          Wrap(
            spacing: 6,
            runSpacing: 6,
            children: [
              _buildCheckChip('Asmaul Husna & Mengaji', mengaji, Colors.teal),
              _buildCheckChip('Senam / Olahraga', senam, Colors.orange),
              _buildCheckChip('Sarapan Sehat (MBG)', sarapan, Colors.amber.shade800),
            ],
          ),
          if (ket.isNotEmpty) ...[
            const SizedBox(height: 8),
            Text(
              'Catatan: $ket',
              style: const TextStyle(fontSize: 11.5, color: Color(0xFF475569)),
            ),
          ],
          const SizedBox(height: 10),
          Row(
            children: [
              const Icon(Icons.people_alt_outlined, size: 14, color: Color(0xFF10B981)),
              const SizedBox(width: 4),
              Text(
                totalAbsen > 0
                    ? '$hadirAbsen / $totalAbsen Siswa Hadir'
                    : 'Absensi Tercatat',
                style: const TextStyle(
                  fontSize: 11.5,
                  fontWeight: FontWeight.w600,
                  color: Color(0xFF10B981),
                ),
              ),
              const Spacer(),
              InkWell(
                onTap: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (_) => PppScreen(api: widget.api),
                    ),
                  );
                },
                child: const Row(
                  children: [
                    Text(
                      'Kelola',
                      style: TextStyle(
                        fontSize: 11.5,
                        fontWeight: FontWeight.bold,
                        color: Color(0xFF0F766E),
                      ),
                    ),
                    Icon(
                      Icons.chevron_right_rounded,
                      size: 15,
                      color: Color(0xFF0F766E),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  // Card Reward & Kasus untuk Guru
  Widget _buildGuruRewardKasusCard(Map<String, dynamic> item) {
    final isReward = item['is_reward'] == true;
    final namaSiswa = item['nama_siswa']?.toString() ?? 'Siswa';
    final rombel = item['rombel_nama']?.toString() ?? '';
    final judul = isReward
        ? (item['jk_reward']?.toString() ?? 'Penghargaan')
        : (item['jk_pelanggaran']?.toString() ?? 'Pelanggaran');
    final tanggal = isReward
        ? (item['reward_tgl']?.toString() ?? '-')
        : (item['pelanggaran_tgl']?.toString() ?? '-');
    final poin = isReward
        ? '+${item['reward_point'] ?? 0}'
        : '-${item['pelanggaran_point'] ?? 0}';
    final color = isReward ? const Color(0xFF10B981) : const Color(0xFFEF4444);
    final icon = isReward ? Icons.emoji_events_rounded : Icons.warning_rounded;

    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: const Color(0xFFE2E8F0)),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.03),
            blurRadius: 8,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      padding: const EdgeInsets.all(14),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            padding: const EdgeInsets.all(10),
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(icon, color: color, size: 22),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Expanded(
                      child: Text(
                        namaSiswa,
                        style: const TextStyle(
                          fontSize: 14,
                          fontWeight: FontWeight.bold,
                          color: Color(0xFF1E293B),
                        ),
                      ),
                    ),
                    if (rombel.isNotEmpty)
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 6,
                          vertical: 2,
                        ),
                        decoration: BoxDecoration(
                          color: const Color(0xFFF1F5F9),
                          borderRadius: BorderRadius.circular(6),
                        ),
                        child: Text(
                          rombel,
                          style: const TextStyle(
                            fontSize: 10,
                            fontWeight: FontWeight.bold,
                            color: Color(0xFF64748B),
                          ),
                        ),
                      ),
                  ],
                ),
                const SizedBox(height: 3),
                Text(
                  judul,
                  style: TextStyle(
                    fontSize: 12.5,
                    fontWeight: FontWeight.w600,
                    color: color,
                  ),
                ),
                const SizedBox(height: 6),
                Row(
                  children: [
                    const Icon(
                      Icons.calendar_today,
                      size: 10,
                      color: Color(0xFF94A3B8),
                    ),
                    const SizedBox(width: 4),
                    Text(
                      tanggal,
                      style: const TextStyle(
                        fontSize: 11,
                        color: Color(0xFF94A3B8),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(width: 8),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Text(
              poin,
              style: TextStyle(
                color: color,
                fontWeight: FontWeight.bold,
                fontSize: 14,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildStatPill(String label, int count, Color color) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 3),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(6),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            width: 6,
            height: 6,
            decoration: BoxDecoration(color: color, shape: BoxShape.circle),
          ),
          const SizedBox(width: 4),
          Text(
            '$count $label',
            style: TextStyle(
              fontSize: 10.5,
              fontWeight: FontWeight.bold,
              color: color,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCheckChip(String label, bool active, Color color) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      decoration: BoxDecoration(
        color: active
            ? color.withValues(alpha: 0.12)
            : Colors.grey.withValues(alpha: 0.08),
        borderRadius: BorderRadius.circular(8),
        border: Border.all(
          color: active
              ? color.withValues(alpha: 0.3)
              : Colors.grey.withValues(alpha: 0.2),
        ),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(
            active ? Icons.check_circle_rounded : Icons.radio_button_unchecked,
            size: 11,
            color: active ? color : Colors.grey,
          ),
          const SizedBox(width: 4),
          Text(
            label,
            style: TextStyle(
              fontSize: 10.5,
              fontWeight: active ? FontWeight.bold : FontWeight.normal,
              color: active ? color : Colors.grey.shade600,
            ),
          ),
        ],
      ),
    );
  }

  Color _getAbsenColor(String status) {
    switch (status.toLowerCase()) {
      case 'hadir':
        return AppColors.success;
      case 'sakit':
        return Colors.blue;
      case 'izin':
        return AppColors.warning;
      case 'alpa':
      case 'alfa':
        return AppColors.error;
      default:
        return AppColors.textSub;
    }
  }
}

class _HistoryCard extends StatelessWidget {
  const _HistoryCard({
    required this.title,
    required this.subtitle,
    required this.point,
    required this.icon,
    required this.color,
  });

  final String title;
  final String subtitle;
  final String? point;
  final IconData icon;
  final Color color;

  @override
  Widget build(BuildContext context) {
    return Card(
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(16),
        side: const BorderSide(color: Color(0xFFE2E8F0)),
      ),
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(10),
              decoration: BoxDecoration(
                color: color.withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Icon(icon, color: color, size: 24),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 15,
                    ),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    subtitle,
                    style: const TextStyle(
                      color: AppColors.textSub,
                      fontSize: 12.5,
                    ),
                  ),
                ],
              ),
            ),
            if (point != null)
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                decoration: BoxDecoration(
                  color: color.withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Text(
                  point!,
                  style: TextStyle(
                    color: color,
                    fontWeight: FontWeight.bold,
                    fontSize: 15,
                  ),
                ),
              ),
          ],
        ),
      ),
    );
  }
}
