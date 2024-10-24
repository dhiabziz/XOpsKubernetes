<div class="auth-container">
    <div class="auth-header">
        <h2 class="auth-title">Daftar</h2>
        <p class="auth-description">Jelajahi dunia kerja di LinkinPurry.</p>
    </div>
    <form action="/login" method="POST">
        <div class="auth-input">
            <div class="input-group">
                <label for="email">Email</label>
                <input type="text" id="username" name="username" placeholder="Email" required>
                <label class="form-error" id="form-error-username"></label>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <label class="form-error" id="form-error-password"></label>
            </div>
        </div>
        <button type="submit" class="auth-btn">Masuk</button>
    </form>
</div>