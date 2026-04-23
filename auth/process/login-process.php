<!-- semua code ni baru -->
<?php

session_start();

/* Sambung database */
require_once(__DIR__ . "/../../config/database.php");
/* Function manage data */
require_once(__DIR__ . "/../../config/manageData.php");


/* Ambil input form */
$redirect = $_POST['redirect'] ?? '';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';


/* Semak user ikut username */
$result = selectData($conn, "users", "*", ["user_name" => $username], "s");


/* Jika user jumpa */
if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();


    /* Semak password */
    if (password_verify($password, $user['user_password'])) {


        /* Semak status akaun */
        if ($user['user_status'] !== 'active') {

            $_SESSION['error'] = "your account is inactive.";
            header("Location: ../login.php");
            exit;
        }


        /* Simpan remember me */
        if (isset($_POST['remember'])) {

            $remember_password = base64_encode($password);

            updateData(
                $conn,
                "users",
                [
                    "remember_password" => $remember_password
                ],
                [
                    "user_id" => $user['user_id']
                ]
            );

        } else {

            updateData(
                $conn,
                "users",
                [
                    "remember_password" => null
                ],
                [
                    "user_id" => $user['user_id']
                ]
            );
        }


        /* Refresh session baru */
        session_regenerate_id(true);


        /* Simpan session user */
        $_SESSION['user_id']   = $user['user_id'];
        $_SESSION['user_name'] = $user['user_name'];
        $_SESSION['email']     = $user['user_email'];
        $_SESSION['role']      = $user['role_id'];


        /* Update login terakhir */
        updateData(
            $conn,
            "users",
            [
                "last_login" => date("Y-m-d H:i:s")
            ],
            [
                "user_id" => $user['user_id']
            ]
        );


        /* Redirect custom jika ada */
        if (!empty($redirect)) {
            header("Location: " . $redirect);
            exit;
        }

        /* Redirect ikut role */
        switch ($user['role_id']) {

            case 1:
                header("Location: /kaiadmin-lite-1.2.0/admin/dashboard.php");
                break;

            case 2:
                header("Location: /kaiadmin-lite-1.2.0/manager/dashboard.php");
                break;

            case 3:
                header("Location: /kaiadmin-lite-1.2.0/staff/dashboard.php");
                break;

            default:
                header("Location: ../login.php");
                break;
        }

        exit;

    } else {

        /* Password salah */
        $_SESSION['error'] = "Username or password is incorrect.";
        header("Location: ../login.php");
        exit;
    }

} else {

    /* User tiada */
    $_SESSION['error'] = "Username or password is incorrect.";
    header("Location: ../login.php");
    exit;
}