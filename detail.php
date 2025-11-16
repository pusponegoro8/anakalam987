<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detail Foto - FotoIndonesia</title>
    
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
            padding-top: 80px;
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
        
        /* Detail Section */
        .detail-section {
            padding: 3rem 0;
            background: white;
        }
        
        .photo-main {
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            margin-bottom: 2rem;
        }
        
        .detail-header {
            margin-bottom: 2rem;
        }
        
        .photo-title-main {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .photo-meta {
            color: var(--text-light);
            font-size: 1.1rem;
        }
        
        .category-badge {
            display: inline-block;
            background: var(--accent-color);
            color: white;
            padding: 0.5rem 1.2rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 1rem;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1rem;
            margin-top: 2rem;
        }
        
        .story-text {
            line-height: 1.8;
            color: var(--text-dark);
            font-size: 1.05rem;
        }
        
        .tech-specs {
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: 10px;
            margin-top: 1.5rem;
        }
        
        .spec-item {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #d0d0d0;
        }
        
        .spec-item:last-child {
            border-bottom: none;
        }
        
        .spec-label {
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .spec-value {
            color: var(--text-light);
        }
        
        /* Pricing Card */
        .pricing-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            position: sticky;
            top: 100px;
        }
        
        .pricing-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }
        
        .license-option {
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .license-option:hover {
            border-color: var(--accent-color);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .license-option.selected {
            border-color: var(--accent-color);
            background: rgba(52, 152, 219, 0.1);
        }
        
        .license-name {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .license-desc {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 0.8rem;
        }
        
        .license-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary-color);
        }
        
        .btn-buy-main {
            background: var(--secondary-color);
            border: none;
            color: white;
            padding: 1rem;
            width: 100%;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-top: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .btn-buy-main:hover {
            background: #c0392b;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.3);
        }
        
        /* Related Photos */
        .related-section {
            padding: 3rem 0;
            background: var(--bg-light);
        }
        
        .related-photo {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            margin-bottom: 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .related-photo:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .related-photo img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .related-photo:hover img {
            transform: scale(1.1);
        }
        
        .related-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 1.5rem 1rem 1rem;
            color: white;
        }
        
        .related-title {
            font-size: 1.1rem;
            font-weight: 600;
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
        
        @media (max-width: 768px) {
            .photo-title-main {
                font-size: 2rem;
            }
            
            .pricing-card {
                position: static;
                margin-top: 2rem;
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

    <!-- Detail Section -->
    <section class="detail-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <img id="photoMain" class="photo-main" src="" alt="">
                    
                    <div class="detail-header">
                        <h1 class="photo-title-main" id="photoTitle"></h1>
                        <p class="photo-meta">📍 <span id="photoLocation"></span></p>
                        <span class="category-badge" id="photoCategory"></span>
                    </div>
                    
                    <h2 class="section-title">Cerita di Balik Foto</h2>
                    <p class="story-text" id="photoStory"></p>
                    
                    <h2 class="section-title">Spesifikasi Teknis</h2>
                    <div class="tech-specs">
                        <div class="spec-item">
                            <span class="spec-label">📷 Kamera</span>
                            <span class="spec-value" id="photoCamera"></span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">🔍 Lensa</span>
                            <span class="spec-value" id="photoLens"></span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">⚙️ Pengaturan</span>
                            <span class="spec-value" id="photoSettings"></span>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="pricing-card">
                        <h3 class="pricing-title">Pilih Lisensi</h3>
                        
                        <div class="license-option" data-type="personal" onclick="selectLicense('personal')">
                            <div class="license-name">💻 Lisensi Pribadi</div>
                            <div class="license-desc">Untuk penggunaan personal, blog, dan media sosial</div>
                            <div class="license-price" id="pricePersonal"></div>
                        </div>
                        
                        <div class="license-option" data-type="commercial" onclick="selectLicense('commercial')">
                            <div class="license-name">🏢 Lisensi Komersial</div>
                            <div class="license-desc">Untuk bisnis, iklan, dan penggunaan komersial</div>
                            <div class="license-price" id="priceCommercial"></div>
                        </div>
                        
                        <div class="license-option" data-type="print" onclick="selectLicense('print')">
                            <div class="license-name">🖼️ Versi Cetak</div>
                            <div class="license-desc">Foto dicetak ukuran 30x45cm dengan bingkai</div>
                            <div class="license-price" id="pricePrint"></div>
                        </div>
                        
                        <button class="btn-buy-main" onclick="buyNow()">Beli Sekarang</button>
                        
                        <div class="mt-3 text-center">
                            <small class="text-muted">✓ Download instan setelah pembayaran<br>✓ File resolusi tinggi tanpa watermark<br>✓ Surat lisensi resmi PDF</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Photos Section -->
    <section class="related-section">
        <div class="container">
            <h2 class="section-title text-center mb-4">Foto Serupa</h2>
            <div class="row" id="relatedPhotos">
                <!-- Related photos will be loaded here -->
            </div>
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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="photos_data.js"></script>
    <script>
        let currentPhoto = null;
        let selectedLicense = 'personal';
        
        // Get photo ID from URL
        const urlParams = new URLSearchParams(window.location.search);
        const photoId = urlParams.get('id');
        
        // Load photo details on page load
        document.addEventListener('DOMContentLoaded', function() {
            if (photoId) {
                loadPhotoDetails(photoId);
                loadRelatedPhotos(photoId);
            } else {
                window.location.href = 'gallery.php';
            }
        });
        
        function loadPhotoDetails(id) {
            currentPhoto = getPhotoById(id);
            
            if (!currentPhoto) {
                window.location.href = 'gallery.php';
                return;
            }
            
            // Update page content
            document.getElementById('photoMain').src = currentPhoto.image;
            document.getElementById('photoMain').alt = currentPhoto.title;
            document.getElementById('photoTitle').textContent = currentPhoto.title;
            document.getElementById('photoLocation').textContent = currentPhoto.location;
            document.getElementById('photoCategory').textContent = currentPhoto.category;
            document.getElementById('photoStory').textContent = currentPhoto.story;
            document.getElementById('photoCamera').textContent = currentPhoto.camera;
            document.getElementById('photoLens').textContent = currentPhoto.lens;
            document.getElementById('photoSettings').textContent = currentPhoto.settings;
            document.getElementById('pricePersonal').textContent = formatRupiah(currentPhoto.pricePersonal);
            document.getElementById('priceCommercial').textContent = formatRupiah(currentPhoto.priceCommercial);
            document.getElementById('pricePrint').textContent = formatRupiah(currentPhoto.pricePrint);
            
            // Update page title
            document.title = currentPhoto.title + ' - FotoIndonesia';
            
            // Select first license option by default
            selectLicense('personal');
        }
        
        function loadRelatedPhotos(photoId) {
            const relatedPhotos = getRelatedPhotos(photoId, 3);
            const container = document.getElementById('relatedPhotos');
            
            relatedPhotos.forEach(photo => {
                const col = document.createElement('div');
                col.className = 'col-md-4';
                col.innerHTML = `
                    <div class="related-photo" onclick="window.location.href='detail.php?id=${photo.id}'">
                        <img src="${photo.thumbnail}" alt="${photo.title}">
                        <div class="related-overlay">
                            <div class="related-title">${photo.title}</div>
                        </div>
                    </div>
                `;
                container.appendChild(col);
            });
        }
        
        function selectLicense(type) {
            // Remove selected class from all options
            document.querySelectorAll('.license-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            document.querySelector(`[data-type="${type}"]`).classList.add('selected');
            selectedLicense = type;
        }
        
        function buyNow() {
            if (!currentPhoto) return;
            
            let price = 0;
            let licenseName = '';
            
            switch(selectedLicense) {
                case 'personal':
                    price = currentPhoto.pricePersonal;
                    licenseName = 'Lisensi Pribadi';
                    break;
                case 'commercial':
                    price = currentPhoto.priceCommercial;
                    licenseName = 'Lisensi Komersial';
                    break;
                case 'print':
                    price = currentPhoto.pricePrint;
                    licenseName = 'Versi Cetak';
                    break;
            }
            
            alert(`Membeli: ${currentPhoto.title}\nLisensi: ${licenseName}\nHarga: ${formatRupiah(price)}\n\nFitur pembayaran akan segera tersedia!`);
            
            // In real implementation, redirect to Gumroad or payment gateway
            // window.location.href = 'https://gumroad.com/l/photo-' + currentPhoto.id + '-' + selectedLicense;
        }
    </script>
</body>
</html>
