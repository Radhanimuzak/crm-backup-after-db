<?php

/* Mula session jika belum aktif */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/* Elak cache page lama */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");


/* Semak login */
if (!isset($_SESSION['user_id'])) {

    /* Ambil URL semasa */
    $redirect = urlencode($_SERVER['REQUEST_URI']);

    /* Hantar ke login */
    header(
        "Location: /kaiadmin-lite-1.2.0/auth/login.php?redirect=" . $redirect
    );

    exit();
}


/* Semak role page */
if (isset($required_role)) {

    /* Role user dari session */
    $role = $_SESSION['role'] ?? 0;


    /* Jika role tak sama */
    if ($role != $required_role) {

        /* Admin */
        if ($role == 1) {
            header("Location: /kaiadmin-lite-1.2.0/admin/dashboard.php");
            exit();
        }

        /* Manager */
        if ($role == 2) {
            header("Location: /kaiadmin-lite-1.2.0/manager/dashboard.php");
            exit();
        }

        /* Staff */
        if ($role == 3) {
            header("Location: /kaiadmin-lite-1.2.0/staff/dashboard.php");
            exit();
        }

        /* Jika role tak sah */
        header("Location: /kaiadmin-lite-1.2.0/auth/login.php");
        exit();
    }
}

/* Jika lepas sini:
   user sudah login
   role dibenarkan */
?>