<?php
// File untuk testing fungsi auto-cleanup
include 'koneksi.php';

echo "<h2>Testing Auto-Cleanup Admin</h2>";

// Tampilkan data admin saat ini
echo "<h3>Data Admin Saat Ini:</h3>";
$query = "SELECT id, username, level FROM admin ORDER BY id ASC";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Username</th><th>Level</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['level'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Tidak ada data admin.</p>";
}

// Tampilkan jumlah admin dengan level 'off'
$count_off = mysqli_query($conn, "SELECT COUNT(*) as total FROM admin WHERE LOWER(TRIM(level)) = 'off'");
$off_count = mysqli_fetch_assoc($count_off)['total'];
echo "<p><strong>Admin dengan level 'off':</strong> " . $off_count . "</p>";

// Tombol untuk menambah data testing
echo "<h3>Tools Testing:</h3>";
echo "<form method='POST'>";
echo "<input type='submit' name='add_test_data' value='Tambah Data Test (Level OFF)' style='margin: 5px;'>";
echo "<input type='submit' name='manual_cleanup' value='Jalankan Cleanup Manual' style='margin: 5px;'>";
echo "</form>";

// Handle tambah data testing
if (isset($_POST['add_test_data'])) {
    $test_username = "test_user_" . time();
    $insert_query = "INSERT INTO admin (username, password, level) VALUES ('$test_username', 'test123', 'off')";
    $insert_result = mysqli_query($conn, $insert_query);
    
    if ($insert_result) {
        echo "<p style='color: green;'>Data test berhasil ditambahkan!</p>";
        echo "<meta http-equiv='refresh' content='2'>";
    } else {
        echo "<p style='color: red;'>Gagal menambah data test: " . mysqli_error($conn) . "</p>";
    }
}

// Handle manual cleanup
if (isset($_POST['manual_cleanup'])) {
    $cleanup_query = "DELETE FROM admin WHERE LOWER(TRIM(level)) = 'off'";
    $cleanup_result = mysqli_query($conn, $cleanup_query);
    
    if ($cleanup_result) {
        $deleted_count = mysqli_affected_rows($conn);
        echo "<p style='color: green;'>Berhasil menghapus $deleted_count admin dengan level 'off'!</p>";
        echo "<meta http-equiv='refresh' content='2'>";
    } else {
        echo "<p style='color: red;'>Gagal cleanup: " . mysqli_error($conn) . "</p>";
    }
}

mysqli_close($conn);
?>
