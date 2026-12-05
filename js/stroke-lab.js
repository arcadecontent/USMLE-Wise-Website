/* ============================================================
   USMLE Wise: Stroke Lab (/stroke-lab)
   Block an artery in a 3D Circle of Willis. The territory it feeds
   turns red on a glass brain, and the same data table (stroke-lab-data.js)
   drives the deficits panel, the body map, the visual-field chart and
   the quiz. The brain is built in code (no scan, no downloaded model);
   territories are drawn approximately.
   ============================================================ */
import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { ENTRIES, GROUPS, byId, fill, DOMINANCE_NOTE, CHEAT } from 'stroke-data';

const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const css = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();
const icons = () => { if (window.lucide) window.lucide.createIcons(); };
const DEV = new URLSearchParams(location.search).has('dev');

const C = {
  ink800: css('--uw-ink-800') || '#20222b', ink500: css('--uw-ink-500') || '#6d7080',
  blue100: css('--uw-blue-100') || '#d8ddf2', blue200: css('--uw-blue-200') || '#b0b9e4', blue300: css('--uw-blue-300') || '#818dd0',
  blue400: css('--uw-blue-400') || '#5260b5', blue500: css('--uw-blue-500') || '#2c3386', blue600: css('--uw-blue-600') || '#262c75',
  red400: css('--uw-red-400') || '#e94849', red500: css('--uw-red-500') || '#e32124', red600: css('--uw-red-600') || '#c61b1e',
  warn500: css('--uw-warning-500') || '#c98a14',
  mono: css('--font-mono') || 'monospace', sans: css('--font-sans') || 'system-ui, sans-serif',
};

/* ============================================================
   1. MATH + NOISE
   ============================================================ */
const sm = (a, b, x) => { const t = Math.min(1, Math.max(0, (x - a) / (b - a))); return t * t * (3 - 2 * t); };
const lerp = (a, b, t) => a + (b - a) * t;
const h3 = (x, y, z) => { const n = Math.sin(x * 127.1 + y * 311.7 + z * 74.7) * 43758.5453123; return n - Math.floor(n); };
function vn(x, y, z) {
  const xi = Math.floor(x), yi = Math.floor(y), zi = Math.floor(z);
  const xf = x - xi, yf = y - yi, zf = z - zi;
  const u = xf * xf * (3 - 2 * xf), v = yf * yf * (3 - 2 * yf), w = zf * zf * (3 - 2 * zf);
  const c = (a, b, d) => h3(xi + a, yi + b, zi + d);
  return lerp(lerp(lerp(c(0, 0, 0), c(1, 0, 0), u), lerp(c(0, 1, 0), c(1, 1, 0), u), v), lerp(lerp(c(0, 0, 1), c(1, 0, 1), u), lerp(c(0, 1, 1), c(1, 1, 1), u), v), w);
}
const fbm = (x, y, z) => vn(x, y, z) * 0.55 + vn(x * 2.03 + 7.1, y * 2.03, z * 2.03) * 0.3 + vn(x * 4.1, y * 4.1 + 3.3, z * 4.1) * 0.15;
const gyri = (x, y, z) => 1 - Math.abs(2 * fbm(x, y, z) - 1); // ridged 0..1: soft gyri with darker sulci

/* ============================================================
   2. PALETTE
   Scene units are centimetres. +x = the patient's LEFT, +y = up, +z = front.
   ============================================================ */
const TINT = {
  aca: new THREE.Color('#8f9fe6'),   // blue
  mcas: new THREE.Color('#f0d08c'),  // light gold
  mcai: new THREE.Color('#e3b86a'),  // deeper gold
  pca: new THREE.Color('#88cdb2'),   // mint
  none: new THREE.Color('#d6d9ec'),  // white matter / cut face
  cb: new THREE.Color('#cfd3ee'),
};
const NEUTRAL = new THREE.Color('#dfe1ef');
const INF = new THREE.Color(C.red500).lerp(new THREE.Color('#ffffff'), 0.06);
const DEEP = new THREE.Color('#6f7fcf');
const CAP_ID = { aca: 'aca', mcas: 'mcas', mcai: 'mcai', pca: 'pca' };

/* ============================================================
   3. TERRITORIES
   Each cortical surface point gets weights for ACA, MCA superior, MCA
   inferior and PCA territories from where it sits on the brain.
   ============================================================ */
const XM = 0.6;           // half the interhemispheric gap
const YC = 2.0, ZC = 0.2; // centre the dome is scaled about

// Sagittal outline of one hemisphere as [z, y] (front is +z)
const OUTLINE = [
  [8.4, 0.9], [8.2, 2.8], [7.2, 4.9], [5.2, 6.4], [2.4, 7.1], [-0.6, 7.2], [-3.4, 6.6], [-6.0, 5.0], [-7.9, 2.9], [-8.7, 0.6],
  [-8.4, -1.5], [-7.0, -2.8], [-4.8, -3.2], [-2.2, -3.0], [0.2, -2.9], [2.6, -2.6], [5.0, -2.2], [7.2, -1.4],
];
const rimCurve = new THREE.CatmullRomCurve3(OUTLINE.map(([z, y]) => new THREE.Vector3(z, y, 0)), true, 'centripetal');

function domeWeights(x, y, z, ny) {
  const a = x - XM;
  const zthr = -5.6 + 2.2 * (1 - sm(0.4, 3.2, a));
  let pca = 1 - sm(zthr - 0.6, zthr + 0.6, z);
  const ventral = sm(-0.15, -0.55, ny);
  pca = Math.max(pca, ventral * (1 - sm(0.2, 1.6, z)) * (1 - sm(4.6, 6.0, a)));
  const strip = (1 - sm(1.9, 3.0, a)) * sm(1.2, 2.6, y) * sm(-6.0, -4.2, z);
  const orb = ventral * sm(1.4, 2.6, z) * (1 - sm(2.0, 3.4, a));
  const aca = Math.max(strip, orb) * (1 - pca);
  const mca = Math.max(0, 1 - pca - aca);
  const zSplit = 0.4 - 0.37 * y; // the line behind the postcentral gyrus
  const sup = sm(-0.6, 0.9, z - zSplit);
  return [aca, mca * sup, mca * (1 - sup), pca, 0];
}
function templWeights(ny) {
  const pca = sm(-0.2, -0.6, ny);
  return [0, 0, 1 - pca, pca, 0];
}
function capWeights(y, z) {
  const zpos = -3.2 - 0.4 * Math.max(0, y - 1.0);
  const post = 1 - sm(zpos - 0.7, zpos + 0.7, z);
  const medTemp = (1 - sm(-1.3, -0.5, y)) * (1 - sm(-0.5, 1.5, z)) * sm(-6.5, -5.0, z) * 0 + (1 - sm(-1.3, -0.5, y)) * (1 - sm(0.8, 2.0, z));
  const pca = Math.max(post, medTemp);
  const ell = 1 - sm(0.85, 1.15, Math.sqrt(((z - 0.3) / 4.8) ** 2 + ((y - 1.6) / 1.7) ** 2));
  const none = ell * (1 - pca * 0.5);
  const rest = Math.max(0, 1 - none);
  return [rest * (1 - pca), 0, 0, rest * pca, none];
}
const ZONES = ['aca', 'mcas', 'mcai', 'pca', 'none'];

/* ============================================================
   4. GEOMETRY BUILDERS
   ============================================================ */
function paintedMesh(geo, W, zoneIds, shade, { opacity = 0.7, roughness = 0.82 } = {}) {
  const n = geo.attributes.position.count;
  geo.setAttribute('color', new THREE.BufferAttribute(new Float32Array(n * 3), 3));
  const mat = new THREE.MeshStandardMaterial({ vertexColors: true, roughness, metalness: 0, transparent: opacity < 1, opacity, side: THREE.FrontSide });
  const mesh = new THREE.Mesh(geo, mat);
  mesh.userData.paint = { W, zones: zoneIds, shade };
  mesh.userData.op = opacity;
  return mesh;
}

function orient(index, positions, outwardFn) {
  // flip triangle winding if the surface faces inward on average
  let s = 0; const a = new THREE.Vector3(), b = new THREE.Vector3(), c = new THREE.Vector3(), n = new THREE.Vector3(), cen = new THREE.Vector3();
  const step = Math.max(1, Math.floor(index.length / 3 / 400));
  for (let f = 0; f < index.length; f += 3 * step) {
    a.fromArray(positions, index[f] * 3); b.fromArray(positions, index[f + 1] * 3); c.fromArray(positions, index[f + 2] * 3);
    n.copy(b).sub(a).cross(c.clone().sub(a)); cen.copy(a).add(b).add(c).multiplyScalar(1 / 3);
    s += n.dot(outwardFn(cen));
  }
  if (s < 0) for (let f = 0; f < index.length; f += 3) { const t = index[f + 1]; index[f + 1] = index[f + 2]; index[f + 2] = t; }
}

