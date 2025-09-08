<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

// Query untuk hapus admin yang levelnya 'off' lebih dari 2 menit
$sql = "
    DELETE FROM admin
    WHERE level = 'off'
    AND updated_at < NOW() - INTERVAL 15 SECOND
";

if ($conn->query($sql) === TRUE) {
    $deleted_count = $conn->affected_rows;
    echo json_encode([
        'success' => true,
        'message' => "Admin yang off lebih dari 2 menit berhasil dihapus.",
        'deleted_count' => $deleted_count
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => "Error: " . $conn->error,
        'deleted_count' => 0
    ]);
}

$conn->close();
?>
