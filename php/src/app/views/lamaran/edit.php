<div class="card">
    <div class="job-card-header">  
        <h3>Ubah Status Lamaran</h3>
    </div>
    <form id="form-update" class="form" action="/submit" method="POST">
        <div class="form-group">
            <label class="form-label" for="status">Status Lamaran</label>
            <select id="status" name="status" default="waiting">
                <option value="waiting">Waiting</option>
                <option value="accepted">Accepted</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="editor-container">Alasan Status</label>
            <div class="editor-container">
                <div id="quillEditor">
                </div>
            </div>
            <textarea name="status_reason" style="display:none" id="hiddenArea"></textarea>
        </div>

        <button type="submit" id="form-submit-btn" class="save-btn">Simpan Perubahan</button>
    </form>
</div>

<dialog id="confirmation-modal">
    <div class="card modal-container">
        <h2>Konfirmasi</h2>
        <p>Apakah anda yakin ingin mengubah status lamaran?</p>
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