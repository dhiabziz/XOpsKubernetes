<?php

$result = '';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';     

if (empty($data)) {
    $result = $result . "<div class='job__empty'>Tidak ada lowongan yang tersedia!</div></div>";
    return $result;
}

foreach ($data as $lowongan)
{
    $jobTitle = $lowongan['jobTitle'];
    $company = $lowongan['company'];
    $createdAt = $lowongan['createdAt'];
    $locationType = $lowongan['locationType'];
    $jobType = $lowongan['jobType'];

    $html = <<<"EOT"
    <div class="job-card">
        <img class="company-logo" src="assets/icons/user.png">
        <div class="job-info">
            <h3 class="job-title">$jobTitle</h3>
            <p class="company">$company</p>
            <p class="location-type">$jobType, $locationType</p>
            <p class="created-at">$createdAt</p>
        </div>'
EOT;

    if ($role === 'company') {
        $html .= <<<"EOT"
            <div class="edit-lowongan-container">
                <button class="btn">✎ Edit</button>
                <button class="btn delete">🗑 Hapus</button>
            </div>
EOT;
    }

    $html .= "</div>";
    $result = $result . $html;
}

echo $result;

?>