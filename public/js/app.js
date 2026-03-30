// ── Product Data ──
const products = [
    {
        id: 1,
        name: "iPhone 14 Pro 256GB",
        cat: "Elektronik",
        price: "Rp 10.500.000",
        loc: "Jakarta Selatan",
        cond: "Seperti Baru",
        img: "https://images.unsplash.com/photo-1678685888221-cda773a3dcdb?w=400",
    },
    {
        id: 2,
        name: "Motor Yamaha NMAX 2022",
        cat: "Kendaraan",
        price: "Rp 22.000.000",
        loc: "Bandung",
        cond: "Bekas",
        img: "https://www.yamahabali.com/nmax/",
    },
    {
        id: 3,
        name: "Sofa 3-Seater Minimalis",
        cat: "Rumah Tangga",
        price: "Rp 1.800.000",
        loc: "Surabaya",
        cond: "Bekas",
        img: "https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400",
    },
    {
        id: 4,
        name: "Kamera Sony A7III + Lensa",
        cat: "Hobi",
        price: "Rp 18.750.000",
        loc: "Yogyakarta",
        cond: "Seperti Baru",
        img: "https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=400",
    },
    {
        id: 5,
        name: "MacBook Air M2 2023",
        cat: "Elektronik",
        price: "Rp 14.200.000",
        loc: "Jakarta Pusat",
        cond: "Seperti Baru",
        img: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400",
    },
    {
        id: 6,
        name: 'Sepeda MTB Polygon 29"',
        cat: "Olahraga",
        price: "Rp 4.500.000",
        loc: "Depok",
        cond: "Bekas",
        img: "https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=400",
    },
    {
        id: 7,
        name: "Kulkas 2 Pintu Polytron",
        cat: "Rumah Tangga",
        price: "Rp 2.300.000",
        loc: "Bekasi",
        cond: "Bekas",
        img: "https://images.unsplash.com/photo-1571175443880-49e1d25b2bc5?w=400",
    },
    {
        id: 8,
        name: "PS5 Digital Edition",
        cat: "Hobi",
        price: "Rp 6.800.000",
        loc: "Tangerang",
        cond: "Seperti Baru",
        img: "https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=400",
    },
];

function renderProducts(data) {
    const grid = $("#produkGrid");
    grid.empty();
    if (!data.length) {
        grid.html(
            '<div class="col-12 text-center py-5 text-muted">Tidak ada produk ditemukan.</div>',
        );
        return;
    }
    data.forEach((p, i) => {
        const condClass = p.cond === "Seperti Baru" ? "like-new" : "";
        const card = `
        <div class="col-xl-3 col-lg-4 col-md-4 col-6 prod-item" data-cat="${p.cat}" style="animation:fadeUp .5s ease ${i * 0.05}s forwards;opacity:0">
          <div class="prod-card h-100" onclick="window.location='detail.html?id=${p.id}'">
            <div class="prod-img-wrap">
              <img src="${p.img}" alt="${p.name}" loading="lazy"/>
              <span class="prod-badge-cond ${condClass}">${p.cond}</span>
              <div class="prod-fav" onclick="event.stopPropagation();toggleFav(this)"><i class="bi bi-heart"></i></div>
            </div>
            <div class="prod-body">
              <div class="prod-cat">${p.cat}</div>
              <div class="prod-name">${p.name}</div>
              <div class="prod-price">${p.price}</div>
              <div class="prod-loc"><i class="bi bi-geo-alt"></i>${p.loc}</div>
            </div>
          </div>
        </div>`;
        grid.append(card);
    });
}

function toggleFav(el) {
    const icon = $(el).find("i");
    if (icon.hasClass("bi-heart")) {
        icon.removeClass("bi-heart").addClass("bi-heart-fill");
        $(el).css({
            background: "var(--black)",
            color: "var(--white)",
            borderColor: "var(--black)",
        });
    } else {
        icon.removeClass("bi-heart-fill").addClass("bi-heart");
        $(el).css({
            background: "var(--white)",
            color: "",
            borderColor: "var(--border)",
        });
    }
}

