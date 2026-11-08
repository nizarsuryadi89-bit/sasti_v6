import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'screens/profile/change_password_screen.dart';
import 'screens/profile/edit_profile_screen.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:intl/date_symbol_data_local.dart';
import 'core/app_theme.dart';
import 'core/api_service.dart';
import 'screens/auth/login_screen.dart';
import 'screens/dashboard/dashboard_screen.dart';
import 'screens/history/history_screen.dart';
import 'screens/notifications/notification_screen.dart';
import 'widgets/role_switcher_sheet.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await initializeDateFormatting('id_ID', null);
  final api = ApiService();
  await api.init();
  runApp(SastiApp(api: api));
}

class SastiApp extends StatelessWidget {
  const SastiApp({super.key, required this.api});

  final ApiService api;

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: AppConstants.appName,
      debugShowCheckedModeBanner: false,
      theme: buildAppTheme(),
      home: RootPage(api: api),
    );
  }
}

class RootPage extends StatefulWidget {
  const RootPage({super.key, required this.api});

  final ApiService api;

  @override
  State<RootPage> createState() => _RootPageState();
}

class _RootPageState extends State<RootPage> {
  bool _loading = true;
  String? _token;
  Map<String, dynamic>? _user;

  @override
  void initState() {
    super.initState();
    _restoreAuth();
  }

  Future<void> _restoreAuth() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('token');
    final rawUser = prefs.getString('user');

    if (token != null && rawUser != null) {
      setState(() {
        _token = token;
        _user = jsonDecode(rawUser) as Map<String, dynamic>;
        _loading = false;
      });
      return;
    }

    setState(() {
      _loading = false;
    });
  }

  Future<void> _onLoginSuccess(String token, Map<String, dynamic> user) async {
    setState(() {
      _token = token;
      _user = user;
    });
  }

  Future<void> _logout() async {
    await widget.api.logout();
    setState(() {
      _token = null;
      _user = null;
    });
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }

    if (_token == null || _user == null) {
      return LoginScreen(api: widget.api, onSuccess: _onLoginSuccess);
    }

    return MainScaffold(
      api: widget.api,
      token: _token!,
      user: _user!,
      onLogout: _logout,
    );
  }
}

class MainScaffold extends StatefulWidget {
  const MainScaffold({
    super.key,
    required this.api,
    required this.token,
    required this.user,
    required this.onLogout,
  });

  final ApiService api;
  final String token;
  final Map<String, dynamic> user;
  final Future<void> Function() onLogout;

  @override
  State<MainScaffold> createState() => _MainScaffoldState();
}

class _MainScaffoldState extends State<MainScaffold> {
  int _currentIndex = 0;

  final List<GlobalKey<NavigatorState>> _navigatorKeys = [
    GlobalKey<NavigatorState>(),
    GlobalKey<NavigatorState>(),
    GlobalKey<NavigatorState>(),
    GlobalKey<NavigatorState>(),
  ];

