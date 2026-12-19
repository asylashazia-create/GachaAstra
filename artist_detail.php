<?php
require __DIR__ . '/config/config.php';

$db = new Database();

// id artist dari alamat
$id_artist = (int) ($_GET['id'] ?? 0);

$hasil = $db->sql("SELECT id_artist, username, foto_profil, bio, kontak, status_commission
                   FROM artists WHERE id_artist = $id_artist");

// kalau artist tidak ditemukan, kembali ke daftar artist
if (!$hasil) {
    header('Location: artist.php');
    exit;
}

$artist = $hasil[0];

$karya = $db->sql("SELECT a.id_karya, a.judul_karya, a.deskripsi, a.gambar, c.nama_kategori
                   FROM artworks a
                   LEFT JOIN categories c ON c.id_kategori = a.id_kategori
                   WHERE a.id_artist = $id_artist
                   ORDER BY a.id_karya DESC");

$layanan = $db->sql("SELECT nama_layanan, keterangan, harga
                     FROM layanan
                     WHERE id_artist = $id_artist
                     ORDER BY harga ASC");

$foto = !empty($artist['foto_profil'])
    ? 'assets/img/artists/' . htmlspecialchars($artist['foto_profil'])
    : 'assets/img/admin.jpg';

$open = ($artist['status_commission'] === 'open');
?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Gacha Astra | Artist</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        // Applications with their own theming opt out of AdminLTE's color mode
        // entirely, here as well as in the bundle.
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        // Mirror the precedence in color-mode.ts: the visitor's stored choice
        // wins, then a theme this page declared itself, then the OS preference.
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        // Flag values computed here, so the bundle does not mistake them for a
        // theme the page declared and stop following the OS preference.
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->


    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource-variable/source-sans-3@5.3.1/index.css"
      integrity="sha256-xFoR/UzWc6ck+vYpOq9FttDuD1GEBjJhDK+PoqvBAlk="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <style>
      .app-sidebar { background: linear-gradient(180deg, #03195b 0%, #0b2cb1 100%) !important; }
      .sidebar-menu .nav-link.active { background:#3781fc !important; color:#fff !important; }
      .brand-text { color:#cbe9fd; font-size:1.25rem; letter-spacing:.5px; text-shadow:0 0 10px rgba(55,129,252,.8); }
      .app-header { background: linear-gradient(90deg, #03195b, #0b2cb1 50%, #1951fc) !important; border-bottom: 1px solid #3781fc; }
      .app-header .nav-link, .app-header .navbar-nav .nav-link i { color: #cbe9fd !important; }
    </style>

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="btn btn-outline-light btn-sm" href="login.php">Login</a>
        </li>
      </ul>
    </div>
  </nav>

  <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="index.php" class="brand-link">
        <i class="bi bi-stars brand-text"></i>
        <span class="brand-text fw-bold">Gacha Astra</span>
      </a>
    </div>
    <div class="sidebar-wrapper">
      <nav class="mt-2" aria-label="Main navigation">
        <ul class="nav sidebar-menu flex-column" id="navigation">
          <li class="nav-item">
            <a href="index.php" class="nav-link">
              <span class="nav-icon star-icon">✧</span><p>Beranda</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="artist.php" class="nav-link active">
              <span class="nav-icon star-icon">✦</span><p>Artist</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

      <!--begin::App Main-->
        <main class="app-main">
        <!--begin::App Content Header-->

        <section class="ga-hero py-4">
          <div class="container">
            <div class="row align-items-center g-3">
              <div class="col-auto">
                <img src="<?= $foto ?>" class="rounded-circle shadow"
                     style="width:120px; height:120px; object-fit:cover"
                     alt="<?= htmlspecialchars($artist['username']) ?>">
              </div>
              <div class="col">
                <h1 class="fw-bold fs-2 mb-1"><?= htmlspecialchars($artist['username']) ?></h1>
                <span class="badge <?= $open ? 'bg-success' : 'bg-secondary' ?> mb-2">
                  Commission <?= htmlspecialchars($artist['status_commission']) ?>
                </span>
                <?php if (!empty($artist['bio'])): ?>
                  <p class="mb-1"><?= nl2br(htmlspecialchars($artist['bio'])) ?></p>
                <?php endif; ?>
                <?php if (!empty($artist['kontak'])): ?>
                  <?php $kontak = $artist['kontak']; ?>
                  <?php if (preg_match('#^https?://#i', $kontak)): ?>
                    <a href="<?= htmlspecialchars($kontak) ?>" target="_blank" rel="noopener noreferrer"
                       class="btn btn-outline-light btn-sm">
                      <i class="bi bi-chat-dots"></i> Hubungi Artist
                    </a>
                  <?php else: ?>
                    <p class="mb-0"><i class="bi bi-chat-dots"></i> <?= htmlspecialchars($kontak) ?></p>
                  <?php endif; ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </section>

        <div class="container py-4">

          <!-- Layanan & Harga -->
          <div class="card mb-4">
            <div class="card-header">
              <h3 class="card-title">Layanan &amp; Harga ✦</h3>
            </div>
            <div class="card-body p-0">
              <?php if (empty($layanan)): ?>
                <p class="p-3 mb-0">Artist ini belum menambahkan layanan.</p>
              <?php else: ?>
                <table class="table table-striped mb-0">
                  <thead>
                    <tr>
                      <th>Layanan</th>
                      <th>Deskripsi</th>
                      <th style="width:160px">Harga</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($layanan as $l): ?>
                      <tr>
                        <td><?= htmlspecialchars($l['nama_layanan']) ?></td>
                        <td><?= htmlspecialchars($l['keterangan'] ?? '') ?></td>
                        <td>Rp <?= number_format((int) $l['harga'], 0, ',', '.') ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              <?php endif; ?>
            </div>
          </div>

          <!-- Karya -->
          <h4 class="mb-3">Karya ✧</h4>
          <?php if (empty($karya)): ?>
            <p>Belum ada karya.</p>
          <?php else: ?>
            <div class="row g-3">
              <?php foreach ($karya as $k): ?>
                <div class="col-6 col-md-4 col-lg-3">
                  <div class="card ga-card h-100">
                    <img src="assets/img/artworks/<?= htmlspecialchars($k['gambar']) ?>"
                         class="card-img-top"
                         alt="<?= htmlspecialchars($k['judul_karya']) ?>"
                         data-bs-toggle="modal"
                         data-bs-target="#modalKarya<?= (int) $k['id_karya'] ?>">
                    <div class="card-body p-2">
                      <h6 class="mb-0"><?= htmlspecialchars($k['judul_karya']) ?></h6>
                      <small class="text-muted"><?= htmlspecialchars($k['nama_kategori'] ?? '-') ?></small>
                    </div>
                  </div>
                </div>

                <div class="modal fade" id="modalKarya<?= (int) $k['id_karya'] ?>" tabindex="-1">
                  <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title"><?= htmlspecialchars($k['judul_karya']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <img src="assets/img/artworks/<?= htmlspecialchars($k['gambar']) ?>"
                             class="img-fluid rounded w-100 mb-3" alt="">
                        <p class="mb-1"><strong>Kategori:</strong> <?= htmlspecialchars($k['nama_kategori'] ?? '-') ?></p>
                        <?php if (!empty($k['deskripsi'])): ?>
                          <p class="mb-0"><?= nl2br(htmlspecialchars($k['deskripsi'])) ?></p>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

        </div>

    <!--end::App Content-->
  </main>
      <!--end::App Main-->

        <footer class="app-footer text-center">
          <strong>© Gacha Astra</strong>
        </footer>

        <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
          scrollbarTheme: 'os-theme-light',
          scrollbarAutoHide: 'leave',
          scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function () {
          const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
          const isMobile = window.innerWidth <= 992;
          if (sidebarWrapper && globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && !isMobile) {
            OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
              scrollbars: {
                theme: Default.scrollbarTheme,
                autoHide: Default.scrollbarAutoHide,
                clickScroll: Default.scrollbarClickScroll,
              },
            });
          }
        });
      </script>

      <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!--begin::Color Mode Toggle-->
    <!-- The light/dark/auto switcher ships in adminlte.js as the ColorMode
     module (since 4.1) — no page script needed. Only the no-flash snippet
     in <head> stays inline, because it must run before first paint. -->
    <!--end::Color Mode Toggle-->

    <!-- OPTIONAL SCRIPTS -->

    <!--end::Script-->
  <script type="module" src="https://static.cloudflareinsights.com/beacon.min.js/vce701823e78c4301a35b7e07294d87301792088814092" integrity="sha512-UKNk8GbxkABxKcXYuLkO16EleLGUkcvJWtpSNmExE0Too3ZaFAxTscNWEc1OdAv5/BikHawapSCaiD2XCmp+Bw==" data-cf-beacon='{"version":"2024.11.0","token":"2437d112162f4ec4b63c3ca0eb38fb20","r":1,"spa":2}' crossorigin="anonymous"></script>
</body>
  <!--end::Body-->
</html>
