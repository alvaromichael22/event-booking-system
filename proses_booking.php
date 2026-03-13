<?php
include "koneksi.php";

$nama = $_POST['nama'];
$event_id = $_POST['event_id'];
$jumlah = $_POST['jumlah'];

if($jumlah <= 0){
    echo "Jumlah tiket tidak valid";
}else{

mysqli_query($conn,"INSERT INTO booking 
VALUES(NULL,'$nama','$event_id','$jumlah')");

echo "Booking berhasil <br>";
echo "<a href='index.php'>Kembali</a>";

}
?>