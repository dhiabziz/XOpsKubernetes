
<div class="register-container">
    <h2>Register</h2>
    <form id="registerForm" action="/register" method="POST">
        <div class="input-group">
            <label for="email">Email</label>
            <input
 type="email" id="email" name="email" required>
        </div>
        
        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <div class="input-group">
            <label for="confirmPassword">Confirm Password</label>
            <input type="password" id="confirmPassword" name="confirmPassword" required>
        </div>
        
        <div class="input-group">
            <label for="role">Role</label>
            <select id="role" name="role" required onchange="toggleFormFields()">
                <option value="jobseeker">Jobseeker</option>
                <option value="company">Company</option>
            </select>
        </div>

        <div id="jobseekerFields">
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username">
            </div>
        </div>

        <div id="companyFields" style="display: none;">
            <div class="input-group">
                <label for="companyName">Company Name</label>
                <input type="text" id="companyName" name="companyName">
            </div>
            <div class="input-group">
                <label for="location">Location</label>
                <input type="text" id="location" name="location">
            </div>
            <div class="input-group">
                <label for="about">About</label>
                <textarea id="about" name="about"></textarea>
            </div>
        </div>

        <div class="checkbox">
            <input type="checkbox" id="remember" name="remember">
            <span>Ingat Saya!</span>
        </div>
        <button type="submit" class="register-btn">Daftar</button>
    </form>
</div>

<script>
    function toggleFormFields() {
        var role = document.getElementById("role").value;
        var jobseekerFields = document.getElementById("jobseekerFields");
        var companyFields = document.getElementById("companyFields");

        if (role === "jobseeker") {
            jobseekerFields.style.display = "block";
            companyFields.style.display = "none";
        } else {
            jobseekerFields.style.display = "none";
            companyFields.style.display = "block";
        }
    }
</script>
