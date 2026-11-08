import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:intl/intl.dart';
import 'package:file_picker/file_picker.dart';
import 'package:url_launcher/url_launcher.dart';

import '../../core/api_service.dart';
import '../../core/app_theme.dart';
import 'materi_respon_list_screen.dart';

class MateriListScreen extends StatefulWidget {
  final ApiService api;
  final dynamic jadwalInfo;

  const MateriListScreen({super.key, required this.api, required this.jadwalInfo});

  @override
  State<MateriListScreen> createState() => _MateriListScreenState();
}

class _MateriListScreenState extends State<MateriListScreen> {
  bool _isLoading = true;
  List<dynamic> _materiList = [];
  List<String> _bankCp = [];
  List<String> _bankTp = [];
  String? _errorMessage;

  @override
  void initState() {
    super.initState();
    _fetchMateri();
  }

  @override
  void reassemble() {
    super.reassemble();
    _fetchMateri();
  }

  Future<void> _fetchMateri() async {
    try {
      final res = await widget.api.getMateriGuruFull(widget.jadwalInfo['id'].toString());
      if (!mounted) return;
      setState(() {
        _materiList = (res['data'] as List<dynamic>?) ?? [];
        _bankCp = List<String>.from((res['bank_cp'] as List<dynamic>?) ?? []);
        _bankTp = List<String>.from((res['bank_tp'] as List<dynamic>?) ?? []);
        _errorMessage = null;
        _isLoading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _errorMessage = e.toString().replaceFirst('Exception: ', '');
        _isLoading = false;
      });
    }
  }

