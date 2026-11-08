import 'dart:io';

void main() {
  var file = File('lib/screens/dashboard/dashboard_screen.dart');
  var lines = file.readAsLinesSync();
  
  // Insert import dart:async;
  int importIdx = lines.indexWhere((l) => l.startsWith('import'));
  if (importIdx != -1) {
    lines.insert(importIdx, "import 'dart:async';");
  }

  // Insert state variables
  int stateIdx = lines.indexWhere((l) => l.contains('Map<String, dynamic>? _data;'));
  if (stateIdx != -1) {
    lines.insert(stateIdx + 1, "  final TextEditingController _searchController = TextEditingController();");
    lines.insert(stateIdx + 2, "  Timer? _debounce;");
    lines.insert(stateIdx + 3, "  List<dynamic> _searchResults = [];");
    lines.insert(stateIdx + 4, "  bool _isSearching = false;");
    lines.insert(stateIdx + 5, "  Map<String, dynamic>? _masterData;");
  }

  // Update initState to load master data
  int initIdx = lines.indexWhere((l) => l.contains('_loadDashboard();'));
  if (initIdx != -1) {
    lines.insert(initIdx + 1, "    _loadMasterData();");
  }

  // Add _loadMasterData function
  int loadIdx = lines.indexWhere((l) => l.contains('Future<void> _loadDashboard() async {'));
  if (loadIdx != -1) {
    lines.insert(loadIdx, """
  Future<void> _loadMasterData() async {
    try {
      final res = await widget.api.getMasterInputData();
      if (mounted) {
        setState(() {
          _masterData = res;
        });
      }
    } catch (e) {
      debugPrint('Error loading master data: \$e');
    }
  }

  @override
  void dispose() {
    _searchController.dispose();
    _debounce?.cancel();
    super.dispose();
  }

  void _onSearchChanged(String query) {
    if (_debounce?.isActive ?? false) _debounce!.cancel();
    if (query.isEmpty) {
      setState(() {
        _searchResults = [];
        _isSearching = false;
      });
      return;
    }
    
    setState(() {
      _isSearching = true;
    });

    _debounce = Timer(const Duration(milliseconds: 500), () async {
      try {
        final results = await widget.api.searchSiswa(query);
        if (mounted) {
          setState(() {
            _searchResults = results;
            _isSearching = false;
          });
        }
      } catch (e) {
        if (mounted) {
          setState(() {
            _isSearching = false;
          });
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('Gagal mencari: \$e')),
          );
        }
      }
    });
  }
""");
  }

  file.writeAsStringSync(lines.join('\n'));
}