function buildDome(sgn) {
  const NW = 150, NV = 56;
  const rp = []; for (let i = 0; i < NW; i++) rp.push(rimCurve.getPointAt(i / NW));
  const N = (NV + 1) * NW;
  const pos = new Float32Array(N * 3), vArr = new Float32Array(N);
  for (let j = 0; j <= NV; j++) {
    const v = (j / NV) * (Math.PI / 2), s = Math.sin(v), c = Math.pow(Math.cos(v), 0.78);
    for (let i = 0; i < NW; i++) {
      const z0 = rp[i].x, y0 = rp[i].y;
      const A = 6.5 - 1.0 * sm(3.5, 8.4, z0) - 0.6 * sm(-5.5, -8.7, z0);
      const k = j * NW + i;
      pos[k * 3] = XM + A * c; pos[k * 3 + 1] = YC + (y0 - YC) * s; pos[k * 3 + 2] = ZC + (z0 - ZC) * s;
      vArr[k] = v;
    }
  }
  const idx = [];
  for (let j = 0; j < NV; j++) for (let i = 0; i < NW; i++) {
    const a = j * NW + i, b = j * NW + (i + 1) % NW, c = (j + 1) * NW + i, d = (j + 1) * NW + (i + 1) % NW;
    idx.push(a, c, b, b, c, d);
  }
  const index = new Uint32Array(idx);
  orient(index, pos, (p) => new THREE.Vector3(p.x - XM, p.y - YC, p.z - ZC));
  const geo = new THREE.BufferGeometry();
  geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
  geo.setIndex(new THREE.BufferAttribute(index, 1));
  geo.computeVertexNormals();
  // soft gyri along the normal, tapered at the medial rim
  const nor = geo.attributes.normal;
  for (let k = 0; k < N; k++) {
    const x = pos[k * 3], y = pos[k * 3 + 1], z = pos[k * 3 + 2];
    const taper = 1 - sm(1.2, 1.55, vArr[k]);
    const d = 0.8 * (gyri(x * 0.55, y * 0.55, z * 0.55) - 0.5) * taper;
    pos[k * 3] += nor.getX(k) * d; pos[k * 3 + 1] += nor.getY(k) * d; pos[k * 3 + 2] += nor.getZ(k) * d;
  }
  geo.computeVertexNormals();
  return finishCortex(geo, sgn, (x, y, z, ny) => domeWeights(x, y, z, ny));
}

function buildCap(sgn) {
  const NW = 150, K = 16;
  const rp = []; for (let i = 0; i < NW; i++) rp.push(rimCurve.getPointAt(i / NW));
  const N = 1 + K * NW;
  const pos = new Float32Array(N * 3);
  pos[0] = XM; pos[1] = YC; pos[2] = ZC;
  for (let k = 1; k <= K; k++) for (let i = 0; i < NW; i++) {
    const q = 1 + (k - 1) * NW + i, t = k / K;
    pos[q * 3] = XM; pos[q * 3 + 1] = YC + (rp[i].y - YC) * t; pos[q * 3 + 2] = ZC + (rp[i].x - ZC) * t;
  }
  const idx = [];
  for (let i = 0; i < NW; i++) idx.push(0, 1 + i, 1 + (i + 1) % NW);
  for (let k = 1; k < K; k++) for (let i = 0; i < NW; i++) {
    const a = 1 + (k - 1) * NW + i, b = 1 + (k - 1) * NW + (i + 1) % NW, c = 1 + k * NW + i, d = 1 + k * NW + (i + 1) % NW;
    idx.push(a, c, b, b, c, d);
  }
  const index = new Uint32Array(idx);
  orient(index, pos, () => new THREE.Vector3(-1, 0, 0)); // the cap faces the midline
  const geo = new THREE.BufferGeometry();
  geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
  geo.setIndex(new THREE.BufferAttribute(index, 1));
  geo.computeVertexNormals();
  const W = new Float32Array(N * 5), shade = new Float32Array(N);
  for (let k = 0; k < N; k++) {
    const w = capWeights(pos[k * 3 + 1], pos[k * 3 + 2]);
    for (let z = 0; z < 5; z++) W[k * 5 + z] = w[z];
    shade[k] = 0.97;
  }
  if (sgn < 0) { for (let k = 0; k < N; k++) pos[k * 3] = -pos[k * 3]; flipWinding(geo); geo.computeVertexNormals(); }
  return paintedMesh(geo, W, ZONES, shade, { opacity: 0.88, roughness: 0.9 });
}

function flipWinding(geo) {
  const ix = geo.index.array;
  for (let f = 0; f < ix.length; f += 3) { const t = ix[f + 1]; ix[f + 1] = ix[f + 2]; ix[f + 2] = t; }
  geo.index.needsUpdate = true;
}

function finishCortex(geo, sgn, weightFn) {
  const pos = geo.attributes.position.array, nor = geo.attributes.normal, N = pos.length / 3;
  const W = new Float32Array(N * 5), shade = new Float32Array(N);
  for (let k = 0; k < N; k++) {
    const w = weightFn(pos[k * 3], pos[k * 3 + 1], pos[k * 3 + 2], nor.getY(k));
    let s = 0; for (let z = 0; z < 5; z++) s += w[z];
    for (let z = 0; z < 5; z++) W[k * 5 + z] = s > 0 ? w[z] / s : 0;
    shade[k] = 0.66 + 0.34 * gyri(pos[k * 3] * 0.55, pos[k * 3 + 1] * 0.55, pos[k * 3 + 2] * 0.55);
  }
  if (sgn < 0) { for (let k = 0; k < N; k++) pos[k * 3] = -pos[k * 3]; flipWinding(geo); geo.computeVertexNormals(); }
  return paintedMesh(geo, W, ZONES, shade, { opacity: 0.72 });
}

/** A lumpy ellipsoid. Returns a geometry whose per-vertex unit direction is kept for zoning. */
function ellipsoidGeo({ c, s, rot = [0, 0, 0], seg = [56, 36], amp = 0.1, freq = 0.7, mirror = 1 }) {
  const [nu, nv] = seg;
  const N = (nu + 1) * (nv + 1);
  const pos = new Float32Array(N * 3), dirs = new Float32Array(N * 3);
  const eul = new THREE.Euler(...rot);
  const q = new THREE.Quaternion().setFromEuler(eul);
  const v = new THREE.Vector3();
  let k = 0;
  for (let j = 0; j <= nv; j++) {
    const phi = Math.PI * j / nv;
    for (let i = 0; i <= nu; i++, k++) {
      const th = 2 * Math.PI * i / nu;
      const d = [Math.sin(phi) * Math.cos(th), Math.cos(phi), Math.sin(phi) * Math.sin(th)];
      dirs[k * 3] = d[0]; dirs[k * 3 + 1] = d[1]; dirs[k * 3 + 2] = d[2];
      const n = Math.hypot(d[0] / s[0], d[1] / s[1], d[2] / s[2]);
      const nrm = [d[0] / s[0] / n, d[1] / s[1] / n, d[2] / s[2] / n];
      const disp = amp * (gyri((c[0] + d[0] * s[0]) * freq, (c[1] + d[1] * s[1]) * freq, (c[2] + d[2] * s[2]) * freq) - 0.5);
      v.set(d[0] * s[0] + nrm[0] * disp, d[1] * s[1] + nrm[1] * disp, d[2] * s[2] + nrm[2] * disp).applyQuaternion(q);
      pos[k * 3] = (c[0] + v.x) * mirror; pos[k * 3 + 1] = c[1] + v.y; pos[k * 3 + 2] = c[2] + v.z;
    }
  }
  const idx = [];
  for (let j = 0; j < nv; j++) for (let i = 0; i < nu; i++) {
    const a = j * (nu + 1) + i, b = a + 1, cc = a + nu + 1, dd = cc + 1;
    idx.push(a, cc, b, b, cc, dd);
  }
  const index = new Uint32Array(idx);
  orient(index, pos, (p) => p.clone().sub(new THREE.Vector3(c[0] * mirror, c[1], c[2])));
  const geo = new THREE.BufferGeometry();
  geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
  geo.setIndex(new THREE.BufferAttribute(index, 1));
  geo.computeVertexNormals();
  geo.userData.dirs = dirs;
  return geo;
}

function buildTemporal(sgn) {
  const geo = ellipsoidGeo({ c: [XM + 4.7, -2.9, -0.5], s: [2.3, 1.9, 4.9], rot: [0.2, sgn * -0.05, 0], seg: [64, 40], amp: 0.8, freq: 0.55, mirror: sgn });
  const nor = geo.attributes.normal, pos = geo.attributes.position.array, N = pos.length / 3;
  const W = new Float32Array(N * 5), shade = new Float32Array(N);
  for (let k = 0; k < N; k++) {
    const w = templWeights(nor.getY(k));
    for (let z = 0; z < 5; z++) W[k * 5 + z] = w[z];
    shade[k] = 0.66 + 0.34 * gyri(Math.abs(pos[k * 3]) * 0.55, pos[k * 3 + 1] * 0.55, pos[k * 3 + 2] * 0.55);
  }
  return paintedMesh(geo, W, ZONES, shade, { opacity: 0.72 });
}

function buildCerebellum(sgn) {
  const geo = ellipsoidGeo({ c: [3.0, -3.0, -4.0], s: [3.3, 1.9, 3.0], rot: [0.12, sgn * 0.1, 0], seg: [64, 40], amp: 0.1, freq: 1.7, mirror: sgn });
  const dirs = geo.userData.dirs, N = dirs.length / 3;
  // zones: 0 = SCA (upper), 1 = AICA (lower front), 2 = PICA (lower back)
  const W = new Float32Array(N * 3), shade = new Float32Array(N);
  const pos = geo.attributes.position.array;
  for (let k = 0; k < N; k++) {
    const dy = dirs[k * 3 + 1], dz = dirs[k * 3 + 2];
    const up = sm(0.0, 0.22, dy);
    const lowFront = (1 - up) * sm(0.3, 0.62, dz);
    const lowBack = (1 - up) * (1 - sm(0.3, 0.62, dz));
    const s = up + lowFront + lowBack || 1;
    W[k * 3] = up / s; W[k * 3 + 1] = lowFront / s; W[k * 3 + 2] = lowBack / s;
    // folia: fine ridges running side to side
    shade[k] = 0.88 + 0.12 * Math.sin(pos[k * 3 + 1] * 12 + gyri(pos[k * 3] * 0.4, 0, pos[k * 3 + 2] * 0.4) * 2.4);
  }
  return paintedMesh(geo, W, ['cbS', 'cbA', 'cbP'], shade, { opacity: 0.86, roughness: 0.85 });
}

