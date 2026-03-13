<head>
<link rel="stylesheet" href="style.css">
</head>
<?php
include "koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM event");
?>

<h2>Daftar Event</h2>

<table border="1">
<tr>
<th>Nama Event</th>
<th>Tanggal</th>
<th>Harga</th>
<th>Aksi</th>
</tr>

<?php
while($row = mysqli_fetch_array($data)){
?>

<tr>
<td><?php echo $row['nama_event']; ?></td>
<td><?php echo $row['tanggal']; ?></td>
<td><?php echo $row['harga']; ?></td>
<td>
<a href="booking.php?id=<?php echo $row['id']; ?>">Booking</a>
</td>
</tr>

<?php } ?>

</table>