<!-- Tambahkan di <head> -->
<style>
  /* Perbesar dan percantik logo */
  .logo-kecil {
    width: 200px;
    height: auto;
    animation: swing 1.5s ease;
    transition: transform 0.3s;
  }

  .logo-kecil:hover {
    transform: scale(1.05);
  }

  /* Animasikan elemen masuk */
  @keyframes swing {
    20% { transform: rotate3d(0, 0, 1, 10deg); }
    40% { transform: rotate3d(0, 0, 1, -8deg); }
    60% { transform: rotate3d(0, 0, 1, 4deg); }
    80% { transform: rotate3d(0, 0, 1, -2deg); }
    100% { transform: rotate3d(0, 0, 1, 0deg); }
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .fade-in {
    animation: fadeIn 1.2s ease-in;
  }

  /* Teks besar dan jelas */
  .label-title {
    font-size: 28px;
    font-weight: bold;
    color: #222;
    margin-top: 10px;
  }

  .panel-title {
    font-size: 24px;
    font-weight: bold;
  }

  .panel-body p {
    font-size: 18px;
    line-height: 1.8;
    color: #333;
  }

  /* Tambahkan padding untuk kenyamanan visual */
  .panel-body {
    padding: 30px;
  }

  /* Highlight alert nama user */
  .alert-info {
    font-size: 18px;
  }
</style>

<!-- Tambahkan di <body> -->
<div class="container">
  <div class="row">
    <div class="col-xs-12">
      <div class="alert alert-info text-center">
        Selamat datang kembali <strong><?=$_SESSION['nama']?></strong>
      </div>
    </div>
  </div>
  <div class="row fade-in">
    <div class="col-sm-12 col-xs-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <h3 class="panel-title text-center">Halaman Administrator Sistem Informasi Perpustakaan SMK N 2 KRA</h3>
        </div>
        <div class="panel-body text-center">
          <img src="img/logo.jpg" class="logo-kecil" alt="Logo SMK">
          <p class="label-title">PERPUSTAKAAN SMK N 2 KRA</p>
          <p>
            Selamat datang di halaman administrator Sistem Informasi Perpustakaan SMK N 2 KRA.<br><br>
            ✅ Kelola data buku dan peminjaman melalui menu <strong>Master Data</strong>.<br>
            ✅ Akses laporan lengkap di menu <strong>Reports</strong>.<br>
            ✅ Atur informasi login melalui menu <strong>User</strong>.<br><br>
            Semua fitur dirancang untuk memudahkan pengelolaan perpustakaan secara efisien dan modern.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
