import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class AbsensiMapelScreen extends StatefulWidget {
  final ApiService api;
  final dynamic jadwalInfo;

  const AbsensiMapelScreen({
    super.key,
    required this.api,
    required this.jadwalInfo,
  });

  @override
  State<AbsensiMapelScreen> createState() => _AbsensiMapelScreenState();
}

class _AbsensiMapelScreenState extends State<AbsensiMapelScreen> {
  bool _isLoading = true;
  bool _isSaving = false;
  String? _errorMessage;
  
  Map<String, dynamic> _info = {};
  List<dynamic> _students = [];
  List<dynamic> _masterPelanggaran = [];
  
  // State for form
  final TextEditingController _materiController = TextEditingController();
  final Map<String, String> _attendanceStatus = {}; // nim -> status
  final Map<String, TextEditingController> _keteranganControllers = {}; // nim -> controller
  
  // State for pelanggaran
  final Map<String, String?> _selectedPelanggaran = {}; // nim -> pelanggaran_id (string)
  final Map<String, TextEditingController> _catatanPelanggaranControllers = {}; // nim -> controller

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  @override
  void dispose() {
    _materiController.dispose();
    for (var controller in _keteranganControllers.values) {
      controller.dispose();
    }
    for (var controller in _catatanPelanggaranControllers.values) {
      controller.dispose();
    }
    super.dispose();
  }