function doSearch() {
    const q = $("#heroSearch").val().toLowerCase().trim();
    if (!q) {
        renderProducts(products);
        return;
    }
    const filtered = products.filter(
        (p) =>
            p.name.toLowerCase().includes(q) ||
            p.cat.toLowerCase().includes(q) ||
            p.loc.toLowerCase().includes(q),
    );
    renderProducts(filtered);
    $("html,body").animate(
        {
            scrollTop: $("#produkGrid").offset().top - 100,
        },
        400,
    );
}

// Category filter
$(document).on("click", ".cat-pill", function (e) {
    e.preventDefault();
    $(".cat-pill").removeClass("active");
    $(this).addClass("active");
    const cat = $(this).data("cat");
    if (cat === "all") {
        renderProducts(products);
    } else {
        const filtered = products.filter(
            (p) => p.cat.toLowerCase() === cat.toLowerCase(),
        );
        renderProducts(filtered);
    }
});

// Navbar search
$("#navSearch").on("keypress", function (e) {
    if (e.key === "Enter") {
        $("#heroSearch").val($(this).val());
        doSearch();
    }
});

$("#heroSearch").on("keypress", function (e) {
    if (e.key === "Enter") doSearch();
});

// Init
$(document).ready(function () {
    renderProducts(products);
});

// ─── DATA ────────────────────────────────────────────────────────────────────
const categories = [
    {
        id: "elektronik",
        icon: "📱",
        label: "Elektronik",
        subcats: [
            "Handphone",
            "Laptop",
            "Tablet",
            "Kamera",
            "TV & Audio",
            "Komputer",
            "Konsol Game",
            "Aksesoris HP",
            "Printer",
            "Lainnya",
        ],
    },
    {
        id: "fashion",
        icon: "👕",
        label: "Fashion",
        subcats: [
            "Baju Pria",
            "Baju Wanita",
            "Sepatu Pria",
            "Sepatu Wanita",
            "Tas",
            "Jam Tangan",
            "Aksesoris",
            "Pakaian Anak",
            "Baju Muslim",
            "Lainnya",
        ],
    },
    {
        id: "motor",
        icon: "🏍️",
        label: "Kendaraan",
        subcats: [
            "Motor",
            "Mobil",
            "Sepeda",
            "Aksesori Motor",
            "Aksesori Mobil",
            "Spare Part",
            "Helm",
            "Ban",
            "Lainnya",
        ],
    },
    {
        id: "furnitur",
        icon: "🛋️",
        label: "Furniture",
        subcats: [
            "Kursi & Sofa",
            "Meja",
            "Lemari",
            "Tempat Tidur",
            "Rak",
            "Partisi",
            "Lainnya",
        ],
    },
    {
        id: "properti",
        icon: "🏠",
        label: "Properti",
        subcats: [
            "Rumah Dijual",
            "Rumah Disewa",
            "Apartemen Dijual",
            "Apartemen Disewa",
            "Tanah",
            "Kos-kosan",
            "Ruko",
            "Lainnya",
        ],
    },
    {
        id: "hobi",
        icon: "🎮",
        label: "Hobi & Olahraga",
        subcats: [
            "Alat Musik",
            "Koleksi",
            "Buku",
            "Olahraga",
            "Mainan",
            "Craft & DIY",
            "Outdoor",
            "Sepeda",
            "Lainnya",
        ],
    },
    {
        id: "rumah",
        icon: "🍳",
        label: "Rumah Tangga",
        subcats: [
            "Dapur",
            "Dekorasi",
            "Kebersihan",
            "AC & Kulkas",
            "Mesin Cuci",
            "Alat Masak",
            "Perabot Mandi",
            "Lainnya",
        ],
    },
    {
        id: "bayi",
        icon: "🍼",
        label: "Bayi & Anak",
        subcats: [
            "Pakaian Bayi",
            "Stroller",
            "Mainan Anak",
            "Perlengkapan Bayi",
            "Buku Anak",
            "Sepatu Anak",
            "Lainnya",
        ],
    },
    {
        id: "hewan",
        icon: "🐾",
        label: "Hewan Peliharaan",
        subcats: [
            "Anjing",
            "Kucing",
            "Burung",
            "Ikan",
            "Reptil",
            "Aksesoris Hewan",
            "Makanan Hewan",
            "Kandang",
            "Lainnya",
        ],
    },
    {
        id: "makanan",
        icon: "🍔",
        label: "Makanan & Minuman",
        subcats: [
            "Makanan Ringan",
            "Minuman",
            "Frozen Food",
            "Bumbu & Rempah",
            "Kue & Roti",
            "Suplemen",
            "Lainnya",
        ],
    },
    {
        id: "kantor",
        icon: "💼",
        label: "Perkantoran",
        subcats: [
            "Mesin Kantor",
            "ATK",
            "Furniture Kantor",
            "Komputer Kantor",
            "Lainnya",
        ],
    },
    {
        id: "lainnya",
        icon: "📦",
        label: "Lainnya",
        subcats: [
            "Jasa",
            "Tiket & Voucher",
            "Antik & Koleksi",
            "Buku & Majalah",
            "Lainnya",
        ],
    },
];

