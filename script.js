// script.js — Portofolio Muhammad Rezidan

document.addEventListener('DOMContentLoaded', () => {

    // ── DARK MODE ──────────────────────────────────────────
    const btnTheme = document.getElementById('theme-toggle');
    const body = document.body;

    function applyTheme(isDark) {
        body.classList.toggle('dark', isDark);
        if (btnTheme) btnTheme.textContent = isDark ? '☀️ Light' : '🌙 Dark';
        // Remove filter — it hides the tab bar in dark mode.
        // Dark background is handled entirely by CSS on body.dark.
        body.style.filter = '';
        // Manage star canvas for dark mode
        manageStars(isDark);
    }

    // ── STAR ANIMATION (dark mode) ─────────────────────────
    let starCanvas = null;
    let starAnimId = null;

    function manageStars(isDark) {
        if (isDark) {
            if (!starCanvas) createStarCanvas();
        } else {
            if (starCanvas) {
                cancelAnimationFrame(starAnimId);
                starCanvas.remove();
                starCanvas = null;
            }
        }
    }

    function createStarCanvas() {
        starCanvas = document.createElement('canvas');
        starCanvas.id = 'star-canvas';
        starCanvas.style.cssText = `
            position:fixed;top:0;left:0;width:100%;height:100%;
            pointer-events:none;z-index:0;
        `;
        document.body.prepend(starCanvas);

        const ctx = starCanvas.getContext('2d');
        let stars = [];
        const NUM_STARS = 130;

        function resize() {
            starCanvas.width = window.innerWidth;
            starCanvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        for (let i = 0; i < NUM_STARS; i++) {
            stars.push({
                x: Math.random(),
                y: Math.random(),
                r: 0.4 + Math.random() * 1.6,
                alpha: 0.2 + Math.random() * 0.8,
                speed: 0.003 + Math.random() * 0.012,
                phase: Math.random() * Math.PI * 2,
                twinkle: 0.008 + Math.random() * 0.02
            });
        }

        function draw(t) {
            if (!starCanvas) return;
            ctx.clearRect(0, 0, starCanvas.width, starCanvas.height);
            const W = starCanvas.width, H = starCanvas.height;
            stars.forEach(s => {
                s.phase += s.twinkle;
                const a = s.alpha * (0.5 + 0.5 * Math.sin(s.phase));
                ctx.beginPath();
                ctx.arc(s.x * W, s.y * H, s.r, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(255,255,255,${a})`;
                ctx.fill();
            });
            starAnimId = requestAnimationFrame(draw);
        }
        starAnimId = requestAnimationFrame(draw);
    }
    const initDark = localStorage.getItem('theme') === 'dark';
    applyTheme(initDark);
    if (btnTheme) {
        btnTheme.addEventListener('click', () => {
            const isDark = !body.classList.contains('dark');
            applyTheme(isDark);
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    }

    // ── LIQUID GLASS TAB BAR ───────────────────────────────
    const tabbar = document.getElementById('glassTabbar');
    const pill   = document.getElementById('tabPill');
    const tabs   = document.querySelectorAll('.glass-tab');

    function movePillTo(tab) {
        // pill position is relative to tabbar's padding-left (6px)
        const barRect = tabbar.getBoundingClientRect();
        const tabRect = tab.getBoundingClientRect();
        pill.style.left  = (tabRect.left - barRect.left) + 'px';
        pill.style.width = tabRect.width + 'px';
    }

    // Set initial pill position on the active tab
    const initialActive = tabbar.querySelector('.glass-tab.active');
    if (initialActive) {
        // wait one frame for layout
        requestAnimationFrame(() => movePillTo(initialActive));
    }

    // Click handler with ripple
    let scrollLocked = false; // kunci scroll spy saat tab diklik

    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault(); // cegah browser scroll default

            const targetId = this.getAttribute('data-tab');
            const targetEl = document.getElementById(targetId);
            if (!targetEl) return;

            // Kunci scroll spy selama animasi scroll berlangsung
            scrollLocked = true;

            // Update active class
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            movePillTo(this);

            // Scroll manual: posisikan section di tengah layar
            const elRect = targetEl.getBoundingClientRect();
            const elTop  = window.scrollY + elRect.top;
            let scrollTo;
            if (targetId === 'hero') {
                scrollTo = 0;
            } else {
                // tengah layar = posisi atas section - (tinggi layar - tinggi section) / 2
                const offsetToCenter = (window.innerHeight - elRect.height) / 2;
                scrollTo = elTop - Math.max(offsetToCenter, 80);
            }
            window.scrollTo({ top: scrollTo, behavior: 'smooth' });

            // Tab ripple burst
            const ripple = document.createElement('span');
            ripple.classList.add('tab-ripple');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            ripple.style.cssText = `width:${size}px;height:${size}px;left:50%;top:50%;margin-left:${-size/2}px;margin-top:${-size/2}px;`;
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 520);

            // Buka kunci setelah scroll selesai (~900ms)
            clearTimeout(window._tabLockTimer);
            window._tabLockTimer = setTimeout(() => { scrollLocked = false; }, 900);
        });
    });

    // ── SCROLL SPY → update active tab on scroll ──────────
    const sections = document.querySelectorAll('#hero, #about, #education, #contact, #todo-app');

    function updateActiveTab() {
        if (scrollLocked) return;

        // Gunakan getBoundingClientRect() — selalu akurat meski ada animasi reveal
        // Cari section yang top-nya paling dekat dengan 40% dari atas layar
        const triggerY = window.innerHeight * 0.4;
        let current = null;
        let closestDist = Infinity;

        sections.forEach(sec => {
            const rect = sec.getBoundingClientRect();
            // section yang sudah masuk layar (top <= triggerY) dan paling bawah
            if (rect.top <= triggerY) {
                const dist = triggerY - rect.top;
                if (dist < closestDist) {
                    closestDist = dist;
                    current = sec;
                }
            }
        });

        // Jika belum ada yang masuk triggerY (misal di paling atas), pakai hero
        if (!current) current = sections[0];

        const matchTab = tabbar.querySelector(`.glass-tab[data-tab="${current.id}"]`);
        if (!matchTab) return;
        if (matchTab.classList.contains('active')) return; // sudah aktif, skip
        tabs.forEach(t => t.classList.remove('active'));
        matchTab.classList.add('active');
        movePillTo(matchTab);
    }

    window.addEventListener('scroll', updateActiveTab, { passive: true });
    // Jalankan setelah semua reveal selesai render
    setTimeout(updateActiveTab, 100);

    // Recalculate pill on window resize
    window.addEventListener('resize', () => {
        const active = tabbar.querySelector('.glass-tab.active');
        if (active) movePillTo(active);
    });

    // ── SCROLL REVEAL ──────────────────────────────────────
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    setTimeout(() => entry.target.classList.add('show'), i * 80);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -28px 0px' });
        revealEls.forEach(el => obs.observe(el));
    } else {
        revealEls.forEach(el => el.classList.add('show'));
    }

    // ── RIPPLE on buttons ──────────────────────────────────
    const styleEl = document.createElement('style');
    styleEl.textContent = `
        .ripple-wave{
            position:absolute;border-radius:50%;
            background:rgba(255,255,255,0.42);
            transform:scale(0);pointer-events:none;z-index:10;
            animation:rippleAnim .55s ease-out forwards;
        }
        @keyframes rippleAnim{to{transform:scale(1);opacity:0;}}
        @keyframes sparkBurst{
            0%{transform:translate(-50%,-50%) scale(0.3);opacity:1;}
            100%{transform:translate(calc(-50% + var(--tx)),calc(-50% + var(--ty))) scale(1);opacity:0;}
        }
    `;
    document.head.appendChild(styleEl);

    document.querySelectorAll('.ripple-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            ripple.classList.add('ripple-wave');
            const rect = btn.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height) * 2.2;
            ripple.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - rect.left - size/2}px;top:${e.clientY - rect.top - size/2}px;`;
            btn.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });
    });

    // ── FORM STATUS AUTO-HIDE ──────────────────────────────
    const statusBox = document.querySelector('.form-status');
    if (statusBox) {
        setTimeout(() => {
            statusBox.style.transition = 'opacity .5s, transform .5s';
            statusBox.style.opacity = '0';
            statusBox.style.transform = 'translateY(-8px)';
            setTimeout(() => statusBox.remove(), 500);
        }, 4000);
    }

    // ── TODO STAGGER ──────────────────────────────────────
    document.querySelectorAll('.todo-item').forEach((el, i) => {
        el.style.animationDelay = `${i * 55}ms`;
    });

    // ── PHOTO sparkle burst on click ───────────────────────
    const heroPhoto = document.querySelector('.hero-photo, .avatar-fallback-hero');
    if (heroPhoto) {
        heroPhoto.style.cursor = 'pointer';
        heroPhoto.addEventListener('click', () => {
            const rect = heroPhoto.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;
            ['✦','✦','✦','☁','♡','✦'].forEach((em, i) => {
                const el = document.createElement('div');
                el.textContent = em;
                const angle = (i / 6) * 360;
                const dist = 75 + Math.random() * 45;
                const tx = Math.cos(angle * Math.PI / 180) * dist;
                const ty = Math.sin(angle * Math.PI / 180) * dist;
                el.style.cssText = `
                    position:fixed;left:${cx}px;top:${cy}px;
                    font-size:${1.1 + Math.random() * 0.8}rem;
                    color:${['#f5c542','#e8698a','#7c5cbf','#5b8def'][i % 4]};
                    pointer-events:none;z-index:9999;
                    transform:translate(-50%,-50%);
                    animation:sparkBurst .7s ease-out forwards;
                    --tx:${tx}px;--ty:${ty}px;
                `;
                document.body.appendChild(el);
                setTimeout(() => el.remove(), 750);
            });
        });
    }
});

// ── EDIT TASK ─────────────────────────────────────────────
function editTask(id, oldText) {
    const newText = window.prompt('Edit tugas:', oldText);
    if (newText === null) return;
    const trimmed = newText.trim();
    if (trimmed === '' || trimmed === oldText) return;
    const form = document.createElement('form');
    form.method = 'POST'; form.action = 'proses_todo.php'; form.style.display = 'none';
    [['task_id', id], ['task_text', trimmed], ['edit_task', '1']].forEach(([n, v]) => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = n; inp.value = v;
        form.appendChild(inp);
    });
    document.body.appendChild(form);
    form.submit();
}
