import re

with open("mobile_flutter/lib/screens/ppp/ppp_screen.dart", "r") as f:
    content = f.read()

# Add import SharedPreferences & jsonConvert if not exist
if "import 'package:shared_preferences/shared_preferences.dart';" not in content:
    content = content.replace("import 'package:flutter/material.dart';", "import 'dart:convert';\nimport 'package:flutter/material.dart';\nimport 'package:shared_preferences/shared_preferences.dart';\nimport 'monitoring_ppp_screen.dart';")

# Add state variable for user level
if "String? _userLevel;" not in content:
    state_class = "class _PppScreenState extends State<PppScreen> {"
    content = content.replace(state_class, state_class + "\n  String? _userLevel;\n")

# Modify initState to load user level
init_state = """  void initState() {
    super.initState();
    _loadData();
  }"""
init_state_new = """  void initState() {
    super.initState();
    _loadData();
    _loadUserLevel();
  }

  Future<void> _loadUserLevel() async {
    final prefs = await SharedPreferences.getInstance();
    final userStr = prefs.getString('user');
    if (userStr != null) {
      try {
        final user = jsonDecode(userStr);
        setState(() {
          _userLevel = user['level'];
        });
      } catch (e) {}
    }
  }"""
if "  Future<void> _loadUserLevel() async {" not in content:
    content = content.replace(init_state, init_state_new)

# Modify the button
old_button = """                ElevatedButton.icon(
                  onPressed: () {
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(content: Text('Fitur Rekap Ranking akan segera hadir')),
                    );
                  },
                  icon: const Icon(Icons.emoji_events, color: Colors.amber, size: 18),
                  label: const Text(
                    'Rekap Ranking',
                    style: TextStyle(color: Colors.white),
                  ),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: AppColors.primary,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(20),
                    ),
                    padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                  ),
                ),"""

new_buttons = """                Wrap(
                  spacing: 10,
                  runSpacing: 10,
                  alignment: WrapAlignment.center,
                  children: [
                    ElevatedButton.icon(
                      onPressed: () {
                        ScaffoldMessenger.of(context).showSnackBar(
                          const SnackBar(content: Text('Fitur Rekap Ranking akan segera hadir')),
                        );
                      },
                      icon: const Icon(Icons.emoji_events, color: Colors.amber, size: 18),
                      label: const Text(
                        'Rekap Ranking',
                        style: TextStyle(color: Colors.white),
                      ),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: AppColors.primary,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(20),
                        ),
                        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                      ),
                    ),
                    if (_userLevel == 'admin' || _userLevel == 'superadmin' || _userLevel == 'administrator' || _userLevel == 'kepsek')
                      ElevatedButton.icon(
                        onPressed: () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder: (_) => MonitoringPppScreen(api: widget.api),
                            ),
                          );
                        },
                        icon: const Icon(Icons.monitor_heart, color: Colors.white, size: 18),
                        label: const Text(
                          'Monitoring',
                          style: TextStyle(color: Colors.white),
                        ),
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Colors.blueAccent,
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(20),
                          ),
                          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                        ),
                      ),
                  ],
                ),"""

content = content.replace(old_button, new_buttons)

with open("mobile_flutter/lib/screens/ppp/ppp_screen.dart", "w") as f:
    f.write(content)

