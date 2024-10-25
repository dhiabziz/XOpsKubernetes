<?php

$result = '';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';     

foreach ($data as $lowongan)
{
    $user_id = $lowongan['user_id'];
    $email = $lowongan['email'];
    $password = $lowongan['password'];
    $role = $lowongan['role'];
    $nama = $lowongan['nama'];

    $html = <<<"EOT"

        <div class="job-card">
            <img class="company-logo" src="assets/icons/user.png">
            <div class="job-info">
                <h3 class="job-title">$nama</h3>
                <p class="job-company">Email: $email</p>
                <p class="job-company">Role: $role</p>
            </div>'
EOT;

    $html .= "</div></a>";
    $result = $result . $html;
}

echo $result;

?>