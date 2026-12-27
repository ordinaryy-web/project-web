const $ = s => document.querySelector(s);
const $$ = s => [...document.querySelectorAll(s)];
const root = document.documentElement;

// tema terang/gelap
try { root.classList.toggle('gelap', localStorage.getItem('tema') === 'gelap'); } catch {}
$('#tema')?.addEventListener('click', () => {
  const gelap = root.classList.toggle('gelap');
  try { localStorage.setItem('tema', gelap ? 'gelap' : 'terang'); } catch {}
});

$$('nav a').forEach(a => a.classList.toggle('aktif', a.pathname === location.pathname));

// animasi angka ringkasan
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) $$('[data-angka]').forEach(el => {
  const akhir = +el.dataset.angka, mulai = performance.now();
  const jalan = t => {
    const p = Math.max(0, Math.min(1, (t - mulai) / 800));
    el.textContent = Math.round(akhir * p);
    if (p < 1) requestAnimationFrame(jalan);
  };
  requestAnimationFrame(jalan);
});

// pencarian langsung, filter status, pengurutan
const daftar = $('#daftar');
const ikon = {'Elektronik':'💻','Alat Tulis':'✏️','Furnitur':'🪑','Kebersihan':'🧹','Jaringan':'📡','Perlengkapan Lab':'🔧'};
const warna = ['#6f9c8a','#7f97b8','#a08bb5','#c4937f','#b5a06a','#78a3a8'];
let pilihan = '';
if (daftar) {
  const cari = $('[name=cari]'), status = $('#status'), urut = $('#urut');
  const saring = () => {
    const kartu = $$('#daftar .barang');
    kartu.sort((a, b) => urut.value === 'nama' ? a.dataset.nama.localeCompare(b.dataset.nama)
      : (a.dataset.stok - b.dataset.stok) * (urut.value === 'sedikit' ? 1 : -1));
    let n = 0;
    kartu.forEach(k => {
      k.hidden = !(k.dataset.nama.toLowerCase().includes(cari.value.toLowerCase()) && (!pilihan || k.dataset.kategori === pilihan) && (!status.value || k.dataset.status === status.value));
      if (!k.hidden) n++;
      daftar.append(k);
    });
    $('#hitung').textContent = n + ' barang ditampilkan';
  };
  // tombol kategori, ikon sampul, dan mode daftar
  const chips = document.createElement('div');
  chips.className = 'chips';
  const nama = [...new Set($$('#daftar .barang').map(k => k.dataset.kategori))].sort();
  ['', ...nama].forEach(n => {
    const t = document.createElement('button');
    t.type = 'button';
    t.textContent = n ? `${ikon[n] || '📦'} ${n}` : 'Semua';
    t.className = n ? '' : 'pilih';
    t.onclick = () => {
      pilihan = n;
      [...chips.children].forEach(c => c.classList.toggle('pilih', c === t));
      saring();
    };
    chips.append(t);
  });
  const mode = document.createElement('button');
  mode.type = 'button';
  mode.textContent = 'Ganti susunan';
  mode.onclick = () => daftar.classList.toggle('baris');
  urut.parentElement.append(mode);
  daftar.before(chips);
  $$('#daftar .barang').forEach(k => {
    const s = k.querySelector('.kosong');
    if (s) s.textContent = ikon[k.dataset.kategori] || '📦';
  });

  [cari, status, urut].forEach(el => el.addEventListener('input', saring));
  saring();

  daftar.addEventListener('click', e => {
    if (!e.target.matches('.detail')) return;
    const k = e.target.closest('.barang'), m = $('#modal');
    m.querySelector('div').replaceChildren(k.querySelector('img, .kosong').cloneNode(true));
    m.querySelector('h2').textContent = k.dataset.nama;
    m.querySelector('p').textContent = `Kategori: ${k.dataset.kategori}\nStok: ${k.dataset.stok}\nStatus: ${k.dataset.status}`;
    m.showModal();
  });
}

// pesan error tampil sebagai notifikasi
const pesan = $('.pesan');
if (pesan) { pesan.id = 'toast'; setTimeout(() => pesan.remove(), 5000); }

// grafik donat dari data batang
const batang = $$('.batang');
if (batang.length) {
  const nilai = batang.map(b => +b.querySelector('b').textContent);
  const total = nilai.reduce((a, b) => a + b, 0);
  let awal = 0;
  const irisan = nilai.map((n, i) => {
    const w = warna?.[i % 6], akhir = awal + (total ? n / total * 100 : 0);
    const s = `${w} ${awal}% ${akhir}%`;
    batang[i].querySelector('i').style.background = w;
    awal = akhir;
    return s;
  });
  const donat = document.createElement('div');
  donat.className = 'donat';
  donat.dataset.total = total + ' unit';
  donat.style.background = `conic-gradient(${irisan.join(',')})`;
  batang[0].before(donat);
}

// sapaan sesuai jam
const halo = $('.banner h2');
if (halo) {
  const j = new Date().getHours();
  halo.textContent = halo.textContent.replace('Halo', 'Selamat ' + (j < 11 ? 'pagi' : j < 15 ? 'siang' : j < 18 ? 'sore' : 'malam'));
}
const gerak = !matchMedia('(prefers-reduced-motion: reduce)').matches;

// kartu miring mengikuti kursor
if (gerak && matchMedia('(hover: hover)').matches) $$('.barang').forEach(k => {
  k.addEventListener('pointermove', e => {
    if ($('#daftar.baris')) return;
    const r = k.getBoundingClientRect();
    const x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
    k.style.transform = `perspective(700px) rotateX(${-y * 7}deg) rotateY(${x * 7}deg) translateY(-4px)`;
  });
  k.addEventListener('pointerleave', () => k.style.transform = '');
});

// tombol "/" untuk langsung mencari
const kolom = $('[name=cari]');
if (kolom) {
  kolom.placeholder = 'Cari nama barang (tekan /)';
  addEventListener('keydown', e => {
    if (e.key === '/' && !e.target.matches('input, select')) { e.preventDefault(); kolom.focus(); }
  });
}
