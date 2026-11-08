import re

with open("application/controllers/Kokurikuler.php", "r") as f:
    content = f.read()

old_query = """        // Get hafalan count
        $hafalan_raw = $this->db->query("
            SELECT nim, COUNT(*) as tuntas_count
            FROM tbl_numerasi_hafalan
            WHERE status_lancar IS NOT NULL AND status_lancar != ''
            GROUP BY nim
        ")->result();
        
        $hafalan_status = [];
        foreach ($hafalan_raw as $h) {
            $hafalan_status[$h->nim] = $h->tuntas_count;
        }"""

new_query = """        // Get hafalan count
        $hafalan_raw = $this->db->query("
            SELECT nim, 
                   COUNT(*) as filled_count,
                   SUM(CASE WHEN status_lancar = 'L' THEN 1 ELSE 0 END) as lancar_count
            FROM tbl_numerasi_hafalan
            WHERE status_lancar IS NOT NULL AND status_lancar != ''
            GROUP BY nim
        ")->result();
        
        $hafalan_status = [];
        foreach ($hafalan_raw as $h) {
            $hafalan_status[$h->nim] = [
                'filled' => $h->filled_count,
                'lancar' => $h->lancar_count
            ];
        }"""

content = content.replace(old_query, new_query)

with open("application/controllers/Kokurikuler.php", "w") as f:
    f.write(content)