  Future<void> _fetchData() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    try {
      final int jadwalId = int.parse(widget.jadwalInfo['id'].toString());
      final data = await widget.api.getSiswaMapel(jadwalId);
      
      setState(() {
        _info = data['info'] ?? {};
        _students = data['students'] ?? [];
        _masterPelanggaran = data['master_pelanggaran'] ?? [];
        
        _materiController.text = _info['materi_today'] ?? '';
        
        // Initialize status and controllers
        for (var student in _students) {
          final nim = student['nim'].toString();
          final status = student['status_absen']?.toString() ?? 'H';
          final ket = student['keterangan']?.toString() ?? '';
          
          _attendanceStatus[nim] = status.isNotEmpty ? status : 'H';
          _keteranganControllers[nim] = TextEditingController(text: ket);
          
          // Initialize pelanggaran state
          _selectedPelanggaran[nim] = null;
          _catatanPelanggaranControllers[nim] = TextEditingController();
        }
        
        _isLoading = false;
      });
    } catch (e) {
      setState(() {
        _errorMessage = e.toString().replaceFirst('Exception: ', '');
        _isLoading = false;
      });
    }
  }

  Future<void> _simpanAbsensi() async {
    setState(() => _isSaving = true);
    
    try {
      List<Map<String, dynamic>> studentsData = [];
      for (var student in _students) {
        final nim = student['nim'].toString();
        studentsData.add({
          'nim': nim,
          'status': _attendanceStatus[nim],
          'keterangan': _keteranganControllers[nim]?.text ?? '',
          'pelanggaran_id': _selectedPelanggaran[nim],
          'pelanggaran_keterangan': _catatanPelanggaranControllers[nim]?.text ?? '',
        });
      }

      final payload = {
        'jadwal_id': _info['id'],
        'mapel_id': _info['mapel_id'],
        'rombel_id': _info['rombel_id'],
        'tanggal': _info['tanggal'],
        'pertemuan_ke': _info['next_meeting'],
        'materi': _materiController.text,
        'students': studentsData,
      };

      await widget.api.simpanAbsensiMapel(payload);
      
      if (!mounted) return;
      
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Absensi berhasil disimpan!'),
          backgroundColor: AppColors.success,
        ),
      );
      
      Navigator.pop(context, true); // Return true to trigger refresh on previous screen
      
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(e.toString().replaceFirst('Exception: ', '')),
          backgroundColor: AppColors.error,
        ),
      );
    } finally {
      if (mounted) setState(() => _isSaving = false);
    }
  }

  Future<void> _selectDate(BuildContext context) async {
    final String currentStr = _info['tanggal'] ?? '';
    DateTime initialDate = DateTime.now();
    if (currentStr.isNotEmpty) {
      try {
        initialDate = DateTime.parse(currentStr);
      } catch (e) {
        // ignore
      }
    }

    final DateTime? picked = await showDatePicker(
      context: context,
      initialDate: initialDate,
      firstDate: DateTime(2000),
      lastDate: DateTime(2101),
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

    if (picked != null && mounted) {
      setState(() {
        // Format to YYYY-MM-DD
        final String formatted = "${picked.year.toString().padLeft(4, '0')}-${picked.month.toString().padLeft(2, '0')}-${picked.day.toString().padLeft(2, '0')}";
        _info['tanggal'] = formatted;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: const Text('Isi Absensi Kelas'),
      ),
      body: _buildBody(),
      floatingActionButton: _isLoading || _errorMessage != null
          ? null
          : FloatingActionButton.extended(
              onPressed: _isSaving ? null : _simpanAbsensi,
              backgroundColor: AppColors.primary,
              icon: _isSaving
                  ? const SizedBox(
                      width: 20,
                      height: 20,
                      child: CircularProgressIndicator(
                        color: Colors.white,
                        strokeWidth: 2,
                      ),
                    )
                  : const Icon(Icons.save, color: Colors.white),
              label: Text(
                _isSaving ? 'Menyimpan...' : 'Simpan Absensi',
                style: const TextStyle(
                  fontWeight: FontWeight.bold,
                  color: Colors.white,
                ),
              ),
            ),
      floatingActionButtonLocation: FloatingActionButtonLocation.centerFloat,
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
                onPressed: _fetchData,
                child: const Text('Coba Lagi'),
              ),
            ],
          ),
        ),
      );
    }

    return ListView.builder(
      padding: const EdgeInsets.only(left: 16, right: 16, top: 16, bottom: 80),
      itemCount: _students.length + 1,
      itemBuilder: (context, index) {
        if (index == 0) {
          return _buildHeader();
        }
        return _buildStudentItem(_students[index - 1], index);
      },
    );
  }

  Widget _buildHeader() {
    return Container(
      margin: const EdgeInsets.only(bottom: 24),
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.02),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                padding: const EdgeInsets.all(10),
                decoration: BoxDecoration(
                  color: Colors.blue.withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: const Icon(Icons.class_, color: Colors.blue, size: 24),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      _info['mapel'] ?? '-',
                      style: const TextStyle(
                        fontWeight: FontWeight.bold,
                        fontSize: 18,
                        color: AppColors.textMain,
                      ),
                    ),
                    Text(
                      'Kelas: ${_info['rombel'] ?? '-'}',
                      style: const TextStyle(
                        color: AppColors.textSub,
                        fontSize: 14,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
          const Divider(height: 32),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Pertemuan Ke-',
                    style: TextStyle(
                      fontSize: 12,
                      color: AppColors.textSub,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
                    decoration: BoxDecoration(
                      color: AppColors.primary.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child: Text(
                      '${_info['next_meeting'] ?? '-'}',
                      style: const TextStyle(
                        fontWeight: FontWeight.bold,
                        color: AppColors.primary,
                      ),
                    ),
                  ),
                ],
              ),
              Column(
                crossAxisAlignment: CrossAxisAlignment.end,
                children: [
                  const Text(
                    'Tanggal',
                    style: TextStyle(
                      fontSize: 12,
                      color: AppColors.textSub,
                    ),
                  ),
                  const SizedBox(height: 4),
                  InkWell(
                    onTap: () => _selectDate(context),
                    borderRadius: BorderRadius.circular(8),
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                      decoration: BoxDecoration(
                        color: Colors.grey.withValues(alpha: 0.1),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Row(
                        children: [
                          Text(
                            _info['tanggal'] ?? '-',
                            style: const TextStyle(
                              fontWeight: FontWeight.bold,
                              color: AppColors.textMain,
                            ),
                          ),
                          const SizedBox(width: 4),
                          const Icon(Icons.calendar_today, size: 14, color: AppColors.textSub),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ],
          ),
          const SizedBox(height: 20),
          const Text(
            'Materi / Topik Pembelajaran',
            style: TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.bold,
              color: AppColors.textMain,
            ),
          ),
          const SizedBox(height: 8),
          TextField(
            controller: _materiController,
            decoration: InputDecoration(
              hintText: 'Tuliskan topik pembelajaran hari ini...',
              hintStyle: const TextStyle(fontSize: 14, color: Colors.black38),
              filled: true,
              fillColor: AppColors.background,
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(10),
                borderSide: BorderSide.none,
              ),
              contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
            ),
            maxLines: 2,
          ),
        ],
      ),
    );
  }

  Widget _buildStudentItem(dynamic student, int number) {
    final nim = student['nim'].toString();
    final nama = student['nama'] ?? 'Unknown';
    final currentStatus = _attendanceStatus[nim] ?? 'H';
    
    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: Colors.grey.withValues(alpha: 0.1)),
      ),
      child: ExpansionTile(
        tilePadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
        title: Text(
          '$number. $nama',
          style: const TextStyle(
            fontWeight: FontWeight.bold,
            fontSize: 15,
            color: AppColors.textMain,
          ),
        ),
        subtitle: Padding(
          padding: const EdgeInsets.only(top: 12.0),
          child: Row(
            children: [
              _buildStatusOption(nim, 'H', 'Hadir', AppColors.success),
              const SizedBox(width: 8),
              _buildStatusOption(nim, 'I', 'Izin', Colors.blue),
              const SizedBox(width: 8),
              _buildStatusOption(nim, 'S', 'Sakit', Colors.amber),
              const SizedBox(width: 8),
              _buildStatusOption(nim, 'A', 'Alpa', AppColors.error),
            ],
          ),
        ),
        children: [
          Padding(
            padding: const EdgeInsets.only(left: 16, right: 16, bottom: 8),
            child: TextField(
              controller: _keteranganControllers[nim],
              decoration: InputDecoration(
                hintText: 'Keterangan absensi (opsional)...',
                hintStyle: const TextStyle(fontSize: 13),
                filled: true,
                fillColor: AppColors.background,
                isDense: true,
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(8),
                  borderSide: BorderSide.none,
                ),
              ),
              style: const TextStyle(fontSize: 13),
            ),
          ),
          if (_masterPelanggaran.isNotEmpty)
            Padding(
              padding: const EdgeInsets.only(left: 16, right: 16, bottom: 16),
              child: Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: Colors.red.withValues(alpha: 0.05),
                  borderRadius: BorderRadius.circular(8),
                  border: Border.all(color: Colors.red.withValues(alpha: 0.2)),
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Catat Pelanggaran (Opsional)',
                      style: TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.bold,
                        color: Colors.red,
                      ),
                    ),
                    const SizedBox(height: 8),
                    InkWell(
                      onTap: () => _showPelanggaranSearch(nim),
                      child: InputDecorator(
                        decoration: InputDecoration(
                          isDense: true,
                          contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                          filled: true,
                          fillColor: Colors.white,
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(6),
                            borderSide: BorderSide(color: Colors.red.withValues(alpha: 0.3)),
                          ),
                          enabledBorder: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(6),
                            borderSide: BorderSide(color: Colors.red.withValues(alpha: 0.3)),
                          ),
                        ),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Expanded(
                              child: Text(
                                _selectedPelanggaran[nim] != null
                                    ? _masterPelanggaran.firstWhere((p) => p['pelanggaran_id'].toString() == _selectedPelanggaran[nim], orElse: () => {'pelanggaran_nama': 'Tidak Ada Pelanggaran'})['pelanggaran_nama'].toString()
                                    : 'Pilih Pelanggaran (Cari...)',
                                style: TextStyle(
                                  fontSize: 13,
                                  color: _selectedPelanggaran[nim] != null ? Colors.black87 : Colors.grey,
                                ),
                                overflow: TextOverflow.ellipsis,
                              ),
                            ),
                            const Icon(Icons.arrow_drop_down, color: Colors.grey),
                          ],
                        ),
                      ),
                    ),
                    if (_selectedPelanggaran[nim] != null) ...[
                      const SizedBox(height: 8),
                      TextField(
                        controller: _catatanPelanggaranControllers[nim],
                        decoration: InputDecoration(
                          hintText: 'Detail pelanggaran...',
                          hintStyle: const TextStyle(fontSize: 13),
                          filled: true,
                          fillColor: Colors.white,
                          isDense: true,
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(6),
                            borderSide: BorderSide(color: Colors.red.withValues(alpha: 0.3)),
                          ),
                          enabledBorder: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(6),
                            borderSide: BorderSide(color: Colors.red.withValues(alpha: 0.3)),
                          ),
                        ),
                        style: const TextStyle(fontSize: 13),
                      ),
                    ],
                  ],
                ),
              ),
            ),
        ],
      ),
    );
  }

  Widget _buildStatusOption(String nim, String value, String label, Color color) {
    final isSelected = _attendanceStatus[nim] == value;
    
    return Expanded(
      child: InkWell(
        onTap: () {
          setState(() {
            _attendanceStatus[nim] = value;
          });
        },
        borderRadius: BorderRadius.circular(8),
        child: Container(
          padding: const EdgeInsets.symmetric(vertical: 8),
          decoration: BoxDecoration(
            color: isSelected ? color : Colors.grey.withValues(alpha: 0.1),
            borderRadius: BorderRadius.circular(8),
            border: Border.all(
              color: isSelected ? color : Colors.transparent,
              width: 1,
            ),
          ),
          child: Center(
            child: Text(
              value,
              style: TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 14,
                color: isSelected ? Colors.white : Colors.grey.shade600,
              ),
            ),
          ),
        ),
      ),
    );
  }

  void _showPelanggaranSearch(String nim) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setModalState) {
            return _PelanggaranSearchModal(
              masterPelanggaran: _masterPelanggaran,
              onSelected: (String? value) {
                setState(() {
                  _selectedPelanggaran[nim] = value;
                });
                Navigator.pop(context);
              },
            );
          }
        );
      },
    );
  }
}

