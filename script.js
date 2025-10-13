const acaraData = [
  {
    type: 'seminar',
    title: 'Seminar Digital Marketing',
    date: '12 Oktober 2025',
    tempat: 'Auditorium Kampus A',
    jam: '09:00 - 12:00',
    batas: '10 Oktober 2025',
    desc: 'Pelajari strategi digital marketing bersama pakar industri.',
  },
  {
    type: 'workshop',
    title: 'Workshop Desain UI/UX',
    date: '15 Oktober 2025',
    tempat: 'Ruang Kreatif Gedung B',
    jam: '13:00 - 16:00',
    batas: '13 Oktober 2025',
    desc: 'Hands-on workshop untuk pemula dan profesional desain.',
  },
  // ...existing 4 acara...
  {
    type: 'seminar',
    title: 'Seminar Pengembangan Diri',
    date: '20 Oktober 2025',
    tempat: 'Aula Serbaguna',
    jam: '08:30 - 11:30',
    batas: '18 Oktober 2025',
    desc: 'Tingkatkan soft skill dan motivasi bersama pembicara inspiratif.',
  },
  {
    type: 'workshop',
    title: 'Workshop Fotografi Kreatif',
    date: '22 Oktober 2025',
    tempat: 'Studio Foto Kampus',
    jam: '10:00 - 13:00',
    batas: '20 Oktober 2025',
    desc: 'Belajar teknik fotografi dan editing langsung dari ahlinya.',
  },
  {
    type: 'seminar',
    title: 'Seminar Investasi Milenial',
    date: '25 Oktober 2025',
    tempat: 'Ruang Seminar Lantai 2',
    jam: '14:00 - 17:00',
    batas: '23 Oktober 2025',
    desc: 'Kupas tuntas investasi cerdas untuk generasi muda.',
  },
  {
    type: 'workshop',
    title: 'Workshop Public Speaking',
    date: '28 Oktober 2025',
    tempat: 'Ruang Presentasi',
    jam: '09:30 - 12:30',
    batas: '26 Oktober 2025',
    desc: 'Latihan berbicara di depan umum dengan mentor profesional.',
  },
  // Tambahan acara
  {
    type: 'seminar',
    title: 'Seminar Kesehatan Mental',
    date: '2 November 2025',
    tempat: 'Aula Utama',
    jam: '10:00 - 12:00',
    batas: '1 November 2025',
    desc: 'Diskusi bersama psikolog tentang pentingnya kesehatan mental.',
  },
  {
    type: 'workshop',
    title: 'Workshop Membuat Website',
    date: '5 November 2025',
    tempat: 'Lab Komputer',
    jam: '13:00 - 16:00',
    batas: '4 November 2025',
    desc: 'Belajar membuat website dari nol hingga online.',
  },
  {
    type: 'seminar',
    title: 'Seminar Karir IT',
    date: '8 November 2025',
    tempat: 'Auditorium Kampus B',
    jam: '09:00 - 12:00',
    batas: '7 November 2025',
    desc: 'Tips sukses berkarir di dunia teknologi informasi.',
  },
  {
    type: 'workshop',
    title: 'Workshop Bahasa Inggris',
    date: '10 November 2025',
    tempat: 'Ruang Bahasa',
    jam: '14:00 - 17:00',
    batas: '9 November 2025',
    desc: 'Praktek speaking dan listening bersama tutor native.',
  },
  {
    type: 'seminar',
    title: 'Seminar Bisnis Online',
    date: '12 November 2025',
    tempat: 'Aula Bisnis',
    jam: '10:00 - 13:00',
    batas: '11 November 2025',
    desc: 'Strategi membangun bisnis online dari nol.',
  },
  {
    type: 'workshop',
    title: 'Workshop Animasi 2D',
    date: '15 November 2025',
    tempat: 'Studio Animasi',
    jam: '09:00 - 12:00',
    batas: '14 November 2025',
    desc: 'Belajar dasar animasi 2D untuk pemula.',
  },
  {
    type: 'seminar',
    title: 'Seminar Lingkungan Hidup',
    date: '18 November 2025',
    tempat: 'Aula Hijau',
    jam: '13:00 - 16:00',
    batas: '17 November 2025',
    desc: 'Pentingnya menjaga lingkungan untuk masa depan.',
  },
  {
    type: 'workshop',
    title: 'Workshop Menulis Kreatif',
    date: '20 November 2025',
    tempat: 'Ruang Sastra',
    jam: '10:00 - 13:00',
    batas: '19 November 2025',
    desc: 'Teknik menulis cerita dan puisi bersama penulis profesional.',
  },
  {
    type: 'seminar',
    title: 'Seminar Teknologi AI',
    date: '22 November 2025',
    tempat: 'Lab AI',
    jam: '09:00 - 12:00',
    batas: '21 November 2025',
    desc: 'Mengenal Artificial Intelligence dan penerapannya.',
  },
  {
    type: 'workshop',
    title: 'Workshop Editing Video',
    date: '25 November 2025',
    tempat: 'Studio Multimedia',
    jam: '13:00 - 16:00',
    batas: '24 November 2025',
    desc: 'Belajar editing video untuk konten kreator.',
  },
  {
    type: 'seminar',
    title: 'Seminar Pendidikan Masa Depan',
    date: '28 November 2025',
    tempat: 'Aula Pendidikan',
    jam: '10:00 - 13:00',
    batas: '27 November 2025',
    desc: 'Tren pendidikan di era digital.',
  },
  {
    type: 'workshop',
    title: 'Workshop Mobile App',
    date: '30 November 2025',
    tempat: 'Lab Mobile',
    jam: '09:00 - 12:00',
    batas: '29 November 2025',
    desc: 'Membuat aplikasi Android sederhana.',
  },

  {
    type: 'seminar',
    title: 'Seminar Startup',
    date: '2 Desember 2025',
    tempat: 'Aula Startup',
    jam: '13:00 - 16:00',
    batas: '1 Desember 2025',
    desc: 'Bagaimana membangun startup dari ide hingga eksekusi.',
  },
  {
    type: 'workshop',
    title: 'Workshop Data Science',
    date: '5 Desember 2025',
    tempat: 'Lab Data',
    jam: '10:00 - 13:00',
    batas: '4 Desember 2025',
    desc: 'Belajar analisis data dengan Python.',
  },
  {
    type: 'seminar',
    title: 'Seminar Kewirausahaan',
    date: '8 Desember 2025',
    tempat: 'Aula Wirausaha',
    jam: '09:00 - 12:00',
    batas: '7 Desember 2025',
    desc: 'Motivasi dan tips sukses berwirausaha.',
  },
  {
    type: 'workshop',
    title: 'Workshop Desain Grafis',
    date: '10 Desember 2025',
    tempat: 'Studio Grafis',
    jam: '14:00 - 17:00',
    batas: '9 Desember 2025',
    desc: 'Belajar desain grafis dengan Canva dan Photoshop.',
  },
  {
    type: 'seminar',
    title: 'Seminar Parenting',
    date: '12 Desember 2025',
    tempat: 'Aula Keluarga',
    jam: '10:00 - 13:00',
    batas: '11 Desember 2025',
    desc: 'Tips parenting di era digital.',
  },
  {
    type: 'workshop',
    title: 'Workshop Coding Dasar',
    date: '15 Desember 2025',
    tempat: 'Lab Coding',
    jam: '09:00 - 12:00',
    batas: '14 Desember 2025',
    desc: 'Belajar coding untuk pemula.',
  },
  {
    type: 'seminar',
    title: 'Seminar Fotografi',
    date: '18 Desember 2025',
    tempat: 'Aula Foto',
    jam: '13:00 - 16:00',
    batas: '17 Desember 2025',
    desc: 'Teknik fotografi untuk semua kalangan.',
  },
  {
    type: 'workshop',
    title: 'Workshop Bahasa Jepang',
    date: '20 Desember 2025',
    tempat: 'Ruang Bahasa',
    jam: '10:00 - 13:00',
    batas: '19 Desember 2025',
    desc: 'Belajar dasar bahasa Jepang.',
  },
  {
    type: 'seminar',
    title: 'Seminar Keuangan Pribadi',
    date: '22 Desember 2025',
    tempat: 'Aula Keuangan',
    jam: '09:00 - 12:00',
    batas: '21 Desember 2025',
    desc: 'Cara mengatur keuangan pribadi dengan bijak.',
  },
  {
    type: 'workshop',
    title: 'Workshop Menulis Artikel',
    date: '25 Desember 2025',
    tempat: 'Ruang Jurnalistik',
    jam: '13:00 - 16:00',
    batas: '24 Desember 2025',
    desc: 'Teknik menulis artikel yang menarik.',
  },
  {
    type: 'seminar',
    title: 'Seminar Film',
    date: '28 Desember 2025',
    tempat: 'Studio Film',
    jam: '10:00 - 13:00',
    batas: '27 Desember 2025',
    desc: 'Diskusi film bersama sutradara.',
  },
  {
    type: 'workshop',
    title: 'Workshop Musik Digital',
    date: '30 Desember 2025',
    tempat: 'Studio Musik',
    jam: '09:00 - 12:00',
    batas: '29 Desember 2025',
    desc: 'Membuat musik dengan software digital.',
  },
  {
    type: 'seminar',
    title: 'Seminar Bahasa Korea',
    date: '2 Januari 2026',
    tempat: 'Ruang Bahasa',
    jam: '13:00 - 16:00',
    batas: '1 Januari 2026',
    desc: 'Belajar bahasa Korea untuk pemula.',
  },
  {
    type: 'workshop',
    title: 'Workshop Komik',
    date: '5 Januari 2026',
    tempat: 'Studio Komik',
    jam: '10:00 - 13:00',
    batas: '4 Januari 2026',
    desc: 'Belajar membuat komik digital.',
  },
  {
    type: 'seminar',
    title: 'Seminar Sains',
    date: '8 Januari 2026',
    tempat: 'Aula Sains',
    jam: '09:00 - 12:00',
    batas: '7 Januari 2026',
    desc: 'Diskusi sains bersama peneliti.',
  },
  {
    type: 'workshop',
    title: 'Workshop Kerajinan Tangan',
    date: '10 Januari 2026',
    tempat: 'Ruang Kreatif',
    jam: '14:00 - 17:00',
    batas: '9 Januari 2026',
    desc: 'Praktek membuat kerajinan tangan.',
  },
  {
    type: 'seminar',
    title: 'Seminar Sejarah Indonesia',
    date: '12 Januari 2026',
    tempat: 'Aula Sejarah',
    jam: '10:00 - 13:00',
    batas: '11 Januari 2026',
    desc: 'Mengenal sejarah Indonesia lebih dalam.',
  },
  {
    type: 'workshop',
    title: 'Workshop Fotografi Smartphone',
    date: '15 Januari 2026',
    tempat: 'Studio Foto',
    jam: '09:00 - 12:00',
    batas: '14 Januari 2026',
    desc: 'Teknik foto keren dengan smartphone.',
  },
  {
    type: 'seminar',
    title: 'Seminar Teknologi Blockchain',
    date: '18 Januari 2026',
    tempat: 'Lab Blockchain',
    jam: '13:00 - 16:00',
    batas: '17 Januari 2026',
    desc: 'Pengenalan teknologi blockchain.',
  },
  {
    type: 'workshop',
    title: 'Workshop Membuat Podcast',
    date: '20 Januari 2026',
    tempat: 'Studio Podcast',
    jam: '10:00 - 13:00',
    batas: '19 Januari 2026',
    desc: 'Belajar membuat podcast sendiri.',
  },
  {
    type: 'seminar',
    title: 'Seminar Kesehatan Tubuh',
    date: '22 Januari 2026',
    tempat: 'Aula Kesehatan',
    jam: '09:00 - 12:00',
    batas: '21 Januari 2026',
    desc: 'Tips menjaga kesehatan tubuh.',
  },
  {
    type: 'workshop',
    title: 'Workshop Membuat Game',
    date: '25 Januari 2026',
    tempat: 'Lab Game',
    jam: '13:00 - 16:00',
    batas: '24 Januari 2026',
    desc: 'Belajar membuat game sederhana.',
  },
  {
    type: 'seminar',
    title: 'Seminar Motivasi',
    date: '28 Januari 2026',
    tempat: 'Aula Motivasi',
    jam: '10:00 - 13:00',
    batas: '27 Januari 2026',
    desc: 'Motivasi sukses dari pembicara inspiratif.',
  },
  {
    type: 'workshop',
    title: 'Workshop Membuat Blog',
    date: '30 Januari 2026',
    tempat: 'Lab Blog',
    jam: '09:00 - 12:00',
    batas: '29 Januari 2026',
    desc: 'Langkah-langkah membuat blog pribadi.',
  },
  {
    type: 'seminar',
    title: 'Seminar Bahasa Prancis',
    date: '2 Februari 2026',
    tempat: 'Ruang Bahasa',
    jam: '13:00 - 16:00',
    batas: '1 Februari 2026',
    desc: 'Belajar bahasa Prancis dasar.',
  },
  {
    type: 'workshop',
    title: 'Workshop Membuat CV',
    date: '5 Februari 2026',
    tempat: 'Ruang Karir',
    jam: '10:00 - 13:00',
    batas: '4 Februari 2026',
    desc: 'Tips membuat CV yang menarik.',
  },
  {
    type: 'seminar',
    title: 'Seminar Hukum',
    date: '8 Februari 2026',
    tempat: 'Aula Hukum',
    jam: '09:00 - 12:00',
    batas: '7 Februari 2026',
    desc: 'Diskusi hukum bersama pakar.',
  },
  {
    type: 'workshop',
    title: 'Workshop Membuat Poster',
    date: '10 Februari 2026',
    tempat: 'Studio Desain',
    jam: '14:00 - 17:00',
    batas: '9 Februari 2026',
    desc: 'Belajar desain poster digital.',
  },
  {
    type: 'seminar',
    title: 'Seminar Ekonomi',
    date: '12 Februari 2026',
    tempat: 'Aula Ekonomi',
    jam: '10:00 - 13:00',
    batas: '11 Februari 2026',
    desc: 'Tren ekonomi global dan nasional.',
  },
  {
    type: 'workshop',
    title: 'Workshop Membuat Infografis',
    date: '15 Februari 2026',
    tempat: 'Studio Grafis',
    jam: '09:00 - 12:00',
    batas: '14 Februari 2026',
    desc: 'Teknik membuat infografis menarik.',
  },
  {
    type: 'seminar',
    title: 'Seminar Bahasa Arab',
    date: '18 Februari 2026',
    tempat: 'Ruang Bahasa',
    jam: '13:00 - 16:00',
    batas: '17 Februari 2026',
    desc: 'Belajar bahasa Arab dasar.',
  },
  {
    type: 'workshop',
    title: 'Workshop Membuat Presentasi',
    date: '20 Februari 2026',
    tempat: 'Lab Presentasi',
    jam: '10:00 - 13:00',
    batas: '19 Februari 2026',
    desc: 'Tips presentasi yang memukau.',
  },
  {
    type: 'seminar',
    title: 'Seminar Teknologi Cloud',
    date: '22 Februari 2026',
    tempat: 'Lab Cloud',
    jam: '09:00 - 12:00',
    batas: '21 Februari 2026',
    desc: 'Pengenalan teknologi cloud computing.',
  },
  {
    type: 'workshop',
    title: 'Workshop Membuat Vlog',
    date: '25 Februari 2026',
    tempat: 'Studio Vlog',
    jam: '13:00 - 16:00',
    batas: '24 Februari 2026',
    desc: 'Belajar membuat vlog untuk YouTube.',
  }
  // Total: 56 acara
];


