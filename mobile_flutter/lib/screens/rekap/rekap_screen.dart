import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class RekapScreen extends StatefulWidget {
  final ApiService api;
  final String type; // 'reward' or 'pelanggaran'

  const RekapScreen({Key? key, required this.api, required this.type})
      : super(key: key);

  @override
  _RekapScreenState createState() => _RekapScreenState();
}

class _RekapScreenState extends State<RekapScreen> {
  bool _isLoading = true;
  List<dynamic> _rekapList = [];
  List<dynamic> _filteredList = [];
  final TextEditingController _searchController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _loadData();
    _searchController.addListener(_filterData);
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _loadData() async {
    setState(() => _isLoading = true);
    try {
      final res = await widget.api.getRekapPelanggaranReward(widget.type);
      if (res['success']) {
        setState(() {
          _rekapList = res['data'] ?? [];
          _filteredList = _rekapList;
        });
      } else {
        _showError(res['message'] ?? 'Gagal memuat data');
      }
    } catch (e) {
      _showError('Terjadi kesalahan koneksi');
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  void _filterData() {
    final query = _searchController.text.toLowerCase();
    setState(() {
      _filteredList = _rekapList.where((item) {
        final nama = (item['nama'] ?? '').toLowerCase();
        final nim = (item['nim'] ?? '').toLowerCase();
        return nama.contains(query) || nim.contains(query);
      }).toList();
    });
  }

  void _showError(String msg) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(msg)));
  }

  String get _title {
    return widget.type == 'reward' ? 'Rekap Reward' : 'Rekap Punishment';
  }

  Color get _themeColor {
    return widget.type == 'reward' ? Colors.green : Colors.red;
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: Text(_title),
        backgroundColor: _themeColor,
        elevation: 0,
        foregroundColor: Colors.white,
        shape: const RoundedRectangleBorder(
          borderRadius: BorderRadius.zero,
        ),
      ),
      body: Column(
        children: [
          Container(
            color: _themeColor,
            padding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
            child: TextField(
              controller: _searchController,
              decoration: InputDecoration(
                hintText: 'Cari nama atau NISN...',
                prefixIcon: const Icon(Icons.search, color: Colors.grey),
                filled: true,
                fillColor: Colors.white,
                contentPadding: const EdgeInsets.symmetric(vertical: 0),
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(30),
                  borderSide: BorderSide.none,
                ),
              ),
            ),
          ),
          Expanded(
            child: _isLoading
                ? Center(child: CircularProgressIndicator(color: _themeColor))
                : RefreshIndicator(
                    onRefresh: _loadData,
                    color: _themeColor,
                    child: _filteredList.isEmpty
                        ? ListView(
                            children: const [
                              SizedBox(height: 100),
                              Center(child: Text('Tidak ada data')),
                            ],
                          )
                        : ListView.builder(
                            padding: const EdgeInsets.all(16),
                            itemCount: _filteredList.length,
                            itemBuilder: (context, index) {
                              final item = _filteredList[index];
                              return _buildCard(item);
                            },
                          ),
                  ),
          ),
        ],
      ),
    );
  }

  Widget _buildCard(dynamic item) {
    final nama = item['nama'] ?? '-';
    final nim = item['nim'] ?? '-';
    final rombel = item['rombel_nama'] ?? '-';
    final totalPoint = item['total_point'] ?? '0';
    final foto = item['foto'];

    return Card(
      elevation: 2,
      margin: const EdgeInsets.only(bottom: 12),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
      child: InkWell(
        onTap: () => _showDetailModal(item),
        borderRadius: BorderRadius.circular(15),
        child: Padding(
          padding: const EdgeInsets.all(12),
        child: Row(
          children: [
            CircleAvatar(
              radius: 25,
              backgroundColor: Colors.grey[200],
              backgroundImage: (foto != null && foto.toString().isNotEmpty)
                  ? NetworkImage('${widget.api.baseUrl}/assets/foto_siswa/$foto')
                  : null,
              child: (foto == null || foto.toString().isEmpty)
                  ? const Icon(Icons.person, color: Colors.grey)
                  : null,
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    nama,
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 16,
                      color: AppColors.textMain,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    '$nim • $rombel',
                    style: const TextStyle(
                      fontSize: 13,
                      color: AppColors.textSub,
                    ),
                  ),
                ],
              ),
            ),
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
              decoration: BoxDecoration(
                color: _themeColor.withOpacity(0.1),
                borderRadius: BorderRadius.circular(10),
              ),
              child: Column(
                children: [
                  Text(
                    totalPoint.toString(),
                    style: TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 18,
                      color: _themeColor,
                    ),
                  ),
                  Text(
                    'Poin',
                    style: TextStyle(
                      fontSize: 10,
                      color: _themeColor,
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
      ),
    );
  }

  void _showDetailModal(dynamic student) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return _DetailModal(api: widget.api, type: widget.type, student: student, themeColor: _themeColor);
      },
    );
  }
}

