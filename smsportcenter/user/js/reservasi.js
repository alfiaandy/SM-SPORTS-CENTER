/* ===================================================
   RESERVASI.JS
   SM SPORT CENTER
=================================================== */

document.addEventListener("DOMContentLoaded", function () {
  // ==========================================
  // ELEMENT
  // ==========================================

  const tanggal = document.getElementById("tanggal");

  const jamMulai = document.getElementById("jam_mulai");

  const jamSelesai = document.getElementById("jam_selesai");

  const hargaPerJam = document.getElementById("harga_per_jam");

  const totalText = document.getElementById("totalText");

  const totalBayar = document.getElementById("total_bayar");

  const durasi = document.getElementById("durasi");

  const btnBooking = document.getElementById("btnBooking");

  const statusJadwal = document.getElementById("statusJadwal");

  const btnCek = document.getElementById("cekJadwal");

  const idLapangan = document.getElementById("id_lapangan");

  /*
|--------------------------------------------------------------------------
| VALIDASI JAM SUDAH LEWAT
|--------------------------------------------------------------------------
*/

  const sekarang = new Date();

  const tahun = sekarang.getFullYear();
  const bulan = String(sekarang.getMonth() + 1).padStart(2, "0");
  const hari = String(sekarang.getDate()).padStart(2, "0");

  const tanggalHariIni = `${tahun}-${bulan}-${hari}`;

  if (tanggal === tanggalHariIni) {
    const jamSekarang = sekarang.getHours();
    const menitSekarang = sekarang.getMinutes();

    const jamBooking = parseInt(jamMulai.split(":")[0]);

    if (jamBooking <= jamSekarang) {
      Swal.fire({
        icon: "warning",
        title: "Jam Sudah Terlewat",
        text: "Silakan pilih jam yang masih tersedia.",
      });

      return;
    }
  }

  // ==========================================
  // RESET STATUS
  // ==========================================

  function resetBooking() {
    btnBooking.disabled = true;

    statusJadwal.className = "alert alert-secondary";

    statusJadwal.innerHTML = `
            <i class="fa-solid fa-circle-info"></i>
            Silakan cek ketersediaan jadwal.
        `;
  }

  // ==========================================
  // HITUNG TOTAL
  // ==========================================

  function hitungTotal() {
    if (jamMulai.value === "" || jamSelesai.value === "") {
      durasi.value = "-";

      totalText.innerHTML = "Rp 0";

      totalBayar.value = "";

      const btnBooking = document.getElementById("btnBooking");

      if (btnBooking) {
        btnBooking.disabled = true;
      }

      return;
    }

    const mulai = parseInt(jamMulai.value.split(":")[0]);

    const selesai = parseInt(jamSelesai.value.split(":")[0]);

    if (selesai <= mulai) {
      durasi.value = "-";

      totalText.innerHTML = "Rp 0";

      totalBayar.value = "";

      return;
    }

    const lama = selesai - mulai;

    const total = lama * parseInt(hargaPerJam.value);

    durasi.value = lama + " Jam";

    totalText.innerHTML = "Rp " + total.toLocaleString("id-ID");

    totalBayar.value = total;
  }

  // ==========================================
  // EVENT
  // ==========================================

  jamMulai.addEventListener("change", function () {
    hitungTotal();

    resetBooking();
  });

  jamSelesai.addEventListener("change", function () {
    hitungTotal();

    resetBooking();
  });

  tanggal.addEventListener("change", function () {
    resetBooking();
  });

  // ==========================================
  // CEK JADWAL
  // ==========================================

  btnCek.addEventListener("click", function () {
    if (
      tanggal.value === "" ||
      jamMulai.value === "" ||
      jamSelesai.value === ""
    ) {
      Swal.fire({
        icon: "warning",

        title: "Lengkapi Data",

        text: "Silakan isi tanggal dan jam bermain.",
      });

      return;
    }

    // Validasi jam realtime

    const sekarang = new Date();

    const tahun = sekarang.getFullYear();
    const bulan = String(sekarang.getMonth() + 1).padStart(2, "0");
    const hari = String(sekarang.getDate()).padStart(2, "0");

    const tanggalHariIni = `${tahun}-${bulan}-${hari}`;

    const jamSekarang = sekarang.getHours();
    const menitSekarang = sekarang.getMinutes();

    const jamBooking = parseInt(jamMulai.split(":")[0]);

    if (tanggal === tanggalHariIni && jamBooking <= jamSekarang) {
      Swal.fire({
        icon: "warning",
        title: "Jam Tidak Valid",
        text: "Tidak dapat melakukan booking pada jam yang sudah lewat.",
      });

      return;
    }

    fetch(
      "ajax/cek_jadwal.php",

      {
        method: "POST",

        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },

        body:
          "id_lapangan=" +
          idLapangan.value +
          "&tanggal=" +
          tanggal.value +
          "&jam_mulai=" +
          jamMulai.value +
          "&jam_selesai=" +
          jamSelesai.value,
      },
    )
      .then((res) => res.json())

      .then((data) => {
        if (data.status === "available") {
          statusJadwal.className = "alert alert-success";

          statusJadwal.innerHTML = `

                <i class="fa-solid fa-circle-check"></i>

                ${data.message}

                `;

          btnBooking.disabled = false;
        } else {
          statusJadwal.className = "alert alert-danger";

          statusJadwal.innerHTML = `

                <i class="fa-solid fa-circle-xmark"></i>

                ${data.message}

                `;

          btnBooking.disabled = true;
        }

        updateStatusLapangan();
      });
  });

  function updateStatusLapangan() {
    fetch("ajax/status_lapangan.php", {
      method: "POST",

      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },

      body:
        "tanggal=" +
        tanggal.value +
        "&jam_mulai=" +
        jamMulai.value +
        "&jam_selesai=" +
        jamSelesai.value,
    })
      .then((res) => res.json())

      .then((data) => {
        data.forEach(function (item) {
          const badge = document.getElementById("status-booking-" + item.id);

          if (!badge) return;

          if (item.status == "available") {
            badge.className = "badge bg-success mt-2 status-booking";

            badge.innerHTML = "🟢 Tersedia";
          } else {
            badge.className = "badge bg-danger mt-2 status-booking";

            badge.innerHTML = "🔴 Sudah Dibooking";
          }
        });
      });
  }
});
