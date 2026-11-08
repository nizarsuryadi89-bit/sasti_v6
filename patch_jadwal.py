import re

file_path = "mobile_flutter/lib/screens/dashboard/dashboard_screen.dart"
with open(file_path, "r") as f:
    content = f.read()

import_statement = "import '../piket/jadwal_piket_screen.dart';\n"
if "jadwal_piket_screen.dart" not in content:
    insert_pos = content.find("import '../piket/piket_screen.dart';")
    if insert_pos != -1:
        content = content[:insert_pos] + "import '../piket/piket_screen.dart';\n" + import_statement + content[insert_pos + len("import '../piket/piket_screen.dart';"):]
    else:
        content = import_statement + content

jadwal_piket_menu = """
              _buildMenuIcon(Icons.calendar_month, 'Jadwal\\nPiket', Colors.teal, JadwalPiketScreen(api: widget.api)),
"""

# add Jadwal Piket right before Piket
target_str = "_buildMenuIcon(Icons.how_to_reg, 'Piket', Colors.orange, PiketScreen(api: widget.api)),"
if target_str in content:
    content = content.replace(target_str, jadwal_piket_menu + "              " + target_str)

with open(file_path, "w") as f:
    f.write(content)
print("Dashboard patched for Jadwal Piket.")
