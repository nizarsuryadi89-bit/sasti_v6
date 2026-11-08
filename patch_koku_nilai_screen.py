import re

with open("mobile_flutter/lib/screens/kokurikuler/koku_nilai_screen.dart", "r") as f:
    content = f.read()

# Add imports for the new bottom sheets
if "import 'widgets/koku_literasi_bottom_sheet.dart';" not in content:
    content = content.replace("import '../../core/app_theme.dart';", "import '../../core/app_theme.dart';\nimport 'dart:convert';\nimport 'widgets/koku_literasi_bottom_sheet.dart';\nimport 'widgets/koku_numerasi_bottom_sheet.dart';")

# Need to update _getBool to get string data, not just bool.
# Actually I can write a new function _getRawText
get_raw_text = """  String _getRawText(dynamic s, String type) {
    if (s['jurnal_mingguan'] == null || s['jurnal_mingguan'] is List)
      return '';
    final map = s['jurnal_mingguan'][mingguKe.toString()];
    if (map == null) return '';
    return map[type]?.toString() ?? '';
  }"""
if "String _getRawText(" not in content:
    content = content.replace("bool _getBool", get_raw_text + "\n\n  bool _getBool")

# Add a method to open the bottom sheets
open_sheet = """
  void _openLiterasiSheet(dynamic s, String rawText) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => KokuLiterasiBottomSheet(
        api: widget.api,
        nim: s['nim'],
        nama: s['nama'],
        rombelId: widget.rombel['rombel_id'],
        mingguKe: mingguKe,
        rawText: rawText,
        onSaved: () => _loadData(),
      ),
    );
  }

  void _openNumerasiSheet(dynamic s, String rawText) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => KokuNumerasiBottomSheet(
        api: widget.api,
        nim: s['nim'],
        nama: s['nama'],
        rombelId: widget.rombel['rombel_id'],
        mingguKe: mingguKe,
        rawText: rawText,
        onSaved: () => _loadData(),
      ),
    );
  }
"""
if "void _openLiterasiSheet(" not in content:
    content = content.replace("  @override\n  Widget build(BuildContext context) {", open_sheet + "\n  @override\n  Widget build(BuildContext context) {")

# Replace the columns for Literasi and Numerasi in the build method
old_columns = """                              Column(
                                children: [
                                  const Text(
                                    'Literasi',
                                    style: TextStyle(fontSize: 10),
                                  ),
                                  Checkbox(
                                    value: _getBool(s, 'literasi'),
                                    onChanged: (val) => _toggle(
                                      s['nim'],
                                      'literasi',
                                      val ?? false,
                                    ),
                                  ),
                                ],
                              ),
                              Column(
                                children: [
                                  const Text(
                                    'Numerasi',
                                    style: TextStyle(fontSize: 10),
                                  ),
                                  Checkbox(
                                    value: _getBool(s, 'numerasi'),
                                    onChanged: (val) => _toggle(
                                      s['nim'],
                                      'numerasi',
                                      val ?? false,
                                    ),
                                  ),
                                ],
                              ),"""

new_columns = """                              _buildNilaiColumn(s, 'literasi', 'Literasi'),
                              const SizedBox(width: 8),
                              _buildNilaiColumn(s, 'numerasi', 'Numerasi'),"""

content = content.replace(old_columns, new_columns)

build_column = """
  Widget _buildNilaiColumn(dynamic s, String type, String label) {
    if (mingguKe == 1 || mingguKe == 2) {
      String rawText = _getRawText(s, type);
      Color starColor = Colors.grey[400]!;
      Color starBg = Colors.transparent;
      bool isFilled = false;
      
      try {
        if (rawText.isNotEmpty && rawText.startsWith('{')) {
          final data = jsonDecode(rawText);
          if (type == 'literasi') {
            if (data['kelancaran'] != null && data['kelancaran'].toString().isNotEmpty && 
                data['pemahaman'] != null && data['pemahaman'].toString().isNotEmpty && 
                data['menyalin'] != null && data['menyalin'].toString().isNotEmpty) {
              isFilled = true;
              double skor = double.tryParse(data['skor_akhir']?.toString() ?? '0') ?? 0;
              if (skor >= 85) { starColor = Colors.green; starBg = Colors.green.withOpacity(0.1); }
              else if (skor >= 70) { starColor = Colors.orange; starBg = Colors.orange.withOpacity(0.1); }
              else { starColor = Colors.red; starBg = Colors.red.withOpacity(0.1); }
            }
          } else if (type == 'numerasi') {
            final perkalian = data['perkalian'] as Map<String, dynamic>?;
            if (perkalian != null) {
              int fCount = 0;
              int lCount = 0;
              perkalian.forEach((k, v) {
                if (v['val'] != null && v['val'].toString().isNotEmpty) {
                  fCount++;
                  if (v['val'] == 'L') lCount++;
                }
              });
              if (fCount >= 8) {
                isFilled = true;
                if (lCount >= 7) { starColor = Colors.green; starBg = Colors.green.withOpacity(0.1); }
                else if (lCount >= 4) { starColor = Colors.orange; starBg = Colors.orange.withOpacity(0.1); }
                else { starColor = Colors.red; starBg = Colors.red.withOpacity(0.1); }
              }
            }
          }
        }
      } catch (e) {}

      return Column(
        children: [
          Text(label, style: const TextStyle(fontSize: 10)),
          const SizedBox(height: 4),
          InkWell(
            onTap: () {
              if (type == 'literasi') _openLiterasiSheet(s, rawText);
              else _openNumerasiSheet(s, rawText);
            },
            borderRadius: BorderRadius.circular(20),
            child: Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: starBg,
                border: Border.all(color: isFilled ? starColor : Colors.grey[300]!, width: 2),
              ),
              child: Icon(
                isFilled ? Icons.star : Icons.star_border,
                color: starColor,
                size: 24,
              ),
            ),
          ),
        ],
      );
    } else {
      // Minggu 3 - 20 (Normal Checkbox)
      return Column(
        children: [
          Text(label, style: const TextStyle(fontSize: 10)),
          Checkbox(
            value: _getBool(s, type),
            onChanged: (val) => _toggle(s['nim'], type, val ?? false),
          ),
        ],
      );
    }
  }
"""

if "Widget _buildNilaiColumn(" not in content:
    content = content.replace("  @override\n  Widget build(BuildContext context) {", build_column + "\n  @override\n  Widget build(BuildContext context) {")


with open("mobile_flutter/lib/screens/kokurikuler/koku_nilai_screen.dart", "w") as f:
    f.write(content)
