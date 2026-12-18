<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102c3b">
    <title>User Management | Local REST API</title>
    <link rel="icon" href="data:,">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars(APP_BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css">
    <script src="<?= htmlspecialchars(APP_BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/js/script.js" defer></script>
</head>
<body data-base-url="<?= htmlspecialchars(APP_BASE_URL, ENT_QUOTES, 'UTF-8') ?>">
    <div class="app-shell">
        <aside class="sidebar" aria-label="Navigasi utama">
            <a class="brand" href="#top" aria-label="Userbase beranda">
                <span class="brand-mark">u<span>.</span></span>
                <span class="brand-name">userbase<span>LOCAL API</span></span>
            </a>

            <div class="nav-label">WORKSPACE</div>
            <nav class="main-nav">
                <a class="nav-link is-active" href="#directory" aria-current="page">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link" href="#directory">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.8 20a6.2 6.2 0 0 1 12.4 0M16 5.2a3.5 3.5 0 0 1 0 6.8m1.3 2.1a5.5 5.5 0 0 1 3.9 5.3"/></svg>
                    <span>Pengguna</span>
                    <span class="nav-count" id="sidebar-count">0</span>
                </a>
                <a class="nav-link" href="#api-note">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m8 8-4 4 4 4m8-8 4 4-4 4m-2-11-4 14"/></svg>
                    <span>REST API</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="connection-card">
                    <span class="connection-indicator"></span>
                    <div><strong>Local workspace</strong><small>PHP · MySQL · JSON</small></div>
                </div>
                <div class="profile-row">
                    <div class="profile-avatar">SMK</div>
                    <div class="profile-copy"><strong>Administrator</strong><small>Local environment</small></div>
                    <span class="profile-dots" aria-hidden="true">•••</span>
                </div>
            </div>
        </aside>

        <main class="main-content" id="top">
            <header class="topbar">
                <div class="breadcrumbs"><span>Workspace</span><span class="breadcrumb-slash">/</span><strong>Users</strong></div>
                <div class="topbar-right"><span class="live-dot"></span><span>Database connection</span><span class="topbar-status">LOCAL</span></div>
            </header>

            <section class="page-heading" id="directory">
                <div>
                    <div class="eyebrow"><span class="eyebrow-line"></span> DIRECTORY <span class="eyebrow-muted">/ 01</span></div>
                    <h1>User management<span class="heading-period">.</span></h1>
                    <p class="heading-copy">Kelola data pengguna dan pantau koleksi API lokal Anda.</p>
                </div>
                <div class="heading-date"><span class="date-marker"></span> LOCAL DATASET</div>
            </section>

            <section class="stats-grid" aria-label="Statistik pengguna">
                <article class="stat-card stat-card-primary">
                    <div class="stat-top"><span>Total pengguna</span><span class="stat-icon stat-icon-light"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.8 20a6.2 6.2 0 0 1 12.4 0m.8-13.8a3.5 3.5 0 0 1 0 6.8m1.3 2.1a5.5 5.5 0 0 1 3.9 5.3"/></svg></span></div>
                    <div class="stat-value" id="total-users">—</div>
                    <div class="stat-foot"><span class="stat-pulse"></span> Tersimpan di database lokal</div>
                </article>
                <article class="stat-card">
                    <div class="stat-top"><span>Ditampilkan</span><span class="stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16M4 10h16M4 15h10M4 20h7"/></svg></span></div>
                    <div class="stat-value" id="visible-users">—</div>
                    <div class="stat-foot">Maksimal 15 data per halaman</div>
                </article>
                <article class="stat-card stat-card-accent">
                    <div class="stat-top"><span>Halaman aktif</span><span class="stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5zM8 4v16m4-11h4m-4 4h4"/></svg></span></div>
                    <div class="stat-value"><span id="current-page">1</span><span class="stat-divider">/</span><span class="stat-total" id="total-pages">1</span></div>
                    <div class="stat-foot">Daftar pengguna</div>
                </article>
            </section>

            <section class="directory-section" aria-labelledby="directory-title">
                <div class="section-heading">
                    <div><div class="section-kicker">DATA MANAGEMENT</div><h2 id="directory-title">Semua pengguna</h2></div>
                    <div class="section-actions">
                        <button class="button button-outline" id="import-button" type="button">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 15V3m0 0L7.5 7.5M12 3l4.5 4.5M4 14v5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5"/></svg>
                            <span>Import API</span>
                        </button>
                        <button class="button button-primary" id="add-button" type="button">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span>Tambah user</span>
                        </button>
                    </div>
                </div>

                <div class="table-toolbar">
                    <label class="search-box" for="search-input">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                        <input id="search-input" type="search" placeholder="Cari nama, username, email, kota..." autocomplete="off">
                        <kbd>⌘ K</kbd>
                    </label>
                    <span class="table-context"><span class="context-dot"></span> Semua data</span>
                </div>

                <div class="table-frame">
                    <table class="users-table">
                        <thead><tr><th class="id-column">NO / ID</th><th>NAMA</th><th>USERNAME</th><th>EMAIL</th><th>ALAMAT</th><th class="action-column">ACTION</th></tr></thead>
                        <tbody id="users-body"><tr><td class="table-message" colspan="6"><span class="loader"></span> Memuat data pengguna...</td></tr></tbody>
                    </table>
                    <div class="mobile-table-hint">Geser tabel ke samping untuk melihat seluruh kolom</div>
                </div>

                <div class="table-footer">
                    <p class="range-copy" id="range-copy">Memuat data...</p>
                    <nav class="pagination" id="pagination" aria-label="Pagination"></nav>
                </div>
            </section>

            <footer class="page-footer" id="api-note">
                <span><span class="footer-mark">u.</span> USERBASE <span class="footer-separator">/</span> LOCAL REST API</span>
                <span>JSONPlaceholder <span class="footer-arrow">↗</span> MySQL</span>
            </footer>
        </main>
    </div>

    <dialog class="user-dialog" id="user-dialog" aria-labelledby="dialog-title">
        <form class="user-form" id="user-form">
            <div class="dialog-header">
                <div><div class="section-kicker" id="dialog-kicker">NEW RECORD</div><h2 id="dialog-title">Tambah pengguna</h2></div>
                <button class="icon-button" id="close-dialog" type="button" aria-label="Tutup dialog" title="Tutup">×</button>
            </div>
            <input id="user-id" type="hidden">
            <div class="form-grid">
                <label class="form-field form-field-wide"><span>Nama lengkap</span><input name="name" maxlength="100" required autocomplete="name" placeholder="Contoh: Andi Pratama"></label>
                <label class="form-field"><span>Username</span><input name="username" maxlength="100" required autocomplete="username" placeholder="andi.pratama"></label>
                <label class="form-field"><span>Email</span><input name="email" type="email" maxlength="150" required autocomplete="email" placeholder="andi@email.com"></label>
                <div class="form-divider">ALAMAT</div>
                <label class="form-field"><span>Street</span><input name="street" maxlength="255" required placeholder="Nama jalan"></label>
                <label class="form-field"><span>Suite</span><input name="suite" maxlength="255" required placeholder="Nomor / unit"></label>
                <label class="form-field"><span>Kota</span><input name="city" maxlength="255" required autocomplete="address-level2" placeholder="Nama kota"></label>
                <label class="form-field"><span>Zipcode</span><input name="zipcode" maxlength="255" required autocomplete="postal-code" placeholder="Kode pos"></label>
            </div>
            <div class="dialog-actions">
                <button class="button button-outline" id="cancel-dialog" type="button">Batal</button>
                <button class="button button-primary" id="save-button" type="submit"><span>Simpan pengguna</span></button>
            </div>
        </form>
    </dialog>

    <div class="toast-region" id="toast-region" aria-live="polite" aria-atomic="true"></div>
</body>
</html>