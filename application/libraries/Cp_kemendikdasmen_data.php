<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Library Referensi Template CP, TP, dan ATP Kurikulum Merdeka Jenjang SMA
 * Mengacu pada struktur Fase E (Kelas X) dan Fase F (Kelas XI-XII)
 * Kemendikdasmen / BSKAP (Permendikbudristek / Keputusan Kepala BSKAP).
 */
class Cp_kemendikdasmen_data
{
    public static function get_regulasi_label()
    {
        return 'Kurikulum Merdeka SMA (BSKAP Kemendikdasmen)';
    }

    /**
     * Mengembalikan daftar template CP -> ATP -> TP per kata kunci mata pelajaran.
     * Setiap entri memiliki:
     * - keywords: array kata kunci pencocokan nama_mapel di tbl_mapel
     * - cp: array of [fase, elemen, deskripsi_cp, atp => [ [kode_atp, materi_pokok, alur_pembelajaran, alokasi_waktu, kelas, semester, tps => [ [kode_tp, deskripsi_tp, indikator_ketercapaian] ] ] ]]
     */
    public static function get_templates()
    {
        return [
            [
                'label'    => 'Pendidikan Agama Islam dan Budi Pekerti',
                'keywords' => ['agama islam', 'pai', 'pendidikan agama'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Al-Qur\'an dan Hadis',
                        'deskripsi_cp' => 'Peserta didik mampu membaca, menghafal, memahami makna ayat Al-Qur\'an dan hadis tentang kompetisi dalam kebaikan, etos kerja, serta menjauhi pergaulan bebas dan zina, dan menerapkannya dalam kehidupan sehari-hari.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'PAI-E.1',
                                'materi_pokok'      => 'Kompetisi dalam Kebaikan dan Etos Kerja',
                                'alur_pembelajaran' => 'Membaca dan menganalisis hukum tajwid -> Memahami tafsir ayat dan hadis terkait etos kerja -> Mengimplementasikan sikap proaktif dalam proyek kebaikan sekolah.',
                                'alokasi_waktu'     => '9 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['PAI-E.1.1', 'Membaca QS. Al-Maidah/5:48 dan QS. At-Taubah/9:105 dengan tartil sesuai kaidah tajwid.', 'Ketepatan makhraj, hukum bacaan mad dan nun sukun, serta kelancaran membaca.'],
                                    ['PAI-E.1.2', 'Menelaah kandungan ayat tentang berlomba dalam kebaikan dan etos kerja Islami.', 'Mampu memaparkan contoh perilaku kompetitif positif dan kerja keras di lingkungan sekolah.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Akhlak & Fikih Muamalah',
                        'deskripsi_cp' => 'Peserta didik mampu menganalisis prinsip muamalah kontemporer, etika digital Islami, dan sikap moderasi beragama dalam masyarakat majemuk.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'PAI-F.1',
                                'materi_pokok'      => 'Etika Bermedia Sosial & Moderasi Beragama',
                                'alur_pembelajaran' => 'Mengidentifikasi adab bermedia digital -> Menganalisis studi kasus hoaks dan ujaran kebencian -> Menyusun kampanye literasi digital berbasis akhlak mulia.',
                                'alokasi_waktu'     => '9 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['PAI-F.1.1', 'Menganalisis adab berinteraksi di media sosial sesuai nilai-nilai Islam (tabayyun).', 'Menyajikan analisis kasus dan prinsip verifikasi informasi sebelum menyebarkan berita.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Pendidikan Pancasila',
                'keywords' => ['pancasila', 'ppkn', 'pkn'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Pancasila & UUD NRI Tahun 1945',
                        'deskripsi_cp' => 'Peserta didik mampu menganalisis cara pandang para pendiri bangsa tentang rumusan Pancasila, mengkaji hak dan kewajiban warga negara berdasarkan UUD NRI 1945, serta menunjukkan sikap demokratis dalam kehidupan bermasyarakat.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'PP-E.1',
                                'materi_pokok'      => 'Pancasila sebagai Dasar Negara dan Pandangan Hidup',
                                'alur_pembelajaran' => 'Menelusuri sejarah perumusan Pancasila -> Menganalisis kedudukan Pancasila sebagai ideologi terbuka -> Merancang aksi nyata penerapan nilai Pancasila di sekolah.',
                                'alokasi_waktu'     => '8 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['PP-E.1.1', 'Menganalisis gagasan para pendiri bangsa dalam sidang BPUPK mengenai dasar negara.', 'Menjelaskan perbandingan pemikiran tokoh pendiri bangsa secara runtut.'],
                                    ['PP-E.1.2', 'Menerapkan nilai-nilai Pancasila dalam menyelesaikan persoalan sosial di lingkungan sekolah.', 'Terlibat aktif dalam musyawarah dan gotong royong kelas.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Bhinneka Tunggal Ika & NKRI',
                        'deskripsi_cp' => 'Peserta didik mampu merumuskan strategi menjaga keutuhan NKRI, mengelola keberagaman budaya secara konstruktif, dan berpartisipasi dalam tata kelola pemerintahan yang demokratis.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'PP-F.1',
                                'materi_pokok'      => 'Harmonisasi Keberagaman dan Demokrasi Konstitusional',
                                'alur_pembelajaran' => 'Mengidentifikasi potensi konflik dan integrasi sosial -> Mengkaji sistem demokrasi konstitusional -> Menyusun proyek resolusi konflik damai.',
                                'alokasi_waktu'     => '8 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['PP-F.1.1', 'Mengevaluasi praktik demokrasi dan penegakan hukum di Indonesia berdasarkan UUD NRI 1945.', 'Menghasilkan kajian kritis terhadap studi kasus kebijakan publik.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Bahasa Indonesia',
                'keywords' => ['bahasa indonesia', 'b. indonesia', 'bind'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Menyimak, Membaca, Berbicara, Menulis',
                        'deskripsi_cp' => 'Peserta didik mampu mengevaluasi informasi dan gagasan dari berbagai tipe teks (laporan hasil observasi, anekdot, hikayat, negosiasi, biografi, puisi) serta memproduksi teks multimodal secara logis, kritis, dan kreatif.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'BIND-E.1',
                                'materi_pokok'      => 'Teks Laporan Hasil Observasi & Teks Anekdot',
                                'alur_pembelajaran' => 'Menyimak dan membedah struktur teks LHO -> Melakukan observasi objek nyata -> Menulis laporan hasil observasi secara objektif dan sistematis.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['BIND-E.1.1', 'Mengidentifikasi struktur, kaidah kebahasaan, dan akurasi fakta dalam teks laporan hasil observasi.', 'Ketepatan membedakan pernyataan umum, deskripsi bagian, dan fakta objektif.'],
                                    ['BIND-E.1.2', 'Menulis teks laporan hasil observasi berdasarkan pengamatan langsung di lingkungan sekolah.', 'Teks tersusun sesuai struktur baku, EYD V, dan kohesi paragraf yang baik.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Literasi Kritis & Karya Ilmiah',
                        'deskripsi_cp' => 'Peserta didik mampu mengkritisi teks argumentasi, teks berita, karya sastra, dan menyusun proposal serta karya tulis ilmiah dengan kaidah sitasi yang valid.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'BIND-F.1',
                                'materi_pokok'      => 'Teks Argumentasi & Karya Tulis Ilmiah',
                                'alur_pembelajaran' => 'Menganalisis klaim dan bukti teks argumentasi -> Merancang kerangka karya ilmiah -> Menyusun dan mempresentasikan karya tulis ilmiah sederhana.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['BIND-F.1.1', 'Menyusun teks argumentasi dan karya tulis ilmiah dengan dukungan data serta daftar pustaka yang benar.', 'Karya ilmiah memuat rumusan masalah, data valid, dan sitasi konsisten.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Matematika (Umum)',
                'keywords' => ['matematika'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Bilangan, Aljabar, Geometri, Analisis Data',
                        'deskripsi_cp' => 'Peserta didik mampu menggeneralisasi sifat bilangan berpangkat dan logaritma, menyelesaikan sistem persamaan/pertidaksamaan linear, menerapkan perbandingan trigonometri dasar, serta menganalisis data statistik dan peluang.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'MAT-E.1',
                                'materi_pokok'      => 'Eksponen, Logaritma, dan Barisan Deret',
                                'alur_pembelajaran' => 'Mengidentifikasi pola pertumbuhan eksponensial -> Menggeneralisasi sifat eksponen dan logaritma -> Memodelkan masalah bunga majemuk dan barisan aritmetika/geometri.',
                                'alokasi_waktu'     => '16 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['MAT-E.1.1', 'Menyederhanakan bentuk pangkat bulat, pangkat pecahan, dan logaritma menggunakan sifat-sifatnya.', 'Ketepatan menyelesaikan operasi aljabar eksponen dan logaritma.'],
                                    ['MAT-E.1.2', 'Memodelkan dan menyelesaikan masalah kontekstual pertumbuhan/peluruhan dan barisan deret.', 'Mampu menerjemahkan soal cerita ke model matematika dan menentukan solusi tepat.'],
                                ],
                            ],
                            [
                                'kode_atp'          => 'MAT-E.2',
                                'materi_pokok'      => 'Trigonometri Dasar & Statistika',
                                'alur_pembelajaran' => 'Memahami perbandingan trigonometri pada segitiga siku-siku -> Menyelesaikan masalah tinggi/jarak -> Menyajikan dan menafsirkan ukuran pemusatan dan penyebaran data.',
                                'alokasi_waktu'     => '16 JP',
                                'kelas'             => 'X',
                                'semester'          => '2',
                                'tps'               => [
                                    ['MAT-E.2.1', 'Menentukan nilai perbandingan trigonometri (sin, cos, tan) untuk sudut istimewa dan aplikasi pengukuran.', 'Ketepatan perhitungan sudut elevasi/depresi pada permasalahan nyata.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Fungsi, Geometri Lingkaran, Statistika Inferensial',
                        'deskripsi_cp' => 'Peserta didik mampu memodelkan fungsi komposisi dan invers, menerapkan teorema lingkaran, serta menganalisis korelasi bivariat dan kaidah pencacahan.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'MAT-F.1',
                                'materi_pokok'      => 'Fungsi Komposisi, Fungsi Invers, dan Lingkaran',
                                'alur_pembelajaran' => 'Menentukan daerah asal dan daerah hasil fungsi -> Menurunkan rumus fungsi komposisi dan invers -> Menganalisis sifat sudut dan garis singgung lingkaran.',
                                'alokasi_waktu'     => '16 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['MAT-F.1.1', 'Menentukan komposisi fungsi dan inversnya serta menggunakannya dalam pemodelan masalah.', 'Ketepatan aljabar dalam menentukan f(g(x)) dan f^-1(x) beserta domainnya.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Bahasa Inggris',
                'keywords' => ['bahasa inggris', 'english', 'b. inggris', 'bing'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Listening-Speaking, Reading-Viewing, Writing-Presenting',
                        'deskripsi_cp' => 'Peserta didik mampu berkomunikasi lisan dan tulisan dalam bahasa Inggris pada konteks sehari-hari dan akademik melalui teks recount, narrative, procedure, dan analytical exposition secara berterima.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'ENG-E.1',
                                'materi_pokok'      => 'Recount, Narrative, and Procedure Texts',
                                'alur_pembelajaran' => 'Memahami ide utama dan detail teks -> Mengidentifikasi struktur generik dan unsur kebahasaan (past tense/imperative) -> Memproduksi teks lisan/tulisan multimodal.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['ENG-E.1.1', 'Mengidentifikasi gagasan pokok, informasi rinci, dan tujuan komunikatif teks recount dan narrative.', 'Ketepatan menjawab pertanyaan inferensi dan menyusun ringkasan teks.'],
                                    ['ENG-E.1.2', 'Menulis dan mempresentasikan teks prosedur atau recount sederhana dengan struktur bahasa yang tepat.', 'Penggunaan tata bahasa, kosakata, dan pelafalan yang jelas serta komunikatif.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Critical Literacy & Academic Communication',
                        'deskripsi_cp' => 'Peserta didik mampu mengevaluasi argumen dalam teks analytical/hortatory exposition dan discussion, serta mempresentasikan gagasan secara persuasif dan terstruktur.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'ENG-F.1',
                                'materi_pokok'      => 'Analytical Exposition & Discussion Text',
                                'alur_pembelajaran' => 'Menganalisis tesis dan argumen -> Membandingkan dua sudut pandang isu aktual -> Menyusun esai argumentatif dan debat terstruktur.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['ENG-F.1.1', 'Menyusun teks analytical exposition terkait isu aktual dengan argumen dan konjungsi kausal yang tepat.', 'Esai memuat thesis, arguments, dan reiteration yang koheren.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Fisika',
                'keywords' => ['fisika', 'ipa'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Pemahaman Sains & Keterampilan Proses',
                        'deskripsi_cp' => 'Peserta didik mampu menerapkan prinsip pengukuran dan angka penting, menganalisis fenomena energi terbarukan dan pemanasan global, serta melakukan penyelidikan ilmiah secara sistematis.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'FIS-E.1',
                                'materi_pokok'      => 'Pengukuran dalam Kerja Ilmiah & Energi Terbarukan',
                                'alur_pembelajaran' => 'Menggunakan alat ukur presisi (jangka sorong/mikrometer) -> Mengolah data ketidakpastian pengukuran -> Merancang prototipe solusi energi ramah lingkungan.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['FIS-E.1.1', 'Melakukan pengukuran besaran fisis dan melaporkan hasilnya sesuai aturan angka penting dan ketidakpastian.', 'Ketepatan membaca skala alat ukur dan menuliskan laporan praktikum.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Mekanika, Termodinamika, Gelombang & Kelistrikan',
                        'deskripsi_cp' => 'Peserta didik mampu menganalisis konsep vektor, kinematika, dinamika gerak, fluida, kalor, gelombang, serta listrik-magnet untuk memecahkan persoalan fisika kontekstual.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'FIS-F.1',
                                'materi_pokok'      => 'Vektor, Kinematika, dan Dinamika Partikel',
                                'alur_pembelajaran' => 'Menguraikan komponen vektor -> Menganalisis gerak lurus dan gerak parabola -> Menerapkan Hukum Newton pada sistem benda.',
                                'alokasi_waktu'     => '16 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['FIS-F.1.1', 'Menganalisis hubungan gaya, massa, dan percepatan menggunakan Hukum Newton pada berbagai lintasan.', 'Mampu menggambar diagram gaya bebas dan menghitung percepatan sistem.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Kimia',
                'keywords' => ['kimia', 'ipa'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Pemahaman Kimia & Prinsip Kimia Hijau',
                        'deskripsi_cp' => 'Peserta didik mampu memahami prinsip kimia hijau dalam pembangunan berkelanjutan, menganalisis struktur atom, sistem periodik unsur, serta hukum dasar kimia sederhana.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'KIM-E.1',
                                'materi_pokok'      => 'Kimia Hijau & Struktur Atom',
                                'alur_pembelajaran' => 'Mengevaluasi proses kimia ramah lingkungan -> Menentukan konfigurasi elektron dan letak unsur dalam SPU -> Menyajikan proyek kampanye kimia hijau.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['KIM-E.1.1', 'Menerapkan 12 prinsip kimia hijau dalam mengidentifikasi solusi pencemaran lingkungan.', 'Mampu memberi contoh reaksi ramah lingkungan dan alternatif bahan aman.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Stoikiometri, Termokimia, Laju & Kesetimbangan',
                        'deskripsi_cp' => 'Peserta didik mampu menganalisis konsep mol dan stoikiometri reaksi, perubahan entalpi, laju reaksi, kesetimbangan kimia, serta sifat larutan asam-basa dan elektrokimia.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'KIM-F.1',
                                'materi_pokok'      => 'Stoikiometri, Termokimia, dan Laju Reaksi',
                                'alur_pembelajaran' => 'Menghitung pereaksi pembatas -> Mengukur perubahan entalpi reaksi -> Menguji faktor-faktor yang memengaruhi laju reaksi melalui eksperimen.',
                                'alokasi_waktu'     => '16 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['KIM-F.1.1', 'Menentukan massa zat, volume gas, dan pereaksi pembatas dalam persamaan reaksi setara.', 'Ketepatan perhitungan stoikiometri berbasis konsep mol.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Biologi',
                'keywords' => ['biologi', 'ipa'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Keanekaragaman Hayati, Virus, & Ekosistem',
                        'deskripsi_cp' => 'Peserta didik mampu memahami peranan virus dalam kesehatan, menganalisis keanekaragaman hayati Indonesia, serta merancang solusi pelestarian ekosistem dan keseimbangan lingkungan.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'BIO-E.1',
                                'materi_pokok'      => 'Virus, Keanekaragaman Hayati, dan Ekologi',
                                'alur_pembelajaran' => 'Mengidentifikasi struktur dan replikasi virus -> Mengklasifikasikan keanekaragaman hayati tingkat gen, jenis, ekosistem -> Menyusun rencana konservasi lokal.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['BIO-E.1.1', 'Menganalisis mekanisme replikasi virus serta langkah pencegahan penyebaran penyakit akibat virus.', 'Menjelaskan siklus litik/lisogenik dan perilaku hidup sehat.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Sel, Sistem Organ, Metabolisme, Genetika',
                        'deskripsi_cp' => 'Peserta didik mampu mengaitkan struktur dan fungsi sel, menganalisis proses fisiologi sistem organ manusia, menjelaskan enzim dan metabolisme, serta menerapkan prinsip pewarisan sifat dan bioteknologi.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'BIO-F.1',
                                'materi_pokok'      => 'Struktur Sel, Transpor Membran, dan Sistem Gerak/Sirkulasi',
                                'alur_pembelajaran' => 'Mengamati sel melalui mikroskop -> Membandingkan transpor pasif dan aktif -> Menganalisis keterkaitan struktur organ dengan gangguan kesehatan.',
                                'alokasi_waktu'     => '16 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['BIO-F.1.1', 'Membandingkan mekanisme transpor membran (difusi, osmosis, transpor aktif) berdasarkan hasil percobaan.', 'Mampu menafsirkan data percobaan plasmolisis/osmosis secara ilmiah.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Sejarah',
                'keywords' => ['sejarah', 'ips'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Konsep Dasar Ilmu Sejarah & Nusantara',
                        'deskripsi_cp' => 'Peserta didik mampu memahami konsep diakronik, sinkronik, kronologi, dan periodisasi sejarah, serta menganalisis perkembangan masyarakat Nusantara dari masa praaksara hingga kerajaan Hindu-Buddha dan Islam.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'SEJ-E.1',
                                'materi_pokok'      => 'Pengantar Ilmu Sejarah & Asal Usul Nenek Moyang Nusantara',
                                'alur_pembelajaran' => 'Memahami hakikat sejarah sebagai peristiwa, kisah, ilmu, dan seni -> Melakukan heuristik sumber sejarah lokal -> Menyusun historiografi sederhana.',
                                'alokasi_waktu'     => '10 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['SEJ-E.1.1', 'Menerapkan konsep berpikir diakronik dan sinkronik dalam menganalisis peristiwa sejarah.', 'Mampu menyusun lini masa dan analisis konteks sosial peristiwa sejarah.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Kolonialisme, Pergerakan Nasional, & Kemerdekaan',
                        'deskripsi_cp' => 'Peserta didik mampu mengevaluasi dampak kolonialisme dan imperialisme, menganalisis strategi perjuangan pergerakan nasional, peristiwa proklamasi, hingga dinamika mempertahankan kemerdekaan dan masa reformasi.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'SEJ-F.1',
                                'materi_pokok'      => 'Pergerakan Nasional & Proklamasi Kemerdekaan RI',
                                'alur_pembelajaran' => 'Mengkaji lahirnya organisasi pergerakan nasional -> Menganalisis dinamika peristiwa sekitar Proklamasi 1945 -> Merefleksikan nilai kebangsaan masa kini.',
                                'alokasi_waktu'     => '10 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['SEJ-F.1.1', 'Menganalisis peran tokoh dan organisasi pergerakan nasional dalam membangun kesadaran berbangsa.', 'Menyajikan kajian kritis berbasis sumber sejarah primer/sekunder.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Geografi',
                'keywords' => ['geografi', 'ips'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Pengetahuan Dasar Geografi, Peta, Litosfer, Atmosfer, Hidrosfer',
                        'deskripsi_cp' => 'Peserta didik mampu memahami objek, pendekatan, dan prinsip geografi, membaca peta serta penginderaan jauh/SIG dasar, dan menganalisis dinamika geosfer terhadap kehidupan manusia.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'GEO-E.1',
                                'materi_pokok'      => 'Pengantar Geografi, Pemetaan, dan Dinamika Geosfer',
                                'alur_pembelajaran' => 'Mengidentifikasi 10 konsep esensial geografi -> Membaca skala dan simbol peta/citra -> Menganalisis fenomena dinamika litosfer dan atmosfer di daerah setempat.',
                                'alokasi_waktu'     => '10 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['GEO-E.1.1', 'Menerapkan pendekatan keruangan, kelingkungan, dan kompleks wilayah untuk menganalisis fenomena geosfer.', 'Ketepatan menentukan pendekatan geografi pada kasus bencana atau tata ruang.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Sumber Daya Alam, Kependudukan, Mitigasi & Wilayah',
                        'deskripsi_cp' => 'Peserta didik mampu menganalisis posisi strategis Indonesia, pengelolaan sumber daya alam berkelanjutan, dinamika kependudukan, mitigasi bencana, serta pengembangan wilayah dan kerja sama internasional.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'GEO-F.1',
                                'materi_pokok'      => 'Poros Maritim, Keanekaragaman Hayati, & Pengelolaan SDA',
                                'alur_pembelajaran' => 'Mengkaji potensi maritim Indonesia -> Memetakan persebaran flora-fauna dan SDA -> Merancang rekomendasi pemanfaatan SDA berkelanjutan.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['GEO-F.1.1', 'Mengevaluasi pengelolaan sumber daya alam berbasis prinsip pembangunan berkelanjutan.', 'Menyusun peta tematik atau analisis dampak lingkungan daerah.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Ekonomi',
                'keywords' => ['ekonomi', 'ips'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Konsep Ilmu Ekonomi, Pasar, dan Literasi Keuangan',
                        'deskripsi_cp' => 'Peserta didik mampu memahami masalah kelangkaan dan biaya peluang, menganalisis mekanisme pasar (permintaan-penawaran), serta menerapkan literasi keuangan dan peran lembaga jasa keuangan.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'EKO-E.1',
                                'materi_pokok'      => 'Kelangkaan, Sistem Ekonomi, dan Keseimbangan Pasar',
                                'alur_pembelajaran' => 'Mengidentifikasi kebutuhan dan skala prioritas -> Menghitung biaya peluang -> Menganalisis kurva permintaan, penawaran, dan harga keseimbangan.',
                                'alokasi_waktu'     => '10 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['EKO-E.1.1', 'Menyusun skala prioritas dan menghitung biaya peluang dari berbagai alternatif pilihan ekonomi.', 'Mampu membuat keputusan rasional dalam studi kasus keuangan pribadi.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Pendapatan Nasional, Kebijakan Moneter/Fiskal, & Akuntansi',
                        'deskripsi_cp' => 'Peserta didik mampu menghitung pendapatan nasional dan indeks harga/inflasi, mengevaluasi kebijakan moneter-fiskal serta perdagangan internasional, dan menyusun siklus akuntansi perusahaan jasa/dagang.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'EKO-F.1',
                                'materi_pokok'      => 'Pendapatan Nasional, Pertumbuhan Ekonomi, dan Ketenagakerjaan',
                                'alur_pembelajaran' => 'Menghitung PDB/PNB dengan pendekatan produksi, pendapatan, pengeluaran -> Menganalisis ketimpangan distribusi pendapatan -> Mengkaji solusi pengangguran.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['EKO-F.1.1', 'Menghitung pendapatan nasional menggunakan tiga pendekatan dan menganalisis pertumbuhan ekonomi.', 'Ketepatan perhitungan PDB, PNB, NNI, dan laju pertumbuhan ekonomi.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Sosiologi',
                'keywords' => ['sosiologi', 'ips'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Sosiologi sebagai Ilmu, Interaksi Sosial, & Penelitian Sosial',
                        'deskripsi_cp' => 'Peserta didik mampu memahami fungsi sosiologi dalam mengenali gejala sosial, menganalisis proses sosialisasi dan interaksi sosial, serta melaksanakan penelitian sosial sederhana.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'SOS-E.1',
                                'materi_pokok'      => 'Fungsi Sosiologi, Nilai Norma, dan Interaksi Sosial',
                                'alur_pembelajaran' => 'Mengamati gejala sosial sekitar -> Mengaitkan dengan teori interaksi dan lembaga sosial -> Melakukan mini riset sosial di lingkungan sekolah.',
                                'alokasi_waktu'     => '10 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['SOS-E.1.1', 'Mengidentifikasi syarat dan bentuk interaksi sosial serta faktor penyebab gejala sosial di masyarakat.', 'Mampu menyusun laporan observasi gejala sosial secara objektif.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Kelompok Sosial, Konflik, Perubahan Sosial, & Pemberdayaan',
                        'deskripsi_cp' => 'Peserta didik mampu menganalisis dinamika kelompok sosial, ketimpangan dan konflik sosial beserta resolusinya, serta merancang strategi pemberdayaan komunitas di era globalisasi.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'SOS-F.1',
                                'materi_pokok'      => 'Kelompok Sosial, Kesetaraan, dan Harmoni Sosial',
                                'alur_pembelajaran' => 'Mengklasifikasikan ragam kelompok sosial -> Menganalisis faktor eksklusi sosial dan ketimpangan -> Merancang aksi harmonisasi sosial.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['SOS-F.1.1', 'Menganalisis dampak perbedaan dan kesetaraan sosial terhadap integrasi masyarakat multikultural.', 'Menyajikan gagasan resolusi konflik sosial secara damai dan inklusif.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Informatika',
                'keywords' => ['informatika', 'tik', 'komputer', 'koding'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Berpikir Komputasional, Sistem Komputer, Jaringan, Analisis Data, Algoritma',
                        'deskripsi_cp' => 'Peserta didik mampu menerapkan berpikir komputasional (dekomposisi, pengenalan pola, abstraksi, algoritma), memahami arsitektur sistem komputer dan jaringan internet, mengolah analisis data, serta membuat program terstruktur.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'INF-E.1',
                                'materi_pokok'      => 'Berpikir Komputasional, Integrasi Aplikasi, & Algoritma Dasar',
                                'alur_pembelajaran' => 'Memecahkan persoalan pencarian/pengurutan -> Mengintegrasikan aplikasi perkantoran -> Menulis algoritma dan program prosedural sederhana.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['INF-E.1.1', 'Menerapkan strategi berpikir komputasional (searching, sorting, stack, queue) dalam pemecahan masalah.', 'Mampu menelusuri langkah algoritma dan memilih struktur data yang efisien.'],
                                    ['INF-E.1.2', 'Mengembangkan program sederhana dengan percabangan, perulangan, dan fungsi.', 'Program berjalan bebas galat sintaks dan menghasilkan keluaran sesuai spesifikasi.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Pemrograman Lanjut, Rekayasa Perangkat Lunak, & Kecerdasan Artifisial',
                        'deskripsi_cp' => 'Peserta didik mampu merancang algoritma modular, mengembangkan aplikasi berbasis tim dengan praktik rekayasa perangkat lunak, serta mengevaluasi dampak sosial dan etika teknologi digital/AI.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'INF-F.1',
                                'materi_pokok'      => 'Strategi Algoritmik, Struktur Data, & Pengembangan Proyek Perangkat Lunak',
                                'alur_pembelajaran' => 'Mendesain arsitektur solusi digital -> Mengimplementasikan modul program secara kolaboratif -> Menguji dan mendokumentasikan aplikasi.',
                                'alokasi_waktu'     => '16 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['INF-F.1.1', 'Merancang dan mengimplementasikan proyek perangkat lunak sederhana secara kolaboratif sesuai kebutuhan pengguna.', 'Aplikasi terdokumentasi dan lulus uji fungsional.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'PJOK (Pendidikan Jasmani, Olahraga, dan Kesehatan)',
                'keywords' => ['pjok', 'penjaskes', 'olahraga', 'jasmani'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Keterampilan Gerak, Pengetahuan Gerak, Kebugaran, Kesehatan',
                        'deskripsi_cp' => 'Peserta didik mampu mempraktikkan keterampilan gerak spesifik permainan bola besar/kecil, atletik, dan bela diri, merancang program latihan kebugaran jasmani pribadi, serta menerapkan perilaku hidup bersih dan sehat.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'PJOK-E.1',
                                'materi_pokok'      => 'Permainan Bola Besar/Kecil & Kebugaran Jasmani',
                                'alur_pembelajaran' => 'Mempraktikkan teknik dasar dan strategi permainan -> Mengukur tingkat kebugaran jasmani -> Mengevaluasi pola hidup sehat dan sportivitas.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['PJOK-E.1.1', 'Mempraktikkan variasi keterampilan gerak dan strategi dalam permainan tim secara sportif.', 'Ketepatan teknik dasar, kerja sama tim, dan kepatuhan aturan permainan.'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'fase'         => 'Fase F',
                        'elemen'       => 'Strategi Olahraga & Gaya Hidup Aktif Sepanjang Hayat',
                        'deskripsi_cp' => 'Peserta didik mampu mengevaluasi dan menyempurnakan taktik permainan olahraga, menyusun program aktivitas fisik berkelanjutan, serta memahami pencegahan cedera dan kesehatan reproduksi remaja.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'PJOK-F.1',
                                'materi_pokok'      => 'Perencanaan Program Kebugaran & Taktik Permainan',
                                'alur_pembelajaran' => 'Menganalisis kebutuhan kebugaran individu -> Menyusun jadwal latihan mingguan -> Mempraktikkan taktik menyerang dan bertahan.',
                                'alokasi_waktu'     => '12 JP',
                                'kelas'             => 'XI',
                                'semester'          => '1',
                                'tps'               => [
                                    ['PJOK-F.1.1', 'Merancang dan memantau program latihan kebugaran jasmani pribadi secara terukur.', 'Tersedia log latihan dan peningkatan komponen kebugaran.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Seni Budaya (Seni Rupa / Musik / Tari / Teater)',
                'keywords' => ['seni', 'rupa', 'musik', 'tari', 'teater'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Mengalami, Menciptakan, Merefleksikan, Berdampak',
                        'deskripsi_cp' => 'Peserta didik mampu mengamati, menganalisis unsur dan prinsip seni, menciptakan karya seni ekspresif berbasis kearifan lokal atau kontemporer, serta merefleksikan makna estetisnya.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'SEN-E.1',
                                'materi_pokok'      => 'Apresiasi dan Kreasi Karya Seni Berbasis Budaya Lokal',
                                'alur_pembelajaran' => 'Mengapresiasi ragam karya seni Nusantara -> Mengeksplorasi medium dan teknik berkarya -> Memamerkan/mementaskan karya seni kelas.',
                                'alokasi_waktu'     => '8 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['SEN-E.1.1', 'Menciptakan karya seni dua/tiga dimensi atau pertunjukan dengan memadukan unsur estetika dan nilai budaya lokal.', 'Karya menunjukkan orisinalitas, penguasaan teknik, dan konsep yang jelas.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Prakarya dan Kewirausahaan (PKWU)',
                'keywords' => ['prakarya', 'pkwu', 'kewirausahaan'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Observasi & Eksplorasi, Desain, Produksi, Refleksi & Evaluasi',
                        'deskripsi_cp' => 'Peserta didik mampu mengeksplorasi peluang usaha berbasis potensi lokal (kerajinan, rekayasa, budidaya, atau pengolahan), merancang produk bernilai ekonomis, menghitung HPP, dan melakukan pemasaran sederhana.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'PKWU-E.1',
                                'materi_pokok'      => 'Perencanaan Usaha & Produksi Karya Inovatif Lokal',
                                'alur_pembelajaran' => 'Mengidentifikasi potensi bahan lokal -> Membuat desain kemasan dan perhitungan BEP -> Memproduksi serta memasarkan prototipe produk.',
                                'alokasi_waktu'     => '8 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['PKWU-E.1.1', 'Menyusun rencana usaha dan menghitung harga pokok produksi (HPP) produk kreatif berbasis sumber daya lokal.', 'Proposal usaha lengkap dengan analisis pasar dan perhitungan biaya akurat.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label'    => 'Bahasa Sunda (Muatan Lokal Jawa Barat)',
                'keywords' => ['sunda', 'muatan lokal', 'mulok'],
                'cp'       => [
                    [
                        'fase'         => 'Fase E',
                        'elemen'       => 'Ngaregepkeun, Maca, Nyarita, Nulis (Unggah-Ungguh Basa)',
                        'deskripsi_cp' => 'Peserta didik mampu memahami dan memproduksi teks berbahasa Sunda (biantara, dongeng, paguneman, aksara Sunda, kawih) dengan memperhatikan undak-usuk basa serta nilai kearifan lokal Sunda.',
                        'atp'          => [
                            [
                                'kode_atp'          => 'BSU-E.1',
                                'materi_pokok'      => 'Paguneman, Biantara, dan Aksara Sunda',
                                'alur_pembelajaran' => 'Menyimak contoh paguneman sesuai tatakrama basa -> Mempraktikkan biantara -> Menulis dan membaca aksara Sunda ngalagena dan rarangkén.',
                                'alokasi_waktu'     => '8 JP',
                                'kelas'             => 'X',
                                'semester'          => '1',
                                'tps'               => [
                                    ['BSU-E.1.1', 'Menyusun dan memperagakan teks paguneman atau biantara dengan menerapkan undak-usuk basa Sunda yang tepat.', 'Ketepatan pilihan kata lemes/loma, intonasi, dan sikap santun.'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