class _DetailModal extends StatefulWidget {
  final ApiService api;
  final String type;
  final dynamic student;
  final Color themeColor;

  const _DetailModal({required this.api, required this.type, required this.student, required this.themeColor});

  @override
  __DetailModalState createState() => __DetailModalState();
}

class __DetailModalState extends State<_DetailModal> {
  bool _isLoading = true;
  List<dynamic> _history = [];
  String? _error;

  @override
  void initState() {
    super.initState();
    _loadHistory();
  }

  Future<void> _loadHistory() async {
    try {
      final res = await widget.api.getRiwayatPelanggaranReward(widget.type, widget.student['nim']);
      if (res['success']) {
        if (mounted) setState(() {
          _history = res['data'] ?? [];
          _isLoading = false;
        });
      } else {
        if (mounted) setState(() {
          _error = res['message'] ?? 'Gagal memuat data';
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) setState(() {
        _error = 'Terjadi kesalahan koneksi';
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final nama = widget.student['nama'] ?? '-';
    final nim = widget.student['nim'] ?? '-';
    final rombel = widget.student['rombel_nama'] ?? '-';
    final totalPoint = widget.student['total_point'] ?? '0';

    return DraggableScrollableSheet(
      initialChildSize: 0.7,
      maxChildSize: 0.9,
      minChildSize: 0.5,
      expand: false,
      builder: (_, controller) {
        return Column(
          children: [
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                border: Border(bottom: BorderSide(color: Colors.grey[300]!)),
              ),
              child: Row(
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(nama, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                        Text('$nim • Kelas: $rombel', style: const TextStyle(fontSize: 13, color: Colors.grey)),
                      ],
                    ),
                  ),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                    decoration: BoxDecoration(
                      color: widget.themeColor.withOpacity(0.1),
                      borderRadius: BorderRadius.circular(10),
                      border: Border.all(color: widget.themeColor),
                    ),
                    child: Text(
                      '${widget.type == 'reward' ? 'Reward' : 'Pelanggaran'}: $totalPoint',
                      style: TextStyle(color: widget.themeColor, fontWeight: FontWeight.bold),
                    ),
                  ),
                ],
              ),
            ),
            Expanded(
              child: _isLoading 
                ? Center(child: CircularProgressIndicator(color: widget.themeColor))
                : _error != null
                  ? Center(child: Text(_error!))
                  : _history.isEmpty
                    ? const Center(child: Text('Tidak ada riwayat.'))
                    : ListView.builder(
                        controller: controller,
                        itemCount: _history.length,
                        itemBuilder: (context, index) {
                          final item = _history[index];
                          final tanggal = item[widget.type == 'reward' ? 'reward_tgl' : 'pelanggaran_tgl'] ?? '-';
                          final namaTindakan = item[widget.type == 'reward' ? 'reward_nama' : 'pelanggaran_nama'] ?? '-';
                          final poin = item[widget.type == 'reward' ? 'reward_point' : 'pelanggaran_point'] ?? '0';
                          final pencatat = item['guru_namalengkap'] ?? item['guru_nip'] ?? '-';
                          
                          return ListTile(
                            title: Text(namaTindakan, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14)),
                            subtitle: Text('Tanggal: $tanggal\nPencatat: $pencatat', style: const TextStyle(fontSize: 12)),
                            trailing: CircleAvatar(
                              radius: 16,
                              backgroundColor: widget.themeColor,
                              child: Text(poin.toString(), style: const TextStyle(color: Colors.white, fontSize: 12, fontWeight: FontWeight.bold)),
                            ),
                            isThreeLine: true,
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
