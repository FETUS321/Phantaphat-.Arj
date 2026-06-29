<?php
require_once 'db_connect.php';

$conn->query("TRUNCATE TABLE projects");
$conn->query("TRUNCATE TABLE experiences");
$conn->query("TRUNCATE TABLE certificates");

$projects = [
    [
        'title_th' => 'ระบบส่งการบ้านออนไลน์',
        'title_en' => 'ระบบส่งการบ้านออนไลน์',
        'tag' => 'Full .Stack',
        'tag_color' => 'rb-pink',
        'image' => '/personalPj/3.jpg',
        'desc_th' => 'เว็บไซต์นี้เกิดจากการที่ผมและตัวเพื่อนๆ ได้พบเจอปัญหาเวลาส่งงานที่โต๊ะครู หรือด้วยรูปแบบอื่น จะพบเจอปัญหาว่างานที่ส่งแล้วกลายเป็นไม่ได้ และได้เพิ่มฟังก์ชันในส่วนของครูที่จะสามารถเพิ่มหรือสั่งงานในเว็บได้',
        'desc_en' => 'This website was developed to solve the problem of submitting physical homework. It includes features for teachers to assign and manage tasks online.',
        'learned' => 'HTML PHP CSS SQL JAVASCRIPT',
        'order_num' => 1
    ],
    [
        'title_th' => 'ระบบสั่งอาหาร',
        'title_en' => 'ระบบสั่งอาหาร',
        'tag' => 'Full .Stack',
        'tag_color' => 'rb-pink',
        'image' => '/personalPj/2.jpg',
        'desc_th' => 'เว็บไซต์นี้ผมได้จัดทำขึ้นเพื่อพัฒนาทักษะด้านการจัดการฐานข้อมูล และออกแบบหน้าตาเว็บไซต์เพื่อเตรียมความพร้อมสำหรับการแข่งขันศิลปหัตถกรรมนักเรียน ทำให้ได้เรียนรู้และมองเห็นจุดที่ควรปรับปรุง',
        'desc_en' => 'I created this website to improve my database management and web design skills in preparation for the Student Arts and Crafts competition, helping me identify areas for improvement.',
        'learned' => 'HTML PHP CSS SQL JAVASCRIPT',
        'order_num' => 2
    ],
    [
        'title_th' => 'Haptify',
        'title_en' => 'Haptify',
        'tag' => 'Coding .Programs',
        'tag_color' => 'rb-pink',
        'image' => '/personalPj/1.jpg',
        'desc_th' => 'ในส่วนของโปรแกรมนี้เกิดจากการที่ผมอยากเรียนรู้ภาษา Swift และด้วยความที่ Macbook ไม่มีระบบสั่นแจ้งเตือนเหมือนใน iPhone ผมเลยได้ลองเอา Trackpad ของ Macbook มาทำเป็นระบบสั่นแจ้งเตือน',
        'desc_en' => 'This program was born out of my desire to learn Swift. Since MacBooks lack the vibration alerts found on iPhones, I experimented with using the MacBook\'s Trackpad to create a haptic feedback system.',
        'learned' => 'SwiftUi Figma',
        'order_num' => 3
    ]
];

foreach ($projects as $p) {
    $stmt = $conn->prepare("INSERT INTO projects (title, tag, tag_color, image, desc_th, desc_en, learned, order_num) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssi", $p['title_th'], $p['tag'], $p['tag_color'], $p['image'], $p['desc_th'], $p['desc_en'], $p['learned'], $p['order_num']);
    $stmt->execute();
}

