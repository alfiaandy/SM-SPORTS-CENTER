document.addEventListener("DOMContentLoaded", function () {
  const btnCek = document.getElementById("cekSemua");

  if (!btnCek) return;

  btnCek.addEventListener("click", function () {
    const tanggal = document.getElementById("tanggal").value;
    const jamMulai = document.getElementById("jam_mulai").value;
    const jamSelesai = document.getElementById("jam_selesai").value;

    if (tanggal === "" || jamMulai === "" || jamSelesai === "") {
      Swal.fire({
        icon: "warning",

        title: "Lengkapi Data",

        text: "Silakan pilih tanggal dan jam terlebih dahulu.",
      });

      return;
    }

    // Validasi jam realtime
    let sekarang = new Date();

    let tahun = sekarang.getFullYear();
    let bulan = String(sekarang.getMonth() + 1).padStart(2, "0");
    let hari = String(sekarang.getDate()).padStart(2, "0");

    let tanggalHariIni = `${tahun}-${bulan}-${hari}`;

    let jamSekarang = sekarang.getHours();
    let menitSekarang = sekarang.getMinutes();

    // Konversi jam mulai ke angka
    let jamBooking = parseInt(jamMulai.split(":")[0]);

    // Jika tanggal yang dipilih adalah hari ini
    if (tanggal === tanggalHariIni) {
      // Jika jam booking sudah lewat atau sedang berjalan
      if (jamBooking <= jamSekarang) {
        Swal.fire({
          icon: "warning",
          title: "Jam Tidak Valid",
          text: "Jam yang dipilih sudah lewat. Silakan pilih jam berikutnya.",
        });

        return;
      }
    }

    fetch("ajax/status_lapangan.php", {
      method: "POST",

      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },

      body:
        "tanggal=" +
        tanggal +
        "&jam_mulai=" +
        jamMulai +
        "&jam_selesai=" +
        jamSelesai,
    })
      .then((res) => res.json())

      .then((data) => {
        data.forEach(function (item) {
          let badge = document.getElementById("booking" + item.id);

          let tombol = document.getElementById("btn" + item.id);

          if (!badge || !tombol) return;

          if (item.status === "available") {
            badge.className = "badge bg-success mt-2";

            badge.innerHTML = "🟢 Tersedia";

            tombol.classList.remove("disabled");

            tombol.style.pointerEvents = "auto";

            tombol.style.opacity = "1";
          } else {
            badge.className = "badge bg-danger mt-2";

            badge.innerHTML = "🔴 Sudah Dibooking";

            tombol.classList.add("disabled");

            tombol.style.pointerEvents = "none";

            tombol.style.opacity = "0.6";
          }
        });
      });
  });
});
