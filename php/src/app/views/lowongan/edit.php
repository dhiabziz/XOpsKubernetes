<?php

use app\core\Application;

include_once Application::$BASE_PATH . '/../app/views/components/navbar.php';

extract($data);

?>

<div class="card">
    <div class="job-card-header">  
        <h3><?= isset($lowongan) ? 'Edit Lowongan' : 'Tambah Lowongan' ?></h3>
    </div>
    <form id="form-update" class="form" action="/submit" method="POST">
        <div class="form-group">
            <label class="form-label" for="posisi">Nama Pekerjaan</label>
            <input type="text" id="posisi" name="posisi" value="<?= isset($lowongan) ? $lowongan['posisi'] : '' ?>" required>
            <label class="form-error" id="form-error-posisi"></label>
        </div>

        <div class="form-group">
            <label class="form-label" for="is_open">Status Lowongan</label>
            <select id="is_open" name="is_open" default="<?= isset($lowongan) ? $lowongan['is_open'] : ''?>">
                <option value="1">Dibuka</option>
                <option value="0">Ditutup</option>
            </select>
        </div>

        <div class="form-group-column">
            <div class="form-group">
                <label class="form-label" for="jenis_pekerjaan">Jenis Pekerjaan</label>
                <select id="jenis_pekerjaan" name="jenis_pekerjaan" default="<?= isset($lowongan) ? $lowongan['jenis_pekerjaan'] : ''?>">
                    <option value="full-time">Full-time</option>
                    <option value="part-time">Part-time</option>
                    <option value="internship">Internship</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="locationType">Jenis Lokasi</label>
                <select id="jenis_lokasi" name="jenis_lokasi" default="<?= isset($lowongan) ? $lowongan['jenis_lokasi'] : ''?>">
                    <option value="on-site">On-site</option>
                    <option value="hybrid">Hybrid</option>
                    <option value="remote">Remote</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="editor-container">Deskripsi</label>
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
        <p>Apakah anda yakin ingin mengubah lowongan?</p>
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