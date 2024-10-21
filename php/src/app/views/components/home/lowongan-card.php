<?php

function lowonganCard($data)
{
    $result = '
        <div class="job-container" id="job-container">
            <div class="joblist-header">
                <h2>Lowongan pekerjaan untuk Anda</h2>
                <p>Telusuri lowongan pekerjaan yang tersedia di LinkinPurry</p>
            </div>';
            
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

        $html = <<<"EOT"
        <div class="job-card">
            <img class="company-logo" src="assets/icons/user.png">
            <div class="job-info">
                <h3 class="job-title">$jobTitle</h3>
                <p class="company">$company</p>
                <p class="location-type">$locationType</p>
                <p class="created-at">$createdAt</p>
            </div>'
        </div>
EOT;
        $result = $result . $html;
    }

    $result = $result . "</div>";
    return $result;
}

?>