<?php
include('koneksi.php');

echo "<h2>Data Tahun SPP di Database</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID SPP</th><th>Tahun</th><th>Nominal</th></tr>";

$query = mysqli_query($koneksi, "SELECT * FROM spp ORDER BY tahun DESC");
while($row = mysqli_fetch_array($query)){
    echo "<tr>";
    echo "<td>{$row['id_spp']}</td>";
    echo "<td><strong>{$row['tahun']}</strong></td>";
    echo "<td>Rp " . number_format($row['nominal'], 0, ',', '.') . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<h3>Test Query untuk Kelas VII (LIMIT 1):</h3>";
$query_7 = mysqli_query($koneksi, "SELECT tahun FROM spp ORDER BY tahun DESC LIMIT 1");
while($row = mysqli_fetch_array($query_7)){
    echo "- {$row['tahun']}<br>";
}

echo "<h3>Test Query untuk Kelas VIII (LIMIT 2):</h3>";
$query_8 = mysqli_query($koneksi, "SELECT tahun FROM spp ORDER BY tahun DESC LIMIT 2");
while($row = mysqli_fetch_array($query_8)){
    echo "- {$row['tahun']}<br>";
}

echo "<h3>Test Query untuk Kelas IX (LIMIT 3):</h3>";
$query_9 = mysqli_query($koneksi, "SELECT tahun FROM spp ORDER BY tahun DESC LIMIT 3");
while($row = mysqli_fetch_array($query_9)){
    echo "- {$row['tahun']}<br>";
}
?>
