function makeSvgDataUrl(label, bgStart, bgEnd) {
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="600" height="360" viewBox="0 0 600 360">
    <defs>
      <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0%" stop-color="${bgStart}" />
        <stop offset="100%" stop-color="${bgEnd}" />
      </linearGradient>
    </defs>
    <rect width="600" height="360" fill="url(#g)" />
    <text x="50%" y="52%" dominant-baseline="middle" text-anchor="middle"
      fill="#ffffff" font-family="system-ui, sans-serif" font-size="34" font-weight="700">
      ${label}
    </text>
  </svg>`;
  return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(svg)}`;
}

// 1a. Array data produk (nama, harga, deskripsi, gambar + kategori untuk filter)
const products = [
  {
    id: 1,
    nama: "Mechanical Keyboard 75%",
    harga: 650000,
    kategori: "Elektronik",
    deskripsi: "Keyboard wireless hot-swap dengan switch tactile nyaman untuk coding.",
    gambar: makeSvgDataUrl("Keyboard 75%", "#1d4ed8", "#0f172a")
  },
  {
    id: 2,
    nama: "Wireless Mouse Ergonomic",
    harga: 320000,
    kategori: "Elektronik",
    deskripsi: "Mouse ringan dual-mode dengan sensor presisi tinggi.",
    gambar: makeSvgDataUrl("Mouse Pro", "#0284c7", "#0f172a")
  },
  {
    id: 3,
    nama: "Hoodie Developer Heavyweight",
    harga: 245000,
    kategori: "Fashion",
    deskripsi: "Bahan katun fleece tebal yang hangat untuk sesi kerja malam.",
    gambar: makeSvgDataUrl("Hoodie Dev", "#7c3aed", "#1e1b4b")
  },
  {
    id: 4,
    nama: "Desk Mat Minimalist XL",
    harga: 135000,
    kategori: "Aksesoris",
    deskripsi: "Alas meja anti-slip tahan air untuk keyboard dan mouse.",
    gambar: makeSvgDataUrl("Desk Mat XL", "#0d9488", "#042f2e")
  },
  {
    id: 5,
    nama: "Tumbler Insulated 600ml",
    harga: 165000,
    kategori: "Aksesoris",
    deskripsi: "Menjaga suhu kopi atau air tetap stabil hingga berjam-jam.",
    gambar: makeSvgDataUrl("Tumbler", "#d97706", "#451a03")
  },
  {
    id: 6,
    nama: "Oversized Tee Grid Edition",
    harga: 129000,
    kategori: "Fashion",
    deskripsi: "Kaos katun combed 24s dengan potongan boxy modern.",
    gambar: makeSvgDataUrl("Tee Grid", "#db2777", "#4c0519")
  }
];

const categories = ["Semua", "Elektronik", "Fashion", "Aksesoris"];
let activeCategory = "Semua";

const categoryButtonsEl = document.getElementById("categoryButtons");
const productGridEl = document.getElementById("productGrid");
const resultInfoEl = document.getElementById("resultInfo");

function formatRupiah(value) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0
  }).format(value);
}

function renderCategoryButtons() {
  categoryButtonsEl.innerHTML = "";

  for (let i = 0; i < categories.length; i += 1) {
    const category = categories[i];
    const btn = document.createElement("button");
    btn.type = "button";
    btn.className = `filter-btn ${category === activeCategory ? "active" : ""}`;
    btn.textContent = category;
    btn.addEventListener("click", () => {
      activeCategory = category;
      renderCategoryButtons();
      renderProducts();
    });
    categoryButtonsEl.appendChild(btn);
  }
}

function getFilteredProducts() {
  if (activeCategory === "Semua") {
    return products;
  }
  return products.filter((item) => item.kategori === activeCategory);
}

// 1b. Menampilkan produk di halaman dengan looping
function renderProducts() {
  const list = getFilteredProducts();
  productGridEl.innerHTML = "";

  for (let i = 0; i < list.length; i += 1) {
    const item = list[i];

    const card = document.createElement("article");
    card.className = "product-card";

    const img = document.createElement("img");
    img.src = item.gambar;
    img.alt = item.nama;

    const body = document.createElement("div");
    body.className = "product-body";

    const tag = document.createElement("span");
    tag.className = "category-tag";
    tag.textContent = item.kategori;

    const title = document.createElement("h2");
    title.textContent = item.nama;

    const desc = document.createElement("p");
    desc.textContent = item.deskripsi;

    const price = document.createElement("div");
    price.className = "price";
    price.textContent = formatRupiah(item.harga);

    body.append(tag, title, desc, price);
    card.append(img, body);
    productGridEl.appendChild(card);
  }

  resultInfoEl.textContent = `Menampilkan ${list.length} produk (${activeCategory})`;
}

renderCategoryButtons();
renderProducts();
