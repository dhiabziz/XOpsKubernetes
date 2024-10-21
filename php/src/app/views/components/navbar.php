<?php

$navLinks = [
    "Beranda" => "/",
];

$hasLoggedIn = !empty($_SESSION['username']);
$role = $hasLoggedIn ? $_SESSION['role'] : 'guest';

if ($role === 'jobseeker') {
    $navLinks["Riwayat"] = "/history";
    $navLinks["Profil"] = "/profile";
}
elseif ($role === 'company') {
    $navLinks["Profil"] = "/profile";
}

function isNavActive($url) {
    $currentUrl = $_SERVER['REQUEST_URI'];
    return $currentUrl === $url;
}

?>

<header class="header">
    <nav class="nav container">
        <div class="nav__left">
            <img src="favicon.ico" href="index.html" class="nav__logo" />

            <div class="search-container">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.63-5.11A7.5 7.5 0 1110.75 3.75a7.5 7.5 0 017.5 7.5z"/>
                </svg>
                <input type="text" class="search-input" placeholder="<?php echo ($role === 'company') ? 'Lowongan Anda' : 'Nama posisi' ?>">
            </div>

            <button class="nav__btn">Cari</button>
        </div>

        <ul class="nav__list">
        <?php foreach ($navLinks as $nav => $link) {?>
            <li class="nav__item <?= isNavActive($link) ? 'nav__active' : ''?>">
                <a href="<?= $link ?>" class="nav__link">
                    <img class="nav__icon" src="assets/icons<?= $link === '/' ? '/home' : $link ?>.png">
                    <?= $nav ?>
                </a>
            </li>
        <?php }?>
        </ul>

        <?php if ($hasLoggedIn) {?>
            <button class="nav__btn">Keluar</button>
        <?php } else {?>
            <div class="auth-container">
                <button class="nav__btn">Masuk</button>
                <button class="nav__btn">Daftar</button>
            </div>
        <?php }?>
    </nav>
</div>

<?php if ($role !== 'company') {?>
    <div class="filter-container">
        <button class="filter-button">
            Jenis pekerjaan
            <span class="arrow-down">&#x25BC;</span>
        </button>
        <button class="filter-button">
            Tipe lokasi
            <span class="arrow-down">&#x25BC;</span>
        </button>
        <button class="filter-button">
            Waktu diposting
            <span class="arrow-down">&#x25BC;</span>
        </button>
    </div>
<?php }?>
</header>