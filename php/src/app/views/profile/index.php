<?php

use app\core\Application;

include_once Application::$BASE_PATH . '/../app/views/components/navbar.php';

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';

?>
<div class="home-container">
    <div class="job-result" id="job-result">
        <div class="job-container" id="job-container">
            <div class="joblist-header">
                <h2>Profile Anda</h2>
            </div>
            <div class="job-cards" id="job-cards">
                <?php include_once Application::$BASE_PATH . '/../app/views/components/home/profile-card.php'; ?>
            </div>
        </div>
    </div>
    
</div>

<script defer src="/js/profile.js"></script>