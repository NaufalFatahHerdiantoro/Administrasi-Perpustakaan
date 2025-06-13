<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak Perpustakaan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 30px;
        }

        .kontak-box {
            max-width: 800px;
            margin: auto;
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            animation: fadeIn 1.2s ease-in-out;
        }

        .kontak-box h2 {
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .kontak-box p {
            color: #555;
            margin: 6px 0;
            line-height: 1.6;
        }

        .kontak-icon {
            margin-right: 10px;
            color: #16a085;
        }

        .separator {
            height: 1px;
            background-color: #ddd;
            margin: 25px 0;
        }

        .sosmed-icons a {
            margin: 0 10px;
            color: #16a085;
            font-size: 22px;
            transition: transform 0.3s, color 0.3s;
        }

        .sosmed-icons a:hover {
            color: #1abc9c;
            transform: scale(1.2);
        }

        .quote {
            font-style: italic;
            color: #777;
            margin: 15px 0;
        }

        .map-container iframe {
            width: 100%;
            height: 250px;
            border: none;
            border-radius: 12px;
            margin-top: 15px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-title {
            font-weight: bold;
            color: #34495e;
            margin-bottom: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="kontak-box">
    <h2><i class="fas fa-building kontak-icon"></i> PERPUSTAKAAN SMK N 2 KRA</h2>
    <p><i class="fas fa-map-marker-alt kontak-icon"></i>Jl. Yos Sudarso, Jengglong, Bejen</p>
    <p>Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57716</p>
    <p><i class="fas fa-phone kontak-icon"></i>Telp. 12345678</p>
    <p><i class="fas fa-envelope kontak-icon"></i>Email: perpusskanda@webmail.com</p>

    <div class="separator"></div>

    <p class="section-title"><i class="fas fa-clock kontak-icon"></i>Jam Operasional</p>
    <p>Senin - Jumat: 07.00 - 15.30 WIB</p>
    <p>Sabtu: 07.00 - 12.00 WIB</p>
    <p>Minggu & Hari Libur: Tutup</p>

    <div class="separator"></div>

    <p class="section-title"><i class="fas fa-map kontak-icon"></i>Lokasi Google Maps</p>
    <div class="map-container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3954.8571238620802!2d110.94792197443!3d-7.5905256750022!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e654b99ab219bfd%3A0x4e63f4d5cebe448a!2sSMKN%202%20Karanganyar!5e0!3m2!1sen!2sid!4v1749569426606!5m2!1sen!2sid" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    <div class="separator"></div>

    <p class="section-title"><i class="fas fa-quote-left kontak-icon"></i>Kutipan Inspiratif</p>
    <p class="quote">📚 "Membaca adalah jendela dunia, dan perpustakaan adalah pintunya." – Anonim</p>
    <p class="quote">📖 "Semakin banyak kamu membaca, semakin banyak hal yang kamu ketahui." – Dr. Seuss</p>
    <p class="quote">🌟 "Ilmu itu lebih berharga dari emas, dan buku adalah tempat menambangnya." – N. Fatah H.</p>

    <div class="separator"></div>

    <p class="section-title"><i class="fas fa-share-alt kontak-icon"></i>Ikuti Kami di Sosial Media</p>
    <div class="sosmed-icons">
        <a href="https://www.facebook.com/smkn2kra" title="Facebook"><i class="fab fa-facebook-square"></i></a>
        <a href="https://www.instagram.com/smkn2kra" title="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://www.youtube.com/@smkn2kra" title="YouTube"><i class="fab fa-youtube"></i></a>
    </div>
</div>

</body>
</html>
