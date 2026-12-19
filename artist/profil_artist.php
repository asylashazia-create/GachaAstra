<?php
session_start();

if (($_SESSION['role'] ?? '') !== 'artist') {
    header('Location: ../login.php');
    exit;
}

require __DIR__ . '/../config/config.php';

$db = new Database();
$id_artist = (int) $_SESSION['id'];

$pesan = '';

// data artist saat ini (dipakai juga untuk cek foto lama)
$artist = $db->sql("SELECT username, foto_profil, bio, kontak, status_commission, tanggal_daftar FROM artists WHERE id_artist = $id_artist")[0];

if (isset($_POST['simpan'])) {
    $username = trim($_POST['username'] ?? '');
    $bio      = trim($_POST['bio'] ?? '');
    $kontak   = trim($_POST['kontak'] ?? '');
    $status   = (($_POST['status_commission'] ?? '') === 'open') ? 'open' : 'close';

    // cek username tidak dipakai artist lain
    $sudah_dipakai = false;
    foreach ($db->show('artists') as $a) {
        if ((int) $a['id_artist'] !== $id_artist && strcasecmp($a['username'], $username) === 0) {
            $sudah_dipakai = true;
            break;
        }
    }

    if ($username === '') {
        $pesan = 'Username wajib diisi.';
    } elseif ($sudah_dipakai) {
        $pesan = 'Username sudah dipakai artist lain.';
    } else {
        $data = [
            'username'          => $username,
            'bio'               => $bio,
            'kontak'            => $kontak,
            'status_commission' => $status,
        ];

        $file      = $_FILES['foto_profil'] ?? null;
        $error     = false;
        $nama_baru = '';

        // foto bersifat opsional
        if ($file && $file['error'] === UPLOAD_ERR_OK) {
            $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

            if (!in_array($ext, $allowed, true) || @getimagesize($file['tmp_name']) === false) {
                $pesan = 'File harus berupa gambar (jpg, png, webp, gif).';
                $error = true;
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                $pesan = 'Ukuran foto maksimal 5 MB.';
                $error = true;
            } else {
              $folder = __DIR__ . '/../assets/img/artists/';
                if (!is_dir($folder)) {
                    mkdir($folder, 0777, true);
                }
                $nama_baru = 'artist_' . $id_artist . '_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], __DIR__ . '/../assets/img/artists/' . $nama_baru)) {
                    $data['foto_profil'] = $nama_baru;
                } else {
                    $pesan = 'Gagal mengunggah foto.';
                    $error = true;
                }
            }
        }

        if (!$error) {
            $db->save('artists', $data, ['id_artist' => $id_artist]);
            $_SESSION['username'] = $username;

            // hapus foto lama kalau diganti
            if ($nama_baru !== '' && !empty($artist['foto_profil'])) {
                $path_lama = __DIR__ . '/../assets/img/artists/' . basename($artist['foto_profil']);
                if (is_file($path_lama)) {
                    unlink($path_lama);
                }
            }

            header('Location: profil_artist.php?ok=1');
            exit;
        }
    }
}

$total_karya = (int) $db->sql("SELECT COUNT(*) AS total FROM artworks WHERE id_artist = $id_artist")[0]['total'];

$foto = !empty($artist['foto_profil'])
    ? '../assets/img/artists/' . htmlspecialchars($artist['foto_profil'])
    : '../assets/img/admin.jpg'; // gambar cadangan kalau belum ada foto
?>


