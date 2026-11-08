import 'dart:io';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:intl/intl.dart';
import 'dart:convert';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';
import 'kartu_siswa_screen.dart';

class EditProfileScreen extends StatefulWidget {
  final Map<String, dynamic> user;
  final ApiService api;

  const EditProfileScreen({super.key, required this.user, required this.api});

  @override
  State<EditProfileScreen> createState() => _EditProfileScreenState();
}

class _EditProfileScreenState extends State<EditProfileScreen> {
  bool _isLoading = false;
  bool _isFetching = true;
  File? _imageFile;
  final ImagePicker _picker = ImagePicker();
  
  final _formKey = GlobalKey<FormState>();
  final _alamatController = TextEditingController();
  final _hpController = TextEditingController();
  final _tempatLahirController = TextEditingController();
  DateTime? _tglLahir;
  
  String? _fotoUrl;
  bool _isSiswa = false;
  Map<String, dynamic>? _studentData;
  Map<String, dynamic>? _sekolahData;

  @override
  void initState() {
    super.initState();
    _isSiswa = (widget.user['level']?.toString().toLowerCase() ?? 'siswa') == 'siswa';
    _fotoUrl = widget.user['foto']?.toString();
    if (_isSiswa) {
      _fetchProfile();
    } else {
      _isFetching = false;
    }
  }
  
  Future<void> _fetchProfile() async {
    try {
      final res = await widget.api.getProfile();
      if (mounted) {
        if (res['success'] == true) {
          final data = res['data'];
          final sekolah = res['sekolah'];
          setState(() {
            _studentData = data;
            _sekolahData = sekolah;
            _alamatController.text = data['alamat_lengkap'] ?? '';
            _hpController.text = data['no_hp_ortu'] ?? '';
            _tempatLahirController.text = data['tempat_lahir'] ?? '';
            if (data['tgl_lahir'] != null && data['tgl_lahir'].toString().isNotEmpty) {
              _tglLahir = DateTime.tryParse(data['tgl_lahir'].toString());
            }
            if (data['foto'] != null) {
              _fotoUrl = data['foto'];
            }
          });
        }
      }
    } catch (e) {
      // Ignore
    } finally {
      if (mounted) {
        setState(() {
          _isFetching = false;
        });
      }
    }
  }

