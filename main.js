(function () {
    // ==========================================
    // 1. ระบบ Particle Canvas (เอฟเฟกต์เมาส์)
    // ==========================================
    const canvas = document.getElementById('particleCanvas');
    const ctx = canvas.getContext('2d');
    let particles = [];
    const symbols = ['★', '◆', '●', '✦', '▲', '◉', '✸', '⬟', 'Ink!', 'Bold'];
    const colors = ['#0a0a0a', '#3a3a3a', '#666666', '#aaaaaa', '#ffffff'];
    function resize() { canvas.width = window.innerWidth; canvas.height = window.innerHeight }
    window.addEventListener('resize', resize); resize();
    class Particle {
        constructor(x, y) {
            this.x = x; this.y = y; this.size = Math.random() * 10 + 8;
            this.text = symbols[Math.floor(Math.random() * symbols.length)];
            this.sx = (Math.random() * 2.5 - 1.25); this.sy = (Math.random() * -2 - 0.5);
            this.color = colors[Math.floor(Math.random() * colors.length)];
            this.opacity = 1; this.rotation = Math.random() * Math.PI * 2; this.rotSpeed = (Math.random() - .5) * .15;
        }
        update() { this.x += this.sx; this.y += this.sy; this.opacity = Math.max(0, this.opacity - .035); this.rotation += this.rotSpeed }
        draw() {
            if (this.opacity <= 0) return;
            ctx.save(); ctx.translate(this.x, this.y); ctx.rotate(this.rotation); ctx.globalAlpha = this.opacity;
            ctx.fillStyle = this.color; ctx.strokeStyle = '#0a0a0a'; ctx.lineWidth = 1.5;
            ctx.font = `bold ${this.size}px Outfit,sans-serif`;
            ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
            ctx.strokeText(this.text, 0, 0); ctx.fillText(this.text, 0, 0); ctx.restore();
        }
    }
    let lastX = 0, lastY = 0;
    window.addEventListener('mousemove', (e) => {
        const dx = e.clientX - lastX, dy = e.clientY - lastY;
        if (Math.sqrt(dx * dx + dy * dy) > 18) {
            lastX = e.clientX; lastY = e.clientY;
            if (Math.random() < .65) particles.push(new Particle(e.clientX, e.clientY));
        }
    });
    function loop() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (let i = 0; i < particles.length; i++) {
            particles[i].update(); particles[i].draw();
            if (particles[i].opacity <= 0) { particles.splice(i, 1); i--; }
        }
        requestAnimationFrame(loop);
    }
    loop();

    // ==========================================
    // 2. ระบบนำทาง (Navigation / เปลี่ยนหน้า)
    // ==========================================
    const LABELS = { hero: 'About', w1: 'Experience', w2: 'Personal Projects', w3: 'Certificates' };
    let current = 'hero';
    const NAV_IDS = { w1: 'nl-1', w2: 'nl-2', w3: 'nl-3' };
    window.switchWin = function (id) {
        if (id === current) return;
        document.getElementById('win-' + current).classList.remove('visible');
        const oldTh = document.getElementById('th-' + current);
        if (oldTh) oldTh.classList.remove('is-active');
        document.querySelectorAll('.nav-links a').forEach(a => a.classList.remove('active'));
        if (NAV_IDS[id]) document.getElementById(NAV_IDS[id]).classList.add('active');
        current = id;
        const win = document.getElementById('win-' + id);
        win.classList.remove('visible'); void win.offsetWidth; win.classList.add('visible');
        const newTh = document.getElementById('th-' + id);
        if (newTh) newTh.classList.add('is-active');
        document.getElementById('strip-label').textContent = LABELS[id] || id.toUpperCase();
        window.scrollTo({ top: 0, behavior: 'instant' });
        document.getElementById('content').scrollTop = 0;
        setTimeout(() => { win.querySelectorAll('.rev:not(.in)').forEach((el, i) => { setTimeout(() => el.classList.add('in'), i * 55) }) }, 60);
    };

    // ==========================================
    // 3. ระบบแสดงผลโปรเจคอัตโนมัติ (Dynamic Projects)
    // ==========================================
    let currentLang = 'th';

    const myProjects = typeof dbProjects !== 'undefined' ? dbProjects : [];

    function renderProjects() {
      const container = document.getElementById('projects-container');
      if (!container) return;

      let htmlContent = '';
      myProjects.forEach(proj => {
        const currentDesc = currentLang === 'th' ? proj.desc_th : proj.desc_en;
        
        htmlContent += `
          <div class="pc rev in"> 
            <div class="pc-img">
              <div class="pc-img-ph">
                <img src="${proj.image}" alt="${proj.title}">
              </div>
            </div>
            <div class="pc-body" style="padding-bottom:1.25rem;">
              <div class="pc-row">
                <span class="pc-name">${proj.title}</span>
                <span class="rb ${proj.tagColor}">${proj.tag}</span>
              </div>
              <p class="pc-desc" style="margin-bottom:0.4rem">${currentDesc}</p>
              <div class="pc-learn"><b>Learned:</b> ${proj.learned}</div>
            </div>
          </div>
        `;
      });
      container.innerHTML = htmlContent;
    }

    // ==========================================
    // 4. ระบบเปลี่ยนภาษา (Language Toggle + Wipe Animation)
    // ==========================================
    const langBtn = document.getElementById('lang-btn');
    const wipeOverlay = document.getElementById('wipe-overlay');

    if (langBtn && wipeOverlay) {
        langBtn.addEventListener('click', () => {
            // เริ่มแอนิเมชันปิดม่านลงมา
            wipeOverlay.style.transformOrigin = 'top';
            wipeOverlay.style.transform = 'scaleY(1)';
            
            // รอให้หน้าจอดำสนิท (600ms) แล้วค่อยสลับข้อมูล
            setTimeout(() => {
                currentLang = currentLang === 'th' ? 'en' : 'th';
                
                // อัปเดต UI ปุ่ม
                if (currentLang === 'en') {
                    langBtn.classList.add('is-en');
                    document.getElementById('lbl-th').classList.remove('active');
                    document.getElementById('lbl-en').classList.add('active');
                } else {
                    langBtn.classList.remove('is-en');
                    document.getElementById('lbl-en').classList.remove('active');
                    document.getElementById('lbl-th').classList.add('active');
                }

                // สลับข้อความแบบ Static (ในหน้า HTML)
                document.querySelectorAll('[data-th]').forEach(el => {
                    el.innerHTML = currentLang === 'th' ? el.getAttribute('data-th') : el.getAttribute('data-en');
                });

                // สลับข้อความแบบ Dynamic (หัวข้อ Projects)
                renderProjects();

                // เปิดม่านขึ้น
                wipeOverlay.style.transformOrigin = 'bottom';
                wipeOverlay.style.transform = 'scaleY(0)';
            }, 600); 
        });
    }

    // ==========================================
    // 5. การตั้งค่าเริ่มต้นตอนโหลดเว็บ (Initial Setup)
    // ==========================================
    renderProjects(); // วาดโปรเจคลงในหน้าเว็บ
    
    document.getElementById('th-hero').classList.add('is-active');
    setTimeout(() => {
        document.getElementById('win-hero').querySelectorAll('.rev').forEach((el, i) => {
            setTimeout(() => el.classList.add('in'), i * 70);
        });
    }, 120);

})();