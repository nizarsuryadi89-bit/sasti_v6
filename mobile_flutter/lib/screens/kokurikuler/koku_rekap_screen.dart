import 'package:flutter/material.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class KokuRekapScreen extends StatefulWidget {
  final ApiService api;
  final Map<String, dynamic> rombel;
  const KokuRekapScreen({Key? key, required this.api, required this.rombel}) : super(key: key);

  @override
  _KokuRekapScreenState createState() => _KokuRekapScreenState();
}

class _KokuRekapScreenState extends State<KokuRekapScreen> {
  bool isLoading = true;
  List<dynamic> students = [];

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => isLoading = true);
    try {
      final res = await widget.api.get('get_kokurikuler_rekap?rombel_id=${widget.rombel['rombel_id']}');
      if (res['success']) {
        setState(() {
          students = res['data'];
        });
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    } finally {
      setState(() => isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Rekap ${widget.rombel['rombel_name']}'),
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
      ),
      body: isLoading 
        ? const Center(child: CircularProgressIndicator())
        : SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            child: SingleChildScrollView(
              child: DataTable(
                columnSpacing: 16.0,
                horizontalMargin: 12.0,
                headingRowHeight: 40.0,
                dataRowMinHeight: 35.0,
                dataRowMaxHeight: 45.0,
                headingRowColor: WidgetStateProperty.all(AppColors.primary.withOpacity(0.1)),
                columns: [
                  const DataColumn(label: Text('No')),
                  const DataColumn(label: Text('Nama')),
                  ...List.generate(20, (i) => DataColumn(label: Text('P${i+1}')))
                ],
                rows: List.generate(students.length, (index) {
                  final s = students[index];
                  return DataRow(
                    cells: [
                      DataCell(Text('${index+1}')),
                      DataCell(Text(s['nama'])),
                      ...List.generate(20, (i) {
                        final stat = s['absensi'][(i+1).toString()] ?? '-';
                        return DataCell(Text(stat.toString()));
                      })
                    ]
                  );
                }),
              ),
            ),
          )
    );
  }
}
