<?php
include("koneksi.php");

$action = isset($_GET['action']) ? $_GET['action'] : '';

// ==================== LOGIN ====================
if ($action == "login") {
    session_start();

    // Validasi input
    if (empty($_POST['username']) || empty($_POST['password'])) {
        echo "<script>alert('Username dan Password harus diisi!');window.location='login.php';</script>";
        exit;
    }

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek user di tabel user
    $data = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'") or die(mysqli_error($koneksi));
    $cek = mysqli_num_rows($data);

    if ($cek > 0) {
        $hasil = mysqli_fetch_assoc($data);
        $tipe_user = strtolower($hasil['tipe_user']); // ambil role dari DB

        // Simpan session
        $_SESSION['username'] = $username;
        $_SESSION['tipe_user'] = ucfirst($tipe_user);
        $_SESSION['id_user'] = $hasil['id_user'];

        // Redirect sesuai tipe user
        switch ($tipe_user) {
            case 'admin':
                echo "<script>alert('Login Berhasil Sebagai Admin');window.location='backend/admin/index_admin.php';</script>";
                break;
            case 'customer':
                echo "<script>alert('Login Berhasil Sebagai Customer');window.location='backend/customer/index_customer.php';</script>";
                break;
            case 'supplier':
                echo "<script>alert('Login Berhasil Sebagai Supplier');window.location='backend/supplier/index_supplier.php';</script>";
                break;
            default:
                echo "<script>alert('Role tidak dikenal!');window.location='login.php';</script>";
                break;
        }
        exit;
    } else {
        echo "<script>alert('Login Gagal! Username atau Password salah.');window.location='login.php';</script>";
        exit;
    }
}

// ==================== LOGOUT ====================
else if ($action == "logout") {
    session_start();
    session_unset();
    session_destroy();
    echo "<script>alert('Anda berhasil logout. Terimakasih');window.location='index.php';</script>";
    exit;
}

// ==================== REGISTER ====================
else if ($action == "register") {
    // Ambil data dari form
    $username = $_POST['username'];
    $password = $_POST['password'];
    $repeat   = $_POST['repeat_password'];
    $tipe_user = $_POST['tipe_user'];

    // Validasi password sama
    if ($password != $repeat) {
        echo "<script>alert('Password tidak sama!');window.location='register.php';</script>";
        exit;
    }

    // Validasi role
    $allowed_roles = ['admin', 'customer', 'supplier'];
    if (!in_array(strtolower($tipe_user), $allowed_roles)) {
        echo "<script>alert('Tipe user tidak valid!');window.location='register.php';</script>";
        exit;
    }

    // Simpan ke database
    $query = "INSERT INTO user (username, password, tipe_user) 
              VALUES ('$username', '$password', '$tipe_user')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Registrasi berhasil sebagai $tipe_user! Silakan login.');window.location='login.php';</script>";
    } else {
        echo "<script>alert('Registrasi gagal: " . mysqli_error($koneksi) . "');window.location='register.php';</script>";
    }
}
?>
