    </div>

    <div class="footer text-center py-3">
        © <?= date('Y'); ?> SM Sport Center
    </div>

</div>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Alert Global -->
<?php include "alert.php"; ?>

</body>
</html>

<?php if(isset($_SESSION['success'])){ ?>

<script>

Swal.fire({

icon:"success",

title:"Berhasil",

text:"<?= $_SESSION['success']; ?>"

});

</script>

<?php

unset($_SESSION['success']);

}

?>

<?php if(isset($_SESSION['error'])){ ?>

<script>

Swal.fire({

icon:"error",

title:"Oops...",

text:"<?= $_SESSION['error']; ?>"

});

</script>

<?php

unset($_SESSION['error']);

}

?>