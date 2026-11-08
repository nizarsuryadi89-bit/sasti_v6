import re

with open("application/controllers/api/Mobile.php", "r") as f:
    content = f.read()

new_method = """    public function monitoring_ppp()
    {
        $this->_check_token();
        
        $tanggal_ini = $this->input->get('tanggal');
        if (empty($tanggal_ini)) {
            $tanggal_ini = date('Y-m-d');
        }
        
        $hari_ini_en = date('l', strtotime($tanggal_ini));
        $hari_map = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        $hari_ini = $hari_map[$hari_ini_en];
        
        $this->db->select('j.id as jadwal_id, r.rombel_nama, g.guru_namalengkap as nama_guru, (SELECT COUNT(id) FROM tbl_jurnal_ppp WHERE jadwal_id = j.id AND tanggal = "'.$tanggal_ini.'") as sudah_input');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->group_start();
        $this->db->like('m.nama_mapel', 'PPP');
        $this->db->or_like('m.nama_mapel', 'Pembiasaan Positif');
        $this->db->group_end();
        $this->db->where('j.hari', $hari_ini);
        
        $monitoring = $this->db->get()->result_array();
        
        usort($monitoring, function($a, $b) {
            $get_weight = function($nama) {
                if (strpos($nama, 'XII') === 0) return 3;
                if (strpos($nama, 'XI') === 0) return 2;
                if (strpos($nama, 'X') === 0) return 1;
                return 99; // others
            };
            
            $wA = $get_weight($a['rombel_nama']);
            $wB = $get_weight($b['rombel_nama']);
            
            if ($wA != $wB) {
                return $wA - $wB;
            }
            
            preg_match('/[-\s]+(\d+)/', $a['rombel_nama'], $mA);
            preg_match('/[-\s]+(\d+)/', $b['rombel_nama'], $mB);
            
            $numA = isset($mA[1]) ? (int)$mA[1] : 0;
            $numB = isset($mB[1]) ? (int)$mB[1] : 0;
            
            if ($numA != $numB && $numA > 0 && $numB > 0) {
                return $numA - $numB;
            }
            
            return strcmp($a['rombel_nama'], $b['rombel_nama']);
        });
        
        // Group by tingkat
        $grouped = [
            'X' => [],
            'XI' => [],
            'XII' => []
        ];
        
        foreach ($monitoring as $row) {
            $tingkat = 'Other';
            if (strpos($row['rombel_nama'], 'XII') === 0) $tingkat = 'XII';
            elseif (strpos($row['rombel_nama'], 'XI') === 0) $tingkat = 'XI';
            elseif (strpos($row['rombel_nama'], 'X') === 0) $tingkat = 'X';
            
            if (isset($grouped[$tingkat])) {
                $grouped[$tingkat][] = [
                    'jadwal_id' => $row['jadwal_id'],
                    'rombel_nama' => $row['rombel_nama'],
                    'nama_guru' => $row['nama_guru'],
                    'status' => (int)$row['sudah_input'] > 0 ? 'Selesai' : 'Belum'
                ];
            }
        }

        $this->_response([
            'success' => true,
            'data' => [
                'tanggal' => $tanggal_ini,
                'hari' => $hari_ini,
                'monitoring' => $grouped
            ]
        ], 200);
    }

    public function wali_kelas()"""

content = content.replace("    public function wali_kelas()", new_method)

with open("application/controllers/api/Mobile.php", "w") as f:
    f.write(content)

