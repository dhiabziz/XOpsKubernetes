<div class="auth-container">
    <div class="auth-header">
        <h2 class="auth-title">Masuk</h2>
        <p class="auth-description">Jelajahi dunia kerja di LinkinPurry.</p>
    </div>
    <form class="auth-form" id="login-form" action="/login" method="POST">
        <div class="auth-input">
            <div class="input-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" placeholder="Email" required>
                <label class="form-error" id="form-error-email"></label>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <label class="form-error" id="form-error-password"></label>
            </div>
        </div>
        <label class="form-error form-error-auth" id="form-error-auth"></label>
        <button type="submit" class="auth-btn">Masuk</button>
    </form>
</div>
<script defer src="/js/form-handler.js"></script>
<script defer src="/js/login.js"></script>