<style>
  /* Animasi teks slide dari bawah */
  .fade-in-up {
    animation: fadeInUp 1s ease forwards;
    opacity: 0;
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .profile-text {
    font-size: 18px;
    margin-bottom: 8px;
  }

  .highlight {
    font-weight: bold;
    color: #00796B;
  }

  .social-icons i {
    font-size: 24px;
    margin: 0 10px;
    color: #00796B;
    transition: transform 0.3s ease;
  }

  .social-icons i:hover {
    transform: scale(1.2);
    color: #004d40;
  }

  .project-links a {
    display: inline-block;
    margin-top: 10px;
    padding: 6px 12px;
    background-color: #009688;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    transition: background-color 0.3s;
  }

  .project-links a:hover {
    background-color: #00796B;
  }

  .logo-img {
    width: 300px;
    max-width: 80%;
  }
</style>

<div class="container">
  <div class="row">
    <div class="col-xs-12">
      <div class="panel panel-success">
        <div class="panel-heading">
          <h3 class="panel-title"><span class="fa fa-user-plus"></span> About</h3>
        </div>
        <div class="panel-body text-center">

          <!-- Logo -->
          <img src="img/logo.jpg" class="logo-img img-responsive center-block" alt="Logo">

          <!-- Judul -->
          <h3 class="fade-in-up" style="margin-top: 20px;"><strong>SISTEM INFORMASI PERPUSTAKAAN<br>SMK N 2 KRA</strong></h3>

          <!-- Informasi Profil -->
          <div class="fade-in-up" style="margin-top: 30px;">
             <p class="profile-text">Di Rancang Oleh</p>
            <p class="profile-text">Nama: <span class="highlight">Naufal Fatah Herdiantoro</span></p>
            <p class="profile-text">NIS: <span class="highlight">9050</span></p>
            <p class="profile-text">Kelas: <span class="highlight">XI RPLB</span></p>
            <p class="profile-text">SMK NEGERI 2 KARANGANYAR</p>
          </div>

          <!-- Ikon Sosial Media -->
          <div class="social-icons fade-in-up" style="margin-top: 20px;">
            <a href="https://github.com/NaufalFatahHerdiantoro" target="_blank" title="GitHub"><i class="fa fa-github"></i></a>
            <a href="https://www.linkedin.com/in/naufal-fatah-herdiantoro-489921200" target="_blank" title="LinkedIn"><i class="fa fa-linkedin"></i></a>
            <a href="https://instagram.com/nopal_sensei530" target="_blank" title="Instagram"><i class="fa fa-instagram"></i></a>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
