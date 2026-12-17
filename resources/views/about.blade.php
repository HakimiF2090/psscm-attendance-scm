@extends('layouts.public')

@section('title', 'Tentang | PSSCM UPSI Portal')

@section('content')
<div class="topbar about-topbar">
    <div class="topbar-logo-section">
        <img src="{{ asset('Image/Logo.png') }}" alt="Logo PSSCM UPSI">
        <span>PSSCM UPSI PORTAL</span>
    </div>
</div>

<div class="center-container">
    <div class="card">
        <div class="about-page">

            <div class="about-hero-card">
                <div>
                    <h1>Tentang PSSCM UPSI</h1>
                    <p>
                        Pengenalan ringkas tentang Seni Silat Cekak Malaysia, struktur pembelajaran,
                        dan tujuan portal kehadiran ini dibangunkan.
                    </p>
                </div>
                <a href="{{ url('/') }}" class="btn-dark about-back-btn">
                    Kembali ke Laman Utama
                </a>
            </div>

            <div class="about-section">
                <h2>Apa Itu Seni Silat Cekak?</h2>
                <div class="about-text-box">
                    <p>
                        Seni Silat Cekak ialah seni mempertahankan diri yang asli dan bertanggungjawab
                        mempertahankan diri. Ia bukan silat permainan seperti Silat Pulut atau Silat Pengantin.
                        Oleh itu, ia tidak menggunakan gendang, tari-menari, atau langkah ke kiri dan ke kanan.
                    </p>
                    <p>
                        Pergerakan Silat Cekak sesuai dengan gerak geri semula jadi manusia, berasaskan fikiran
                        yang sihat, jiwa yang tenang, dan selaras dengan prinsip agama Islam.
                    </p>
                    <p>
                        Pembelajarannya lebih menitikberatkan pertahanan diri supaya pelajar terlatih dengan
                        keberanian, bukan untuk mengganas atau menceroboh.
                    </p>
                </div>
            </div>

            <div class="about-section">
                <h2>Kaedah Pembelajaran</h2>
                <div class="about-grid">
                    <div class="about-card">
                        <span class="about-number">01</span>
                        <h3>Peringkat Asas</h3>
                        <p>
                            Pelajar diperkenalkan dengan 4 kaedah utama iaitu Kaedah A, B, C dan D.
                            Kemudian pelajar mempelajari 21 buah asas sambungan daripada kaedah tersebut.
                        </p>
                    </div>

                    <div class="about-card">
                        <span class="about-number">02</span>
                        <h3>Peringkat Jatuh</h3>
                        <p>
                            Pada peringkat ini, pelajar diperkenalkan dengan buah-buah pecahan atau buah-buah
                            anak yang bersambung daripada buah asas.
                        </p>
                    </div>

                    <div class="about-card">
                        <span class="about-number">03</span>
                        <h3>Peringkat Potong</h3>
                        <p>
                            Peringkat ini menerangkan cara memotong atau menyekat buah-buah yang dipelajari,
                            sesuai dengan falsafah “Pakai Tak Pakai, Tak Pakai Pakai”.
                        </p>
                    </div>

                    <div class="about-card">
                        <span class="about-number">04</span>
                        <h3>Peringkat Tamat & Kemahiran</h3>
                        <p>
                            Pelajar didedahkan dengan kemahiran lanjutan, termasuk taktik menyerang,
                            menangkap, dan persediaan untuk mengikuti kelas kemahiran.
                        </p>
                    </div>
                </div>
            </div>

            <div class="about-section">
                <h2>21 Buah Asas Seni Silat Cekak</h2>
                <p class="about-section-subtitle">
                    Antara 21 buah asas yang dinyatakan dalam halaman rasmi Mata Pelajaran PSSCM adalah seperti berikut:
                </p>
                <div class="about-list-grid">
                    <div>Buah Pertama</div>
                    <div>Keputusan Gayung Fatani</div>
                    <div>Keputusan Sendeng Atas</div>
                    <div>Kilas Belakang</div>
                    <div>Kilas Hadapan</div>
                    <div>Kidong Kiri</div>
                    <div>Kuntau Jatuh</div>
                    <div>Kuntau Kiri & Kuntau Kiri Gantung</div>
                    <div>Kuntau Kanan Gantung</div>
                    <div>Hentak</div>
                    <div>Ali Patah Atas</div>
                    <div>Ali Patah Sudah</div>
                    <div>Selendang</div>
                    <div>Gari & Gari Gunting</div>
                    <div>Paras</div>
                    <div>Keputusan Pasung Kemanga</div>
                    <div>Keputusan Terlak</div>
                    <div>Keputusan Lintau</div>
                    <div>Hempok</div>
                    <div>Luncur</div>
                    <div>Siku Potong</div>
                </div>
            </div>

            <div class="about-section">
                <h2>Tujuan Portal Ini</h2>
                <div class="about-text-box">
                    <p>
                        Portal PSSCM UPSI dibangunkan untuk membantu pengurusan kelas latihan, rekod kehadiran,
                        maklumat pelajar, batch, intake dan urusan sebab ketidakhadiran dengan lebih tersusun.
                    </p>
                    <p>
                        Sistem ini menggunakan PHP, MySQL, HTML, CSS dan JavaScript bagi membina portal yang
                        ringkas, kemas, responsif dan mudah digunakan oleh admin serta pelajar.
                    </p>
                </div>
            </div>

            <div class="about-section">
                <h2>Identiti Portal</h2>
                <div class="about-info-grid">
                    <div class="about-info-box">
                        <span>Organisasi</span>
                        <strong>PSSCM UPSI</strong>
                    </div>

                    <div class="about-info-box">
                        <span>Fokus</span>
                        <strong>Latihan & Kehadiran Silat</strong>
                    </div>

                    <div class="about-info-box">
                        <span>Gaya Sistem</span>
                        <strong>Bersih, Mudah & Mesra Pelajar</strong>
                    </div>

                    <div class="about-info-box">
                        <span>Tujuan</span>
                        <strong>Mengurus Latihan & Rekod Kehadiran</strong>
                    </div>
                </div>
            </div>

            <div class="note">
                Sumber kandungan silat diringkaskan berdasarkan halaman rasmi Mata Pelajaran Seni Silat Cekak Malaysia.
            </div>

        </div>
    </div>
</div>
@endsection
