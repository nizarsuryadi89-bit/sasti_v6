import re

file_path = "mobile_flutter/lib/screens/dashboard/dashboard_screen.dart"
with open(file_path, "r") as f:
    content = f.read()

# Need to import PiketScreen
import_statement = "import '../piket/piket_screen.dart';\n"
if "piket_screen.dart" not in content:
    # insert after dashboard imports
    insert_pos = content.find("import '../kokurikuler/kokurikuler_screen.dart';")
    if insert_pos != -1:
        content = content[:insert_pos] + "import '../kokurikuler/kokurikuler_screen.dart';\n" + import_statement + content[insert_pos + len("import '../kokurikuler/kokurikuler_screen.dart';"):]
    else:
        # fallback
        content = import_statement + content

# Add the menu item if has_piket_today == true or admin
piket_menu_item = """
              if (_data?['has_piket_today'] == true || _data?['level'] == 'admin' || _data?['level'] == 'superadmin')
                _buildMenuIcon(Icons.how_to_reg, 'Piket', Colors.orange, PiketScreen(api: widget.api)),
"""

# Find the end of GridView children
target_str = "_buildMenuIcon(Icons.diversity_3, 'Ko-\\nKurikuler', Colors.purple, KokurikulerScreen(api: widget.api)),"
if target_str in content:
    content = content.replace(target_str, target_str + "\n" + piket_menu_item)

with open(file_path, "w") as f:
    f.write(content)
print("Dashboard patched.")
