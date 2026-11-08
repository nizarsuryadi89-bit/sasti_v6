<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Update_structure extends CI_Controller
{
    public function index()
    {
        $this->load->dbforge();

        // Add new columns if they don't exist
        $fields = [
            'tugas1' => ['type' => 'INT', 'default' => 0],
            'tugas2' => ['type' => 'INT', 'default' => 0],
            'tugas3' => ['type' => 'INT', 'default' => 0],
            'tugas4' => ['type' => 'INT', 'default' => 0],
        ];

        // Check if 'tugas' exists, if so, we might want to migrate it to 'tugas1' or just drop it.
        // For safety, let's add the new ones first.
        foreach ($fields as $col => $def) {
            if (!$this->db->field_exists($col, 'tbl_nilai_mapel')) {
                $this->dbforge->add_column('tbl_nilai_mapel', [$col => $def]);
                echo "Added $col.<br>";
            }
        }

        // Remove unused if desired, or just list what we have.
        // User asked for "UH 1, UH 2". We have UH3 currently. We can leave it or ignore it.
        // We have 'tugas'. Let's existing 'tugas' data move to 'tugas1' if 'tugas1' is 0.
        if ($this->db->field_exists('tugas', 'tbl_nilai_mapel')) {
            $this->db->query("UPDATE tbl_nilai_mapel SET tugas1 = tugas WHERE tugas1 = 0 AND tugas > 0");
            echo "Migrated 'tugas' to 'tugas1'.<br>";
        }

        echo "Schema Update Complete.";
    }
}