/* ---- brainstem: a lathe with a ventral pontine bulge ---- */
const BS_Y = [2.4, 1.4, 0.2, -0.5, -1.4, -2.4, -2.9, -3.4, -4.6, -6.0, -6.6, -8.4];
const BS_R = [1.15, 1.25, 1.32, 1.55, 1.95, 1.85, 1.45, 1.38, 1.2, 1.0, 0.85, 0.8];
function bsRadius(y) {
  for (let i = 0; i < BS_Y.length - 1; i++) {
    if (y <= BS_Y[i] && y >= BS_Y[i + 1]) { const t = (BS_Y[i] - y) / (BS_Y[i] - BS_Y[i + 1]); return lerp(BS_R[i], BS_R[i + 1], t * t * (3 - 2 * t)); }
  }
  return BS_R[BS_R.length - 1];
}
const bulge = (y) => 0.3 * Math.exp(-((y + 1.3) ** 2) / 0.9);
/** A point on (or just off) the brainstem surface in brainstem-local space. ang: 0 = front, 90 = side, 180 = back. */
function bsPt(y, angDeg, lift = 0.12, sgn = 1) {
  const a = angDeg * Math.PI / 180, r = bsRadius(y) + lift;
  const front = Math.cos(a) > 0 ? bulge(y) * Math.cos(a) : 0;
  return new THREE.Vector3(sgn * Math.sin(a) * r, y, Math.cos(a) * (r * 0.9 + front));
}
function buildBrainstem() {
  const pts = BS_Y.map((y, i) => new THREE.Vector2(BS_R[i], y)).reverse();
  const geo = new THREE.LatheGeometry(pts, 56);
  const p = geo.attributes.position;
  for (let k = 0; k < p.count; k++) {
    const y = p.getY(k), z = p.getZ(k);
    p.setZ(k, z * 0.9 + (z > 0 ? bulge(y) * (z / Math.max(0.01, bsRadius(y))) : 0));
  }
  geo.computeVertexNormals();
  return new THREE.Mesh(geo, new THREE.MeshStandardMaterial({ color: new THREE.Color('#c9cfee'), roughness: 0.7, transparent: true, opacity: 0.78 }));
}

/* ============================================================
   5. THE BRAIN SCENE
   ============================================================ */
const KEY_ENTRY = Object.fromEntries(ENTRIES.map((e) => [e.id.toUpperCase(), e.id]));
const sgnOf = (side) => (side === 'L' ? 1 : -1);

// hw / hh: half-width and half-height (cm) the view must keep in frame, so the distance adapts to the canvas shape
const VIEWS = {
  base: { dir: [0.02, -1, 0.3], hw: 8.6, hh: 10.6, target: [0, -4.2, -1.0], labels: true },
  left: { dir: [1, 0.06, 0.1], hw: 10.6, hh: 9.4, target: [0, -1.4, -1.0] },
  right: { dir: [-1, 0.06, 0.1], hw: 10.6, hh: 9.4, target: [0, -1.4, -1.0] },
  front: { dir: [0, 0.08, 1], hw: 8.4, hh: 9.4, target: [0, -1.5, 0] },
  top: { dir: [0, 1, 0.14], hw: 8.4, hh: 10.4, target: [0, 0, -0.5] },
  bsL: { dir: [0.35, -0.45, 1], hw: 6.6, hh: 6.4, target: [0, -5.6, -3.2], labels: true, stem: true },
  bsR: { dir: [-0.35, -0.45, 1], hw: 6.6, hh: 6.4, target: [0, -5.6, -3.2], labels: true, stem: true },
  medL: { dir: [-1, 0.04, 0.08], hw: 10.6, hh: 9.4, target: [0, -1.5, -1.0] }, // the LEFT hemisphere's medial face, seen from the right
  medR: { dir: [1, 0.04, 0.08], hw: 10.6, hh: 9.4, target: [0, -1.5, -1.0] },
};
const TAN = Math.tan(THREE.MathUtils.degToRad(15));

