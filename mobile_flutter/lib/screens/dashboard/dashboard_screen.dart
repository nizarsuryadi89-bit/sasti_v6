import 'dart:async';
import 'package:flutter/material.dart';
import 'package:cached_network_image/cached_network_image.dart';
import '../../core/app_theme.dart';
import '../../core/api_service.dart';
import '../mapel/mapel_screen.dart';
import '../kuis/kuis_mapel_screen.dart';
import '../kuis/kuis_list_screen.dart';
import '../ppp/ppp_screen.dart';
import '../wali_kelas/wali_kelas_screen.dart';
import '../materi/materi_siswa_screen.dart';
import '../nilai/nilai_mapel_screen.dart';
import '../nilai/nilai_siswa_screen.dart';
import '../ppp/ppp_siswa_screen.dart';
import '../materi/materi_mapel_screen.dart';
import '../rekap/rekap_screen.dart';
import '../rekap/siswa_poin_screen.dart';
import '../kokurikuler/kokurikuler_screen.dart';
import '../ekskul/absen_ekskul_screen.dart';
import '../ekskul/daftar_ekskul_screen.dart';
import '../ekskul/riwayat_ekskul_screen.dart';
import '../izin/riwayat_izin_screen.dart';
import '../piket/piket_screen.dart';
import '../piket/jadwal_piket_screen.dart';
import '../jadwal/jadwal_pelajaran_screen.dart';
import '../profile/edit_profile_screen.dart';
import '../jurnal/jurnal_7kahi_screen.dart';
import '../berita/berita_screen.dart';
import '../berita/berita_detail_screen.dart';
import '../../widgets/role_switcher_sheet.dart';
import 'dart:io';
import 'package:qr_flutter/qr_flutter.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:nfc_manager/nfc_manager.dart';
import 'package:nfc_manager/src/nfc_manager_android/nfc_manager.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key, required this.user, required this.api});

  final Map<String, dynamic> user;
  final ApiService api;

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  static bool _hasShownDailyAlert = false;
  bool _loading = true;
  String? _error;
  Map<String, dynamic>? _data;
  final TextEditingController _searchController = TextEditingController();
  Timer? _debounce;
  List<dynamic> _searchResults = [];
  bool _isSearching = false;
  Map<String, dynamic>? _masterData;
  List<dynamic> _beritaTerbaru = [];
  bool _loadingBerita = false;

  @override
  void initState() {
    super.initState();
    _loadDashboard();
    _loadMasterData();
    _loadBeritaTerbaru();
  }

  Future<void> _loadBeritaTerbaru() async {
    setState(() => _loadingBerita = true);
    try {
      final list = await widget.api.getBerita(limit: 6);
      if (mounted) {
        setState(() {
          _beritaTerbaru = list;
          _loadingBerita = false;
        });
      }
    } catch (e) {
      debugPrint('Error loading berita terbaru: $e');
      if (mounted) setState(() => _loadingBerita = false);
    }
  }

  Future<void> _loadMasterData() async {
    try {
      final res = await widget.api.getMasterInputData();
      if (mounted) {
        setState(() {
          _masterData = res;
        });
      }
    } catch (e) {
      debugPrint('Error loading master data: $e');
    }
  }

  @override
  void dispose() {
    _searchController.dispose();
    _debounce?.cancel();
    super.dispose();
  }

  void _scanNFC() async {
    try {
      bool isAvailable = await NfcManager.instance.isAvailable();
      if (!isAvailable) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text(
                'NFC tidak tersedia di perangkat ini atau belum diaktifkan.',
              ),
            ),
          );
        }
        return;
      }

      if (mounted) {
        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (context) => AlertDialog(
            title: const Text('Scan NFC'),
            content: const Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                Icon(Icons.nfc, size: 64, color: AppColors.primary),
                SizedBox(height: 16),
                Text(
                  'Silakan tap e-KTP atau ID Card pada punggung HP Anda.',
                  textAlign: TextAlign.center,
                ),
                SizedBox(height: 16),
                CircularProgressIndicator(),
              ],
            ),
            actions: [
              TextButton(
                onPressed: () {
                  NfcManager.instance.stopSession();
                  Navigator.pop(context);
                },
                child: const Text('Batal'),
              ),
            ],
          ),
        );
      }

      final onDiscovered = (NfcTag tag) async {
        // Stop session after reading
        NfcManager.instance.stopSession();

        // Coba ekstrak UID dari Ndef, NfcA, MifareClassic, dll
        String uidStr = 'N/A';
        // Abaikan warning analyzer karena kita butuh data raw map
        // ignore: invalid_use_of_protected_member
        final tagData = tag.data as Map<String, dynamic>;
        final nfca = tagData['nfca'];
        if (nfca != null && nfca['identifier'] != null) {
          final identifier = nfca['identifier'] as List<int>;
          uidStr = identifier
              .map((e) => e.toRadixString(16).padLeft(2, '0').toUpperCase())
              .join(':');
        } else if (tagData['isodep'] != null &&
            tagData['isodep']['identifier'] != null) {
          final identifier = tagData['isodep']['identifier'] as List<int>;
          uidStr = identifier
              .map((e) => e.toRadixString(16).padLeft(2, '0').toUpperCase())
              .join(':');
        } else if (tagData['mifareclassic'] != null &&
            tagData['mifareclassic']['identifier'] != null) {
          final identifier =
              tagData['mifareclassic']['identifier'] as List<int>;
          uidStr = identifier
              .map((e) => e.toRadixString(16).padLeft(2, '0').toUpperCase())
              .join(':');
        } else {
          // Coba ambil dari identifier general
          dynamic idMap;
          for (var element in tagData.values) {
            if (element is Map && element.containsKey('identifier')) {
              idMap = element;
              break;
            }
          }
          if (idMap != null && idMap['identifier'] != null) {
            final identifier = idMap['identifier'] as List<int>;
            uidStr = identifier
                .map((e) => e.toRadixString(16).padLeft(2, '0').toUpperCase())
                .join(':');
          }
        }

        if (mounted) {
          Navigator.pop(context); // Tutup dialog scan

          // Tampilkan loading dialog
          showDialog(
            context: context,
            barrierDismissible: false,
            builder: (context) =>
                const Center(child: CircularProgressIndicator()),
          );

          try {
            final response = await widget.api.getUserByNfc(uidStr);
            if (mounted) {
              Navigator.pop(context); // Tutup loading
              final userData = response['data'] ?? response;

              showDialog(
                context: context,
                builder: (context) => AlertDialog(
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(16),
                  ),
                  title: const Row(
                    children: [
                      Icon(Icons.check_circle, color: Colors.green),
                      SizedBox(width: 8),
                      Text('Data E-KTP Ditemukan'),
                    ],
                  ),
                  content: Column(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      if (userData['image'] != null || userData['foto'] != null)
                        CircleAvatar(
                          radius: 40,
                          backgroundImage: CachedNetworkImageProvider(
                            '${widget.api.baseUrl}/assets/${userData['role'] == 'siswa' ? 'foto_siswa' : 'foto_guru'}/${userData['image'] ?? userData['foto']}',
                          ),
                        )
                      else
                        const CircleAvatar(
                          radius: 40,
                          child: Icon(Icons.person, size: 40),
                        ),
                      const SizedBox(height: 16),
                      Text(
                        userData['nama'] ??
                            userData['nama_guru'] ??
                            'Nama Tidak Diketahui',
                        style: const TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 18,
                        ),
                        textAlign: TextAlign.center,
                      ),
                      const SizedBox(height: 8),
                      Text(
                        '${userData['role'] == 'siswa' ? 'NISN' : 'NIP'}: ${userData['nim'] ?? userData['nip'] ?? '-'}',
                        style: TextStyle(color: Colors.grey.shade700),
                      ),
                      if (userData['nama_rombel'] != null)
                        Text(
                          'Kelas: ${userData['nama_rombel']}',
                          style: TextStyle(color: Colors.grey.shade700),
                        ),
                      const SizedBox(height: 16),
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 12,
                          vertical: 6,
                        ),
                        decoration: BoxDecoration(
                          color: Colors.blue.shade50,
                          borderRadius: BorderRadius.circular(20),
                        ),
                        child: Text(
                          'Role: ${(userData['role'] ?? 'Unknown').toString().toUpperCase()}',
                          style: TextStyle(
                            color: Colors.blue.shade700,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ],
                  ),
                  actions: [
                    TextButton(
                      onPressed: () => Navigator.pop(context),
                      child: const Text('Tutup'),
                    ),
                  ],
                ),
              );
            }
          } catch (e) {
            if (mounted) {
              Navigator.pop(context); // Tutup loading
              showDialog(
                context: context,
                builder: (context) => AlertDialog(
                  title: const Row(
                    children: [
                      Icon(Icons.warning_amber_rounded, color: Colors.orange),
                      SizedBox(width: 8),
                      Text('Belum Terdaftar'),
                    ],
                  ),
                  content: Text(
                    'E-KTP dengan UID $uidStr belum terdaftar di sistem SASTI.\n\nSilakan daftarkan E-KTP ini melalui menu Admin.',
                  ),
                  actions: [
                    TextButton(
                      onPressed: () => Navigator.pop(context),
                      child: const Text('Tutup'),
                    ),
                  ],
                ),
              );
            }
          }
        }
      };

      NfcManager.instance
          .startSession(
            pollingOptions: {
              NfcPollingOption.iso14443,
              NfcPollingOption.iso15693,
              NfcPollingOption.iso18092,
            },
            onDiscovered: onDiscovered,
          )
          .catchError((e) {
            if (mounted) {
              Navigator.pop(context); // Tutup dialog scan
              ScaffoldMessenger.of(
                context,
              ).showSnackBar(SnackBar(content: Text('Error: $e')));
            }
          });
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(
          context,
        ).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _onSearchChanged(String query) {
    if (_debounce?.isActive ?? false) _debounce!.cancel();
    if (query.isEmpty) {
      setState(() {
        _searchResults = [];
        _isSearching = false;
      });
      return;
    }

    setState(() {
      _isSearching = true;
    });

    _debounce = Timer(const Duration(milliseconds: 500), () async {
      try {
        final results = await widget.api.searchSiswa(query);
        if (mounted) {
          setState(() {
            _searchResults = results;
            _isSearching = false;
          });
        }
      } catch (e) {
        if (mounted) {
          setState(() {
            _isSearching = false;
          });
          ScaffoldMessenger.of(
            context,
          ).showSnackBar(SnackBar(content: Text('Gagal mencari: $e')));
        }
      }
    });
  }

  Future<void> _loadDashboard() async {
    setState(() {
      _loading = true;
      _error = null;
    });

    try {
      final data = await widget.api.getDashboard();
      if (!mounted) return;
      setState(() {
        _data = data;
        _loading = false;
      });
      _checkAndShowAlerts(data['summary'] ?? {});
      _loadBeritaTerbaru();
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString().replaceFirst('Exception: ', '');
        _loading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (_error != null) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Padding(
              padding: const EdgeInsets.all(16.0),
              child: Text(
                _error!,
                style: const TextStyle(color: AppColors.error),
                textAlign: TextAlign.center,
              ),
            ),
            const SizedBox(height: 12),
            ElevatedButton(
              onPressed: _loadDashboard,
              child: const Text('Coba Lagi'),
            ),
          ],
        ),
      );
    }

    final summary = _data?['summary'] as Map<String, dynamic>? ?? {};
    final level = widget.user['level']?.toString().toLowerCase() ?? '';

    return Stack(
      children: [
        RefreshIndicator(
          onRefresh: _loadDashboard,
          child:
              (level == 'guru' ||
                  level == 'admin' ||
                  level == 'administrator' ||
                  level == 'kepsek')
              ? _buildGuruDashboard(summary)
              : _buildSiswaDashboard(summary),
        ),
        if (false)
          Positioned(
            bottom: 16,
            right: 16,
            child: FloatingActionButton.extended(
              onPressed: _scanNFC,
              icon: const Icon(Icons.nfc),
              label: const Text('Scan NFC'),
              backgroundColor: AppColors.primary,
              foregroundColor: Colors.white,
            ),
          ),
      ],
    );
  }

  // =========================================================================
  // ========================== DASHBOARD GURU ===============================
  // =========================================================================

  Widget _buildGuruDashboard(Map<String, dynamic> summary) {
    return SingleChildScrollView(
      physics: const AlwaysScrollableScrollPhysics(),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          _buildGuruHeader(summary),
          Transform.translate(
            offset: const Offset(0, -28),
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  _buildQuickSearch(),
                  const SizedBox(height: 12),
                  _buildPPPStats(summary),
                  const SizedBox(height: 16),
                  _buildLayananGuruGrid(),
                  const SizedBox(height: 20),
                  _buildBeritaTerbaru(),
                  const SizedBox(height: 20),
                  _buildKehadiranHariIni(summary),
                  const SizedBox(height: 20),
                  _buildDemografiSiswa(summary),
                  const SizedBox(height: 40),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  void _checkAndShowAlerts(Map<String, dynamic> summary) {
    if (_hasShownDailyAlert) return;

    final level = widget.user['level']?.toString().toLowerCase() ?? '';
    if (!(level == 'guru' ||
        level == 'admin' ||
        level == 'administrator' ||
        level == 'kepsek'))
      return;

    final hasPpp = summary['has_ppp_today'] == true;
    final hasPiket = summary['has_piket_today'] == true;
    final jadwalHariIni = summary['jadwal_hari_ini'] as List<dynamic>? ?? [];
    final guruUltah = (summary['guru_ultah'] as List<dynamic>?) ?? [];
    final siswaUltah = (summary['siswa_ultah'] as List<dynamic>?) ?? [];
    final hasUltah = guruUltah.isNotEmpty || siswaUltah.isNotEmpty;

    if (!hasPpp && !hasPiket && jadwalHariIni.isEmpty && !hasUltah) return;

    _hasShownDailyAlert = true;

    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (mounted) {
        showDialog(
          context: context,
          barrierDismissible: true,
          builder: (dialogContext) => _buildAlertModal(dialogContext, summary),
        );
      }
    });
  }

  Widget _buildAlertModal(
    BuildContext dialogContext,
    Map<String, dynamic> summary,
  ) {
    final hasPpp = summary['has_ppp_today'] == true;
    final hasPiket = summary['has_piket_today'] == true;
    final jadwalHariIni = summary['jadwal_hari_ini'] as List<dynamic>? ?? [];
    final guruUltah = (summary['guru_ultah'] as List<dynamic>?) ?? [];
    final siswaUltah = (summary['siswa_ultah'] as List<dynamic>?) ?? [];
    final hasUltah = guruUltah.isNotEmpty || siswaUltah.isNotEmpty;

    List<Widget> content = [];

    // Notifikasi Ulang Tahun Hari Ini
    if (hasUltah) {
      List<Widget> ultahList = [];
      for (var g in guruUltah) {
        ultahList.add(
          Padding(
            padding: const EdgeInsets.only(bottom: 4),
            child: Row(
              children: [
                const Icon(Icons.school, size: 14, color: Color(0xFFBE185D)),
                const SizedBox(width: 6),
                Expanded(
                  child: Text(
                    '${g['nama']} (Guru)',
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 12.5,
                      color: Color(0xFF1E293B),
                    ),
                  ),
                ),
              ],
            ),
          ),
        );
      }

      for (var s in siswaUltah) {
        final isMy = s['is_my_class'] == true;
        ultahList.add(
          Padding(
            padding: const EdgeInsets.only(bottom: 4),
            child: Row(
              children: [
                Icon(
                  isMy ? Icons.stars_rounded : Icons.person_outline,
                  size: 14,
                  color: isMy ? Colors.amber.shade800 : const Color(0xFFEC4899),
                ),
                const SizedBox(width: 6),
                Expanded(
                  child: Text(
                    '${s['nama']} (${s['rombel_nama'] ?? '-'}${isMy ? ' • Kelas Anda' : ''})',
                    style: TextStyle(
                      fontWeight: isMy ? FontWeight.bold : FontWeight.normal,
                      fontSize: 12,
                      color: isMy ? const Color(0xFFBE185D) : const Color(0xFF334155),
                    ),
                  ),
                ),
              ],
            ),
          ),
        );
      }

      content.add(
        Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: const BoxDecoration(
                color: Color(0xFFFCE7F3),
                shape: BoxShape.circle,
              ),
              child: const Icon(Icons.cake_rounded, color: Color(0xFFBE185D), size: 28),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const SizedBox(height: 2),
                  const Text(
                    'Ulang Tahun Hari Ini',
                    style: TextStyle(
                      fontWeight: FontWeight.bold,
                      color: Color(0xFFBE185D),
                      fontSize: 15,
                    ),
                  ),
                  const SizedBox(height: 6),
                  ...ultahList,
                ],
              ),
            ),
          ],
        ),
      );
    }

    if (hasPpp) {
      if (content.isNotEmpty) {
        content.add(
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 8),
            child: Divider(),
          ),
        );
      }
      content.add(
        _buildModalItem(
          title: 'Jadwal PPP',
          message:
              'Jangan lupa mengisi jurnal Pembiasaan Positif Pagi hari ini.',
          icon: Icons.wb_sunny_outlined,
          color: Colors.orange,
        ),
      );
    }

    if (hasPiket) {
      if (content.isNotEmpty) {
        content.add(
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 8),
            child: Divider(),
          ),
        );
      }
      content.add(
        _buildModalItem(
          title: 'Jadwal Piket',
          message:
              'Anda memiliki tugas Piket hari ini. Pantau absensi & ketertiban siswa.',
          icon: Icons.security,
          color: Colors.redAccent,
        ),
      );
    }

    if (jadwalHariIni.isNotEmpty) {
      if (content.isNotEmpty) {
        content.add(
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 8),
            child: Divider(),
          ),
        );
      }

      List<Widget> jadwalWidgets = jadwalHariIni.map((j) {
        return Padding(
          padding: const EdgeInsets.only(bottom: 6),
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Icon(Icons.schedule, size: 16, color: AppColors.primary),
              const SizedBox(width: 8),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      '${j['kelas']} - ${j['mapel']}',
                      style: const TextStyle(
                        fontWeight: FontWeight.bold,
                        fontSize: 13,
                      ),
                    ),
                    Text(
                      j['waktu'].toString(),
                      style: TextStyle(color: Colors.grey[600], fontSize: 12),
                    ),
                  ],
                ),
              ),
            ],
          ),
        );
      }).toList();

      content.add(
        Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    color: AppColors.primary.withOpacity(0.1),
                    shape: BoxShape.circle,
                  ),
                  child: Icon(Icons.class_outlined, color: AppColors.primary),
                ),
                const SizedBox(width: 12),
                const Text(
                  'Jadwal Mengajar',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
              ],
            ),
            const SizedBox(height: 12),
            ...jadwalWidgets,
          ],
        ),
      );
    }

    return AlertDialog(
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
      title: const Row(
        children: [
          Icon(Icons.notifications_active, color: AppColors.primary),
          SizedBox(width: 8),
          Expanded(
            child: Text(
              'Pengingat Hari Ini',
              style: TextStyle(fontWeight: FontWeight.bold, fontSize: 18),
            ),
          ),
        ],
      ),
      content: ConstrainedBox(
        constraints: BoxConstraints(
          maxHeight: MediaQuery.of(dialogContext).size.height * 0.65,
        ),
        child: SingleChildScrollView(
          child: Column(mainAxisSize: MainAxisSize.min, children: content),
        ),
      ),
      actions: [
        TextButton(
          onPressed: () => Navigator.pop(dialogContext),
          child: const Text(
            'Baik, Mengerti',
            style: TextStyle(
              fontWeight: FontWeight.bold,
              color: AppColors.primary,
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildModalItem({
    required String title,
    required String message,
    required IconData icon,
    required Color color,
  }) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Container(
          padding: const EdgeInsets.all(12),
          decoration: BoxDecoration(
            color: color.withOpacity(0.1),
            shape: BoxShape.circle,
          ),
          child: Icon(icon, color: color, size: 28),
        ),
        const SizedBox(width: 16),
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const SizedBox(height: 2),
              Text(
                title,
                style: TextStyle(
                  fontWeight: FontWeight.bold,
                  color: color,
                  fontSize: 15,
                ),
              ),
              const SizedBox(height: 4),
              Text(
                message,
                style: const TextStyle(fontSize: 13, color: Colors.black87),
              ),
            ],
          ),
        ),
      ],
    );
  }

  Widget _buildGuruHeader(Map<String, dynamic> summary) {
    final nama = (widget.user['nama']?.toString().trim().isNotEmpty == true)
        ? widget.user['nama'].toString()
        : (widget.user['username']?.toString() ?? 'Bapak/Ibu Guru');
    final informasiGuru = (summary['informasi_guru']?.toString().isNotEmpty == true)
        ? summary['informasi_guru'].toString()
        : (summary['jabatan']?.toString() ?? 'Guru SMAN 4 Tasikmalaya');

    final currentRole = summary['current_role']?.toString() ??
        widget.api.currentRole ??
        widget.user['current_role']?.toString() ??
        widget.user['level']?.toString() ??
        'guru';

    final List<String> availableRoles = [];
    if (summary['roles'] is List && (summary['roles'] as List).isNotEmpty) {
      availableRoles.addAll((summary['roles'] as List).map((r) => r.toString()));
    } else if (widget.api.roles.isNotEmpty) {
      availableRoles.addAll(widget.api.roles);
    } else if (widget.user['roles'] is List && (widget.user['roles'] as List).isNotEmpty) {
      availableRoles.addAll((widget.user['roles'] as List).map((r) => r.toString()));
    }

    // Resolusi cerdas jika role belum dikirim dari server
    final userLevel = widget.user['level']?.toString().toLowerCase() ?? '';
    if (availableRoles.length <= 1) {
      if (userLevel == 'administrator' || userLevel == 'admin') {
        if (!availableRoles.contains('administrator')) availableRoles.add('administrator');
        if (!availableRoles.contains('guru_umum')) availableRoles.add('guru_umum');
      } else if (userLevel == 'guru') {
        if (!availableRoles.contains('guru_umum')) availableRoles.add('guru_umum');
      }

      if (summary['is_walikelas'] == true ||
          (summary['walikelas_rombel'] != null && summary['walikelas_rombel'].toString().isNotEmpty) ||
          widget.user['is_walikelas'] == true) {
        if (!availableRoles.contains('walikelas')) availableRoles.add('walikelas');
      }

      if (summary['is_bk'] == true || widget.user['is_bk'] == true) {
        if (!availableRoles.contains('bk')) availableRoles.add('bk');
      }
    }

    if (!availableRoles.contains(currentRole)) {
      availableRoles.add(currentRole);
    }

    final isWalikelas = summary['is_walikelas'] == true ||
        currentRole == 'walikelas' ||
        widget.user['is_walikelas'] == true;

    final hasFoto = widget.user['foto'] != null &&
        widget.user['foto'].toString().trim().isNotEmpty &&
        widget.user['foto'].toString().trim() != 'default.jpg';
    final fotoUrl = hasFoto
        ? (widget.user['foto'].toString().startsWith('http')
            ? widget.user['foto'].toString()
            : '${widget.api.baseUrl}/assets/foto_guru/${widget.user['foto']}')
        : 'https://ui-avatars.com/api/?name=${Uri.encodeComponent(nama)}&background=6366f1&color=fff&size=256';

    return Container(
      padding: EdgeInsets.only(
        top: MediaQuery.of(context).padding.top + 20,
        left: 20,
        right: 20,
        bottom: 50,
      ),
      decoration: const BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topCenter,
          end: Alignment.bottomCenter,
          colors: [
            Color(0xFF0F766E), // Biru Tosca Utama (Konsisten dengan Dashboard PPP)
            Color(0xFF115E59), // Biru Tosca Gelap
            Color(0xFF134E4A), // Biru Tosca Pekat
          ],
        ),
        borderRadius: BorderRadius.only(
          bottomLeft: Radius.circular(28),
          bottomRight: Radius.circular(28),
        ),
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          // Avatar dengan Status Online
          Stack(
            clipBehavior: Clip.none,
            children: [
              Container(
                width: 88,
                height: 88,
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  border: Border.all(color: Colors.white, width: 3.5),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withOpacity(0.2),
                      blurRadius: 10,
                      offset: const Offset(0, 4),
                    ),
                  ],
                ),
                child: ClipOval(
                  child: CachedNetworkImage(
                    imageUrl: fotoUrl,
                    fit: BoxFit.cover,
                    placeholder: (context, url) => Container(
                      color: Colors.white.withOpacity(0.1),
                      child: const Center(
                        child: SizedBox(
                          width: 24,
                          height: 24,
                          child: CircularProgressIndicator(
                            strokeWidth: 2,
                            color: Colors.white,
                          ),
                        ),
                      ),
                    ),
                    errorWidget: (context, url, error) => Container(
                      color: const Color(0xFF0F766E),
                      child: const Icon(Icons.person, color: Colors.white, size: 44),
                    ),
                  ),
                ),
              ),
              Positioned(
                bottom: 4,
                right: 4,
                child: Container(
                  width: 15,
                  height: 15,
                  decoration: BoxDecoration(
                    color: const Color(0xFF22C55E),
                    shape: BoxShape.circle,
                    border: Border.all(color: Colors.white, width: 2.5),
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 14),

          // Nama Lengkap
          Text(
            nama,
            style: const TextStyle(
              color: Colors.white,
              fontSize: 19,
              fontWeight: FontWeight.w800,
              letterSpacing: -0.2,
            ),
            textAlign: TextAlign.center,
          ),
          const SizedBox(height: 4),

          // Subtitle Guru
          Text(
            informasiGuru,
            style: TextStyle(
              color: Colors.white.withOpacity(0.75),
              fontSize: 12.5,
              fontWeight: FontWeight.w400,
            ),
            textAlign: TextAlign.center,
            maxLines: 2,
            overflow: TextOverflow.ellipsis,
          ),
          const SizedBox(height: 12),

          // Role Badges
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              InkWell(
                onTap: () {
                  RoleSwitcherSheet.show(
                    context: context,
                    api: widget.api,
                    currentRole: currentRole,
                    availableRoles: availableRoles,
                    onRoleSwitched: (newRole) {
                      setState(() {
                        widget.user['current_role'] = newRole;
                        if (_data != null && _data!['summary'] is Map) {
                          (_data!['summary'] as Map<String, dynamic>)['current_role'] = newRole;
                        }
                      });
                      _loadDashboard();
                    },
                  );
                },
                borderRadius: BorderRadius.circular(20),
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 5),
                  decoration: BoxDecoration(
                    color: Colors.white.withOpacity(0.18),
                    borderRadius: BorderRadius.circular(20),
                    border: Border.all(color: Colors.white.withOpacity(0.35)),
                  ),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      const Icon(Icons.shield_outlined, size: 13, color: Colors.white),
                      const SizedBox(width: 5),
                      Text(
                        currentRole.toUpperCase().replaceAll('_', ' '),
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 11.5,
                          fontWeight: FontWeight.w700,
                        ),
                      ),
                      if (availableRoles.length > 1) ...[
                        const SizedBox(width: 4),
                        const Icon(Icons.arrow_drop_down_rounded, size: 16, color: Colors.white70),
                      ],
                    ],
                  ),
                ),
              ),
              if (isWalikelas) ...[
                const SizedBox(width: 8),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 5),
                  decoration: BoxDecoration(
                    color: const Color(0xFF22C55E).withOpacity(0.25),
                    borderRadius: BorderRadius.circular(20),
                    border: Border.all(color: const Color(0xFF22C55E).withOpacity(0.5)),
                  ),
                  child: const Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Icon(Icons.phone_android, size: 13, color: Colors.white),
                      SizedBox(width: 5),
                      Text(
                        'Wali Kelas',
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 11.5,
                          fontWeight: FontWeight.w700,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ],
          ),
        ],
      ),
    );
  }



  Widget _buildQuickSearch() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(18),
        border: const Border(
          left: BorderSide(color: Color(0xFFEF4444), width: 4.5),
        ),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.04),
            blurRadius: 10,
            offset: const Offset(0, 3),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                width: 38,
                height: 38,
                decoration: BoxDecoration(
                  color: const Color(0xFFEF4444).withOpacity(0.1),
                  shape: BoxShape.circle,
                ),
                child: const Icon(
                  Icons.search,
                  color: Color(0xFFEF4444),
                  size: 20,
                ),
              ),
              const SizedBox(width: 10),
              const Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Pencarian Cepat Siswa',
                      style: TextStyle(
                        fontWeight: FontWeight.bold,
                        fontSize: 14.5,
                        color: Color(0xFF1E293B),
                      ),
                    ),
                    Text(
                      'Reward, Kasus, Izin',
                      style: TextStyle(
                        fontSize: 11.5,
                        color: Color(0xFF64748B),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: 12),
          TextField(
            controller: _searchController,
            onChanged: _onSearchChanged,
            decoration: InputDecoration(
              hintText: 'Ketik nama/NIS...',
              hintStyle: const TextStyle(fontSize: 13, color: Color(0xFF94A3B8)),
              prefixIcon: const Icon(Icons.search, color: Color(0xFF94A3B8), size: 20),
              suffixIcon: _searchController.text.isNotEmpty
                  ? IconButton(
                      icon: const Icon(Icons.close, size: 18),
                      onPressed: () {
                        _searchController.clear();
                        _onSearchChanged('');
                      },
                    )
                  : null,
              filled: true,
              fillColor: const Color(0xFFF1F5F9),
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12),
                borderSide: BorderSide.none,
              ),
              contentPadding: const EdgeInsets.symmetric(vertical: 12, horizontal: 16),
            ),
          ),
          if (_isSearching)
            const Padding(
              padding: EdgeInsets.only(top: 14),
              child: Center(
                child: SizedBox(
                  width: 20,
                  height: 20,
                  child: CircularProgressIndicator(strokeWidth: 2),
                ),
              ),
            ),
          if (_searchResults.isNotEmpty) _buildSearchResults(),
        ],
      ),
    );
  }

  Widget _buildSearchResults() {
    return Padding(
      padding: const EdgeInsets.only(top: 16),
      child: Column(
        children: _searchResults.map((siswa) {
          final imageUrl =
              siswa['image'] != null && siswa['image'].toString().isNotEmpty
              ? (siswa['image'].toString().startsWith('http')
                    ? siswa['image']
                    : '${widget.api.baseUrl}/assets/foto_siswa/${siswa["image"]}')
              : null;

          return Card(
            elevation: 2,
            margin: const EdgeInsets.only(bottom: 12),
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(16),
            ),
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      CircleAvatar(
                        radius: 24,
                        backgroundImage: imageUrl != null
                            ? NetworkImage(imageUrl)
                            : null,
                        child: imageUrl == null
                            ? const Icon(Icons.person)
                            : null,
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              siswa['nama'] ?? '-',
                              style: const TextStyle(
                                fontWeight: FontWeight.bold,
                                fontSize: 16,
                              ),
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                            ),
                            Text(
                              siswa['rombel'] ?? '-',
                              style: TextStyle(
                                color: Colors.grey.shade600,
                                fontSize: 14,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                    children: [
                      _buildActionButton(
                        'Reward',
                        AppColors.success,
                        Icons.emoji_events,
                        () => _showInputBottomSheet('Reward', siswa),
                      ),
                      _buildActionButton(
                        'Kasus',
                        AppColors.error,
                        Icons.warning_amber,
                        () => _showInputBottomSheet('Kasus', siswa),
                      ),
                      _buildActionButton(
                        'Izin',
                        Colors.amber.shade700,
                        Icons.edit_calendar,
                        () => _showInputBottomSheet('Izin', siswa),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          );
        }).toList(),
      ),
    );
  }

  Widget _buildActionButton(
    String label,
    Color color,
    IconData icon,
    VoidCallback onTap,
  ) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(20),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        decoration: BoxDecoration(
          color: color,
          borderRadius: BorderRadius.circular(20),
        ),
        child: Row(
          children: [
            Icon(icon, color: Colors.white, size: 16),
            const SizedBox(width: 4),
            Text(
              label,
              style: const TextStyle(
                color: Colors.white,
                fontWeight: FontWeight.bold,
                fontSize: 13,
              ),
            ),
          ],
        ),
      ),
    );
  }

  void _showInputBottomSheet(String type, Map<String, dynamic> siswa) {
    String? selectedId;
    DateTime selectedDate = DateTime.now();
    final ketController = TextEditingController();
    final searchController = TextEditingController();
    bool isSubmitting = false;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      useSafeArea: true,
      backgroundColor: Colors.transparent,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setSheetState) {
            List<dynamic> allItems = [];
            if (type == 'Reward') {
              allItems = _masterData?['reward'] as List<dynamic>? ?? [];
            } else if (type == 'Kasus') {
              allItems = _masterData?['pelanggaran'] as List<dynamic>? ?? [];
            }

            final filteredItems = allItems.where((e) {
              final term = searchController.text.toLowerCase();
              return e['nama'].toString().toLowerCase().contains(term);
            }).toList();

            return Container(
              decoration: const BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
              ),
              constraints: BoxConstraints(
                maxHeight: MediaQuery.of(context).size.height * 0.85,
              ),
              child: Padding(
                padding: EdgeInsets.only(
                  bottom: MediaQuery.of(context).viewInsets.bottom,
                  left: 24,
                  right: 24,
                  top: 24,
                ),
                child: SingleChildScrollView(
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(
                            'Input $type',
                            style: const TextStyle(
                              fontSize: 20,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                          IconButton(
                            icon: const Icon(Icons.close),
                            onPressed: () => Navigator.pop(context),
                          ),
                        ],
                      ),
                      const SizedBox(height: 8),
                      Text('Siswa: ${siswa["nama"]}'),
                      const SizedBox(height: 16),

                      if (type == 'Reward' || type == 'Kasus') ...[
                        TextField(
                          controller: searchController,
                          decoration: InputDecoration(
                            hintText: 'Cari ${type.toLowerCase()}...',
                            prefixIcon: const Icon(Icons.search),
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(12),
                            ),
                            contentPadding: const EdgeInsets.symmetric(
                              vertical: 0,
                            ),
                          ),
                          onChanged: (_) => setSheetState(() {}),
                        ),
                        const SizedBox(height: 12),
                        SizedBox(
                          height: MediaQuery.of(context).size.height * 0.35,
                          child: filteredItems.isEmpty
                              ? Center(
                                  child: Column(
                                    mainAxisAlignment: MainAxisAlignment.center,
                                    children: [
                                      const Text(
                                        'Data tidak ditemukan atau belum dimuat.',
                                        textAlign: TextAlign.center,
                                        style: TextStyle(color: Colors.grey),
                                      ),
                                      const SizedBox(height: 16),
                                      ElevatedButton.icon(
                                        onPressed: () async {
                                          setSheetState(() => allItems = []);
                                          await _loadMasterData();
                                          setSheetState(() {});
                                        },
                                        icon: const Icon(
                                          Icons.refresh,
                                          size: 18,
                                        ),
                                        label: const Text('Muat Ulang'),
                                        style: ElevatedButton.styleFrom(
                                          padding: const EdgeInsets.symmetric(
                                            horizontal: 20,
                                            vertical: 10,
                                          ),
                                        ),
                                      ),
                                    ],
                                  ),
                                )
                              : ListView.builder(
                                  itemCount: filteredItems.length,
                                  itemBuilder: (context, index) {
                                    final item = filteredItems[index];
                                    final isSelected =
                                        selectedId == item['id'].toString();
                                    return Card(
                                      color: isSelected
                                          ? AppColors.primary.withOpacity(0.1)
                                          : Colors.white,
                                      elevation: 0,
                                      shape: RoundedRectangleBorder(
                                        borderRadius: BorderRadius.circular(12),
                                        side: BorderSide(
                                          color: isSelected
                                              ? AppColors.primary
                                              : Colors.grey.shade300,
                                        ),
                                      ),
                                      margin: const EdgeInsets.only(bottom: 8),
                                      child: InkWell(
                                        onTap: () {
                                          setSheetState(
                                            () => selectedId = item['id']
                                                .toString(),
                                          );
                                        },
                                        borderRadius: BorderRadius.circular(12),
                                        child: Padding(
                                          padding: const EdgeInsets.all(12),
                                          child: Row(
                                            children: [
                                              Expanded(
                                                child: Text(
                                                  item['nama'],
                                                  style: TextStyle(
                                                    fontWeight: isSelected
                                                        ? FontWeight.bold
                                                        : FontWeight.normal,
                                                  ),
                                                ),
                                              ),
                                              const SizedBox(width: 8),
                                              Container(
                                                padding:
                                                    const EdgeInsets.symmetric(
                                                      horizontal: 12,
                                                      vertical: 6,
                                                    ),
                                                decoration: BoxDecoration(
                                                  color: type == 'Reward'
                                                      ? Colors.green.shade50
                                                      : Colors.red.shade50,
                                                  borderRadius:
                                                      BorderRadius.circular(20),
                                                ),
                                                child: Text(
                                                  (type == 'Reward'
                                                          ? '+'
                                                          : '-') +
                                                      (item['point']
                                                              ?.toString() ??
                                                          '0'),
                                                  style: TextStyle(
                                                    color: type == 'Reward'
                                                        ? Colors.green
                                                        : Colors.red,
                                                    fontWeight: FontWeight.bold,
                                                  ),
                                                ),
                                              ),
                                            ],
                                          ),
                                        ),
                                      ),
                                    );
                                  },
                                ),
                        ),
                        const SizedBox(height: 16),
                        const SizedBox(height: 16),
                      ],

                      InkWell(
                        onTap: () async {
                          final picked = await showDatePicker(
                            context: context,
                            initialDate: selectedDate,
                            firstDate: DateTime(2000),
                            lastDate: DateTime.now(),
                          );
                          if (picked != null) {
                            setSheetState(() => selectedDate = picked);
                          }
                        },
                        child: InputDecorator(
                          decoration: InputDecoration(
                            labelText: type == 'Reward'
                                ? 'Tanggal Penghargaan'
                                : (type == 'Kasus'
                                      ? 'Tanggal Kejadian'
                                      : 'Tanggal Izin'),
                            border: const OutlineInputBorder(),
                            prefixIcon: const Icon(Icons.calendar_today),
                          ),
                          child: Text(
                            "${selectedDate.year}-${selectedDate.month.toString().padLeft(2, '0')}-${selectedDate.day.toString().padLeft(2, '0')}",
                            style: const TextStyle(fontSize: 16),
                          ),
                        ),
                      ),
                      const SizedBox(height: 16),

                      TextField(
                        controller: ketController,
                        decoration: InputDecoration(
                          labelText: type == 'Izin'
                              ? 'Keperluan Izin'
                              : 'Keterangan Tambahan (Opsional)',
                          border: const OutlineInputBorder(),
                        ),
                        maxLines: 3,
                      ),
                      const SizedBox(height: 24),

                      SizedBox(
                        width: double.infinity,
                        child: ElevatedButton(
                          onPressed: isSubmitting
                              ? null
                              : () async {
                                  if ((type == 'Reward' || type == 'Kasus') &&
                                      selectedId == null) {
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      const SnackBar(
                                        content: Text(
                                          'Pilih jenis terlebih dahulu',
                                        ),
                                      ),
                                    );
                                    return;
                                  }
                                  if (type == 'Izin' &&
                                      ketController.text.isEmpty) {
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      const SnackBar(
                                        content: Text(
                                          'Keperluan izin wajib diisi',
                                        ),
                                      ),
                                    );
                                    return;
                                  }

                                  setSheetState(() => isSubmitting = true);
                                  try {
                                    final payload = {
                                      'nim': siswa['nim'],
                                      'keterangan': ketController.text,
                                      'keperluan': ketController.text,
                                      'user_id':
                                          widget.user['guru_id'] ??
                                          widget.user['user_id'],
                                      'tanggal':
                                          "${selectedDate.year}-${selectedDate.month.toString().padLeft(2, '0')}-${selectedDate.day.toString().padLeft(2, '0')}",
                                    };

                                    if (type == 'Reward') {
                                      payload['reward_id'] = selectedId!;
                                      await widget.api.simpanRewardCepat(
                                        payload,
                                      );
                                    } else if (type == 'Kasus') {
                                      payload['pelanggaran_id'] = selectedId!;
                                      await widget.api.simpanKasusCepat(
                                        payload,
                                      );
                                    } else {
                                      await widget.api.simpanIzinCepat(payload);
                                    }

                                    if (mounted) {
                                      Navigator.pop(context);
                                      ScaffoldMessenger.of(
                                        context,
                                      ).showSnackBar(
                                        SnackBar(
                                          content: Text(
                                            '$type berhasil disimpan!',
                                          ),
                                          backgroundColor: AppColors.success,
                                        ),
                                      );
                                      _searchController.clear();
                                      _onSearchChanged('');
                                    }
                                  } catch (e) {
                                    if (!mounted) return;
                                    setSheetState(() => isSubmitting = false);
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      SnackBar(
                                        content: Text('Gagal menyimpan: $e'),
                                        backgroundColor: AppColors.error,
                                      ),
                                    );
                                  }
                                },
                          style: ElevatedButton.styleFrom(
                            padding: const EdgeInsets.symmetric(vertical: 16),
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(16),
                            ),
                          ),
                          child: isSubmitting
                              ? const SizedBox(
                                  width: 20,
                                  height: 20,
                                  child: CircularProgressIndicator(
                                    color: Colors.white,
                                    strokeWidth: 2,
                                  ),
                                )
                              : const Text('Simpan'),
                        ),
                      ),
                      const SizedBox(height: 24),
                    ],
                  ),
                ),
              ),
            );
          },
        );
      },
    );
  }

  Widget _buildPPPStats(Map<String, dynamic> summary) {
    final score = int.tryParse(summary['ppp_score']?.toString() ?? '0') ?? 0;
    final label = summary['ppp_label']?.toString() ?? 'BELUM ADA DATA';
    final actual = summary['ppp_actual']?.toString() ?? '0';
    final target = summary['ppp_target']?.toString() ?? '0';
    final totalJadwal = summary['total_jadwal']?.toString() ?? '12';

    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
          colors: [
            Color(0xFF0F766E), // Biru Tosca Utama
            Color(0xFF115E59), // Biru Tosca Gelap
          ],
        ),
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF0F766E).withOpacity(0.3),
            blurRadius: 14,
            offset: const Offset(0, 5),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              // Radial Progress Circle
              SizedBox(
                width: 66,
                height: 66,
                child: Stack(
                  alignment: Alignment.center,
                  children: [
                    SizedBox(
                      width: 66,
                      height: 66,
                      child: CircularProgressIndicator(
                        value: target == '0' ? 0.0 : score / 100,
                        strokeWidth: 6.5,
                        backgroundColor: Colors.white.withOpacity(0.18),
                        color: const Color(0xFFFBBF24),
                        strokeCap: StrokeCap.round,
                      ),
                    ),
                    Container(
                      width: 50,
                      height: 50,
                      decoration: const BoxDecoration(
                        color: Color(0xFF0D5C56),
                        shape: BoxShape.circle,
                      ),
                      alignment: Alignment.center,
                      child: Text(
                        '$score%',
                        style: const TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w900,
                          color: Colors.white,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'KEDISIPLINAN INPUT PPP',
                      style: TextStyle(
                        fontSize: 10,
                        fontWeight: FontWeight.w700,
                        color: Colors.white54,
                        letterSpacing: 1.0,
                      ),
                    ),
                    const SizedBox(height: 3),
                    Text(
                      label,
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w900,
                        color: Color(0xFFF59E0B),
                        letterSpacing: 0.2,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: 14),

          // Badges row: [✓ 0/3 Sesi] [📅 12 Jadwal]
          Row(
            children: [
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                decoration: BoxDecoration(
                  color: Colors.white.withOpacity(0.12),
                  borderRadius: BorderRadius.circular(20),
                ),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(
                      Icons.check_circle,
                      color: Color(0xFF22C55E),
                      size: 13,
                    ),
                    const SizedBox(width: 5),
                    Text(
                      '$actual/$target Sesi',
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 11,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 8),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                decoration: BoxDecoration(
                  color: Colors.white.withOpacity(0.12),
                  borderRadius: BorderRadius.circular(20),
                ),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(
                      Icons.calendar_month,
                      color: Color(0xFFF59E0B),
                      size: 13,
                    ),
                    const SizedBox(width: 5),
                    Text(
                      '$totalJadwal Jadwal',
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 11,
                        fontWeight: FontWeight.w600,
                      ),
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

  Widget _buildKehadiranHariIni(Map<String, dynamic> summary) {
    final kehadiranList = (summary['kehadiran_hari_ini'] as List<dynamic>?) ?? [];
    if (kehadiranList.isEmpty) return const SizedBox.shrink();

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Row(
          children: [
            Icon(Icons.people_alt_outlined, size: 16, color: Color(0xFF64748B)),
            SizedBox(width: 8),
            Text(
              'KEHADIRAN HARI INI',
              style: TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.bold,
                letterSpacing: 0.8,
                color: Color(0xFF64748B),
              ),
            ),
          ],
        ),
        const SizedBox(height: 10),
        Container(
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(16),
            boxShadow: [
              BoxShadow(
                color: Colors.black.withOpacity(0.04),
                blurRadius: 10,
                offset: const Offset(0, 3),
              ),
            ],
          ),
          child: Column(
            children: kehadiranList.asMap().entries.map((entry) {
              final idx = entry.key;
              final kh = entry.value;
              final pct = int.tryParse(kh['percentage']?.toString() ?? '0') ?? 0;
              final isHariIni = kh['hari_ini'] == true;

              Color col = const Color(0xFF22C55E);
              if (pct < 60) {
                col = const Color(0xFFEF4444);
              } else if (pct < 85) {
                col = const Color(0xFFF59E0B);
              }

              return Column(
                children: [
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Row(
                              children: [
                                Text(
                                  'Kelas ${kh['rombel_nama'] ?? ''}',
                                  style: const TextStyle(
                                    fontWeight: FontWeight.bold,
                                    fontSize: 13.5,
                                    color: Color(0xFF1E293B),
                                  ),
                                ),
                                if (isHariIni) ...[
                                  const SizedBox(width: 6),
                                  Container(
                                    padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                    decoration: BoxDecoration(
                                      color: const Color(0xFF6366F1).withOpacity(0.12),
                                      borderRadius: BorderRadius.circular(10),
                                    ),
                                    child: const Text(
                                      'Hari Ini',
                                      style: TextStyle(
                                        fontSize: 9.5,
                                        fontWeight: FontWeight.bold,
                                        color: Color(0xFF6366F1),
                                      ),
                                    ),
                                  ),
                                ],
                              ],
                            ),
                            Text(
                              '$pct%',
                              style: TextStyle(
                                fontWeight: FontWeight.bold,
                                fontSize: 13.5,
                                color: col,
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 6),
                        ClipRRect(
                          borderRadius: BorderRadius.circular(4),
                          child: LinearProgressIndicator(
                            value: pct / 100,
                            minHeight: 5,
                            backgroundColor: Colors.grey.shade100,
                            color: col,
                          ),
                        ),
                        const SizedBox(height: 8),
                        Row(
                          children: [
                            _buildHadirChip(
                              Icons.check_circle_outlined,
                              '${kh['hadir'] ?? 0} Hadir',
                              const Color(0xFF22C55E),
                            ),
                            const SizedBox(width: 12),
                            _buildHadirChip(
                              Icons.warning_amber_rounded,
                              '${kh['sakit'] ?? 0} Sakit',
                              const Color(0xFFF59E0B),
                            ),
                            const SizedBox(width: 12),
                            _buildHadirChip(
                              Icons.assignment_outlined,
                              '${kh['izin'] ?? 0} Izin',
                              const Color(0xFF0EA5E9),
                            ),
                            const SizedBox(width: 12),
                            _buildHadirChip(
                              Icons.cancel_outlined,
                              '${kh['alpa'] ?? 0} Alpa',
                              const Color(0xFFEF4444),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                  if (idx < kehadiranList.length - 1)
                    Divider(height: 1, color: Colors.grey.shade100),
                ],
              );
            }).toList(),
          ),
        ),
      ],
    );
  }

  Widget _buildHadirChip(IconData icon, String text, Color color) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Icon(icon, size: 12, color: color),
        const SizedBox(width: 3),
        Text(
          text,
          style: TextStyle(
            fontSize: 11,
            color: color,
            fontWeight: FontWeight.w600,
          ),
        ),
      ],
    );
  }

  Widget _buildLayananGuruGrid() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Row(
          children: [
            Icon(Icons.grid_view_rounded, size: 16, color: Color(0xFF64748B)),
            SizedBox(width: 8),
            Text(
              'LAYANAN GURU',
              style: TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.bold,
                color: Color(0xFF64748B),
                letterSpacing: 0.8,
              ),
            ),
          ],
        ),
        const SizedBox(height: 12),
        GridView.count(
          padding: EdgeInsets.zero,
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          crossAxisCount: 4,
          mainAxisSpacing: 12,
          crossAxisSpacing: 12,
          childAspectRatio: 0.75,
          children: [
            _buildMenuIcon(
              Icons.calendar_month,
              'Jadwal\nPelajaran',
              Colors.indigo,
              JadwalPelajaranScreen(api: widget.api),
            ),
            _buildMenuIcon(
              Icons.menu_book,
              'Mapel',
              Colors.blue,
              MapelScreen(api: widget.api),
            ),
            _buildMenuIcon(
              Icons.list_alt_rounded,
              'Materi',
              Colors.green,
              MateriMapelScreen(api: widget.api),
            ),
            _buildMenuIcon(
              Icons.sports_esports,
              'Kuis',
              Colors.red,
              KuisMapelScreen(api: widget.api),
            ),
            _buildMenuIcon(
              Icons.edit_square,
              'Nilai',
              Colors.amber,
              NilaiMapelScreen(api: widget.api),
            ),
            _buildMenuIcon(
              Icons.star_border_rounded,
              'Rekap\nReward',
              Colors.green,
              RekapScreen(api: widget.api, type: 'reward'),
            ),
            _buildMenuIcon(
              Icons.warning_amber_rounded,
              'Rekap\nPelanggaran',
              Colors.red,
              RekapScreen(api: widget.api, type: 'pelanggaran'),
            ),
            _buildMenuIcon(
              Icons.wb_sunny_outlined,
              'Absensi\nPPP',
              Colors.cyan,
              PppScreen(api: widget.api),
            ),
            _buildMenuIcon(
              Icons.badge,
              'Wali\nKelas',
              Colors.blueGrey,
              WaliKelasScreen(api: widget.api),
            ),
            _buildMenuIcon(
              Icons.diversity_3,
              'Ko-\nKurikuler',
              Colors.purple,
              KokurikulerScreen(api: widget.api),
            ),

            if (_data?['has_piket_today'] == true ||
                _data?['level'] == 'admin' ||
                _data?['level'] == 'superadmin')
              _buildMenuIcon(
                Icons.calendar_month,
                'Jadwal\nPiket',
                Colors.teal,
                JadwalPiketScreen(api: widget.api),
              ),
            _buildMenuIcon(
              Icons.how_to_reg,
              'Piket',
              Colors.orange,
              PiketScreen(api: widget.api),
            ),
            _buildMenuIcon(
              Icons.newspaper_rounded,
              'Warta &\nBerita',
              const Color(0xFF0F766E),
              BeritaScreen(api: widget.api),
            ),
          ],
        ),
      ],
    );
  }

  Widget _buildMenuIcon(
    IconData icon,
    String label,
    Color color, [
    Widget? targetScreen,
  ]) {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.03),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: () {
            if (targetScreen != null) {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => targetScreen),
              );
            }
          },
          borderRadius: BorderRadius.circular(20),
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 2.0),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: color.withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(18),
                  ),
                  child: Icon(icon, color: color, size: 26),
                ),
                const SizedBox(height: 8),
                Text(
                  label,
                  style: const TextStyle(
                    fontSize: 11,
                    fontWeight: FontWeight.w700,
                    color: AppColors.textMain,
                    height: 1.2,
                  ),
                  textAlign: TextAlign.center,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildDemografiSiswa(Map<String, dynamic> summary) {
    final demografiList = summary['demografi'] as List<dynamic>? ?? [];
    if (demografiList.isEmpty) return const SizedBox.shrink();

    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 24),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              const Icon(Icons.pie_chart, size: 18, color: AppColors.textSub),
              const SizedBox(width: 8),
              Text(
                'DEMOGRAFI SISWA PER KELAS',
                style: TextStyle(
                  fontSize: 14,
                  fontWeight: FontWeight.bold,
                  color: AppColors.textMain,
                  letterSpacing: 0.5,
                ),
              ),
            ],
          ),
          const SizedBox(height: 16),
          Container(
            height: 350, // Membatasi tinggi agar tidak terlalu panjang ke bawah
            width: double.infinity,
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(20),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.03),
                  blurRadius: 10,
                  offset: const Offset(0, 4),
                ),
              ],
            ),
            child: ClipRRect(
              borderRadius: BorderRadius.circular(20),
              child: SingleChildScrollView(
                scrollDirection: Axis.vertical,
                child: SingleChildScrollView(
                  scrollDirection: Axis.horizontal,
                  child: ConstrainedBox(
                    constraints: BoxConstraints(
                      minWidth:
                          MediaQuery.of(context).size.width -
                          48, // Menyesuaikan lebar dengan layar
                    ),
                    child: DataTable(
                      headingRowColor: WidgetStateProperty.resolveWith(
                        (states) => Colors.grey.shade50,
                      ),
                      columnSpacing: 32,
                      horizontalMargin: 16,
                      columns: const [
                        DataColumn(
                          label: Text(
                            'Kelas',
                            style: TextStyle(fontWeight: FontWeight.bold),
                          ),
                        ),
                        DataColumn(
                          label: Text(
                            'L',
                            style: TextStyle(
                              fontWeight: FontWeight.bold,
                              color: Colors.blue,
                            ),
                          ),
                        ),
                        DataColumn(
                          label: Text(
                            'P',
                            style: TextStyle(
                              fontWeight: FontWeight.bold,
                              color: Colors.red,
                            ),
                          ),
                        ),
                        DataColumn(
                          label: Text(
                            'Total',
                            style: TextStyle(
                              fontWeight: FontWeight.bold,
                              color: Colors.blue,
                            ),
                          ),
                        ),
                      ],
                      rows: demografiList.map((item) {
                        return DataRow(
                          cells: [
                            DataCell(
                              Text(
                                item['kelas']?.toString() ?? '-',
                                style: const TextStyle(
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ),
                            DataCell(Text(item['L']?.toString() ?? '0')),
                            DataCell(Text(item['P']?.toString() ?? '0')),
                            DataCell(
                              Text(
                                item['total']?.toString() ?? '0',
                                style: const TextStyle(
                                  fontWeight: FontWeight.bold,
                                  color: Colors.blue,
                                ),
                              ),
                            ),
                          ],
                        );
                      }).toList(),
                    ),
                  ),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }

  // =========================================================================
  // ========================== DASHBOARD SISWA ==============================
  // =========================================================================

  Widget _buildSiswaDashboard(Map<String, dynamic> summary) {
    return SingleChildScrollView(
      physics: const AlwaysScrollableScrollPhysics(),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          _buildSiswaHeader(widget.user),
          const SizedBox(height: 20),

          // LAYANAN MANDIRI
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16),
            child: Row(
              children: [
                const Icon(Icons.apps_rounded, size: 18, color: Colors.black54),
                const SizedBox(width: 6),
                Text(
                  'LAYANAN MANDIRI',
                  style: Theme.of(context).textTheme.labelLarge?.copyWith(
                    fontWeight: FontWeight.bold,
                    letterSpacing: 0.8,
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 12),
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16),
            child: _buildLayananMandiriGrid(),
          ),

          const SizedBox(height: 20),

          // WARTA & BERITA
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16),
            child: _buildBeritaTerbaru(),
          ),

          const SizedBox(height: 20),

          // NILAI AKADEMIK
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16),
            child: Row(
              children: [
                const Icon(
                  Icons.fact_check_outlined,
                  size: 18,
                  color: Colors.black54,
                ),
                const SizedBox(width: 6),
                Text(
                  'NILAI AKADEMIK',
                  style: Theme.of(context).textTheme.labelLarge?.copyWith(
                    fontWeight: FontWeight.bold,
                    letterSpacing: 0.8,
                  ),
                ),
                const Spacer(),
                Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 8,
                    vertical: 3,
                  ),
                  decoration: BoxDecoration(
                    color: Colors.green.withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: const Row(
                    children: [
                      Icon(Icons.circle, size: 6, color: Colors.green),
                      SizedBox(width: 4),
                      Text(
                        'Real-time',
                        style: TextStyle(
                          color: Colors.green,
                          fontWeight: FontWeight.bold,
                          fontSize: 10,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 12),
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16),
            child: _buildSiswaNilaiList(summary),
          ),
          const SizedBox(height: 32),
        ],
      ),
    );
  }

  Widget _buildSiswaHeader(Map<String, dynamic> user) {
    final nama = user['nama'] ?? 'Siswa';
    final rombel = user['rombel_nama'] ?? 'Kelas -';
    final nim = user['nim'] ?? user['username'] ?? '-';

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.only(top: 52, bottom: 20, left: 20, right: 20),
      decoration: const BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topCenter,
          end: Alignment.bottomCenter,
          colors: [
            Color(0xFF0F766E),
            Color(0xFF115E59),
          ],
        ),
        borderRadius: BorderRadius.only(
          bottomLeft: Radius.circular(24),
          bottomRight: Radius.circular(24),
        ),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.center,
        children: [
          // Avatar
          Builder(
            builder: (context) {
              final hasFoto =
                  user['foto'] != null &&
                  user['foto'].toString().trim().isNotEmpty;
              return Container(
                padding: const EdgeInsets.all(2),
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  border: Border.all(color: AppColors.primary, width: 2),
                ),
                child: CircleAvatar(
                  radius: 28,
                  backgroundColor: Colors.grey.shade700,
                  backgroundImage: hasFoto
                      ? CachedNetworkImageProvider(
                          '${widget.api.baseUrl}/assets/foto_siswa/${user['foto']}',
                        )
                      : null,
                  child: !hasFoto
                      ? const Icon(
                          Icons.person,
                          size: 28,
                          color: Colors.white70,
                        )
                      : null,
                ),
              );
            },
          ),
          const SizedBox(width: 16),
          // Info
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  nama,
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                    letterSpacing: 0.3,
                  ),
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                ),
                const SizedBox(height: 4),
                Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 8,
                        vertical: 2,
                      ),
                      decoration: BoxDecoration(
                        color: AppColors.primary.withValues(alpha: 0.2),
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Text(
                        rombel,
                        style: const TextStyle(
                          color: Colors.lightBlueAccent,
                          fontSize: 11,
                          fontWeight: FontWeight.w600,
                        ),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Text(
                      'NIS: $nim',
                      style: TextStyle(
                        color: Colors.white.withValues(alpha: 0.55),
                        fontSize: 11,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 6),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Row(
                      children: [
                        const Icon(
                          Icons.verified_user_outlined,
                          color: Colors.lightBlueAccent,
                          size: 12,
                        ),
                        const SizedBox(width: 4),
                        Text(
                          'Siswa Aktif',
                          style: TextStyle(
                            color: Colors.white.withValues(alpha: 0.7),
                            fontSize: 11,
                          ),
                        ),
                      ],
                    ),
                    _RealtimeClock(),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  void _showEkskulBottomSheet() {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) => Container(
        decoration: const BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            // Header hijau "Ekstrakurikuler"
            Container(
              padding: const EdgeInsets.all(16),
              decoration: const BoxDecoration(
                color: Color(
                  0xFF00B074,
                ), // Warna hijau yang mirip di screenshot
                borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
              ),
              child: Row(
                children: [
                  const Icon(Icons.emoji_events, color: Colors.white, size: 24),
                  const SizedBox(width: 12),
                  const Expanded(
                    child: Text(
                      'Ekstrakurikuler',
                      style: TextStyle(
                        color: Colors.white,
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),
                  IconButton(
                    icon: const Icon(Icons.close, color: Colors.white),
                    padding: EdgeInsets.zero,
                    constraints: const BoxConstraints(),
                    onPressed: () => Navigator.pop(context),
                  ),
                ],
              ),
            ),

            // Konten list
            Padding(
              padding: const EdgeInsets.all(20),
              child: Column(
                children: [
                  _buildEkskulMenuCard(
                    title: 'Absen Ekskul',
                    desc: 'Lakukan scan QR Code untuk absen kehadiran.',
                    icon: Icons.qr_code_scanner,
                    iconColor: Colors.green,
                    iconBgColor: Colors.green.shade50,
                    onTap: () {
                      Navigator.pop(context);
                      Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (_) => AbsenEkskulScreen(
                            api: widget.api,
                            user: widget.user,
                          ),
                        ),
                      );
                    },
                  ),
                  const SizedBox(height: 12),
                  _buildEkskulMenuCard(
                    title: 'Daftar Ekskul',
                    desc: 'Pilih ekskul yang ingin kamu ikuti (Maks 3).',
                    icon: Icons.assignment_turned_in_outlined,
                    iconColor: Colors.blue,
                    iconBgColor: Colors.blue.shade50,
                    onTap: () {
                      Navigator.pop(context);
                      Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (_) => DaftarEkskulScreen(
                            api: widget.api,
                            user: widget.user,
                          ),
                        ),
                      );
                    },
                  ),
                  const SizedBox(height: 12),
                  _buildEkskulMenuCard(
                    title: 'Riwayat & Nilai',
                    desc: 'Cek rekap absensi kehadiran ekskulmu.',
                    icon: Icons.star,
                    iconColor: Colors.amber,
                    iconBgColor: Colors.amber.shade50,
                    onTap: () {
                      Navigator.pop(context);
                      Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (_) => RiwayatEkskulScreen(
                            api: widget.api,
                            user: widget.user,
                          ),
                        ),
                      );
                    },
                  ),

                  const SizedBox(height: 24),
                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton(
                      onPressed: () => Navigator.pop(context),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.grey.shade600,
                        padding: const EdgeInsets.symmetric(vertical: 14),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(16),
                        ),
                      ),
                      child: const Text(
                        'Tutup',
                        style: TextStyle(
                          color: Colors.white,
                          fontWeight: FontWeight.bold,
                          fontSize: 16,
                        ),
                      ),
                    ),
                  ),
                ],
              ),
            ),
            SizedBox(height: MediaQuery.of(context).padding.bottom),
          ],
        ),
      ),
    );
  }

  Widget _buildEkskulMenuCard({
    required String title,
    required String desc,
    required IconData icon,
    required Color iconColor,
    required Color iconBgColor,
    required VoidCallback onTap,
  }) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(16),
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: Colors.grey.shade200),
          boxShadow: [
            BoxShadow(
              color: Colors.grey.withValues(alpha: 0.05),
              blurRadius: 10,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: iconBgColor,
                borderRadius: BorderRadius.circular(12),
              ),
              child: Icon(icon, color: iconColor, size: 24),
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
                  const SizedBox(height: 4),
                  Text(
                    desc,
                    style: TextStyle(color: Colors.grey.shade600, fontSize: 12),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  void _showAbsenPerpusBottomSheet() {
    final String nis = widget.user['nis'] ?? '-';
    final String nama = widget.user['nama'] ?? '-';

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) => Container(
        decoration: const BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
        ),
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            // Header
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Row(
                  children: [
                    const Icon(
                      Icons.qr_code_scanner_rounded,
                      color: Colors.deepPurpleAccent,
                    ),
                    const SizedBox(width: 12),
                    Text(
                      'Absensi E-Perpus',
                      style: GoogleFonts.poppins(
                        fontSize: 18,
                        fontWeight: FontWeight.w600,
                        color: Colors.deepPurpleAccent,
                      ),
                    ),
                  ],
                ),
                IconButton(
                  icon: const Icon(Icons.close, color: Colors.grey),
                  onPressed: () => Navigator.pop(context),
                  padding: EdgeInsets.zero,
                  constraints: const BoxConstraints(),
                ),
              ],
            ),
            const SizedBox(height: 24),

            // Info Text
            Text(
              'Tunjukkan QR Code ini ke Scanner / Kamera di Perpustakaan untuk melakukan Check In atau Check Out.',
              textAlign: TextAlign.center,
              style: GoogleFonts.poppins(
                fontSize: 13,
                color: Colors.grey[600],
                height: 1.5,
              ),
            ),
            const SizedBox(height: 32),

            // QR Code Container
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(16),
                border: Border.all(
                  color: Colors.blue.withOpacity(0.2),
                  width: 2,
                ),
                boxShadow: [
                  BoxShadow(
                    color: Colors.blue.withOpacity(0.05),
                    blurRadius: 10,
                    offset: const Offset(0, 5),
                  ),
                ],
              ),
              child: QrImageView(
                data: nis,
                version: QrVersions.auto,
                size: 200.0,
                backgroundColor: Colors.white,
              ),
            ),
            const SizedBox(height: 24),

            // Student Name & NIS
            Text(
              nama.toUpperCase(),
              textAlign: TextAlign.center,
              style: GoogleFonts.poppins(
                fontSize: 16,
                fontWeight: FontWeight.bold,
                color: Colors.black87,
              ),
            ),
            const SizedBox(height: 4),
            Text(
              nis,
              style: GoogleFonts.poppins(
                fontSize: 14,
                fontWeight: FontWeight.w600,
                color: Colors.grey[700],
                letterSpacing: 2,
              ),
            ),
            const SizedBox(height: 16),

            // Visits Badge
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
              decoration: BoxDecoration(
                color: Colors.blue.withOpacity(0.1),
                borderRadius: BorderRadius.circular(20),
              ),
              child: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  const Icon(Icons.emoji_events, color: Colors.amber, size: 18),
                  const SizedBox(width: 8),
                  Text(
                    'Total Kunjungan: 0 Kali',
                    style: GoogleFonts.poppins(
                      fontSize: 12,
                      fontWeight: FontWeight.w600,
                      color: Colors.blue[700],
                    ),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 32),

            // Close Button
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: () => Navigator.pop(context),
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.grey[600],
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 14),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                  elevation: 0,
                ),
                child: Text(
                  'Tutup',
                  style: GoogleFonts.poppins(
                    fontWeight: FontWeight.w600,
                    fontSize: 15,
                  ),
                ),
              ),
            ),
            SafeArea(child: const SizedBox(height: 16)),
          ],
        ),
      ),
    );
  }

  Widget _buildLayananMandiriGrid() {
    final items = [
      {
        'label': 'Ekskul',
        'icon': Icons.emoji_events,
        'color': Colors.green,
        'onTap': () => _showEkskulBottomSheet(),
        'screen': null,
      },
      {
        'label': 'PPP',
        'icon': Icons.wb_sunny_rounded,
        'color': Colors.orangeAccent,
        'screen': widget.user['level'] == 'siswa'
            ? PppSiswaScreen(api: widget.api)
            : PppScreen(api: widget.api),
      },
      {
        'label': '7KAHI',
        'icon': Icons.nights_stay_rounded,
        'color': Colors.greenAccent.shade700,
        'screen': Jurnal7kahiScreen(api: widget.api),
      },
      {
        'label': 'Izin',
        'icon': Icons.description_outlined,
        'color': Colors.lightBlue,
        'screen': RiwayatIzinScreen(api: widget.api, user: widget.user),
      },
      {
        'label': 'Absen\nPerpus',
        'icon': Icons.qr_code_scanner_rounded,
        'color': Colors.deepPurpleAccent,
        'onTap': () => _showAbsenPerpusBottomSheet(),
      },
      {
        'label': 'Profil',
        'icon': Icons.account_circle,
        'color': Colors.orange,
        'screen': EditProfileScreen(api: widget.api, user: widget.user),
      },
      {
        'label': 'Nilai',
        'icon': Icons.show_chart_rounded,
        'color': Colors.blueGrey,
        'screen': widget.user['level'] == 'siswa'
            ? NilaiSiswaScreen(api: widget.api)
            : NilaiMapelScreen(api: widget.api),
      },
      {
        'label': 'Poin',
        'icon': Icons.verified_user_outlined,
        'color': Colors.cyan,
        'screen': widget.user['level'] == 'siswa'
            ? SiswaPoinScreen(api: widget.api, user: widget.user)
            : RekapScreen(api: widget.api, type: 'pelanggaran'),
      },
      {
        'label': 'Warta &\nBerita',
        'icon': Icons.newspaper_rounded,
        'color': const Color(0xFF0F766E),
        'screen': BeritaScreen(api: widget.api),
      },
    ];

    return GridView.builder(
      padding: EdgeInsets.zero,
      shrinkWrap: true,
      physics: const NeverScrollableScrollPhysics(),
      gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
        crossAxisCount: 4,
        crossAxisSpacing: 10,
        mainAxisSpacing: 10,
        childAspectRatio: 0.8,
      ),
      itemCount: items.length,
      itemBuilder: (context, index) {
        final item = items[index];
        final screen = item['screen'] as Widget?;
        final VoidCallback? customOnTap = item['onTap'] as VoidCallback?;

        return InkWell(
          onTap:
              customOnTap ??
              (screen != null
                  ? () => Navigator.push(
                      context,
                      MaterialPageRoute(builder: (_) => screen),
                    )
                  : null),
          borderRadius: BorderRadius.circular(14),
          child: Container(
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(14),
              boxShadow: [
                BoxShadow(
                  color: Colors.grey.withValues(alpha: 0.07),
                  blurRadius: 8,
                  offset: const Offset(0, 3),
                ),
              ],
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Container(
                  padding: const EdgeInsets.all(9),
                  decoration: BoxDecoration(
                    color: (item['color'] as Color).withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: Icon(
                    item['icon'] as IconData,
                    color: item['color'] as Color,
                    size: 20,
                  ),
                ),
                const SizedBox(height: 6),
                Text(
                  item['label'] as String,
                  style: TextStyle(
                    fontSize: 9,
                    fontWeight: FontWeight.bold,
                    color: screen != null ? Colors.black87 : Colors.grey,
                  ),
                  textAlign: TextAlign.center,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  Widget _buildSiswaNilaiList(Map<String, dynamic> summary) {
    final mapels = (summary['mapel_list'] as List?) ?? [];

    if (mapels.isEmpty) {
      return Container(
        padding: const EdgeInsets.all(24),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: Colors.grey.shade200),
        ),
        child: const Center(child: Text('Belum ada data mata pelajaran')),
      );
    }

    return Column(
      children: [
        ListView.separated(
          shrinkWrap: true,
          padding: EdgeInsets.zero,
          physics: const NeverScrollableScrollPhysics(),
          itemCount: mapels.length,
          separatorBuilder: (context, index) => const SizedBox(height: 12),
          itemBuilder: (context, index) {
            final item = mapels[index] as Map<String, dynamic>;
            final mapelName = item['nama_mapel'] ?? 'Unknown';
            final unreadMateri =
                int.tryParse(item['unread_materi']?.toString() ?? '0') ?? 0;
            final unreadKuis =
                int.tryParse(item['unread_kuis']?.toString() ?? '0') ?? 0;

            return Container(
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(16),
                border: Border.all(color: Colors.grey.shade200),
              ),
              child: Padding(
                padding: const EdgeInsets.symmetric(
                  horizontal: 16,
                  vertical: 12,
                ),
                child: Row(
                  children: [
                    // Nomor
                    SizedBox(
                      width: 24,
                      child: Text(
                        '${index + 1}.',
                        style: const TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 14,
                          color: Colors.black87,
                        ),
                      ),
                    ),
                    const SizedBox(width: 8),

                    // Icon Bulat Strip
                    Container(
                      width: 32,
                      height: 32,
                      decoration: BoxDecoration(
                        color: Colors.white,
                        shape: BoxShape.circle,
                        border: Border.all(color: Colors.grey.shade200),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.grey.withValues(alpha: 0.1),
                            blurRadius: 4,
                            offset: const Offset(0, 2),
                          ),
                        ],
                      ),
                      child: const Center(
                        child: Text(
                          '-',
                          style: TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 16,
                          ),
                        ),
                      ),
                    ),
                    const SizedBox(width: 16),

                    // Nama Mapel dan Garis
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            mapelName,
                            style: const TextStyle(
                              fontWeight: FontWeight.bold,
                              fontSize: 13,
                              color: Colors.black87,
                            ),
                          ),
                          const SizedBox(height: 6),
                          Container(
                            height: 4,
                            decoration: BoxDecoration(
                              color: Colors.grey.shade200,
                              borderRadius: BorderRadius.circular(2),
                            ),
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(width: 16),

                    // Dua tombol aksi bulat
                    Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        // Materi icon with badge
                        Material(
                          color: Colors.transparent,
                          child: InkWell(
                            onTap: () {
                              Navigator.push(
                                context,
                                MaterialPageRoute(
                                  builder: (context) => MateriSiswaScreen(
                                    mapel: item,
                                    user: widget.user,
                                  ),
                                ),
                              );
                            },
                            borderRadius: BorderRadius.circular(20),
                            child: Stack(
                              clipBehavior: Clip.none,
                              children: [
                                Container(
                                  padding: const EdgeInsets.all(6),
                                  decoration: BoxDecoration(
                                    color: Colors.white,
                                    shape: BoxShape.circle,
                                    border: Border.all(
                                      color: Colors.grey.shade200,
                                    ),
                                    boxShadow: [
                                      BoxShadow(
                                        color: Colors.grey.withValues(
                                          alpha: 0.1,
                                        ),
                                        blurRadius: 4,
                                        offset: const Offset(0, 2),
                                      ),
                                    ],
                                  ),
                                  child: const Icon(
                                    Icons.book,
                                    color: Colors.blueAccent,
                                    size: 16,
                                  ),
                                ),
                                if (unreadMateri > 0)
                                  Positioned(
                                    top: -2,
                                    right: -2,
                                    child: Container(
                                      width: 8,
                                      height: 8,
                                      decoration: const BoxDecoration(
                                        color: Colors.red,
                                        shape: BoxShape.circle,
                                      ),
                                    ),
                                  ),
                              ],
                            ),
                          ),
                        ),
                        const SizedBox(width: 8),
                        // Kuis icon with badge
                        Material(
                          color: Colors.transparent,
                          child: InkWell(
                            onTap: () {
                              Navigator.push(
                                context,
                                MaterialPageRoute(
                                  builder: (context) => KuisListScreen(
                                    api: widget.api,
                                    jadwalInfo: item,
                                  ),
                                ),
                              );
                            },
                            borderRadius: BorderRadius.circular(20),
                            child: Stack(
                              clipBehavior: Clip.none,
                              children: [
                                Container(
                                  padding: const EdgeInsets.all(6),
                                  decoration: BoxDecoration(
                                    color: Colors.white,
                                    shape: BoxShape.circle,
                                    border: Border.all(
                                      color: Colors.grey.shade200,
                                    ),
                                    boxShadow: [
                                      BoxShadow(
                                        color: Colors.grey.withValues(
                                          alpha: 0.1,
                                        ),
                                        blurRadius: 4,
                                        offset: const Offset(0, 2),
                                      ),
                                    ],
                                  ),
                                  child: const Icon(
                                    Icons.bolt,
                                    color: Colors.amber,
                                    size: 16,
                                  ),
                                ),
                                if (unreadKuis > 0)
                                  Positioned(
                                    top: -6,
                                    right: -6,
                                    child: Container(
                                      padding: const EdgeInsets.all(4),
                                      decoration: const BoxDecoration(
                                        color: Colors.red,
                                        shape: BoxShape.circle,
                                      ),
                                      child: Text(
                                        unreadKuis.toString(),
                                        style: const TextStyle(
                                          color: Colors.white,
                                          fontSize: 10,
                                          fontWeight: FontWeight.bold,
                                          height: 1,
                                        ),
                                      ),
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
              ),
            );
          },
        ),
        const SizedBox(height: 24),
        SizedBox(
          width: double.infinity,
          child: ElevatedButton.icon(
            onPressed: () {},
            style: ElevatedButton.styleFrom(
              backgroundColor: Colors.blueAccent,
              padding: const EdgeInsets.symmetric(vertical: 16),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(24),
              ),
            ),
            icon: const Icon(Icons.show_chart, color: Colors.white),
            label: const Text(
              'LIHAT REKAP LENGKAP',
              style: TextStyle(
                color: Colors.white,
                fontWeight: FontWeight.bold,
              ),
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildBeritaTerbaru() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            const Row(
              children: [
                Icon(
                  Icons.newspaper_rounded,
                  size: 16,
                  color: Color(0xFF64748B),
                ),
                SizedBox(width: 8),
                Text(
                  'WARTA & BERITA TERBARU',
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.bold,
                    color: Color(0xFF64748B),
                    letterSpacing: 0.8,
                  ),
                ),
              ],
            ),
            InkWell(
              onTap: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(
                    builder: (_) => BeritaScreen(api: widget.api),
                  ),
                );
              },
              borderRadius: BorderRadius.circular(12),
              child: const Padding(
                padding: EdgeInsets.symmetric(horizontal: 6, vertical: 4),
                child: Row(
                  children: [
                    Text(
                      'Lihat Semua',
                      style: TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w600,
                        color: Color(0xFF0F766E),
                      ),
                    ),
                    SizedBox(width: 2),
                    Icon(
                      Icons.chevron_right_rounded,
                      size: 16,
                      color: Color(0xFF0F766E),
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
        const SizedBox(height: 12),
        if (_loadingBerita && _beritaTerbaru.isEmpty)
          Container(
            height: 220,
            alignment: Alignment.center,
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
            ),
            child: const CircularProgressIndicator(
              strokeWidth: 2,
              valueColor: AlwaysStoppedAnimation<Color>(Color(0xFF0F766E)),
            ),
          )
        else if (_beritaTerbaru.isEmpty)
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
              border: Border.all(color: Colors.grey.shade200),
            ),
            child: Center(
              child: Column(
                children: [
                  Icon(
                    Icons.newspaper_outlined,
                    size: 36,
                    color: Colors.grey.shade400,
                  ),
                  const SizedBox(height: 8),
                  Text(
                    'Belum ada warta berita terbaru',
                    style: TextStyle(fontSize: 12, color: Colors.grey.shade600),
                  ),
                ],
              ),
            ),
          )
        else
          SizedBox(
            height: 250,
            child: ListView.separated(
              scrollDirection: Axis.horizontal,
              clipBehavior: Clip.none,
              itemCount: _beritaTerbaru.length,
              separatorBuilder: (_, __) => const SizedBox(width: 14),
              itemBuilder: (context, index) {
                final item = _beritaTerbaru[index] as Map<String, dynamic>;
                return _buildBeritaCardHorizontal(item);
              },
            ),
          ),
      ],
    );
  }

  Widget _buildBeritaCardHorizontal(Map<String, dynamic> item) {
    final judul = item['judul']?.toString() ?? '-';
    final kategori = item['kategori']?.toString() ?? 'Warta Patas';
    final tanggal = item['tanggal']?.toString() ?? '';
    final penulis = item['penulis']?.toString() ?? 'SMAN 4 Tasikmalaya';
    final gambarUrl = item['gambar_url']?.toString() ??
        'https://sman4-tsm.sch.id/assets/web/berita1.jpg';
    final dibaca = item['dibaca']?.toString() ?? '0';

    return InkWell(
      onTap: () {
        Navigator.push(
          context,
          MaterialPageRoute(
            builder: (_) => BeritaDetailScreen(item: item, api: widget.api),
          ),
        );
      },
      borderRadius: BorderRadius.circular(16),
      child: Container(
        width: 250,
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: const Color(0xFFF1F5F9)),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.04),
              blurRadius: 10,
              offset: const Offset(0, 3),
            ),
          ],
        ),
        clipBehavior: Clip.antiAlias,
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Thumbnail with badge
            Stack(
              children: [
                CachedNetworkImage(
                  imageUrl: gambarUrl,
                  height: 125,
                  width: double.infinity,
                  fit: BoxFit.cover,
                  placeholder: (context, url) => Container(
                    height: 125,
                    color: const Color(0xFFF1F5F9),
                    child: const Center(
                      child: CircularProgressIndicator(strokeWidth: 2),
                    ),
                  ),
                  errorWidget: (context, url, error) => Container(
                    height: 125,
                    color: const Color(0xFFF1F5F9),
                    child: const Icon(
                      Icons.image_not_supported_outlined,
                      color: Color(0xFF94A3B8),
                    ),
                  ),
                ),
                Positioned(
                  top: 8,
                  left: 8,
                  child: Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 8,
                      vertical: 3,
                    ),
                    decoration: BoxDecoration(
                      color: const Color(0xFF0F766E).withValues(alpha: 0.9),
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: Text(
                      kategori,
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 10,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),
                ),
              ],
            ),
            // Info
            Padding(
              padding: const EdgeInsets.all(10),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      const Icon(
                        Icons.calendar_today,
                        size: 10,
                        color: Color(0xFF94A3B8),
                      ),
                      const SizedBox(width: 4),
                      Expanded(
                        child: Text(
                          tanggal.isNotEmpty ? tanggal : penulis,
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(
                            fontSize: 10,
                            color: Color(0xFF94A3B8),
                            fontWeight: FontWeight.w500,
                          ),
                        ),
                      ),
                      const SizedBox(width: 4),
                      const Icon(
                        Icons.remove_red_eye_outlined,
                        size: 11,
                        color: Color(0xFF94A3B8),
                      ),
                      const SizedBox(width: 2),
                      Text(
                        '$dibaca hits',
                        style: const TextStyle(
                          fontSize: 10,
                          color: Color(0xFF94A3B8),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 6),
                  Text(
                    judul,
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                      fontSize: 12,
                      fontWeight: FontWeight.bold,
                      color: Color(0xFF1E293B),
                      height: 1.25,
                    ),
                  ),
                  const SizedBox(height: 8),
                  const Row(
                    children: [
                      Text(
                        'Baca Lengkap',
                        style: TextStyle(
                          fontSize: 11,
                          fontWeight: FontWeight.w600,
                          color: Color(0xFF0F766E),
                        ),
                      ),
                      SizedBox(width: 2),
                      Icon(
                        Icons.arrow_forward_rounded,
                        size: 13,
                        color: Color(0xFF0F766E),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _RealtimeClock extends StatelessWidget {
  const _RealtimeClock({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return StreamBuilder(
      stream: Stream.periodic(const Duration(seconds: 1)),
      builder: (context, snapshot) {
        final now = DateTime.now();
        final List<String> hari = [
          'Senin',
          'Selasa',
          'Rabu',
          'Kamis',
          'Jumat',
          'Sabtu',
          'Minggu',
        ];
        final String hariIni = hari[now.weekday - 1];
        final formattedTime =
            '${now.hour.toString().padLeft(2, '0')}:${now.minute.toString().padLeft(2, '0')}:${now.second.toString().padLeft(2, '0')}';
        return Row(
          children: [
            const Icon(Icons.access_time, color: Colors.white70, size: 12),
            const SizedBox(width: 4),
            Text(
              '$hariIni, $formattedTime',
              style: TextStyle(
                color: Colors.white.withValues(alpha: 0.8),
                fontSize: 11,
                fontWeight: FontWeight.w500,
              ),
            ),
          ],
        );
      },
    );
  }
}
