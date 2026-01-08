<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
$result = "";
if (isset($_POST['submit'])) {
    $input = $_POST['tanggal'];
    $valid1 = DateTime::createFromFormat("d-m-Y", $input);
    $valid2 = DateTime::createFromFormat("Y-m-d", $input);
    if (($valid1 && $valid1->format("d-m-Y") === $input) || ($valid2 && $valid2->format("Y-m-d") === $input)) {
        $result = "Format tanggal valid.";
    } else {
        $result = "Format tanggal tidak valid.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Soal 9</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Validasi Format Tanggal</h1>
    <form method="POST">
        <input type="text" name="tanggal" placeholder="DD-MM-YYYY atau YYYY-MM-DD" required>
        <br><br>
        <button type="submit" name="submit">Cek</button>
    </form>
    <p><?php echo $result; ?></p>
    <a class="button" href="index.php">Kembali</a>
</div>
</body>
</html>
