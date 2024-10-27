<?php

use app\core\Application;

include_once Application::$BASE_PATH . '/../app/views/components/navbar.php';

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';
$hasMoreContent = (count($data) >= 5);

?>
<div class="home-container">
    <?php if ($role === 'company') { ?>
        <a href="/lowongan/create" class="create-link">
            <button class="add-job">
                + Tambah Lowongan
            </button>
        </a>
    <?php } ?>
    <div class="job-result" id="job-result">
        <div class="job-container" id="job-container">
            <div class="joblist-header">
                <h2>Lowongan pekerjaan <?= $role === 'company' ? 'yang Anda buka' : 'untuk Anda'?></h2>
                <p>Telusuri lowongan pekerjaan yang <?= $role === 'company' ? 'Anda buka' : 'tersedia'?> di LinkinPurry</p>
            </div>
            <div class="job-cards" id="job-cards">
                <?php include_once Application::$BASE_PATH . '/../app/views/components/home/lowongan-card.php'; ?>
            </div>
        </div>
    </div>
    
    <div id="loading" class="loading-container">
        <p id="loading-text"><?= $hasMoreContent ? 'Memuat konten...' : 'Tidak ada lagi lowongan yang tersedia' ?></p>
    </div>
</div>
<dialog id="confirmation-modal">
    <div class="card modal-container">
        <h2>Konfirmasi</h2>
        <p>Apakah anda yakin ingin menghapus lowongan?</p>
        <div class="controls">
            <button id="close-btn">
                Tidak
            </button>
            <button id="confirm-btn">
                Iya
            </button>
        </div>
    </div>
</dialog>

<script defer src="/js/util.js"></script>
<script defer src="/js/home.js"></script>