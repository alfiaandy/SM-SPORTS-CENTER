<?php
$current = $_SERVER['PHP_SELF'];
?>

<div class="sidebar">

    <div class="logo">

        <i class="fa-solid fa-futbol"></i><br>

        SM Sport Center

    </div>

    <div class="menu">

        <a href="<?= BASE_URL ?>admin/dashboard.php"
        class="<?= strpos($current,'dashboard.php') ? 'active' : '' ?>">

            <i class="fa-solid fa-house"></i>

            Dashboard

        </a>

        <a href="<?= BASE_URL ?>admin/lapangan/index.php"
        class="<?= strpos($current,'lapangan') ? 'active' : '' ?>">

            <i class="fa-solid fa-futbol"></i>

            Data Lapangan

        </a>

        <a href="<?= BASE_URL ?>admin/reservasi/index.php"
        class="<?= strpos($current,'reservasi') ? 'active' : '' ?>">

            <i class="fa-solid fa-calendar-check"></i>

            Reservasi

        </a>

        <a href="<?= BASE_URL ?>admin/laporan/index.php"
        class="<?= strpos($current,'laporan') ? 'active' : '' ?>">

            <i class="fa-solid fa-file-lines"></i>

            Laporan

        </a>

        <a href="<?= BASE_URL ?>logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>

    </div>

</div>