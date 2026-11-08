import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_html/flutter_html.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../core/api_service.dart';
import '../../core/app_theme.dart';

class BeritaDetailScreen extends StatefulWidget {
  final Map<String, dynamic> item;
  final ApiService api;

  const BeritaDetailScreen({
    super.key,
    required this.item,
    required this.api,
  });

  @override
  State<BeritaDetailScreen> createState() => _BeritaDetailScreenState();
}

class _BeritaDetailScreenState extends State<BeritaDetailScreen> {
  late Map<String, dynamic> _data;
  bool _loading = false;

  @override
  void initState() {
    super.initState();
    _data = Map<String, dynamic>.from(widget.item);
    _loadFullDetail();
  }

  Future<void> _loadFullDetail() async {
    final slug = _data['slug']?.toString() ?? _data['id']?.toString() ?? '';
    if (slug.isEmpty) return;

    setState(() => _loading = true);
    try {
      final res = await widget.api.getBeritaDetail(slug);
      if (res.isNotEmpty && mounted) {
        setState(() {
          _data = {..._data, ...res};
          _loading = false;
        });
      }
    } catch (e) {
      debugPrint('Error loading full detail: $e');
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _openInBrowser() async {
    final slug = _data['slug']?.toString() ?? '';
    final url = Uri.parse(
      slug.isNotEmpty
          ? 'https://sman4-tsm.sch.id/web/berita_detail/$slug'
          : 'https://sman4-tsm.sch.id/web/berita',
    );
    if (await canLaunchUrl(url)) {
      await launchUrl(url, mode: LaunchMode.externalApplication);
    }
  }

  @override
  Widget build(BuildContext context) {
    final judul = _data['judul']?.toString() ?? 'Warta & Berita';
    final kategori = _data['kategori']?.toString() ?? 'Berita Utama';
    final tanggal = _data['tanggal']?.toString() ?? '';
    final penulis = _data['penulis']?.toString() ?? 'SMAN 4 Tasikmalaya';
    final gambarUrl = _data['gambar_url']?.toString() ??
        'https://sman4-tsm.sch.id/assets/web/berita1.jpg';
    final isi = _data['isi']?.toString() ?? _data['ringkasan']?.toString() ?? '';
    final dibaca = _data['dibaca']?.toString() ?? '0';

    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        title: const Text(
          'Detail Berita',
          style: TextStyle(fontWeight: FontWeight.bold, fontSize: 17),
        ),
        backgroundColor: const Color(0xFF0F766E),
        foregroundColor: Colors.white,
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.open_in_browser_rounded),
            tooltip: 'Buka di Browser',
            onPressed: _openInBrowser,
          ),
        ],
      ),
      body: _loading && isi.isEmpty
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Badge Kategori
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 10,
                      vertical: 5,
                    ),
                    decoration: BoxDecoration(
                      color: const Color(0xFF0F766E).withOpacity(0.12),
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(
                        color: const Color(0xFF0F766E).withOpacity(0.3),
                      ),
                    ),
                    child: Text(
                      kategori.toUpperCase(),
                      style: const TextStyle(
                        color: Color(0xFF0F766E),
                        fontWeight: FontWeight.bold,
                        fontSize: 11,
                        letterSpacing: 0.5,
                      ),
                    ),
                  ),
                  const SizedBox(height: 12),

                  // Judul Berita
                  Text(
                    judul,
                    style: const TextStyle(
                      fontSize: 21,
                      fontWeight: FontWeight.w800,
                      color: Color(0xFF0F172A),
                      height: 1.35,
                    ),
                  ),
                  const SizedBox(height: 14),

                  // Meta: Tanggal, Penulis, Dibaca
                  Container(
                    padding: const EdgeInsets.symmetric(
                      vertical: 10,
                      horizontal: 12,
                    ),
                    decoration: BoxDecoration(
                      color: const Color(0xFFF8FAFC),
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(color: const Color(0xFFE2E8F0)),
                    ),
                    child: Row(
                      children: [
                        const Icon(
                          Icons.calendar_today_rounded,
                          size: 14,
                          color: Color(0xFF0F766E),
                        ),
                        const SizedBox(width: 6),
                        Text(
                          tanggal.isNotEmpty ? tanggal : '-',
                          style: const TextStyle(
                            fontSize: 12,
                            color: Color(0xFF64748B),
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                        const SizedBox(width: 14),
                        const Icon(
                          Icons.person_rounded,
                          size: 15,
                          color: Color(0xFF0F766E),
                        ),
                        const SizedBox(width: 5),
                        Expanded(
                          child: Text(
                            penulis,
                            maxLines: 1,
                            overflow: TextOverflow.ellipsis,
                            style: const TextStyle(
                              fontSize: 12,
                              color: Color(0xFF64748B),
                              fontWeight: FontWeight.w600,
                            ),
                          ),
                        ),
                        const SizedBox(width: 8),
                        const Icon(
                          Icons.remove_red_eye_outlined,
                          size: 14,
                          color: Color(0xFF64748B),
                        ),
                        const SizedBox(width: 4),
                        Text(
                          '$dibaca hits',
                          style: const TextStyle(
                            fontSize: 11.5,
                            color: Color(0xFF64748B),
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 18),

                  // Foto / Cover Berita
                  ClipRRect(
                    borderRadius: BorderRadius.circular(16),
                    child: CachedNetworkImage(
                      imageUrl: gambarUrl,
                      width: double.infinity,
                      height: 220,
                      fit: BoxFit.cover,
                      placeholder: (context, url) => Container(
                        height: 220,
                        color: Colors.grey.shade200,
                        child: const Center(
                          child: CircularProgressIndicator(strokeWidth: 2),
                        ),
                      ),
                      errorWidget: (context, url, error) => Container(
                        height: 220,
                        color: Colors.grey.shade200,
                        child: const Icon(
                          Icons.newspaper_rounded,
                          size: 48,
                          color: Colors.grey,
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(height: 20),

                  // Isi Konten Berita
                  if (isi.contains('<p>') ||
                      isi.contains('<br>') ||
                      isi.contains('<div>'))
                    Html(
                      data: isi,
                      style: {
                        "body": Style(
                          fontSize: FontSize(15.5),
                          lineHeight: const LineHeight(1.75),
                          color: const Color(0xFF334155),
                          padding: HtmlPaddings.zero,
                          margin: Margins.zero,
                        ),
                        "p": Style(
                          margin: Margins.only(bottom: 14),
                          lineHeight: const LineHeight(1.75),
                        ),
                        "strong": Style(fontWeight: FontWeight.bold),
                      },
                    )
                  else
                    Text(
                      isi.isNotEmpty
                          ? isi
                          : 'Tidak ada rincian artikel yang tersedia.',
                      style: const TextStyle(
                        fontSize: 15.5,
                        color: Color(0xFF334155),
                        height: 1.75,
                      ),
                      textAlign: TextAlign.justify,
                    ),

                  const SizedBox(height: 30),

                  // Tombol Kunjungi Web SMAN 4
                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton.icon(
                      onPressed: _openInBrowser,
                      icon: const Icon(Icons.language_rounded, size: 18),
                      label: const Text('Buka di Website Resmi SMAN 4'),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFF0F766E),
                        foregroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(vertical: 14),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                        textStyle: const TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 14,
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(height: 30),
                ],
              ),
            ),
    );
  }
}