const Brain = (() => {
  const host = $('#slHost');
  let renderer, scene, camera, controls, ok = false;
  let bs, pivot;
  const painted = [];           // {mesh, side, kind}
  const deep = {};              // region -> side -> {mesh, base}
  const blobs = {};             // region -> side -> mesh
  const sideObjs = { L: [], R: [] };
  const deepSet = new Set();
  const vessels = [];           // {mesh, hit, key, entry, side, curve}
  const mainOf = {};            // key -> side -> mesh (for the occlusion marker)
  const labels = [];            // {sprite, side}
  let marker, state = { entry: null, side: 'L' }, prog = 1, dim = 0;
  let camTween = null, hovered = null, labelsOn = true, hideSide = null, curLabels = true, curStem = false, camDist = 40;
  const ray = new THREE.Raycaster();
  const cortex = { L: [], R: [] };

  function lights() {
    scene.add(new THREE.HemisphereLight(0xffffff, new THREE.Color(C.blue100), 1.25));
    const key = new THREE.DirectionalLight(0xffffff, 1.6); key.position.set(10, 14, 22); scene.add(key);
    const rim = new THREE.DirectionalLight(new THREE.Color(C.blue300), 1.0); rim.position.set(-14, 6, -16); scene.add(rim);
  }

  function snap(side, kind, a, b, lift = 0.1) {
    const sg = sgnOf(side);
    let origin, dir;
    if (kind === 'lat') { origin = new THREE.Vector3(sg * 30, b, a); dir = new THREE.Vector3(-sg, 0, 0); }        // a = z, b = y
    else if (kind === 'down') { origin = new THREE.Vector3(sg * a, 30, b); dir = new THREE.Vector3(0, -1, 0); }   // a = |x|, b = z
    else { origin = new THREE.Vector3(sg * a, -30, b); dir = new THREE.Vector3(0, 1, 0); }                        // 'up'
    ray.set(origin, dir);
    const hit = ray.intersectObjects(cortex[side], false)[0];
    if (!hit) return null;
    return hit.point.clone().addScaledVector(hit.face.normal, lift);
  }

  function mirror(pts, side) { return pts.map((p) => new THREE.Vector3(p.x * sgnOf(side), p.y, p.z)); }
  const V = (x, y, z) => new THREE.Vector3(x, y, z);

  function addVessel(key, side, pts, r, { parent = scene, main = true, hitR } = {}) {
    const curve = new THREE.CatmullRomCurve3(pts, false, 'centripetal');
    const segs = Math.max(20, Math.round(curve.getLength() * 9));
    const mat = new THREE.MeshStandardMaterial({ color: new THREE.Color(C.blue500), roughness: 0.35, metalness: 0, emissive: new THREE.Color(0x000000) });
    const mesh = new THREE.Mesh(new THREE.TubeGeometry(curve, segs, r, 10, false), mat);
    const hit = new THREE.Mesh(new THREE.TubeGeometry(curve, Math.max(10, segs >> 1), hitR || Math.max(r * 2.2, 0.34), 6, false), new THREE.MeshBasicMaterial({ visible: false }));
    mesh.renderOrder = 5;
    const rec = { mesh, hit, key, entry: KEY_ENTRY[key], side, curve };
    mesh.userData = hit.userData = { rec };
    parent.add(mesh); parent.add(hit);
    vessels.push(rec);
    if (main) { (mainOf[key] ||= {})[side] = rec; }
    if (side === 'L' || side === 'R') sideObjs[side].push(mesh, hit);
    return rec;
  }

  /* ---------- build ---------- */
  function build() {
    const W = host.clientWidth || 800, H = host.clientHeight || 600;
    renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(W, H);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    host.appendChild(renderer.domElement);
    scene = new THREE.Scene();
    camera = new THREE.PerspectiveCamera(30, W / H, 0.5, 300);
    lights();

    // brainstem group (tilted back a little)
    bs = new THREE.Group(); bs.position.set(0, -3.0, -2.6); bs.rotation.x = 0.22; scene.add(bs);
    bs.add(buildBrainstem());
    scene.updateMatrixWorld(true);
    const bsW = (v) => bs.localToWorld(v.clone());

    // cortex, caps, temporal lobes, cerebellum, per side
    [['L', 1], ['R', -1]].forEach(([side, sg]) => {
      const dome = buildDome(sg), temp = buildTemporal(sg), cap = buildCap(sg), cb = buildCerebellum(sg);
      scene.add(dome, temp, cap); bs.add(cb);
      painted.push({ mesh: dome, side, kind: 'cortex' }, { mesh: temp, side, kind: 'cortex' }, { mesh: cap, side, kind: 'cap' }, { mesh: cb, side, kind: 'cb' });
      cortex[side].push(dome, temp);
      sideObjs[side].push(dome, temp, cap, cb);
    });
    scene.updateMatrixWorld(true);

    buildDeep();
    buildLesions();
    buildVessels(bsW);
    buildLabels();

    // occlusion marker
    marker = new THREE.Mesh(new THREE.SphereGeometry(0.34, 24, 16), new THREE.MeshStandardMaterial({ color: new THREE.Color(C.red600), emissive: new THREE.Color(C.red500), emissiveIntensity: 0.55 }));
    marker.visible = false; marker.renderOrder = 8; scene.add(marker);

    // side letters
    ['L', 'R'].forEach((side) => {
      const sp = textSprite(side === 'L' ? 'L' : 'R', { size: 96, color: C.blue600, bold: true });
      sp.scale.set(2.6, 2.6, 1); sp.position.set(sgnOf(side) * 4.2, 2, 11.2); sp.userData.side = side;
      scene.add(sp); sideObjs[side].push(sp); labels.push({ sprite: sp, side, always: true });
    });

    controls = new OrbitControls(camera, renderer.domElement);
    controls.enableZoom = false; controls.enablePan = false; controls.enableDamping = true; controls.dampingFactor = 0.08;
    controls.rotateSpeed = 0.8;
    setCamera('base', false);
    controls.addEventListener('start', () => { camTween = null; $('.hl-heart').classList.add('is-touched'); });

    // pointer: hover, click
    const ndc = new THREE.Vector2(); let down = null;
    const pickAt = (e) => {
      const r = renderer.domElement.getBoundingClientRect();
      ndc.set(((e.clientX - r.left) / r.width) * 2 - 1, -((e.clientY - r.top) / r.height) * 2 + 1);
      ray.setFromCamera(ndc, camera);
      const list = vessels.filter((v) => v.mesh.visible && !(curStem && !STEM_KEYS.has(v.key) && !(state.entry && v.entry === state.entry))).map((v) => v.hit);
      const hit = ray.intersectObjects(list, false)[0];
      return hit ? { rec: hit.object.userData.rec, point: hit.point } : null;
    };
    renderer.domElement.addEventListener('pointerdown', (e) => { down = [e.clientX, e.clientY]; });
    renderer.domElement.addEventListener('pointerup', (e) => {
      if (!down || Math.hypot(e.clientX - down[0], e.clientY - down[1]) > 6) { down = null; return; }
      down = null;
      const h = pickAt(e); if (!h) return;
      let id = h.rec.entry;
      if (id === 'ba' && h.point.clone().applyMatrix4(bs.matrixWorld.clone().invert()).y > -0.95) id = 'batip'; // upper basilar
      Brain.onPick(id, h.rec.side === 'M' ? null : h.rec.side);
    });
    renderer.domElement.addEventListener('pointermove', (e) => {
      if (e.buttons) { setHover(null); return; }
      const h = pickAt(e); setHover(h ? h.rec : null, e);
    });
    renderer.domElement.addEventListener('pointerleave', () => setHover(null));

    new ResizeObserver(() => {
      const w = host.clientWidth, h = host.clientHeight;
      if (!w || !h) return;
      renderer.setSize(w, h); camera.aspect = w / h; camera.updateProjectionMatrix();
    }).observe(host);

    new IntersectionObserver((en) => { visible = en[0].isIntersecting; }).observe(host);
    ok = true;
    paintAll();
    renderer.setAnimationLoop(frame);
  }
  let visible = true;

  /* ---------- deep structures ---------- */
  function buildDeep() {
    const mk = (geo, region, side, color) => {
      const mesh = new THREE.Mesh(geo, new THREE.MeshStandardMaterial({ color: color.clone(), roughness: 0.55, emissive: new THREE.Color(0x000000) }));
      mesh.userData.base = color.clone();
      ((deep[region] ||= {})[side] ||= []).push(mesh);
      scene.add(mesh); sideObjs[side].push(mesh); deepSet.add(mesh);
      return mesh;
    };
    const tubeG = (pts, r) => new THREE.TubeGeometry(new THREE.CatmullRomCurve3(pts, false, 'centripetal'), 40, r, 12, false);
    const ell = (c, s, rot = [0, 0, 0]) => ellipsoidGeo({ c, s, rot, seg: [32, 20], amp: 0 });
    const IC = new THREE.Color('#9aa6e0'), AMB = new THREE.Color(C.warn500);
    [['L', 1], ['R', -1]].forEach(([side, sg]) => {
      // thalamus
      mk(ell([1.7 * sg, 0.5, -1.8], [1.2, 1.1, 1.8]), 'thalamus', side, DEEP);
      // lentiform nucleus (putamen + globus pallidus)
      mk(ell([4.0 * sg, 0.2, 0.6], [0.95, 1.55, 2.3], [0, sg * 0.35, 0]), 'lentiform', side, DEEP);
      // caudate: head and a C-shaped body
      mk(new THREE.SphereGeometry(0.85, 24, 16).translate(2.0 * sg, 1.8, 3.0), 'caudate', side, DEEP);
      mk(tubeG([V(2.1 * sg, 2.0, 3.0), V(2.5 * sg, 3.1, 1.8), V(2.9 * sg, 3.5, 0.2), V(3.0 * sg, 3.0, -1.8), V(3.2 * sg, 1.5, -3.0)], 0.5), 'caudate', side, DEEP);
      // internal capsule: anterior limb, then posterior limb
      mk(tubeG([V(2.9 * sg, 1.5, 3.0), V(2.8 * sg, 1.2, 1.8), V(2.6 * sg, 0.9, 0.9)], 0.34), 'icAnt', side, IC);
      mk(tubeG([V(2.6 * sg, 0.9, 0.9), V(2.5 * sg, 0.7, -0.6), V(2.3 * sg, 0.3, -1.9), V(1.7 * sg, -1.4, -2.6)], 0.34), 'icPost', side, IC);
      // optic tract and lateral geniculate body
      mk(tubeG([V(0.7 * sg, -3.0, 3.0), V(1.7 * sg, -2.9, 0.8), V(2.4 * sg, -2.0, -1.6), V(2.6 * sg, -0.6, -2.8)], 0.2), 'optic', side, AMB);
      mk(new THREE.SphereGeometry(0.42, 16, 12).translate(2.7 * sg, -0.5, -2.9), 'optic', side, AMB);
    });
  }

  /* ---------- lesion blobs (brainstem and thalamus) ---------- */
  function buildLesions() {
    const mkBlob = (region, side, parent, c, s) => {
      const m = new THREE.Mesh(new THREE.SphereGeometry(1, 24, 16), new THREE.MeshStandardMaterial({ color: new THREE.Color(C.red500), emissive: new THREE.Color(C.red500), emissiveIntensity: 0.35, roughness: 0.5 }));
      m.position.set(...c); m.userData.s = s; m.scale.set(0, 0, 0); m.visible = false; m.renderOrder = 2;
      parent.add(m);
      ((blobs[region] ||= {})[side] = m);
      return m;
    };
    [['L', 1], ['R', -1]].forEach(([side, sg]) => {
      // thalamus (scene space)
      mkBlob('thalLat', side, scene, [2.3 * sg, 0.3, -2.6], [0.7, 0.65, 1.0]);
      mkBlob('thalMed', side, scene, [1.0 * sg, 0.6, -1.3], [0.55, 0.75, 1.05]);
      // brainstem (local space): x = side, y = level, z = front/back
      mkBlob('mid', side, bs, [0.55 * sg, 0.9, 0.55], [0.55, 0.95, 0.6]);
      mkBlob('ponsV', side, bs, [0.7 * sg, -1.4, 1.0], [0.75, 1.2, 0.6]);
      mkBlob('ponsLat', side, bs, [1.25 * sg, -2.0, 0.0], [0.7, 0.8, 0.9]);
      mkBlob('ponsLatS', side, bs, [1.1 * sg, -0.8, -0.1], [0.7, 0.7, 0.8]);
      mkBlob('medLat', side, bs, [0.85 * sg, -4.3, -0.15], [0.6, 1.2, 0.65]);
      mkBlob('medMed', side, bs, [0.3 * sg, -4.5, 0.55], [0.4, 1.3, 0.4]);
    });
  }

  /* ---------- vessels ---------- */
  function buildVessels(bsW) {
    const along = (list) => list.map((a) => V(...a));
    // anchors in world space
    const baTip = bsW(V(0, 0.15, 1.45));
    ['L', 'R'].forEach((side) => {
      const sg = sgnOf(side);
      const m = (pts) => pts.map((p) => V(p.x * sg, p.y, p.z));

      // Internal carotid
      addVessel('ICA', side, m(along([[3.3, -6.8, -0.6], [3.2, -6.0, -0.2], [2.8, -4.8, 0.6], [2.5, -3.8, 1.4], [2.3, -3.3, 1.9]])), 0.26);
      // Anterior cerebral: A1, ACom junction, then up the interhemispheric fissure over the corpus callosum
      addVessel('ACA', side, m(along([[2.3, -3.3, 1.9], [1.3, -3.2, 3.1], [0.34, -3.0, 3.9], [0.32, -2.4, 4.7], [0.32, -0.3, 5.6], [0.32, 2.0, 5.8], [0.32, 3.6, 5.0], [0.32, 4.5, 3.0], [0.32, 4.8, 0.5], [0.32, 4.4, -2.0], [0.32, 3.8, -3.8]])), 0.15);
      // callosomarginal branch to the medial surface
      addVessel('ACA', side, m(along([[0.32, 3.6, 5.0], [0.32, 5.0, 4.0], [0.32, 6.1, 2.0], [0.32, 6.6, -0.8], [0.32, 6.2, -3.0]])), 0.085, { main: false });

      // Middle cerebral: M1 stem to the Sylvian fissure, then superior and inferior divisions on the lateral surface
      const s0 = snap(side, 'lat', 1.5, 0.2, 0.1) || V(6.6 * sg, 0.2, 1.5);
      addVessel('MCA1', side, m(along([[2.3, -3.3, 1.9], [3.4, -3.0, 2.2], [4.4, -2.4, 2.3], [5.3, -1.6, 2.1]])).concat([s0]), 0.2);
      const branch = (key, list, r) => {
        const pts = list.map(([z, y]) => snap(side, 'lat', z, y, 0.1)).filter(Boolean);
        if (pts.length > 2) addVessel(key, side, [s0, ...pts.slice(1)], r, { main: key === 'MCA2S' ? list === SUP[1] : list === INF[1] });
      };
      const SUP = [
        [[1.5, 0.2], [3.0, 1.0], [5.0, 1.8], [7.0, 1.6]],
        [[1.5, 0.2], [1.8, 2.5], [2.0, 4.8], [1.8, 6.2]],
        [[1.5, 0.2], [0.4, 2.4], [-0.6, 4.6], [-1.4, 6.0]],
        [[1.5, 0.2], [-0.6, 1.6], [-2.4, 3.2], [-3.6, 4.8]],
      ];
      const INF = [
        [[1.5, 0.0], [3.2, -1.4], [5.0, -2.4]],
        [[1.5, 0.0], [0.0, -1.4], [-1.5, -2.2], [-3.0, -2.6]],
        [[0.8, 0.0], [-1.2, 0.2], [-3.0, 0.5], [-4.8, 1.0]],
        [[0.8, 0.0], [-1.6, 1.6], [-3.4, 2.8], [-5.2, 3.6]],
      ];
      SUP.forEach((l) => branch('MCA2S', l, 0.075));
      INF.forEach((l) => branch('MCA2I', l, 0.075));

      // Lenticulostriates: thin comb rising off M1 into the basal ganglia
      [[3.5, 2.1, 0.3], [4.0, 2.2, 0.0], [4.5, 2.3, -0.3]].forEach(([x, z, dz], i) => {
        addVessel('LSA', side, m(along([[x, -2.95 + i * 0.1, z], [x - 0.15, -1.8, z - 0.5 + dz * 0.5], [x - 0.35, -0.2, z - 1.0 + dz], [x - 0.5, 1.0, z - 1.4 + dz]])), 0.055, { main: i === 1, hitR: 0.36 });
      });

      // Anterior choroidal: from the carotid back along the optic tract
      addVessel('ACHA', side, m(along([[2.5, -3.35, 1.3], [2.8, -3.0, 0.2], [3.0, -2.2, -1.1], [2.9, -1.4, -2.2]])), 0.065, { hitR: 0.36 });

      // Brainstem-hugging vessels, built in brainstem space
      const L = (pts) => pts.map((p) => V(p.x * (side === 'L' ? 1 : 1), p.y, p.z));
      const bsPts = (list) => list.map(([y, ang, lift]) => bsPt(y, ang, lift ?? 0.14, sg));

      // Vertebral
      addVessel('VA', side, bsPts([[-7.4, 62], [-6.0, 52], [-4.8, 36], [-3.8, 20], [-3.15, 5]]), 0.23, { parent: bs });
      // PICA: loops back around the medulla to the underside of the cerebellum
      const pica = bsPts([[-4.2, 34], [-4.5, 80], [-5.0, 120], [-5.7, 150]]);
      pica.push(V(1.5 * sg, -6.6, -2.2), V(2.0 * sg, -6.9, -3.6));
      addVessel('PICA', side, pica, 0.1, { parent: bs });
      // AICA: from the lower basilar, out around the pons toward the cerebellopontine angle
      const aica = bsPts([[-2.7, 10, 0.2], [-2.5, 40, 0.2], [-2.4, 75, 0.2], [-2.45, 105, 0.2]]);
      aica.push(V(2.4 * sg, -2.8, -2.6));
      addVessel('AICA', side, aica, 0.095, { parent: bs });
      // SCA: from the top of the basilar around the upper pons onto the top of the cerebellum
      const sca = bsPts([[-0.55, 25, 0.2], [-0.75, 60, 0.2], [-0.95, 95, 0.2], [-1.05, 125, 0.2]]);
      sca.push(V(2.2 * sg, -0.9, -3.5), V(3.0 * sg, -1.1, -4.6));
      addVessel('SCA', side, sca, 0.105, { parent: bs });
      // Paramedian pontine perforators
      [-2.2, -1.5, -0.8].forEach((y, i) => {
        addVessel('PPB', side, [bsPt(y, 5, 0.18, sg), bsPt(y, 14, -0.45, sg)], 0.055, { parent: bs, main: i === 1, hitR: 0.34 });
      });
      // Branches of the vertebral to the anterior spinal artery (medial medulla)
      addVessel('ASA', side, [bsPt(-3.6, 22, 0.16, sg), bsPt(-4.2, 12, 0.16, sg), bsPt(-4.7, 2, 0.16, sg)], 0.07, { parent: bs });
      addVessel('ASA', side, [bsPt(-4.2, 10, 0.16, sg), bsPt(-4.3, 8, -0.5, sg)], 0.06, { parent: bs, main: false, hitR: 0.34 });

      // Posterior cerebral: P1 (with perforators), PCOM, then P2 and the cortical branches
      const j = V(1.8 * sg, -3.4, -1.9);
      addVessel('P1', side, [V(baTip.x + 0.18 * sg, baTip.y, baTip.z), V(1.0 * sg, -3.3, -1.5), j], 0.14);
      [[0.6, -3.3, -1.6], [1.2, -3.4, -1.7]].forEach(([x, y, z]) => addVessel('P1', side, [V(x * sg, y, z), V(x * sg * 0.85, y + 0.9, z + 0.1)], 0.045, { main: false, hitR: 0.34 }));
      addVessel('PCOM', side, [V(2.45 * sg, -3.35, 1.3), V(2.2 * sg, -3.5, -0.2), j], 0.075, { hitR: 0.36 });
      addVessel('PCA', side, [j, V(2.4 * sg, -3.5, -3.2), V(2.0 * sg, -3.2, -4.8), V(0.45 * sg, -2.0, -5.0), V(0.36 * sg, 0.0, -6.4), V(0.36 * sg, 1.0, -8.0)], 0.14);
      addVessel('PCA', side, [V(0.4 * sg, -0.4, -6.2), V(0.36 * sg, 1.6, -5.4), V(0.36 * sg, 3.0, -4.4), V(0.36 * sg, 5.0, -4.8)], 0.07, { main: false });
      const t1 = [[2.0, -3.2], [3.4, -2.4], [4.6, -1.4]].map(([x, z]) => snap(side, 'up', x, z, 0.1)).filter(Boolean);
      if (t1.length > 1) addVessel('PCA', side, [V(2.3 * sg, -3.4, -3.3), ...t1], 0.08, { main: false });
    });

    // Midline vessels
    addVessel('ACOM', 'M', [V(0.34, -3.0, 3.9), V(-0.34, -3.0, 3.9)], 0.1, { hitR: 0.36 });
    const baLocal = [[-3.2, 0, 1.5], [-2.4, 0, 1.97], [-1.4, 0, 2.1], [-0.5, 0, 1.72], [0.15, 0, 1.46]].map(([y, , z]) => V(0, y, z));
    const body = baLocal.slice(0, 4);
    addVessel('BA', 'M', body, 0.27, { parent: bs });
    addVessel('BATIP', 'M', [baLocal[3], baLocal[4]].concat([V(0, 0.3, 1.45)]), 0.27, { parent: bs });
    // anterior spinal artery down the front of the medulla (decorative)
    const asaMid = addVessel('ASA', 'M', [bsPt(-4.7, 0, 0.16), bsPt(-6.2, 0, 0.16), bsPt(-8.2, 0, 0.16)], 0.07, { parent: bs, main: false });
    asaMid.hit.visible = true;
  }

  /* ---------- labels ---------- */
  function textSprite(txt, { size = 44, color = C.ink800, bold = true, halo = true } = {}) {
    const cv = document.createElement('canvas'); cv.width = 320; cv.height = 128;
    const g = cv.getContext('2d');
    g.font = `${bold ? 700 : 500} ${size}px ${C.sans}`; g.textAlign = 'center'; g.textBaseline = 'middle';
    if (halo) { g.lineWidth = 10; g.strokeStyle = 'rgba(255,255,255,0.92)'; g.lineJoin = 'round'; g.strokeText(txt, 160, 66); }
    g.fillStyle = color; g.fillText(txt, 160, 66);
    const tex = new THREE.CanvasTexture(cv); tex.colorSpace = THREE.SRGBColorSpace;
    const sp = new THREE.Sprite(new THREE.SpriteMaterial({ map: tex, depthTest: false, transparent: true }));
    sp.renderOrder = 20; sp.scale.set(4, 1.6, 1);
    return sp;
  }
  function buildLabels() {
    // [vessel, text, where along it, offset (x is "outward"), side, group: c = circle, s = stem]
    const L = [['ICA', 'ICA', 0.12, [1.9, -0.3, 0.1], 'L', 'c'], ['ACA', 'ACA', 0.17, [2.1, -0.2, 0.9], 'R', 'c'], ['MCA1', 'MCA', 0.5, [1.9, -0.9, 0.9], 'L', 'c'], ['ACOM', 'ACom', 0.5, [0, 0.1, 1.5], 'M', 'c'],
      ['PCOM', 'PCom', 0.5, [1.2, -0.3, 0.3], 'L', 'c'], ['PCA', 'PCA', 0.3, [3.0, -0.2, -0.3], 'L', 'c'], ['BA', 'Basilar', 0.3, [-1.9, -0.2, 0.2], 'M', 's'], ['VA', 'Vertebral', 0.35, [2.0, -0.3, 0.3], 'R', 's'],
      ['AICA', 'AICA', 0.6, [2.4, 0.2, 0.5], 'L', 's'], ['SCA', 'SCA', 0.6, [2.3, 0.2, -1.4], 'L', 's'], ['PICA', 'PICA', 0.55, [1.7, -0.3, -1.0], 'R', 's']];
    scene.updateMatrixWorld(true);
    L.forEach(([key, txt, t, off, side, grp]) => {
      const rec = mainOf[key] && mainOf[key][side]; if (!rec) return;
      const sp = textSprite(txt, { size: 52 });
      const p = rec.curve.getPointAt(t).clone(); rec.mesh.parent.localToWorld(p);
      const sg = side === 'M' ? 1 : sgnOf(side);
      sp.position.set(p.x + off[0] * sg, p.y + off[1], p.z + off[2]);
      sp.userData.w = 3.4; scene.add(sp); labels.push({ sprite: sp, side, grp });
      if (side === 'L' || side === 'R') sideObjs[side].push(sp);
    });
  }

  /* ---------- painting ---------- */
  function infarctSet(side) {
    const e = state.entry && byId[state.entry];
    const s = new Set();
    if (!e) return s;
    (e.regB || []).forEach((r) => s.add(r));
    if (!e.paired) (e.reg || []).forEach((r) => s.add(r));
    else if (side === state.side) (e.reg || []).forEach((r) => s.add(r));
    return s;
  }
  function paintAll() {
    const col = (c) => c.clone();
    painted.forEach(({ mesh, side, kind }) => {
      const { W, zones, shade } = mesh.userData.paint;
      const inf = infarctSet(side), Z = zones.length;
      const base = zones.map((z) => (TINT[z] || TINT.cb));
      const cz = zones.map((z, zi) => {
        let c = col(kind === 'cb' ? TINT.cb : base[zi]);
        if (kind !== 'cb') c.lerp(NEUTRAL, dim);
        if (inf.has(z)) c = c.lerp(INF, prog);
        return c;
      });
      const arr = mesh.geometry.attributes.color.array, n = arr.length / 3;
      for (let k = 0; k < n; k++) {
        let r = 0, g = 0, b = 0;
        for (let z = 0; z < Z; z++) { const w = W[k * Z + z]; if (w) { r += w * cz[z].r; g += w * cz[z].g; b += w * cz[z].b; } }
        const s = shade[k];
        arr[k * 3] = r * s; arr[k * 3 + 1] = g * s; arr[k * 3 + 2] = b * s;
      }
      mesh.geometry.attributes.color.needsUpdate = true;
    });
    // deep structures and lesion blobs
    Object.entries(deep).forEach(([region, bySide]) => Object.entries(bySide).forEach(([side, list]) => {
      const on = infarctSet(side).has(region);
      list.forEach((m) => {
        m.material.color.copy(m.userData.base).lerp(INF, on ? prog : 0);
        m.material.emissive.set(on ? C.red500 : 0x000000); m.material.emissiveIntensity = on ? 0.3 * prog : 0;
      });
    }));
    Object.entries(blobs).forEach(([region, bySide]) => Object.entries(bySide).forEach(([side, m]) => {
      const on = infarctSet(side).has(region) && prog > 0.02;
      m.visible = on; const s = m.userData.s, k = on ? prog : 0;
      m.scale.set(s[0] * k, s[1] * k, s[2] * k);
    }));
  }

  function paintVessels() {
    const e = state.entry && byId[state.entry];
    const dark = document.documentElement.dataset.theme === 'dark';
    vessels.forEach((v) => {
      const sel = e && v.entry === e.id && (v.side === 'M' || !e.paired || v.side === state.side);
      const hov = hovered === v.key + v.side;
      const m = v.mesh.material;
      const fade = curStem && !sel && !STEM_KEYS.has(v.key);
      if (m.transparent !== fade) { m.transparent = fade; m.needsUpdate = true; } // the flag is compiled into the shader
      m.opacity = fade ? 0.16 : 1;
      const rest = dark ? C.blue300 : C.blue500; // navy vanishes on the dark theme's near-black stage
      m.color.set(sel ? C.red500 : hov ? C.blue200 : rest);
      m.emissive.set(sel ? C.red500 : hov ? C.blue300 : 0x000000);
      m.emissiveIntensity = sel ? 0.35 : hov ? 0.5 : 0;
    });
  }

  function setHover(rec, ev) {
    const tip = $('#slTip');
    const id = rec ? rec.key + rec.side : null;
    if (id !== hovered) { hovered = id; paintVessels(); renderer.domElement.style.cursor = rec ? 'pointer' : ''; }
    if (!rec) { tip.hidden = true; return; }
    const e = byId[rec.entry];
    const box = host.getBoundingClientRect();
    tip.textContent = (rec.side === 'L' ? 'Left ' : rec.side === 'R' ? 'Right ' : '') + e.short;
    tip.style.left = Math.min(box.width - 190, (ev.clientX - box.left) + 14) + 'px';
    tip.style.top = (ev.clientY - box.top + 14) + 'px';
    tip.hidden = false;
  }

  /* ---------- camera ---------- */
  function setCamera(name, animate = true) {
    const v = VIEWS[name]; if (!v) return;
    const dist = Math.max(v.hh / TAN, v.hw / (TAN * camera.aspect)) * 1.04;
    setStem(!!v.stem); curLabels = !!v.labels; applyLabels();
    const to = new THREE.Vector3(...v.dir).normalize().multiplyScalar(dist);
    const tg = new THREE.Vector3(...v.target);
    if (!animate || reduceMotion) { camera.position.copy(to.clone().add(tg)); controls.target.copy(tg); controls.update(); camTween = null; return; }
    camTween = { fp: camera.position.clone(), tp: to.add(tg), ft: controls.target.clone(), tt: tg, t: 0 };
  }

  // one place decides what is visible: the far hemisphere is hidden in the medial view, and deep structures step aside in the brainstem view
  function refreshVis() {
    ['L', 'R'].forEach((s) => sideObjs[s].forEach((o) => { o.visible = hideSide !== s && !(curStem && deepSet.has(o)); }));
    vessels.forEach((v) => { if (v.side === 'L' || v.side === 'R') v.mesh.visible = hideSide !== v.side; });
    applyLabels();
  }
  function applyHide(hide) { hideSide = hide; refreshVis(); }

  let deepOnly = false;
  function refreshOpacity() {
    const k = curStem ? 0.17 : deepOnly ? 0.45 : 1;
    painted.forEach(({ mesh, kind }) => { if (kind === 'cortex' || kind === 'cap') mesh.material.opacity = mesh.userData.op * k; });
  }
  const STEM_KEYS = new Set(['VA', 'BA', 'BATIP', 'PPB', 'AICA', 'SCA', 'PICA', 'ASA']);
  function setStem(on) {
    if (on === curStem) return;
    curStem = on;
    refreshOpacity(); refreshVis(); paintVessels();
  }

  // artery names show in the views that look at the circle (below, brainstem) and when the visitor has them on
  function applyLabels() {
    labels.forEach((l) => {
      const sideOk = !(l.side === 'L' || l.side === 'R') || hideSide !== l.side;
      l.sprite.visible = sideOk && (l.always || (labelsOn && curLabels && (!curStem || l.grp === 's')));
    });
  }
  function setLabels(on) { labelsOn = on; applyLabels(); }

  /* ---------- state ---------- */
  function setState(entryId, side) {
    state = { entry: entryId, side: side || state.side };
    const e = entryId && byId[entryId];
    deepOnly = !!e && !(e.reg || []).concat(e.regB || []).some((r) => ['aca', 'mcas', 'mcai', 'pca'].includes(r)) && !e.noInfarct;
    refreshOpacity();
    dim = e ? 0.6 : 0; prog = reduceMotion ? 1 : 0;
    if (e && e.occl) {
      const rec = mainOf[e.occl[0]] && (mainOf[e.occl[0]][e.paired ? state.side : 'M'] || mainOf[e.occl[0]].M);
      if (rec) { const p = rec.curve.getPointAt(e.occl[1]).clone(); rec.mesh.parent.localToWorld(p); marker.position.copy(p); marker.visible = true; marker.userData.base = 1; }
    } else marker.visible = false;
    paintAll(); paintVessels();
  }

  /* ---------- frame ---------- */
  const clock = new THREE.Clock();
  function frame() {
    const dt = clock.getDelta();
    if (!visible) return;
    if (prog < 1) { prog = Math.min(1, prog + dt / 0.9); paintAll(); }
    if (marker.visible && !reduceMotion) marker.scale.setScalar(1 + 0.22 * Math.sin(performance.now() / 180));
    const d = camera.position.distanceTo(controls.target) / 38;
    labels.forEach((l) => { if (l.sprite.visible && !l.always) l.sprite.scale.set(3.4 * d, 1.36 * d, 1); });
    if (camTween) {
      camTween.t = Math.min(1, camTween.t + dt / 0.9);
      const k = 1 - Math.pow(1 - camTween.t, 3);
      camera.position.lerpVectors(camTween.fp, camTween.tp, k);
      controls.target.lerpVectors(camTween.ft, camTween.tt, k);
      if (camTween.t >= 1) camTween = null;
    }
    controls.update();
    renderer.render(scene, camera);
  }

  function init() {
    try { build(); } catch (err) { $('#slFallback').hidden = false; console.warn('Stroke Lab: 3D unavailable', err); }
  }
  const safe = (fn) => (...a) => (ok ? fn(...a) : undefined);
  const api = {
    init, onPick: () => {},
    setState: safe(setState), view: safe(setCamera), hide: safe(applyHide), labels: safe(setLabels),
  };
  if (DEV) window.__sl = { THREE, get scene() { return scene; }, get camera() { return camera; }, get controls() { return controls; }, snap, vessels, bs: () => bs, api, renderer: () => renderer };
  return api;
})();