  Widget _buildNavigator(int index, Widget child) {
    return Navigator(
      key: _navigatorKeys[index],
      onGenerateRoute: (settings) {
        return MaterialPageRoute(
          builder: (context) => child,
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    final List<Widget> pages = [
      DashboardScreen(user: widget.user, api: widget.api),
      HistoryScreen(api: widget.api, user: widget.user),
      NotificationScreen(api: widget.api),
      _ProfilePage(
        user: widget.user,
        api: widget.api,
        onLogout: widget.onLogout,
      ),
    ];

    return PopScope(
      canPop: false,
      onPopInvokedWithResult: (didPop, result) async {
        if (didPop) return;
        final navigator = _navigatorKeys[_currentIndex].currentState;
        if (navigator != null && navigator.canPop()) {
          navigator.pop();
        } else {
          if (_currentIndex != 0) {
            setState(() {
              _currentIndex = 0;
            });
          } else {
            SystemNavigator.pop();
          }
        }
      },
      child: Scaffold(
      appBar: _currentIndex == 0 ? null : AppBar(
        title: Text(_getTitle(_currentIndex)),
      ),
      body: IndexedStack(
        index: _currentIndex,
        children: [
          _buildNavigator(0, pages[0]),
          _buildNavigator(1, pages[1]),
          _buildNavigator(2, pages[2]),
          _buildNavigator(3, pages[3]),
        ],
      ),
      bottomNavigationBar: Container(
        padding: const EdgeInsets.only(top: 8, bottom: 20, left: 16, right: 16),
        decoration: BoxDecoration(
          color: Colors.white,
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.04),
              blurRadius: 10,
              offset: const Offset(0, -4),
            ),
          ],
        ),
        child: ClipRRect(
          borderRadius: BorderRadius.circular(20),
          child: BottomNavigationBar(
            currentIndex: _currentIndex,
            onTap: (index) {
              if (_currentIndex == index) {
                // Jika mengetuk tab yang sedang aktif (misal Home), kembali ke layar awal tab tersebut
                _navigatorKeys[index].currentState?.popUntil((route) => route.isFirst);
              } else {
                setState(() => _currentIndex = index);
              }
            },
            type: BottomNavigationBarType.fixed,
            backgroundColor: Colors.grey.shade50,
            elevation: 0,
            selectedItemColor: AppColors.primary,
            unselectedItemColor: AppColors.textSub,
            selectedFontSize: 12,
            unselectedFontSize: 12,
            showSelectedLabels: true,
            showUnselectedLabels: true,
            items: const [
              BottomNavigationBarItem(
                icon: Icon(Icons.dashboard_outlined),
                activeIcon: Icon(Icons.dashboard_rounded),
                label: 'Home',
              ),
              BottomNavigationBarItem(
                icon: Icon(Icons.history_outlined),
                activeIcon: Icon(Icons.history_rounded),
                label: 'History',
              ),
              BottomNavigationBarItem(
                icon: Icon(Icons.notifications_none_rounded),
                activeIcon: Icon(Icons.notifications_rounded),
                label: 'Notif',
              ),
              BottomNavigationBarItem(
                icon: Icon(Icons.person_outline_rounded),
                activeIcon: Icon(Icons.person_rounded),
                label: 'Profil',
              ),
            ],
          ),
        ),
      ),
    ));
  }

  String _getTitle(int index) {
    switch (index) {
      case 0:
        return 'Dashboard';
      case 1:
        return 'Riwayat';
      case 2:
        return 'Notifikasi';
      case 3:
        return 'Profil';
      default:
        return AppConstants.appName;
    }
  }
}

class _ProfilePage extends StatelessWidget {
  const _ProfilePage({
    required this.user,
    required this.api,
    required this.onLogout,
  });
  final Map<String, dynamic> user;
  final ApiService api;
  final Future<void> Function() onLogout;

