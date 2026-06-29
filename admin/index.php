<?php
require_once 'header.php';

// Get counts
$projects_count = $conn->query("SELECT COUNT(*) as c FROM projects")->fetch_assoc()['c'];
$exp_count = $conn->query("SELECT COUNT(*) as c FROM experiences")->fetch_assoc()['c'];
$cert_count = $conn->query("SELECT COUNT(*) as c FROM certificates")->fetch_assoc()['c'];
?>

<div class="top-bar">
    <h1>Dashboard</h1>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
    <div class="card">
        <h3>Projects</h3>
        <p style="font-size: 32px; font-weight: bold; margin: 10px 0;"><?= $projects_count ?></p>
        <a href="manage_projects.php" class="btn btn-sm">Manage</a>
    </div>
    <div class="card">
        <h3>Experiences</h3>
        <p style="font-size: 32px; font-weight: bold; margin: 10px 0;"><?= $exp_count ?></p>
        <a href="manage_experiences.php" class="btn btn-sm">Manage</a>
    </div>
    <div class="card">
        <h3>Certificates</h3>
        <p style="font-size: 32px; font-weight: bold; margin: 10px 0;"><?= $cert_count ?></p>
        <a href="manage_certificates.php" class="btn btn-sm">Manage</a>
    </div>
</div>

<div class="card" style="margin-top: 30px;">
    <h3>Welcome to Admin Panel</h3>
    <p>Use the sidebar to navigate and manage your portfolio content. Changes made here will be reflected on your live website.</p>
    <p><strong>Note on Uploads:</strong> When uploading images, they will be saved to the <code>/uploads</code> directory.</p>
</div>

</div> <!-- close content -->
</body>
</html>