const attrsByCategory = {
    elektronik: [
        "Merek",
        "Model / Tipe",
        "Kapasitas / Storage",
        "RAM",
        "Warna",
        "Garansi",
        "Tahun Beli",
        "IMEI (opsional)",
    ],
    fashion: ["Merek", "Ukuran", "Warna", "Material", "Kondisi Jahitan"],
    motor: [
        "Merek",
        "Model",
        "Tahun",
        "CC Mesin",
        "Warna",
        "No. Polisi (opsional)",
        "Kilometer",
    ],
    furnitur: ["Material", "Warna / Finishing", "Dimensi (P×L×T)", "Kondisi"],
    properti: [
        "Luas Tanah (m²)",
        "Luas Bangunan (m²)",
        "Jumlah Kamar Tidur",
        "Jumlah Kamar Mandi",
        "Sertifikat",
    ],
    hobi: ["Merek", "Tipe", "Kondisi Detail"],
    rumah: ["Merek", "Model / Tipe", "Warna", "Garansi"],
    bayi: ["Merek", "Ukuran / Usia", "Warna", "Material"],
    hewan: ["Jenis Ras", "Usia", "Jenis Kelamin", "Vaksin"],
    makanan: ["Berat / Volume", "Tanggal Kedaluwarsa", "Kemasan"],
    kantor: ["Merek", "Model", "Kondisi"],
    lainnya: [],
};

const kotaByProvinsi = {
    "DKI Jakarta": [
        "Jakarta Pusat",
        "Jakarta Selatan",
        "Jakarta Barat",
        "Jakarta Timur",
        "Jakarta Utara",
        "Kepulauan Seribu",
    ],
    "Jawa Barat": [
        "Bandung",
        "Bekasi",
        "Bogor",
        "Depok",
        "Cimahi",
        "Cirebon",
        "Tasikmalaya",
        "Sukabumi",
        "Karawang",
    ],
    "Jawa Tengah": [
        "Semarang",
        "Solo",
        "Yogyakarta",
        "Purwokerto",
        "Magelang",
        "Salatiga",
        "Pekalongan",
        "Tegal",
    ],
    "Jawa Timur": [
        "Surabaya",
        "Malang",
        "Sidoarjo",
        "Gresik",
        "Mojokerto",
        "Jember",
        "Kediri",
        "Blitar",
    ],
    Banten: ["Tangerang", "Tangerang Selatan", "Serang", "Cilegon", "Lebak"],
    "DI Yogyakarta": [
        "Kota Yogyakarta",
        "Sleman",
        "Bantul",
        "Gunung Kidul",
        "Kulon Progo",
    ],
    "Sumatera Utara": [
        "Medan",
        "Deli Serdang",
        "Serdang Bedagai",
        "Binjai",
        "Tebing Tinggi",
    ],
    "Sumatera Selatan": [
        "Palembang",
        "Prabumulih",
        "Lubuklinggau",
        "Pagar Alam",
    ],
    Bali: [
        "Denpasar",
        "Badung",
        "Gianyar",
        "Tabanan",
        "Buleleng",
        "Karangasem",
    ],
    "Kalimantan Timur": [
        "Samarinda",
        "Balikpapan",
        "Bontang",
        "Kutai Kartanegara",
    ],
    "Sulawesi Selatan": ["Makassar", "Gowa", "Maros", "Bone", "Palopo"],
};

