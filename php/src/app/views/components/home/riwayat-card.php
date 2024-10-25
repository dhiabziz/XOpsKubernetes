<?php

$result = '';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';     

if (empty($data)) {
    $result = $result . "<div class='job__empty'>Tidak ada lowongan yang tersedia!</div></div>";
    return $result;
}

foreach ($data as $lowongan)
{
    $lowonganId = $lowongan['lowongan_id'];
    $jobTitle = $lowongan['posisi'];
    $company = $lowongan['nama']; 
    $createdAt = $lowongan['created_at'];
    $locationType = $lowongan['jenis_lokasi'];
    $jobType = $lowongan['jenis_pekerjaan'];
    $status = $lowongan['status'];

    $html = <<<"EOT"
    <a href="lowongan/$lowonganId">
        <div class="job-card">
            <img class="company-logo" src="assets/icons/user.png">
            <div class="job-info">
                <h3 class="job-title">$jobTitle</h3>
                <p class="job-company">$company</p>
                <div class="tags home-job-tags">
                    <span class="tag">$jobType</span>
                    <span class="tag">$locationType</span>
                    <span class="tag">Status: $status</span>
                </div>
                <p class="created-at">Diposting pada $createdAt</p>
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

    $html .= "</div></a>";
    $result = $result . $html;
}

echo $result;

?>