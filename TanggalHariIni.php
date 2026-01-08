<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
date_default_timezone_set("Asia/Jakarta");
$today = date("d-m-Y");
$yesterday = date("d-m-Y", strtotime("-1 day"));
$tomorrow = date("d-m-Y", strtotime("+1 day"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Soal 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Tanggal Hari Ini, Kemarin, Besok</h1>
    <p>Hari ini  : <?php echo $today; ?></p>
    <p>Kemarin   : <?php echo $yesterday; ?></p>
    <p>Besok     : <?php echo $tomorrow; ?></p>
    <a class="button" href="index.php">Kembali</a>
</div>
</body>
</html>
