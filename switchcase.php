<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Jadwal Pakaian</title>
  <link href="bootstrap-5.3.7-dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e3f2fd, #fce4ec);
      font-family: "Segoe UI", sans-serif;
    }
    .shake {
      animation: shake 1s infinite alternate;
    }
    @keyframes shake {
      0% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      50% { transform: translateX(5px); }
      75% { transform: translateX(-5px); }
      100% { transform: translateX(0); }
    }
    .clickable-row {
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .clickable-row:hover {
      background-color: #f8f9fa !important;
      transform: scale(1.02);
    }
    .foto-baju {
      width: 200px;
      height: 250px;
      object-fit: cover;
      border-radius: 10px;
      animation: bounce 2s infinite;
    }
    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
      40% { transform: translateY(-10px); }
      60% { transform: translateY(-5px); }
    }
  </style>
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="text-center mb-3 text-primary">📅 Jadwal Pakaian Sekolah</h2>
  <p class="text-center fs-5">
    <?php echo date('l, d-m-Y  h:i:s a'); ?>
  </p>
  <p class="text-center fs-5">
    Hari ini: <span id="hariIni" class="fw-bold text-success"></span> - 
    <span id="jamSekarang" class="fw-bold text-danger"></span>
  </p>
  
  <div class="card shadow-lg">
    <div class="card-body">
      <table class="table table-striped table-bordered text-center shake">
        <thead class="table-dark">
          <tr>
            <th>Hari</th>
            <th>Pakaian</th>
          </tr>
        </thead>
        <tbody>
          <tr class='clickable-row' data-hari='Senin'><td>Senin</td><td>👔 Baju OSIS</td></tr>
          <tr class='clickable-row' data-hari='Selasa'><td>Selasa</td><td>🧑💻 Baju Jurusan</td></tr>
          <tr class='clickable-row' data-hari='Rabu'><td>Rabu</td><td>🌀 Baju Batik</td></tr>
          <tr class='clickable-row' data-hari='Kamis'><td>Kamis</td><td>🎽 Baju Pramuka atau Olahraga</td></tr>
          <tr class='clickable-row' data-hari='Jumat'><td>Jumat</td><td>🕌 Baju Kurung</td></tr>
        </tbody>
      </table>
    </div>
  </div>
  
  <div class="text-center mt-4" id="fotoContainer" style="display: none;">
    <h4 id="judulFoto" class="text-primary mb-3"></h4>
    <img id="fotoBaju" class="foto-baju shadow" src="" alt="Foto Baju">
  </div>
</div>

<script src="bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>

<script>
const namaHari = ["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"];

function updateJam() {
  const now = new Date();
  const jam = now.toLocaleTimeString("id-ID");
  const hari = namaHari[now.getDay()];
  document.getElementById("hariIni").innerText = hari;
  document.getElementById("jamSekarang").innerText = jam;
}
setInterval(updateJam, 1000);
updateJam();

const fotoBaju = {
  osis: 'images/osis.jpg',
  jurusan: 'images/jurusan.jpg',
  batik: 'images/batik.jpg',
  pramuka: 'images/pramukadanolgar.jpg',
  kurung: 'images/kurung.jpg'
};

const judulBaju = {
  osis: 'Baju OSIS - Senin',
  jurusan: 'Baju Jurusan - Selasa',
  batik: 'Baju Batik - Rabu',
  pramuka: 'Baju Pramuka/Olahraga - Kamis',
  kurung: 'Baju Kurung - Jumat'
};

function showFoto(jenis) {
  const container = document.getElementById('fotoContainer');
  const foto = document.getElementById('fotoBaju');
  const judul = document.getElementById('judulFoto');
  
  foto.src = fotoBaju[jenis];
  judul.textContent = judulBaju[jenis];
  container.style.display = 'block';
  
  container.scrollIntoView({ behavior: 'smooth' });
}

document.querySelectorAll('tbody tr').forEach(row => {
  row.addEventListener('click', function() {
    const hari = this.getAttribute('data-hari');
    if (hari === 'Senin') showFoto('osis');
    else if (hari === 'Selasa') showFoto('jurusan');
    else if (hari === 'Rabu') showFoto('batik');
    else if (hari === 'Kamis') showFoto('pramuka');
    else if (hari === 'Jumat') showFoto('kurung');
  });
});
</script>

</body>
</html>