$experiences = [
    [
        'category' => 'Production Team (SoodPr)',
        'title_th' => 'OFOS CINEBRIGDE',
        'title_en' => 'OFOS CINEBRIGDE',
        'tag' => 'Film Production',
        'tag_color' => 'rb-blue',
        'image' => '/Experience/Sood/6.jpg',
        'desc_th' => 'ในงานนี้ผมได้รับหน้าที่เป็นนักแสดงประกอบ ซึ่งเป็นครั้งแรกที่ได้แสดงอย่างจริงจัง นอกจากนี้ยังได้มีส่วนร่วมในการทำ Color Grading และหาเสียงประกอบเพื่อให้ผลงานออกมาดียิ่งขึ้น จากประสบการณ์ครั้งนี้ ทำให้ผมได้ฝึกฝนและพัฒนาทักษะด้านการตัดต่อและการทำงานเบื้องหลังให้ดียิ่งขึ้นครับ',
        'desc_en' => 'In this project, I worked as an extra, which was my first serious acting experience. I also participated in color grading and finding sound effects to improve the final piece. This experience helped me hone my video editing and behind-the-scenes skills.',
        'date_string' => '04/09/68',
        'learned_th' => 'ทักษะการแก้ปัญหาเฉพาะหน้า , เทคนิคการตัดต่อ , Color Grading',
        'learned_en' => 'Problem Solving, Video Editing, Color Grading',
        'order_num' => 1
    ],
    [
        'category' => 'Production Team (SoodPr)',
        'title_th' => 'โครงการปั้นนักเล่าเรื่องในชุมชน',
        'title_en' => 'Community Storyteller Project',
        'tag' => 'Film Production',
        'tag_color' => 'rb-blue',
        'image' => '/Experience/Sood/ดีไซน์ที่ยังไม่ได้ตั้งชื่อ (3).jpg',
        'desc_th' => 'ในส่วนของโครงการนี้ผมได้รับตำแหน่ง ตัดต่อเสียง แสดง พากย์เสียง ทำให้ได้พัฒนาทักษะต่างๆ ที่จำเป็นและสามารถทำออกมาให้ผลงานเสร็จสมบูรณ์',
        'desc_en' => 'For this project, my roles included audio editing, acting, and voice dubbing, which allowed me to develop essential production skills.',
        'date_string' => '20-22/09/67',
        'learned_th' => 'การทำงานร่วมกับลูกค้าจริง จัดการ Requirement ที่เปลี่ยนไปมา',
        'learned_en' => 'Working with real clients, Managing changing requirements',
        'order_num' => 2
    ],
    [
        'category' => 'Production Team (SoodPr)',
        'title_th' => 'กรีฑามัธยม',
        'title_en' => 'High School Athletics',
        'tag' => 'SoodPr',
        'tag_color' => 'rb-blue',
        'image' => '/Experience/Sood/8.jpg',
        'desc_th' => 'ในส่วนของงานนี้ผมได้ทำในส่วนของการ Live Stream ให้กับกองกลางของจังหวัดแพร่',
        'desc_en' => 'I was responsible for live streaming the athletic event for the central committee of Phrae province.',
        'date_string' => '21/11/67',
        'learned_th' => 'ทักษะการทำงานเป็นทีม , การสื่อสาร',
        'learned_en' => 'Teamwork, Communication',
        'order_num' => 3
    ],
    [
        'category' => 'Competition Experience',
        'title_th' => '46ICT Web Application',
        'title_en' => '46ICT Web Application',
        'tag' => 'Full-stack',
        'tag_color' => 'rb-blue',
        'image' => '/Experience/46ict/7.jpg',
        'desc_th' => 'ในส่วนของการรับผิดชอบระหว่างการแข่งขันผมรับหน้าที่วางโครงสร้างของหน้า UI/UX และวางระบบการจัดการฐานข้อมูลของเว็บไซต์',
        'desc_en' => 'During the competition, I was responsible for designing the UI/UX layout and planning the database management system.',
        'date_string' => '06/10/68',
        'learned_th' => 'ได้ทบทวนโครงสร้างของเว็บและเรียนรู้การจัดการฐานข้อมูลให้เป็นระเบียบ',
        'learned_en' => 'Web structuring and well-organized database management',
        'order_num' => 4
    ],
    [
        'category' => 'Competition Experience',
        'title_th' => 'ศิลปหัตถกรรม Web Application',
        'title_en' => 'Student Arts and Crafts Web App',
        'tag' => 'Full-Stack',
        'tag_color' => 'rb-blue',
        'image' => '/Experience/ศิลปะ/4.jpg',
        'desc_th' => 'ในส่วนนี้ผมได้เรียนรู้ วัดความสามารถ HTML5 , CSS , MySQL , PHP และการจัดสรรเวลาเพื่อให้งานออกมาเสร็จตามเวลาที่กำหนด',
        'desc_en' => 'This allowed me to test my skills in HTML5, CSS, MySQL, PHP, and time management to complete the project within the deadline.',
        'date_string' => '26/08/68',
        'learned_th' => 'ได้ลองสนามจริงในการแข่งขันและทบทวนการวางระบบฐานข้อมูล',
        'learned_en' => 'Real-world competition experience and database system planning',
        'order_num' => 5
    ]
];

foreach ($experiences as $e) {
    $stmt = $conn->prepare("INSERT INTO experiences (category, title_th, title_en, tag, tag_color, image, desc_th, desc_en, date_string, learned_th, learned_en, order_num) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssssi", $e['category'], $e['title_th'], $e['title_en'], $e['tag'], $e['tag_color'], $e['image'], $e['desc_th'], $e['desc_en'], $e['date_string'], $e['learned_th'], $e['learned_en'], $e['order_num']);
    $stmt->execute();
}

