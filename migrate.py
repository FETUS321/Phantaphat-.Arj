import sys

with open("index.php", "r", encoding="utf-8") as f:
    lines = f.readlines()

new_lines = []
skip = False

# Insert PHP header at the beginning
php_header = """<?php
require_once 'db_connect.php';

// Fetch Projects
$projects_res = $conn->query("SELECT * FROM projects ORDER BY order_num ASC, id DESC");
$projects_arr = [];
while ($row = $projects_res->fetch_assoc()) {
    $projects_arr[] = $row;
}

// Fetch Experiences
$exp_res = $conn->query("SELECT * FROM experiences ORDER BY order_num ASC, id DESC");
$experiences = [];
while ($row = $exp_res->fetch_assoc()) {
    $experiences[$row['category']][] = $row;
}

// Fetch Certificates
$cert_res = $conn->query("SELECT * FROM certificates ORDER BY order_num ASC, id DESC");
$certificates = [];
while ($row = $cert_res->fetch_assoc()) {
    $certificates[] = $row;
}
?>
"""
new_lines.append(php_header)

exp_php = """                    <?php foreach ($experiences as $category => $items): ?>
                    <div class="grp">
                        <p class="grp-lbl"><?= htmlspecialchars($category) ?></p>
                        <div class="card-grid">
                            <?php foreach ($items as $item): ?>
                            <div class="pc rev">
                                <div class="pc-img"><div class="pc-img-ph"><img src="<?= htmlspecialchars($item['image']) ?>" alt=""></div></div>
                                <div class="pc-body">
                                    <div class="pc-row">
                                        <span class="pc-name" data-th="<?= htmlspecialchars($item['title_th']) ?>" data-en="<?= htmlspecialchars($item['title_en']) ?>"><?= htmlspecialchars($item['title_th']) ?></span>
                                        <?php if ($item['tag']): ?>
                                        <span class="rb <?= htmlspecialchars($item['tag_color']) ?>"><?= htmlspecialchars($item['tag']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="pc-desc" data-th="<?= htmlspecialchars($item['desc_th']) ?> <br> <?= htmlspecialchars($item['date_string']) ?>" data-en="<?= htmlspecialchars($item['desc_en']) ?> <br> <?= htmlspecialchars($item['date_string']) ?>">
                                        <?= htmlspecialchars($item['desc_th']) ?> <br> <?= htmlspecialchars($item['date_string']) ?>
                                    </p>
                                    <div class="pc-learn"><b>Learned:</b> <span data-th="<?= htmlspecialchars($item['learned_th']) ?>" data-en="<?= htmlspecialchars($item['learned_en']) ?>"><?= htmlspecialchars($item['learned_th']) ?></span></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
"""

cert_php = """                    <div class="grp">
                        <p class="grp-lbl">Technical & Skills</p>
                        <div class="card-grid">
                            <?php foreach ($certificates as $cert): ?>
                            <div class="pc rev">
                                <div class="pc-img cert-box"><img src="<?= htmlspecialchars($cert['image']) ?>" alt="<?= htmlspecialchars($cert['title_en']) ?>"></div>
                                <div class="pc-body" style="padding-bottom:1.25rem;">
                                    <div class="pc-row"><span class="pc-name" style="font-size:1.1rem" data-th="<?= htmlspecialchars($cert['title_th']) ?>" data-en="<?= htmlspecialchars($cert['title_en']) ?>"><?= htmlspecialchars($cert['title_th']) ?></span></div>
                                    <p class="pc-desc" style="margin-bottom:0.4rem" data-th="<?= htmlspecialchars($cert['desc_th']) ?>" data-en="<?= htmlspecialchars($cert['desc_en']) ?>">
                                        <?= $cert['desc_th'] ?>
                                    </p>
                                    <div class="pc-learn"><b>Learned:</b> <?= htmlspecialchars($cert['learned']) ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
"""

i = 0
while i < len(lines):
    line = lines[i]

    if i == 0 and "<!DOCTYPE html>" in line:
        new_lines.append(line)
        i += 1
        continue

    # Experience section starts at 132, 133
    if '                    <div class="grp">' in line and 'Production Team (SoodPr)' in lines[i+1] if i+1 < len(lines) else False:
        new_lines.append(exp_php)
        # skip until the footer
        while i < len(lines) and '<footer><span>Phantaphat Arjnonla · Portfolio 2026</span><span>01 — Experience</span></footer>' not in lines[i]:
            i += 1
        continue

    # Certificates section starts at 231
    if '                    <div class="grp">' in line and 'Technical & Skills' in lines[i+1] if i+1 < len(lines) else False:
        new_lines.append(cert_php)
        while i < len(lines) and '<footer><span>Phantaphat Arjnonla · Portfolio 2026</span><span>03 — Certifications</span></footer>' not in lines[i]:
            i += 1
        continue

    if '<script src="main.js"></script>' in line:
        new_lines.append('    <script>\n        const dbProjects = <?= json_encode($projects_arr) ?>;\n    </script>\n')
        new_lines.append(line)
        i += 1
        continue

    new_lines.append(line)
    i += 1

with open("index.php", "w", encoding="utf-8") as f:
    f.writelines(new_lines)

print("Migration successful.")