class _PelanggaranSearchModal extends StatefulWidget {
  final List<dynamic> masterPelanggaran;
  final Function(String?) onSelected;

  const _PelanggaranSearchModal({
    super.key,
    required this.masterPelanggaran,
    required this.onSelected,
  });

  @override
  State<_PelanggaranSearchModal> createState() => _PelanggaranSearchModalState();
}

class _PelanggaranSearchModalState extends State<_PelanggaranSearchModal> {
  String _searchQuery = '';
  
  @override
  Widget build(BuildContext context) {
    final filteredList = widget.masterPelanggaran.where((p) {
      final name = p['pelanggaran_nama'].toString().toLowerCase();
      return name.contains(_searchQuery.toLowerCase());
    }).toList();

    return DraggableScrollableSheet(
      initialChildSize: 0.7,
      minChildSize: 0.4,
      maxChildSize: 0.9,
      expand: false,
      builder: (context, scrollController) {
        return Column(
          children: [
            Padding(
              padding: const EdgeInsets.all(16.0),
              child: Row(
                children: [
                  const Expanded(
                    child: Text(
                      'Pilih Pelanggaran',
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                        color: AppColors.textMain,
                      ),
                    ),
                  ),
                  IconButton(
                    icon: const Icon(Icons.close),
                    onPressed: () => Navigator.pop(context),
                  ),
                ],
              ),
            ),
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 16.0),
              child: TextField(
                decoration: InputDecoration(
                  hintText: 'Cari pelanggaran...',
                  prefixIcon: const Icon(Icons.search, color: Colors.grey),
                  filled: true,
                  fillColor: AppColors.background,
                  contentPadding: const EdgeInsets.symmetric(vertical: 0),
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(10),
                    borderSide: BorderSide.none,
                  ),
                ),
                onChanged: (value) {
                  setState(() {
                    _searchQuery = value;
                  });
                },
              ),
            ),
            const SizedBox(height: 16),
            ListTile(
              leading: const Icon(Icons.check_circle_outline, color: Colors.grey),
              title: const Text(
                'Tidak Ada Pelanggaran',
                style: TextStyle(color: Colors.grey, fontWeight: FontWeight.bold),
              ),
              onTap: () => widget.onSelected(null),
            ),
            const Divider(),
            Expanded(
              child: ListView.builder(
                controller: scrollController,
                itemCount: filteredList.length,
                itemBuilder: (context, index) {
                  final p = filteredList[index];
                  return ListTile(
                    title: Text(
                      p['pelanggaran_nama'].toString(),
                      style: const TextStyle(fontSize: 14),
                    ),
                    onTap: () => widget.onSelected(p['pelanggaran_id'].toString()),
                  );
                },
              ),
            ),
          ],
        );
      },
    );
  }
}
