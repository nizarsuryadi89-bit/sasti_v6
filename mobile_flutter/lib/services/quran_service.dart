import 'dart:convert';
import 'package:http/http.dart' as http;

class AsmaulHusnaItem {
  final int number;
  final String arab;
  final String latin;
  final String arti;

  const AsmaulHusnaItem({
    required this.number,
    required this.arab,
    required this.latin,
    required this.arti,
  });

  factory AsmaulHusnaItem.fromJson(Map<String, dynamic> json) {
    return AsmaulHusnaItem(
      number: json['number'] is int ? json['number'] : int.tryParse(json['number']?.toString() ?? '0') ?? 0,
      arab: json['name']?.toString() ?? json['arab']?.toString() ?? '',
      latin: json['transliteration']?.toString() ?? json['latin']?.toString() ?? '',
      arti: json['en'] is Map 
          ? (json['en']['meaning']?.toString() ?? '')
          : (json['arti']?.toString() ?? json['meaning']?.toString() ?? ''),
    );
  }
}

class SuratItem {
  final int nomor;
  final String nama;
  final String namaLatin;
  final int jumlahAyat;
  final String tempatTurun;
  final String arti;

  const SuratItem({
    required this.nomor,
    required this.nama,
    required this.namaLatin,
    required this.jumlahAyat,
    required this.tempatTurun,
    required this.arti,
  });

  factory SuratItem.fromJson(Map<String, dynamic> json) {
    return SuratItem(
      nomor: json['nomor'] is int ? json['nomor'] : int.tryParse(json['nomor']?.toString() ?? '0') ?? 0,
      nama: json['nama']?.toString() ?? '',
      namaLatin: json['namaLatin']?.toString() ?? json['nama_latin']?.toString() ?? '',
      jumlahAyat: json['jumlahAyat'] is int ? json['jumlahAyat'] : int.tryParse(json['jumlahAyat']?.toString() ?? '0') ?? 0,
      tempatTurun: json['tempatTurun']?.toString() ?? '',
      arti: json['arti']?.toString() ?? '',
    );
  }
}

class AyatItem {
  final int nomorAyat;
  final String teksArab;
  final String teksLatin;
  final String teksIndonesia;

  const AyatItem({
    required this.nomorAyat,
    required this.teksArab,
    required this.teksLatin,
    required this.teksIndonesia,
  });

  factory AyatItem.fromJson(Map<String, dynamic> json) {
    return AyatItem(
      nomorAyat: json['nomorAyat'] is int ? json['nomorAyat'] : int.tryParse(json['nomorAyat']?.toString() ?? '0') ?? 0,
      teksArab: json['teksArab']?.toString() ?? '',
      teksLatin: json['teksLatin']?.toString() ?? '',
      teksIndonesia: json['teksIndonesia']?.toString() ?? '',
    );
  }
}

class QuranService {
  static const String _aladhanAsmaUrl = 'https://api.aladhan.com/v1/asmaAlHusna';
  static const String _equranBaseUrl = 'https://equran.id/api/v2';

  /// Parse rentang ayat misal "1-10", "1,2,3", "1 - 5" menjadi list int
  static List<int> parseRentangAyat(String rentang) {
    if (rentang.trim().isEmpty) return [];
    final List<int> result = [];
    final parts = rentang.split(',');
    for (var part in parts) {
      part = part.trim();
      if (part.contains('-')) {
        final rangeParts = part.split('-');
        if (rangeParts.length == 2) {
          final start = int.tryParse(rangeParts[0].trim());
          final end = int.tryParse(rangeParts[1].trim());
          if (start != null && end != null && start <= end) {
            for (int i = start; i <= end; i++) {
              result.add(i);
            }
          }
        }
      } else {
        final single = int.tryParse(part);
        if (single != null) {
          result.add(single);
        }
      }
    }
    return result;
  }

