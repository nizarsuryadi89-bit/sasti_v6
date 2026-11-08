import re

with open("application/models/Numerasi_model.php", "r") as f:
    content = f.read()

# Update save_hafalan
save_old = """    public function save_hafalan($nim, $perkalian, $tuntas, $keterangan, $paraf_guru) {
        $this->db->where('nim', $nim);
        $this->db->where('perkalian', $perkalian);
        $exists = $this->db->get('tbl_numerasi_hafalan')->row();

        $data = [
            'nim' => $nim,
            'perkalian' => $perkalian,
            'tuntas' => $tuntas,
            'keterangan' => $keterangan,
            'paraf_guru' => $paraf_guru
        ];

        if ($tuntas == 1) {
            $data['tanggal'] = date('Y-m-d');
        } else {
            $data['tanggal'] = NULL;
        }

        if ($exists) {
            if ($tuntas == 1 && $exists->tuntas == 1) {
                // If it was already completed, do not overwrite the date
                unset($data['tanggal']);
            }
            $this->db->where('id', $exists->id);
            return $this->db->update('tbl_numerasi_hafalan', $data);
        } else {
            return $this->db->insert('tbl_numerasi_hafalan', $data);
        }
    }"""

save_new = """    public function save_hafalan($nim, $perkalian, $status_lancar, $keterangan, $paraf_guru) {
        $this->db->where('nim', $nim);
        $this->db->where('perkalian', $perkalian);
        $exists = $this->db->get('tbl_numerasi_hafalan')->row();

        $data = [
            'nim' => $nim,
            'perkalian' => $perkalian,
            'status_lancar' => $status_lancar,
            'keterangan' => $keterangan,
            'paraf_guru' => $paraf_guru
        ];

        if ($status_lancar == 'L') {
            $data['tanggal'] = date('Y-m-d');
        } else {
            $data['tanggal'] = NULL;
        }

        if ($exists) {
            if ($status_lancar == 'L' && $exists->status_lancar == 'L') {
                unset($data['tanggal']);
            }
            $this->db->where('id', $exists->id);
            return $this->db->update('tbl_numerasi_hafalan', $data);
        } else {
            return $this->db->insert('tbl_numerasi_hafalan', $data);
        }
    }
    
    public function get_catatan($nim) {
        $this->db->where('nim', $nim);
        $row = $this->db->get('tbl_numerasi_catatan')->row();
        return $row ? $row->catatan : '';
    }
    
    public function save_catatan($nim, $catatan) {
        $this->db->where('nim', $nim);
        $exists = $this->db->get('tbl_numerasi_catatan')->row();
        if ($exists) {
            $this->db->where('nim', $nim);
            return $this->db->update('tbl_numerasi_catatan', ['catatan' => $catatan]);
        } else {
            return $this->db->insert('tbl_numerasi_catatan', ['nim' => $nim, 'catatan' => $catatan]);
        }
    }"""

content = content.replace(save_old, save_new)

with open("application/models/Numerasi_model.php", "w") as f:
    f.write(content)
