<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Foto Asli Indonesia - Portfolio Fotografi</title>
    <meta name="description" content="Koleksi foto asli Indonesia untuk konten, bisnis, atau hiasan dinding. Lisensi personal dan komersial tersedia." />
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet" />
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #e74c3c;
            --accent-color: #3498db;
            --text-dark: #2c3e50;
            --text-light: #7f8c8d;
            --bg-light: #ecf0f1;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }
        
        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color) !important;
        }
        
        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            margin: 0 1rem;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--secondary-color) !important;
        }
        
        /* Hero Section */
        .hero-section {
            min-height: 90vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,101.3C1248,85,1344,75,1392,69.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .btn-primary-custom {
            background: var(--secondary-color);
            border: none;
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            margin: 0.5rem;
        }
        
        .btn-primary-custom:hover {
            background: #c0392b;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(231, 76, 60, 0.3);
        }
        
        .btn-outline-custom {
            background: transparent;
            border: 2px solid white;
            color: white;
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            margin: 0.5rem;
        }
        
        .btn-outline-custom:hover {
            background: white;
            color: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 255, 255, 0.3);
        }
        
        /* Featured Photos Section */
        .featured-section {
            padding: 5rem 0;
            background: var(--bg-light);
        }
        
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }
        
        .section-subtitle {
            text-align: center;
            color: var(--text-light);
            font-size: 1.1rem;
            margin-bottom: 3rem;
        }
        
        .photo-card {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            margin-bottom: 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .photo-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .photo-card img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .photo-card:hover img {
            transform: scale(1.1);
        }
        
        .photo-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 2rem 1.5rem 1.5rem;
            color: white;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .photo-card:hover .photo-overlay {
            transform: translateY(0);
        }
        
        .photo-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .photo-category {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        /* Features Section */
        .features-section {
            padding: 5rem 0;
            background: white;
        }
        
        .feature-box {
            text-align: center;
            padding: 2rem;
            transition: transform 0.3s ease;
        }
        
        .feature-box:hover {
            transform: translateY(-10px);
        }
        
        .feature-icon {
            font-size: 3rem;
            color: var(--accent-color);
            margin-bottom: 1.5rem;
        }
        
        .feature-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }
        
        .feature-text {
            color: var(--text-light);
            line-height: 1.6;
        }
        
        /* CTA Section */
        .cta-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
        }
        
        .cta-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        .cta-text {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }
        
        /* Footer */
        .footer {
            background: var(--primary-color);
            color: white;
            padding: 3rem 0 1.5rem;
        }
        
        .footer-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .footer-link {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }
        
        .footer-link:hover {
            color: white;
        }
        
        .copyright {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            opacity: 0.8;
        }
        
        /* Email Popup */
        .email-popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            z-index: 1000;
            max-width: 500px;
            width: 90%;
        }
        
        .popup-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            z-index: 999;
        }
        
        .popup-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 2rem;
            cursor: pointer;
            color: var(--text-light);
            transition: color 0.3s ease;
        }
        
        .popup-close:hover {
            color: var(--secondary-color);
        }
        
        .popup-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }
        
        .popup-text {
            color: var(--text-light);
            margin-bottom: 2rem;
        }
        
        .form-control {
            padding: 0.8rem 1.2rem;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            margin-bottom: 1rem;
        }
        
        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .photo-card img {
                height: 250px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="landing.php">📸 FotoIndonesia</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="landing.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Foto Asli Indonesia</h1>
                <p class="hero-subtitle">Siap Pakai untuk Konten, Bisnis, atau Hiasan Dinding</p>
                <div class="hero-buttons">
                    <a href="gallery.php" class="btn btn-primary-custom">📥 Lihat Koleksi & Beli</a>
                    <a href="contact.php" class="btn btn-outline-custom">✉️ Butuh Foto Khusus?</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Photos Section -->
    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">Koleksi Pilihan</h2>
            <p class="section-subtitle">Foto-foto terbaik dari berbagai kategori</p>
            
            <div class="row" id="featuredPhotos">
                <!-- Photos will be loaded here by JavaScript -->
            </div>
            
            <div class="text-center mt-4">
                <a href="gallery.php" class="btn btn-primary-custom">Lihat Semua Koleksi</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Mengapa Memilih Kami?</h2>
            <p class="section-subtitle">Kualitas terbaik dengan harga terjangkau</p>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">🎨</div>
                        <h3 class="feature-title">Kualitas Profesional</h3>
                        <p class="feature-text">Setiap foto diambil dengan peralatan profesional dan diedit dengan teliti untuk hasil terbaik.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">⚡</div>
                        <h3 class="feature-title">Download Instan</h3>
                        <p class="feature-text">Setelah pembayaran, langsung download foto resolusi tinggi tanpa watermark.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">📜</div>
                        <h3 class="feature-title">Lisensi Jelas</h3>
                        <p class="feature-text">Pilihan lisensi personal dan komersial dengan harga transparan dan surat lisensi resmi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">Siap Memulai Proyek Anda?</h2>
            <p class="cta-text">Jelajahi koleksi lengkap kami atau hubungi untuk proyek khusus</p>
            <a href="gallery.php" class="btn btn-primary-custom btn-lg">Mulai Sekarang</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h4 class="footer-title">FotoIndonesia</h4>
                    <p>Menyediakan foto berkualitas tinggi untuk kebutuhan personal dan komersial Anda.</p>
                </div>
                <div class="col-md-4">
                    <h4 class="footer-title">Link Cepat</h4>
                    <a href="gallery.php" class="footer-link">Galeri</a>
                    <a href="about.php" class="footer-link">Tentang Kami</a>
                    <a href="contact.php" class="footer-link">Kontak</a>
                </div>
                <div class="col-md-4">
                    <h4 class="footer-title">Kontak</h4>
                    <p>Email: info@fotoindonesia.com</p>
                    <p>WhatsApp: +62 812-3456-7890</p>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2024 FotoIndonesia. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Email Popup -->
    <div class="popup-overlay" id="popupOverlay"></div>
    <div class="email-popup" id="emailPopup">
        <span class="popup-close" onclick="closePopup()">&times;</span>
        <h3 class="popup-title">🎁 Download Gratis!</h3>
        <p class="popup-text">Dapatkan 1 wallpaper eksklusif Full Res, siap pasang di HP/Laptop!</p>
        <form id="emailForm">
            <input type="email" class="form-control" placeholder="Masukkan email Anda" required>
            <button type="submit" class="btn btn-primary-custom w-100">Download Sekarang</button>
        </form>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="photos_data.js"></script>
    <script>
        // Load featured photos
        document.addEventListener('DOMContentLoaded', function() {
            const featuredPhotos = getFeaturedPhotos(6);
            const container = document.getElementById('featuredPhotos');
            
            featuredPhotos.forEach(photo => {
                const col = document.createElement('div');
                col.className = 'col-md-4';
                col.innerHTML = `
                    <div class="photo-card" onclick="window.location.href='detail.php?id=${photo.id}'">
                        <img src="${photo.thumbnail}" alt="${photo.title}">
                        <div class="photo-overlay">
                            <div class="photo-title">${photo.title}</div>
                            <div class="photo-category">${photo.category} • ${photo.location}</div>
                        </div>
                    </div>
                `;
                container.appendChild(col);
            });
            
            // Show popup after 5 seconds
            setTimeout(showPopup, 5000);
        });
        
        function showPopup() {
            document.getElementById('popupOverlay').style.display = 'block';
            document.getElementById('emailPopup').style.display = 'block';
        }
        
        function closePopup() {
            document.getElementById('popupOverlay').style.display = 'none';
            document.getElementById('emailPopup').style.display = 'none';
        }
        
        // Handle email form submission
        document.getElementById('emailForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Terima kasih! Link download telah dikirim ke email Anda.');
            closePopup();
        });
        
        // Close popup when clicking overlay
        document.getElementById('popupOverlay').addEventListener('click', closePopup);
    </script>
</body>
</html>