  /// Ambil Asmaul Husna dari API online dengan fallback ke data statis
  static Future<List<AsmaulHusnaItem>> getAsmaulHusna() async {
    try {
      final response = await http.get(Uri.parse(_aladhanAsmaUrl)).timeout(const Duration(seconds: 8));
      if (response.statusCode == 200) {
        final decoded = jsonDecode(response.body);
        if (decoded['code'] == 200 && decoded['data'] is List) {
          final List list = decoded['data'];
          // Gabungkan dengan terjemahan Indonesia default jika ada
          return list.asMap().entries.map((entry) {
            final idx = entry.key;
            final item = entry.value;
            final defaultItem = idx < defaultAsmaulHusna.length ? defaultAsmaulHusna[idx] : null;
            return AsmaulHusnaItem(
              number: item['number'] ?? (idx + 1),
              arab: item['name'] ?? defaultItem?.arab ?? '',
              latin: item['transliteration'] ?? defaultItem?.latin ?? '',
              arti: defaultItem?.arti ?? item['en']?['meaning'] ?? '',
            );
          }).toList();
        }
      }
    } catch (_) {
      // Offline / error fallback
    }
    return defaultAsmaulHusna;
  }

  /// Ambil daftar surat Al-Qur'an (114 surat)
  static Future<List<SuratItem>> getDaftarSurat() async {
    try {
      final response = await http.get(Uri.parse('$_equranBaseUrl/surat')).timeout(const Duration(seconds: 8));
      if (response.statusCode == 200) {
        final decoded = jsonDecode(response.body);
        if (decoded['code'] == 200 && decoded['data'] is List) {
          final List list = decoded['data'];
          return list.map((item) => SuratItem.fromJson(item)).toList();
        }
      }
    } catch (_) {}
    return defaultDaftarSurat;
  }

  /// Ambil detail surat dan ayat-ayatnya
  static Future<Map<String, dynamic>> getDetailSurat(int nomorSurat) async {
    try {
      final response = await http.get(Uri.parse('$_equranBaseUrl/surat/$nomorSurat')).timeout(const Duration(seconds: 10));
      if (response.statusCode == 200) {
        final decoded = jsonDecode(response.body);
        if (decoded['code'] == 200 && decoded['data'] != null) {
          final data = decoded['data'];
          final List rawAyat = data['ayat'] ?? [];
          final ayats = rawAyat.map((a) => AyatItem.fromJson(a)).toList();
          return {
            'success': true,
            'surat': SuratItem.fromJson(data),
            'ayat': ayats,
          };
        }
      }
    } catch (e) {
      return {'success': false, 'message': 'Gagal memuat surat dari API: $e'};
    }
    return {'success': false, 'message': 'Surat tidak ditemukan atau koneksi internet bermasalah.'};
  }

