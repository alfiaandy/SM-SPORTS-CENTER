<?php

session_start();

// kosongkan semua session
$_SESSION = [];

// hapus session
session_unset();
session_destroy();

// redirect
header("Location: login.php");
exit;