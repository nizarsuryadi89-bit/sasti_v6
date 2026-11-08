import 'package:flutter/material.dart';
import 'package:cached_network_image/cached_network_image.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class DaftarEkskulScreen extends StatefulWidget {
  final ApiService api;
  final Map<String, dynamic> user;

  const DaftarEkskulScreen({Key? key, required this.api, required this.user}) : super(key: key);

  @override
  _DaftarEkskulScreenState createState() => _DaftarEkskulScreenState();
}

class _DaftarEkskulScreenState extends State<DaftarEkskulScreen> {
  bool _isLoading = true;
  String? _error;
  List<dynamic> _allEkskul = [];
  List<int> _selectedEkskulIds = [];
  bool _isSaving = false;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      // Load all available ekskul
      final resAll = await widget.api.getEkskulList();
      // Load user's current chosen ekskul
      final resMy = await widget.api.getMyEkskul();

      if (mounted) {
        setState(() {
          _isLoading = false;
          if (resAll['success'] == true && resMy['success'] == true) {
            _allEkskul = resAll['data'] ?? [];
            List<dynamic> myEkskul = resMy['data'] ?? [];
            _selectedEkskulIds = myEkskul.map((e) => int.tryParse(e['ekskul_id'].toString()) ?? 0).toList();
          } else {
            _error = resAll['message'] ?? resMy['message'] ?? 'Gagal memuat data ekskul';
          }
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _isLoading = false;
          _error = 'Terjadi kesalahan jaringan: ${e.toString()}';
        });
      }
    }
  }

  void _toggleSelection(int id) {
    setState(() {
      if (_selectedEkskulIds.contains(id)) {
        _selectedEkskulIds.remove(id);
      } else {
        if (_selectedEkskulIds.length >= 3) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Maksimal memilih 3 Ekstrakurikuler!'),
              backgroundColor: Colors.red,
            ),
          );
        } else {
          _selectedEkskulIds.add(id);
        }
      }
    });
  }

  Future<void> _saveSelection() async {
    setState(() {
      _isSaving = true;
    });

    try {
      final res = await widget.api.daftarEkskul(_selectedEkskulIds);
      if (mounted) {
        setState(() {
          _isSaving = false;
        });
        
        if (res['success'] == true) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(res['message'] ?? 'Berhasil menyimpan pilihan ekskul'),
              backgroundColor: Colors.green,
            ),
          );
          Navigator.pop(context);
        } else {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(res['message'] ?? 'Gagal menyimpan'),
              backgroundColor: Colors.red,
            ),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _isSaving = false;
        });
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Terjadi kesalahan: ${e.toString()}'),
            backgroundColor: Colors.red,
          ),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.grey.shade50,
      appBar: AppBar(
        title: const Text('Daftar Ekstrakurikuler', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
        backgroundColor: AppColors.primary,
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      const Icon(Icons.error_outline, size: 64, color: Colors.red),
                      const SizedBox(height: 16),
                      Text(_error!, style: const TextStyle(color: Colors.red, fontSize: 16), textAlign: TextAlign.center),
                      const SizedBox(height: 16),
                      ElevatedButton(
                        onPressed: _loadData,
                        child: const Text('Coba Lagi'),
                      )
                    ],
                  ),
                )
              : Column(
                  children: [
                    Container(
                      width: double.infinity,
                      padding: const EdgeInsets.all(20),
                      decoration: const BoxDecoration(
                        color: Colors.white,
                        borderRadius: BorderRadius.vertical(bottom: Radius.circular(24)),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.black12,
                            blurRadius: 4,
                            offset: Offset(0, 2),
                          ),
                        ],
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text(
                            'Pilih Ekstrakurikuler',
                            style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
                          ),
                          const SizedBox(height: 8),
                          Text(
                            'Kamu dapat memilih maksimal 3 ekstrakurikuler yang ingin diikuti. Pilihan yang tersimpan: ${_selectedEkskulIds.length}/3',
                            style: TextStyle(color: Colors.grey.shade600, fontSize: 14),
                          ),
                        ],
                      ),
                    ),
                    Expanded(
                      child: ListView.builder(
                        padding: const EdgeInsets.all(16),
                        itemCount: _allEkskul.length,
                        itemBuilder: (context, index) {
                          final ekskul = _allEkskul[index];
                          final int id = int.tryParse(ekskul['ekskul_id'].toString()) ?? 0;
                          final bool isSelected = _selectedEkskulIds.contains(id);

                          return Card(
                            margin: const EdgeInsets.only(bottom: 12),
                            elevation: isSelected ? 4 : 1,
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(16),
                              side: BorderSide(
                                color: isSelected ? AppColors.primary : Colors.transparent,
                                width: 2,
                              ),
                            ),
                            child: InkWell(
                              onTap: () => _toggleSelection(id),
                              borderRadius: BorderRadius.circular(16),
                              child: Padding(
                                padding: const EdgeInsets.all(16),
                                child: Row(
                                  children: [
                                    Builder(builder: (context) {
                                      final logo = ekskul['logo']?.toString();
                                      String? logoUrl;
                                      if (logo != null && logo.isNotEmpty) {
                                        logoUrl = logo.startsWith('http')
                                            ? logo
                                            : '${widget.api.baseUrl}/assets/img/ekskul/$logo';
                                      }

                                      return Container(
                                        width: 48,
                                        height: 48,
                                        padding: const EdgeInsets.all(4),
                                        decoration: BoxDecoration(
                                          color: Colors.white,
                                          borderRadius: BorderRadius.circular(12),
                                          border: Border.all(
                                            color: isSelected
                                                ? AppColors.primary.withValues(alpha: 0.5)
                                                : Colors.grey.shade200,
                                          ),
                                        ),
                                        child: logoUrl != null
                                            ? CachedNetworkImage(
                                                imageUrl: logoUrl,
                                                fit: BoxFit.contain,
                                                errorWidget: (context, url, error) => Icon(
                                                  Icons.emoji_events,
                                                  color: isSelected
                                                      ? AppColors.primary
                                                      : Colors.amber.shade700,
                                                ),
                                              )
                                            : Icon(
                                                Icons.emoji_events,
                                                color: isSelected
                                                    ? AppColors.primary
                                                    : Colors.amber.shade700,
                                              ),
                                      );
                                    }),
                                    const SizedBox(width: 16),
                                    Expanded(
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          Text(
                                            ekskul['ekskul_nama'] ?? 'Tanpa Nama',
                                            style: TextStyle(
                                              fontWeight: FontWeight.bold,
                                              fontSize: 16,
                                              color: isSelected ? AppColors.primary : Colors.black87,
                                            ),
                                          ),
                                          const SizedBox(height: 4),
                                          Text(
                                            'Jadwal: ${ekskul['ekskul_jadwal'] ?? '-'}',
                                            style: TextStyle(color: Colors.grey.shade600, fontSize: 13),
                                          ),
                                        ],
                                      ),
                                    ),
                                    Checkbox(
                                      value: isSelected,
                                      onChanged: (val) {
                                        if (val != null) {
                                          _toggleSelection(id);
                                        }
                                      },
                                      activeColor: AppColors.primary,
                                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(4)),
                                    ),
                                  ],
                                ),
                              ),
                            ),
                          );
                        },
                      ),
                    ),
                    Container(
                      padding: const EdgeInsets.all(20),
                      decoration: const BoxDecoration(
                        color: Colors.white,
                        boxShadow: [
                          BoxShadow(
                            color: Colors.black12,
                            blurRadius: 10,
                            offset: Offset(0, -4),
                          )
                        ],
                      ),
                      child: SafeArea(
                        child: SizedBox(
                          width: double.infinity,
                          child: ElevatedButton(
                            onPressed: _isSaving ? null : _saveSelection,
                            style: ElevatedButton.styleFrom(
                              backgroundColor: AppColors.primary,
                              padding: const EdgeInsets.symmetric(vertical: 16),
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(16),
                              ),
                            ),
                            child: _isSaving
                                ? const SizedBox(
                                    height: 20,
                                    width: 20,
                                    child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2),
                                  )
                                : const Text(
                                    'Simpan Pilihan',
                                    style: TextStyle(
                                      color: Colors.white,
                                      fontWeight: FontWeight.bold,
                                      fontSize: 16,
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
}
