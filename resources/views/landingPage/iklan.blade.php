<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pasang Iklan - JualinAja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar-jualin">
        <div class="container-fluid d-flex align-items-center justify-content-between" style="height:60px;">
            <a href="#" class="navbar-brand-logo">Jualin<span>Aja</span></a>
            <div class="nav-top-links d-none d-md-flex align-items-center gap-1">
                <a href="/"><i class="bi bi-house me-1"></i>Beranda</a>
                <a href="#"><i class="bi bi-search me-1"></i>Cari Barang</a>
                <a href="#"><i class="bi bi-bell me-1"></i>Notifikasi</a>
                <a href="#"><i class="bi bi-person me-1"></i>Akun Saya</a>
            </div>
            <a href="#" class="btn-nav-pasang"><i class="bi bi-plus-lg me-1"></i>Pasang Iklan</a>
        </div>
    </nav>

    <!-- PAGE HEADER -->
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb" class="breadcrumb-dark mb-2">
                <ol class="breadcrumb mb-0" style="font-size:0.8rem;">
                    <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                    <li class="breadcrumb-item active">Pasang Iklan</li>
                </ol>
            </nav>
            <h1><i class="bi bi-megaphone-fill me-2" style="font-size:1.6rem;"></i>Pasang Iklan Baru</h1>
            <p>Jual barang bekasmu dengan mudah, cepat, dan gratis!</p>
        </div>
    </div>

    <!-- PROGRESS STEPS -->
    <div class="steps-bar">
        <div class="container">
            <div class="d-flex align-items-center">
                <div class="step-item active" id="step1-indicator">
                    <div class="step-circle">1</div>
                    <span class="d-none d-sm-inline">Kategori & Info</span>
                </div>
                <div class="step-divider" id="div1"></div>
                <div class="step-item" id="step2-indicator">
                    <div class="step-circle">2</div>
                    <span class="d-none d-sm-inline">Foto & Detail</span>
                </div>
                <div class="step-divider" id="div2"></div>
                <div class="step-item" id="step3-indicator">
                    <div class="step-circle">3</div>
                    <span class="d-none d-sm-inline">Lokasi & Kontak</span>
                </div>
                <div class="step-divider" id="div3"></div>
                <div class="step-item" id="step4-indicator">
                    <div class="step-circle">4</div>
                    <span class="d-none d-sm-inline">Selesai</span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN -->
    <div class="main-content">
        <div class="container">
            <div class="row g-4">

                <!-- LEFT: FORM -->
                <div class="col-lg-8">
                    <form id="iklanForm" novalidate>

                        <!-- ① KATEGORI -->
                        <div class="form-card" id="section-kategori">
                            <div class="card-title-section">
                                <div class="icon-box"><i class="bi bi-grid-3x3-gap-fill"></i></div>
                                <div>
                                    <h5>Pilih Kategori</h5>
                                    <p>Pilih kategori yang paling sesuai dengan barang yang ingin dijual</p>
                                </div>
                            </div>

                            <div class="category-grid" id="categoryGrid">
                                <!-- Diisi oleh JS -->
                            </div>

                            <div class="subcategory-box" id="subcategoryBox">
                                <div class="subcat-title" id="subcatTitle">Pilih Sub-Kategori</div>
                                <div id="subcatChips"></div>
                            </div>

                            <input type="hidden" id="selectedCategory" name="kategori" />
                            <input type="hidden" id="selectedSubcat" name="subkategori" />
                        </div>

                        <!-- ② INFORMASI DASAR -->
                        <div class="form-card" id="section-info">
                            <div class="card-title-section">
                                <div class="icon-box"><i class="bi bi-info-circle-fill"></i></div>
                                <div>
                                    <h5>Informasi Barang</h5>
                                    <p>Deskripsikan barangmu dengan jelas dan menarik</p>
                                </div>
                            </div>

                            <!-- Judul -->
                            <div class="mb-3">
                                <label class="form-label-custom">Judul Iklan <span class="req">*</span></label>
                                <input type="text" class="form-control-custom" id="judulIklan" name="judul"
                                    maxlength="70" placeholder="Contoh: iPhone 12 Pro 128GB Mulus Batere 95%"
                                    autocomplete="off" />
                                <div class="char-counter"><span id="judulCount">0</span>/70 karakter</div>
                            </div>

                            <!-- Kondisi -->
                            <div class="mb-3">
                                <label class="form-label-custom">Kondisi Barang <span class="req">*</span></label>
                                <div class="kondisi-group">
                                    <div class="kondisi-btn" id="kondisi-baru" onclick="setKondisi('baru')">
                                        <span class="k-icon">✨</span>
                                        <span class="k-label">Baru</span>
                                        <span class="k-desc">Belum pernah dipakai</span>
                                    </div>
                                    <div class="kondisi-btn" id="kondisi-bekas" onclick="setKondisi('bekas')">
                                        <span class="k-icon">♻️</span>
                                        <span class="k-label">Bekas</span>
                                        <span class="k-desc">Pernah dipakai, masih layak</span>
                                    </div>
                                    <div class="kondisi-btn" id="kondisi-rusak" onclick="setKondisi('rusak')">
                                        <span class="k-icon">🔧</span>
                                        <span class="k-label">Perlu Perbaikan</span>
                                        <span class="k-desc">Ada kerusakan minor</span>
                                    </div>
                                </div>
                                <input type="hidden" id="selectedKondisi" name="kondisi" />
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-3">
                                <label class="form-label-custom">
                                    Deskripsi <span class="req">*</span>
                                    <span class="form-label-hint ms-1">— tulis detail, kekurangan, riwayat
                                        produk</span>
                                </label>
                                <textarea class="form-control-custom" id="deskripsi" name="deskripsi" maxlength="2000"
                                    placeholder="Tulis deskripsi lengkap barang: kondisi detail, tahun beli, kelengkapan, alasan jual, dll..."></textarea>
                                <div class="char-counter"><span id="descCount">0</span>/2000 karakter</div>
                            </div>
                        </div>

                        <!-- ③ HARGA -->
                        <div class="form-card" id="section-harga">
                            <div class="card-title-section">
                                <div class="icon-box"><i class="bi bi-tag-fill"></i></div>
                                <div>
                                    <h5>Harga Jual</h5>
                                    <p>Tentukan harga yang kompetitif agar cepat terjual</p>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label-custom">Harga <span class="req">*</span></label>
                                    <div class="price-input-wrap">
                                        <span class="price-prefix">Rp</span>
                                        <input type="text" class="form-control-custom" id="hargaInput"
                                            name="harga" placeholder="0" inputmode="numeric" />
                                    </div>
                                    <label class="negotiable-check mt-2">
                                        <input type="checkbox" id="negotiable" name="negotiable" />
                                        Harga bisa nego
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom">Harga Coret <span
                                            class="form-label-hint">(opsional)</span></label>
                                    <div class="price-input-wrap">
                                        <span class="price-prefix">Rp</span>
                                        <input type="text" class="form-control-custom" id="hargaCoret"
                                            name="harga_coret" placeholder="0" inputmode="numeric" />
                                    </div>
                                    <div style="font-size:0.75rem; color:var(--text-muted); margin-top:0.3rem;">Harga
                                        asli sebelum didiskon</div>
                                </div>
                            </div>
                        </div>

                        <!-- ④ FOTO -->
                        <div class="form-card" id="section-foto">
                            <div class="card-title-section">
                                <div class="icon-box"><i class="bi bi-camera-fill"></i></div>
                                <div>
                                    <h5>Foto Barang</h5>
                                    <p>Upload hingga 8 foto. Foto pertama jadi sampul iklan</p>
                                </div>
                            </div>

                            <div class="photo-upload-zone" id="uploadZone">
                                <input type="file" id="photoInput" multiple accept="image/*"
                                    onchange="handlePhotoUpload(event)" />
                                <i class="bi bi-cloud-arrow-up upload-icon"></i>
                                <h6>Klik atau seret foto ke sini</h6>
                                <p>JPG, PNG, WEBP — Maks. 5MB per foto</p>
                                <p class="mt-1" style="color:#aaa; font-size:0.72rem;">📸 Foto yang jelas
                                    meningkatkan peluang terjual hingga 3x</p>
                            </div>
                            <div class="photo-grid" id="photoGrid"></div>
                            <div class="photo-count" id="photoCount" style="display:none;"></div>
                        </div>

                        <!-- ⑤ DETAIL TAMBAHAN (ATRIBUT) -->
                        <div class="form-card" id="section-detail" style="display:none;">
                            <div class="card-title-section">
                                <div class="icon-box"><i class="bi bi-list-check"></i></div>
                                <div>
                                    <h5>Detail Tambahan</h5>
                                    <p>Informasi spesifik untuk kategori <strong id="detailCatName">—</strong></p>
                                </div>
                            </div>
                            <div class="attr-grid" id="attrGrid">
                                <!-- Diisi dinamis oleh JS -->
                            </div>
                        </div>

                        <!-- ⑥ LOKASI -->
                        <div class="form-card" id="section-lokasi">
                            <div class="card-title-section">
                                <div class="icon-box"><i class="bi bi-geo-alt-fill"></i></div>
                                <div>
                                    <h5>Lokasi Barang</h5>
                                    <p>Pembeli akan melihat lokasi penjual untuk estimasi pengiriman</p>
                                </div>
                            </div>

                            <div class="lokasi-grid">
                                <div>
                                    <label class="form-label-custom">Provinsi <span class="req">*</span></label>
                                    <select class="form-control-custom" id="provinsi" name="provinsi"
                                        onchange="loadKota()">
                                        <option value="">— Pilih Provinsi —</option>
                                        <option>DKI Jakarta</option>
                                        <option>Jawa Barat</option>
                                        <option>Jawa Tengah</option>
                                        <option>Jawa Timur</option>
                                        <option>Banten</option>
                                        <option>DI Yogyakarta</option>
                                        <option>Sumatera Utara</option>
                                        <option>Sumatera Selatan</option>
                                        <option>Bali</option>
                                        <option>Kalimantan Timur</option>
                                        <option>Sulawesi Selatan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label-custom">Kota/Kabupaten <span
                                            class="req">*</span></label>
                                    <select class="form-control-custom" id="kota" name="kota">
                                        <option value="">— Pilih Provinsi dulu —</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label-custom">Kecamatan</label>
                                    <input type="text" class="form-control-custom" name="kecamatan"
                                        placeholder="Nama kecamatan" />
                                </div>
                                <div>
                                    <label class="form-label-custom">Kode Pos</label>
                                    <input type="text" class="form-control-custom" name="kode_pos"
                                        placeholder="Contoh: 12345" maxlength="5" />
                                </div>
                            </div>
                        </div>

                        <!-- ⑦ KONTAK & PENGIRIMAN -->
                        <div class="form-card" id="section-kontak">
                            <div class="card-title-section">
                                <div class="icon-box"><i class="bi bi-telephone-fill"></i></div>
                                <div>
                                    <h5>Kontak & Pengiriman</h5>
                                    <p>Pilih cara yang bisa dihubungi pembeli</p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Cara Dihubungi <span class="req">*</span></label>
                                <div class="kontak-toggle mb-2" id="kontakToggle">
                                    <div class="kontak-chip active" data-val="chat" onclick="toggleKontak(this)"><i
                                            class="bi bi-chat-dots-fill"></i>Chat JualinAja</div>
                                    <div class="kontak-chip" data-val="whatsapp" onclick="toggleKontak(this)"><i
                                            class="bi bi-whatsapp"></i>WhatsApp</div>
                                    <div class="kontak-chip" data-val="telepon" onclick="toggleKontak(this)"><i
                                            class="bi bi-telephone-fill"></i>Telepon</div>
                                    <div class="kontak-chip" data-val="sms" onclick="toggleKontak(this)"><i
                                            class="bi bi-envelope-fill"></i>SMS</div>
                                </div>
                                <div id="nomorHpWrap" style="display:none; margin-top:0.75rem;">
                                    <label class="form-label-custom">Nomor HP / WA</label>
                                    <input type="tel" class="form-control-custom" name="nomor_hp"
                                        placeholder="Contoh: 08123456789" />
                                </div>
                            </div>

                            <div>
                                <label class="form-label-custom">Opsi Pengiriman</label>
                                <div class="d-flex flex-wrap gap-2 mt-1" id="pengirimanToggle">
                                    <div class="kontak-chip active" data-val="cod"
                                        onclick="toggleKontak(this, 'pengiriman')"><i
                                            class="bi bi-bag-check-fill"></i>COD (Bayar di Tempat)</div>
                                    <div class="kontak-chip" data-val="jne"
                                        onclick="toggleKontak(this, 'pengiriman')"><i class="bi bi-truck"></i>JNE
                                    </div>
                                    <div class="kontak-chip" data-val="jnt"
                                        onclick="toggleKontak(this, 'pengiriman')"><i class="bi bi-truck"></i>J&T
                                    </div>
                                    <div class="kontak-chip" data-val="sicepat"
                                        onclick="toggleKontak(this, 'pengiriman')"><i
                                            class="bi bi-lightning-fill"></i>SiCepat</div>
                                    <div class="kontak-chip" data-val="gosend"
                                        onclick="toggleKontak(this, 'pengiriman')"><i
                                            class="bi bi-phone-fill"></i>GoSend</div>
                                </div>
                            </div>
                        </div>

                        <!-- BOTTOM ACTIONS (mobile) -->
                        <div class="d-lg-none">
                            <button type="button" class="btn-draft" onclick="saveDraft()"><i
                                    class="bi bi-save me-2"></i>Simpan Draft</button>
                            <button type="submit" class="btn-submit-iklan"><i
                                    class="bi bi-megaphone-fill me-2"></i>Pasang Iklan Sekarang</button>
                        </div>

                    </form>
                </div>

                <!-- RIGHT: SIDEBAR -->
                <div class="col-lg-4">

                    <!-- Preview Card -->
                    <div class="sidebar-card">
                        <h6><i class="bi bi-eye-fill me-2"></i>Preview Iklan</h6>
                        <div class="preview-img-box" id="previewImgBox">
                            <i class="bi bi-image"></i>
                            <img id="previewImg" src="" alt="preview" />
                        </div>
                        <div class="preview-title" id="previewTitle">Judul iklan akan tampil di sini…</div>
                        <div class="preview-price" id="previewPrice">Rp —</div>
                        <div id="previewBadges" class="mt-1"></div>
                        <div class="mt-2 pt-2" style="border-top:1px solid var(--border);">
                            <small style="color:var(--text-muted); font-size:0.75rem;"><i
                                    class="bi bi-geo-alt me-1"></i><span id="previewLokasi">Lokasi belum
                                    dipilih</span></small>
                        </div>
                    </div>

                    <!-- Tips -->
                    <div class="tips-box">
                        <h6><i class="bi bi-lightbulb-fill"></i>Tips Iklan Cepat Terjual</h6>
                        <ul>
                            <li>Gunakan foto asli dengan pencahayaan baik</li>
                            <li>Tulis judul yang spesifik dan detail</li>
                            <li>Cantumkan kondisi dan kekurangan barang</li>
                            <li>Harga kompetitif = lebih cepat laku</li>
                            <li>Aktifkan opsi nego untuk menarik lebih banyak pembeli</li>
                            <li>Balas pesan dengan cepat</li>
                        </ul>
                    </div>

                    <!-- Actions (desktop) -->
                    <div class="d-none d-lg-block">
                        <button type="button" class="btn-draft" onclick="saveDraft()"><i
                                class="bi bi-save me-2"></i>Simpan sebagai Draft</button>
                        <button type="submit" form="iklanForm" class="btn-submit-iklan"><i
                                class="bi bi-megaphone-fill me-2"></i>Pasang Iklan Sekarang</button>
                    </div>

                    <!-- Info -->
                    <div class="tips-box mt-2" style="background:#fff;">
                        <h6><i class="bi bi-shield-check-fill"></i>Aman & Terpercaya</h6>
                        <ul>
                            <li>Iklan gratis tanpa biaya apapun</li>
                            <li>Terlihat oleh ribuan pembeli aktif</li>
                            <li>Moderasi konten 24 jam</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div class="toast-custom" id="toastMsg">
        <i class="bi bi-check-circle-fill"></i>
        <span id="toastText">Berhasil!</span>
    </div>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>