// ─── RENDER CATEGORIES ───────────────────────────────────────────────────────
function renderCategories() {
    const grid = document.getElementById("categoryGrid");
    grid.innerHTML = categories
        .map(
            (cat) => `
    <div class="cat-item" id="cat-${cat.id}" onclick="selectCategory('${cat.id}')">
      <div class="check-badge"><i class="bi bi-check"></i></div>
      <span class="cat-icon">${cat.icon}</span>
      <span class="cat-label">${cat.label}</span>
    </div>
  `,
        )
        .join("");
}

function selectCategory(id) {
    // deselect all
    document
        .querySelectorAll(".cat-item")
        .forEach((el) => el.classList.remove("selected"));
    document.getElementById("cat-" + id).classList.add("selected");
    document.getElementById("selectedCategory").value = id;
    document.getElementById("selectedSubcat").value = "";

    // render subcats
    const cat = categories.find((c) => c.id === id);
    const box = document.getElementById("subcategoryBox");
    const chipsEl = document.getElementById("subcatChips");
    document.getElementById("subcatTitle").textContent =
        "Sub-Kategori " + cat.label;
    chipsEl.innerHTML = cat.subcats
        .map(
            (s) =>
                `<span class="subcat-chip" onclick="selectSubcat(this, '${s}')">${s}</span>`,
        )
        .join("");
    box.classList.add("show");

    // render attrs
    renderAttrs(id, cat.label);
    updatePreviewBadge();
    showToast('Kategori "' + cat.label + '" dipilih');
}

function selectSubcat(el, val) {
    document
        .querySelectorAll(".subcat-chip")
        .forEach((c) => c.classList.remove("active"));
    el.classList.add("active");
    document.getElementById("selectedSubcat").value = val;
    updatePreviewBadge();
}

// ─── RENDER ATTRS ─────────────────────────────────────────────────────────────
function renderAttrs(catId, catLabel) {
    const attrs = attrsByCategory[catId] || [];
    const sec = document.getElementById("section-detail");
    document.getElementById("detailCatName").textContent = catLabel;
    if (!attrs.length) {
        sec.style.display = "none";
        return;
    }
    sec.style.display = "block";
    const grid = document.getElementById("attrGrid");
    grid.innerHTML = attrs
        .map(
            (a) => `
    <div>
      <label class="form-label-custom">${a}</label>
      <input type="text" class="form-control-custom" name="attr_${a.replace(/\s/g, "_").toLowerCase()}" placeholder="${a}"/>
    </div>
  `,
        )
        .join("");
}

// ─── KONDISI ─────────────────────────────────────────────────────────────────
function setKondisi(val) {
    document
        .querySelectorAll(".kondisi-btn")
        .forEach((b) => b.classList.remove("active"));
    document.getElementById("kondisi-" + val).classList.add("active");
    document.getElementById("selectedKondisi").value = val;
    updatePreviewBadge();
}

// ─── KONTAK TOGGLE ───────────────────────────────────────────────────────────
function toggleKontak(el, group) {
    el.classList.toggle("active");
    const hasWa = !!document.querySelector(
        '#kontakToggle .kontak-chip[data-val="whatsapp"].active',
    );
    const hasTelp = !!document.querySelector(
        '#kontakToggle .kontak-chip[data-val="telepon"].active',
    );
    const hasSms = !!document.querySelector(
        '#kontakToggle .kontak-chip[data-val="sms"].active',
    );
    document.getElementById("nomorHpWrap").style.display =
        hasWa || hasTelp || hasSms ? "block" : "none";
}