  Future<void> _toggleStatus(dynamic materi) async {
    try {
      final id = int.tryParse(materi['id'].toString()) ?? 0;
      final res = await widget.api.toggleMateriStatusGuru(id);
      if (res['success'] == true) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(res['message'] ?? 'Status berhasil diubah'),
            backgroundColor: const Color(0xFF0F766E),
            behavior: SnackBarBehavior.floating,
          ),
        );
        _fetchMateri();
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Gagal mengubah status: ${e.toString().replaceFirst('Exception: ', '')}'),
          backgroundColor: Colors.red.shade700,
          behavior: SnackBarBehavior.floating,
        ),
      );
    }
  }

  Future<void> _confirmDelete(dynamic materi) async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
        title: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                color: Colors.red.shade50,
                shape: BoxShape.circle,
              ),
              child: Icon(Icons.delete_outline_rounded, color: Colors.red.shade700),
            ),
            const SizedBox(width: 12),
            const Text('Hapus Materi', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 18)),
          ],
        ),
        content: Text(
          'Apakah Anda yakin ingin menghapus materi "${materi['judul']}"?\nSeluruh file dan respon siswa pada materi ini juga akan terhapus.',
          style: const TextStyle(color: Colors.black87, fontSize: 14),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Batal', style: TextStyle(color: Colors.grey)),
          ),
          ElevatedButton(
            style: ElevatedButton.styleFrom(
              backgroundColor: Colors.red.shade600,
              foregroundColor: Colors.white,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            ),
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Hapus'),
          ),
        ],
      ),
    );

    if (confirm == true) {
      try {
        final id = int.tryParse(materi['id'].toString()) ?? 0;
        final res = await widget.api.hapusMateriGuru(id);
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(res['message'] ?? 'Materi berhasil dihapus'),
              backgroundColor: const Color(0xFF0F766E),
              behavior: SnackBarBehavior.floating,
            ),
          );
          _fetchMateri();
        }
      } catch (e) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('Gagal menghapus: ${e.toString().replaceFirst('Exception: ', '')}'),
              backgroundColor: Colors.red.shade700,
              behavior: SnackBarBehavior.floating,
            ),
          );
        }
      }
    }
  }

  void _showFormMateriModal({Map<String, dynamic>? materiEdit}) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => _FormMateriSheet(
        api: widget.api,
        jadwalInfo: widget.jadwalInfo,
        materiEdit: materiEdit,
        bankCp: _bankCp,
        bankTp: _bankTp,
        onSaved: () {
          _fetchMateri();
        },
      ),
    );
  }

  void _openFile(String filePath) async {
    final url = Uri.parse('${widget.api.baseUrl}/assets/materi/$filePath');
    try {
      if (await canLaunchUrl(url)) {
        await launchUrl(url, mode: LaunchMode.externalApplication);
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Tidak dapat membuka file')),
        );
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error: $e')),
      );
    }
  }

  void _openVideo(String videoUrl) async {
    final url = Uri.parse(videoUrl);
    try {
      if (await canLaunchUrl(url)) {
        await launchUrl(url, mode: LaunchMode.externalApplication);
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Tidak dapat membuka link video')),
        );
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error: $e')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final namaMapel = widget.jadwalInfo['nama_mapel'] ?? 'Materi';
    final rombelNama = widget.jadwalInfo['rombel_nama'] ?? '';

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              namaMapel,
              style: GoogleFonts.plusJakartaSans(
                fontWeight: FontWeight.bold,
                fontSize: 18,
                color: Colors.white,
              ),
            ),
            if (rombelNama.isNotEmpty)
              Text(
                'Kelas: $rombelNama',
                style: GoogleFonts.plusJakartaSans(
                  fontWeight: FontWeight.w500,
                  fontSize: 12,
                  color: Colors.white.withValues(alpha: 0.85),
                ),
              ),
          ],
        ),
        backgroundColor: const Color(0xFF0F766E),
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_ios_new_rounded, color: Colors.white, size: 20),
          onPressed: () => Navigator.pop(context),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded, color: Colors.white),
            tooltip: 'Segarkan',
            onPressed: () {
              setState(() => _isLoading = true);
              _fetchMateri();
            },
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _showFormMateriModal(),
        backgroundColor: const Color(0xFF0F766E),
        foregroundColor: Colors.white,
        elevation: 4,
        icon: const Icon(Icons.add_rounded, size: 22),
        label: Text(
          'Tambah Materi',
          style: GoogleFonts.plusJakartaSans(
            fontWeight: FontWeight.w700,
            fontSize: 14,
          ),
        ),
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    if (_isLoading) {
      return const Center(
        child: CircularProgressIndicator(
          color: Color(0xFF0F766E),
        ),
      );
    }

    if (_errorMessage != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(28.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Container(
                padding: const EdgeInsets.all(18),
                decoration: BoxDecoration(
                  color: Colors.red.shade50,
                  shape: BoxShape.circle,
                ),
                child: Icon(Icons.error_outline_rounded, size: 54, color: Colors.red.shade600),
              ),
              const SizedBox(height: 18),
              Text(
                'Gagal Memuat Materi',
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 18,
                  fontWeight: FontWeight.bold,
                  color: const Color(0xFF1E293B),
                ),
              ),
              const SizedBox(height: 8),
              Text(
                _errorMessage!,
                textAlign: TextAlign.center,
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 14,
                  color: const Color(0xFF64748B),
                ),
              ),
              const SizedBox(height: 24),
              ElevatedButton.icon(
                onPressed: () {
                  setState(() {
                    _isLoading = true;
                    _errorMessage = null;
                  });
                  _fetchMateri();
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF0F766E),
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                ),
                icon: const Icon(Icons.refresh_rounded, size: 18),
                label: const Text('Coba Lagi', style: TextStyle(fontWeight: FontWeight.w600)),
              ),
            ],
          ),
        ),
      );
    }

    if (_materiList.isEmpty) {
      return Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(32),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Container(
                width: 100,
                height: 100,
                decoration: BoxDecoration(
                  color: const Color(0xFF0F766E).withValues(alpha: 0.08),
                  shape: BoxShape.circle,
                ),
                child: const Icon(
                  Icons.menu_book_rounded,
                  size: 48,
                  color: Color(0xFF0F766E),
                ),
              ),
              const SizedBox(height: 20),
              Text(
                'Belum Ada Materi',
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 18,
                  fontWeight: FontWeight.bold,
                  color: const Color(0xFF1E293B),
                ),
              ),
              const SizedBox(height: 8),
              Text(
                'Anda belum mengunggah materi pelajaran untuk kelas ini. Klik tombol di bawah untuk mulai mempublikasikan materi pertama.',
                textAlign: TextAlign.center,
                style: GoogleFonts.plusJakartaSans(
                  fontSize: 13,
                  color: const Color(0xFF64748B),
                  height: 1.5,
                ),
              ),
              const SizedBox(height: 24),
              ElevatedButton.icon(
                onPressed: () => _showFormMateriModal(),
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF0F766E),
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 13),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                  elevation: 2,
                ),
                icon: const Icon(Icons.add_rounded, size: 20),
                label: Text(
                  'Buat Materi Baru',
                  style: GoogleFonts.plusJakartaSans(fontWeight: FontWeight.w700),
                ),
              ),
            ],
          ),
        ),
      );
    }

    return RefreshIndicator(
      color: const Color(0xFF0F766E),
      onRefresh: () async => _fetchMateri(),
      child: ListView.builder(
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 96),
        itemCount: _materiList.length,
        itemBuilder: (context, index) {
          final materi = _materiList[index];
          final rawStatus = materi['status'];
          final bool isAktif = rawStatus == 1 || rawStatus == '1' || rawStatus == 'Aktif';

          final totalRespon = materi['total_respon']?.toString() ?? '0';
          final hasFile = materi['file_path'] != null && materi['file_path'].toString().isNotEmpty;
          final hasVideo = materi['link_video'] != null && materi['link_video'].toString().isNotEmpty;
          final cp = materi['kd']?.toString() ?? '';
          final tp = materi['tp']?.toString() ?? '';

          return Container(
            margin: const EdgeInsets.only(bottom: 14),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(20),
              border: Border.all(color: const Color(0xFFE2E8F0)),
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
              borderRadius: BorderRadius.circular(20),
              child: InkWell(
                borderRadius: BorderRadius.circular(20),
                onTap: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => MateriResponListScreen(
                        api: widget.api,
                        materiInfo: materi,
                        jadwalInfo: widget.jadwalInfo,
                      ),
                    ),
                  ).then((_) => _fetchMateri());
                },
                child: Padding(
                  padding: const EdgeInsets.all(18.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Header Row: Status Badge & Options Menu
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          // Status Pill
                          InkWell(
                            onTap: () => _toggleStatus(materi),
                            borderRadius: BorderRadius.circular(20),
                            child: Container(
                              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                              decoration: BoxDecoration(
                                color: isAktif
                                    ? const Color(0xFF10B981).withValues(alpha: 0.12)
                                    : const Color(0xFF64748B).withValues(alpha: 0.12),
                                borderRadius: BorderRadius.circular(20),
                                border: Border.all(
                                  color: isAktif
                                      ? const Color(0xFF10B981).withValues(alpha: 0.3)
                                      : Colors.grey.shade400,
                                ),
                              ),
                              child: Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Icon(
                                    isAktif ? Icons.check_circle_rounded : Icons.pause_circle_outline_rounded,
                                    size: 13,
                                    color: isAktif ? const Color(0xFF059669) : const Color(0xFF64748B),
                                  ),
                                  const SizedBox(width: 5),
                                  Text(
                                    isAktif ? 'Aktif (Terbit)' : 'Nonaktif',
                                    style: TextStyle(
                                      color: isAktif ? const Color(0xFF059669) : const Color(0xFF64748B),
                                      fontWeight: FontWeight.w700,
                                      fontSize: 11,
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                          // Popup Options
                          PopupMenuButton<String>(
                            icon: const Icon(Icons.more_horiz_rounded, color: Color(0xFF64748B)),
                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
                            onSelected: (val) {
                              if (val == 'edit') {
                                _showFormMateriModal(materiEdit: materi);
                              } else if (val == 'toggle') {
                                _toggleStatus(materi);
                              } else if (val == 'delete') {
                                _confirmDelete(materi);
                              } else if (val == 'file' && hasFile) {
                                _openFile(materi['file_path'].toString());
                              } else if (val == 'video' && hasVideo) {
                                _openVideo(materi['link_video'].toString());
                              } else if (val == 'respon') {
                                Navigator.push(
                                  context,
                                  MaterialPageRoute(
                                    builder: (context) => MateriResponListScreen(
                                      api: widget.api,
                                      materiInfo: materi,
                                      jadwalInfo: widget.jadwalInfo,
                                    ),
                                  ),
                                ).then((_) => _fetchMateri());
                              }
                            },
                            itemBuilder: (ctx) => [
                              const PopupMenuItem(
                                value: 'respon',
                                child: Row(
                                  children: [
                                    Icon(Icons.forum_outlined, size: 18, color: Color(0xFF0F766E)),
                                    SizedBox(width: 10),
                                    Text('Lihat Respon Siswa'),
                                  ],
                                ),
                              ),
                              const PopupMenuItem(
                                value: 'edit',
                                child: Row(
                                  children: [
                                    Icon(Icons.edit_outlined, size: 18, color: Colors.blue),
                                    SizedBox(width: 10),
                                    Text('Edit Materi'),
                                  ],
                                ),
                              ),
                              PopupMenuItem(
                                value: 'toggle',
                                child: Row(
                                  children: [
                                    Icon(
                                      isAktif ? Icons.visibility_off_outlined : Icons.visibility_outlined,
                                      size: 18,
                                      color: isAktif ? Colors.orange : Colors.green,
                                    ),
                                    SizedBox(width: 10),
                                    Text(isAktif ? 'Sembunyikan dari Siswa' : 'Aktifkan Materi'),
                                  ],
                                ),
                              ),
                              if (hasFile)
                                const PopupMenuItem(
                                  value: 'file',
                                  child: Row(
                                    children: [
                                      Icon(Icons.file_present_rounded, size: 18, color: Colors.indigo),
                                      SizedBox(width: 10),
                                      Text('Buka File Lampiran'),
                                    ],
                                  ),
                                ),
                              if (hasVideo)
                                const PopupMenuItem(
                                  value: 'video',
                                  child: Row(
                                    children: [
                                      Icon(Icons.play_circle_outline_rounded, size: 18, color: Colors.red),
                                      SizedBox(width: 10),
                                      Text('Buka Link Video'),
                                    ],
                                  ),
                                ),
                              const PopupMenuDivider(),
                              const PopupMenuItem(
                                value: 'delete',
                                child: Row(
                                  children: [
                                    Icon(Icons.delete_outline_rounded, size: 18, color: Colors.red),
                                    SizedBox(width: 10),
                                    Text('Hapus Materi', style: TextStyle(color: Colors.red)),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),

                      const SizedBox(height: 10),

                      // Title
                      Text(
                        materi['judul'] ?? 'Materi Pembelajaran',
                        style: GoogleFonts.plusJakartaSans(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: const Color(0xFF0F172A),
                          height: 1.3,
                        ),
                      ),

                      // CP / TP preview
                      if (cp.isNotEmpty || tp.isNotEmpty) ...[
                        const SizedBox(height: 8),
                        if (cp.isNotEmpty)
                          Padding(
                            padding: const EdgeInsets.only(bottom: 4),
                            child: Text(
                              'CP: $cp',
                              maxLines: 2,
                              overflow: TextOverflow.ellipsis,
                              style: GoogleFonts.plusJakartaSans(
                                fontSize: 12,
                                color: const Color(0xFF64748B),
                                height: 1.3,
                              ),
                            ),
                          ),
                        if (tp.isNotEmpty)
                          Text(
                            'TP: $tp',
                            maxLines: 2,
                            overflow: TextOverflow.ellipsis,
                            style: GoogleFonts.plusJakartaSans(
                              fontSize: 12,
                              color: const Color(0xFF64748B),
                              height: 1.3,
                            ),
                          ),
                      ],

                      const SizedBox(height: 14),

                      // Attachment and Badges Row
                      Wrap(
                        spacing: 8,
                        runSpacing: 8,
                        crossAxisAlignment: WrapCrossAlignment.center,
                        children: [
                          // Respon Badge
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                            decoration: BoxDecoration(
                              color: const Color(0xFF0F766E).withValues(alpha: 0.08),
                              borderRadius: BorderRadius.circular(12),
                            ),
                            child: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                const Icon(Icons.chat_bubble_outline_rounded, size: 13, color: Color(0xFF0F766E)),
                                const SizedBox(width: 5),
                                Text(
                                  '$totalRespon Respon',
                                  style: GoogleFonts.plusJakartaSans(
                                    fontSize: 11,
                                    fontWeight: FontWeight.w700,
                                    color: const Color(0xFF0F766E),
                                  ),
                                ),
                              ],
                            ),
                          ),

                          // File Badge
                          if (hasFile)
                            InkWell(
                              onTap: () => _openFile(materi['file_path'].toString()),
                              borderRadius: BorderRadius.circular(12),
                              child: Container(
                                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                decoration: BoxDecoration(
                                  color: Colors.blue.withValues(alpha: 0.1),
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                child: Row(
                                  mainAxisSize: MainAxisSize.min,
                                  children: [
                                    const Icon(Icons.attachment_rounded, size: 13, color: Colors.blue),
                                    const SizedBox(width: 4),
                                    Text(
                                      'Dokumen',
                                      style: GoogleFonts.plusJakartaSans(
                                        fontSize: 11,
                                        fontWeight: FontWeight.w600,
                                        color: Colors.blue.shade700,
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            ),

                          // Video Badge
                          if (hasVideo)
                            InkWell(
                              onTap: () => _openVideo(materi['link_video'].toString()),
                              borderRadius: BorderRadius.circular(12),
                              child: Container(
                                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                decoration: BoxDecoration(
                                  color: Colors.red.withValues(alpha: 0.1),
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                child: Row(
                                  mainAxisSize: MainAxisSize.min,
                                  children: [
                                    const Icon(Icons.play_circle_fill_rounded, size: 13, color: Colors.red),
                                    const SizedBox(width: 4),
                                    Text(
                                      'Video',
                                      style: GoogleFonts.plusJakartaSans(
                                        fontSize: 11,
                                        fontWeight: FontWeight.w600,
                                        color: Colors.red.shade700,
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            ),

                          // Date
                          Row(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              const Icon(Icons.access_time_rounded, size: 12, color: Color(0xFF94A3B8)),
                              const SizedBox(width: 4),
                              Text(
                                _formatDate(materi['created_at']),
                                style: GoogleFonts.plusJakartaSans(
                                  fontSize: 11,
                                  color: const Color(0xFF94A3B8),
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ),
          );
        },
      ),
    );
  }

  String _formatDate(dynamic dateString) {
    if (dateString == null || dateString.toString().isEmpty) {
      return '-';
    }
    try {
      final date = DateTime.parse(dateString.toString());
      return DateFormat('dd MMM yyyy, HH:mm').format(date);
    } catch (e) {
      return dateString.toString();
    }
  }
}

// ============================================================================
// FORM MATERI BOTTOM SHEET (TAMBAH / EDIT)
// ============================================================================

class _FormMateriSheet extends StatefulWidget {
  final ApiService api;
  final dynamic jadwalInfo;
  final Map<String, dynamic>? materiEdit;
  final List<String> bankCp;
  final List<String> bankTp;
  final VoidCallback onSaved;

  const _FormMateriSheet({
    required this.api,
    required this.jadwalInfo,
    this.materiEdit,
    required this.bankCp,
    required this.bankTp,
    required this.onSaved,
  });

  @override
  State<_FormMateriSheet> createState() => _FormMateriSheetState();
}

class _FormMateriSheetState extends State<_FormMateriSheet> {
  final _formKey = GlobalKey<FormState>();

  late TextEditingController _judulController;
  late TextEditingController _deskripsiController;
  late TextEditingController _cpController;
  late TextEditingController _tpController;
  late TextEditingController _videoController;

  bool _isAktif = true;
  PlatformFile? _selectedFile;
  String? _existingFilePath;
  bool _isSubmitting = false;

  @override
  void initState() {
    super.initState();
    final edit = widget.materiEdit;

    _judulController = TextEditingController(text: edit?['judul']?.toString() ?? '');
    _deskripsiController = TextEditingController(text: edit?['deskripsi']?.toString() ?? '');
    _cpController = TextEditingController(text: edit?['kd']?.toString() ?? '');
    _tpController = TextEditingController(text: edit?['tp']?.toString() ?? '');
    _videoController = TextEditingController(text: edit?['link_video']?.toString() ?? '');

    if (edit != null) {
      final s = edit['status'];
      _isAktif = s == 1 || s == '1' || s == 'Aktif';
      _existingFilePath = edit['file_path']?.toString();
    }
  }

  @override
  void dispose() {
    _judulController.dispose();
    _deskripsiController.dispose();
    _cpController.dispose();
    _tpController.dispose();
    _videoController.dispose();
    super.dispose();
  }

  Future<void> _pickFile() async {
    try {
      FilePickerResult? result = await FilePicker.pickFiles(
        type: FileType.custom,
        allowedExtensions: ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'zip'],
        withData: true,
      );

      if (result != null && result.files.isNotEmpty) {
        setState(() {
          _selectedFile = result.files.first;
        });
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Gagal memilih file: $e')),
      );
    }
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() => _isSubmitting = true);

    try {
      final Map<String, dynamic> payload = {
        'jadwal_id': widget.jadwalInfo['id'],
        'judul': _judulController.text.trim(),
        'deskripsi': _deskripsiController.text.trim(),
        'kd': _cpController.text.trim(),
        'tp': _tpController.text.trim(),
        'link_video': _videoController.text.trim(),
        'status': _isAktif ? 1 : 0,
      };

      if (widget.materiEdit != null && widget.materiEdit!['id'] != null) {
        payload['id'] = widget.materiEdit!['id'];
      }

      if (_selectedFile != null && _selectedFile!.bytes != null) {
        payload['file_base64'] = base64Encode(_selectedFile!.bytes!);
        payload['file_name'] = _selectedFile!.name;
      }

      final res = await widget.api.simpanMateriGuru(payload);

      if (res['success'] == true) {
        if (!mounted) return;
        Navigator.pop(context);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(res['message'] ?? 'Materi berhasil disimpan'),
            backgroundColor: const Color(0xFF0F766E),
            behavior: SnackBarBehavior.floating,
          ),
        );
        widget.onSaved();
      } else {
        throw Exception(res['message'] ?? 'Gagal menyimpan materi');
      }
    } catch (e) {
      if (!mounted) return;
      setState(() => _isSubmitting = false);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Gagal: ${e.toString().replaceFirst('Exception: ', '')}'),
          backgroundColor: Colors.red.shade700,
          behavior: SnackBarBehavior.floating,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final isEditing = widget.materiEdit != null;
    final bottomInset = MediaQuery.of(context).viewInsets.bottom;

    return Container(
      constraints: BoxConstraints(
        maxHeight: MediaQuery.of(context).size.height * 0.9,
      ),
      padding: EdgeInsets.only(bottom: bottomInset),
      decoration: const BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.vertical(top: Radius.circular(28)),
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          // Drag handle
          Center(
            child: Container(
              margin: const EdgeInsets.only(top: 12, bottom: 8),
              width: 44,
              height: 5,
              decoration: BoxDecoration(
                color: const Color(0xFFCBD5E1),
                borderRadius: BorderRadius.circular(10),
              ),
            ),
          ),

          // Header
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
            child: Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: const Color(0xFF0F766E).withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(14),
                  ),
                  child: Icon(
                    isEditing ? Icons.edit_note_rounded : Icons.post_add_rounded,
                    color: const Color(0xFF0F766E),
                    size: 24,
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        isEditing ? 'Edit Materi Pelajaran' : 'Tambah Materi Baru',
                        style: GoogleFonts.plusJakartaSans(
                          fontWeight: FontWeight.bold,
                          fontSize: 17,
                          color: const Color(0xFF0F172A),
                        ),
                      ),
                      Text(
                        '${widget.jadwalInfo['nama_mapel']} • ${widget.jadwalInfo['rombel_nama'] ?? ''}',
                        style: GoogleFonts.plusJakartaSans(
                          fontSize: 12,
                          color: const Color(0xFF64748B),
                        ),
                      ),
                    ],
                  ),
                ),
                IconButton(
                  icon: const Icon(Icons.close_rounded, color: Color(0xFF64748B)),
                  onPressed: () => Navigator.pop(context),
                ),
              ],
            ),
          ),

          const Divider(height: 1),

          // Scrollable Form
          Flexible(
            child: Form(
              key: _formKey,
              child: ListView(
                padding: const EdgeInsets.all(20),
                children: [
                  // Judul
                  _buildLabel('Judul Materi', isRequired: true),
                  TextFormField(
                    controller: _judulController,
                    textInputAction: TextInputAction.next,
                    decoration: _inputDecoration('Contoh: Topologi Jaringan Komputer'),
                    validator: (v) {
                      if (v == null || v.trim().isEmpty) {
                        return 'Judul materi wajib diisi';
                      }
                      return null;
                    },
                  ),

                  const SizedBox(height: 16),

                  // CP
                  _buildLabel('Capaian Pembelajaran (CP / KD)'),
                  TextFormField(
                    controller: _cpController,
                    maxLines: 2,
                    decoration: _inputDecoration('Tuliskan CP atau pilih dari bank...'),
                  ),
                  if (widget.bankCp.isNotEmpty) ...[
                    const SizedBox(height: 6),
                    SizedBox(
                      height: 32,
                      child: ListView.separated(
                        scrollDirection: Axis.horizontal,
                        itemCount: widget.bankCp.length,
                        separatorBuilder: (_, __) => const SizedBox(width: 6),
                        itemBuilder: (ctx, i) {
                          final cp = widget.bankCp[i];
                          return ActionChip(
                            label: Text(
                              cp,
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                              style: const TextStyle(fontSize: 11),
                            ),
                            backgroundColor: const Color(0xFFF1F5F9),
                            onPressed: () {
                              setState(() {
                                _cpController.text = cp;
                              });
                            },
                          );
                        },
                      ),
                    ),
                  ],

                  const SizedBox(height: 16),

                  // TP
                  _buildLabel('Tujuan Pembelajaran (TP)'),
                  TextFormField(
                    controller: _tpController,
                    maxLines: 2,
                    decoration: _inputDecoration('Tuliskan TP atau pilih dari bank...'),
                  ),
                  if (widget.bankTp.isNotEmpty) ...[
                    const SizedBox(height: 6),
                    SizedBox(
                      height: 32,
                      child: ListView.separated(
                        scrollDirection: Axis.horizontal,
                        itemCount: widget.bankTp.length,
                        separatorBuilder: (_, __) => const SizedBox(width: 6),
                        itemBuilder: (ctx, i) {
                          final tp = widget.bankTp[i];
                          return ActionChip(
                            label: Text(
                              tp,
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                              style: const TextStyle(fontSize: 11),
                            ),
                            backgroundColor: const Color(0xFFF1F5F9),
                            onPressed: () {
                              setState(() {
                                _tpController.text = tp;
                              });
                            },
                          );
                        },
                      ),
                    ),
                  ],

                  const SizedBox(height: 16),

                  // Deskripsi
                  _buildLabel('Isi Materi / Petunjuk Belajar'),
                  TextFormField(
                    controller: _deskripsiController,
                    maxLines: 4,
                    decoration: _inputDecoration('Tuliskan petunjuk pembelajaran atau pertanyaan tugas untuk siswa...'),
                  ),

                  const SizedBox(height: 16),

                  // Link Video
                  _buildLabel('Link Video Tambahan (Opsional)'),
                  TextFormField(
                    controller: _videoController,
                    decoration: _inputDecoration('https://youtube.com/...').copyWith(
                      prefixIcon: const Icon(Icons.play_circle_outline_rounded, color: Color(0xFF0F766E), size: 20),
                    ),
                  ),

                  const SizedBox(height: 16),

                  // Lampiran Dokumen
                  _buildLabel('Lampiran Dokumen (PDF, PPT, DOC, ZIP)'),
                  Container(
                    padding: const EdgeInsets.all(14),
                    decoration: BoxDecoration(
                      color: const Color(0xFFF8FAFC),
                      borderRadius: BorderRadius.circular(16),
                      border: Border.all(color: const Color(0xFFE2E8F0)),
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        if (_selectedFile != null) ...[
                          Row(
                            children: [
                              Container(
                                padding: const EdgeInsets.all(8),
                                decoration: BoxDecoration(
                                  color: Colors.blue.shade50,
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                child: Icon(Icons.insert_drive_file_rounded, color: Colors.blue.shade700, size: 20),
                              ),
                              const SizedBox(width: 10),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      _selectedFile!.name,
                                      style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13),
                                      maxLines: 1,
                                      overflow: TextOverflow.ellipsis,
                                    ),
                                    Text(
                                      '${(_selectedFile!.size / 1024).toStringAsFixed(1)} KB (File Baru)',
                                      style: TextStyle(color: Colors.grey.shade600, fontSize: 11),
                                    ),
                                  ],
                                ),
                              ),
                              IconButton(
                                icon: const Icon(Icons.close_rounded, size: 18, color: Colors.red),
                                onPressed: () {
                                  setState(() => _selectedFile = null);
                                },
                              ),
                            ],
                          ),
                        ] else if (_existingFilePath != null && _existingFilePath!.isNotEmpty) ...[
                          Row(
                            children: [
                              Container(
                                padding: const EdgeInsets.all(8),
                                decoration: BoxDecoration(
                                  color: Colors.green.shade50,
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                child: Icon(Icons.check_circle_outline_rounded, color: Colors.green.shade700, size: 20),
                              ),
                              const SizedBox(width: 10),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      _existingFilePath!,
                                      style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13),
                                      maxLines: 1,
                                      overflow: TextOverflow.ellipsis,
                                    ),
                                    Text(
                                      'File lampiran tersimpan di server',
                                      style: TextStyle(color: Colors.grey.shade600, fontSize: 11),
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ),
                          const SizedBox(height: 10),
                        ],
                        OutlinedButton.icon(
                          onPressed: _pickFile,
                          style: OutlinedButton.styleFrom(
                            foregroundColor: const Color(0xFF0F766E),
                            side: const BorderSide(color: Color(0xFF0F766E)),
                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
                          ),
                          icon: const Icon(Icons.upload_file_rounded, size: 18),
                          label: Text(
                            _selectedFile != null || (_existingFilePath != null && _existingFilePath!.isNotEmpty)
                                ? 'Ganti File Lampiran'
                                : 'Pilih File dari HP',
                            style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 13),
                          ),
                        ),
                      ],
                    ),
                  ),

                  const SizedBox(height: 16),

                  // Switch Status Aktif
                  Container(
                    decoration: BoxDecoration(
                      color: const Color(0xFFF8FAFC),
                      borderRadius: BorderRadius.circular(16),
                      border: Border.all(color: const Color(0xFFE2E8F0)),
                    ),
                    child: SwitchListTile(
                      contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
                      title: Text(
                        'Status Materi Aktif',
                        style: GoogleFonts.plusJakartaSans(
                          fontWeight: FontWeight.w700,
                          fontSize: 14,
                          color: const Color(0xFF0F172A),
                        ),
                      ),
                      subtitle: Text(
                        _isAktif
                            ? 'Materi dapat langsung dilihat dan direspon oleh siswa.'
                            : 'Materi disimpan sebagai draf (disembunyikan dari siswa).',
                        style: GoogleFonts.plusJakartaSans(
                          fontSize: 12,
                          color: const Color(0xFF64748B),
                        ),
                      ),
                      activeColor: const Color(0xFF0F766E),
                      value: _isAktif,
                      onChanged: (val) {
                        setState(() => _isAktif = val);
                      },
                    ),
                  ),

                  const SizedBox(height: 24),

                  // Submit Button
                  ElevatedButton(
                    onPressed: _isSubmitting ? null : _submit,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: const Color(0xFF0F766E),
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 15),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                      elevation: 2,
                    ),
                    child: _isSubmitting
                        ? const SizedBox(
                            height: 22,
                            width: 22,
                            child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2.5),
                          )
                        : Text(
                            isEditing ? 'Simpan Perubahan' : 'Terbitkan Materi Sekarang',
                            style: GoogleFonts.plusJakartaSans(
                              fontWeight: FontWeight.w700,
                              fontSize: 15,
                            ),
                          ),
                  ),

                  const SizedBox(height: 12),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildLabel(String label, {bool isRequired = false}) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 6.0),
      child: RichText(
        text: TextSpan(
          text: label,
          style: GoogleFonts.plusJakartaSans(
            fontSize: 13,
            fontWeight: FontWeight.w700,
            color: const Color(0xFF334155),
          ),
          children: [
            if (isRequired)
              const TextSpan(
                text: ' *',
                style: TextStyle(color: Colors.red, fontWeight: FontWeight.bold),
              ),
          ],
        ),
      ),
    );
  }

  InputDecoration _inputDecoration(String hint) {
    return InputDecoration(
      hintText: hint,
      hintStyle: GoogleFonts.plusJakartaSans(fontSize: 13, color: const Color(0xFF94A3B8)),
      filled: true,
      fillColor: const Color(0xFFF8FAFC),
      contentPadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: Color(0xFFCBD5E1)),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: Color(0xFFE2E8F0)),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: Color(0xFF0F766E), width: 1.5),
      ),
    );
  }
}
