<?php

$result = '';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';     

if (empty($data)) {
    return;
}

foreach ($data as $lowongan)
{
    $lowonganId = $lowongan['lowonganId'];
    $jobTitle = $lowongan['jobTitle'];
    $company = $lowongan['company'];
    $createdAt = $lowongan['createdAt'];
    $locationType = ucfirst($lowongan['locationType']);
    $jobType = ucfirst($lowongan['jobType']);

    if (isset($lowongan['status'])) {
        $status = ucfirst($lowongan['status']);
    }

    $html = <<<"EOT"
        <div class="job-card">
            <div class="job-flex" style="display:flex;">
            <a class="lowongan-link" href="lowongan/$lowonganId">
            <img class="company-logo" src="assets/icons/user.png">
            <div class="job-info">
                <h3 class="job-title">$jobTitle</h3>
                <p class="job-company">$company</p>
                <div class="tags home-job-tags">
                    <span class="tag">$jobType</span>
                    <span class="tag">$locationType</span>
                </div>
                <p class="created-at">Diposting pada $createdAt</p>
            </div>
            
EOT;

    if (isset($status)) {
        $html .= <<<"EOT"
            <div class="status">$status
            </div>
EOT;
    }

    $html .= '</a>';

    if ($role === 'company') {
        $html .= <<<"EOT"
            <div class="edit-lowongan-container">
                <a href="lowongan/$lowonganId/edit">
                    <button class="btn">✎ Edit</button>
                </a>
                <button class="btn delete" id="$lowonganId">🗑 Hapus</button>
            </div>
EOT;
    }

    $html .= "</div></div>";
    $result = $result . $html;
}

echo $result;

?>