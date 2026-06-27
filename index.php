<?php

include 'koneksi.php';

$data=mysqli_query($conn,"SELECT * FROM pegawai");

?>
<h2>Data Pegawai</h2>;

<a href="tambah.php">Tambah Pegawai</a>

<br>

<?php while($row=mysqli_fetch_array($data)){ 
echo "ID: ".$row['id']."<br>";
echo "Nama: ".$row['nama']."<br>";
echo "Jabatan: ".$row['jabatan']."<br>";
echo "<hr>";
}
?>


