<?php
// Load CodeIgniter framework enough to run DB
define('BASEPATH', 'system');
define('ENVIRONMENT', 'development');

require_once('application/config/database.php');
$db_config = $db['default'];

$conn = new mysqli($db_config['hostname'], $db_config['username'], $db_config['password'], $db_config['database']);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if column exists
$result = $conn->query("SHOW COLUMNS FROM tbl_materi_respon LIKE 'file_respon'");
if ($result->num_rows == 0) {
    echo "Adding column file_respon to tbl_materi_respon...<br>";
    if ($conn->query("ALTER TABLE tbl_materi_respon ADD COLUMN file_respon VARCHAR(255) DEFAULT NULL AFTER jawaban")) {
        echo "Column added successfully.<br>";
    } else {
        echo "Error adding column: " . $conn->error . "<br>";
    }
} else {
    echo "Column file_respon already exists.<br>";
}

// Create directory if not exists
$dir = 'assets/materi_respon';
if (!is_dir($dir)) {
    echo "Creating directory $dir...<br>";
    if (mkdir($dir, 0777, true)) {
        echo "Directory created successfully.<br>";
    } else {
        echo "Error creating directory.<br>";
    }
} else {
    echo "Directory $dir already exists.<br>";
}

$conn->close();
echo "Done.";
?>