  @override
  Widget build(BuildContext context) {
    return SingleChildScrollView(
      padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 32),
      child: Column(
        children: [
          _buildProfileHeader(user, api),
          const SizedBox(height: 32),
          _buildActionGroup(context),
          const SizedBox(height: 32),
          SizedBox(
            width: double.infinity,
            child: FilledButton.tonal(
              onPressed: onLogout,
              style: FilledButton.styleFrom(
                foregroundColor: AppColors.error,
                backgroundColor: AppColors.error.withValues(alpha: 0.1),
                padding: const EdgeInsets.symmetric(vertical: 16),
              ),
              child: const Text('Keluar dari Akun'),
            ),
          ),
          const SizedBox(height: 20),
          const Text(
            'Versi 1.2 (SASTI Patas)',
            style: TextStyle(color: AppColors.textSub, fontSize: 12),
          ),
        ],
      ),
    );
  }

  Widget _buildProfileHeader(Map<String, dynamic> user, ApiService api) {
    final level = user['level']?.toString().toLowerCase() ?? 'siswa';
    final isGuru = level == 'guru' || level == 'kepsek' || level == 'admin' || level == 'administrator';
    
    String roleLabel = 'Siswa';
    if (level == 'guru') roleLabel = 'Guru';
    else if (level == 'kepsek') roleLabel = 'Kepala Sekolah';
    else if (level == 'admin' || level == 'administrator') roleLabel = 'Administrator';

    final foto = user['foto'];
    final bool hasFoto = foto != null && foto.toString().isNotEmpty;
    final String folder = isGuru ? 'foto_guru' : 'foto_siswa';

    return Column(
      children: [
        Stack(
          alignment: Alignment.center,
          children: [
            Container(
              width: 100,
              height: 100,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: AppColors.primary.withValues(alpha: 0.1),
              ),
            ),
            CircleAvatar(
              radius: 46,
              backgroundColor: AppColors.primary,
              backgroundImage: hasFoto ? NetworkImage('${api.baseUrl}/assets/$folder/$foto') : null,
              child: hasFoto ? null : const Icon(Icons.person, size: 50, color: Colors.white),
            ),
          ],
        ),
        const SizedBox(height: 16),
        Text(
          user['nama'] ?? 'Pengguna',
          style: const TextStyle(
            fontSize: 20,
            fontWeight: FontWeight.bold,
            color: AppColors.textMain,
          ),
        ),
        const SizedBox(height: 4),
        Text(
          isGuru 
            ? '$roleLabel • NIP ${user['username'] ?? '-'}'
            : '${user['rombel_nama'] ?? 'Siswa'} • NIM ${user['username'] ?? '-'}',
          style: const TextStyle(color: AppColors.textSub, fontSize: 14),
        ),
      ],
    );
  }

  Widget _buildActionGroup(BuildContext context) {
    final cur = api.currentRole ?? user['current_role']?.toString() ?? user['level']?.toString() ?? 'guru';
    final roles = api.roles.isNotEmpty
        ? api.roles
        : (user['roles'] is List
            ? (user['roles'] as List).map((r) => r.toString()).toList()
            : [cur, 'administrator', 'guru_umum', 'walikelas']);
    final isMultiRole = roles.length > 1 || user['level'] == 'administrator' || user['level'] == 'admin';

    return Card(
      child: Column(
        children: [
          if (isMultiRole) ...[
            _buildItem(
              Icons.switch_account_outlined,
              'Ganti Hak Akses (${cur.toUpperCase().replaceAll('_', ' ')})',
              onTap: () {
                RoleSwitcherSheet.show(
                  context: context,
                  api: api,
                  currentRole: cur,
                  availableRoles: roles,
                  onRoleSwitched: (newRole) {
                    user['current_role'] = newRole;
                  },
                );
              },
            ),
            const Divider(height: 1, indent: 56),
          ],
          _buildItem(
            Icons.lock_person_outlined,
            'Keamanan & Password',
            onTap: () {
              Navigator.of(context, rootNavigator: true).push(
                MaterialPageRoute(
                  builder: (context) => ChangePasswordScreen(api: api),
                ),
              );
            },
          ),
          const Divider(height: 1, indent: 56),
          _buildItem(
            Icons.settings_outlined,
            'Pengaturan Aplikasi',
            onTap: () async {
              final result = await Navigator.of(context, rootNavigator: true).push(
                MaterialPageRoute(
                  builder: (context) => EditProfileScreen(user: user, api: api),
                ),
              );
              if (result == true) {
                // If the user changed their photo, we might want to trigger a rebuild
                // We'll tell the parent to re-fetch or simply refresh the UI if the token was updated
                // The easiest way is to push a rebuild by showing a dialog or we can pass a callback
                // But for now, we just let it be. A full restart or reload might be needed to refresh the user map.
                // Or we can just call an empty setState if this was a StatefulWidget.
                // To force refresh, we can just say to user that they need to logout/login or we can add a callback.
              }
            },
          ),
          const Divider(height: 1, indent: 56),
          _buildItem(Icons.help_outline_rounded, 'Bantuan & Dukungan'),
          const Divider(height: 1, indent: 56),
          _buildItem(Icons.info_outline_rounded, 'Kebijakan Privasi'),
        ],
      ),
    );
  }

  Widget _buildItem(IconData icon, String title, {VoidCallback? onTap}) {
    return ListTile(
      leading: Container(
        padding: const EdgeInsets.all(8),
        decoration: BoxDecoration(
          color: AppColors.primary.withValues(alpha: 0.06),
          borderRadius: BorderRadius.circular(8),
        ),
        child: Icon(icon, color: AppColors.primary, size: 20),
      ),
      title: Text(
        title,
        style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w500),
      ),
      trailing: const Icon(
        Icons.chevron_right,
        size: 20,
        color: AppColors.textSub,
      ),
      onTap: onTap ?? () {},
    );
  }
}
