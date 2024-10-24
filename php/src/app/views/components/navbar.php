<?php

$navLinks = [
    "Beranda" => "/",
];

$currentPath = $_SERVER['REQUEST_URI'] ? $_SERVER['REQUEST_URI'] : '/';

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
                <input type="text" class="search-input" id="search-input" placeholder="<?php echo ($role === 'company') ? 'Lowongan Anda' : 'Nama posisi' ?>">
            </div>

            <button class="nav__btn" id="search-btn">Cari</button>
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
            <button class="btn logout-btn">Keluar</button>
        <?php } else {?>
            <div class="auth-container">
                <a href="/login">
                    <button class="btn">Masuk</button>
                </a>
                <a href="/register">
                    <button class="btn">Daftar</button>
                </a>
            </div>
        <?php }?>
    </nav>
</div>

<?php if ($currentPath === '/') {?>
    <div class="filter-container">
        <div class="dropdown">
            <button class="filter-button" onClick="toggleDropdown('job-type-dropdown')">
                Jenis pekerjaan
                <span class="arrow-down">&#x25BC;</span>
            </button>
            <div id="job-type-dropdown" class="dropdown-content">
                <label><input type="checkbox" value="Full-time"> Full-time</label>
                <label><input type="checkbox"> Part-time</label>
                <label><input type="checkbox"> Internship</label>
                <div class="dropdown-button">
                    <button class="btn">Filter</button>
                </div>
            </div>
        </div>
        <div class="dropdown">
            <button class="filter-button" onClick="toggleDropdown('location-type-dropdown')">
                Tipe lokasi
                <span class="arrow-down">&#x25BC;</span>
            </button>
            <div id="location-type-dropdown" class="dropdown-content">
                <label><input type="checkbox"> On-site</label>
                <label><input type="checkbox"> Hybrid</label>
                <label><input type="checkbox"> Remote</label>
                <div class="dropdown-button">
                    <button class="btn">Filter</button>
                </div>
            </div>
        </div>
        <div class="dropdown">
            <button class="filter-button" onClick="toggleDropdown('date-dropdown')">
                Waktu diposting
                <span class="arrow-down">&#x25BC;</span>
            </button>
            <div id="date-dropdown" class="dropdown-content"> 
                <label><input type="radio" name="date" value="asc"> Terurut menaik</label>
                <label><input type="radio" name="date" value="desc"> Terurut menurun</label>
                <div class="dropdown-button">
                    <button class="btn">Urutkan</button>
                </div>
            </div>
        </div>
    </div>
<?php }?>

<?php if ($currentPath === '/history') {?>
    <div class="filter-container">
        <div class="dropdown">
            <button class="filter-button" onClick="toggleDropdown('job-type-dropdown')">
                Jenis pekerjaan
                <span class="arrow-down">&#x25BC;</span>
            </button>
            <div id="job-type-dropdown" class="dropdown-content">
                <label><input type="checkbox" value="Full-time"> Full-time</label>
                <label><input type="checkbox"> Part-time</label>
                <label><input type="checkbox"> Internship</label>
                <div class="dropdown-button">
                    <button class="btn">Filter</button>
                </div>
            </div>
        </div>
        <div class="dropdown">
            <button class="filter-button" onClick="toggleDropdown('location-type-dropdown')">
                Tipe lokasi
                <span class="arrow-down">&#x25BC;</span>
            </button>
            <div id="location-type-dropdown" class="dropdown-content">
                <label><input type="checkbox"> On-site</label>
                <label><input type="checkbox"> Hybrid</label>
                <label><input type="checkbox"> Remote</label>
                <div class="dropdown-button">
                    <button class="btn">Filter</button>
                </div>
            </div>
        </div>
        <div class="dropdown">
            <button class="filter-button" onClick="toggleDropdown('date-dropdown')">
                Waktu diposting
                <span class="arrow-down">&#x25BC;</span>
            </button>
            <div id="date-dropdown" class="dropdown-content"> 
                <label><input type="radio" name="date" value="asc"> Terurut menaik</label>
                <label><input type="radio" name="date" value="desc"> Terurut menurun</label>
                <div class="dropdown-button">
                    <button class="btn">Urutkan</button>
                </div>
            </div>
        </div>
    </div>
<?php }?>
</header>