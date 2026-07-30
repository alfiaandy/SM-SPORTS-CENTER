<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] == "admin") {
    header("Location: ../admin/dashboard.php");
    exit;
}



// Ambil data lapangan yang aktif
$query = mysqli_query($conn, "
SELECT *
FROM lapangan
WHERE status='Aktif'
ORDER BY jenis, nama_lapangan
");
?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>SM Sport Center</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

body{
    background:#f5f7fb;
}

.navbar-brand{
    font-weight:bold;
}

.hero{
    background:#0d6efd;
    color:white;
    padding:60px 0;
}

.card{
    border:none;
    border-radius:15px;
    overflow:hidden;
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card img{
    height:220px;
    object-fit:cover;
}

.badge-status{
    font-size:14px;
}

footer{
    background:#0d6efd;
    color:white;
    padding:20px;
    margin-top:60px;
}

</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand d-flex align-items-center" href="index.php">

<img
src="../assets/img/logo.png"
alt="Logo"
width="45"
height="45"
class="me-2">

<span class="fw-bold">

SM Sport Center

</span>

</a>
<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link active" href="index.php">

Home

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="riwayat.php">

Riwayat

</a>

</li>

<li class="nav-item">

<a class="nav-link text-warning"
href="../logout.php">

Logout

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- Hero -->

<section class="hero">

<div class="container text-center">

<h1 class="fw-bold">

Reservasi Lapangan Olahraga

</h1>

<p>

Pilih lapangan favorit Anda dan lakukan reservasi secara online.

</p>

</div>

</section>

<div class="container mt-4">

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <h5 class="fw-bold mb-2">
                <i class="fa-solid fa-magnifying-glass"></i>
                Filter Cek Ketersediaan Lapangan
            </h5>

            <p class="text-muted mb-4">
                Pilih tanggal dan jam bermain terlebih dahulu untuk mengetahui lapangan yang masih tersedia.
            </p>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Tanggal Bermain
                    </label>

                    <input
                        type="date"
                        class="form-control"
                        id="filterTanggal">

                </div>

                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        Jam Mulai
                    </label>

                    <select
                        class="form-select"
                        id="filterMulai">

                        <option value="">Pilih</option>

                        <?php
                        for($i=8;$i<=21;$i++){
                            $jam=sprintf("%02d:00",$i);
                            echo "<option value='$jam'>$jam</option>";
                        }
                        ?>

                    </select>

                </div>

                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        Jam Selesai
                    </label>

                    <select
                        class="form-select"
                        id="filterSelesai">

                        <option value="">Pilih</option>

                        <?php
                        for($i=9;$i<=22;$i++){
                            $jam=sprintf("%02d:00",$i);
                            echo "<option value='$jam'>$jam</option>";
                        }
                        ?>

                    </select>

                </div>

                <div class="col-md-2 d-grid">

                    <label class="form-label invisible">
                        Tombol
                    </label>

                    <button
                        class="btn btn-primary"
                        id="btnCekLapangan">

                        <i class="fa fa-search"></i>

                        Cek

                    </button>

                </div>

            </div>

            <div class="alert alert-info mb-0">

                <i class="fa-solid fa-circle-info"></i>

                Setelah memilih tanggal dan jam bermain, sistem akan menampilkan lapangan yang tersedia maupun yang sudah dibooking.

            </div>

        </div>

    </div>

</div>

<!-- Lapangan -->

<div class="container mt-5" id="daftarLapangan">
<h3 class="mb-4">

Daftar Lapangan

</h3>

<div class="row">

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<div class="col-md-4 mb-4 cardLapangan"
id="lapangan<?= $row['id_lapangan']; ?>">

<div class="card shadow-sm">

<?php
if(!empty($row['gambar'])){
?>

<img src="../assets/img/lapangan/<?php echo $row['gambar'];?>">

<?php
}else{
?>

<img src="https://placehold.co/600x400?text=Lapangan">

<?php
}
?>

<div class="card-body">

<h5>

<?php echo $row['nama_lapangan']; ?>

</h5>

<p class="text-muted mb-1">

Jenis :
<b>

<?php echo $row['jenis']; ?>

</b>

</p>

<h4 class="text-primary">

Rp <?php echo number_format($row['harga']); ?>

<span style="font-size:15px;">

/Jam

</span>

</h4>

<p>

<?php echo $row['deskripsi']; ?>

</p>

<span
    id="status<?= $row['id_lapangan']; ?>"
    class="badge bg-secondary badgeKetersediaan"
    style="display:none;">
</span>
<br>

<div class="d-grid mt-3">

<a
id="btn<?= $row['id_lapangan']; ?>"

href="reservasi.php?id=<?= $row['id_lapangan']; ?>"

class="btn btn-primary">

    <i class="fa-solid fa-calendar-check"></i>

    Reservasi

</a>

</div>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<footer>

<div class="container text-center">

<b>SM Sport Center</b>

<br>

Sistem Reservasi Lapangan Futsal & Badminton

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if(isset($_SESSION['success'])){ ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

Swal.fire({

    icon:'success',

    title:'Reservasi Berhasil',

    html:`
        Reservasi berhasil dibuat.<br><br>
    `,

    confirmButtonColor:'#0d6efd'

});

</script>

<?php
unset($_SESSION['success']);
unset($_SESSION['kode_booking']);
?>

<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    console.log("JS Loaded");
    console.log("Button diklik");

document
.getElementById("btnCekLapangan")
.addEventListener("click",function(){

    let tanggal=document.getElementById("filterTanggal").value;

    let mulai=document.getElementById("filterMulai").value;

    let selesai=document.getElementById("filterSelesai").value;

    if(
        tanggal=="" ||
        mulai=="" ||
        selesai==""
    ){

        Swal.fire({

            icon:"warning",

            title:"Lengkapi Data",

            text:"Silakan pilih tanggal dan jam terlebih dahulu."

        });

        return;

    }

    fetch(

        "ajax/filter_lapangan.php",

        {

            method:"POST",

            headers:{
                "Content-Type":"application/x-www-form-urlencoded"
            },

            body:

            "tanggal="+tanggal+

            "&jam_mulai="+mulai+

            "&jam_selesai="+selesai

        }

    )

    .then(res=>res.json())

    .then(data=>{

        data.forEach(function(item){

            let badge=document.getElementById("status"+item.id);

            if(item.status=="available"){

    badge.style.display="inline-block";

    badge.className="badge bg-success badgeKetersediaan";

    badge.innerHTML="🟢 Tersedia";

}else{

    badge.style.display="inline-block";

    badge.className="badge bg-danger badgeKetersediaan";

    badge.innerHTML="🔴 Tidak Tersedia";

}

        });

document
.getElementById("daftarLapangan")
.scrollIntoView({

    behavior: "smooth",

    block: "start"

});

    });

});

</script>

</body>
</html>