window.filterAcara = function(type) {
  document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
  if (type === 'all') document.querySelector('.filter-btn').classList.add('active');
  else document.querySelectorAll('.filter-btn')[type === 'seminar' ? 1 : 2].classList.add('active');
  renderAcara(type);
}

// Initial render
renderAcara('all')


function showLoginNotif() {
  document.getElementById('loginNotif').style.display = 'block';
}
function closeLoginNotif() {
  document.getElementById('loginNotif').style.display = 'none';
}
function showProfile() {
  showLoginNotif();
}

function showDaftarForm() {
  const popup = document.getElementById('daftarFormPopup');
  const success = document.getElementById('daftarSuccess');
  const form = document.getElementById('formPendaftaran');

  if (popup) popup.style.display = 'flex';
  if (success) success.style.display = 'none';
  if (form) form.reset();
}

function closeDaftarForm() {
  document.getElementById('daftarFormPopup').style.display = 'none';
}

// Form submit handler
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('formPendaftaran');
  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      // Simulasi pendaftaran sukses
      document.getElementById('daftarSuccess').style.display = 'block';
      setTimeout(closeDaftarForm, 2000); // Tutup popup setelah 2 detik
    });
  }
});

function daftarWorkshop(namaWorkshop) {
  if (!confirm(`Apakah kamu yakin ingin mendaftar ke workshop "${namaWorkshop}"?`)) return;

  // Kirim data ke PHP
  fetch("daftar_workshop.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "nama_workshop=" + encodeURIComponent(namaWorkshop)
  })
  .then(response => response.text())
  .then(data => {
    // PHP mengembalikan alert() di dalam <script>, jadi cukup tampilkan langsung
    document.write(data);
  })
  .catch(error => {
    alert("Terjadi kesalahan koneksi ke server: " + error);
  });
}