  // Master Data 99 Asmaul Husna Lengkap
  static const List<AsmaulHusnaItem> defaultAsmaulHusna = [
    AsmaulHusnaItem(number: 1, arab: "الرَّحْمَنُ", latin: "Ar-Rahman", arti: "Yang Maha Pengasih"),
    AsmaulHusnaItem(number: 2, arab: "الرَّحِيمُ", latin: "Ar-Rahim", arti: "Yang Maha Penyayang"),
    AsmaulHusnaItem(number: 3, arab: "الْمَلِكُ", latin: "Al-Malik", arti: "Yang Maha Merajai"),
    AsmaulHusnaItem(number: 4, arab: "الْقُدُّوسُ", latin: "Al-Quddus", arti: "Yang Maha Suci"),
    AsmaulHusnaItem(number: 5, arab: "السَّلاَمُ", latin: "As-Salam", arti: "Yang Maha Memberi Kesejahteraan"),
    AsmaulHusnaItem(number: 6, arab: "الْمُؤْمِنُ", latin: "Al-Mu'min", arti: "Yang Maha Memberi Keamanan"),
    AsmaulHusnaItem(number: 7, arab: "الْمُهَيْمِنُ", latin: "Al-Muhaimin", arti: "Yang Maha Memelihara"),
    AsmaulHusnaItem(number: 8, arab: "الْعَزِيزُ", latin: "Al-Aziz", arti: "Yang Maha Perkasa"),
    AsmaulHusnaItem(number: 9, arab: "الْجَبَّارُ", latin: "Al-Jabbar", arti: "Yang Memiliki Mutlak Kegagahan"),
    AsmaulHusnaItem(number: 10, arab: "الْمُتَكَبِّرُ", latin: "Al-Mutakabbir", arti: "Yang Maha Megah"),
    AsmaulHusnaItem(number: 11, arab: "الْخَالِقُ", latin: "Al-Khaliq", arti: "Yang Maha Pencipta"),
    AsmaulHusnaItem(number: 12, arab: "الْبَارِئُ", latin: "Al-Bari'", arti: "Yang Maha Melepaskan"),
    AsmaulHusnaItem(number: 13, arab: "الْمُصَوِّرُ", latin: "Al-Mushawwir", arti: "Yang Maha Membentuk Rupa"),
    AsmaulHusnaItem(number: 14, arab: "الْغَفَّارُ", latin: "Al-Ghaffar", arti: "Yang Maha Pengampun"),
    AsmaulHusnaItem(number: 15, arab: "الْقَهَّارُ", latin: "Al-Qahhar", arti: "Yang Maha Memaksa"),
    AsmaulHusnaItem(number: 16, arab: "الْوَهَّابُ", latin: "Al-Wahhab", arti: "Yang Maha Pemberi Karunia"),
    AsmaulHusnaItem(number: 17, arab: "الرَّزَّاقُ", latin: "Ar-Razzaq", arti: "Yang Maha Pemberi Rezeki"),
    AsmaulHusnaItem(number: 18, arab: "الْفَتَّاحُ", latin: "Al-Fattah", arti: "Yang Maha Pembuka Rahmat"),
    AsmaulHusnaItem(number: 19, arab: "الْعَلِيمُ", latin: "Al-'Alim", arti: "Yang Maha Mengetahui"),
    AsmaulHusnaItem(number: 20, arab: "الْقَابِضُ", latin: "Al-Qabidh", arti: "Yang Maha Menyempitkan"),
    AsmaulHusnaItem(number: 21, arab: "الْبَاسِطُ", latin: "Al-Basith", arti: "Yang Maha Melapangkan"),
    AsmaulHusnaItem(number: 22, arab: "الْخَافِضُ", latin: "Al-Khafidh", arti: "Yang Maha Merendahkan"),
    AsmaulHusnaItem(number: 23, arab: "الرَّافِعُ", latin: "Ar-Rafi'", arti: "Yang Maha Meninggikan"),
    AsmaulHusnaItem(number: 24, arab: "الْمُعِزُّ", latin: "Al-Mu'izz", arti: "Yang Maha Memuliakan"),
    AsmaulHusnaItem(number: 25, arab: "المُذِلُّ", latin: "Al-Mudzill", arti: "Yang Maha Menghinakan"),
    AsmaulHusnaItem(number: 26, arab: "السَّمِيعُ", latin: "As-Sami'", arti: "Yang Maha Mendengar"),
    AsmaulHusnaItem(number: 27, arab: "الْبَصِيرُ", latin: "Al-Bashir", arti: "Yang Maha Melihat"),
    AsmaulHusnaItem(number: 28, arab: "الْحَكَمُ", latin: "Al-Hakam", arti: "Yang Menetapkan Hukum"),
    AsmaulHusnaItem(number: 29, arab: "الْعَدْلُ", latin: "Al-'Adl", arti: "Yang Maha Adil"),
    AsmaulHusnaItem(number: 30, arab: "اللَّطِيفُ", latin: "Al-Lathif", arti: "Yang Maha Lembut"),
    AsmaulHusnaItem(number: 31, arab: "الْخَبِيرُ", latin: "Al-Khabir", arti: "Yang Maha Mengetahui Rahasia"),
    AsmaulHusnaItem(number: 32, arab: "الْحَلِيمُ", latin: "Al-Halim", arti: "Yang Maha Penyantun"),
    AsmaulHusnaItem(number: 33, arab: "الْعَظِيمُ", latin: "Al-'Azhim", arti: "Yang Maha Agung"),
    AsmaulHusnaItem(number: 34, arab: "الْغَفُورُ", latin: "Al-Ghafur", arti: "Yang Maha Pengampun"),
    AsmaulHusnaItem(number: 35, arab: "الشَّكُورُ", latin: "Asy-Syakur", arti: "Yang Maha Menghargai"),
    AsmaulHusnaItem(number: 36, arab: "الْعَلِيُّ", latin: "Al-'Aliyy", arti: "Yang Maha Tinggi"),
    AsmaulHusnaItem(number: 37, arab: "الْكَبِيرُ", latin: "Al-Kabir", arti: "Yang Maha Besar"),
    AsmaulHusnaItem(number: 38, arab: "الْحَفِيظُ", latin: "Al-Hafizh", arti: "Yang Maha Memelihara"),
    AsmaulHusnaItem(number: 39, arab: "المُقِيتُ", latin: "Al-Muqit", arti: "Yang Maha Memberi Kekuatan"),
    AsmaulHusnaItem(number: 40, arab: "الْحَسِيبُ", latin: "Al-Hasib", arti: "Yang Maha Mencukupi"),
    AsmaulHusnaItem(number: 41, arab: "الْجَلِيلُ", latin: "Al-Jalil", arti: "Yang Maha Luhur"),
    AsmaulHusnaItem(number: 42, arab: "الْكَرِيمُ", latin: "Al-Karim", arti: "Yang Maha Mulia"),
    AsmaulHusnaItem(number: 43, arab: "الرَّقِيبُ", latin: "Ar-Raqib", arti: "Yang Maha Mengawasi"),
    AsmaulHusnaItem(number: 44, arab: "الْمُجِيبُ", latin: "Al-Mujib", arti: "Yang Maha Mengabulkan"),
    AsmaulHusnaItem(number: 45, arab: "الْوَاسِعُ", latin: "Al-Wasi'", arti: "Yang Maha Luas"),
    AsmaulHusnaItem(number: 46, arab: "الْحَكِيمُ", latin: "Al-Hakim", arti: "Yang Maha Bijaksana"),
    AsmaulHusnaItem(number: 47, arab: "الْوَدُودُ", latin: "Al-Wadud", arti: "Yang Maha Mengasihi"),
    AsmaulHusnaItem(number: 48, arab: "الْمَجِيدُ", latin: "Al-Majid", arti: "Yang Maha Mulia"),
    AsmaulHusnaItem(number: 49, arab: "الْبَاعِثُ", latin: "Al-Ba'its", arti: "Yang Membangkitkan"),
    AsmaulHusnaItem(number: 50, arab: "الشَّهِيدُ", latin: "Asy-Syahid", arti: "Yang Maha Menyaksikan"),
    AsmaulHusnaItem(number: 51, arab: "الْحَقُّ", latin: "Al-Haqq", arti: "Yang Maha Benar"),
    AsmaulHusnaItem(number: 52, arab: "الْوَكِيلُ", latin: "Al-Wakil", arti: "Yang Maha Memelihara"),
    AsmaulHusnaItem(number: 53, arab: "الْقَوِيُّ", latin: "Al-Qawiyy", arti: "Yang Maha Kuat"),
    AsmaulHusnaItem(number: 54, arab: "الْمَتِينُ", latin: "Al-Matin", arti: "Yang Maha Kokoh"),
    AsmaulHusnaItem(number: 55, arab: "الْوَلِيُّ", latin: "Al-Waliyy", arti: "Yang Maha Melindungi"),
    AsmaulHusnaItem(number: 56, arab: "الْحَمِيدُ", latin: "Al-Hamid", arti: "Yang Maha Terpuji"),
    AsmaulHusnaItem(number: 57, arab: "الْمُحْصِي", latin: "Al-Muhshi", arti: "Yang Maha Menghitung"),
    AsmaulHusnaItem(number: 58, arab: "الْمُبْدِئُ", latin: "Al-Mubdi'", arti: "Yang Memulai"),
    AsmaulHusnaItem(number: 59, arab: "الْمُعِيدُ", latin: "Al-Mu'id", arti: "Yang Mengembalikan"),
    AsmaulHusnaItem(number: 60, arab: "الْمُحْيِي", latin: "Al-Muhyi", arti: "Yang Menghidupkan"),
    AsmaulHusnaItem(number: 61, arab: "اَلْمُمِيتُ", latin: "Al-Mumit", arti: "Yang Mematikan"),
    AsmaulHusnaItem(number: 62, arab: "الْحَيُّ", latin: "Al-Hayy", arti: "Yang Maha Hidup"),
    AsmaulHusnaItem(number: 63, arab: "الْقَيُّومُ", latin: "Al-Qayyum", arti: "Yang Maha Mandiri"),
    AsmaulHusnaItem(number: 64, arab: "الْوَاجِدُ", latin: "Al-Wajid", arti: "Yang Menemukan"),
    AsmaulHusnaItem(number: 65, arab: "الْمَاجِدُ", latin: "Al-Majid", arti: "Yang Maha Mulia"),
    AsmaulHusnaItem(number: 66, arab: "الْواحِدُ", latin: "Al-Wahid", arti: "Yang Maha Tunggal"),
    AsmaulHusnaItem(number: 67, arab: "اَلاَحَدُ", latin: "Al-Ahad", arti: "Yang Maha Esa"),
    AsmaulHusnaItem(number: 68, arab: "الصَّمَدُ", latin: "Ash-Shamad", arti: "Tempat Meminta Segala Sesuatu"),
    AsmaulHusnaItem(number: 69, arab: "الْقَادِرُ", latin: "Al-Qadir", arti: "Yang Maha Kuasa"),
    AsmaulHusnaItem(number: 70, arab: "الْمُقْتَدِرُ", latin: "Al-Muqtadir", arti: "Yang Maha Menentukan"),
    AsmaulHusnaItem(number: 71, arab: "الْمُقَدِّمُ", latin: "Al-Muqaddim", arti: "Yang Mendahulukan"),
    AsmaulHusnaItem(number: 72, arab: "الْمُؤَخِّرُ", latin: "Al-Mu'akhkhir", arti: "Yang Mengakhirkan"),
    AsmaulHusnaItem(number: 73, arab: "الأوَّلُ", latin: "Al-Awwal", arti: "Yang Maha Awal"),
    AsmaulHusnaItem(number: 74, arab: "الآخِرُ", latin: "Al-Akhir", arti: "Yang Maha Akhir"),
    AsmaulHusnaItem(number: 75, arab: "الظَّاهِرُ", latin: "Azh-Zhahir", arti: "Yang Maha Nyata"),
    AsmaulHusnaItem(number: 76, arab: "الْبَاطِنُ", latin: "Al-Bathin", arti: "Yang Maha Gaib"),
    AsmaulHusnaItem(number: 77, arab: "الْوَالِي", latin: "Al-Wali", arti: "Yang Memerintah"),
    AsmaulHusnaItem(number: 78, arab: "الْمُتَعَالِي", latin: "Al-Muta'ali", arti: "Yang Maha Tinggi"),
    AsmaulHusnaItem(number: 79, arab: "الْبَرُّ", latin: "Al-Barr", arti: "Yang Maha Penderma"),
    AsmaulHusnaItem(number: 80, arab: "التَّوَّابُ", latin: "At-Tawwab", arti: "Yang Maha Penerima Tobat"),
    AsmaulHusnaItem(number: 81, arab: "الْمُنْتَقِمُ", latin: "Al-Muntaqim", arti: "Yang Maha Pemberi Balasan"),
    AsmaulHusnaItem(number: 82, arab: "العَفُوُّ", latin: "Al-'Afuww", arti: "Yang Maha Pemaaf"),
    AsmaulHusnaItem(number: 83, arab: "الرَّؤُوفُ", latin: "Ar-Ra'uf", arti: "Yang Maha Pengasih"),
    AsmaulHusnaItem(number: 84, arab: "مَالِكُ الْمُلْكِ", latin: "Malik-ul-Mulk", arti: "Penguasa Kerajaan Semesta"),
    AsmaulHusnaItem(number: 85, arab: "ذُوالْجَلاَلِ وَالإكْرَامِ", latin: "Dzul Jalali wal Ikram", arti: "Pemilik Keagungan dan Kemuliaan"),
    AsmaulHusnaItem(number: 86, arab: "الْمُقْسِطُ", latin: "Al-Muqsith", arti: "Yang Maha Pemberi Keadilan"),
    AsmaulHusnaItem(number: 87, arab: "الْجَامِعُ", latin: "Al-Jami'", arti: "Yang Mengumpulkan"),
    AsmaulHusnaItem(number: 88, arab: "الْغَنِيُّ", latin: "Al-Ghaniyy", arti: "Yang Maha Kaya"),
    AsmaulHusnaItem(number: 89, arab: "الْمُغْنِي", latin: "Al-Mughni", arti: "Yang Memberi Kekayaan"),
    AsmaulHusnaItem(number: 90, arab: "اَلْمَانِعُ", latin: "Al-Mani'", arti: "Yang Maha Mencegah"),
    AsmaulHusnaItem(number: 91, arab: "الضَّارَّ", latin: "Adh-Dharr", arti: "Yang Menimpakan Kemudharatan"),
    AsmaulHusnaItem(number: 92, arab: "النَّافِعُ", latin: "An-Nafi'", arti: "Yang Memberi Manfaat"),
    AsmaulHusnaItem(number: 93, arab: "النُّورُ", latin: "An-Nur", arti: "Yang Maha Bercahaya"),
    AsmaulHusnaItem(number: 94, arab: "الْhَادِي", latin: "Al-Hadi", arti: "Yang Memberi Petunjuk"),
    AsmaulHusnaItem(number: 95, arab: "الْبَدِيعُ", latin: "Al-Badi'", arti: "Pencipta yang Tiada Bandingnya"),
    AsmaulHusnaItem(number: 96, arab: "اَلْبَاقِي", latin: "Al-Baqi", arti: "Yang Maha Kekal"),
    AsmaulHusnaItem(number: 97, arab: "الْوَارِثُ", latin: "Al-Warits", arti: "Yang Maha Mewarisi"),
    AsmaulHusnaItem(number: 98, arab: "الرَّشِيدُ", latin: "Ar-Rasyid", arti: "Yang Maha Cerdas dan Lurus"),
    AsmaulHusnaItem(number: 99, arab: "الصَّبُورُ", latin: "Ash-Shabur", arti: "Yang Maha Sabar"),
  ];

