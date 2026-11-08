import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:table_calendar/table_calendar.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class PppSiswaScreen extends StatefulWidget {
  final ApiService api;
  
  const PppSiswaScreen({Key? key, required this.api}) : super(key: key);

  @override
  _PppSiswaScreenState createState() => _PppSiswaScreenState();
}

class _PppSiswaScreenState extends State<PppSiswaScreen> {
  bool _isLoading = true;
  String? _error;
  
  Map<DateTime, String> _attendanceMap = {};
  DateTime _focusedDay = DateTime.now();
  DateTime? _selectedDay;

  @override
  void initState() {
    super.initState();
    _selectedDay = _focusedDay;
    _loadHistory();
  }

  Future<void> _loadHistory() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      final res = await widget.api.getPppSiswa();
      if (mounted) {
        setState(() {
          _isLoading = false;
          if (res['success'] == true) {
            List<dynamic> data = res['data'] ?? [];
            _attendanceMap.clear();
            for (var item in data) {
              try {
                DateTime date = DateTime.parse(item['tanggal']);
                DateTime normalizedDate = DateTime(date.year, date.month, date.day);
                _attendanceMap[normalizedDate] = item['status'] ?? 'Unknown';
              } catch (e) {
                // ignore invalid dates
              }
            }
          } else {
            _error = res['message'] ?? 'Gagal memuat rekap PPP';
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

  Color _getStatusColor(String status) {
    switch (status.toLowerCase()) {
      case 'hadir': return Colors.green;
      case 'izin': return Colors.orange;
      case 'sakit': return Colors.blue;
      case 'alpa':
      case 'tidak hadir': return Colors.red;
      default: return Colors.grey;
    }
  }

  Widget _buildStatusBadge(String status) {
    Color color = _getStatusColor(status);
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(20),
        border: Border.all(color: color.withValues(alpha: 0.5), width: 1.5),
      ),
      child: Text(
        status.toUpperCase(),
        style: TextStyle(
          color: color,
          fontWeight: FontWeight.bold,
          fontSize: 16,
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Rekap Kehadiran PPP', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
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
                        onPressed: _loadHistory,
                        child: const Text('Coba Lagi'),
                      )
                    ],
                  ),
                )
              : Column(
                  children: [
                    Container(
                      margin: const EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        color: Colors.white,
                        borderRadius: BorderRadius.circular(16),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.black.withValues(alpha: 0.05),
                            blurRadius: 10,
                            offset: const Offset(0, 4),
                          )
                        ],
                      ),
                      child: TableCalendar(
                        firstDay: DateTime.utc(2020, 1, 1),
                        lastDay: DateTime.utc(2030, 12, 31),
                        focusedDay: _focusedDay,
                        selectedDayPredicate: (day) {
                          return isSameDay(_selectedDay, day);
                        },
                        onDaySelected: (selectedDay, focusedDay) {
                          setState(() {
                            _selectedDay = selectedDay;
                            _focusedDay = focusedDay;
                          });
                        },
                        calendarBuilders: CalendarBuilders(
                          markerBuilder: (context, date, events) {
                            DateTime normalizedDate = DateTime(date.year, date.month, date.day);
                            if (_attendanceMap.containsKey(normalizedDate)) {
                              String status = _attendanceMap[normalizedDate]!;
                              return Positioned(
                                bottom: 4,
                                child: Container(
                                  width: 8,
                                  height: 8,
                                  decoration: BoxDecoration(
                                    color: _getStatusColor(status),
                                    shape: BoxShape.circle,
                                  ),
                                ),
                              );
                            }
                            return null;
                          },
                        ),
                        headerStyle: HeaderStyle(
                          formatButtonVisible: false,
                          titleCentered: true,
                          titleTextStyle: const TextStyle(fontWeight: FontWeight.bold, fontSize: 18),
                        ),
                        calendarStyle: CalendarStyle(
                          todayDecoration: BoxDecoration(
                            color: AppColors.primary.withValues(alpha: 0.3),
                            shape: BoxShape.circle,
                          ),
                          selectedDecoration: BoxDecoration(
                            color: AppColors.primary,
                            shape: BoxShape.circle,
                          ),
                        ),
                      ),
                    ),
                    Expanded(
                      child: Container(
                        width: double.infinity,
                        padding: const EdgeInsets.all(24),
                        decoration: BoxDecoration(
                          color: Colors.grey.shade50,
                          borderRadius: const BorderRadius.vertical(top: Radius.circular(32)),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.center,
                          children: [
                            Text(
                              _selectedDay != null 
                                  ? DateFormat('EEEE, dd MMMM yyyy').format(_selectedDay!)
                                  : 'Pilih Tanggal',
                              style: TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.bold,
                                color: Colors.grey.shade800,
                              ),
                            ),
                            const SizedBox(height: 24),
                            Builder(
                              builder: (context) {
                                if (_selectedDay == null) return const SizedBox.shrink();
                                DateTime normalizedDate = DateTime(_selectedDay!.year, _selectedDay!.month, _selectedDay!.day);
                                if (_attendanceMap.containsKey(normalizedDate)) {
                                  return Column(
                                    children: [
                                      const Text('Status Kehadiran PPP:', style: TextStyle(fontSize: 14, color: Colors.grey)),
                                      const SizedBox(height: 12),
                                      _buildStatusBadge(_attendanceMap[normalizedDate]!),
                                    ],
                                  );
                                } else {
                                  return Column(
                                    children: [
                                      Icon(Icons.event_busy, size: 64, color: Colors.grey.shade300),
                                      const SizedBox(height: 16),
                                      Text('Tidak ada sesi PPP pada hari ini', style: TextStyle(color: Colors.grey.shade500, fontSize: 16)),
                                    ],
                                  );
                                }
                              },
                            ),
                          ],
                        ),
                      ),
                    ),
                  ],
                ),
    );
  }
}