// ─── PHOTO UPLOAD ─────────────────────────────────────────────────────────────
let uploadedPhotos = [];

function handlePhotoUpload(e) {
    const files = Array.from(e.target.files);
    const remaining = 8 - uploadedPhotos.length;
    const toAdd = files.slice(0, remaining);
    toAdd.forEach((file) => {
        const reader = new FileReader();
        reader.onload = (ev) => {
            uploadedPhotos.push({
                name: file.name,
                url: ev.target.result,
            });
            renderPhotos();
        };
        reader.readAsDataURL(file);
    });
    if (files.length > remaining)
        showToast(
            "Maksimal 8 foto. " +
                (files.length - remaining) +
                " foto dilewati.",
            "warning",
        );
}

function renderPhotos() {
    const grid = document.getElementById("photoGrid");
    const countEl = document.getElementById("photoCount");
    grid.innerHTML = uploadedPhotos
        .map(
            (p, i) => `
    <div class="photo-thumb">
      <img src="${p.url}" alt="foto ${i + 1}"/>
      ${i === 0 ? '<div class="main-label">Sampul</div>' : ""}
      <div class="remove-btn" onclick="removePhoto(${i})"><i class="bi bi-x"></i></div>
    </div>
  `,
        )
        .join("");
    countEl.textContent = uploadedPhotos.length + "/8 foto diupload";
    countEl.style.display = uploadedPhotos.length ? "block" : "none";

    // update preview
    if (uploadedPhotos.length) {
        document.getElementById("previewImg").src = uploadedPhotos[0].url;
        document.getElementById("previewImg").style.display = "block";
        document.querySelector("#previewImgBox i") &&
            (document.querySelector("#previewImgBox i").style.display = "none");
    } else {
        document.getElementById("previewImg").style.display = "none";
        const icon = document.querySelector("#previewImgBox i");
        if (icon) icon.style.display = "block";
    }
}

function removePhoto(i) {
    uploadedPhotos.splice(i, 1);
    renderPhotos();
}

// ─── LOKASI ───────────────────────────────────────────────────────────────────
function loadKota() {
    const prov = document.getElementById("provinsi").value;
    const kotaEl = document.getElementById("kota");
    const kota = kotaByProvinsi[prov] || [];
    kotaEl.innerHTML = kota.length
        ? '<option value="">— Pilih Kota —</option>' +
          kota.map((k) => `<option>${k}</option>`).join("")
        : '<option value="">— Pilih Provinsi dulu —</option>';
    updatePreviewLokasi();
}

// ─── LIVE PREVIEW ─────────────────────────────────────────────────────────────
function updatePreviewBadge() {
    const catId = document.getElementById("selectedCategory").value;
    const kondisi = document.getElementById("selectedKondisi").value;
    const cat = categories.find((c) => c.id === catId);
    let badges = "";
    if (cat)
        badges += `<span class="preview-badge badge-cat">${cat.icon} ${cat.label}</span>`;
    if (kondisi === "baru")
        badges += `<span class="preview-badge badge-kondisi-baru">✨ Baru</span>`;
    else if (kondisi === "bekas")
        badges += `<span class="preview-badge badge-kondisi-bekas">♻️ Bekas</span>`;
    else if (kondisi === "rusak")
        badges += `<span class="preview-badge" style="background:#fce4e4;color:#c0392b;">🔧 Perlu Perbaikan</span>`;
    document.getElementById("previewBadges").innerHTML = badges;
}

function updatePreviewLokasi() {
    const prov = document.getElementById("provinsi").value;
    const kota = document.getElementById("kota").value;
    document.getElementById("previewLokasi").textContent =
        [kota, prov].filter(Boolean).join(", ") || "Lokasi belum dipilih";
}

