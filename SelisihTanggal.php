<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
$result = "";

if (isset($_POST['submit'])) {
    $tanggal1 = $_POST['tanggal1'];
    $tanggal2 = $_POST['tanggal2'];

    $date1 = DateTime::createFromFormat("d-m-Y", $tanggal1);
    $date2 = DateTime::createFromFormat("d-m-Y", $tanggal2);

    if (
        !$date1 || !$date2 ||
        $date1->format("d-m-Y") !== $tanggal1 ||
        $date2->format("d-m-Y") !== $tanggal2
    ) {
        $result = "Format tanggal tidak valid!";
    } else {
        $diff = $date1->diff($date2);
        $totalDays = $diff->days;

        $weeks = intdiv($totalDays, 7);
        $days = $totalDays % 7;

        $result = "Selisih: $weeks minggu $days hari";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SelisihTanggal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Selisih Tanggal (Minggu & Hari)</h1>

    <form method="POST">
        <input type="text" name="tanggal1" placeholder="Tanggal pertama DD-MM-YYYY" required><br><br>
        <input type="text" name="tanggal2" placeholder="Tanggal kedua DD-MM-YYYY" required><br><br>
        <button type="submit" name="submit">Hitung</button>
    </form>

    <p><?php echo $result; ?></p>

    <a class="button" href="index.php">Kembali</a>
</div>
</body>
</html>
