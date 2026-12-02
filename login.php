<?php
require_once __DIR__ . '/awal.php';

// Jika sudah login, tidak perlu melihat halaman login lagi
if (isset($_SESSION["pengguna"])) {
    pindahKe("index.php");
}

// COOKIE: ambil username yang diingat dari kunjungan sebelumnya
$usernameTersimpan = $_COOKIE["ingat_username"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $ingat    = isset($_POST["ingat"]);

    // Cek username ada dan password cocok dengan HASH
    if (isset($pengguna[$username]) && password_verify($password, $pengguna[$username]["password"])) {

        // Cegah session fixation: buat ID session baru setelah login
        session_regenerate_id(true);
        $_SESSION["pengguna"] = $username;

        // COOKIE: simpan / hapus username sesuai pilihan "Ingat saya"
        if ($ingat) {
            setcookie("ingat_username", $username, [
                "expires"  => time() + (60 * 60 * 24 * 7), // 7 hari
                "path"     => "/",
                "httponly" => true,
                "samesite" => "Lax",
            ]);
        } else {
            setcookie("ingat_username", "", time() - 3600, "/");
        }

        aturFlash("Login berhasil. Selamat datang, " . $pengguna[$username]["nama"] . "!");
        pindahKe("index.php");
    }

    aturFlash("Username atau password salah.", "gagal");
    pindahKe("login.php");
}

$judulHalaman = "Login";
require __DIR__ . '/header.php';
?>

<h2>Login</h2>
<form method="post" action="login.php">
    <p>
        <label>Username</label><br>
        <input type="text" name="username" value="<?= htmlspecialchars($usernameTersimpan) ?>" required>
    </p>
    <p>
        <label>Password</label><br>
        <input type="password" name="password" required>
    </p>
    <p>
        <label>
            <input type="checkbox" name="ingat" <?= $usernameTersimpan !== "" ? "checked" : "" ?>>
            Ingat username saya (cookie 7 hari)
        </label>
    </p>
    <button type="submit">Masuk</button>
</form>

<?php require __DIR__ . '/footer.php'; ?>
