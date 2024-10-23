<?php

use app\core\Application;

include_once Application::$BASE_PATH . '/../app/views/components/navbar.php';

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';

?>
<div class="card">
    <div class="company-logo">
        <img src="/assets/icons/user.png">
    </div>
    <div class="job-card-header">  
        <div class="job-details">
        <h2>Lead Software Engineer</h2>
        <p class="company-name">Microsoft <span>• Post terakhir diubah pada 18 Oktober 2021</span></p>
        <div class="tags">
            <span class="tag">Hybrid</span>
            <span class="tag">Full-time</span>
            <span class="tag">Remote</span>
        </div>
        </div>
    </div>
    <div class="action-container">
        <div class="cta-container">
            <button class="nav__btn apply-btn">
                <svg class="apply-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#0073b1">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier"><g id="Interface / External_Link"><path id="Vector" d="M10.0002 5H8.2002C7.08009 5 6.51962 5 6.0918 5.21799C5.71547 5.40973 5.40973 5.71547 5.21799 6.0918C5 6.51962 5 7.08009 5 8.2002V15.8002C5 16.9203 5 17.4801 5.21799 17.9079C5.40973 18.2842 5.71547 18.5905 6.0918 18.7822C6.5192 19 7.07899 19 8.19691 19H15.8031C16.921 19 17.48 19 17.9074 18.7822C18.2837 18.5905 18.5905 18.2839 18.7822 17.9076C19 17.4802 19 16.921 19 15.8031V14M20 9V4M20 4H15M20 4L13 11" stroke="#0073b1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></g></g>
                </svg>
                Lamar
            </button>
        </div>
        <span>Diposting pada 18 Oktober 2021</span>
    </div>
</div>
<div class="card">
    <div class="job-card-header">  
        <h3>Lampiran</h3>
    </div>
    <div class="job-activity attachment-container">
        <div class="attachment">
            <img class="attachment-icon" src="/assets/icons/pdf-icon.png" alt="">
            <a class="attachment-file" href="">CV.pdf</a>
        </div>
        <div class="attachment">
            <img class="attachment-icon" src="/assets/icons/mp4-icon.png" alt="">
            <a class="attachment-file" href="">Video Perkenalan.pdf</a>
        </div>
    </div>
</div>
<div class="card">
    <div class="job-card-header">  
        <h3>Status: <span class="apply-status">Accepted</span></h3>
    </div>
    <div class="job-activity">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </div>
</div>
<div class="card">
    <div class="job-card-header">  
        <h3>Tentang Lowongan</h3>
    </div>
    <div class="job-activity">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </div>
</div>

<!-- <script defer src="/js/home.js"></script> -->