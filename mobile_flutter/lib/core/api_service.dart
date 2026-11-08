import 'dart:convert';
import 'dart:io';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:file_picker/file_picker.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'app_theme.dart';

class ApiService {
  static final ApiService _instance = ApiService._internal();
  factory ApiService() => _instance;
  ApiService._internal();

  String _baseUrl = '';
  String? _token;
  String? _currentRole;
  List<String> _roles = [];
  Map<String, dynamic>? _user;
  String? _walikelasRombel;

  Future<void> init() async {
    final prefs = await SharedPreferences.getInstance();
    _baseUrl = AppConstants.defaultBaseUrl;
    _token = prefs.getString('token');
    _currentRole = prefs.getString('current_role');
    _roles = prefs.getStringList('roles') ?? [];
    final userJson = prefs.getString('user');
    if (userJson != null) {
      try {
        _user = jsonDecode(userJson);
      } catch (_) {}
    }
    _walikelasRombel = prefs.getString('walikelas_rombel');
  }

  set baseUrl(String url) {
    _baseUrl = url;
    SharedPreferences.getInstance().then((p) => p.setString('base_url', url));
  }

  String get baseUrl => _baseUrl;
  String? get token => _token;
  String? get currentRole => _currentRole;
  List<String> get roles => _roles;
  Map<String, dynamic>? get user => _user;
  String? get walikelasRombel => _walikelasRombel;

  Future<Map<String, dynamic>> changePassword(String oldPassword, String newPassword) =>
      _request('/api/mobile/change_password', method: 'POST', body: {
        'old_password': oldPassword,
        'new_password': newPassword,
      });

  Future<Map<String, dynamic>> uploadProfilePhoto(File file) async {
    final uri = Uri.parse('$_baseUrl/api/mobile/upload_photo');
    final request = http.MultipartRequest('POST', uri);
    
    if (_token != null) {
      request.headers['Authorization'] = _token!;
    }

    request.files.add(await http.MultipartFile.fromPath('foto', file.path));

    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);
    
