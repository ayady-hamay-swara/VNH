const privacyDisplay = document.getElementById('privacy-display');
const phone    = document.getElementById('phone');
const screen   = document.getElementById('screen');
const notif    = document.getElementById('notif');
const angleVal = document.getElementById('angleVal');
const modeBtns = document.querySelectorAll('.mode-btn');
const snooper  = document.getElementById('snooper');

// Build 3D corner layers
const corners = ['tl', 'tr', 'bl', 'br'];
corners.forEach(c => {
  const cornerEl = document.createElement('div');
  cornerEl.className = `corner corner-${c}`;
  for (let i = 1; i <= 16; i++) {
    const layer = document.createElement('div');
    layer.className = 'c-layer';
    layer.style.transform = `translateZ(-${i}px)`;
    cornerEl.appendChild(layer);
  }
  phone.appendChild(cornerEl);
});

let mode = 'full';

modeBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    modeBtns.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    mode = btn.dataset.mode;
  });
});

let targetRx = 0, targetRy = 0, targetPriv = 0;
let rx = 0, ry = 0, priv = 0;
let hasInteracted = false;
let time = 0;

function lerp(a, b, t) { return a + (b - a) * t; }

function tick() {
  if (!hasInteracted) {
    time += 0.015;
    targetRy = Math.sin(time) * 25;
    targetRx = Math.cos(time * 0.8) * 15;

    const dist = Math.sqrt(targetRx * targetRx + targetRy * targetRy);
    const normDist = Math.min(dist / 40, 1);
    targetPriv = Math.pow(normDist, 1.3) * 0.95;
    angleVal.textContent = Math.round(normDist * 85) + '\u00B0';
  }

  rx   = lerp(rx,   targetRx,   0.08);
  ry   = lerp(ry,   targetRy,   0.08);
  priv = lerp(priv, targetPriv, 0.1);

  phone.style.transform = `rotateX(${rx}deg) rotateY(${ry}deg)`;

  if (mode === 'full') {
    screen.style.setProperty('--priv-opacity', priv);
    notif.style.setProperty('--notif-priv', 0);
  } else {
    screen.style.setProperty('--priv-opacity', 0);
    notif.style.setProperty('--notif-priv', priv);
  }

  requestAnimationFrame(tick);
}

tick();

// Scoped to #privacy-display — no longer affects the rest of the page
privacyDisplay.addEventListener('mousemove', function(e) {
  // Position snooper relative to the section
  const sectionRect = privacyDisplay.getBoundingClientRect();
  snooper.style.transform = `translate(${e.clientX - sectionRect.left}px, ${e.clientY - sectionRect.top}px) translate(-50%, -50%)`;

  hasInteracted = true;

  const rect = phone.getBoundingClientRect();
  const cx = rect.left + rect.width  / 2;
  const cy = rect.top  + rect.height / 2;
  const dx = e.clientX - cx;
  const dy = e.clientY - cy;

  const maxDist = Math.min(window.innerWidth, window.innerHeight) * 0.45;
  const dist    = Math.sqrt(dx * dx + dy * dy);
  const normDist = Math.min(dist / maxDist, 1);
  const maxTilt  = 40;

  targetRy = Math.max(-maxTilt, Math.min(maxTilt,  (dx / maxDist) * maxTilt));
  targetRx = Math.max(-maxTilt, Math.min(maxTilt, -(dy / maxDist) * maxTilt));
  targetPriv = Math.pow(normDist, 1.3) * 0.95;
  angleVal.textContent = Math.round(normDist * 85) + '\u00B0';
});

// Reset when mouse leaves the section (not the whole page)
privacyDisplay.addEventListener('mouseleave', function() {
  hasInteracted = false; // resume idle animation when cursor leaves
  targetRx   = 0;
  targetRy   = 0;
  targetPriv = 0;
  angleVal.textContent = '0\u00B0';
});