// ─── PRICE FORMAT ─────────────────────────────────────────────────────────────
function formatRupiah(val) {
    return val.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// ─── TOAST ───────────────────────────────────────────────────────────────────
function showToast(msg) {
    const t = document.getElementById("toastMsg");
    document.getElementById("toastText").textContent = msg;
    t.classList.add("show");
    setTimeout(() => t.classList.remove("show"), 2800);
}

// ─── DRAFT ───────────────────────────────────────────────────────────────────
function saveDraft() {
    showToast("Draft berhasil disimpan!");
}

// ─── INIT ─────────────────────────────────────────────────────────────────────
$(document).ready(function () {
    renderCategories();

    // char counter
    $("#judulIklan").on("input", function () {
        $("#judulCount").text($(this).val().length);
        $("#previewTitle").text(
            $(this).val() || "Judul iklan akan tampil di sini…",
        );
    });
    $("#deskripsi").on("input", function () {
        $("#descCount").text($(this).val().length);
    });

    // price formatter
    $("#hargaInput").on("input", function () {
        const raw = $(this).val().replace(/\./g, "");
        const formatted = formatRupiah(raw);
        $(this).val(formatted);
        $("#previewPrice").text(formatted ? "Rp " + formatted : "Rp —");
    });
    $("#hargaCoret").on("input", function () {
        const raw = $(this).val().replace(/\./g, "");
        $(this).val(formatRupiah(raw));
    });

    // lokasi live preview
    $("#provinsi, #kota").on("change", updatePreviewLokasi);

    // drag & drop
    const zone = document.getElementById("uploadZone");
    zone.addEventListener("dragover", (e) => {
        e.preventDefault();
        zone.classList.add("dragover");
    });
    zone.addEventListener("dragleave", () => zone.classList.remove("dragover"));
    zone.addEventListener("drop", (e) => {
        e.preventDefault();
        zone.classList.remove("dragover");
        const dt = e.dataTransfer;
        if (dt.files.length)
            handlePhotoUpload({
                target: {
                    files: dt.files,
                },
            });
    });

    // form submit
    $("#iklanForm").on("submit", function (e) {
        e.preventDefault();
        const judul = $("#judulIklan").val().trim();
        const katId = $("#selectedCategory").val();
        const kondisi = $("#selectedKondisi").val();
        const harga = $("#hargaInput").val().trim();
        const prov = $("#provinsi").val();

        if (!katId) {
            showToast("⚠️ Pilih kategori terlebih dahulu!");
            return;
        }
        if (!judul) {
            showToast("⚠️ Judul iklan tidak boleh kosong!");
            $("#judulIklan").focus();
            return;
        }
        if (!kondisi) {
            showToast("⚠️ Pilih kondisi barang!");
            return;
        }
        if (!harga) {
            showToast("⚠️ Masukkan harga jual!");
            $("#hargaInput").focus();
            return;
        }
        if (!prov) {
            showToast("⚠️ Pilih provinsi lokasi!");
            return;
        }

        // simulate success
        $("body").append(`
      <div style="position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:9998;display:flex;align-items:center;justify-content:center;" id="successOverlay">
        <div style="background:#fff;border-radius:16px;padding:2.5rem;max-width:380px;width:90%;text-align:center;animation:fadeIn 0.3s ease;">
          <div style="font-size:3rem;margin-bottom:1rem;">🎉</div>
          <h4 style="font-family:'Syne',sans-serif;font-weight:800;margin-bottom:0.5rem;">Iklan Berhasil Dipasang!</h4>
          <p style="color:#666;font-size:0.9rem;margin-bottom:1.5rem;">Iklanmu sedang dalam proses review dan akan segera aktif.</p>
          <a href="#" style="display:block;background:#111;color:#fff;padding:0.8rem;border-radius:8px;text-decoration:none;font-weight:700;margin-bottom:0.5rem;" onclick="document.getElementById('successOverlay').remove()">Lihat Iklanku</a>
          <a href="#" style="display:block;color:#555;padding:0.6rem;font-size:0.85rem;text-decoration:none;" onclick="document.getElementById('successOverlay').remove()">Pasang Iklan Lagi</a>
        </div>
      </div>
    `);
    });
});