/* ============================================================
   6. STATE + PICKER
   ============================================================ */
const state = { entry: null, side: 'L' };
const app = $('#slApp');

function sideName(side) { return side === 'L' ? 'Left' : 'Right'; }

function renderPicker() {
  $('#slPick').innerHTML = GROUPS.map((g) => `
    <div class="hl-group">
      <p class="hl-group__h">${g.name}</p>
      <div class="hl-list hl-list--mi">${ENTRIES.filter((e) => e.group === g.id).map((e) => `
        <button class="hl-mi" data-entry="${e.id}" aria-pressed="false">
          <span class="hl-mi__dot" aria-hidden="true"></span>
          <span class="hl-mi__name">${e.short}</span>
          <span class="hl-mi__art">${e.kind}</span>
        </button>`).join('')}</div>
    </div>`).join('');
}

function renderCheat() {
  $('#slCheat').innerHTML = CHEAT.map(([a, b, c]) => `<tr><th scope="row">${a}</th><td>${b}</td><td>${c}</td></tr>`).join('');
}

/* ============================================================
   7. PANEL
   ============================================================ */
function factsHTML(obj, side) {
  return '<dl class="hl-facts">' + Object.entries(obj).map(([k, v]) => `<div class="hl-fact"><dt>${k}</dt><dd>${fill(v, side)}</dd></div>`).join('') + '</dl>';
}
function signsFor(e, side) {
  return e.signs.filter((s) => !(s.dom && side !== 'L') && !(s.nd && side !== 'R'));
}

