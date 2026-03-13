<head>
<link rel="stylesheet" href="style.css">
</head>
<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM event WHERE id='$id'");
$event = mysqli_fetch_array($data);
?>

<h2>Booking Tiket</h2>

<form action="proses_booking.php" method="POST">

<input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">

Nama Pemesan <br>
<input type="text" name="nama" required><br><br>

Event <br>
<input type="text" value="<?php echo $event['nama_event']; ?>" readonly><br><br>

Jumlah Tiket <br>
<input type="number" name="jumlah" required><br><br>

<button type="submit">Booking</button>

</form>