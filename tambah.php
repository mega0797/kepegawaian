<?php
include 'koneksi.php";

if(isset($_POST['simpan'])){

$nama=$_POST['nama'];
$jabatan=$_POST['jabatan'];

mysqli_query($conn, "INSERT INTO pegawai VALUES(NULL, '$nama', '$jabatan')");

header(Location:index.php");

}
?>

<form method="POST">

Nama <br>
<input name="nama">
<br>
Jabatan <br>
<input name="jabatan">
<br>

<button name="simpan"> Simpan </button>

</form>
