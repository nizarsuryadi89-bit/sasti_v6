import re

with open("mobile_flutter/lib/screens/mapel/mapel_screen.dart", "r") as f:
    content = f.read()

# Check if import is already there
if "import 'input_nilai_screen.dart';" not in content:
    content = content.replace(
        "import 'absensi_pelanggaran_screen.dart';",
        "import 'absensi_pelanggaran_screen.dart';\nimport 'input_nilai_screen.dart';"
    )

new_button = """                ),
              ),
            ),
            const SizedBox(height: 8),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                onPressed: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => InputNilaiScreen(
                        api: widget.api,
                        jadwal: item,
                      ),
                    ),
                  );
                },
                icon: const Icon(Icons.grading_rounded, size: 20),
                label: const Text(
                  'Isi Nilai',
                  style: TextStyle(fontWeight: FontWeight.bold),
                ),
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.orange.shade700,
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 12),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(8),
                  ),
                  elevation: 0,
                ),
              ),
            ),"""

content = content.replace("                ),\n              ),\n            ),", new_button, 1)

with open("mobile_flutter/lib/screens/mapel/mapel_screen.dart", "w") as f:
    f.write(content)

