<?php
// Pastikan akses via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Akses halaman ini harus melalui form! <br><a href='index.html'>Kembali</a>");
}

// Validasi field wajib
$fields = ['nim', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'prodi'];
foreach ($fields as $field) {
    if (empty($_POST[$field])) {
        echo "<script>
                alert('Semua kolom wajib diisi!');
                window.location.href = 'index.html';
              </script>";
        exit;
    }
}

// Ambil dan sanitasi data
$nim = trim($_POST['nim']);
$nama = trim($_POST['nama']);
$jenis_kelamin = $_POST['jenis_kelamin'];
$tempat_lahir = trim($_POST['tempat_lahir']);
$tanggal_lahir = $_POST['tanggal_lahir'];
$prodi = trim($_POST['prodi']);

// Validasi jenis kelamin
if (!in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'])) {
    echo "<script>
            alert('Jenis kelamin tidak valid!');
            window.location.href = 'index.html';
          </script>";
    exit;
}

// Format tanggal lahir
$bulan = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $tanggal_lahir, $m)) {
    $tgl_formatted = intval($m[3]) . " " . $bulan[$m[2]] . " " . $m[1];
} else {
    $tgl_formatted = $tanggal_lahir;
}

// Tentukan avatar
$avatar = ($jenis_kelamin === 'Laki-laki') ? 'male.png' : 'female.png';
if (!file_exists($avatar)) $avatar = 'default.png';

// QR Code (file lokal)
$qr_code = 'qr.png';
if (!file_exists($qr_code)) $qr_code = 'default.png';

// Sanitasi output HTML
$nim = htmlspecialchars($nim);
$nama = htmlspecialchars($nama);
$prodi = htmlspecialchars($prodi);
$avatar = htmlspecialchars($avatar);
$qr_code = htmlspecialchars($qr_code);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kartu Tanda Mahasiswa - Universitas Perjuangan</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="ktm-wrapper">
    <div class="ktm-card" id="ktm-card">

      <header class="header-blue">
        <img src="logo.png" class="logo" alt="Logo">
        <div class="header-text">
          <h1>Kartu Tanda Mahasiswa</h1>
          <p>Universitas Perjuangan</p>
        </div>
      </header>

      <div class="content">
        <div class="photo-frame">
          <img src="<?= $avatar ?>" class="avatar" alt="Avatar" onerror="this.src='default.png'">
        </div>

        <div class="info">
          <p><strong>Nama:</strong> <?= $nama ?></p>
          <p><strong>NIM:</strong> <?= $nim ?></p>
          <p><strong>Fakultas:</strong> Teknik</p>
          <p><strong>Prodi:</strong> <?= $prodi ?></p>
          <p><strong>TTL:</strong> <?= $tempat_lahir ?>, <?= $tgl_formatted ?></p>
        </div>

        <div class="qr-code">
          <img src="<?= $qr_code ?>" class="qr-img" alt="QR Code">
        </div>
      </div>

      <footer class="footer-blue">
        © 2025 Universitas Perjuangan • Kartu Tanda Mahasiswa Resmi
      </footer>

    </div>

    <div class="ktm-actions">
      <button onclick="cetakKTM()" class="btn-print">🖨️ Cetak</button>
      <button onclick="downloadPDF()" class="btn-download">📥 Download PDF</button>
      <a href="index.html" class="btn-back">Kembali ke Form</a>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
function cetakKTM() {
  window.print();
}

function downloadPDF() {
  const element = document.getElementById('ktm-card');
  const actions = document.querySelector('.ktm-actions');
  actions.style.display = 'none';

  const opt = {
    margin: 8,
    filename: 'KTM_<?= preg_replace('/[^a-z0-9]/i', '_', $nim) ?>.pdf',
    image: { type: 'png', quality: 0.98 },
    html2canvas: { scale: 2, useCORS: true },
    jsPDF: { unit: 'mm', format: 'a5', orientation: 'portrait' }
  };

  html2pdf().set(opt).from(element).save().then(() => {
    actions.style.display = 'flex';
  });
}
</script>

</body>
</html>
