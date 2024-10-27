<?php
$currentUrl = $_SERVER['REQUEST_URI'];
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';
?>
<div class="auth-container">
    <div class="auth-header">
        <h2 class="auth-title">Daftar</h2>
        <p class="auth-description">Mulai jelajahi dunia kerja di LinkinPurry.</p>
    </div>
    <form class="auth-form" id="register-form" action="/register" method="POST">
        <div class="auth-input step">
            <div class="register-role-prompt">Ingin mendaftar sebagai apa?</div>
            <button class="auth-btn role-btn" id="register-jobseeker" name="role" value="jobseeker">Jobseeker</button>
            <button class="auth-btn role-btn" id="register-company" name="role" value="company">Company</button>
        </div>
        <div class="auth-input step" style="display:none;">
            <div class="input-group">
                <label for="username">Nama</label>
                <input type="text" id="username" name="username" placeholder="Nama" required>
                <label class="form-error" id="form-error-username"></label>
            </div>
            <div class="input-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" placeholder="Email" required>
                <label class="form-error" id="form-error-email"></label>
            </div>
            <button type="submit" class="auth-btn prev-btn">Sebelumnya</button>
            <button type="submit" class="auth-btn next-btn">Selanjutnya</button>
        </div>
        <div class="auth-input step" style="display: none;">
            <div class="input-group">
                <label for="Password">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="Kata Sandi" required>
                <label class="form-error" id="form-error-password"></label>
            </div>
            <div class="input-group" >
                <label for="confirm-password">Konfirmasi Kata Sandi</label>
                <input type="password" id="confirm-password" name="confirm-password" placeholder="Konfirmasi Kata Sandi" required>
                <label class="form-error" id="form-error-confirm-password"></label>
            </div>
            <button type="submit" class="auth-btn prev-btn">Sebelumnya</button>
            <?php if ($role === 'jobseeker') { ?>
            <button type="submit" class="auth-btn next-btn">Selanjutnya</button>
            <?php } else { ?>
            <button type="submit" class="auth-btn next-btn" id="confirm-register">Masuk</button>
            <?php } ?>
        </div>
        <div class="auth-input step" style="display: none;">
            <div class="input-group">
                <label for="location">Lokasi</label>
                <input type="text" id="location" name="location" placeholder="Lokasi" required>
                <label class="form-error" id="form-error-location"></label>
            </div>
            <div class="input-group">
                <label for="password">Tentang Perusahaan</label>
                <input type="text" id="about" name="about" placeholder="Tentang Perusahaan" required>
                <label class="form-error" id="form-error-about"></label>
            </div>
            <button type="submit" class="auth-btn prev-btn">Sebelumnya</button>
            <button type="submit" class="auth-btn next-btn">Masuk</button>
        </div>
    </form>
</div>
<script defer src="/js/form-handler.js"></script>
<script defer src="/js/register.js"></script>