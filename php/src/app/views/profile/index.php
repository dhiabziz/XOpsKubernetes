<?php

use app\core\Application;

include_once Application::$BASE_PATH . '/../app/views/components/navbar.php';

extract($data);

?>

<div class="card">
    <div class="job-card-header">
        <h3>Edit Profil</h3>
    </div>
    <form id="form-update" class="form" action="/submit" method="POST">
        <div class="form-group">
            <label class="form-label" for="username">Nama</label>
            <input type="text" id="username" name="username" value="<?= $nama ?>" required>
            <label class="form-error" id="form-error-username"></label>
        </div>

        <div class="form-group">
            <label class="form-label" for="location">Lokasi</label>
            <input type="text" id="location" name="location" value="<?= $lokasi ?>" required>
            <label class="form-error" id="form-error-location"></label>
        </div>

        <div class="form-group">
            <label class="form-label" for="editor-container">Tentang Perusahaan</label>
            <div class="editor-container">
                <div id="quillEditor">
                </div>
            </div>
            <textarea name="deskripsi" style="display:none" id="hiddenArea"></textarea>
        </div>

        <button type="submit" id="form-submit-btn" class="save-btn">Simpan Perubahan</button>
    </form>
</div>

<dialog id="confirmation-modal">
    <div class="card modal-container">
        <h2>Konfirmasi</h2>
        <p>Apakah anda yakin ingin mengubah profil perusahaan?</p>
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

<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script src="/js/quill.js"></script>
<script defer src="/js/update.js"></script>
<script defer src="/js/form-handler.js"></script>