import 'package:flutter/material.dart';
import 'monitoring_ppp_screen.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';
import '../../widgets/role_switcher_sheet.dart';
import 'absensi_ppp_screen.dart';

class PppScreen extends StatefulWidget {
  final ApiService api;
  
  const PppScreen({super.key, required this.api});

  @override
  State<PppScreen> createState() => _PppScreenState();
}

class _PppScreenState extends State<PppScreen> {
  bool _isLoading = true;
  List<dynamic> _jadwalList = [];
  String? _errorMessage;
  String _currentRole = 'guru';
  bool _isAdmin = false;

  @override
  void initState() {
    super.initState();
    _fetchPppJadwal();
  }

  Future<void> _fetchPppJadwal() async {
    try {
      final res = await widget.api.getPppJadwal();
      final data = res['data'] ?? res;
      final rawList = (data['jadwal'] as List<dynamic>?) ?? [];
      final activeRole = widget.api.currentRole ?? data['current_role']?.toString() ?? _currentRole;
      final isAdmin = activeRole.toLowerCase().contains('admin');

      setState(() {
        _jadwalList = rawList;
        _currentRole = activeRole;
        _isAdmin = isAdmin;
        _isLoading = false;
      });
    } catch (e) {
      setState(() {
        _errorMessage = e.toString().replaceFirst('Exception: ', '');
        _isLoading = false;
      });
    }
  }

