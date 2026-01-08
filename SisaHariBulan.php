<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
$result = "";
if (isset($_POST['submit'])) {
    $input = $_POST['tanggal'];
    $date = DateTime::createFromFormat("d-m-Y", $input);
    if (!$date || $date->format("d-m-Y") !== $input) {
        $result = "Format tanggal tidak valid!";
    } else {
        $lastDay = $date->format("t");
        $day = (int)$date->format("d");
        $remaining = $lastDay - $day;
        $result = "Sisa hari dalam bulan: $remaining hari";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Soal 7</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Sisa Hari dalam Bulan</h1>
    <form method="POST">
        <input type="text" name="tanggal" placeholder="DD-MM-YYYY" required>
        <br><br>
        <button type="submit" name="submit">Hitung</button>
    </form>
    <p><?php echo $result; ?></p>
    <a class="button" href="index.php">Kembali</a>
</div>
</body>
</html>