  // Daftar Surat Populer / Pembuka
  static const List<SuratItem> defaultDaftarSurat = [
    SuratItem(nomor: 1, nama: "الفاتحة", namaLatin: "Al-Fatihah", jumlahAyat: 7, tempatTurun: "Mekah", arti: "Pembukaan"),
    SuratItem(nomor: 2, nama: "البقرة", namaLatin: "Al-Baqarah", jumlahAyat: 286, tempatTurun: "Madinah", arti: "Sapi"),
    SuratItem(nomor: 3, nama: "آل عمران", namaLatin: "Ali 'Imran", jumlahAyat: 200, tempatTurun: "Madinah", arti: "Keluarga Imran"),
    SuratItem(nomor: 18, nama: "الكهف", namaLatin: "Al-Kahf", jumlahAyat: 110, tempatTurun: "Mekah", arti: "Gua"),
    SuratItem(nomor: 36, nama: "يس", namaLatin: "Yasin", jumlahAyat: 83, tempatTurun: "Mekah", arti: "Yasin"),
    SuratItem(nomor: 55, nama: "الرحمن", namaLatin: "Ar-Rahman", jumlahAyat: 78, tempatTurun: "Madinah", arti: "Yang Maha Pemurah"),
    SuratItem(nomor: 56, nama: "الواقعة", namaLatin: "Al-Waqi'ah", jumlahAyat: 96, tempatTurun: "Mekah", arti: "Hari Kiamat"),
    SuratItem(nomor: 67, nama: "الملك", namaLatin: "Al-Mulk", jumlahAyat: 30, tempatTurun: "Mekah", arti: "Kerajaan"),
    SuratItem(nomor: 112, nama: "الإخلاص", namaLatin: "Al-Ikhlas", jumlahAyat: 4, tempatTurun: "Mekah", arti: "Memurnikan Keesaan Allah"),
    SuratItem(nomor: 113, nama: "الفلق", namaLatin: "Al-Falaq", jumlahAyat: 5, tempatTurun: "Mekah", arti: "Waktu Subuh"),
    SuratItem(nomor: 114, nama: "الناس", namaLatin: "An-Nas", jumlahAyat: 6, tempatTurun: "Mekah", arti: "Manusia"),
  ];
}

