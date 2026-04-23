<?php

/* Ambil role user */
$role = $_SESSION['role'] ?? 0;


/* ===============================
   Tentukan folder ikut role
=============================== */
if ($role == 1) {

    $base = "/kaiadmin-lite-1.2.0/admin/";

} elseif ($role == 2) {

    $base = "/kaiadmin-lite-1.2.0/manager/";

} else {

    $base = "/kaiadmin-lite-1.2.0/staff/";

}

?>

<style>

.logo-header{
    height:95px;
    display:flex;
    align-items:center;
    padding-left:20px;
}

.logo-header .logo img{
    height:48px;
    transform:scale(1.6);
    transform-origin:left center;
}

.sidebar{
    background:linear-gradient(180deg,#1e293b 0%,#0f172a 100%);
}

.sidebar .nav > .nav-item > a{
    border-radius:8px;
    margin:4px 8px;
}

.sidebar .nav > .nav-item.active > a{
    background:rgba(255,255,255,.08);
}

</style>


<div class="sidebar" data-background-color="dark">

    <!-- Logo -->
    <div class="sidebar-logo">

        <div class="logo-header" data-background-color="dark">

            <a
                href="<?= $base ?>dashboard.php"
                class="logo"
            >
                <img
                    src="/kaiadmin-lite-1.2.0/assets/img/logo_crm.png"
                    alt="Logo"
                >
            </a>

            <!-- Toggle -->
            <div class="nav-toggle">

                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>

            </div>

        </div>

    </div>


    <!-- Menu -->
    <div class="sidebar-wrapper scrollbar scrollbar-inner">

        <div class="sidebar-content">

            <ul class="nav nav-secondary">


                <!-- Dashboard -->
                <li class="nav-item">

                    <a href="<?= $base ?>dashboard.php">

                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>

                    </a>

                </li>


                <!-- User Management -->
                <?php if ($role == 1 || $role == 2): ?>

                <li class="nav-item">

                    <a
                        data-bs-toggle="collapse"
                        href="#userMenu"
                    >
                        <i class="fas fa-user"></i>
                        <p>User Management</p>
                        <span class="caret"></span>
                    </a>

                    <div
                        class="collapse"
                        id="userMenu"
                    >

                        <ul class="nav nav-collapse">

                            <li>
                                <a href="<?= $base ?>users.php">
                                    <span class="sub-item">
                                        User
                                    </span>
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <span class="sub-item">
                                        Division
                                    </span>
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <span class="sub-item">
                                        Unit
                                    </span>
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <span class="sub-item">
                                        Roles
                                    </span>
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <span class="sub-item">
                                        Role Permissions
                                    </span>
                                </a>
                            </li>

                        </ul>

                    </div>

                </li>

                <?php endif; ?>


                <!-- Sales -->
                <li class="nav-item">

                    <a
                        data-bs-toggle="collapse"
                        href="#salesMenu"
                    >
                        <i class="fas fa-chart-line"></i>
                        <p>Sales Management</p>
                        <span class="caret"></span>
                    </a>

                    <div
                        class="collapse"
                        id="salesMenu"
                    >

                        <ul class="nav nav-collapse">

                            <li>
                                <a href="<?= $base ?>product.php">
                                    <span class="sub-item">
                                        Product
                                    </span>
                                </a>
                            </li>

                            <li>
                                <a href="<?= $base ?>lead.php">
                                    <span class="sub-item">
                                        Lead
                                    </span>
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <span class="sub-item">
                                        Tasks
                                    </span>
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <span class="sub-item">
                                        Opportunity
                                    </span>
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <span class="sub-item">
                                        Quote
                                    </span>
                                </a>
                            </li>

                            <li>
                                <a href="#">
                                    <span class="sub-item">
                                        Customer
                                    </span>
                                </a>
                            </li>

                        </ul>

                    </div>

                </li>


                <!-- Support -->
                <li class="nav-item">

                    <a
                        data-bs-toggle="collapse"
                        href="#supportMenu"
                    >
                        <i class="fas fa-headset"></i>
                        <p>Customer Support</p>
                        <span class="caret"></span>
                    </a>

                    <div
                        class="collapse"
                        id="supportMenu"
                    >

                        <ul class="nav nav-collapse">

                            <li>
                                <a href="#">
                                    <span class="sub-item">
                                        Work Order
                                    </span>
                                </a>
                            </li>

                        </ul>

                    </div>

                </li>


                <!-- Audit -->
                <li class="nav-item">

                    <a
                        data-bs-toggle="collapse"
                        href="#auditMenu"
                    >
                        <i class="fas fa-search"></i>
                        <p>Audit Trail</p>
                        <span class="caret"></span>
                    </a>

                    <div
                        class="collapse"
                        id="auditMenu"
                    >

                        <ul class="nav nav-collapse">

                            <li>
                                <a href="#">
                                    <span class="sub-item">
                                        Audit Trail
                                    </span>
                                </a>
                            </li>

                        </ul>

                    </div>

                </li>


            </ul>

        </div>

    </div>

</div>