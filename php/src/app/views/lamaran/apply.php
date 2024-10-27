<?php

use app\core\Application;

include_once Application::$BASE_PATH . '/../app/views/components/navbar.php';

extract($data);

?>

<div class="card">
    <div class="job-card-header">
        <h3>Lamar Pekerjaan</h3>
    </div>
    <form id="form-update" class="form" action="/submit" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label class="form-label" for="cv">File CV (dalam bentuk PDF)</label>
            <input type="file" id="cv" name="file[]" accept=".pdf" required>
            <label class="form-error" id="form-error-cv"></label>
        </div>

        <div class="form-group">
            <label class="form-label" for="video">File video perkenalan (opsional, dalam bentuk MP4)</label>
            <input type="file" id="video" name="file[]" accept=".mp4" required>
            <label class="form-error" id="form-error-video"></label>
        </div>

        <button type="submit" id="form-submit-btn" class="save-btn">Simpan Perubahan</button>
    </form>
</div>

<dialog id="confirmation-modal">
    <div class="card modal-container">
        <h2>Konfirmasi</h2>
        <p>Apakah anda yakin melamar pekerjaan ini?</p>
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

<script defer src="/js/update.js"></script>
<script defer src="/js/form-handler.js"></script>