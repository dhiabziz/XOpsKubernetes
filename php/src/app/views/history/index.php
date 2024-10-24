<?php

use app\core\Application;

include_once Application::$BASE_PATH . '/../app/views/components/navbar.php';

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';

?>

<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="history.css"> <!-- Ensure the path is correct -->
</head>
<body>
  
<div class="home-container">
    <div class="job-result" id="job-result">
        <div class="job-container" id="job-container">
            <div class="joblist-header">
                <h2>Riwayat Lamaran <?= $role === 'company' ? 'yang Anda buka' : 'untuk Anda'?></h2>
                <p>Telusuri lowongan yang sudah kamu lamar <?= $role === 'company' ? 'Anda buka' : 'tersedia'?> di LinkinPurry</p>
            </div>
            <div class="job-cards" id="job-cards">
                <?php include_once Application::$BASE_PATH . '/../app/views/components/home/riwayat-card.php'; ?>
            </div>
        </div>
    </div>
    
    <div id="loading" class="loading-container">
        <p id="loading-text">Memuat konten...</p>
    </div>
</div>

<script defer src="/js/history.js"></script>
</body>
</html>