function renderPanel() {
  const p = $('#slPanel');
  const e = state.entry && byId[state.entry];
  if (!e) {
    p.innerHTML = `
      <p class="hl-p__kind hl-p__kind--normal">Start here</p>
      <h2 class="hl-p__name">The circle of Willis</h2>
      <p class="hl-p__one">Four arteries feed the brain: two internal carotids in front and two vertebrals behind. The vertebrals join into the basilar artery. Together they form a ring at the base of the brain, so blood can detour when one vessel closes.</p>
      <div class="sl-terr">
        <p class="sl-terr__row"><i style="background:#8f9fe6"></i><b>ACA</b> Medial frontal and parietal lobe. The leg area.</p>
        <p class="sl-terr__row"><i style="background:#f0d08c"></i><b>MCA</b> The outer surface of the hemisphere. Face, arm, language.</p>
        <p class="sl-terr__row"><i style="background:#88cdb2"></i><b>PCA</b> Occipital lobe and underside of the temporal lobe. Vision.</p>
      </div>
      ${factsHTML({
        Front: 'Internal carotid, then the anterior and middle cerebral arteries (ACA, MCA).',
        Back: 'Vertebrals, then the basilar, then the posterior cerebral arteries (PCA). The brainstem and cerebellum have their own branches.',
        Links: 'The anterior communicating artery joins the two ACAs. Each posterior communicating artery joins a carotid to its PCA.',
      }, null)}
      <h3 class="hl-p__h">Try it</h3>
      <ul class="hl-p__list">
        <li>Choose the side at the top right, then pick an artery on the left, or click one in the 3D view.</li>
        <li>Watch which part of the brain turns red, and read the deficits it causes.</li>
        <li>Compare similar syndromes with the links at the bottom of each card.</li>
      </ul>
      <div class="hl-pearl"><strong>Why a ring?</strong>If one carotid closes, the other can feed both hemispheres through the anterior communicating artery. Only about half of people have a complete circle, which is why the same blocked artery can cause a small stroke in one patient and a huge one in another.</div>`;
    return;
  }
  const side = e.paired ? state.side : null;
  const signs = signsFor(e, side);
  const hasLang = e.signs.some((s) => s.dom || s.nd);
  const links = (e.near || []).map((id) => `<button class="hl-link" data-entry="${id}">${byId[id].short}</button>`).join(', ');
  p.innerHTML = `
    <p class="hl-p__kind">${e.kind}${side ? ` · ${sideName(side)} side` : ''}</p>
    <h2 class="hl-p__name">${e.name}</h2>
    <p class="hl-p__one">${fill(e.one, side)}</p>
    <h3 class="hl-p__h">${e.noInfarct ? 'What it means' : 'What the patient shows'}</h3>
    <dl class="hl-facts">${signs.map((s) => `<div class="hl-fact"><dt>${s.g}</dt><dd>${fill(s.t, side)}</dd></div>`).join('')}</dl>
    ${hasLang ? `<p class="sl-note">${side === 'L' ? 'Language signs shown for the dominant (left) hemisphere.' : 'Right-sided stroke: the non-dominant picture.'} ${DOMINANCE_NOTE}</p>` : ''}
    ${factsHTML(e.facts, side)}
    <h3 class="hl-p__h">Know for the exam</h3>
    <ul class="hl-p__list">${e.points.map((x) => `<li>${fill(x, side)}</li>`).join('')}</ul>
    <div class="hl-pearl">${fill(e.pearl, side)}</div>
    ${links ? `<p class="hl-p__one" style="margin:0">Compare with: ${links}</p>` : ''}
  `;
  p.scrollTop = 0;
}

