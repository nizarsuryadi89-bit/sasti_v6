import re

with open("application/controllers/Kokurikuler.php", "r") as f:
    content = f.read()

# Update simpan_hafalan_siswa
simpan_old = """    public function simpan_hafalan_siswa() {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        
        $nim = $this->input->post('nim');
        $perkalian = $this->input->post('perkalian');
        $tuntas = $this->input->post('tuntas') ? 1 : 0;
        $keterangan = $this->input->post('keterangan');
        $paraf_guru = $this->session->userdata('nama') ?: 'Guru';

        $this->load->model('Numerasi_model');
        $result = $this->Numerasi_model->save_hafalan($nim, $perkalian, $tuntas, $keterangan, $paraf_guru);"""

simpan_new = """    public function simpan_hafalan_siswa() {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        
        $nim = $this->input->post('nim');
        $perkalian = $this->input->post('perkalian');
        $status_lancar = $this->input->post('status_lancar');
        $keterangan = $this->input->post('keterangan');
        $paraf_guru = $this->session->userdata('nama') ?: 'Guru';

        $this->load->model('Numerasi_model');
        $result = $this->Numerasi_model->save_hafalan($nim, $perkalian, $status_lancar, $keterangan, $paraf_guru);"""

content = content.replace(simpan_old, simpan_new)

# Add simpan_catatan_numerasi function
if "public function simpan_catatan_numerasi" not in content:
    catatan_func = """
    public function simpan_catatan_numerasi() {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $nim = $this->input->post('nim');
        $catatan = $this->input->post('catatan');
        $this->load->model('Numerasi_model');
        $result = $this->Numerasi_model->save_catatan($nim, $catatan);
        echo json_encode(['status' => $result ? 'success' : 'error']);
    }"""
    # Insert it before the last brace
    content = content.rstrip()
    if content.endswith('}'):
        content = content[:-1] + catatan_func + "\n}\n"

# Update get_hafalan_siswa
get_old = """    public function get_hafalan_siswa() {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $nim = $this->input->post('nim');
        $this->load->model('Numerasi_model');
        $data = $this->Numerasi_model->get_hafalan_by_nim($nim);
        
        echo json_encode(['status' => 'success', 'data' => $data]);
    }"""

get_new = """    public function get_hafalan_siswa() {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $nim = $this->input->post('nim');
        $this->load->model('Numerasi_model');
        $data = $this->Numerasi_model->get_hafalan_by_nim($nim);
        $catatan = $this->Numerasi_model->get_catatan($nim);
        
        echo json_encode(['status' => 'success', 'data' => $data, 'catatan' => $catatan]);
    }"""

content = content.replace(get_old, get_new)

with open("application/controllers/Kokurikuler.php", "w") as f:
    f.write(content)
