<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Depot Telur 36 - Toko Sembako</title>
    <meta
      name="description"
      content="Depot Telur 36 menyediakan telur segar, beras, minyak, gula, paket hemat, dan kebutuhan sembako harian."
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Anton&family=Barlow+Condensed:wght@700;800;900&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('templatemo-620-compression-style.css') }}" />
  </head>
  <body>
    <!-- Global Header -->
    <header class="global-header">
      <a href="#" class="logo">
        <span class="logo__name"
          >Depot Telur <span class="logo__accent">36</span></span
        >
        <span class="logo__tagline">Barang Unggulan</span>
      </a>
      <button
        class="mobile-menu-toggle"
        type="button"
        data-mobile-menu-toggle
        aria-label="Buka menu"
        aria-expanded="false"
      >
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M4 7h16M4 12h16M4 17h16" />
        </svg>
      </button>
      <nav class="nav">
        <a href="#work">Produk</a>
        <a href="#pesan">Pesan</a>
        <a href="#about-us">Tentang Kami</a>
        <a href="#keunggulan">Keunggulan</a>
        <a href="#contact">Kontak</a>
      </nav>
      <div class="nav-actions auth-menu" data-auth-actions>
        <button
          class="auth-menu__toggle"
          type="button"
          aria-label="Buka menu akun"
          aria-expanded="false"
          data-auth-menu-toggle
        >
          <span class="auth-menu__icon" aria-hidden="true"></span>
        </button>
        <div class="auth-menu__dropdown">
          <a href="{{ route('login') }}">Login</a>
          <a href="{{ route('register') }}">Daftar</a>
        </div>
      </div>
    </header>

    <!-- The Track -->
    <main
      class="track"
      role="region"
      aria-label="Produk Unggulan Depot Telur 36"
    >
      <!-- Panel 01 -->
      <article class="panel" data-featured-product="telur">
        <div class="panel__bg">
          <img
            src="{{ asset('images/Telur.jpg') }}"
            alt="Produk unggulan Depot Telur 36"
            loading="eager"
          />
        </div>
        <span class="panel__index">01 / 05</span>
        <h2 class="spine">Telur</h2>
        <div class="details">
          <p class="details__category">Produk Unggulan</p>
          <h3 class="details__title">Telur<br />Segar</h3>
          <p class="details__description">
            Telur segar untuk kebutuhan rumah tangga, warung makan, katering,
            dan stok jualan harian.
          </p>
          <a href="{{ route('customer.pesanan.create') }}" class="btn-view">
            Pesan Sekarang
            <svg
              viewBox="0 0 14 14"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M1 7h12M8 2l5 5-5 5"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="square"
              />
            </svg>
          </a>
        </div>
      </article>

      <!-- Panel 02 -->
      <article class="panel" data-featured-product="beras">
        <div class="panel__bg">
          <img
            src="{{ asset('images/Beras.jpg') }}"
            alt="Beras untuk kebutuhan sembako harian"
            loading="lazy"
          />
        </div>
        <span class="panel__index">02 / 05</span>
        <h2 class="spine">Beras</h2>
        <div class="details">
          <p class="details__category">Kebutuhan Pokok</p>
          <h3 class="details__title">Beras<br />Pilihan</h3>
          <p class="details__description">
            Beras pilihan untuk masak harian, tersedia beberapa ukuran sesuai
            kebutuhan keluarga atau usaha.
          </p>
          <a href="{{ route('customer.pesanan.create') }}" class="btn-view">
            Pesan Sekarang
            <svg
              viewBox="0 0 14 14"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M1 7h12M8 2l5 5-5 5"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="square"
              />
            </svg>
          </a>
        </div>
      </article>

      <!-- Panel 03 -->
      <article class="panel" data-featured-product="minyak">
        <div class="panel__bg">
          <img
            src="{{ asset('images/Minyak.jpg') }}"
            alt="Minyak goreng untuk kebutuhan dapur"
            loading="lazy"
          />
        </div>
        <span class="panel__index">03 / 05</span>
        <h2 class="spine">Minyak</h2>
        <div class="details">
          <p class="details__category">Dapur Harian</p>
          <h3 class="details__title">Minyak<br />Goreng</h3>
          <p class="details__description">
            Minyak goreng kemasan untuk memasak sehari-hari, cocok untuk rumah,
            warung, and usaha makanan.
          </p>
          <a href="{{ route('customer.pesanan.create') }}" class="btn-view">
            Pesan Sekarang
            <svg
              viewBox="0 0 14 14"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M1 7h12M8 2l5 5-5 5"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="square"
              />
            </svg>
          </a>
        </div>
      </article>

      <!-- Panel 04 -->
      <article class="panel" data-featured-product="gula">
        <div class="panel__bg">
          <img
            src="{{ asset('images/Gula.jpg') }}"
            alt="Gula pasir untuk kebutuhan rumah tangga"
            loading="lazy"
          />
        </div>
        <span class="panel__index">04 / 05</span>
        <h2 class="spine">Gula</h2>
        <div class="details">
          <p class="details__category">Bahan Pokok</p>
          <h3 class="details__title">Gula<br />Pasir</h3>
          <p class="details__description">
            Gula pasir untuk kebutuhan dapur, minuman, kue, dan stok warung
            dengan harga yang bersahabat.
          </p>
          <a href="{{ route('customer.pesanan.create') }}" class="btn-view">
            Pesan Sekarang
            <svg
              viewBox="0 0 14 14"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M1 7h12M8 2l5 5-5 5"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="square"
              />
            </svg>
          </a>
        </div>
      </article>

      <!-- Panel 05 -->
      <article class="panel" data-featured-product="paket">
        <div class="panel__bg">
          <img
            src="{{ asset('images/Paket.jpg') }}"
            alt="Paket hemat sembako Depot Telur 36"
            loading="lazy"
          />
        </div>
        <span class="panel__index">05 / 05</span>
        <h2 class="spine">Paket</h2>
        <div class="details">
          <p class="details__category">Paket Belanja</p>
          <h3 class="details__title">Paket<br />Sembako</h3>
          <p class="details__description">
            Paket sembako praktis berisi kebutuhan pokok pilihan untuk stok
            rumah, kos, atau bantuan keluarga.
          </p>
          <a href="{{ route('customer.pesanan.create') }}" class="btn-view">
            Pesan Sekarang
            <svg
              viewBox="0 0 14 14"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M1 7h12M8 2l5 5-5 5"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="square"
              />
            </svg>
          </a>
        </div>
      </article>
    </main>

    <section
      class="product-market"
      id="work"
      aria-labelledby="product-market-title"
    >
      <div class="product-market__inner">
        <div class="product-market__header">
          <div>
            <p class="section-label">Katalog Produk</p>

            <p class="product-market__summary">
              Pilih kebutuhan harian dari rak Depot Telur 36, lalu hubungi toko
              untuk konfirmasi pesanan.
            </p>
          </div>
        </div>
        <div class="product-carousel">
          <div class="product-viewport">
            <div class="product-track" data-product-track>
              <div class="product-page">
                <article class="product-card product-card--loading">
                  <div class="product-card__image"></div>
                  <div class="product-card__body">
                    <p class="product-card__name">Memuat produk...</p>
                    <p class="product-card__meta">
                      Harga mengikuti tabel barang
                    </p>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </div>
        <div class="product-market__nav" aria-label="Halaman katalog produk">
          <button
            class="product-market__arrow"
            type="button"
            data-product-prev
            aria-label="Produk sebelumnya"
          >
            &lsaquo;
          </button>
          <div class="product-market__pages" data-product-pages>
            <button
              class="product-market__page is-active"
              type="button"
              data-product-page-button="0"
              aria-current="page"
            >
              1
            </button>
          </div>
          <button
            class="product-market__arrow"
            type="button"
            data-product-next
            aria-label="Produk berikutnya"
          >
            &rsaquo;
          </button>
        </div>
      </div>
    </section>

    <section class="order-flow" id="pesan" aria-labelledby="order-flow-title">
      <div class="order-flow__inner">
        <div>
          <p class="section-label">Cara Pesan</p>
          <h2 id="order-flow-title" class="section-title">
            Dari pilih produk sampai pesanan siap diambil.
          </h2>
        </div>
        <ol class="order-flow__steps">
          <li>
            <img
              class="order-flow__image"
              src="{{ asset('images/CekStok.jpg') }}"
              alt="Pilih produk Depot Telur 36"
            />
            <div>
              <span>Login atau daftar</span>
              Masuk ke akun pelanggan, lalu buka katalog dan pilih produk yang
              ingin dipesan.
            </div>
          </li>
          <li>
            <img
              class="order-flow__image"
              src="{{ asset('images/Konfirmasi.jpg') }}"
              alt="Upload bukti pembayaran Depot Telur 36"
            />
            <div>
              <span>Bayar dan upload bukti</span>
              Scan QRIS di halaman pesanan, isi jumlah dan catatan, lalu upload
              bukti pembayaran sebelum mengirim pesanan.
            </div>
          </li>
          <li>
            <img
              class="order-flow__image"
              src="{{ asset('images/AmbilPesanan.jpg') }}"
              alt="Ambil pesanan di Depot Telur 36"
            />
            <div>
              <span>Tunggu konfirmasi admin</span>
              Admin mengecek pembayaran dan stok, mengubah status pesanan, lalu
              pesanan bisa diambil saat sudah siap.
            </div>
          </li>
        </ol>
      </div>
    </section>

    <section class="about-us" id="about-us" aria-labelledby="about-us-title">
      <div class="about-us__inner">
        <p class="about-us__label">Tentang Kami</p>
        <h2 id="about-us-title" class="about-us__title">Depot Telur 36</h2>
        <div class="about-us__grid">
          <div class="about-us__media" aria-label="Foto Depot Telur 36">
            <img
              class="about-us__image about-us__image--main"
              src="{{ asset('images/Toko1.jpeg') }}"
              alt="Tampilan toko Depot Telur 36"
            />
            <div class="about-us__thumbs">
              <img
                class="about-us__image"
                src="{{ asset('images/Toko2.jpeg') }}"
                alt="Produk dan suasana Depot Telur 36"
              />
              <img
                class="about-us__image"
                src="{{ asset('images/Toko3.jpeg') }}"
                alt="Rak barang Depot Telur 36"
              />
              <img
                class="about-us__image"
                src="{{ asset('images/Toko4.jpeg') }}"
                alt="Stok sembako Depot Telur 36"
              />
            </div>
          </div>
          <div class="about-us__content">
            <p>
              Kami mengutamakan stok yang rapi, harga yang mudah dicek, dan
              pelayanan yang ramah. Pembeli bisa melihat produk unggulan di
              halaman utama, membuka katalog produk lain, lalu langsung
              menghubungi toko untuk cek harga terbaru atau melakukan pemesanan.
            </p>
            <ul class="about-us__list">
              <li>
                Telur segar tersedia untuk pembelian kiloan, tray, dan bulir.
              </li>
              <li>
                Sembako pokok seperti beras, minyak, gula, mie, dan bumbu dapur.
              </li>
              <li>
                Paket hemat untuk kebutuhan bulanan, warung, atau acara
                keluarga.
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section
      class="store-highlights"
      id="keunggulan"
      aria-labelledby="store-highlights-title"
    >
      <div class="store-highlights__inner">
        <div class="store-highlights__intro">
          <p class="section-label">Kenapa Depot Telur 36</p>
        </div>
        <div class="store-highlights__grid">
          <div class="store-highlight">
            <img
              class="store-highlight__image"
              src="{{ asset('images/StokRutin.jpg') }}"
              alt="Stok rutin Depot Telur 36"
            />
            <h3>Stok Rutin</h3>
            <p>
              Telur dan sembako pokok dicek berkala supaya pembeli tidak perlu
              bolak-balik tanya barang kosong.
            </p>
          </div>
          <div class="store-highlight">
            <img
              class="store-highlight__image"
              src="{{ asset('images/TransparanPrice.jpg') }}"
              alt="Harga mudah dicek di Depot Telur 36"
            />
            <h3>Harga Mudah Dicek</h3>
            <p>
              Customer bisa cek harga terbaru lewat kontak toko sebelum datang
              atau sebelum pesan banyak.
            </p>
          </div>
          <div class="store-highlight">
            <img
              class="store-highlight__image"
              src="{{ asset('images/CocokBisnis.jpg') }}"
              alt="Belanja stok untuk usaha di Depot Telur 36"
            />
            <h3>Cocok Buat Usaha</h3>
            <p>
              Siap melayani kebutuhan rumah, warung, katering, dan pembelian
              stok rutin dalam jumlah lebih besar.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Global Footer -->
    <footer class="global-footer">
      <p class="footer__credit">Depot Telur 36 &copy; 2026</p>
      <p class="footer__scroll-hint">Belanja harian lebih cepat</p>
    </footer>

    <!-- ===========================================
         MODALS — CSS-only via :target
         =========================================== -->

    <!-- Contact Modal -->
    <div id="contact" class="modal-overlay">
      <a href="#" class="modal__close" aria-label="Close">&times;</a>
      <div class="modal__content">
        <p class="modal__label">Pemesanan</p>
        <h2 class="modal__heading">Hubungi<br />Kami</h2>
        <p class="modal__text">
          Mau cek harga telur, tanya stok sembako, atau pesan paket hemat?
          Hubungi Depot Telur 36 lewat kontak di bawah.
        </p>
        <hr class="modal__divider" />
        <div class="modal__contact-grid">
          <div class="modal__contact-item">
            <p class="modal__contact-label">WhatsApp</p>
            <p class="modal__contact-value">
              <a
                href="https://wa.me/6281280119875?text=Halo%2C%20saya%20ingin%20pesan%20Produk"
                >0812-8011-9875</a
              >
            </p>
          </div>
          <div class="modal__contact-item">
            <p class="modal__contact-label">Telepon</p>
            <p class="modal__contact-value">
              <a href="tel:+6281280119875">0812-8011-9875</a>
            </p>
          </div>
          <div class="modal__contact-item">
            <p class="modal__contact-label">Jam Buka</p>
            <p class="modal__contact-value">08.00 - 21.00 WIB</p>
          </div>
          <div class="modal__contact-item">
            <p class="modal__contact-label">Lokasi</p>
            <p class="modal__contact-value">Depot Telur 36</p>
          </div>
        </div>
      </div>
    </div>
    <script>
      window.API_PRODUK_URL = "{{ url('/api/produk') }}";
      window.API_SESSION_URL = "{{ url('/api/session') }}";
    </script>
    <script src="{{ asset('templatemo-620-compression-script.js') }}?v={{ time() }}"></script>
  </body>
</html>
