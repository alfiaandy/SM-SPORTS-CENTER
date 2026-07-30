<?php

if (isset($_SESSION['success'])) {
?>

<script>
document.addEventListener("DOMContentLoaded", function () {

    Swal.fire({
        icon: "success",
        title: "Berhasil",
        text: "<?= $_SESSION['success']; ?>",
        confirmButtonColor: "#0d6efd"
    });

});
</script>

<?php
unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
?>

<script>
document.addEventListener("DOMContentLoaded", function () {

    Swal.fire({
        icon: "error",
        title: "Gagal",
        text: "<?= $_SESSION['error']; ?>",
        confirmButtonColor: "#dc3545"
    });

});
</script>

<?php
unset($_SESSION['error']);
}
?>