<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Gacha Astra | Profil Artist</title>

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
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <style>
      .app-sidebar { background: linear-gradient(180deg, #03195b 0%, #0b2cb1 100%) !important; }
      .sidebar-menu .nav-link.active { background:#3781fc !important; color:#fff !important; }
      .brand-text { color:#cbe9fd; font-size:1.25rem; letter-spacing:.5px; text-shadow:0 0 10px rgba(55,129,252,.8); }

      .app-header {
        background: linear-gradient(90deg, #03195b, #0b2cb1 50%, #1951fc) !important;
        border-bottom: 1px solid #3781fc;
      }

      .app-header .nav-link,
      .app-header .navbar-nav .nav-link i,
      .app-header .user-menu span {
        color: #cbe9fd !important;
      }

      .app-header .nav-link:hover {
        color: #fff !important;
      }

      .info-box-icon.bg-dashboard { background:#0b2cb1 !important; color:#fff !important; }
      .info-box-icon.bg-kategori { background:#03195b !important; color:#fff !important; }
      .info-box-icon.bg-artist { background:#0b2cb1 !important; color:#fff !important; }
      .info-box-icon.bg-web { background:#03195b !important; color:#fff !important; }

    </style>

</head>

  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">

      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
            </li>
          </ul>
          
          <ul class="navbar-nav ms-auto">

            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a
                class="nav-link"
                href="#"
                data-lte-toggle="fullscreen"
                aria-label="Toggle fullscreen"
              >
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::Color Mode Toggle (#6010)-->
            <li class="nav-item dropdown">
              <a
                class="nav-link"
                href="#"
                id="bd-theme"
                aria-label="Toggle color scheme"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
              </a>
              <ul
                class="dropdown-menu dropdown-menu-end"
                aria-labelledby="bd-theme"
                style="--bs-dropdown-min-width: 8rem"
              >
                <li>
                  <button
                    type="button"
                    class="dropdown-item d-flex align-items-center"
                    data-bs-theme-value="light"
                    aria-pressed="false"
                  >
                    <i class="bi bi-sun-fill me-2"></i>
                    Light
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button
                    type="button"
                    class="dropdown-item d-flex align-items-center"
                    data-bs-theme-value="dark"
                    aria-pressed="false"
                  >
                    <i class="bi bi-moon-fill me-2"></i>
                    Dark
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button
                    type="button"
                    class="dropdown-item d-flex align-items-center active"
                    data-bs-theme-value="auto"
                    aria-pressed="true"
                  >
                    <i class="bi bi-circle-half me-2"></i>
                    Auto
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
              </ul>
            </li>
            <!--end::Color Mode Toggle-->

            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                  src="<?= $foto ?>"
                  class="user-image rounded-circle shadow"
                  style="object-fit:cover"
                  alt="Admin"
                />
                <span class="d-none d-xl-inline"><?= htmlspecialchars($artist['username']) ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!--begin::User Image-->
                <li class="user-header text-bg-primary">
                  <img
                    src="<?= $foto ?>"
                    class="rounded-circle shadow"
                    style="object-fit:cover"
                    alt="Admin"
                  />
                  <p>
                    <?= htmlspecialchars($artist['username']) ?>
                  </p>
                </li>
                <!--end::User Image-->
                
                <!--begin::Menu Footer-->
                <li class="user-footer">
                  <a href="profil_artist.php" class="btn btn-outline-primary">Profil</a>
                  <a href="../logout.php" class="btn btn-outline-danger float-end">Logout</a>
                </li>
                <!--end::Menu Footer-->
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="dashboard_artist.php" class="brand-link">

            <!--begin::Brand Text-->
            <i class="bi bi-stars brand-text"></i>
            <span class="brand-text fw-bold">Gacha Astra</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            
            <ul class="nav sidebar-menu flex-column" id="navigation">
              <li class="nav-item">
                <a href="dashboard_artist.php" class="nav-link">
                  <span class="nav-icon star-icon">✧</span><p>Dashboard</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="profil_artist.php" class="nav-link active">
                  <span class="nav-icon star-icon">✦</span><p>Profil</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="karya_artist.php" class="nav-link">
                  <span class="nav-icon star-icon">✧</span><p>Karya Saya</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="layanan_artist.php" class="nav-link">
                  <span class="nav-icon star-icon">✦</span><p>Layanan &amp; Harga</p>
                </a>
              </li>
            </ul>

          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->
      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->

        <div class="app-content-header">
          <div class="container-fluid">
            <h1 class="mb-0 fs-3">Profil Saya ✦</h1>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">

            <?php if ($pesan !== ''): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
            <?php endif; ?>

            <?php if (isset($_GET['ok'])): ?>
              <div class="alert alert-success">Profil berhasil disimpan.</div>
            <?php endif; ?>

            <div class="row">

              <!-- Kartu ringkasan -->
              <div class="col-md-4">
                <div class="card text-center">
                  <div class="card-body">
                    <img src="<?= $foto ?>" id="previewFoto"
                         style="width:140px; height:140px; object-fit:cover"
                         class="rounded-circle shadow mb-3" alt="Foto profil">

                    <h4 class="mb-1"><?= htmlspecialchars($artist['username']) ?></h4>

                    <?php if ($artist['status_commission'] === 'open'): ?>
                      <span class="badge text-bg-success">Commission Open</span>
                    <?php else: ?>
                      <span class="badge text-bg-secondary">Commission Close</span>
                    <?php endif; ?>

                    <hr>
                    <p class="mb-1"><strong><?= $total_karya ?></strong> karya</p>
                    <small class="text-muted">
                      Bergabung <?= date('d M Y', strtotime($artist['tanggal_daftar'])) ?>
                    </small>
                  </div>
                </div>
              </div>

              <!-- Form edit profil -->
              <div class="col-md-8">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Edit Profil</h3>
                  </div>

                  <form method="POST" enctype="multipart/form-data">
                    <div class="card-body">

                      <label class="form-label">Username</label>
                      <input type="text" name="username" class="form-control mb-3"
                             value="<?= htmlspecialchars($artist['username']) ?>" required>

                      <label class="form-label">Bio <small class="text-muted">(opsional)</small></label>
                      <textarea name="bio" class="form-control mb-3" rows="4"><?= htmlspecialchars($artist['bio'] ?? '') ?></textarea>

                      <label class="form-label">Kontak <small class="text-muted">(IG / Twitter / WA, opsional)</small></label>
                      <input type="text" name="kontak" class="form-control mb-3"
                             value="<?= htmlspecialchars($artist['kontak'] ?? '') ?>">

                      <label class="form-label">Status Commission</label>
                      <select name="status_commission" class="form-select mb-3">
                        <option value="open"  <?= $artist['status_commission'] === 'open'  ? 'selected' : '' ?>>Open</option>
                        <option value="close" <?= $artist['status_commission'] === 'close' ? 'selected' : '' ?>>Close</option>
                      </select>

                      <label class="form-label">Foto Profil <small class="text-muted">(kosongkan jika tidak diganti)</small></label>
                      <input type="file" name="foto_profil" id="inputFoto" class="form-control" accept="image/*">

                    </div>

                    <div class="card-footer text-end">
                      <button type="submit" name="simpan" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Simpan Profil
                      </button>
                    </div>
                  </form>
                </div>
              </div>

            </div>
          </div>
        </div>

    <!--end::App Content-->
  </main>
      <!--end::App Main-->

      <footer class="app-footer"></footer>

    </div>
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
    <script src="../assets/js/adminlte.js"></script>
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
