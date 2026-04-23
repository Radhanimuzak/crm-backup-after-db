<?php
session_start(); // mula session

require "../config/auth-check.php";   // semak login
require "../config/database.php";     // sambung database
require "../config/manageData.php";   // function manageData

/* ================= USER ================= */
$user_id = $_SESSION['user_id'] ?? 0;

/* ================= AMBIL DATA PROFILE ================= */
$query = selectDataWithJoin(
    $conn,
    "users u",
    "
        u.*,
        r.role_name,
        d.division_name,
        un.unit_name
    ",
    [
        "LEFT JOIN roles r ON u.role_id = r.role_id",
        "LEFT JOIN divisions d ON u.division_id = d.division_id",
        "LEFT JOIN units un ON u.unit_id = un.unit_id"
    ],
    [
        "u.user_id" => $user_id
    ],
    "i"
);

$profile = $query->fetch_assoc();

/* jika user tak jumpa */
if (!$profile) {
    die("User tidak dijumpai");
}

/* ================= UPDATE PROFILE ================= */
if (isset($_POST['update_profile'])) {

    $fullname = trim($_POST['user_fullname'] ?? '');
    $phone    = trim($_POST['user_mobile_no'] ?? '');
    $username = trim($_POST['user_name'] ?? '');

    /* update data */
    updateData(
        $conn,
        "users",
        [
            "user_fullname"  => $fullname,
            "user_name"      => $username,
            "user_mobile_no" => $phone,
            "updated_at"     => date("Y-m-d H:i:s")
        ],
        [
            "user_id" => $user_id
        ]
    );

    /* ================= UPLOAD GAMBAR ================= */
    if (!empty($_FILES['user_image']['name'])) {

        $folder = __DIR__ . "/../assets/img/profile/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $tmp        = $_FILES['user_image']['tmp_name'];
        $image_info = getimagesize($tmp);

        if ($image_info === false) {
            echo "<script>alert('File bukan gambar');window.location='my-profile.php';</script>";
            exit();
        }

        $mime = $image_info['mime'];

        if ($mime == "image/jpeg") {
            $image = imagecreatefromjpeg($tmp);
        } elseif ($mime == "image/png") {
            $image = imagecreatefrompng($tmp);
        } else {
            echo "<script>alert('Format hanya JPG / PNG');window.location='my-profile.php';</script>";
            exit();
        }

        $image_name = $user_id . ".jpg";

        if (!imagejpeg($image, $folder . $image_name, 90)) {
            echo "<script>alert('Gagal upload gambar');window.location='my-profile.php';</script>";
            exit();
        }
    }

    echo "<script>alert('Profile berjaya dikemaskini');window.location='my-profile.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<title>My Profile</title>

<?php include("../includes/header.php"); ?>

<style>

.profile-container{
    max-width:900px;
    margin:0 auto;
}

.profile-card{
    background:#fff;
    border-radius:12px;
    padding:30px;
    box-shadow:0 4px 12px rgba(0,0,0,.05);
}

.profile-header{
    display:flex;
    align-items:center;
    gap:20px;
    margin-bottom:30px;
}

.profile-avatar{
    width:80px;
    height:80px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #e5e7eb;
}

.profile-name{
    font-size:20px;
    font-weight:600;
}

.profile-role{
    display:inline-block;
    margin-top:5px;
    background:#e7f1ff;
    color:#0d6efd;
    padding:4px 12px;
    border-radius:20px;
    font-size:12px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.section-title{
    font-weight:600;
    margin:25px 0 10px;
}

.form-actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:25px;
}

.btn-kai-dark{
    background:#2a2f5b;
    border:none;
    color:#fff;
    height:48px;
    font-weight:500;
}

</style>

</head>

<body>

<div class="wrapper">

    <?php include "../includes/sidebar.php"; ?>

    <div class="main-panel">

        <?php include "../includes/topbar.php"; ?>

        <div class="container">
            <div class="page-inner">

                <div class="page-header">
                    <h3 class="fw-bold mb-3">My Profile</h3>
                </div>

                <div class="row justify-content-center">
                    <div class="col-md-10 col-lg-8">

                        <div class="profile-container">
                            <div class="profile-card">

                                <!-- header profile -->
                                <div class="profile-header">

                                    <img
                                        id="previewImage"
                                        src="/kaiadmin-lite-1.2.0/assets/img/profile/<?= $user_id ?>.jpg?v=<?= time(); ?>"
                                        onerror="this.src='/kaiadmin-lite-1.2.0/assets/img/profile/default.png';"
                                        class="profile-avatar"
                                    >

                                    <div>
                                        <div class="profile-name">
                                            <?= htmlspecialchars($profile['user_fullname']); ?>
                                        </div>

                                        <div class="profile-role">
                                            <?= htmlspecialchars($profile['role_name'] ?? 'Tiada Role'); ?>
                                        </div>
                                    </div>

                                </div>

                                <!-- form update -->
                                <form method="POST" enctype="multipart/form-data">

                                    <div class="section-title">
                                        Personal Information
                                    </div>

                                    <div class="form-grid">

                                        <div>
                                            <label>Full Name</label>
                                            <input
                                                type="text"
                                                name="user_fullname"
                                                class="form-control"
                                                value="<?= htmlspecialchars($profile['user_fullname']); ?>"
                                            >
                                        </div>

                                        <div>
                                            <label>Phone</label>
                                            <input
                                                type="text"
                                                name="user_mobile_no"
                                                class="form-control"
                                                value="<?= htmlspecialchars($profile['user_mobile_no']); ?>"
                                            >
                                        </div>

                                        <div>
                                            <label>Username</label>
                                            <input
                                                type="text"
                                                name="user_name"
                                                class="form-control"
                                                value="<?= htmlspecialchars($profile['user_name']); ?>"
                                            >
                                        </div>

                                    </div>

                                    <div class="section-title">
                                        Profile Picture
                                    </div>

                                    <input
                                        type="file"
                                        name="user_image"
                                        class="form-control mb-3"
                                        accept="image/jpeg,image/png"
                                        onchange="previewFile(this)"
                                    >

                                    <div class="form-actions">

                                        <button
                                            type="button"
                                            class="btn btn-light"
                                            onclick="window.location.reload()"
                                        >
                                            Cancel
                                        </button>

                                        <button
                                            type="submit"
                                            name="update_profile"
                                            class="btn btn-kai-dark"
                                        >
                                            Save Changes
                                        </button>

                                    </div>

                                </form>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

</div>

<script src="../assets/js/core/jquery-3.7.1.min.js"></script>
<script src="../assets/js/core/popper.min.js"></script>
<script src="../assets/js/core/bootstrap.min.js"></script>
<script src="../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<script src="../assets/js/kaiadmin.min.js"></script>

<script>

/* preview gambar */
function previewFile(input){

    let file = input.files[0];

    if(file){

        let reader = new FileReader();

        reader.onload = function(e){
            document.getElementById("previewImage").src = e.target.result;
        }

        reader.readAsDataURL(file);
    }
}

</script>

</body>
</html>