  String _getHariIni() {
    final now = DateTime.now();
    switch (now.weekday) {
      case 1: return 'Senin';
      case 2: return 'Selasa';
      case 3: return 'Rabu';
      case 4: return 'Kamis';
      case 5: return 'Jumat';
      case 6: return 'Sabtu';
      case 7: return 'Minggu';
      default: return '';
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: const Text('Dashboard PPP'),
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (_errorMessage != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, size: 60, color: AppColors.error),
              const SizedBox(height: 16),
              Text(
                _errorMessage!,
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 16, color: AppColors.textSub),
              ),
              const SizedBox(height: 24),
              ElevatedButton(
                onPressed: () {
                  setState(() {
                    _isLoading = true;
                    _errorMessage = null;
                  });
                  _fetchPppJadwal();
                },
                child: const Text('Coba Lagi'),
              ),
            ],
          ),
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: _fetchPppJadwal,
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            // Top Header based on web design
            Column(
              children: [
                const Text(
                  'Kelola absensi & jurnal Pembiasaan Positif Pagi.',
                  style: TextStyle(
                    color: AppColors.textSub,
                    fontSize: 13,
                  ),
                  textAlign: TextAlign.center,
                ),
                const SizedBox(height: 16),
                Wrap(
                  spacing: 10,
                  runSpacing: 10,
                  alignment: WrapAlignment.center,
                  children: [
                    ElevatedButton.icon(
                      onPressed: () {
                        ScaffoldMessenger.of(context).showSnackBar(
                          const SnackBar(content: Text('Fitur Rekap Ranking akan segera hadir')),
                        );
                      },
                      icon: const Icon(Icons.emoji_events, color: Colors.amber, size: 18),
                      label: const Text(
                        'Rekap Ranking',
                        style: TextStyle(color: Colors.white),
                      ),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: AppColors.primary,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(20),
                        ),
                        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                      ),
                    ),
                    ElevatedButton.icon(
                      onPressed: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: (_) => MonitoringPppScreen(api: widget.api),
                          ),
                        );
                      },
                      icon: const Icon(Icons.monitor_heart, color: Colors.white, size: 18),
                      label: const Text(
                        'Monitoring',
                        style: TextStyle(color: Colors.white),
                      ),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.blueAccent,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(20),
                        ),
                        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                      ),
                    ),
                  ],
                ),
              ],
            ),
            const SizedBox(height: 24),

            // Banner Mode Hak Akses (Role Banner)
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
              decoration: BoxDecoration(
                color: _isAdmin ? const Color(0xFFEEF2FF) : const Color(0xFFF0FDF4),
                borderRadius: BorderRadius.circular(16),
                border: Border.all(
                  color: _isAdmin ? const Color(0xFFC7D2FE) : const Color(0xFFBBF7D0),
                ),
              ),
              child: Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(8),
                    decoration: BoxDecoration(
                      color: _isAdmin ? const Color(0xFFE0E7FF) : const Color(0xFFDCFCE7),
                      shape: BoxShape.circle,
                    ),
                    child: Icon(
                      _isAdmin ? Icons.admin_panel_settings_rounded : Icons.school_rounded,
                      color: _isAdmin ? const Color(0xFF4F46E5) : const Color(0xFF16A34A),
                      size: 20,
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'Sesi: ${_currentRole.toUpperCase().replaceAll('_', ' ')}',
                          style: TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 13,
                            color: _isAdmin ? const Color(0xFF3730A3) : const Color(0xFF166534),
                          ),
                        ),
                        const SizedBox(height: 2),
                        Text(
                          _isAdmin
                              ? 'Supervisi seluruh rombel sekolah'
                              : 'Menampilkan jadwal tugas kelas Anda',
                          style: TextStyle(
                            fontSize: 11,
                            color: _isAdmin ? const Color(0xFF4338CA) : const Color(0xFF15803D),
                          ),
                        ),
                      ],
                    ),
                  ),
                  TextButton.icon(
                    onPressed: () {
                      RoleSwitcherSheet.show(
                        context: context,
                        api: widget.api,
                        currentRole: _currentRole,
                        availableRoles: widget.api.roles.isNotEmpty
                            ? widget.api.roles
                            : [_currentRole, 'administrator', 'guru_umum', 'walikelas'],
                        onRoleSwitched: (newRole) {
                          setState(() {
                            _isLoading = true;
                          });
                          _fetchPppJadwal();
                        },
                      );
                    },
                    icon: const Icon(Icons.swap_horiz, size: 16),
                    label: const Text('Ganti', style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold)),
                    style: TextButton.styleFrom(
                      visualDensity: VisualDensity.compact,
                      foregroundColor: _isAdmin ? const Color(0xFF4F46E5) : const Color(0xFF16A34A),
                    ),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 24),
            Row(
              children: [
                const Icon(Icons.event_available, color: Colors.blue),
                const SizedBox(width: 8),
                Text(
                  _isAdmin
                      ? 'Jadwal PPP Seluruh Kelas'
                      : (_currentRole.toLowerCase() == 'walikelas'
                          ? 'Jadwal PPP Kelas Binaan'
                          : 'Jadwal PPP Anda'),
                  style: Theme.of(context).textTheme.titleLarge?.copyWith(
                    fontWeight: FontWeight.bold,
                    color: AppColors.textMain,
                  ),
                ),
                const Spacer(),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                  decoration: BoxDecoration(
                    color: Colors.blue.withValues(alpha: 0.08),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Text(
                    '${_jadwalList.length} Jadwal',
                    style: const TextStyle(
                      fontSize: 12,
                      fontWeight: FontWeight.bold,
                      color: AppColors.primary,
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            if (_jadwalList.isEmpty)
              Container(
                padding: const EdgeInsets.all(32),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(16),
                ),
                child: const Column(
                  children: [
                    Icon(Icons.event_busy, size: 48, color: Colors.grey),
                    SizedBox(height: 16),
                    Text(
                      'Tidak ada jadwal PPP yang ditugaskan kepada Anda.',
                      textAlign: TextAlign.center,
                      style: TextStyle(color: AppColors.textSub),
                    ),
                  ],
                ),
              )
            else
              ..._jadwalList.map((jadwal) => _buildPppCard(jadwal)),
            const SizedBox(height: 40),
          ],
        ),
      ),
    );
  }

  Widget _buildPppCard(dynamic jadwal) {
    final rombelNama = jadwal['rombel_nama'] ?? 'Unknown';
    final namaMapel = jadwal['nama_mapel'] ?? 'PPP';
    final hari = jadwal['hari'] ?? '';
    
    final isHariIni = hari.toString().toLowerCase() == _getHariIni().toLowerCase();

    return Padding(
      padding: const EdgeInsets.only(bottom: 16),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: () {
            Navigator.push(
              context,
              MaterialPageRoute(
                builder: (context) => AbsensiPppScreen(
                  api: widget.api,
                  jadwalId: jadwal['id'].toString(),
                  rombelNama: rombelNama,
                  hari: hari,
                ),
              ),
            );
          },
          borderRadius: BorderRadius.circular(16),
          child: Container(
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
              border: Border.all(color: Colors.grey.withValues(alpha: 0.1)),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.02),
                  blurRadius: 10,
                  offset: const Offset(0, 4),
                ),
              ],
            ),
            child: Padding(
              padding: const EdgeInsets.all(20.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.all(12),
                        decoration: BoxDecoration(
                          color: const Color(0xFFEEF2FF),
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: const Icon(Icons.people, color: Color(0xFF6366F1), size: 24),
                      ),
                      const SizedBox(width: 16),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              'Kelas $rombelNama',
                              style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.bold,
                                color: AppColors.textMain,
                              ),
                            ),
                            const SizedBox(height: 4),
                            Row(
                              children: [
                                const Icon(Icons.menu_book, size: 14, color: AppColors.textSub),
                                const SizedBox(width: 4),
                                Expanded(
                                  child: Text(
                                    namaMapel,
                                    style: const TextStyle(
                                      fontSize: 13,
                                      color: AppColors.textSub,
                                    ),
                                    maxLines: 2,
                                    overflow: TextOverflow.ellipsis,
                                  ),
                                ),
                              ],
                            ),
                            if (_isAdmin && (jadwal['nama_guru']?.toString().isNotEmpty == true)) ...[
                              const SizedBox(height: 4),
                              Row(
                                children: [
                                  const Icon(Icons.person_outline, size: 14, color: Color(0xFF6366F1)),
                                  const SizedBox(width: 4),
                                  Expanded(
                                    child: Text(
                                      jadwal['nama_guru'].toString(),
                                      style: const TextStyle(
                                        fontSize: 12,
                                        fontWeight: FontWeight.w600,
                                        color: Color(0xFF4F46E5),
                                      ),
                                      maxLines: 1,
                                      overflow: TextOverflow.ellipsis,
                                    ),
                                  ),
                                ],
                              ),
                            ],
                          ],
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                        decoration: BoxDecoration(
                          color: Colors.grey.shade400,
                          borderRadius: BorderRadius.circular(20),
                        ),
                        child: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            const Icon(Icons.access_time, size: 12, color: Colors.white),
                            const SizedBox(width: 4),
                            Text(
                              hari,
                              style: const TextStyle(
                                color: Colors.white,
                                fontSize: 11,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),
                  const Divider(height: 1),
                  const SizedBox(height: 16),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        isHariIni ? 'Buka Absensi' : 'Terkunci (Bukan Hari Ini)',
                        style: TextStyle(
                          fontSize: 13,
                          fontWeight: FontWeight.bold,
                          color: isHariIni ? AppColors.primary : Colors.grey.shade500,
                        ),
                      ),
                      Icon(
                        isHariIni ? Icons.arrow_forward_ios : Icons.lock,
                        size: 16,
                        color: isHariIni ? AppColors.primary : Colors.grey.shade500,
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }
}