function renderAcara(filter) {
  const acaraList = document.getElementById('acaraList');
  acaraList.innerHTML = '';
  acaraData.filter(acara => filter === 'all' || acara.type === filter)
    .forEach((acara, idx) => {
      acaraList.innerHTML += `
        <div class="acara-card">
          <span class="acara-type">${acara.type.charAt(0).toUpperCase() + acara.type.slice(1)}</span>
          <div class="acara-title">${acara.title}</div>
          <div class="acara-date"><b>Tanggal:</b> ${acara.date}</div>
          <div class="acara-tempat"><b>Tempat:</b> ${acara.tempat}</div>
          <div class="acara-jam"><b>Jam:</b> ${acara.jam}</div>
          <div class="acara-batas"><b>Batas Pendaftaran:</b> ${acara.batas}</div>
          <div class="acara-desc">${acara.desc}</div>
          <div style="display:flex; gap:10px;">
          <div style="display:flex; gap:10px;">
          <button class="reservasi-btn" onclick="daftarWorkshop('${acara.title}')">Daftar</button>
          <button class="reservasi-btn detail-btn" onclick="showDetail(${idx})">Detail</button>
          </div>
        </div>
        
      `;
    });
}







// Fungsi popup detail
window.showDetail = function(idx) {
  const acara = acaraData[idx];
  document.getElementById('detailFoto').src = acara.foto || 'default-event.jpg';
  document.getElementById('detailTitle').textContent = acara.title;
  document.getElementById('detailDesc').textContent = acara.desc;
  document.getElementById('detailDate').textContent = acara.date;
  document.getElementById('detailTempat').textContent = acara.tempat;
  document.getElementById('detailJam').textContent = acara.jam;
  document.getElementById('detailBatas').textContent = acara.batas;
  document.getElementById('detailPopup').style.display = 'flex';
}

window.closeDetail = function() {
  document.getElementById('detailPopup').style.display = 'none';
}
function showLogoutPopup() {
  document.getElementById('logoutPopup').style.display = 'flex';
}

function closeLogoutPopup() {
  document.getElementById('logoutPopup').style.display = 'none';
}


function logoutSaja() {
  window.location.href = 'logout.php';
}


function hapusAkun() {
  document.getElementById('logoutPopup').style.display = 'none';
  window.location.href = 'hapus_akun.php';
}