  Future<void> _selectDate(BuildContext context) async {
    final DateTime? picked = await showDatePicker(
      context: context,
      initialDate: _tglLahir ?? DateTime(2000),
      firstDate: DateTime(1980),
      lastDate: DateTime.now(),
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: ColorScheme.light(
              primary: AppColors.primary,
              onPrimary: Colors.white,
              onSurface: Colors.black,
            ),
          ),
          child: child!,
        );
      },
    );
    if (picked != null && picked != _tglLahir) {
      setState(() {
        _tglLahir = picked;
      });
    }
  }

  Future<void> _pickImage(ImageSource source) async {
    try {
      final pickedFile = await _picker.pickImage(source: source, maxWidth: 800, maxHeight: 800, imageQuality: 80);
      if (pickedFile != null) {
        setState(() {
          _imageFile = File(pickedFile.path);
        });
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error mengambil foto: $e')));
      }
    }
  }

  Future<void> _saveProfile() async {
    if (_isSiswa && !_formKey.currentState!.validate()) {
      return;
    }
    
    setState(() => _isLoading = true);
    
    try {
      // 1. Update Profile Data if Siswa
      if (_isSiswa) {
        final Map<String, dynamic> updateData = {
          'alamat_lengkap': _alamatController.text,
          'no_hp_ortu': _hpController.text,
          'tempat_lahir': _tempatLahirController.text,
        };
        if (_tglLahir != null) {
          updateData['tgl_lahir'] = DateFormat('yyyy-MM-dd').format(_tglLahir!);
        }
        
        final profileRes = await widget.api.updateProfile(updateData);
        if (!profileRes['success']) {
          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(profileRes['message'] ?? 'Gagal memperbarui data')));
            setState(() => _isLoading = false);
          }
          return;
        }
      }

      // 2. Upload Photo if selected
      if (_imageFile != null) {
        final response = await widget.api.uploadProfilePhoto(_imageFile!);
        if (response['success']) {
          final prefs = await SharedPreferences.getInstance();
          final newToken = response['data']['token'];
          if (newToken != null) {
            await prefs.setString('token', newToken);
            widget.api.init(); // Re-init to use new token
          }
        } else {
          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(response['message'] ?? 'Gagal mengunggah foto')));
            setState(() => _isLoading = false);
          }
          return;
        }
      }

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Profil berhasil diperbarui', style: TextStyle(color: Colors.white)), backgroundColor: Colors.green),
        );
        Navigator.pop(context, true); 
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Terjadi kesalahan: $e')),
        );
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  @override
  void dispose() {
    _alamatController.dispose();
    _hpController.dispose();
    _tempatLahirController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final isGuru = !_isSiswa;
    final bool hasFoto = _fotoUrl != null && _fotoUrl!.isNotEmpty;
    final String folder = isGuru ? 'foto_guru' : 'foto_siswa';

    return Scaffold(
      appBar: AppBar(
        title: const Text('Pengaturan Profil', style: TextStyle(color: Colors.white)),
        backgroundColor: AppColors.primary,
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: _isFetching 
        ? const Center(child: CircularProgressIndicator())
        : SingleChildScrollView(
            padding: const EdgeInsets.all(24),
            child: Form(
              key: _formKey,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  Center(
                    child: Stack(
                      alignment: Alignment.bottomRight,
                      children: [
                        Container(
                          width: 140,
                          height: 140,
                          decoration: BoxDecoration(
                            shape: BoxShape.circle,
                            color: AppColors.primary.withValues(alpha: 0.1),
                            border: Border.all(color: AppColors.primary.withValues(alpha: 0.3), width: 2),
                          ),
                          child: ClipOval(
                            child: _imageFile != null
                                ? Image.file(_imageFile!, fit: BoxFit.cover)
                                : (hasFoto
                                    ? Image.network(
                                        '${widget.api.baseUrl}/assets/$folder/$_fotoUrl',
                                        fit: BoxFit.cover,
                                        errorBuilder: (_, __, ___) => const Icon(Icons.person, size: 80, color: AppColors.primary),
                                      )
                                    : const Icon(Icons.person, size: 80, color: AppColors.primary)),
                          ),
                        ),
                        GestureDetector(
                          onTap: () {
                            showModalBottomSheet(
                              context: context,
                              builder: (BuildContext context) {
                                return SafeArea(
                                  child: Wrap(
                                    children: <Widget>[
                                      ListTile(
                                        leading: const Icon(Icons.photo_library),
                                        title: const Text('Pilih dari Galeri'),
                                        onTap: () {
                                          _pickImage(ImageSource.gallery);
                                          Navigator.of(context).pop();
                                        },
                                      ),
                                      ListTile(
                                        leading: const Icon(Icons.photo_camera),
                                        title: const Text('Ambil dari Kamera'),
                                        onTap: () {
                                          _pickImage(ImageSource.camera);
                                          Navigator.of(context).pop();
                                        },
                                      ),
                                    ],
                                  ),
                                );
                              },
                            );
                          },
                          child: Container(
                            padding: const EdgeInsets.all(12),
                            decoration: const BoxDecoration(
                              color: AppColors.primary,
                              shape: BoxShape.circle,
                            ),
                            child: const Icon(Icons.camera_alt, color: Colors.white, size: 24),
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 32),

                  if (_isSiswa) ...[
                    if (_studentData != null) ...[
                      ElevatedButton.icon(
                        onPressed: () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder: (context) => KartuSiswaScreen(
                                studentData: _studentData!,
                                sekolahData: _sekolahData,
                                api: widget.api,
                              ),
                            ),
                          );
                        },
                        icon: const Icon(Icons.credit_card, color: Colors.white),
                        label: const Text('Lihat E-Kartu Siswa', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Colors.blueAccent,
                          padding: const EdgeInsets.symmetric(vertical: 12),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(12),
                          ),
                        ),
                      ),
                      const SizedBox(height: 24),
                    ],

                    const Text('Informasi Data Diri', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 16),
                    
                    TextFormField(
                      controller: _tempatLahirController,
                      decoration: InputDecoration(
                        labelText: 'Tempat Lahir',
                        border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                      ),
                    ),
                    const SizedBox(height: 16),

                    InkWell(
                      onTap: () => _selectDate(context),
                      child: InputDecorator(
                        decoration: InputDecoration(
                          labelText: 'Tanggal Lahir',
                          border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                        ),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(_tglLahir != null ? DateFormat('dd MMM yyyy').format(_tglLahir!) : 'Pilih Tanggal'),
                            const Icon(Icons.calendar_today, size: 18),
                          ],
                        ),
                      ),
                    ),
                    const SizedBox(height: 16),

                    TextFormField(
                      controller: _hpController,
                      keyboardType: TextInputType.phone,
                      decoration: InputDecoration(
                        labelText: 'No. HP (WhatsApp)',
                        border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                      ),
                    ),
                    const SizedBox(height: 16),

                    TextFormField(
                      controller: _alamatController,
                      maxLines: 3,
                      decoration: InputDecoration(
                        labelText: 'Alamat Lengkap',
                        border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                      ),
                    ),
                  ],

                  const SizedBox(height: 48),
                  ElevatedButton(
                    onPressed: _isLoading ? null : _saveProfile,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppColors.primary,
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                    ),
                    child: _isLoading
                        ? const SizedBox(
                            height: 20,
                            width: 20,
                            child: CircularProgressIndicator(
                              strokeWidth: 2,
                              valueColor: AlwaysStoppedAnimation<Color>(Colors.white),
                            ),
                          )
                        : const Text(
                            'Simpan Perubahan',
                            style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white),
                          ),
                  ),
                ],
              ),
            ),
          ),
    );
  }
}
