<?php

use app\core\Application;

include_once Application::$BASE_PATH . '/../app/views/components/navbar.php';
include_once Application::$BASE_PATH . '/../app/views/components/home/lowongan-card.php';

?>
<div class="home-container">
    <?php echo lowonganCard($data); ?>
    <div id="loading" class="loading-container">
        <p>Memuat konten...</p>
    </div>
</div>


