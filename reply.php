<?php
   if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $nama = $_GET['nama'];
        $email = $_GET['email'];
        $pesan = $_GET['pesan']; 
        $button = $_GET['button'];
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reply PhobaTech Corp.</title>
</head>
<body>
    <h2 style="color: #ff5500">Terima Kasih</h2>
    <p style='line-height: 1.5;'>Pesan atas nama <b> <?php echo $nama ?> </b> 
    yang berisikan  
    <blockquote style='background-color: khaki; padding: 15px; border-radius: 3px;'>
        <i><?php echo $pesan ?></i>
    </blockquote>
    akan kami balas secepatnya ya... melalui email yang kamu masukkan yaitu <b><?php echo $email ?> </b>, jika anda melakukan kekeliruan dan ingin membuat aduan lain, anda bisa mengisi form nya lagi <a style="color: #ff5500;" href="kontak.html">Disini</a> </p>
</body>
</html>