function renderLegend() {
  const L = $('#slLegend');
  const e = state.entry && byId[state.entry];
  if (!e) {
    L.innerHTML = `<span class="hl-leg hl-leg--cap">Circle of Willis seen from below. Click an artery to block it.</span>
      <span class="hl-leg sl-leg--aca"><i></i>ACA</span><span class="hl-leg sl-leg--mca"><i></i>MCA</span><span class="hl-leg sl-leg--pca"><i></i>PCA</span>`;
  } else if (e.noInfarct) {
    L.innerHTML = `<span class="hl-leg hl-leg--culprit"><i></i>${e.short}</span><span class="hl-leg hl-leg--cap">A collateral channel: no territory of its own, so nothing turns red.</span>`;
  } else {
    L.innerHTML = `<span class="hl-leg hl-leg--culprit"><i></i>Blocked: ${e.short}${e.paired ? ` (${sideName(state.side).toLowerCase()})` : ''}</span><span class="hl-leg hl-leg--infarct"><i></i>Infarcted brain</span>`;
  }
}

/* ============================================================
   8. BEDSIDE: BODY MAP + VISUAL FIELDS
   ============================================================ */
const PART_PATHS = {
  // patient's RIGHT is drawn on the viewer's LEFT
  'face-R': 'M110 12 A22 22 0 0 0 110 56 Z', 'face-L': 'M110 12 A22 22 0 0 1 110 56 Z',
  'trunk-R': 'M82 70 H110 V160 H80 Q72 160 72 152 V80 Q72 70 82 70 Z', 'trunk-L': 'M138 70 H110 V160 H140 Q148 160 148 152 V80 Q148 70 138 70 Z',
  'arm-R': 'M42 76 Q42 70 48 70 H62 Q68 70 68 76 V176 Q68 190 55 190 Q42 190 42 176 Z', 'arm-L': 'M178 76 Q178 70 172 70 H158 Q152 70 152 76 V176 Q152 190 165 190 Q178 190 178 176 Z',
  'leg-R': 'M78 166 H108 V266 Q108 280 94 280 Q80 280 78 266 Z', 'leg-L': 'M142 166 H112 V266 Q112 280 126 280 Q140 280 142 266 Z',
};
const PART_ORDER = ['trunk', 'arm', 'leg', 'face'];

function partSides(code, lesion) {
  // returns the patient sides ('R'/'L') a code like 'c2' applies to, and its level
  if (!code) return { sides: [], level: 0 };
  const lvl = +code.slice(1) || 2, k = code[0];
  const opp = lesion === 'L' ? 'R' : 'L';
  if (k === 'b') return { sides: ['R', 'L'], level: lvl };
  if (!lesion) return { sides: [], level: 0 };
  return { sides: [k === 'c' ? opp : lesion], level: lvl };
}

function renderBody() {
  const el = $('#slBody'), cap = $('#slBodyCap');
  const e = state.entry && byId[state.entry];
  const side = e && e.paired ? state.side : null;
  const body = e && e.body;
  let marks = '';
  const words = [];
  if (body) {
    ['m', 's', 'a'].forEach((layer) => {
      const spec = body[layer]; if (!spec) return;
      Object.entries(spec).forEach(([part, code]) => {
        const { sides, level } = partSides(code, side);
        sides.forEach((sd) => {
          const d = PART_PATHS[`${part}-${sd}`]; if (!d) return;
          if (layer === 'm') marks += `<path d="${d}" class="sl-m" style="opacity:${level === 2 ? 0.82 : 0.4}"/>`;
          if (layer === 's') marks += `<path d="${d}" class="sl-s" style="opacity:${level === 2 ? 0.95 : 0.55}"/>`;
          if (layer === 'a') marks += `<path d="${d}" class="sl-a"/>`;
        });
      });
    });
  }
  const base = Object.entries(PART_PATHS).map(([k, d]) => `<path d="${d}" class="sl-part"/>`).join('');
  el.innerHTML = `<svg viewBox="0 0 220 300" role="img" aria-label="Body map showing weakness, sensory loss and ataxia">
    <defs><pattern id="slHatch" width="7" height="7" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><rect width="7" height="7" fill="transparent"/><line x1="0" y1="0" x2="0" y2="7" stroke="${C.blue500}" stroke-width="3"/></pattern></defs>
    <rect x="100" y="56" width="20" height="14" rx="3" class="sl-part"/>
    ${base}${marks}
    <text x="8" y="296" class="sl-lr">Patient's right</text><text x="212" y="296" class="sl-lr" text-anchor="end">left</text>
  </svg>`;
  if (!e) cap.textContent = 'Pick an artery to see where the body is weak or numb.';
  else if (!body) cap.textContent = e.noInfarct ? 'No weakness or numbness expected from a communicating artery.' : 'No limb weakness or numbness is the typical finding here.';
  else {
    const has = (l) => body[l] && Object.keys(body[l]).length;
    if (has('m')) words.push('weakness');
    if (has('s')) words.push('sensory loss');
    if (has('a')) words.push('ataxia');
    cap.textContent = `${side ? 'Left-sided' : ''} ${side ? 'blockage: ' : 'Both sides: '}${words.join(', ')}. The figure faces you, so the patient's right is on your left.`.replace(/^ /, '');
  }
}

