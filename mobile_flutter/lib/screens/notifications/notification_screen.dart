import 'package:flutter/material.dart';
import '../../core/app_theme.dart';
import '../../core/api_service.dart';

class NotificationScreen extends StatefulWidget {
  const NotificationScreen({super.key, required this.api});

  final ApiService api;

  @override
  State<NotificationScreen> createState() => _NotificationScreenState();
}

class _NotificationScreenState extends State<NotificationScreen> {
  bool _loading = true;
  String? _error;
  List<dynamic> _items = [];

  @override
  void initState() {
    super.initState();
    _loadNotif();
  }

  Future<void> _loadNotif() async {
    setState(() {
      _loading = true;
      _error = null;
    });

    try {
      final res = await widget.api.getNotifikasi();
      setState(() {
        _items = (res['items'] as List?) ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() {
        _error = e.toString().replaceFirst('Exception: ', '');
        _loading = false;
      });
    }
  }

  Future<void> _markRead(int id) async {
    try {
      await widget.api.markNotifAsRead(id);
      _loadNotif();
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    if (_error != null) {
      return Center(
        child: Text(_error!, style: const TextStyle(color: AppColors.error)),
      );
    }
    if (_items.isEmpty) {
      return const Center(child: Text('Belum ada notifikasi'));
    }

    return RefreshIndicator(
      onRefresh: _loadNotif,
      child: ListView.separated(
        padding: const EdgeInsets.all(16),
        itemCount: _items.length,
        separatorBuilder: (c, i) => const SizedBox(height: 12),
        itemBuilder: (c, i) {
          final item = _items[i] as Map<String, dynamic>;
          final isUnread = item['status'] == 'unread';

          return Dismissible(
            key: Key(item['id'].toString()),
            direction: DismissDirection.endToStart,
            onDismissed: (_) => _markRead((item['id'] as num).toInt()),
            background: Container(
              alignment: Alignment.centerRight,
              padding: const EdgeInsets.only(right: 20),
              color: Colors.red,
              child: const Icon(Icons.delete, color: Colors.white),
            ),
            child: Card(
              color: isUnread ? Colors.white : Colors.grey.shade50,
              child: ListTile(
                leading: Container(
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    color: isUnread
                        ? AppColors.primary.withValues(alpha: 0.1)
                        : Colors.grey.shade200,
                    shape: BoxShape.circle,
                  ),
                  child: Icon(
                    Icons.notifications_active_rounded,
                    color: isUnread ? AppColors.primary : Colors.grey,
                    size: 20,
                  ),
                ),
                title: Text(
                  item['judul'] ?? 'Notifikasi',
                  style: TextStyle(
                    fontWeight: isUnread ? FontWeight.bold : FontWeight.normal,
                  ),
                ),
                subtitle: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const SizedBox(height: 4),
                    Text(
                      item['pesan'] ?? '',
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                    ),
                    const SizedBox(height: 4),
                    Text(
                      item['created_at'] ?? '',
                      style: const TextStyle(
                        fontSize: 11,
                        color: AppColors.textSub,
                      ),
                    ),
                  ],
                ),
                onTap: isUnread
                    ? () => _markRead((item['id'] as num).toInt())
                    : null,
              ),
            ),
          );
        },
      ),
    );
  }
}
