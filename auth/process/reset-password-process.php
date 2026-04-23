<?php

/* Mula session */
session_start();

/* Sambung database */
require "../../config/database.php";

/* Function database */
require "../../config/manageData.php";


/* Ambil data borang */
$token    = trim($_POST['token'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';


/* Semak password sama */
if ($password !== $confirm) {

    $_SESSION['reset_error'] = "Passwords do not match.";
    header("Location: ../login.php");
    exit();
}


/* Hash password baru */
$hash = password_hash($password, PASSWORD_DEFAULT);


/* Semak token masih sah */
$result = selectData(
    $conn,
    "users",
    "*",
    [
        "verify_token"           => $token,
        "token_expired_at >"     => date("Y-m-d H:i:s")
    ],
    "ss"
);


/* Jika token salah / tamat */
if ($result->num_rows === 0) {

    $_SESSION['reset_error'] = "The reset token is invalid or has expired.";
    header("Location: ../login.php");
    exit();
}


/* Update password baru */
updateData(
    $conn,
    "users",
    [
        "user_password"    => $hash,
        "verify_token"     => null,
        "token_expired_at" => null,
        "updated_at"       => date("Y-m-d H:i:s")
    ],
    [
        "verify_token" => $token
    ]
);


/* Message berjaya */
$_SESSION['reset_success'] = true;


/* Pergi login */
header("Location: ../login.php");
exit();

?>