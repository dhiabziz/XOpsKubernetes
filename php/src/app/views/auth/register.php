<div class = "register-container">
    <h2>Register</h2>
    <form action="/register", method="POST">
        <div class="input-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="input-group">
            <label for="phonenumber">Nomor Telepon</label>
            <input type="tel" id="phonenumber" name="phonenumber" required>
        </div>
        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="checkbox">
            <input type="checkbox" id="remember" name="remember">
            <span>Ingat Saya!</span>
        </div>
        <button type="submit" class="register-btn">Daftar</button>
    </form>
</div>