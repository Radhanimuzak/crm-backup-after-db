<!-- code ni baru -->
<?php

session_start();

/* Sambung database */
require "../../config/database.php";

/* Function database */
require "../../config/manageData.php"; //tambahkan in

/* Function email */
require "../../config/mail.php";


/* Ambil email dari form */
$email = trim($_POST['email'] ?? '');


/* Semak email wujud atau tidak */
$result = selectData(
    $conn,
    "users",
    "*",
    ["user_email" => $email],
    "s"
);


/* Jika email tiada */
if ($result->num_rows === 0) {

    $_SESSION['forgot_error'] = "Email cannot be found.";
    header("Location: ../login.php");
    exit();
}


/* Ambil data user */
$user = $result->fetch_assoc();


/* Generate token reset */
$token = bin2hex(random_bytes(32));

/* Tempoh tamat token 15 minit */
$expire = date("Y-m-d H:i:s", strtotime("+15 minutes"));


/* Simpan token ke database */
updateData(
    $conn,
    "users",
    [
        "verify_token"     => $token,
        "token_expired_at" => $expire
    ],
    [
        "user_email" => $email
    ]
);


/* Link reset password */
$link = "http://localhost/kaiadmin-lite-1.2.0/auth/reset-password.php?token=" . $token;


/* Ambil template email */
$template = file_get_contents("../../email_templates/reset_password.html");


/* Tukar link dalam template */
$template = str_replace("{{reset_link}}", $link, $template);


/* Hantar email */
sendMail(
    $email,
    "Reset Password",
    $template
);


/* Message berjaya */
$_SESSION['forgot_success'] = true;


/* Kembali login */
header("Location: ../login.php");
exit();
?>