$certificates = [
    [
        'title_th' => '46ICT Web Applications',
        'title_en' => '46ICT Web Applications',
        'image' => '/Certificates/_.._CER_STUDENT_web68_cerby_compet_55_school_17_page-0001.jpg',
        'desc_th' => 'ในส่วนของการรับผิดชอบระหว่างการแข่งขันผมรับหน้าที่วางโครงสร้างของหน้า UI/UX และวางระบบการจัดการฐานข้อมูลของเว็บไซต์ 06/10/68',
        'desc_en' => 'Responsible for UI/UX structuring and database management system during the competition. 06/10/2025',
        'learned' => 'Full .Stack',
        'order_num' => 1
    ],
    [
        'title_th' => 'ศิลปหัตกรรม Web Applications',
        'title_en' => 'Student Arts & Crafts Web App',
        'image' => '/Certificates/certificates-team-14_page-0001.jpg',
        'desc_th' => '- พัฒนาทักษะการออกแบบ โครงสร้างเว็บ <br>- พัฒนาทักษะการสื่อสารและแก้ปัญหาร่วมกัน <br>- พัฒนาทักษะการวางแผนและออกแบบระบบ',
        'desc_en' => '- Improved web structure design skills<br>- Developed communication & team problem solving<br>- System planning and design',
        'learned' => 'Full .Stack',
        'order_num' => 2
    ],
    [
        'title_th' => 'การแข่งขัน Web Applications',
        'title_en' => 'Web Applications Competition',
        'image' => '/Certificates/Finals CMU-CAMT-DII-PORTFOLIO.jpg',
        'desc_th' => 'ในส่วนของการแข่งขันนี้ ผมได้ทบทวนการเขียนโครงสร้างฐานข้อมูลและหน้า UI/UX เพื่อทบทวนในการแข่งครั้งต่อไปครับ',
        'desc_en' => 'Reviewed database structuring and UI/UX design concepts to prepare for future competitions.',
        'learned' => 'Full .Stack',
        'order_num' => 3
    ],
    [
        'title_th' => 'รด.ไซเบอร์',
        'title_en' => 'Cyber ROTC',
        'image' => '/Certificates/สแกน 4.jpeg',
        'desc_th' => '- พัฒนาทักษะการหามุมมองภาพที่แตกต่าง<br>- พัฒนาทักษะด้านการตัดต่อ<br>- พัฒนาทักษะการทำงานให้บรรลุเป้าหมายให้ทันตามเวลาที่กำหนด',
        'desc_en' => '- Discovered unique photography angles<br>- Improved video editing skills<br>- Time management and goal achievement',
        'learned' => 'Production',
        'order_num' => 4
    ],
    [
        'title_th' => 'โครงการปั้นนักเล่าเรื่องในชุมชน',
        'title_en' => 'Community Storyteller Project',
        'image' => '/Certificates/สแกน.jpeg',
        'desc_th' => '- ได้พัฒนาทักษะการตัดต่อภาพยนตร์ <br>- ได้พัฒนาทักษะการแสดง <br>- ได้พัฒนาทักษะการพากย์เสียง',
        'desc_en' => '- Developed film editing skills<br>- Improved acting skills<br>- Practiced voice acting',
        'learned' => 'Film Production',
        'order_num' => 5
    ],
    [
        'title_th' => 'คณะดำเนินการถ่ายทอดสด',
        'title_en' => 'Live Broadcast Committee',
        'image' => '/Certificates/1.jpg',
        'desc_th' => '- ได้พัฒนาทักษะการทำงานเป็นทีม <br>- ได้พัฒนาทักษะด้านการสื่อสาร <br>- ได้พัฒนาทักษะการแก้ปัญหาเฉพาะหน้า',
        'desc_en' => '- Enhanced teamwork skills<br>- Improved communication<br>- Practiced problem-solving on the spot',
        'learned' => 'Production',
        'order_num' => 6
    ],
    [
        'title_th' => 'Narit Youth Camp',
        'title_en' => 'Narit Youth Camp',
        'image' => '/Certificates/12.jpg',
        'desc_th' => 'ค่ายนี้ผมตั้งใจสมัครไปเผื่อที่จะได้ไปเห็นเบื้องหลังการทำงานของสถาบันวิจัยดาราศาสตร์ และได้เรียนรู้เกี่ยวกับเครื่องมือและเทคโนโลยีที่ทันสมัยในการวิจัยท้องฟ้ายามค่ำคืนครับ',
        'desc_en' => 'I joined this camp to experience the behind-the-scenes work of the Astronomical Research Institute and learn about modern technologies used for night sky research.',
        'learned' => 'Astronomy',
        'order_num' => 7
    ],
    [
        'title_th' => 'Ofos CineBrigde',
        'title_en' => 'Ofos CineBrigde',
        'image' => '/Certificates/13.jpg',
        'desc_th' => 'ในงานนี้ผมได้รับหน้าที่เป็นนักแสดงประกอบ ซึ่งเป็นครั้งแรกที่ได้แสดงอย่างจริงจัง นอกจากนี้ยังได้มีส่วนร่วมในการทำ Color Grading และหาเสียงประกอบเพื่อให้ผลงานออกมาดียิ่งขึ้น...',
        'desc_en' => 'In this project, I worked as an extra, my first serious acting role. I also contributed to color grading and sound design to improve the final production...',
        'learned' => 'Film Production',
        'order_num' => 8
    ]
];

foreach ($certificates as $c) {
    $stmt = $conn->prepare("INSERT INTO certificates (title_th, title_en, image, desc_th, desc_en, learned, order_num) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssi", $c['title_th'], $c['title_en'], $c['image'], $c['desc_th'], $c['desc_en'], $c['learned'], $c['order_num']);
    $stmt->execute();
}

echo "Seeding completed.";
