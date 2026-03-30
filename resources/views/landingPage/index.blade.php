<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>JualinAja – Jual Beli Barang Bekas Terpercaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>

    <!-- ══ NAVBAR ══ -->
    <nav class="navbar-jualin">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                <a href="#" class="brand-logo">Jualin<span>Aja</span></a>

                <div class="search-wrap d-none d-md-block">
                    <i class="bi bi-search si"></i>
                    <input type="text" placeholder="Cari barang… HP, motor, kamera…" id="navSearch" />
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="#" class="nav-link d-none d-md-inline-flex"><i
                            class="bi bi-person me-1"></i>Masuk</a>
                    <a href="#" class="nav-link d-none d-md-inline-flex"><i class="bi bi-bell me-1"></i></a>
                    <a href="{{ route('iklan') }}" class="btn-post-ad"><i class="bi bi-plus-lg me-1"></i>Pasang
                        Iklan</a>
                    <button class="navbar-toggler border-0 d-md-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#mobileMenu">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                </div>
            </div>
            <!-- Mobile menu -->
            <div class="collapse mt-2" id="mobileMenu">
                <div class="search-wrap w-100 mb-2"><i class="bi bi-search si"></i><input type="text"
                        placeholder="Cari barang…" /></div>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-outline-secondary btn-sm rounded-pill flex-fill">Masuk</a>
                    <a href="#" class="btn btn-outline-secondary btn-sm rounded-pill flex-fill">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ══ HERO ══ -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <p class="hero-eyebrow fade-up">🇮🇩 Platform Jual Beli </p>
                    <h1 class="hero-title fade-up delay-1">Barang Bekas<br />Jadi <em>Cuan</em> Nyata</h1>
                    <p class="hero-sub fade-up delay-2">Jual barang tak terpakai, temukan barang impian dengan harga
                        terbaik. Lebih dari 2 juta iklan aktif menunggu kamu.</p>
                    <div class="hero-search-bar fade-up delay-3">
                        <input type="text" id="heroSearch" placeholder="Mau cari apa? HP, motor, furnitur…" />
                        <button onclick="doSearch()"><i class="bi bi-search me-1"></i> Cari</button>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3 fade-up delay-3">
                        <span class="text-muted" style="font-size:.8rem">Trending:</span>
                        <a href="#" class="trend-tag">iPhone 14</a>
                        <a href="#" class="trend-tag">Sepeda MTB</a>
                        <a href="#" class="trend-tag">Kamera Mirrorless</a>
                        <a href="#" class="trend-tag">Motor Bekas</a>
                    </div>
                    <div class="hero-stats fade-up delay-4">
                        <div>
                            <div class="hero-stat-num">-</div>
                            <div class="hero-stat-label">Iklan Aktif</div>
                        </div>
                        <div>
                            <div class="hero-stat-num">-</div>
                            <div class="hero-stat-label">Pengguna</div>
                        </div>
                        <div>
                            <div class="hero-stat-num">- </div>
                            <div class="hero-stat-label">Tersedia</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1 d-none d-lg-block">
                    <div class="hero-img-wrap">
                        <div class="hero-img-grid">
                            <div class="hero-thumb"><img
                                    src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400"
                                    alt="HP" /></div>
                            <div class="hero-thumb mt-4"><img
                                    src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400"
                                    alt="Sepeda" /></div>
                            <div class="hero-thumb"><img
                                    src="https://images.unsplash.com/photo-1580910051074-3eb694886505?w=400"
                                    alt="Kamera" /></div>
                            <div class="hero-thumb mt-4"><img
                                    src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400"
                                    alt="Sofa" /></div>
                        </div>
                        <div class="hero-badge">✓ Terverifikasi<br />100% Aman</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══ KATEGORI ══ -->
    <section class="cat-section">
        <div class="container">
            <div class="cat-scroll" id="catScroll">
                <a href="#" class="cat-pill active" data-cat="all"><i class="bi bi-grid-fill"></i> Semua</a>
                <a href="#" class="cat-pill" data-cat="elektronik"><i class="bi bi-phone"></i> Elektronik</a>
                <a href="#" class="cat-pill" data-cat="kendaraan"><i class="bi bi-car-front"></i>
                    Kendaraan</a>
                <a href="#" class="cat-pill" data-cat="fashion"><i class="bi bi-handbag"></i> Fashion</a>
                <a href="#" class="cat-pill" data-cat="rumah"><i class="bi bi-house"></i> Rumah Tangga</a>
                <a href="#" class="cat-pill" data-cat="olahraga"><i class="bi bi-bicycle"></i> Olahraga</a>
                <a href="#" class="cat-pill" data-cat="hobi"><i class="bi bi-camera"></i> Hobi</a>
                <a href="#" class="cat-pill" data-cat="buku"><i class="bi bi-book"></i> Buku</a>
                <a href="#" class="cat-pill" data-cat="mainan"><i class="bi bi-joystick"></i> Mainan</a>
                <a href="#" class="cat-pill" data-cat="properti"><i class="bi bi-building"></i> Properti</a>
                <a href="#" class="cat-pill" data-cat="jasa"><i class="bi bi-tools"></i> Jasa</a>
            </div>
        </div>
    </section>

    <!-- ══ PRODUK TERBARU ══ -->
    <section class="py-5" style="background:var(--bg-light)">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between mb-4">
                <div>
                    <div class="section-title">Iklan Terbaru</div>
                    <p class="section-sub">Diperbarui setiap saat, temukan penawaran terbaik</p>
                </div>
                <a href="#" class="btn btn-outline-dark btn-sm rounded-pill px-3">Lihat Semua <i
                        class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="row g-3" id="produkGrid">
                <!-- Cards rendered by JS -->
            </div>
        </div>
    </section>

    <!-- ══ BANNER CTA ══ -->
    <section class="py-5" style="background:var(--white)">
        <div class="container">
            <div class="banner-cta">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h2>Ada Barang yang Mau Dijual?</h2>
                        <p>Pasang iklan gratis sekarang dan jangkau jutaan pembeli di seluruh Indonesia. Mudah, cepat,
                            dan terpercaya.</p>
                    </div>
                    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-3 justify-content-md-end flex-wrap">
                        <a href="pasang-iklan.html" class="btn-white"><i class="bi bi-plus-circle me-1"></i> Pasang
                            Gratis</a>
                        <a href="#" class="btn-outline-white"><i class="bi bi-play-circle me-1"></i> Cara
                            Kerja</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══ FITUR ══ -->
    <section class="py-5" style="background:var(--bg-light)">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-title">Kenapa JualinAja?</div>
                <p class="section-sub mt-2">Platform yang dirancang untuk kemudahan dan kepercayaan</p>
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="feat-card h-100">
                        <div class="feat-icon"><i class="bi bi-shield-check"></i></div>
                        <h6 class="fw-700 mb-2" style="font-weight:700">Transaksi Aman</h6>
                        <p style="font-size:.85rem;color:var(--mid);line-height:1.6">Sistem escrow & verifikasi penjual
                            untuk transaksi terlindungi.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="feat-card h-100">
                        <div class="feat-icon"><i class="bi bi-lightning-charge"></i></div>
                        <h6 class="fw-700 mb-2" style="font-weight:700">Pasang Cepat</h6>
                        <p style="font-size:.85rem;color:var(--mid);line-height:1.6">Iklan tayang dalam hitungan menit.
                            Gratis tanpa biaya tersembunyi.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="feat-card h-100">
                        <div class="feat-icon"><i class="bi bi-chat-dots"></i></div>
                        <h6 class="fw-700 mb-2" style="font-weight:700">Chat Langsung</h6>
                        <p style="font-size:.85rem;color:var(--mid);line-height:1.6">Negosiasi harga dan tanya detail
                            produk langsung di aplikasi.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="feat-card h-100">
                        <div class="feat-icon"><i class="bi bi-geo-alt"></i></div>
                        <h6 class="fw-700 mb-2" style="font-weight:700">Cari Terdekat</h6>
                        <p style="font-size:.85rem;color:var(--mid);line-height:1.6">Filter berdasarkan kota & radius
                            untuk ketemu penjual terdekat.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══ FOOTER ══ -->
    <footer>
        <div class="container">
            <div class="row g-4 pb-4">
                <div class="col-lg-3 col-md-6">
                    <a href="#" class="brand-logo">Jualin<span>Aja</span></a>
                    <p style="font-size:.85rem;line-height:1.7;margin-top:.8rem">Platform jual beli barang bekas
                        terpercaya di Indonesia sejak 2024.</p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="#" class="text-white opacity-50 fs-5"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white opacity-50 fs-5"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="text-white opacity-50 fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white opacity-50 fs-5"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <h6>Kategori</h6>
                    <a href="#">Elektronik</a>
                    <a href="#">Kendaraan</a>
                    <a href="#">Fashion</a>
                    <a href="#">Rumah Tangga</a>
                    <a href="#">Olahraga</a>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <h6>Bantuan</h6>
                    <a href="#">Pusat Bantuan</a>
                    <a href="#">Cara Berjualan</a>
                    <a href="#">Cara Membeli</a>
                    <a href="#">Keamanan</a>
                    <a href="#">Hubungi Kami</a>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <h6>Perusahaan</h6>
                    <a href="#">Tentang Kami</a>
                    <a href="#">Karir</a>
                    <a href="#">Blog</a>
                    <a href="#">Press Kit</a>
                </div>
                {{-- <div class="col-lg-3 col-md-3 col-6">
                    <h6>Download App</h6>
                    <a href="#"
                        style="display:block;background:rgba(255,255,255,.1);border-radius:8px;padding:.6rem 1rem;margin-bottom:.5rem;color:white">
                        <i class="bi bi-apple me-2"></i> App Store
                    </a>
                    <a href="#"
                        style="display:block;background:rgba(255,255,255,.1);border-radius:8px;padding:.6rem 1rem;color:white">
                        <i class="bi bi-google-play me-2"></i> Google Play
                    </a>
                </div> --}}
            </div>
            <hr class="divider" />
            <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 gap-2"
                style="font-size:.8rem">
                <span>© 2026 JualinAja.</span>
                <div class="d-flex gap-3">
                    <a href="#" style="color:rgba(255,255,255,.4);font-size:.8rem">Syarat & Ketentuan</a>
                    <a href="#" style="color:rgba(255,255,255,.4);font-size:.8rem">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/app.js"></script>
</body>

</html>
