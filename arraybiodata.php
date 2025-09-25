<?php
// filepath: c:\xampp\htdocs\arraybiodata.php

echo "<h2>Input Jumlah Siswa</h2>";
echo '<style>
    body { font-family: Arial; }
    form { margin-bottom: 20px; }
    fieldset { width: 350px; margin-bottom: 10px; border-radius: 8px; border: 1px solid #ccc; }
    legend { font-weight: bold; }
    .row { display: flex; align-items: center; margin-bottom: 8px; }
    .row label { width: 120px; }
    .row input { flex: 1; padding: 5px; }
</style>';

if (!isset($_POST['jumlah']) && !isset($_POST['proses'])) {
    // Form input jumlah siswa
    echo '<form method="post">';
    echo '<div class="row"><label>Berapa siswa? </label>';
    echo '<input type="number" name="jumlah" min="1" required></div>';
    echo '<button type="submit">Lanjut</button>';
    echo '</form>';
} elseif (isset($_POST['jumlah']) && !isset($_POST['proses'])) {
    // Form input biodata siswa
    $jumlah = intval($_POST['jumlah']);
    echo "<h2>Input Biodata $jumlah Siswa</h2>";
    echo '<form method="post">';
    for ($i=1; $i<=$jumlah; $i++) {
        echo "<fieldset><legend>Siswa $i</legend>";
        echo '<div class="row"><label>Nama Lengkap:</label><input type="text" name="nama[]" required></div>';
        echo '<div class="row"><label>NISN:</label><input type="text" name="nisn[]" required></div>';
        echo '<div class="row"><label>Umur:</label><input type="number" name="umur[]" min="1" required></div>';
        echo "</fieldset>";
    }
    echo '<input type="hidden" name="jumlah" value="'.$jumlah.'">';
    echo '<button type="submit" name="proses" value="1">Tampilkan Biodata</button>';
    echo '</form>';
} elseif (isset($_POST['proses'])) {
    // Proses dan tampilkan biodata siswa
    $nama = $_POST['nama'];
    $nisn = $_POST['nisn'];
    $umur = $_POST['umur'];

    $biodata = array_map(function($n, $ni, $u) {
        return [
            'nama' => htmlspecialchars($n),
            'nisn' => htmlspecialchars($ni),
            'umur' => intval($u)
        ];
    }, $nama, $nisn, $umur);

    echo "<h2>Daftar Biodata Siswa</h2>";
    foreach ($biodata as $i => $data) {
        echo "<fieldset><legend>Siswa ".($i+1)."</legend>";
        echo '<div class="row"><label>Nama Lengkap:</label><span>'.$data['nama'].'</span></div>';
        echo '<div class="row"><label>NISN:</label><span>'.$data['nisn'].'</span></div>';
        echo '<div class="row"><label>Umur:</label><span>'.$data['umur'].'</span></div>';
        echo "</fieldset>";
    }
}

?>