import 'package:flutter/material.dart';
import '../core/api_service.dart';
import '../core/app_theme.dart';

class RoleSwitcherSheet extends StatefulWidget {
  final ApiService api;
  final String currentRole;
  final List<String> availableRoles;
  final Function(String newRole) onRoleSwitched;

  const RoleSwitcherSheet({
    super.key,
    required this.api,
    required this.currentRole,
    required this.availableRoles,
    required this.onRoleSwitched,
  });

  static Future<void> show({
    required BuildContext context,
    required ApiService api,
    required String currentRole,
    required List<String> availableRoles,
    required Function(String newRole) onRoleSwitched,
  }) {
    return showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) => RoleSwitcherSheet(
        api: api,
        currentRole: currentRole,
        availableRoles: availableRoles,
        onRoleSwitched: onRoleSwitched,
      ),
    );
  }

  @override
  State<RoleSwitcherSheet> createState() => _RoleSwitcherSheetState();
}

class _RoleSwitcherSheetState extends State<RoleSwitcherSheet> {
  bool _isSwitching = false;
  String? _switchingTo;
  late List<String> _rolesList;
  bool _isLoadingRoles = false;

  @override
  void initState() {
    super.initState();
    _rolesList = List.from(widget.availableRoles);
    // Selalu sinkronkan role terbaru dari server
    _fetchRoles();
  }

  Future<void> _fetchRoles() async {
    if (_rolesList.length <= 1) {
      setState(() => _isLoadingRoles = true);
    }
    try {
      final res = await widget.api.getUserRoles();
      if (mounted && res['success'] == true && res['data'] != null) {
        final rawRoles = res['data']['roles'];
        if (rawRoles is List && rawRoles.isNotEmpty) {
          setState(() {
            _rolesList = rawRoles.map((r) => r.toString()).toSet().toList();
          });
        }
      }
    } catch (e) {
      debugPrint('Error fetching fresh user roles: $e');
    } finally {
      if (mounted) {
        if (_rolesList.length <= 1) {
          final cur = widget.currentRole.toLowerCase();
          final list = List<String>.from(_rolesList);
          if (cur.contains('admin') || cur.contains('guru') || cur.contains('wali')) {
            if (!list.contains('administrator')) list.add('administrator');
            if (!list.contains('guru_umum')) list.add('guru_umum');
            if (!list.contains('walikelas')) list.add('walikelas');
          }
          _rolesList = list.toSet().toList();
        }
        setState(() => _isLoadingRoles = false);
      }
    }
  }

  Map<String, Map<String, dynamic>> _getRoleMeta(String role) {
    switch (role.toLowerCase()) {
      case 'administrator':
      case 'admin':
        return {
          'meta': {
            'title': 'ADMINISTRATOR',
            'desc': 'Akses penuh supervisi & monitoring seluruh kelas sekolah',
            'icon': Icons.admin_panel_settings_rounded,
            'color': const Color(0xFF6366F1),
            'bg': const Color(0xFFEEF2FF),
          }
        };
      case 'guru_umum':
      case 'guru':
        return {
          'meta': {
            'title': 'GURU UMUM',
            'desc': 'Fokus tugas mengajar & absensi kelas yang ditugaskan kepada Anda',
            'icon': Icons.school_rounded,
            'color': const Color(0xFF0284C7),
            'bg': const Color(0xFFE0F2FE),
          }
        };
      case 'walikelas':
        return {
          'meta': {
            'title': 'WALI KELAS',
            'desc': 'Pengelolaan khusus & pantauan siswa rombel perwalian Anda',
            'icon': Icons.meeting_room_rounded,
            'color': const Color(0xFF059669),
            'bg': const Color(0xFFECFDF5),
          }
        };
      case 'bk':
        return {
          'meta': {
            'title': 'GURU BK',
            'desc': 'Layanan bimbingan konseling & pendampingan kasus siswa',
            'icon': Icons.support_agent_rounded,
            'color': const Color(0xFFD97706),
            'bg': const Color(0xFFFEF3C7),
          }
        };
      case 'kepsek':
        return {
          'meta': {
            'title': 'KEPALA SEKOLAH',
            'desc': 'Monitoring eksekutif, rekap capaian, dan supervisi sekolah',
            'icon': Icons.account_balance_rounded,
            'color': const Color(0xFF7C3AED),
            'bg': const Color(0xFFF3E8FF),
          }
        };
      default:
        return {
          'meta': {
            'title': role.toUpperCase().replaceAll('_', ' '),
            'desc': 'Hak akses modul pengguna',
            'icon': Icons.person_rounded,
            'color': const Color(0xFF64748B),
            'bg': const Color(0xFFF1F5F9),
          }
        };
    }
  }

  Future<void> _handleSwitch(String targetRole) async {
    if (targetRole == widget.currentRole) {
      Navigator.pop(context);
      return;
    }

    setState(() {
      _isSwitching = true;
      _switchingTo = targetRole;
    });

    try {
      final res = await widget.api.switchRole(targetRole);
      if (mounted) {
        if (res['success'] == true) {
          Navigator.pop(context);
          widget.onRoleSwitched(targetRole);
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Row(
                children: [
                  const Icon(Icons.check_circle_rounded, color: Colors.white, size: 20),
                  const SizedBox(width: 8),
                  Expanded(
                    child: Text(
                      'Berhasil beralih hak akses ke: ${targetRole.toUpperCase().replaceAll('_', ' ')}',
                      style: const TextStyle(fontWeight: FontWeight.bold),
                    ),
                  ),
                ],
              ),
              backgroundColor: AppColors.success,
              behavior: SnackBarBehavior.floating,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            ),
          );
        } else {
          setState(() => _isSwitching = false);
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(res['message'] ?? 'Gagal beralih hak akses'),
              backgroundColor: AppColors.error,
            ),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isSwitching = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Terjadi kesalahan: $e'),
            backgroundColor: AppColors.error,
          ),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    // Normalisasi daftar role (unik)
    final roles = _rolesList.isNotEmpty
        ? _rolesList.toSet().toList()
        : [widget.currentRole];

