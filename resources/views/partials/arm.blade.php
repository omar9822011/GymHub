<style>
  .hero { position: relative; overflow: hidden; min-height: 580px; display: flex; align-items: center; }
  .hero > .container { position: relative; z-index: 1; }
  .hero h1, .hero p { max-width: 46%; }
  .hero h1 { background: linear-gradient(100deg, var(--bs-body-color) 45%, #22c55e); -webkit-background-clip: text; background-clip: text; color: transparent; }
  .hero .btn { transition: transform .2s ease, box-shadow .2s ease; }
  .hero .btn:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(34, 197, 94, .35); }
  #gym-arm { position: absolute; z-index: 2; inset-block: 10px; inset-inline-end: 2%; width: 50%; }
  #gym-arm canvas { display: block; }
  .gym-caption { position: absolute; bottom: 6px; inset-inline: 0; text-align: center; }
  .gym-caption strong { display: block; font-size: 1.15rem; margin-bottom: 8px; }
  .gym-caption button { width: 10px; height: 10px; padding: 0; margin: 0 4px; border: 0; border-radius: 9px; background: rgba(34, 197, 94, .3); transition: width .3s ease, background .3s ease; }
  .gym-caption button.on { width: 28px; background: #22c55e; }
  .feature, .plan { transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease; }
  .feature:hover, .plan:hover { transform: translateY(-8px); border-color: #22c55e; box-shadow: 0 16px 40px rgba(34, 197, 94, .18); }
  @media (max-width: 991px) {
    .hero { display: block; }
    .hero h1, .hero p { max-width: none; }
    #gym-arm { position: relative; inset: auto; width: 100%; height: 380px; margin-top: 24px; }
  }
</style>
<script>
const ghArm = () => {
  const hero = document.querySelector('.hero');
  if (!hero || !window.THREE) return;

  const box = document.createElement('div');
  box.id = 'gym-arm';
  box.setAttribute('aria-hidden', 'true');
  hero.appendChild(box);

  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
  renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
  renderer.outputEncoding = THREE.sRGBEncoding;
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.25;
  box.appendChild(renderer.domElement);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(30, 1, 0.1, 50);
  const color = hex => new THREE.Color(hex).convertSRGBToLinear();

  const studio = new THREE.Scene();
  studio.background = color(0x0b0e11);
  const panel = (hex, power, w, h, x, y, z) => {
    const m = new THREE.Mesh(
      new THREE.PlaneGeometry(w, h),
      new THREE.MeshBasicMaterial({ color: color(hex).multiplyScalar(power), side: THREE.DoubleSide })
    );
    m.position.set(x, y, z);
    m.lookAt(0, 0, 0);
    studio.add(m);
  };
  panel(0xffffff, 5, 8, 3, 0, 6, 3);
  panel(0xffffff, 2, 2, 8, -7, 1, 2);
  panel(0x22c55e, 5, 3, 7, 7, 0, -2);
  panel(0xffffff, 1.2, 10, 1, 0, -1, 8);
  scene.environment = new THREE.PMREMGenerator(renderer).fromScene(studio, 0.03).texture;

  const key = new THREE.DirectionalLight(0xffffff, 1.1);
  key.position.set(2, 4, 5);
  scene.add(key);

  [[0x22c55e, 2.5, -5, 2, -3], [0xffffff, 0.9, 5, 1, 2], [0x4ade80, 1.2, 0, -2, 2]].forEach(([hex, power, x, y, z]) => {
    const light = new THREE.PointLight(color(hex), power, 18);
    light.position.set(x, y, z);
    scene.add(light);
  });

  const canvasTexture = (size, paint) => {
    const c = document.createElement('canvas');
    c.width = c.height = size;
    paint(c.getContext('2d'), size);
    const t = new THREE.CanvasTexture(c);
    t.anisotropy = renderer.capabilities.getMaxAnisotropy();
    return t;
  };

  const knurl = canvasTexture(128, (g, s) => {
    g.fillStyle = '#000';
    g.fillRect(0, 0, s, s);
    g.strokeStyle = '#fff';
    g.lineWidth = 5;
    for (let i = -s; i <= s * 2; i += 16) {
      g.beginPath(); g.moveTo(i, 0); g.lineTo(i + s, s); g.stroke();
      g.beginPath(); g.moveTo(i, s); g.lineTo(i + s, 0); g.stroke();
    }
  });
  knurl.wrapS = knurl.wrapT = THREE.RepeatWrapping;
  knurl.repeat.set(6, 8);

  const label = canvasTexture(512, g => {
    g.fillStyle = '#e5e7eb';
    g.textAlign = 'center';
    g.textBaseline = 'middle';
    g.font = '800 62px Arial';
    g.fillText('GYM HUB', 256, 105);
    g.fillText('20 KG', 256, 407);
  });
  label.encoding = THREE.sRGBEncoding;

  const chrome = new THREE.MeshStandardMaterial({ color: color(0xdfe3e8), metalness: 1, roughness: 0.18 });
  const grip = new THREE.MeshStandardMaterial({ color: color(0xaeb4bd), metalness: 1, roughness: 0.38, bumpMap: knurl, bumpScale: 0.025 });
  const iron = new THREE.MeshStandardMaterial({ color: color(0x1b1f24), metalness: 0.65, roughness: 0.42 });
  const green = new THREE.MeshStandardMaterial({ color: color(0x16a34a), metalness: 0.8, roughness: 0.25 });

  const bell = new THREE.Group();
  let target = bell;

  const alongX = (geometry, material, x) => {
    const m = new THREE.Mesh(geometry, material);
    m.rotation.z = -Math.PI / 2;
    m.position.x = x;
    target.add(m);
    return m;
  };

  const turned = (points, material, x) => {
    const sharp = points.flatMap(([r, y]) => [new THREE.Vector2(r, y), new THREE.Vector2(r, y)]);
    return alongX(new THREE.LatheGeometry(sharp, 128), material, x);
  };

  const plate = (R, t, x) => {
    const h = t / 2;
    turned([
      [0.18, -h], [0.34, -h], [0.37, -h * 0.55], [R * 0.76, -h * 0.55], [R * 0.82, -h],
      [R - 0.07, -h], [R - 0.02, -h + 0.02], [R, -h + 0.07],
      [R, h - 0.07], [R - 0.02, h - 0.02], [R - 0.07, h],
      [R * 0.82, h], [R * 0.76, h * 0.55], [0.37, h * 0.55], [0.34, h], [0.18, h]
    ], iron, x);
    alongX(new THREE.CylinderGeometry(R + 0.006, R + 0.006, 0.05, 128, 1, true), green, x);
  };

  alongX(new THREE.CylinderGeometry(0.17, 0.17, 1.7, 64), grip, 0);

  [-1, 1].forEach(side => {
    alongX(new THREE.CylinderGeometry(0.19, 0.19, 1.2, 64), chrome, side * 1.4);
    alongX(new THREE.CylinderGeometry(0.3, 0.3, 0.1, 64), chrome, side * 0.92);
    plate(1.22, 0.3, side * 1.14);
    plate(0.98, 0.28, side * 1.45);
    alongX(new THREE.CylinderGeometry(0.33, 0.33, 0.2, 6), chrome, side * 1.7);
    alongX(new THREE.CylinderGeometry(0.22, 0.22, 0.12, 64), green, side * 1.95);

    const text = new THREE.Mesh(
      new THREE.PlaneGeometry(1.55, 1.55),
      new THREE.MeshStandardMaterial({ map: label, transparent: true, metalness: 0.3, roughness: 0.4 })
    );
    text.position.x = side * 1.595;
    text.rotation.y = side * Math.PI / 2;
    bell.add(text);
  });

  const part = (geometry, material, parent, x = 0, y = 0, z = 0) => {
    const m = new THREE.Mesh(geometry, material);
    m.position.set(x, y, z);
    parent.add(m);
    return m;
  };
  const lathe = points => new THREE.LatheGeometry(points.map(([r, y]) => new THREE.Vector2(r, y)), 96);

  const kettle = new THREE.Group();
  part(lathe([[0, -1.25], [0.6, -1.25], [0.72, -1.2], [0.98, -0.85], [1.08, -0.4], [0.98, 0.08], [0.7, 0.42], [0.35, 0.58], [0, 0.62]]), iron, kettle);
  part(new THREE.TorusGeometry(0.62, 0.16, 32, 96, Math.PI), chrome, kettle, 0, 0.82);
  [-0.62, 0.62].forEach(x => part(new THREE.CylinderGeometry(0.16, 0.2, 0.55, 48), chrome, kettle, x, 0.56));
  part(new THREE.TorusGeometry(1.085, 0.045, 24, 128), green, kettle, 0, -0.4).rotation.x = Math.PI / 2;

  const disc = new THREE.Group();
  target = new THREE.Group();
  target.rotation.y = Math.PI / 2;
  disc.add(target);
  plate(1.4, 0.36, 0);
  [-1, 1].forEach(side => part(new THREE.PlaneGeometry(1.75, 1.75),
    new THREE.MeshStandardMaterial({ map: label, transparent: true, metalness: 0.3, roughness: 0.4 }),
    disc, 0, 0, side * 0.19).rotation.y = side < 0 ? Math.PI : 0);

  const shaker = new THREE.Group();
  part(lathe([[0, -1.3], [0.55, -1.3], [0.62, -1.22], [0.72, 0.65], [0.7, 0.72], [0, 0.72]]), iron, shaker);
  part(lathe([[0, 0.7], [0.75, 0.7], [0.75, 0.98], [0.62, 1.08], [0.25, 1.12], [0.22, 1.36], [0, 1.38]]), green, shaker);
  part(new THREE.CylinderGeometry(0.69, 0.665, 0.45, 96, 1, true), green, shaker, 0, -0.3);

  const shade = new THREE.MeshBasicMaterial({
    transparent: true,
    depthWrite: false,
    map: canvasTexture(256, g => {
      const fade = g.createRadialGradient(128, 128, 0, 128, 128, 128);
      fade.addColorStop(0, 'rgba(0,0,0,.65)');
      fade.addColorStop(1, 'rgba(0,0,0,0)');
      g.fillStyle = fade;
      g.fillRect(0, 0, 256, 256);
    })
  });

  const items = [[bell, 0.72, -0.5], [kettle, 1, -0.3], [disc, 0.95, -0.45], [shaker, 1, 0]].map(([model, size, turn]) => {
    const holder = new THREE.Group();
    model.scale.setScalar(size);
    holder.add(model);
    part(new THREE.PlaneGeometry(3, 0.55), shade, holder, 0, -1.55);
    scene.add(holder);
    return { holder, model, turn };
  });

  const mouse = { x: 0, y: 0 };
  addEventListener('pointermove', e => {
    mouse.x = e.clientX / innerWidth - 0.5;
    mouse.y = e.clientY / innerHeight - 0.5;
  });

  const resize = () => {
    const w = box.clientWidth, h = box.clientHeight;
    if (!w || !h) return;
    renderer.setSize(w, h);
    camera.aspect = w / h;
    const far = Math.max(9.4, 12 / camera.aspect);
    camera.position.set(0, far * 0.14, far);
    camera.lookAt(0, 0, -1);
    camera.updateProjectionMatrix();
  };
  addEventListener('resize', resize);
  resize();

  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const stage = new THREE.Group();
  stage.position.y = -1.7;
  scene.add(stage);
  const flat = (geometry, opacity, y) => {
    const m = part(geometry, new THREE.MeshBasicMaterial({ color: color(0x22c55e), transparent: true, opacity, depthWrite: false, side: THREE.DoubleSide }), stage, 0, y);
    m.rotation.x = -Math.PI / 2;
    return m;
  };
  flat(new THREE.CircleGeometry(1.7, 96), 0.07, -0.02);
  flat(new THREE.RingGeometry(1.66, 1.72, 128), 0.9, 0);
  flat(new THREE.RingGeometry(2.05, 2.07, 128), 0.35, 0);
  const arcs = [0, 1, 2].map(i => flat(new THREE.RingGeometry(1.84, 1.91, 48, 1, i * Math.PI * 2 / 3, 0.9), 0.6, 0));

  const names = document.documentElement.lang === 'ar'
    ? ['دمبل', 'كيتل بل', 'قرص أوزان', 'شيكر البروتين']
    : ['Dumbbell', 'Kettlebell', 'Weight plate', 'Protein shaker'];
  const caption = document.createElement('div');
  caption.className = 'gym-caption';
  const title = caption.appendChild(document.createElement('strong'));
  box.appendChild(caption);

  let goal = 0, progress = 0, last = 0;
  const dots = names.map((name, i) => {
    const dot = caption.appendChild(document.createElement('button'));
    dot.type = 'button';
    dot.setAttribute('aria-label', name);
    dot.addEventListener('click', () => {
      goal += ((i - goal) % 4 + 6) % 4 - 2;
      last = performance.now();
    });
    return dot;
  });

  const frame = time => {
    const t = calm ? 0 : time / 1000;
    if (!calm && time - last > 3200) {
      goal++;
      last = time;
    }
    progress += (goal - progress) * (calm ? 1 : 0.055);
    const active = (goal % 4 + 4) % 4;
    title.textContent = names[active];
    dots.forEach((dot, i) => dot.classList.toggle('on', i === active));
    arcs.forEach(arc => arc.rotation.z = t * 0.5);

    items.forEach(({ holder, model, turn }, i) => {
      const angle = (i - progress) * Math.PI * 2 / items.length;
      const front = (Math.cos(angle) + 1) / 2;
      holder.position.set(Math.sin(angle) * 2.8, (1 - front) * 1.35, (front - 1) * 4);
      holder.scale.setScalar(0.62 + front * 0.46);
      model.position.y = Math.sin(t * 1.4 + i) * 0.1 * front;
      model.rotation.y = turn + Math.sin(t * 0.7 + i) * 0.4 + mouse.x * 0.7;
      model.rotation.x = 0.08 + mouse.y * 0.3;
    });

    renderer.render(scene, camera);
    requestAnimationFrame(frame);
  };
  requestAnimationFrame(frame);
};
if (window.innerWidth >= 992) {
  const lib = document.createElement('script');
  lib.src = 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';
  lib.onload = ghArm;
  document.head.appendChild(lib);
}
</script>