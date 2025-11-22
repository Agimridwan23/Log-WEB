<?php
include "service/database.php";
session_start();

// Cek jika sudah login
if (isset($_SESSION["is_login"])) {
    header("location: dashboard.php");
    exit();
}

$message = "";

// REGISTER
if (isset($_POST["register"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $hash_password = hash('sha256', $password);

    try {
        $sql = "INSERT INTO user (username, password) VALUES ('$username', '$hash_password')";
        if ($db->query($sql)) {
            $message = "Daftar berhasil! Silakan Login.";
        } else {
            $message = "Daftar gagal, coba lagi.";
        }
    } catch (mysqli_sql_exception) {
        $message = "Username sudah digunakan!";
    }
}

// LOGIN
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hash_password = hash('sha256', $password);

    $sql = "SELECT * FROM user WHERE username='$username' AND password='$hash_password'";
    $result = $db->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $_SESSION["username"] = $data["username"];
        $_SESSION["is_login"] = true;
        header("location: dashboard.php");
    } else {
        $message = "Akun tidak ditemukan atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SingSpot - Login & Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
    @import url('https://fonts.googleapis.com/css?family=Montserrat:400,800');

    * {
        box-sizing: border-box;
    }

    body {
        background: #0A0A1A;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        font-family: 'Montserrat', sans-serif;
        height: 100vh;
        margin: -20px 0 50px;
        color: #fff;
    }

    h1 {
        font-weight: 800;
        margin: 0;
        color: #fff;
    }

    p {
        font-size: 14px;
        font-weight: 400;
        line-height: 20px;
        letter-spacing: 0.5px;
        margin: 20px 0 30px;
        color: #ddd;
    }

    span {
        font-size: 12px;
        color: #aaa;
        margin-bottom: 10px;
        display: block;
    }

    a {
        color: #A66CFF;
        font-size: 14px;
        text-decoration: none;
        margin: 15px 0;
        font-weight: 600;
    }

    a:hover {
        color: #FF94CC;
    }

    button {
        border-radius: 50px;
        border: 1px solid #4E9FFF;
        background-color: #4E9FFF;
        color: #FFFFFF;
        font-size: 12px;
        font-weight: bold;
        padding: 12px 45px;
        letter-spacing: 1px;
        text-transform: uppercase;
        transition: transform 80ms ease-in, box-shadow 0.3s;
        cursor: pointer;
        box-shadow: 0 4px 20px rgba(78, 159, 255, 0.5);
    }

    button:hover {
        background-color: #3d8fe5;
        box-shadow: 0 6px 25px rgba(78, 159, 255, 0.7);
    }

    button:active {
        transform: scale(0.95);
    }
    
    button.ghost {
        background-color: transparent;
        border-color: #fff;
        box-shadow: none;
    }

    button.ghost:hover {
        background-color: rgba(255,255,255,0.1);
    }

    form {
        background-color: #1b1f33;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 50px;
        height: 100%;
        text-align: center;
        border-radius: 0 20px 20px 0;
    }

    input {
        background-color: #141726;
        border: 1px solid #2e2e48;
        padding: 12px 15px;
        margin: 8px 0;
        width: 100%;
        border-radius: 8px;
        color: #fff;
        outline: none;
        transition: 0.3s;
    }

    input:focus {
        border-color: #A66CFF;
        background-color: #1b1f33;
        box-shadow: 0 0 6px rgba(166, 108, 255, 0.5);
    }

    .container {
        background-color: #141726;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(166,108,255,0.25);
        position: relative;
        overflow: hidden;
        width: 850px;
        max-width: 100%;
        min-height: 550px;
    }

    .form-container {
        position: absolute;
        top: 0;
        height: 100%;
        transition: all 0.6s ease-in-out;
    }

    .sign-in-container {
        left: 0;
        width: 50%;
        z-index: 2;
    }

    .container.right-panel-active .sign-in-container {
        transform: translateX(100%);
    }

    .sign-up-container {
        left: 0;
        width: 50%;
        opacity: 0;
        z-index: 1;
    }

    .container.right-panel-active .sign-up-container {
        transform: translateX(100%);
        opacity: 1;
        z-index: 5;
        animation: show 0.6s;
    }

    @keyframes show {
        0%, 49.99% { opacity: 0; z-index: 1; }
        50%, 100% { opacity: 1; z-index: 5; }
    }

    .overlay-container {
        position: absolute;
        top: 0;
        left: 50%;
        width: 50%;
        height: 100%;
        overflow: hidden;
        transition: transform 0.6s ease-in-out;
        z-index: 100;
    }

    .container.right-panel-active .overlay-container {
        transform: translateX(-100%);
    }

    .overlay {
        background: linear-gradient(135deg, #A66CFF 0%, #4E9FFF 100%);
        background-repeat: no-repeat;
        background-size: cover;
        color: #FFFFFF;
        position: relative;
        left: -100%;
        height: 100%;
        width: 200%;
        transform: translateX(0);
        transition: transform 0.6s ease-in-out;
    }

    .overlay::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: #FF94CC;
    }

    .container.right-panel-active .overlay {
        transform: translateX(50%);
    }

    .overlay-panel {
        position: absolute;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 0 40px;
        text-align: center;
        top: 0;
        height: 100%;
        width: 50%;
        transform: translateX(0);
        transition: transform 0.6s ease-in-out;
    }

    .overlay-left {
        transform: translateX(-20%);
    }

    .container.right-panel-active .overlay-left {
        transform: translateX(0);
    }

    .overlay-right {
        right: 0;
        transform: translateX(0);
    }

    .container.right-panel-active .overlay-right {
        transform: translateX(20%);
    }

    .message-box {
        margin-top: 10px;
        font-size: 14px;
        color: #FF94CC;
    }
    </style>

</head>
<body>

<h2 style="margin-bottom:20px;">🎤 SingSpot</h2>

<?php if ($message != ""): ?>
    <div class="message-box"><?= $message ?></div>
<?php endif; ?>

<div class="container" id="container">

    <!-- REGISTER -->
    <div class="form-container sign-up-container">
        <form action="" method="POST">
            <h1>Buat Akun</h1>
            <input type="text" name="username" placeholder="Username" required />
            <input type="password" name="password" placeholder="Password" required />
            <button name="register">Daftar</button>
        </form>
    </div>

    <!-- LOGIN -->
    <div class="form-container sign-in-container">
        <form action="" method="POST">
            <h1>Login</h1>
            <input type="text" name="username" placeholder="Username" required />
            <input type="password" name="password" placeholder="Password" required />
            <button name="login">Masuk</button>
        </form>
    </div>

    <!-- PANEL -->
    <div class="overlay-container">
        <div class="overlay">

            <div class="overlay-panel overlay-left">
                <h1>Sudah punya akun?</h1>
                <p>Silakan login untuk mulai booking ruangan karaoke SingSpot.</p>
                <button class="ghost" id="signIn">Login</button>
            </div>

            <div class="overlay-panel overlay-right">
                <h1>Halo, Singers!</h1>
                <p>Buat akun baru dan nikmati vibe karaoke ala Korea.</p>
                <button class="ghost" id="signUp">Daftar</button>
            </div>

        </div>
    </div>

</div>

<script>
const signUpButton = document.getElementById('signUp');
const signInButton = document.getElementById('signIn');
const container = document.getElementById('container');

signUpButton.addEventListener('click', () => {
    container.classList.add("right-panel-active");
});

signInButton.addEventListener('click', () => {
    container.classList.remove("right-panel-active");
});
</script>

</body>
</html>
