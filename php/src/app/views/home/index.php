<?php

use app\core\Application;

include_once Application::$BASE_PATH . '/../app/views/components/navbar.php';

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';

?>
<div class="home-container">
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
        <p id="loading-text">Memuat konten...</p>
    </div>
</div>

<script defer src="/js/home.js"></script>