<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pawiwahan</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <audio id="bg-music" loop>
        <source src="{{ asset('audio/wedding-song.mp3') }}" type="audio/mpeg">
    </audio>

    <section id="cover-page">
        <p class="serif" style="letter-spacing: 2px; font-size: 0.9rem;">OM SWASTYASTU</p>
        <p class="serif" style="margin-top: 10px; font-style: italic;">The Wedding of</p>
        
        <h1 class="cursive cover-title">Ngurah Yuda & Santi</h1>
        
        <div class="guest-box text-center">
            <p style="font-size: 0.8rem; margin-bottom: 5px;">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
            <h2 class="serif text-gold">{{ $namaTamu }}</h2>
        </div>

        <button class="btn-open" onclick="bukaUndangan()">Buka Undangan 💌</button>
    </section>

    <div id="main-content">
        <!-- BAGIAN DOA (FULL LAYAR) -->
        <div class="quote-section">
            <div class="quote-overlay">
                <p class="serif quote-text">
                    "Ya Tuhan,<br>
                    anugerahkanlah kepada pasangan pengantin ini kebahagiaan, keduanya tiada terpisahkan dan panjang umur. Semoga pengantin ini dianugerahkan putra dan cucu yang memberikan penghiburan, tinggal di rumah yang penuh kegembiraan."
                </p>
                <p class="serif quote-source">- Rg Veda X.85.42 -</p>
            </div>
        </div>

        <!-- BAGIAN PROFIL -->
        <div class="profil-container">
            <!-- Tambahkan anim-fade-up disini -->
            <div class="profil-card anim-fade-up">
                <!-- Pastikan foto pria.jpg ada di folder images -->
                <img src="{{ asset('images/pria.jpg') }}" alt="Pria" class="profil-img">
                <h3 class="cursive text-gold" style="font-size: 2.5rem;">Ngurah Yuda</h3>
                <h4 class="serif">I Gusti Komang Yuda Arta</h4>
                <p style="font-size: 0.9rem; margin-top: 10px;">Putra ketiga dari pasangan<br>Bapak I Gusti Made Kosek & Ibu I Gusti Putu Marsini<br>Br. raketan, Ds. Taman, Kec. Abiansemal, Kab. Badung</p>
            </div>
            
            <h2 class="cursive text-gold" style="font-size: 3rem; margin: auto 0;">&</h2>

            <!-- Tambahkan anim-fade-up disini -->
            <div class="profil-card anim-fade-up">
                <!-- Pastikan foto wanita.jpg ada di folder images -->
                <img src="{{ asset('images/wanita.jpg') }}" alt="Wanita" class="profil-img">
                <h3 class="cursive text-gold" style="font-size: 2.5rem;">Santi</h3>
                <h4 class="serif">Ni Putu Santi Mulyawati, S.M.</h4>
                <p style="font-size: 0.9rem; margin-top: 10px;">Putri Pertama dari pasangan<br>Bapak I Ketut Parmadana, S.H. & Ibu Ni Ketut Lestariyani<br>Br. Dauh Pasar, Desa Pergung, Kec. Mendoyo, Kab. Jembrana, Bali </p>
            </div>
            
            <!-- Tambahkan anim-zoom-in disini -->
            <div class="anim-zoom-in" style="width: 100%; text-align: center; margin-top: 30px; border-top: 1px dashed #d4af37; padding-top: 30px;">
                <h2 class="cursive text-gold" style="font-size: 3rem;">Metatah</h2>
                <!-- Ganti nama di bawah ini dengan nama yang metatah -->
                <h3 class="serif" style="color: #fff; margin-top: 10px; font-size: 1.3rem;">Ni Putu Santi Mulyawati, S.M.</h3>
                <h3 class="serif" style="color: #fff; margin-top: 5px; font-size: 1.3rem;">I Made Harta Maha Bawa, S.M.</h3>
                <p style="font-size: 0.9rem; margin-top: 10px;">Putri Pertama dan Putra kedua dari pasangan<br>Bapak I Ketut Parmadana, S.H. & Ibu Ni Ketut Lestariyani<br>Br. Dauh Pasar, Desa Pergung, Kec. Mendoyo, Kab. Jembrana, Bali </p>

            </div>
        </div>

        <!-- BAGIAN ACARA -->
        <h2 class="cursive text-gold text-center" style="font-size: 3rem; margin-top: 30px;">Detail  Acara</h2>
        <div class="event-container">
            <!-- Tambahkan anim-fade-up disini -->
            <div class="event-card anim-fade-up">
                <h3 class="serif" style="color: #d4af37; font-size: 2rem;">Resepsi</h3>
                <hr style="margin: 15px 0; border-color: rgba(212, 175, 55, 0.5);">
                <p>Minggu, 7 Juni 2026</p>
                <p>13.00 WITA - Selesai</p>
                <p style="margin-top: 15px; font-weight: bold; color: #d4af37;">Bertempat di:</p>
                <p>Br. Dauh Pasar, Desa Pergung, Kec. Mendoyo, Kab. Jembrana, Bali</p>
                <a href="https://maps.app.goo.gl/yuNNqJSo16kMWiyF7" target="_blank" class="btn-map" style="margin-top: 25px;">📍 Map Lokasi Acara</a>
            </div>
        </div>

        <!-- BAGIAN COUNTDOWN (BENTUK BOX) -->
        <!-- Tambahkan anim-zoom-in disini -->
        <div class="countdown-wrapper anim-zoom-in">
            <!-- Pastikan kamu memasukkan foto ini ke folder images -->
            <img src="{{ asset('images/couple-countdown.jpg') }}" alt="Menuju Hari Bahagia" class="countdown-img">
            
            <div class="countdown-card">
                <h2 class="serif" style="font-size: 1.5rem; letter-spacing: 2px; color: #111;">HARI BAHAGIA</h2>
                <p class="cursive" style="font-size: 1.5rem; color: #555; margin-bottom: 5px;">We are getting married</p>
                
                <div class="countdown-container">
                    <div class="time-box"><span id="hari">00</span>Hari</div>
                    <div class="time-box"><span id="jam">00</span>Jam</div>
                    <div class="time-box"><span id="menit">00</span>Menit</div>
                    <div class="time-box"><span id="detik">00</span>Detik</div>
                </div>
            </div>
        </div>

        <!-- BAGIAN GALERI (MASONRY) -->
        <div class="gallery-container">
            <h2 class="cursive text-gold" style="font-size: 3rem;">Momen Bahagia</h2>
            <div class="masonry">
                <!-- Sesuaikan nama gambar galeri milikmu -->
                <img src="{{ asset('images/galeri1.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri2.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri3.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri4.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri5.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri6.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri7.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri8.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri9.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri10.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri11.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri12.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri13.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri14.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri15.jpg') }}" onclick="bukaPopup(this.src)">
                <img src="{{ asset('images/galeri16.jpg') }}" onclick="bukaPopup(this.src)">
            </div>
        </div>

        <!-- BAGIAN RSVP & BUKU TAMU -->
        <!-- Tambahkan anim-fade-up disini -->
        <div id="buku-tamu" class="rsvp-container anim-fade-up">
            <h2 class="cursive text-gold text-center" style="font-size: 3rem;">Mohon Doa Restu</h2>
            
            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div style="background: green; color: white; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('rsvp.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Anda" value="{{ $namaTamu }}" required>
                </div>
                <div class="form-group" style="text-align: left; color: #fff;">
                    <label>Kehadiran:</label><br>
                    <input type="radio" name="kehadiran" value="hadir" required> Hadir &nbsp;
                    <input type="radio" name="kehadiran" value="tidak_hadir"> Tidak Hadir &nbsp;
                    <input type="radio" name="kehadiran" value="ragu_ragu"> Masih Ragu
                </div>
                <div class="form-group">
                    <textarea name="ucapan" rows="4" class="form-control" placeholder="Tulis ucapan & doa restu..."></textarea>
                </div>
                <button type="submit" class="btn-submit">Kirim Ucapan</button>
            </form>

            <!-- Daftar Ucapan Masuk -->
            <div class="guestbook">
                <h3 class="serif text-gold" style="margin-bottom: 15px;">Pesan dari Tamu:</h3>
                @foreach($daftarUcapan as $ucapan)
                    <div class="guest-item">
                        <strong style="color: #fff;">{{ $ucapan->nama }}</strong> 
                        <span style="font-size: 0.8rem; background: #333; padding: 2px 5px; border-radius: 3px; color: #d4af37;">
                            {{ $ucapan->kehadiran == 'hadir' ? 'Hadir ✅' : ($ucapan->kehadiran == 'tidak_hadir' ? 'Tidak Hadir ❌' : 'Ragu-ragu 🤔') }}
                        </span>
                        <p style="margin-top: 5px; color: #ccc;">"{{ $ucapan->ucapan }}"</p>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- ELEMEN LIGHTBOX POPUP FOTO (Tersembunyi) -->
    <div id="lightbox" onclick="tutupPopup()">
        <span class="close">&times;</span>
        <img id="lightbox-img" src="">
    </div>

    <script> 
        function bukaUndangan() {
            document.getElementById('cover-page').classList.add('open');
            document.getElementById('main-content').style.display = 'block';
            document.body.style.overflow = 'auto';

            // Munculkan tombol mute saat cover terbuka
            document.getElementById('btn-mute').style.display = 'flex';

            var music = document.getElementById('bg-music');
            music.play().catch(function(error) {
                console.log("Autoplay dicegah oleh browser, tamu harus klik manual.");
            });
        }

        // FUNGSI UNTUK MUTE / UNMUTE MUSIK
        function toggleMute() {
            var music = document.getElementById('bg-music');
            var btn = document.getElementById('btn-mute');
            
            if (music.muted) {
                music.muted = false;
                btn.innerHTML = "🎵"; // Ganti icon ke nyala
            } else {
                music.muted = true;
                btn.innerHTML = "🔇"; // Ganti icon ke mute
            }
        } // <--- Tanda kurung tutup ini yang saya pindahkan ke atas agar fungsinya ditutup dengan benar

        // FUNGSI ANIMASI SCROLL
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    // Tambahkan class 'anim-show' jika elemen masuk ke layar
                    entry.target.classList.add('anim-show');
                } else {
                    // Hapus class agar bisa beranimasi lagi saat di-scroll naik/turun
                    entry.target.classList.remove('anim-show'); 
                }
            });
        });

        // Cari semua elemen yang punya class animasi, lalu pantau pergerakannya
        const hiddenElements = document.querySelectorAll('.anim-fade-up, .anim-zoom-in');
        hiddenElements.forEach((el) => observer.observe(el));
        
        // 1. LOGIKA COUNTDOWN TIMER
        // Ganti tanggal ini dengan tanggal acaramu!
        var countDownDate = new Date("June 7, 2026 13:00:00").getTime();

        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = countDownDate - now;

            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("hari").innerHTML = days;
            document.getElementById("jam").innerHTML = hours;
            document.getElementById("menit").innerHTML = minutes;
            document.getElementById("detik").innerHTML = seconds;

            if (distance < 0) {
                clearInterval(x);
                document.getElementById("hari").innerHTML = "00";
                // dst.. bisa disetting ganti teks "Acara Sedang Berlangsung"
            }
        }, 1000);

        // 2. LOGIKA POPUP FOTO (LIGHTBOX)
        function bukaPopup(srcGambar) {
            document.getElementById('lightbox-img').src = srcGambar;
            document.getElementById('lightbox').style.display = 'flex';
        }
        function tutupPopup() {
            document.getElementById('lightbox').style.display = 'none';
        }
    </script>
    <!-- TOMBOL MUTE MENGAMBANG -->
    <button id="btn-mute" class="btn-mute" onclick="toggleMute()">🎵</button>
</body>
</html>