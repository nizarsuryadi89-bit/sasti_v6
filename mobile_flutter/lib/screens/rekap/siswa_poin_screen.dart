import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class SiswaPoinScreen extends StatefulWidget {
  final ApiService api;
  final Map<String, dynamic> user;

  const SiswaPoinScreen({Key? key, required this.api, required this.user}) : super(key: key);

  @override
  _SiswaPoinScreenState createState() => _SiswaPoinScreenState();
}

class _SiswaPoinScreenState extends State<SiswaPoinScreen> with SingleTickerProviderStateMixin {
  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Poin Pribadi', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
        backgroundColor: AppColors.primary,
        iconTheme: const IconThemeData(color: Colors.white),
        bottom: TabBar(
          controller: _tabController,
          labelColor: Colors.white,
          unselectedLabelColor: Colors.white70,
          indicatorColor: Colors.white,
          indicatorWeight: 3,
          tabs: const [
            Tab(text: 'Pelanggaran'),
            Tab(text: 'Reward'),
          ],
        ),
      ),
      body: TabBarView(
        controller: _tabController,
        children: [
          _PoinList(api: widget.api, type: 'pelanggaran', user: widget.user),
          _PoinList(api: widget.api, type: 'reward', user: widget.user),
        ],
      ),
    );
  }
}

class _PoinList extends StatefulWidget {
  final ApiService api;
  final String type;
  final Map<String, dynamic> user;

  const _PoinList({required this.api, required this.type, required this.user});

  @override
  __PoinListState createState() => __PoinListState();
}

class __PoinListState extends State<_PoinList> {
  bool _isLoading = true;
  List<dynamic> _history = [];
  String? _error;
  int _totalPoin = 0;

  @override
  void initState() {
    super.initState();
    _loadHistory();
  }

  Future<void> _loadHistory() async {
    try {
      final res = await widget.api.getRiwayatPelanggaranReward(widget.type, widget.user['id'].toString());
      if (res['success']) {
        int total = 0;
        final list = res['data'] ?? [];
        for (var item in list) {
          total += int.tryParse(item['poin']?.toString() ?? '0') ?? 0;
        }
        if (mounted) {
          setState(() {
            _history = list;
            _totalPoin = total;
            _isLoading = false;
          });
        }
      } else {
        if (mounted) {
          setState(() {
            _error = res['message'] ?? 'Gagal memuat data';
            _isLoading = false;
          });
        }
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _error = 'Terjadi kesalahan koneksi';
          _isLoading = false;
        });
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }
    
    if (_error != null) {
      return Center(child: Text(_error!, style: const TextStyle(color: Colors.red)));
    }

    final themeColor = widget.type == 'reward' ? Colors.green : Colors.red;

    return Column(
      children: [
        Container(
          width: double.infinity,
          margin: const EdgeInsets.all(16),
          padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 16),
          decoration: BoxDecoration(
            color: themeColor.withOpacity(0.1),
            borderRadius: BorderRadius.circular(16),
            border: Border.all(color: themeColor.withOpacity(0.5)),
          ),
          child: Column(
            children: [
              Text(
                'Total Poin ${widget.type == 'reward' ? 'Reward' : 'Pelanggaran'}',
                style: TextStyle(color: themeColor, fontSize: 16, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              Text(
                '$_totalPoin',
                style: TextStyle(color: themeColor, fontSize: 36, fontWeight: FontWeight.w900),
              ),
            ],
          ),
        ),
        
        Expanded(
          child: _history.isEmpty
              ? Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Icon(Icons.history_rounded, size: 64, color: Colors.grey[300]),
                      const SizedBox(height: 16),
                      Text('Belum ada riwayat ${widget.type}', style: TextStyle(color: Colors.grey[500])),
                    ],
                  ),
                )
              : ListView.separated(
                  padding: const EdgeInsets.all(16),
                  itemCount: _history.length,
                  separatorBuilder: (context, index) => const Divider(),
                  itemBuilder: (context, index) {
                    final h = _history[index];
                    return ListTile(
                      contentPadding: EdgeInsets.zero,
                      title: Text(h['nama_pelanggaran'] ?? h['nama_reward'] ?? 'Catatan Poin', style: const TextStyle(fontWeight: FontWeight.bold)),
                      subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const SizedBox(height: 4),
                          Text(h['keterangan'] ?? '-'),
                          const SizedBox(height: 4),
                          Text(h['tanggal'] ?? '-', style: TextStyle(color: Colors.grey[600], fontSize: 12)),
                        ],
                      ),
                      trailing: Container(
                        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                        decoration: BoxDecoration(
                          color: themeColor.withOpacity(0.1),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Text(
                          h['poin']?.toString() ?? '0',
                          style: TextStyle(color: themeColor, fontWeight: FontWeight.bold),
                        ),
                      ),
                    );
                  },
                ),
        ),
      ],
    );
  }
}