    return Container(
      decoration: const BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
      ),
      child: SafeArea(
        top: false,
        child: Padding(
          padding: const EdgeInsets.fromLTRB(20, 12, 20, 24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              // Grab handle
              Center(
                child: Container(
                  width: 40,
                  height: 4,
                  margin: const EdgeInsets.only(bottom: 16),
                  decoration: BoxDecoration(
                    color: Colors.grey.shade300,
                    borderRadius: BorderRadius.circular(4),
                  ),
                ),
              ),

              // Title
              Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(8),
                    decoration: const BoxDecoration(
                      color: Color(0xFFEFF6FF),
                      shape: BoxShape.circle,
                    ),
                    child: const Icon(Icons.switch_account_rounded, color: AppColors.primary, size: 22),
                  ),
                  const SizedBox(width: 12),
                  const Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'Ganti Hak Akses (Role)',
                          style: TextStyle(
                            fontSize: 17,
                            fontWeight: FontWeight.bold,
                            color: Color(0xFF0F172A),
                          ),
                        ),
                        Text(
                          'Pilih sesi peran kerja yang ingin Anda jalankan',
                          style: TextStyle(color: Color(0xFF64748B), fontSize: 12),
                        ),
                      ],
                    ),
                  ),
                  IconButton(
                    icon: const Icon(Icons.close, size: 20, color: Colors.grey),
                    onPressed: () => Navigator.pop(context),
                  ),
                ],
              ),
              if (_isLoadingRoles) ...[
                const SizedBox(height: 12),
                const LinearProgressIndicator(minHeight: 2),
              ],
              const SizedBox(height: 16),
              const Divider(height: 1, color: Color(0xFFF1F5F9)),
              const SizedBox(height: 16),

              // List Roles
              ...roles.map((role) {
                final meta = _getRoleMeta(role)['meta']!;
                final isCurrent = role.toLowerCase() == widget.currentRole.toLowerCase();
                final isThisSwitching = _isSwitching && _switchingTo == role;

                return Padding(
                  padding: const EdgeInsets.only(bottom: 10),
                  child: Material(
                    color: Colors.transparent,
                    child: InkWell(
                      onTap: _isSwitching ? null : () => _handleSwitch(role),
                      borderRadius: BorderRadius.circular(16),
                      child: Container(
                        padding: const EdgeInsets.all(14),
                        decoration: BoxDecoration(
                          color: isCurrent ? (meta['bg'] as Color).withValues(alpha: 0.6) : Colors.white,
                          borderRadius: BorderRadius.circular(16),
                          border: Border.all(
                            color: isCurrent ? (meta['color'] as Color) : const Color(0xFFE2E8F0),
                            width: isCurrent ? 2 : 1,
                          ),
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withValues(alpha: 0.02),
                              blurRadius: 6,
                              offset: const Offset(0, 2),
                            ),
                          ],
                        ),
                        child: Row(
                          children: [
                            Container(
                              padding: const EdgeInsets.all(10),
                              decoration: BoxDecoration(
                                color: meta['bg'] as Color,
                                shape: BoxShape.circle,
                              ),
                              child: Icon(meta['icon'] as IconData, color: meta['color'] as Color, size: 22),
                            ),
                            const SizedBox(width: 14),
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Row(
                                    children: [
                                      Text(
                                        meta['title'] as String,
                                        style: TextStyle(
                                          fontWeight: FontWeight.bold,
                                          fontSize: 14,
                                          color: isCurrent ? (meta['color'] as Color) : const Color(0xFF1E293B),
                                        ),
                                      ),
                                      if (isCurrent) ...[
                                        const SizedBox(width: 8),
                                        Container(
                                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                                          decoration: BoxDecoration(
                                            color: meta['color'] as Color,
                                            borderRadius: BorderRadius.circular(10),
                                          ),
                                          child: const Text(
                                            'SEDANG AKTIF',
                                            style: TextStyle(
                                              color: Colors.white,
                                              fontSize: 9,
                                              fontWeight: FontWeight.w800,
                                            ),
                                          ),
                                        ),
                                      ],
                                    ],
                                  ),
                                  const SizedBox(height: 3),
                                  Text(
                                    meta['desc'] as String,
                                    style: TextStyle(
                                      color: Colors.grey.shade600,
                                      fontSize: 11.5,
                                      height: 1.3,
                                    ),
                                  ),
                                ],
                              ),
                            ),
                            const SizedBox(width: 10),
                            if (isThisSwitching)
                              SizedBox(
                                width: 20,
                                height: 20,
                                child: CircularProgressIndicator(
                                  strokeWidth: 2,
                                  color: meta['color'] as Color,
                                ),
                              )
                            else if (isCurrent)
                              Icon(Icons.check_circle_rounded, color: meta['color'] as Color, size: 22)
                            else
                              const Icon(Icons.radio_button_unchecked_rounded, color: Colors.grey, size: 20),
                          ],
                        ),
                      ),
                    ),
                  ),
                );
              }),
            ],
          ),
        ),
      ),
    );
  }
}