function renderVF() {
  const el = $('#slVf'), cap = $('#slVfCap');
  const e = state.entry && byId[state.entry];
  const side = e && e.paired ? state.side : null;
  const vf = e && e.vf;
  const R = 44, cy = 60, cxL = 70, cxR = 190;
  const lossSide = vf && vf.type !== 'bilat' && vf.type !== 'mono' ? (vf.side === 'c' ? (side === 'L' ? 'R' : 'L') : side) : null; // visual-field side lost
  let desc = 'Full visual fields.';
  const shade = (cx, eye) => {
    if (!vf) return '';
    const fill = `class="sl-vfx"`;
    if (vf.type === 'bilat') return `<circle cx="${cx}" cy="${cy}" r="${R}" ${fill}/>`;
    if (vf.type === 'mono') return eye === side ? `<circle cx="${cx}" cy="${cy}" r="${R}" ${fill}/>` : '';
    const right = lossSide === 'R';
    const x0 = right ? cx : cx - R;
    let y0 = cy - R, h = 2 * R;
    if (vf.type === 'quadS') { h = R; } if (vf.type === 'quadI') { y0 = cy; h = R; }
    return `<clipPath id="slClip${eye}"><circle cx="${cx}" cy="${cy}" r="${R}"/></clipPath><rect x="${x0}" y="${y0}" width="${R}" height="${h}" clip-path="url(#slClip${eye})" ${fill}/>`;
  };
  if (vf && side) {
    const fw = lossSide === 'R' ? 'right' : 'left';
    desc = vf.type === 'mono' ? `Loss of vision in the ${side === 'L' ? 'left' : 'right'} eye (amaurosis fugax, before the stroke).` : `${fw[0].toUpperCase() + fw.slice(1)} homonymous hemianopia${vf.spare ? ' with macular sparing' : ''}.${vf.note ? ' ' + vf.note + '.' : ''}`;
  } else if (vf && vf.type === 'bilat') desc = 'Blindness in both eyes (both occipital lobes).';
  const spare = vf && vf.spare ? `<circle cx="${cxL}" cy="${cy}" r="10" class="sl-vfs"/><circle cx="${cxR}" cy="${cy}" r="10" class="sl-vfs"/>` : '';
  el.innerHTML = `<svg viewBox="0 0 260 140" role="img" aria-label="Visual field chart for each eye">
    <circle cx="${cxL}" cy="${cy}" r="${R}" class="sl-vfc"/><circle cx="${cxR}" cy="${cy}" r="${R}" class="sl-vfc"/>
    ${shade(cxL, 'L')}${shade(cxR, 'R')}${spare}
    <circle cx="${cxL}" cy="${cy}" r="2.6" class="sl-vfd"/><circle cx="${cxR}" cy="${cy}" r="2.6" class="sl-vfd"/>
    <text x="${cxL}" y="124" text-anchor="middle" class="sl-lr">Left eye</text><text x="${cxR}" y="124" text-anchor="middle" class="sl-lr">Right eye</text>
  </svg>`;
  cap.textContent = !e ? 'Pick an artery to see the visual fields.' : `${desc} Shaded areas are not seen.`;
}

/* ============================================================
   9. ACTIONS
   ============================================================ */
function select(id, side, { keepView = false } = {}) {
  const e = id && byId[id];
  state.entry = id;
  if (e && e.paired && side) state.side = side;
  if (e && !e.paired) { /* midline: keep the stored side */ }
  $$('[data-entry]').forEach((b) => { if (!b.classList.contains('hl-mi')) return; const on = b.dataset.entry === id; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); });
  const midline = !!e && !e.paired;
  $$('[data-side]').forEach((b) => { const on = b.dataset.side === state.side; b.setAttribute('aria-checked', on && !midline); b.classList.toggle('is-off', midline); });
  $('#slSideNote').textContent = midline ? 'Midline artery: no side to choose.' : '';
  renderPanel(); renderLegend(); renderBody(); renderVF();
  Brain.setState(id, state.side);
  if (!keepView) setViewFor(e);
}

function setViewFor(e) {
  const side = state.side;
  const kind = e ? e.view : 'base';
  if (kind === 'lat') { Brain.hide(null); Brain.view(side === 'L' ? 'left' : 'right'); }
  else if (kind === 'med') { Brain.hide(side === 'L' ? 'R' : 'L'); Brain.view(side === 'L' ? 'medL' : 'medR'); }
  else if (kind === 'bs') { Brain.hide(null); Brain.view(e.paired && side === 'R' ? 'bsR' : 'bsL'); }
  else { Brain.hide(null); Brain.view('base'); }
  syncViewChips(kind === 'lat' ? (side === 'L' ? 'left' : 'right') : kind === 'med' ? 'med' : kind === 'bs' ? 'bs' : 'base');
}

function syncViewChips(v) { $$('[data-view]').forEach((b) => { const on = b.dataset.view === v; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); }); }

function viewNamed(name) {
  const side = state.side;
  if (name === 'med') { Brain.hide(side === 'L' ? 'R' : 'L'); Brain.view(side === 'L' ? 'medL' : 'medR'); }
  else if (name === 'bs') { Brain.hide(null); Brain.view(side === 'R' ? 'bsR' : 'bsL'); }
  else { Brain.hide(null); Brain.view(name); }
  syncViewChips(name);
}

Brain.onPick = (id, side) => select(id, side || state.side);

/* ============================================================
   10. QUIZ
   ============================================================ */
const Quiz = {
  right: 0, total: 0, cur: null, locked: false, last: null,
  pool: ENTRIES.flatMap((e) => (e.vig || []).map((v) => ({ e, v }))),
  next() {
    let pick; do { pick = this.pool[Math.floor(Math.random() * this.pool.length)]; } while (this.pool.length > 1 && pick === this.last);
    this.last = pick; this.cur = pick; this.locked = false;
    const opts = [pick.e];
    (pick.e.near || []).slice().sort(() => Math.random() - 0.5).slice(0, 2).forEach((id) => opts.push(byId[id]));
    while (opts.length < 4) { const o = ENTRIES[Math.floor(Math.random() * ENTRIES.length)]; if (!opts.includes(o)) opts.push(o); }
    opts.sort(() => Math.random() - 0.5);
    $('#qzText').textContent = pick.v.text;
    $('#qzOpts').innerHTML = opts.map((o) => `<button class="hl-quiz__opt" data-answer="${o.id}">${o.short}</button>`).join('');
    $('#qzFb').textContent = 'Choose the most likely blocked artery.';
    $('#qzNext').hidden = true;
  },
  choose(id) {
    if (this.locked || !this.cur) return;
    this.locked = true; this.total += 1;
    const { e, v } = this.cur, right = id === e.id; if (right) this.right += 1;
    $$('.hl-quiz__opt').forEach((b) => { b.disabled = true; if (b.dataset.answer === e.id) b.classList.add('is-right'); else if (b.dataset.answer === id) b.classList.add('is-wrong'); });
    const where = v.side ? `${sideName(v.side)} ` : '';
    $('#qzFb').innerHTML = `${right ? '<b>Right.</b>' : `<b>Not quite.</b> It was the ${where.toLowerCase()}${e.short}.`} ${fill(e.pearl, v.side).replace(/<strong>.*?<\/strong>/, '')} <button class="hl-link" data-go-entry="${e.id}" data-go-side="${v.side || ''}">Show it in the lab</button>`;
    $('#qzScore').textContent = `${this.right} of ${this.total} right`;
    $('#qzNext').hidden = false;
  },
};

/* ============================================================
   11. WIRING
   ============================================================ */
function init() {
  renderPicker(); renderCheat();
  Brain.init();
  select('mca1', 'L');
  icons();

  document.addEventListener('click', (e) => {
    const t = e.target.closest('button');
    if (!t) return;
    if (t.dataset.entry) {
      select(t.dataset.entry, null);
      // stacked layouts put the list below the brain: bring the brain back into view
      if (t.closest('#slPick') && window.matchMedia('(max-width: 1100px)').matches) $('#slStage').scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    }
    else if (t.dataset.goEntry) {
      select(t.dataset.goEntry, t.dataset.goSide || null);
      $('#slStage').scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    } else if (t.dataset.side) {
      if (t.classList.contains('is-off')) return;
      state.side = t.dataset.side;
      select(state.entry, state.side);
    } else if (t.dataset.view) viewNamed(t.dataset.view);
    else if (t.id === 'slReset') select(null, null);
    else if (t.id === 'slLabels') { const on = t.getAttribute('aria-pressed') !== 'true'; t.setAttribute('aria-pressed', on); Brain.labels(on); }
    else if (t.dataset.answer) Quiz.choose(t.dataset.answer);
    else if (t.id === 'qzNext') Quiz.next();
  });

  $('#slSides').addEventListener('keydown', (e) => {
    if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
    const to = state.side === 'L' ? 'R' : 'L';
    state.side = to; select(state.entry, to); $(`[data-side="${to}"]`).focus();
  });
  Quiz.next();
}

init();
