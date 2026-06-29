<?php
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
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phantaphat .Arj</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;700&family=Outfit:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav>
        <div class="nav-inner">
            <a href="#" class="nav-logo" onclick="switchWin('hero');return false">
                <span class="logo-dot"></span>Phantaphat .Arj
            </a>
            <div style="display:flex; align-items:center;">
                <ul class="nav-links">
                    <li><a href="#" onclick="switchWin('w1');return false" id="nl-1">Experience</a></li>
                    <li><a href="#" onclick="switchWin('w2');return false" id="nl-2">Projects</a></li>
                    <li><a href="#" onclick="switchWin('w3');return false" id="nl-3">Certificate</a></li>
                </ul>

                <div class="lang-toggle" id="lang-btn">
                    <span class="lbl-th active" id="lbl-th">TH</span>
                    <div class="switch-track">
                        <div class="switch-thumb"></div>
                    </div>
                    <span class="lbl-en" id="lbl-en">EN</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="stage">
        <aside class="thumb-strip" id="thumb-strip">
            <div class="strip-status">NOW VIEWING<br><span id="strip-label">ABOUT</span></div>
            <div class="thumb is-active" id="th-hero" onclick="switchWin('hero')">
                <div class="thumb-bar"><div class="tdot r"></div><div class="tdot y"></div><div class="tdot g"></div></div>
                <div class="thumb-body"><div class="thumb-num">∅</div><div class="thumb-name">About</div></div>
                <div class="thumb-active-badge"></div><div class="thumb-tip">About Me</div>
            </div>
            <div class="thumb" id="th-w1" onclick="switchWin('w1')">
                <div class="thumb-bar"><div class="tdot r"></div><div class="tdot y"></div><div class="tdot g"></div></div>
                <div class="thumb-body"><div class="thumb-num">01</div><div class="thumb-name">Experience</div></div>
                <div class="thumb-active-badge"></div><div class="thumb-tip">Experience</div>
            </div>
            <div class="thumb" id="th-w2" onclick="switchWin('w2')">
                <div class="thumb-bar"><div class="tdot r"></div><div class="tdot y"></div><div class="tdot g"></div></div>
                <div class="thumb-body"><div class="thumb-num">02</div><div class="thumb-name">Projects</div></div>
                <div class="thumb-active-badge"></div><div class="thumb-tip">Personal Project</div>
            </div>
            <div class="thumb" id="th-w3" onclick="switchWin('w3')">
                <div class="thumb-bar"><div class="tdot r"></div><div class="tdot y"></div><div class="tdot g"></div></div>
                <div class="thumb-body"><div class="thumb-num">03</div><div class="thumb-name">Certs</div></div>
                <div class="thumb-active-badge"></div><div class="thumb-tip">Certificates</div>
            </div>
        </aside>

        <div class="content" id="content">

            <!-- ================= HERO SECTION ================= -->
            <div class="win visible" id="win-hero">
                <div class="hero-win">
                    <div class="hero-eyebrow-bar">
                        <span class="hi">Available for Work</span>
                        <span>Portfolio · 2026</span>
                        <span>CMU CAMT DII Gen.8</span>
                        <span>Chiang Mai, TH</span>
                    </div>
                    <div class="hero-panel">
                        <div class="hero-left">
                            <div><div class="hero-tag">Hello My Name is</div></div>
                            <div>
                                <h1 class="hero-h1">
                                    Phantaphat<br>
                                    <span class="line2">Arjnonla</span><br>
                                    <span style="font-size: 0.75em;">✦ Frontend .Developer</span>
                                </h1>
                            </div>
                            <p class="hero-sub-txt">About Me.E</p>
                            <!-- เปลี่ยนภาษาตรงนี้ -->
                            <p class="hero-bio" 
                               data-th="ผมเป็นนักศึกษา DII ที่สนใจทั้งด้านเทคโนโลยีและงานสื่อสร้างสรรค์ มีประสบการณ์ด้านการถ่ายภาพ ตัดต่อวิดีโอ และทำงานเบื้องหลังให้ทั้งโรงเรียนและกิจกรรมต่าง ๆ รวมถึงสนใจการพัฒนาเว็บไซต์และการออกแบบประสบการณ์ผู้ใช้ ปัจจุบันกำลังพัฒนาทักษะด้านโปรแกรมมิ่งควบคู่กับสายงาน creative เพื่อเติบโตเป็นคนที่สามารถผสานเทคโนโลยีกับการเล่าเรื่องเข้าด้วยกันได้อย่างมีเอกลักษณ์"
                               data-en="I am a DII student passionate about technology and creative media. I have experience in photography, video editing, and behind-the-scenes production for school events. I am also interested in web development and UX/UI design. Currently, I am expanding my programming skills alongside creative work to uniquely blend technology and storytelling.">
                               ผมเป็นนักศึกษา DII ที่สนใจทั้งด้านเทคโนโลยีและงานสื่อสร้างสรรค์ มีประสบการณ์ด้านการถ่ายภาพ ตัดต่อวิดีโอ และทำงานเบื้องหลังให้ทั้งโรงเรียนและกิจกรรมต่าง ๆ รวมถึงสนใจการพัฒนาเว็บไซต์และการออกแบบประสบการณ์ผู้ใช้ ปัจจุบันกำลังพัฒนาทักษะด้านโปรแกรมมิ่งควบคู่กับสายงาน creative เพื่อเติบโตเป็นคนที่สามารถผสานเทคโนโลยีกับการเล่าเรื่องเข้าด้วยกันได้อย่างมีเอกลักษณ์
                            </p>
                            <div class="hero-actions">
                                <a href="#" class="btn-primary" onclick="switchWin('w1');return false" data-th="See My Work ↗" data-en="See My Work ↗">See My Work ↗</a>
                                <a href="mailto:Phantaphatarjnon@gmail.com" class="btn-outline" data-th="ติดต่อ" data-en="Contact Me">ติดต่อ</a>
                            </div>
                        </div>
                        <div class="hero-right">
                            <div class="comic-photo-zone rev">
                                <div class="comic-frame" id="av-frame">
                                    <div class="photo-box"><img src="About Me/IMG_8340.jpg"></div>
                                    <div class="profile-photo-label"><span class="label-text">Is Me .PHOTO</span></div>
                                </div>
                            </div>
                            <div class="hero-stats rev">
                                <div class="hst"><span class="hst-n">3+</span><span class="hst-l">Projects</span></div>
                                <div class="hst"><span class="hst-n">6+</span><span class="hst-l">Certs</span></div>
                                <div class="hst"><span class="hst-n">3Y</span><span class="hst-l">Exp.</span></div>
                                <div class="hst"><span class="hst-n">3.0+</span><span class="hst-l">GPA</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="hero-bottom">
                        <div class="hb-cell rev">
                            <div class="cell-label"><div class="lbadge"></div>Tech Stack</div>
                            <div class="skills-grid">
                                <span class="sk">JavaScript</span><span class="sk">Python</span><span class="sk">HTML</span><span class="sk">PHP</span><span class="sk">CSS</span><span class="sk">SQL</span><span class="sk">SwiftUI</span><span class="sk">Figma</span><span class="sk">Canva</span>
                            </div>
                        </div>
                        <div class="hb-cell rev">
                            <div class="cell-label"><div class="lbadge"></div>Contact</div>
                            <div class="clinks">
                                <a href="mailto:Phantaphatarjnon@gmail.com" class="clink"><div class="clink-arrow">→</div>Phantaphatarjnon@gmail.com</a>
                                <a href="https://web.facebook.com/mago.nice.2024" target="_blank" class="clink"><div class="clink-arrow">↗</div>FB: MaGo Nice</a>
                                <a target="_blank" class="clink"><div class="clink-arrow">↗</div>Tel: +66 882549861</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= EXPERIENCE SECTION ================= -->
            <div class="win" id="win-w1">
                <div class="sec-win">
                    <div class="s-head"><span class="s-num">01</span><h2 class="s-title">Professional Experience</h2></div>
                    <?php foreach ($experiences as $category => $items): ?>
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
                    <footer><span>Phantaphat Arjnonla · Portfolio 2026</span><span>01 — Experience</span></footer>
                </div>
            </div>

            <!-- ================= PROJECTS SECTION ================= -->
            <div class="win" id="win-w2">
                <div class="sec-win">
                    <div class="s-head"><span class="s-num">02</span><h2 class="s-title">Personal Projects</h2></div>
                    <div class="grp">
                        <p class="grp-lbl">Software & Utilities</p>
                        <!-- ข้อมูลจะถูกดึงมาจาก JavaScript (main.js) -->
                        <div class="card-grid" id="projects-container"></div>
                    </div>
                </div>
                <footer><span>Phantaphat Arjnonla · Portfolio 2026</span><span>02 — Personal Projects</span></footer>
            </div>

            <!-- ================= CERTIFICATIONS SECTION ================= -->
            <div class="win" id="win-w3">
                <div class="sec-win">
                    <div class="s-head"><span class="s-num">03</span><h2 class="s-title">Certifications</h2></div>
                    <div class="grp">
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
                    <footer><span>Phantaphat Arjnonla · Portfolio 2026</span><span>03 — Certifications</span></footer>
                </div>

            </div>
        </div>
    </div>

    <!-- ม่านสำหรับแอนิเมชันตอนสลับภาษา -->
    <div class="lang-wipe-overlay" id="wipe-overlay"></div>

    <canvas id="particleCanvas" style="position:fixed;top:0;left:0;pointer-events:none;z-index:99999"></canvas>
    <script>
        const dbProjects = <?= json_encode($projects_arr) ?>;
    </script>
    <script src="main.js"></script>
</body>

</html>