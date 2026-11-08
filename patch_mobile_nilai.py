import re

with open("application/controllers/api/Mobile.php", "r") as f:
    content = f.read()

new_methods = """    public function get_nilai_mapel()
    {
        $this->_check_token();
        $jadwal_id = $this->input->get('jadwal_id');
        $rombel_id = $this->input->get('rombel_id');

        if (!$jadwal_id || !$rombel_id) {
            $this->_response(['success' => false, 'message' => 'Parameter tidak lengkap'], 400);
            return;
        }

        $this->load->model('Nilai_mapel_model');
        $siswa_nilai = $this->Nilai_mapel_model->get_siswa_with_nilai($jadwal_id, $rombel_id);

        $this->_response([
            'success' => true,
            'data' => $siswa_nilai
        ], 200);
    }

    public function simpan_nilai_mapel()
    {
        $payload = $this->_check_token();
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['nilai']) || !is_array($input['nilai'])) {
            $this->_response(['success' => false, 'message' => 'Data nilai tidak valid'], 400);
            return;
        }

        $this->load->model('Nilai_mapel_model');
        $this->Nilai_mapel_model->simpan_nilai($input['nilai']);

        $this->_response(['success' => true, 'message' => 'Nilai berhasil disimpan'], 200);
    }

    public function simpan_jurnal_ppp()"""

content = content.replace("    public function simpan_jurnal_ppp()", new_methods)

with open("application/controllers/api/Mobile.php", "w") as f:
    f.write(content)

