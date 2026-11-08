import re

with open("mobile_flutter/lib/screens/kokurikuler/widgets/koku_literasi_bottom_sheet.dart", "r") as f:
    content = f.read()

if "import 'package:shared_preferences/shared_preferences.dart';" not in content:
    content = content.replace("import 'package:flutter/material.dart';", "import 'package:flutter/material.dart';\nimport 'package:shared_preferences/shared_preferences.dart';")

parse_data_old = """      }
    } catch (e) {
      // ignore parsing error
    }
    _calculateSkor();
  }"""

parse_data_new = """      }
    } catch (e) {
      // ignore parsing error
    }
    
    if (pengujiController.text.isEmpty) {
      _loadPenguji();
    }
    _calculateSkor();
  }

  Future<void> _loadPenguji() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final userStr = prefs.getString('user');
      if (userStr != null) {
        final user = jsonDecode(userStr);
        if (mounted) {
          setState(() {
            pengujiController.text = user['nama'] ?? user['username'] ?? '';
          });
        }
      }
    } catch (e) {}
  }"""

content = content.replace(parse_data_old, parse_data_new)

with open("mobile_flutter/lib/screens/kokurikuler/widgets/koku_literasi_bottom_sheet.dart", "w") as f:
    f.write(content)

