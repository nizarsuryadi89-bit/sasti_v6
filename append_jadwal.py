import os

file_path = "application/controllers/api/Mobile.php"
with open(file_path, "r") as f:
    content = f.read()

last_brace_idx = content.rfind("}")

new_methods = """
    public function get_jadwal_piket()
    {
        $payload = $this->_check_token();
        $this->load->model('Piket_model');
        $jadwal_grouped = $this->Piket_model->get_jadwal_grouped_by_hari();
        
        $this->_response([
            'success' => true,
            'data' => $jadwal_grouped
        ]);
    }
"""

new_content = content[:last_brace_idx] + new_methods + content[last_brace_idx:]
with open(file_path, "w") as f:
    f.write(new_content)
print("Methods appended.")
