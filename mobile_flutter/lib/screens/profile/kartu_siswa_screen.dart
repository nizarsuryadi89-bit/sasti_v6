import 'dart:ui' as ui;
import 'dart:typed_data';
import 'package:flutter/rendering.dart';
import 'package:gal/gal.dart';
import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:qr_flutter/qr_flutter.dart';
import '../../core/api_service.dart';

class KartuSiswaScreen extends StatefulWidget {
  final Map<String, dynamic> studentData;
  final Map<String, dynamic>? sekolahData;
  final ApiService api;

  const KartuSiswaScreen({
    super.key,
    required this.studentData,
    this.sekolahData,
    required this.api,
  });

  @override
  State<KartuSiswaScreen> createState() => _KartuSiswaScreenState();
}

class _KartuSiswaScreenState extends State<KartuSiswaScreen> {
  final GlobalKey _globalKey = GlobalKey();
  bool _isSaving = false;

  String _formatDate(String? dateStr) {
    if (dateStr == null || dateStr.isEmpty) return '-';
    try {
      final date = DateTime.parse(dateStr);
      return DateFormat('dd/MM/yyyy').format(date);
    } catch (e) {
      return dateStr;
    }
  }

  Future<void> _saveAsImage() async {
    setState(() => _isSaving = true);
    try {
      // Tunggu sebentar untuk pastikan frame terakhir sudah ter-render
      await Future.delayed(const Duration(milliseconds: 100));
      RenderRepaintBoundary boundary = _globalKey.currentContext!
          .findRenderObject() as RenderRepaintBoundary;
      
      // Ambil gambar (pixelRatio bisa dinaikkan agar resolusi HD)
      ui.Image image = await boundary.toImage(pixelRatio: 3.0);
      ByteData? byteData = await image.toByteData(format: ui.ImageByteFormat.png);
      Uint8List pngBytes = byteData!.buffer.asUint8List();

      // Minta permission & Save ke Gallery (Gal package)
      bool hasAccess = await Gal.hasAccess();
      if (!hasAccess) {
        await Gal.requestAccess();
      }
      
      await Gal.putImageBytes(pngBytes, name: 'KartuSiswa_${widget.studentData['nim']}');
      
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Kartu berhasil didownload ke Galeri'),
            backgroundColor: Colors.green,
          ),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Gagal mendownload kartu: $e'),
            backgroundColor: Colors.red,
          ),
        );
      }
    } finally {
      if (mounted) {
        setState(() => _isSaving = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final data = widget.studentData;
    final sekolah = widget.sekolahData ?? {};
    final String nama = data['nama'] ?? '-';
    final String nim = data['nim'] ?? '-';
    final String nisn = data['nisn'] != null ? '00${data['nisn']}' : '-';
    final String rombel = data['rombel_nama'] ?? '-';
    final String jk = (data['jenis_kelamin']?.toString().toLowerCase() == 'l')
        ? 'Laki-laki'
        : 'Perempuan';
    final String ttl =
        '${data['tempat_lahir'] ?? '-'}, ${_formatDate(data['tgl_lahir']?.toString())}';
    final String agama = data['agama'] ?? '-';
    final String alamat = data['alamat_lengkap'] ?? '-';
    final String foto = data['foto']?.toString() ?? '';
    
    // Data Sekolah
    final String kepsek = sekolah['kepsek'] ?? 'Nama Kepala Sekolah';
    final String nipKepsek = sekolah['nip'] ?? 'NIP. 19800101 200501 1 001';
    final String kota = sekolah['kota'] ?? 'Tasikmalaya';
    final String alamatSekolah = sekolah['alamat'] ?? 'Alamat Sekolah Belum Diatur';

    // QR Code text
    final String qrData = nim;

    return Scaffold(
      backgroundColor: Colors.grey.shade200,
      appBar: AppBar(
        title: const Text(
          'E-Kartu Pelajar',
          style: TextStyle(color: Colors.white),
        ),
        backgroundColor: const Color(0xFF0D47A1), // Biru Tua
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20.0),
        child: Center(
          child: Column(
            children: [
              // Tombol Download
              ElevatedButton.icon(
                onPressed: _isSaving ? null : _saveAsImage,
                icon: _isSaving 
                    ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                    : const Icon(Icons.download, color: Colors.white),
                label: Text(
                  _isSaving ? 'Menyimpan...' : 'Download JPG',
                  style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
                ),
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF0D47A1),
                  padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                ),
              ),
              const SizedBox(height: 20),

              // Area yang akan diexport sebagai gambar
              RepaintBoundary(
                key: _globalKey,
                child: Container(
                  color: Colors.grey.shade200, // Background persis sama dengan scaffold
                  padding: const EdgeInsets.symmetric(vertical: 20.0),
                  child: Column(
                    children: [
                      // Kartu Container (Layout Depan)
                      Container(
                        width: 300,
                        height: 480,
                decoration: BoxDecoration(
                  gradient: const LinearGradient(
                    colors: [
                      Color(0xFF1565C0),
                      Color(0xFF0D47A1),
                    ], // Nuansa Biru
                    begin: Alignment.topLeft,
                    end: Alignment.bottomRight,
                  ),
                  borderRadius: BorderRadius.circular(16),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withValues(alpha: 0.15),
                      blurRadius: 20,
                      offset: const Offset(0, 10),
                    ),
                  ],
                ),
                child: Stack(
                  children: [
                    // --- Desain Latar Belakang Lengkung ---
                    Positioned(
                      top: 0,
                      right: 0,
                      child: Container(
                        width: 150,
                        height: 150,
                        decoration: BoxDecoration(
                          color: Colors.white.withValues(alpha: 0.1),
                          borderRadius: const BorderRadius.only(
                            bottomLeft: Radius.circular(150),
                            topRight: Radius.circular(16),
                          ),
                        ),
                      ),
                    ),
                    Positioned(
                      bottom: 0,
                      left: 0,
                      child: Container(
                        width: 200,
                        height: 200,
                        decoration: BoxDecoration(
                          color: Colors.black.withValues(alpha: 0.1),
                          borderRadius: const BorderRadius.only(
                            topRight: Radius.circular(200),
                            bottomLeft: Radius.circular(16),
                          ),
                        ),
                      ),
                    ),

                    // --- Garis Aksen Kuning (Kiri) ---
                    Positioned(
                      top: 40,
                      bottom: 150,
                      left: 15,
                      child: Container(
                        width: 4,
                        decoration: BoxDecoration(
                          color: const Color(0xFFFFCA28), // Kuning
                          borderRadius: BorderRadius.circular(2),
                        ),
                      ),
                    ),
                    
                    // --- Bulatan Latar Foto ---
                    Positioned(
                      top: 50,
                      left: -20,
                      child: Container(
                        width: 150,
                        height: 150,
                        decoration: BoxDecoration(
                          shape: BoxShape.circle,
                          color: const Color(
                            0xFFFFCA28,
                          ).withValues(alpha: 0.2), // Kuning transparan
                        ),
                      ),
                    ),

                    // --- 1. Logo Sekolah (Kanan Atas) ---
                    Positioned(
                      top: 20,
                      right: 20,
                      child: Container(
                        width: 55,
                        height: 55,
                        decoration: BoxDecoration(
                          color: Colors.white,
                          shape: BoxShape.circle,
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withValues(alpha: 0.2),
                              blurRadius: 5,
                            ),
                          ],
                        ),
                        padding: const EdgeInsets.all(4),
                        child: Image.asset(
                          'assets/2.png',
                          fit: BoxFit.contain,
                          errorBuilder: (_, __, ___) => const Icon(
                            Icons.school,
                            color: Color(0xFF0D47A1),
                            size: 30,
                          ),
                        ),
                      ),
                    ),

                    // --- 2. Teks Vertikal KARTU PELAJAR (Kanan) ---
                    Positioned(
                      top: 100,
                      right: 20,
                      bottom: 120, // Menghindari nama
                      child: RotatedBox(
                        quarterTurns: 1, // Memutar 90 derajat searah jarum jam
                        child: const Text(
                          'KARTU PELAJAR',
                          style: TextStyle(
                            color: Color(0xFFFFCA28), // Kuning
                            fontWeight: FontWeight.w900,
                            fontSize: 22,
                            letterSpacing: 6, // Jarak antar huruf biar keren
                          ),
                        ),
                      ),
                    ),

                    // --- 3. Foto Siswa (Tengah Kiri) ---
                    Positioned(
                      top: 40,
                      left: 30,
                      right: 90,
                      bottom: 130,
                      child: Container(
                        decoration: BoxDecoration(
                          color: Colors.white,
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(
                            color: const Color(0xFFFFCA28),
                            width: 3,
                          ),
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withValues(alpha: 0.3),
                              blurRadius: 10,
                              offset: const Offset(0, 5),
                            ),
                          ],
                        ),
                        child: ClipRRect(
                          borderRadius: BorderRadius.circular(9),
                          child: foto.isNotEmpty
                              ? Image.network(
                                  '${widget.api.baseUrl}/assets/foto_siswa/$foto',
                                  fit: BoxFit.cover,
                                  alignment: Alignment.topCenter,
                                  errorBuilder: (_, __, ___) => const Icon(
                                    Icons.person,
                                    size: 100,
                                    color: Colors.grey,
                                  ),
                                )
                              : const Icon(
                                  Icons.person,
                                  size: 100,
                                  color: Colors.grey,
                                ),
                        ),
                      ),
                    ),

                    // --- 4. QR Code & Nama (Bawah Kiri) ---
                    Positioned(
                      bottom: 25,
                      left: 25,
                      right: 20,
                      child: Row(
                        crossAxisAlignment: CrossAxisAlignment.end,
                        children: [
                          // QR Code
                          Container(
                            width: 75,
                            height: 75,
                            padding: const EdgeInsets.all(4),
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(8),
                              border: Border.all(
                                color: const Color(0xFFFFCA28),
                                width: 2,
                              ),
                            ),
                            child: QrImageView(
                              data: qrData,
                              version: QrVersions.auto,
                              backgroundColor: Colors.white,
                              errorCorrectionLevel: QrErrorCorrectLevel.M,
                            ),
                          ),
                          const SizedBox(width: 15),

                          // Nama dan NIS
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              mainAxisAlignment: MainAxisAlignment.end,
                              children: [
                                Text(
                                  nama.toUpperCase(),
                                  maxLines: 2,
                                  overflow: TextOverflow.ellipsis,
                                  style: const TextStyle(
                                    color: Colors.white,
                                    fontWeight: FontWeight.w900,
                                    fontSize: 14,
                                    height: 1.2,
                                    letterSpacing: 0.5,
                                  ),
                                ),
                                const SizedBox(height: 6),
                                Container(
                                  padding: const EdgeInsets.symmetric(
                                    horizontal: 8,
                                    vertical: 4,
                                  ),
                                  decoration: BoxDecoration(
                                    color: const Color(0xFFFFCA28), // Kuning
                                    borderRadius: BorderRadius.circular(4),
                                  ),
                                  child: Text(
                                    'NIS: $nim',
                                    style: const TextStyle(
                                      color: Color(0xFF0D47A1), // Biru tua
                                      fontWeight: FontWeight.w900,
                                      fontSize: 11,
                                    ),
                                  ),
                                ),
                                const SizedBox(height: 4), // Margin bawah
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),

              const SizedBox(height: 30),

              // Kartu Bagian Belakang (Info Tambahan)
              const Text(
                'Tampak Belakang',
                style: TextStyle(
                  fontWeight: FontWeight.bold,
                  color: Colors.grey,
                ),
              ),
              const SizedBox(height: 10),
              Container(
                width: 300,
                height: 480,
                decoration: BoxDecoration(
                  gradient: const LinearGradient(
                    colors: [
                      Color(0xFF0D47A1),
                      Color(0xFF1565C0),
                    ], // Kebalikan gradien depan
                    begin: Alignment.topLeft,
                    end: Alignment.bottomRight,
                  ),
                  borderRadius: BorderRadius.circular(16),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withValues(alpha: 0.15),
                      blurRadius: 20,
                      offset: const Offset(0, 10),
                    ),
                  ],
                  border: Border.all(
                    color: const Color(0xFFFFCA28).withValues(alpha: 0.5),
                    width: 1,
                  ),
                ),
                child: Stack(
                  children: [
                    // Watermark Logo
                    Center(
                      child: Image.asset(
                        'assets/2.png',
                        width: 150,
                        height: 150,
                        color: Colors.white.withValues(alpha: 0.05), // Watermark sangat tipis
                        colorBlendMode: BlendMode.modulate,
                        errorBuilder: (_, __, ___) => const Icon(
                          Icons.school,
                          size: 150,
                          color: Colors.white12,
                        ),
                      ),
                    ),
                    
                    // Konten Data & Tanda Tangan
                    Padding(
                      padding: const EdgeInsets.all(24.0),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Center(
                            child: Text(
                              'IDENTITAS SISWA',
                              style: TextStyle(
                                color: Color(0xFFFFCA28), // Kuning
                                fontWeight: FontWeight.w900,
                                fontSize: 18,
                                letterSpacing: 2,
                              ),
                            ),
                          ),
                          const SizedBox(height: 10),
                          Divider(
                            color: Colors.white.withValues(alpha: 0.3),
                            thickness: 2,
                          ),
                          const SizedBox(height: 15),
                          
                          _buildBackInfoRow('NISN', nisn),
                          _buildBackInfoRow('Kelas', rombel),
                          _buildBackInfoRow('Kelamin', jk),
                          _buildBackInfoRow('TTL', ttl),
                          _buildBackInfoRow('Agama', agama),
                          
                          const SizedBox(height: 5),
                          const Text(
                            'Alamat Lengkap:',
                            style: TextStyle(
                              fontSize: 10,
                              fontWeight: FontWeight.bold,
                              color: Color(0xFFFFCA28),
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            alamat,
                            maxLines: 3,
                            overflow: TextOverflow.ellipsis,
                            style: const TextStyle(
                              fontSize: 10,
                              color: Colors.white,
                              height: 1.4,
                            ),
                          ),
                          
                          const Spacer(),
                          
                          // Bagian Tanda Tangan
                          Row(
                            mainAxisAlignment: MainAxisAlignment.end,
                            children: [
                              Column(
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  Text(
                                    '$kota, ${DateFormat('d MMMM yyyy', 'id_ID').format(DateTime.now())}',
                                    style: const TextStyle(color: Colors.white, fontSize: 9),
                                  ),
                                  const SizedBox(height: 2),
                                  const Text(
                                    'Kepala Sekolah,',
                                    style: TextStyle(
                                      color: Colors.white,
                                      fontSize: 10,
                                      fontWeight: FontWeight.bold,
                                    ),
                                  ),
                                  const SizedBox(height: 6),
                                  // Kotak TTE (QR Code) / Placeholder Tanda Tangan
                                  Container(
                                    width: 45,
                                    height: 45,
                                    padding: const EdgeInsets.all(2),
                                    decoration: BoxDecoration(
                                      color: Colors.white,
                                      borderRadius: BorderRadius.circular(4),
                                    ),
                                    child: QrImageView(
                                      data: 'TTE_$kepsek',
                                      version: QrVersions.auto,
                                      size: 40.0,
                                      backgroundColor: Colors.white,
                                      errorCorrectionLevel: QrErrorCorrectLevel.L,
                                    ),
                                  ),
                                  const SizedBox(height: 6),
                                  Text(
                                    kepsek, // Nama Kepala Sekolah Dinamis
                                    style: const TextStyle(
                                      color: Colors.white,
                                      fontSize: 10,
                                      fontWeight: FontWeight.bold,
                                      decoration: TextDecoration.underline,
                                    ),
                                  ),
                                  Text(
                                    'NIP. $nipKepsek',
                                    style: const TextStyle(color: Colors.white, fontSize: 9),
                                  ),
                                ],
                              ),
                            ],
                          ),
                          
                          const SizedBox(height: 15),
                          Center(
                            child: Text(
                              alamatSekolah.toUpperCase(),
                              textAlign: TextAlign.center,
                              maxLines: 2,
                              overflow: TextOverflow.ellipsis,
                              style: const TextStyle(
                                color: Colors.white70,
                                fontSize: 9,
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                          ),
                          const SizedBox(height: 5),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 40),
            ],
          ), // End of RepaintBoundary Column
        ), // End of RepaintBoundary Container
      ), // End of RepaintBoundary
    ],
  ),
),
      ),
    );
  }

  Widget _buildBackInfoRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 75,
            child: Text(
              label,
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 12,
                color: Colors.white70,
              ),
            ),
          ),
          const Text(
            ':',
            style: TextStyle(fontSize: 12, color: Colors.white70),
          ),
          const SizedBox(width: 8),
          Expanded(
            child: Text(
              value,
              style: const TextStyle(
                fontSize: 12,
                color: Colors.white,
                fontWeight: FontWeight.w500,
              ),
            ),
          ),
        ],
      ),
    );
  }
}
