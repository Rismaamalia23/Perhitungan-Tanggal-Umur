<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
$result = "";
if (isset($_POST['submit'])) {
    $birth = $_POST['tanggal'];
    $birthDate = DateTime::createFromFormat("d-m-Y", $birth);
    if (!$birthDate || $birthDate->format("d-m-Y") !== $birth) {
        $result = "Format tanggal tidak valid!";
    } else {
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
        if ($age < 12) $kategori = "Anak";
        elseif ($age <= 17) $kategori = "Remaja";
        elseif ($age <= 59) $kategori = "Dewasa";
        else $kategori = "Lansia";
        $result = "Umur Anda: $age tahun, Kategori: $kategori";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Soal 8</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Kategori Umur</h1>
    <form method="POST">
        <input type="text" name="tanggal" placeholder="DD-MM-YYYY" required>
        <br><br>
        <button type="submit" name="submit">Cek</button>
    </form>
    <p><?php echo $result; ?></p>
    <a class="button" href="index.php">Kembali</a>
</div>
</body>
</html>
