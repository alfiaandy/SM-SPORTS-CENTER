<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">

<div class="container">

<a class="navbar-brand fw-bold" href="index.php">

<i class="fas fa-futbol"></i>

SM Sport Center

</a>

<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link active" href="index.php">

Home

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="reservasi.php">

Reservasi

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="riwayat.php">

Riwayat

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="profil.php">

Profil

</a>

</li>

<li class="nav-item">

<a class="nav-link text-warning" href="../logout.php">

Logout

</a>

</li>

</ul>

</div>

</div>

</nav>