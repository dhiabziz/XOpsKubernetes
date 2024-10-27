<?php

use app\core\Application;

include_once Application::$BASE_PATH . '/../app/views/components/navbar.php';

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';
$currentUrl = $_SERVER['REQUEST_URI'];

extract($data);

?>
<div class="card">
    <div class="company-logo">
        <img src="/assets/icons/user.png">
    </div>
    <div class="job-card-header">  
        <div class="job-details">
            <h2><?= $lowongan['posisi'] ?></h2>
            <p class="company-name"><?= $company['nama'] ?><span> • <?= $companyDetails['lokasi'] ?></span></p>
            <div class="tags">
                <span class="tag"><?= ucfirst($lowongan['jenis_lokasi']) ?></span>
                <span class="tag"><?= ucfirst($lowongan['jenis_pekerjaan']) ?></span>
                <span class="tag"><?= $lowongan['is_open'] ? 'Dibuka' : 'Ditutup' ?></span>
            </div>
        </div>
    </div>
    <div class="action-container">
        <?php if ($role === 'jobseeker' && $lowongan['is_open'] && !isset($lamaran)) {?>
        <div class="cta-container">
            <a href="<?= $currentUrl ?>/apply">
            <button class="nav__btn apply-btn">
                <svg class="apply-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#0073b1">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier"><g id="Interface / External_Link"><path id="Vector" d="M10.0002 5H8.2002C7.08009 5 6.51962 5 6.0918 5.21799C5.71547 5.40973 5.40973 5.71547 5.21799 6.0918C5 6.51962 5 7.08009 5 8.2002V15.8002C5 16.9203 5 17.4801 5.21799 17.9079C5.40973 18.2842 5.71547 18.5905 6.0918 18.7822C6.5192 19 7.07899 19 8.19691 19H15.8031C16.921 19 17.48 19 17.9074 18.7822C18.2837 18.5905 18.5905 18.2839 18.7822 17.9076C19 17.4802 19 16.921 19 15.8031V14M20 9V4M20 4H15M20 4L13 11" stroke="#0073b1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></g></g>
                </svg>
                Lamar
            </button>
            </a>
        </div>
        <?php } elseif ($role === 'company' && $lowongan['company_id'] === $_SESSION['user_id']) {?>
        <div class="edit-lowongan-container">
            <a href="/lowongan/<?= $lowongan['lowongan_id'] ?>/edit">
                <button class="btn">✎ Edit</button>
            </a>
            <button id="delete-lowongan" class="btn delete">🗑 Hapus</button>
        </div>
        <?php }?>
        <div class="lowongan-date-details">
            <span>Diposting pada: <?= $lowongan['created_at'] ?></span>
            <span>Terakhir diubah: <?= $lowongan['updated_at'] ?></span>
        </div>
    </div>
</div>
<?php if ($role === 'jobseeker' && isset($lamaran)) {?>
<div class="card">
    <div class="job-card-header">  
        <h3>Lampiran</h3>
    </div>
    <div class="job-activity attachment-container">
        <a class="attachment-file" href="/<?= $lamaran['cv_path'] ?>">
            <div class="attachment">
                <img class="attachment-icon" src="/assets/icons/pdf-icon.png" alt="">
                <?= basename($lamaran['cv_path']) ?>
            </div>
        </a>
        <?php if (isset($lamaran['video_path'])) {?>
        <a class="attachment-file" href="/<?= $lamaran['video_path'] ?>">
            <div class="attachment">
                <img class="attachment-icon" src="/assets/icons/mp4-icon.png" alt="">
                <?= basename($lamaran['video_path']) ?>
            </div>
        </a>
        <?php } ?>
    </div>
</div>
<div class="card">
    <div class="job-card-header">  
        <h3>Status: <span class="apply-status"><?= ucfirst($lamaran['status']) ?></span></h3>
    </div>
    <div class="job-activity">
        <?= $lamaran['status_reason'] ?>
    </div>
</div>
<?php } elseif ($role === 'company') { ?>
<div class="card">
    <div class="job-card-header">  
        <h3>Daftar Lamaran</h3>
    </div>
    <div class="job-activity attachment-container">
        <?php if (isset($lamaran)) { ?>
            <?php foreach ($lamaran as $row) { ?>
                <a class="attachment-file" href="<?= $currentUrl . '/lamaran/' . $row['user_id'] ?>">
                <div class="attachment">
                    <img class="attachment-icon" src="/assets/icons/user.png" alt="">
                    <?= $row['nama'] ?>
                    <h3><span class="apply-status"><?= ucfirst($row['status']) ?></span></h3>
                </div>
                </a>
            <?php } ?>
        <?php } else {?>
            <div class="job-description">
                (empty)
            </div>
        <?php } ?>
    </div>
</div>
<?php } ?>
<div class="card">
    <div class="job-card-header">  
        <h3>Tentang Lowongan</h3>
    </div>
    <div class="job-activity">
        <div class="job-description">
            <?= html_entity_decode($lowongan['deskripsi']) ?>
        </div>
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
<script defer src="/js/update.js"></script>
<script defer src="/js/form-handler.js"></script>