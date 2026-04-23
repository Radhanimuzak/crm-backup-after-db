<?php

/* Mula session */
session_start();

/* Sambung database */
require "../../config/database.php";

/* Function database */
require "../../config/manageData.php";

/* Function email */
require "../../config/mail.php";


/* Ambil data form */
$user_id = (int)($_POST['user_id'] ?? 0);
$role_id = (int)($_POST['role_id'] ?? 0);


/* Generate token baru */
$token = bin2hex(random_bytes(32));


/* Update role user */
updateData(
    $conn,
    "users",
    [
        "role_id"      => $role_id,
        "verify_token" => $token,
        "updated_at"   => date("Y-m-d H:i:s")
    ],
    [
        "user_id" => $user_id
    ]
);


/* Ambil email + role user */
$result = selectDataWithJoin(
    $conn,
    "users",
    "users.user_email, roles.role_name",
    [
        "LEFT JOIN roles USING (role_id)"
    ],
    [
        "users.user_id" => $user_id
    ],
    "i"
);

/* Ambil data user */
$user = $result->fetch_assoc();

$email     = $user['user_email'] ?? '';
$role_name = $user['role_name'] ?? '';


/* Link set password */
$link = "http://localhost/kaiadmin-lite-1.2.0/auth/set-password.php?token=" . $token;


/* Ambil template email */
$template = file_get_contents("../../email_templates/user_role_assigned.html");


/* Tukar data dalam template */
$template = str_replace("{{create_password_link}}", $link, $template);
$template = str_replace("{{role}}", $role_name, $template);


/* Hantar email */
sendMail(
    $email,
    "Your CRM Account Has Been Activated",
    $template
);


/* Kembali dashboard */
header("Location: ../dashboard.php");
exit();

?>