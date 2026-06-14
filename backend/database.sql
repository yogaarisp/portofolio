-- Portfolio Database Schema
-- Author: Yoga A.P.
-- Created for portfolio_db

CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

-- ============================================================
-- TABLE: projects
-- ============================================================
CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  long_description TEXT,
  category ENUM('Web Development','Infrastructure','Service') DEFAULT 'Web Development',
  image_url VARCHAR(500),
  tech_stack VARCHAR(500),
  project_url VARCHAR(500),
  github_url VARCHAR(500),
  demo_url VARCHAR(500),
  client_name VARCHAR(255),
  project_date DATE,
  status ENUM('Completed','In Progress','Maintenance') DEFAULT 'Completed',
  featured BOOLEAN DEFAULT FALSE,
  order_index INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: services
-- ============================================================
CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  icon VARCHAR(100) DEFAULT 'code',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: messages
-- ============================================================
CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: settings
-- ============================================================
CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: about
-- ============================================================
CREATE TABLE IF NOT EXISTS about (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  subtitle VARCHAR(255),
  description_1 TEXT,
  description_2 TEXT,
  experience_years VARCHAR(50),
  experience_desc TEXT,
  expertise_title VARCHAR(255),
  expertise_desc TEXT,
  principle_title VARCHAR(255),
  principle_desc TEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: experiences
-- ============================================================
CREATE TABLE IF NOT EXISTS experiences (
  id INT AUTO_INCREMENT PRIMARY KEY,
  year_range VARCHAR(50) NOT NULL,
  position VARCHAR(255) NOT NULL,
  company VARCHAR(255) NOT NULL,
  description TEXT,
  order_index INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- SEED DATA: projects
-- ============================================================
INSERT INTO projects (title, description, long_description, category, image_url, tech_stack, project_url, github_url, client_name, project_date, status, featured, order_index) VALUES
(
  'Sistem Informasi Manajemen Sekolah',
  'Aplikasi web untuk manajemen data siswa, guru, jadwal pelajaran, dan nilai akademik secara terpadu.',
  'Sistem ini mencakup modul absensi digital, pengumuman, laporan akademik, dan integrasi dengan database MySQL. Dibangun dengan arsitektur MVC menggunakan Laravel sebagai backend dan Vue.js untuk antarmuka yang responsif.',
  'Web Development',
  NULL,
  'Laravel, Vue.js, MySQL, Tailwind CSS',
  NULL,
  NULL,
  'SMA Negeri 5 Semarang',
  '2023-08-01',
  'Completed',
  TRUE,
  1
),
(
  'E-Commerce UMKM Batik Semarang',
  'Platform penjualan online untuk produk batik lokal Semarang dengan fitur keranjang belanja, pembayaran, dan manajemen produk.',
  'Toko online lengkap dengan katalog produk, sistem pembayaran via transfer bank dan QRIS, manajemen stok, laporan penjualan, dan panel admin. Dioptimalkan untuk mobile-first experience.',
  'Web Development',
  NULL,
  'Next.js, Node.js, Express, MySQL, Midtrans API',
  NULL,
  NULL,
  'Batik Semarang Indah',
  '2023-11-15',
  'Completed',
  TRUE,
  2
),
(
  'Network Infrastructure Setup',
  'Perancangan dan instalasi jaringan komputer untuk kantor 3 lantai mencakup cabling, switch, access point, dan firewall.',
  'Proyek meliputi site survey, desain topologi jaringan, pengadaan hardware Cisco dan MikroTik, instalasi kabel UTP Cat6, konfigurasi VLAN, setup firewall pfSense, dan monitoring dengan Zabbix.',
  'Infrastructure',
  NULL,
  'Cisco, MikroTik, pfSense, Zabbix, Cat6 Cabling',
  NULL,
  NULL,
  'PT. Maju Bersama Semarang',
  '2023-06-01',
  'Completed',
  TRUE,
  3
),
(
  'Sistem Monitoring Server',
  'Dashboard monitoring real-time untuk memantau performa server, uptime, penggunaan CPU/RAM/Disk, dan alert otomatis.',
  'Menggunakan Grafana dan Prometheus untuk visualisasi metrics, dikombinasikan dengan Alertmanager untuk notifikasi via email dan Telegram. Setup di atas Ubuntu Server 22.04 dengan Docker Compose.',
  'Infrastructure',
  NULL,
  'Grafana, Prometheus, Docker, Ubuntu Server, Telegram Bot API',
  NULL,
  NULL,
  'CV. Tech Solutions',
  '2024-01-10',
  'Maintenance',
  FALSE,
  4
),
(
  'Aplikasi Kasir Restoran',
  'Sistem point of sale berbasis web untuk manajemen pesanan, menu, pembayaran, dan laporan harian restoran.',
  'Fitur mencakup menu digital dengan kategori, manajemen meja, cetak struk thermal, laporan penjualan harian/bulanan, dan backup data otomatis. Berjalan secara lokal tanpa koneksi internet.',
  'Web Development',
  NULL,
  'PHP, CodeIgniter 4, MySQL, Bootstrap, jQuery',
  NULL,
  NULL,
  'Rumah Makan Pak Dhe',
  '2022-12-01',
  'Completed',
  FALSE,
  5
),
(
  'IT Support & Maintenance Contract',
  'Layanan IT support bulanan mencakup maintenance hardware/software, troubleshooting, dan backup data rutin untuk perusahaan.',
  'Paket layanan mencakup kunjungan rutin bulanan, remote support via TeamViewer, update software & antivirus, backup data ke cloud, dan laporan kesehatan sistem bulanan.',
  'Service',
  NULL,
  'Windows Server, Active Directory, TeamViewer, Acronis Backup',
  NULL,
  NULL,
  'Klinik Sehat Bersama',
  '2024-02-01',
  'In Progress',
  FALSE,
  6
),
(
  'Company Profile Website',
  'Website company profile modern dengan animasi, halaman layanan, portofolio, dan formulir kontak untuk perusahaan konstruksi.',
  'Landing page yang dioptimalkan untuk SEO dengan skor Lighthouse tinggi, animasi scroll menggunakan AOS, galeri proyek, testimoni klien, dan integrasi Google Maps.',
  'Web Development',
  NULL,
  'Next.js, Tailwind CSS, Framer Motion, Vercel',
  NULL,
  NULL,
  'CV. Bangun Karya Utama',
  '2023-09-20',
  'Completed',
  FALSE,
  7
),
(
  'Setup VPN & Remote Work Infrastructure',
  'Konfigurasi VPN WireGuard untuk tim remote, setup cloud storage internal, dan secure remote desktop untuk 15 karyawan.',
  'Implementasi WireGuard VPN di VPS, konfigurasi split tunneling, setup Nextcloud self-hosted untuk file sharing, konfigurasi RDP over VPN, dan dokumentasi SOP untuk karyawan.',
  'Infrastructure',
  NULL,
  'WireGuard, Nextcloud, Ubuntu Server, Nginx, SSL',
  NULL,
  NULL,
  'PT. Digital Nusantara',
  '2024-03-05',
  'Completed',
  FALSE,
  8
);

-- ============================================================
-- SEED DATA: services
-- ============================================================
INSERT INTO services (title, description, icon) VALUES
(
  'Web Development',
  'Pembuatan website dan aplikasi web modern menggunakan teknologi terkini seperti Next.js, React, Laravel, dan Node.js. Responsif, cepat, dan SEO-friendly.',
  'code'
),
(
  'Server & Infrastructure',
  'Perancangan, instalasi, dan konfigurasi infrastruktur server baik fisik maupun cloud. Termasuk setup VPS, load balancer, database cluster, dan monitoring.',
  'server'
),
(
  'Network Engineering',
  'Desain dan implementasi jaringan komputer skala kecil hingga menengah. Mencakup routing, switching, VLAN, firewall, WiFi enterprise, dan optimasi bandwidth.',
  'network'
),
(
  'IT Support & Maintenance',
  'Layanan dukungan teknis IT untuk bisnis Anda. Troubleshooting hardware/software, maintenance rutin, backup data, dan training pengguna.',
  'tool'
);

-- ============================================================
-- SEED DATA: settings
-- ============================================================
INSERT INTO settings (setting_key, setting_value) VALUES
-- Profile
('site_name', 'Yoga A.P. Portfolio'),
('profile_name', 'Yoga Aditya Pratama'),
('profile_title', 'Full Stack Developer & IT Infrastructure Engineer'),
('profile_motto', 'Building digital solutions that make a difference'),
('profile_photo', '/images/profile.jpg'),
('profile_cv', '/files/cv-yoga-ap.pdf'),
-- Contact
('contact_email', 'yoga99se@gmail.com'),
('contact_phone', '6285799410169'),
('contact_whatsapp', '6285799410169'),
('contact_address', 'Jl. Pudak Sari V Jl. Bumirejo Raya No.RT01, RW06, Kec. Banyumanik, Kota Semarang, Jawa Tengah 50268'),
('contact_city', 'Semarang, Jawa Tengah'),
-- Social Media
('social_github', 'https://github.com/yogaap'),
('social_linkedin', 'https://linkedin.com/in/yogaap'),
('social_instagram', 'https://instagram.com/yoga.ap'),
('social_email', 'yoga99se@gmail.com'),
-- Statistics
('stat_years', '5+'),
('stat_projects', '50+'),
('stat_clients', '30+'),
('stat_support', '24/7'),
-- About
('about_tagline', 'Passionate Developer from Semarang'),
('about_bio_1', 'Saya adalah Full Stack Developer dan IT Infrastructure Engineer dengan pengalaman lebih dari 5 tahun dalam membangun solusi digital dan infrastruktur IT. Berbasis di Semarang, Indonesia, saya telah menangani berbagai proyek mulai dari aplikasi web, sistem informasi, hingga infrastruktur jaringan perusahaan.'),
('about_bio_2', 'Dengan latar belakang yang kuat di bidang teknologi informasi, saya mampu menjembatani kebutuhan bisnis dengan solusi teknis yang tepat, efisien, dan scalable. Saya percaya bahwa teknologi yang baik harus mudah digunakan dan memberikan nilai nyata bagi penggunanya.');

-- ============================================================
-- SEED DATA: about
-- ============================================================
INSERT INTO about (title, subtitle, description_1, description_2, experience_years, experience_desc, expertise_title, expertise_desc, principle_title, principle_desc) VALUES
(
  'Tentang Saya',
  'Full Stack Developer & IT Infrastructure Engineer',
  'Saya adalah Full Stack Developer dan IT Infrastructure Engineer dengan pengalaman lebih dari 5 tahun dalam membangun solusi digital dan infrastruktur IT. Berbasis di Semarang, Indonesia, saya telah menangani berbagai proyek mulai dari aplikasi web, sistem informasi, hingga infrastruktur jaringan perusahaan.',
  'Dengan latar belakang yang kuat di bidang teknologi informasi, saya mampu menjembatani kebutuhan bisnis dengan solusi teknis yang tepat, efisien, dan scalable. Saya percaya bahwa teknologi yang baik harus mudah digunakan dan memberikan nilai nyata bagi penggunanya.',
  '5+ Tahun',
  'Pengalaman profesional di bidang pengembangan web dan infrastruktur IT, menangani klien dari berbagai industri di Semarang dan sekitarnya.',
  'Multi-Disiplin',
  'Menguasai full stack development (frontend hingga backend), sekaligus berpengalaman dalam network engineering dan IT support enterprise.',
  'Kualitas & Reliabilitas',
  'Setiap proyek dikerjakan dengan standar kode yang bersih, dokumentasi yang lengkap, dan komitmen terhadap deadline serta kepuasan klien.'
);

-- ============================================================
-- SEED DATA: experiences
-- ============================================================
INSERT INTO experiences (year_range, position, company, description, order_index) VALUES
(
  '2022 - Sekarang',
  'Full Stack Developer & IT Consultant',
  'Freelance / Solo',
  'Menangani berbagai proyek pengembangan web dan infrastruktur IT secara freelance. Klien meliputi UMKM, sekolah, klinik, dan perusahaan skala menengah di Semarang. Mengerjakan project end-to-end dari requirement gathering, desain, development, deployment, hingga maintenance.',
  1
),
(
  '2020 - 2022',
  'Junior IT Support & Network Technician',
  'PT. Solusi Teknologi Terpadu, Semarang',
  'Bertanggung jawab atas maintenance infrastruktur IT perusahaan dan klien, troubleshooting hardware/software, konfigurasi jaringan LAN/WAN, serta instalasi dan setup workstation baru. Mengelola 50+ endpoint device di beberapa lokasi.',
  2
),
(
  '2019 - 2020',
  'Web Developer Intern',
  'CV. Kreasi Digital, Semarang',
  'Magang sebagai web developer, membantu tim dalam membangun website company profile dan sistem informasi berbasis PHP. Belajar best practice pengembangan web, version control dengan Git, dan deployment ke shared hosting.',
  3
),
(
  '2016 - 2020',
  'Mahasiswa Teknik Informatika',
  'Universitas Dian Nuswantoro (UDINUS), Semarang',
  'Menempuh studi S1 Teknik Informatika. Aktif dalam komunitas programming kampus, mengikuti berbagai hackathon dan lomba desain web tingkat regional. Skripsi tentang optimasi performa aplikasi web menggunakan teknik caching.',
  4
);
