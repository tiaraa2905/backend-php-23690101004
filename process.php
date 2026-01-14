<?php
// 1. Cek apakah request method adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Tangkap data dan Sanitasi menggunakan trim() dan htmlspecialchars()
    $name = htmlspecialchars(trim($_POST['name']));
    $message = htmlspecialchars(trim($_POST['message']));

    // 3. Validasi panjang string
    $error = "";

    if (strlen($name) < 3) {
        $error .= "Kesalahan: Nama minimal harus 3 karakter.<br>";
    }

    if (strlen($message) < 10) {
        $error .= "Kesalahan: Pesan minimal harus 10 karakter.<br>";
    }

    // 4. Cek hasil validasi
    if (!empty($error)) {
        // Jika tidak valid, tampilkan pesan error dan link kembali
        echo "<div style='padding: 2rem; font-family: sans-serif; color: #58126c; background-color: #f489bb; border: 1px solid #f5c6cb; border-radius: 10px; margin: 2rem;'>";
        echo "<h3>Pesan Gagal Terkirim</h3>";
        echo "<p>$error</p>";
        echo "<a href='index.php' style='display: inline-block; margin-top: 1rem; color: #2b1765; text-decoration: none; font-weight: bold;'>← Kembali ke Form</a>";
        echo "</div>";
    } else {
        // 5. Jika valid, tampilkan pesan sukses
        echo "<div style='padding: 2rem; font-family: sans-serif; color: #5a1461; background-color: #efb8ec; border: 1px solid #c3e6cb; border-radius: 10px; margin: 2rem;'>";
        echo "<h3>Berhasil!</h3>";
        echo "<p>Terima kasih <strong>$name</strong>, pesan Anda: <em>\"$message\"</em> telah diterima.</p>";
        echo "<a href='index.php' style='display: inline-block; margin-top: 1rem; color: #155724; text-decoration: none; font-weight: bold;'>← Kembali ke Beranda</a>";
        echo "</div>";
    }
} else {
    // Jika diakses langsung tanpa POST, arahkan kembali ke index.php
    header("Location: index.php");
    exit();
}
?>