    if (response.statusCode >= 200 && response.statusCode < 300) {
      return jsonDecode(response.body);
    } else {
      throw Exception('Gagal mengunggah foto');
    }
  }

  Future<Map<String, dynamic>> login(String username, String password) async {
    final response = await _request(
      '/api/mobile/login',
      method: 'POST',
      body: {'username': username, 'password': password},
    );

    _token = response['token'] as String?;
    final prefs = await SharedPreferences.getInstance();
    if (_token != null) {
      await prefs.setString('token', _token!);
    }
    
    final userMap = response['user'] as Map<String, dynamic>?;
    if (userMap != null) {
      _user = userMap;
      await prefs.setString('user', jsonEncode(userMap));
      _currentRole = userMap['current_role']?.toString() ?? userMap['level']?.toString();
      final rawRoles = userMap['roles'];
      if (rawRoles is List) {
        _roles = rawRoles.map((r) => r.toString()).toList();
      }
      if (_currentRole != null) {
        await prefs.setString('current_role', _currentRole!);
      }
      await prefs.setStringList('roles', _roles);
    }

    return response;
  }

  Future<Map<String, dynamic>> switchRole(String role) async {
    Map<String, dynamic>? response;
    try {
      response = await _request(
        '/api/mobile/switch_role',
        method: 'POST',
        body: {'role': role},
        returnFullResponse: true,
      );

      if (response['success'] == true) {
        final data = response['data'] ?? {};
        final newToken = data['token']?.toString();
        if (newToken != null && newToken.isNotEmpty) {
          _token = newToken;
          final prefs = await SharedPreferences.getInstance();
          await prefs.setString('token', newToken);
        }
      }
    } catch (e) {
      debugPrint('switchRole API call fallback: $e');
    }

    _currentRole = role;
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('current_role', role);

    return response ?? {
      'success': true,
      'message': 'Berhasil beralih hak akses ke ${role.toUpperCase().replaceAll('_', ' ')}',
      'data': {
        'current_role': role,
        'roles': _roles,
      }
    };
  }

  Future<void> logout() async {
    _token = null;
    _currentRole = null;
    _roles = [];
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('token');
    await prefs.remove('user');
    await prefs.remove('current_role');
    await prefs.remove('roles');
  }

  Future<Map<String, dynamic>> getUserRoles() async {
    try {
      final res = await _request('/api/mobile/get_user_roles', returnFullResponse: true);
      if (res['success'] == true && res['data'] != null) {
        final data = res['data'];
        if (data['roles'] is List) {
          _roles = (data['roles'] as List).map((r) => r.toString()).toList();
          final prefs = await SharedPreferences.getInstance();
          await prefs.setStringList('roles', _roles);
        }
        if (data['current_role'] != null) {
          _currentRole = data['current_role'].toString();
          final prefs = await SharedPreferences.getInstance();
          await prefs.setString('current_role', _currentRole!);
        }
        return res;
      }
    } catch (e) {
      debugPrint('getUserRoles API call error: $e');
    }

    return {
      'success': true,
      'data': {
        'current_role': _currentRole ?? 'administrator',
        'roles': _roles.isNotEmpty ? _roles : ['administrator', 'guru_umum', 'walikelas'],
      }
    };
  }

  Future<Map<String, dynamic>> getDashboard() async {
    final data = await _request('/api/mobile/dashboard');
    if (data['summary'] is Map) {
      final summary = data['summary'] as Map<String, dynamic>;
      final prefs = await SharedPreferences.getInstance();
      if (summary['roles'] is List) {
        _roles = (summary['roles'] as List).map((r) => r.toString()).toList();
        await prefs.setStringList('roles', _roles);
      }
      if (summary['current_role'] != null) {
        _currentRole = summary['current_role'].toString();
        await prefs.setString('current_role', _currentRole!);
      }
      if (summary['walikelas_rombel'] != null) {
        _walikelasRombel = summary['walikelas_rombel'].toString();
        await prefs.setString('walikelas_rombel', _walikelasRombel!);
      }
    }
    return data;
  }
  Future<Map<String, dynamic>> getAbsensi({int limit = 20}) =>
      _request('/api/mobile/absensi?limit=$limit');
  Future<Map<String, dynamic>> getRiwayatPpp({int limit = 30}) async {
    try {
      final res = await _request('/api/mobile/riwayat_ppp?limit=$limit');
      return res;
    } catch (_) {
      try {
        final res = await getPppJadwal();
        final rawList = (res['data'] as List?) ?? (res['items'] as List?) ?? [];
        return {
          'items': rawList.map((j) {
            final map = j as Map<String, dynamic>;
            return {
              'rombel_nama': map['rombel_nama'] ?? 'Kelas',
              'hari': map['hari'] ?? '',
              'tanggal': 'Jadwal PPP',
              'status': 'Aktif',
              'total_absen': 0,
              'hadir_absen': 0,
            };
          }).toList()
        };
      } catch (e) {
        return {'items': []};
      }
    }
  }
  Future<Map<String, dynamic>> getReward({int limit = 20}) =>
      _request('/api/mobile/reward?limit=$limit');
  Future<Map<String, dynamic>> getPelanggaran({int limit = 20}) =>
      _request('/api/mobile/pelanggaran?limit=$limit');
  Future<Map<String, dynamic>> getRekapPelanggaranReward(String type) =>
      _request('/api/mobile/get_rekap_pelanggaran_reward?type=$type', returnFullResponse: true);
  Future<Map<String, dynamic>> getRiwayatPelanggaranReward(String type, String nim) =>
      _request('/api/mobile/get_riwayat_pelanggaran_reward?type=$type&nim=$nim', returnFullResponse: true);
  Future<Map<String, dynamic>> getNotifikasi({int limit = 50}) =>
      _request('/api/mobile/notifikasi?limit=$limit');
  Future<Map<String, dynamic>> markNotifAsRead(int id) =>
      _request('/api/mobile/notifikasi/read', method: 'POST', body: {'id': id});
  Future<Map<String, dynamic>> getMapel() =>
      _request('/api/mobile/mapel');
  Future<Map<String, dynamic>> getNilaiSiswa() =>
      _request('/api/mobile/get_nilai_siswa', returnFullResponse: true);
  Future<Map<String, dynamic>> getPppSiswa() =>
      _request('/api/mobile/get_ppp_siswa', returnFullResponse: true);
  Future<Map<String, dynamic>> getKuis(String jadwalId) =>
      _request('/api/mobile/get_kuis?jadwal_id=$jadwalId', returnFullResponse: true);
  Future<Map<String, dynamic>> getNilaiKuis(String kuisId) =>
      _request('/api/mobile/get_nilai_kuis?kuis_id=$kuisId', returnFullResponse: true);
  Future<Map<String, dynamic>> updateKuisPengaturan(Map<String, dynamic> data) =>
      _request('/api/mobile/update_kuis_pengaturan', method: 'POST', body: data, returnFullResponse: true);
  Future<Map<String, dynamic>> getPppJadwal({String? role}) {
    final activeRole = role ?? _currentRole;
    final query = (activeRole != null && activeRole.isNotEmpty) ? '?role=$activeRole' : '';
    return _request('/api/mobile/ppp_jadwal$query');
  }
  Future<Map<String, dynamic>> getPppDetail(String jadwalId, String tanggal) =>
      _request('/api/mobile/get_absensi_ppp_detail?jadwal_id=$jadwalId&tanggal=$tanggal', returnFullResponse: true);
  Future<Map<String, dynamic>> simpanAbsensiPpp(Map<String, dynamic> data) =>
      _request('/api/mobile/simpan_absensi_ppp', method: 'POST', body: data, returnFullResponse: true);
  Future<Map<String, dynamic>> simpanJurnalPpp(Map<String, dynamic> data) =>
      _request('/api/mobile/simpan_jurnal_ppp', method: 'POST', body: data, returnFullResponse: true);
  Future<Map<String, dynamic>> simpanKelengkapanPpp(Map<String, dynamic> data) =>
      _request('/api/mobile/simpan_kelengkapan_ppp', method: 'POST', body: data, returnFullResponse: true);
      
  Future<Map<String, dynamic>> getMonitoringPpp(String tanggal) =>
      _request('/api/mobile/monitoring_ppp?tanggal=$tanggal', returnFullResponse: true);
      
  Future<Map<String, dynamic>> getNilaiMapel(String jadwalId, String rombelId) =>
      _request('/api/mobile/get_nilai_mapel?jadwal_id=$jadwalId&rombel_id=$rombelId', returnFullResponse: true);

  Future<Map<String, dynamic>> simpanNilaiMapel(List<Map<String, dynamic>> data) =>
      _request('/api/mobile/simpan_nilai_mapel', method: 'POST', body: {'nilai': data}, returnFullResponse: true);

  Future<Map<String, dynamic>> getWaliKelas() =>
      _request('/api/mobile/wali_kelas');
  Future<Map<String, dynamic>> simpanBiodataWaliKelas(Map<String, dynamic> data) =>
      _request('/api/mobile/wali_kelas_simpan_biodata', method: 'POST', body: data, returnFullResponse: true);
  Future<Map<String, dynamic>> getJurnalWaliKelas(String nim) =>
      _request('/api/mobile/wali_kelas_jurnal?nim=$nim', returnFullResponse: true);
  Future<Map<String, dynamic>> simpanJurnalWaliKelas(Map<String, dynamic> data) =>
      _request('/api/mobile/wali_kelas_simpan_jurnal', method: 'POST', body: data, returnFullResponse: true);
  Future<Map<String, dynamic>> hapusJurnalWaliKelas(int id) =>
      _request('/api/mobile/wali_kelas_hapus_jurnal', method: 'POST', body: {'id': id}, returnFullResponse: true);
  Future<Map<String, dynamic>> getSiswaMapel(int jadwalId, {int? pertemuan}) {
    String url = '/api/mobile/absensi_siswa?jadwal_id=$jadwalId';
    if (pertemuan != null) url += '&p=$pertemuan';
    return _request(url);
  }
  Future<Map<String, dynamic>> simpanAbsensiMapel(Map<String, dynamic> data) =>
      _request('/api/mobile/simpan_absensi_mapel', method: 'POST', body: data);

  Future<Map<String, dynamic>> _request(
    String path, {
    String method = 'GET',
    Map<String, dynamic>? body,
    bool returnFullResponse = false,
  }) async {
    final uri = Uri.parse('${_baseUrl.replaceAll(RegExp(r'/+$'), '')}$path');
    final headers = {
      'Content-Type': 'application/json',
      if (_token != null) 'Authorization': 'Bearer $_token',
    };

    http.Response response;
    try {
      if (method == 'POST') {
        response = await http
            .post(uri, headers: headers, body: jsonEncode(body ?? {}))
            .timeout(const Duration(seconds: 15));
      } else {
        response = await http
            .get(uri, headers: headers)
            .timeout(const Duration(seconds: 15));
      }
    } catch (e) {
      throw Exception(
        'Gagal terhubung ke server. Jika menggunakan Android Emulator gunakan 10.0.2.2, jika iOS/Mac gunakan localhost atau IP lokal.',
      );
    }

    Map<String, dynamic> decoded;
    try {
      decoded = jsonDecode(response.body) as Map<String, dynamic>;
    } catch (e) {
      debugPrint('SERVER NON-JSON ERROR:\n${response.body}');
      if (e is FormatException) {
        throw Exception('Server mengembalikan HTML, bukan JSON. Response dari ${uri.toString()}: \n${response.body}');
      }
      throw Exception('Server mengembalikan HTML, bukan JSON. Response: ${response.body}');
    }

    if (response.statusCode < 200 ||
        response.statusCode >= 300 ||
        decoded['success'] != true) {
      throw Exception(
        decoded['message']?.toString() ??
            'Request error ${response.statusCode}',
      );
    }

    if (returnFullResponse) {
      return decoded;
    }

    return (decoded['data'] as Map<String, dynamic>? ?? {});
  }

  // =========================================================================
  // QUICK SEARCH & INPUT
  // =========================================================================

  Future<List<dynamic>> searchSiswa(String query) async {
    final response = await _request('/api/mobile/search_siswa?q=$query', returnFullResponse: true);
    if (response['data'] is List) {
      return response['data'] as List<dynamic>;
    }
    return [];
  }

  Future<Map<String, dynamic>> getMasterInputData() async {
    final response = await _request('/api/mobile/get_master_input', returnFullResponse: true);
    return response['data'] as Map<String, dynamic>? ?? {};
  }

  Future<Map<String, dynamic>> simpanRewardCepat(Map<String, dynamic> data) async {
    final response = await _request('/api/mobile/simpan_reward_cepat', method: 'POST', body: data, returnFullResponse: true);
    return response;
  }

  Future<Map<String, dynamic>> simpanKasusCepat(Map<String, dynamic> data) async {
    final response = await _request('/api/mobile/simpan_kasus_cepat', method: 'POST', body: data, returnFullResponse: true);
    return response;
  }

  Future<Map<String, dynamic>> simpanIzinCepat(Map<String, dynamic> data) async {
    final response = await _request('/api/mobile/simpan_izin_cepat', method: 'POST', body: data, returnFullResponse: true);
    return response;
  }

  // =========================================================================
  // NFC E-KTP
  // =========================================================================

  Future<Map<String, dynamic>> getUserByNfc(String uid) async {
    final response = await _request('/api/mobile/get_user_by_nfc?uid=$uid', returnFullResponse: true);
    return response;
  }

  Future<Map<String, dynamic>> registerNfc(Map<String, dynamic> data) async {
    final response = await _request('/api/mobile/register_nfc', method: 'POST', body: data, returnFullResponse: true);
    return response;
  }

  // =========================================================================
  // MATERI
  // =========================================================================

  Future<Map<String, dynamic>> getMateriDetail(String materiId) async {
    final response = await _request('/api/mobile/materi_detail?materi_id=$materiId', returnFullResponse: true);
    return response['data'] as Map<String, dynamic>? ?? {};
  }

  Future<Map<String, dynamic>> submitMateriRespon(String materiId, String jawaban, {PlatformFile? file}) async {
    final url = Uri.parse('$_baseUrl/api/mobile/submit_materi_respon');
    final request = http.MultipartRequest('POST', url);
    
    if (_token != null) {
      request.headers['Authorization'] = 'Bearer $_token';
    }
    
    request.fields['materi_id'] = materiId;
    request.fields['jawaban'] = jawaban;
    
    if (file != null) {
      if (file.bytes != null) {
        request.files.add(http.MultipartFile.fromBytes(
          'file_respon',
          file.bytes!,
          filename: file.name,
        ));
      } else if (file.path != null) {
        request.files.add(await http.MultipartFile.fromPath('file_respon', file.path!));
      }
    }
    
    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);
    
    if (response.statusCode >= 200 && response.statusCode < 300) {
      return jsonDecode(response.body);
    } else {
      throw Exception('Failed to submit respon: ${response.statusCode}');
    }
  }

  // =========================================================================
  // MATERI (GURU)
  // =========================================================================

  Future<List<dynamic>> getMateriGuru(String jadwalId) async {
    final response = await _request('/api/mobile/get_materi_guru?jadwal_id=$jadwalId', returnFullResponse: true);
    return response['data'] as List<dynamic>? ?? [];
  }

  Future<Map<String, dynamic>> getMateriGuruFull(String jadwalId) async {
    final response = await _request('/api/mobile/get_materi_guru?jadwal_id=$jadwalId', returnFullResponse: true);
    return response;
  }

  Future<Map<String, dynamic>> simpanMateriGuru(Map<String, dynamic> data) async {
    final response = await _request('/api/mobile/simpan_materi_guru', method: 'POST', body: data, returnFullResponse: true);
    return response;
  }

  Future<Map<String, dynamic>> hapusMateriGuru(int id) async {
    final response = await _request('/api/mobile/hapus_materi_guru', method: 'POST', body: {'id': id}, returnFullResponse: true);
    return response;
  }

  Future<Map<String, dynamic>> toggleMateriStatusGuru(int id) async {
    final response = await _request('/api/mobile/toggle_materi_status_guru', method: 'POST', body: {'id': id}, returnFullResponse: true);
    return response;
  }

  Future<Map<String, dynamic>> getMateriResponGuru(String materiId, String rombelId) async {
    final response = await _request('/api/mobile/get_materi_respon_guru?materi_id=$materiId&rombel_id=$rombelId', returnFullResponse: true);
    return response['data'] as Map<String, dynamic>? ?? {};
  }

  Future<Map<String, dynamic>> updateResponMateriGuru(int responId, double? skor, String? feedback) async {
    final body = <String, dynamic>{'respon_id': responId};
    if (skor != null) body['skor'] = skor;
    if (feedback != null) body['feedback'] = feedback;

    final response = await _request('/api/mobile/update_respon_materi_guru', method: 'POST', body: body, returnFullResponse: true);
    return response;
  }

  // =========================================================================
  // KUIS MOBILE (NATIVE)
  // =========================================================================

  Future<Map<String, dynamic>> getKerjakanKuis(String kuisId) =>
      _request('/api/mobile/get_kerjakan_kuis?kuis_id=$kuisId', returnFullResponse: true);

  Future<Map<String, dynamic>> autosaveKuisMobile(String kuisId, String jawabanJson) =>
      _request('/api/mobile/autosave_kuis_mobile', method: 'POST', body: {
        'kuis_id': kuisId,
        'jawaban': jawabanJson
      }, returnFullResponse: true);

  Future<Map<String, dynamic>> submitKuisMobile(String kuisId, String jawabanJson) =>
      _request('/api/mobile/submit_kuis_mobile', method: 'POST', body: {
        'kuis_id': kuisId,
        'jawaban': jawabanJson
      }, returnFullResponse: true);

  Future<Map<String, dynamic>> diskualifikasiKuisMobile(String kuisId) =>
      _request('/api/mobile/diskualifikasi_kuis_mobile', method: 'POST', body: {
        'kuis_id': kuisId
      }, returnFullResponse: true);

  Future<Map<String, dynamic>> get7KahiHistory() =>
      _request('/api/mobile/get_7kahi_history', method: 'GET', returnFullResponse: true);

  Future<Map<String, dynamic>> check7KahiToday() =>
      _request('/api/mobile/check_7kahi_today', method: 'GET', returnFullResponse: true);

  Future<Map<String, dynamic>> submit7Kahi(Map<String, dynamic> data) =>
      _request('/api/mobile/submit_7kahi', method: 'POST', body: data, returnFullResponse: true);

  Future<Map<String, dynamic>> get(String endpoint) => 
      _request('/api/mobile/$endpoint', returnFullResponse: true);
      
  Future<Map<String, dynamic>> post(String endpoint, Map<String, dynamic> body) => 
      _request('/api/mobile/$endpoint', method: 'POST', body: body, returnFullResponse: true);

  Future<Map<String, dynamic>> getEkskulList() =>
      _request('/api/mobile/get_ekskul_list', method: 'GET', returnFullResponse: true);

  Future<Map<String, dynamic>> getMyEkskul() =>
      _request('/api/mobile/get_my_ekskul', method: 'GET', returnFullResponse: true);

  Future<Map<String, dynamic>> daftarEkskul(List<int> ekskulIds) =>
      _request('/api/mobile/daftar_ekskul', method: 'POST', body: {'ekskul_ids': ekskulIds}, returnFullResponse: true);

  Future<Map<String, dynamic>> getRiwayatEkskul() =>
      _request('/api/mobile/get_riwayat_ekskul', method: 'GET', returnFullResponse: true);

  Future<Map<String, dynamic>> getRiwayatIzin() =>
      _request('/api/mobile/get_riwayat_izin', method: 'GET', returnFullResponse: true);

  Future<Map<String, dynamic>> submitPengajuanIzin(
    String jenis,
    String tanggalMulai,
    String tanggalSelesai,
    String alasan,
    File? fotoBukti,
  ) async {
    final uri = Uri.parse('$_baseUrl/api/mobile/ajukan_izin');
    final request = http.MultipartRequest('POST', uri);
    
    if (_token != null) {
      request.headers['Authorization'] = _token!;
    }

    request.fields['jenis'] = jenis;
    request.fields['tanggal_mulai'] = tanggalMulai;
    request.fields['tanggal_selesai'] = tanggalSelesai;
    request.fields['alasan'] = alasan;

    if (fotoBukti != null) {
      request.files.add(await http.MultipartFile.fromPath('foto_bukti', fotoBukti.path));
    }

    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);
    
    if (response.statusCode >= 200 && response.statusCode < 300) {
      return jsonDecode(response.body);
    } else {
      throw Exception('Gagal mengirim pengajuan izin: ${response.statusCode}');
    }
  }

  Future<Map<String, dynamic>> getProfile() =>
      _request('/api/mobile/get_profile', method: 'GET', returnFullResponse: true);

  Future<Map<String, dynamic>> updateProfile(Map<String, dynamic> data) =>
      _request('/api/mobile/update_profile', method: 'POST', body: data, returnFullResponse: true);

  // =========================================================================
  // WARTA & BERITA TERBARU
  // =========================================================================

  Future<List<dynamic>> getBerita({String? kategori, String? query, int limit = 10}) async {
    // 1. Coba lewat API endpoint /api/mobile/get_berita
    try {
      final qParams = <String>[];
      if (limit > 0) qParams.add('limit=$limit');
      if (kategori != null && kategori.isNotEmpty && kategori != 'Semua') {
        qParams.add('kategori=${Uri.encodeComponent(kategori)}');
      }
      if (query != null && query.isNotEmpty) {
        qParams.add('q=${Uri.encodeComponent(query)}');
      }
      final queryString = qParams.isNotEmpty ? '?${qParams.join('&')}' : '';
      final res = await _request('/api/mobile/get_berita$queryString', returnFullResponse: true);
      if (res['success'] == true && res['data'] is List) {
        return res['data'] as List<dynamic>;
      }
    } catch (e) {
      debugPrint('getBerita API endpoint fallback: $e');
    }

    // 2. Fallback: Parse langsung dari web resmi SMAN 4 Tasikmalaya
    try {
      final webUrl = Uri.parse(
        'https://sman4-tsm.sch.id/web/berita' +
            (kategori != null && kategori != 'Semua' ? '?kategori=${Uri.encodeComponent(kategori)}' : '') +
            (query != null && query.isNotEmpty ? '?q=${Uri.encodeComponent(query)}' : ''),
      );
      final response = await http.get(webUrl).timeout(const Duration(seconds: 8));
      if (response.statusCode == 200) {
        final list = _parseBeritaHtml(response.body);
        if (list.isNotEmpty) {
          if (limit > 0 && list.length > limit) {
            return list.sublist(0, limit);
          }
          return list;
        }
      }
    } catch (e) {
      debugPrint('getBerita HTML parse error: $e');
    }

    return [];
  }

  List<Map<String, dynamic>> _parseBeritaHtml(String html) {
    final List<Map<String, dynamic>> items = [];
    final cardRegex = RegExp(
      r'<div class="web-card h-100 d-flex flex-column">(.*?)<\/div>\s*<\/div>\s*<\/div>',
      dotAll: true,
    );
    final matches = cardRegex.allMatches(html);

    for (final match in matches) {
      final block = match.group(1) ?? '';

      // Gambar
      String gambarUrl = 'https://sman4-tsm.sch.id/assets/web/berita1.jpg';
      final imgMatch = RegExp(r'<img[^>]+src="([^"]+)"').firstMatch(block);
      if (imgMatch != null) {
        final src = imgMatch.group(1) ?? '';
        if (src.startsWith('http')) {
          gambarUrl = src;
        } else {
          gambarUrl = 'https://sman4-tsm.sch.id/${src.replaceAll(RegExp(r'^/+'), '')}';
        }
      }

      // Kategori
      String kategori = 'Berita';
      final badgeMatch = RegExp(r'<span class="badge[^>]*>([^<]+)<\/span>').firstMatch(block);
      if (badgeMatch != null) {
        kategori = badgeMatch.group(1)?.trim() ?? 'Berita';
      }

      // Tanggal
      String tanggal = '';
      final tglMatch = RegExp(r'calendar-event[^>]*><\/i>\s*([^<]+)').firstMatch(block);
      if (tglMatch != null) {
        tanggal = tglMatch.group(1)?.trim() ?? '';
      }

      // Penulis
      String penulis = 'SMAN 4 Tasikmalaya';
      final penulisMatch = RegExp(r'bi-person[^>]*><\/i>\s*([^<]+)').firstMatch(block);
      if (penulisMatch != null) {
        penulis = penulisMatch.group(1)?.trim() ?? 'SMAN 4 Tasikmalaya';
      }

      // Judul & Slug
      String judul = '';
      String slug = '';
      final linkMatch = RegExp(
        r'<h5[^>]*>.*?<a[^>]+href="([^"]*\/berita_detail\/([^"]*))"[^>]*>(.*?)<\/a>',
        dotAll: true,
      ).firstMatch(block);
      if (linkMatch != null) {
        slug = linkMatch.group(2)?.trim() ?? '';
        judul = linkMatch.group(3)?.replaceAll(RegExp(r'<[^>]*>'), '').trim() ?? '';
      }

      // Ringkasan
      String ringkasan = '';
      final descMatch = RegExp(r'<p class="text-muted[^>]*>([^<]+)<\/p>').firstMatch(block);
      if (descMatch != null) {
        ringkasan = descMatch.group(1)?.trim() ?? '';
      }

      // Hits
      int dibaca = 0;
      final hitsMatch = RegExp(r'([0-9]+)\s*hits').firstMatch(block);
      if (hitsMatch != null) {
        dibaca = int.tryParse(hitsMatch.group(1) ?? '0') ?? 0;
      }

      if (judul.isNotEmpty) {
        items.add({
          'id': slug,
          'slug': slug,
          'judul': judul,
          'kategori': kategori,
          'tanggal': tanggal,
          'penulis': penulis,
          'ringkasan': ringkasan,
          'isi': ringkasan,
          'gambar_url': gambarUrl,
          'dibaca': dibaca,
        });
      }
    }
    return items;
  }

  Future<Map<String, dynamic>> getBeritaDetail(String slugOrId) async {
    // 1. Coba lewat API endpoint
    try {
      final res = await _request(
        '/api/mobile/get_berita_detail?slug=${Uri.encodeComponent(slugOrId)}&id=${Uri.encodeComponent(slugOrId)}',
        returnFullResponse: true,
      );
      if (res['success'] == true && res['data'] is Map) {
        return res['data'] as Map<String, dynamic>;
      }
    } catch (e) {
      debugPrint('getBeritaDetail API fallback: $e');
    }

    // 2. Fallback: Parse langsung dari web resmi
    try {
      final webUrl = Uri.parse('https://sman4-tsm.sch.id/web/berita_detail/$slugOrId');
      final response = await http.get(webUrl).timeout(const Duration(seconds: 8));
      if (response.statusCode == 200) {
        final html = response.body;

        String judul = '';
        final titleMatch = RegExp(r'<h1[^>]*>(.*?)<\/h1>', dotAll: true).firstMatch(html);
        if (titleMatch != null) {
          judul = titleMatch.group(1)?.replaceAll(RegExp(r'<[^>]*>'), '').trim() ?? '';
        }

        String kategori = 'Berita Utama';
        final katMatch = RegExp(r'<span class="badge[^>]*>([^<]+)<\/span>').firstMatch(html);
        if (katMatch != null) {
          kategori = katMatch.group(1)?.trim() ?? 'Berita Utama';
        }

        String tanggal = '';
        final tglMatch = RegExp(r'calendar-event[^>]*><\/i>\s*([^<]+)').firstMatch(html);
        if (tglMatch != null) {
          tanggal = tglMatch.group(1)?.trim() ?? '';
        }

        String penulis = 'SMAN 4 Tasikmalaya';
        final penMatch = RegExp(r'person-circle[^>]*><\/i>\s*([^<]+)').firstMatch(html);
        if (penMatch != null) {
          penulis = penMatch.group(1)?.trim() ?? 'SMAN 4 Tasikmalaya';
        }

        String gambarUrl = 'https://sman4-tsm.sch.id/assets/web/berita1.jpg';
        final imgMatch = RegExp(r'<div class="rounded-4[^>]*>\s*<img[^>]+src="([^"]+)"').firstMatch(html);
        if (imgMatch != null) {
          final src = imgMatch.group(1) ?? '';
          if (src.startsWith('http')) {
            gambarUrl = src;
          } else {
            gambarUrl = 'https://sman4-tsm.sch.id/${src.replaceAll(RegExp(r'^/+'), '')}';
          }
        }

        String isi = '';
        final contentMatch = RegExp(
          r'<div[^>]*class="[^"]*article-content[^"]*"[^>]*>(.*?)<\/div>',
          dotAll: true,
        ).firstMatch(html);
        if (contentMatch != null) {
          isi = contentMatch.group(1)?.trim() ?? '';
        }

        int dibaca = 0;
        final dibacaMatch = RegExp(r'Dibaca\s*([0-9]+)\s*kali').firstMatch(html);
        if (dibacaMatch != null) {
          dibaca = int.tryParse(dibacaMatch.group(1) ?? '0') ?? 0;
        }

        return {
          'slug': slugOrId,
          'judul': judul,
          'kategori': kategori,
          'tanggal': tanggal,
          'penulis': penulis,
          'gambar_url': gambarUrl,
          'isi': isi,
          'dibaca': dibaca,
        };
      }
    } catch (e) {
      debugPrint('getBeritaDetail HTML parse error: $e');
    }

    return {};
  }
}
