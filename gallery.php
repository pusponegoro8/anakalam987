<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Galeri Foto - FotoIndonesia</title>
    <meta name="description" content="Jelajahi koleksi lengkap foto profesional kami dengan berbagai kategori" />
    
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
        
        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 4rem 0 3rem;
            color: white;
            text-align: center;
        }
        
        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .page-subtitle {
            font-size: 1.2rem;
            opacity: 0.95;
        }
        
        /* Filter Section */
        .filter-section {
            background: white;
            padding: 2rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 70px;
            z-index: 100;
        }
        
        .filter-btn {
            background: transparent;
            border: 2px solid var(--text-light);
            color: var(--text-dark);
            padding: 0.6rem 1.5rem;
            margin: 0.5rem;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .filter-btn:hover {
            border-color: var(--accent-color);
            color: var(--accent-color);
            transform: translateY(-2px);
        }
        
        .filter-btn.active {
            background: var(--accent-color);
            border-color: var(--accent-color);
            color: white;
        }
        
        /* Gallery Section */
        .gallery-section {
            padding: 3rem 0;
            background: var(--bg-light);
        }
        
        .photo-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .photo-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .photo-image {
            position: relative;
            overflow: hidden;
            height: 300px;
        }
        
        .photo-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .photo-card:hover .photo-image img {
            transform: scale(1.1);
        }
        
        .photo-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--accent-color);
            color: white;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .photo-info {
            padding: 1.5rem;
        }
        
        .photo-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--primary-color);
        }
        
        .photo-location {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .pricing-section {
            border-top: 1px solid #e0e0e0;
            padding-top: 1rem;
            margin-top: 1rem;
        }
        
        .price-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .price-label {
            color: var(--text-light);
        }
        
        .price-value {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .btn-buy {
            background: var(--secondary-color);
            border: none;
            color: white;
            padding: 0.8rem;
            width: 100%;
            border-radius: 10px;
            font-weight: 600;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        
        .btn-buy:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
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
        
        .no-results {
            text-align: center;
            padding: 4rem 0;
            color: var(--text-light);
        }
        
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .filter-btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }
            
            .photo-image {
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
                        <a class="nav-link active" href="gallery.php">Galeri</a>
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Galeri Foto</h1>
            <p class="page-subtitle">Jelajahi koleksi lengkap foto profesional kami</p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="text-center">
                <button class="filter-btn active" data-category="Semua">Semua</button>
                <button class="filter-btn" data-category="Alam">Alam</button>
                <button class="filter-btn" data-category="Urban">Urban</button>
                <button class="filter-btn" data-category="Potret">Potret</button>
                <button class="filter-btn" data-category="Minimalis">Minimalis</button>
                <button class="filter-btn" data-category="Bisnis">Bisnis</button>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <div class="row" id="galleryContainer">
                <!-- Photos will be loaded here by JavaScript -->
            </div>
            <div id="noResults" class="no-results" style="display: none;">
                <h3>Tidak ada foto ditemukan</h3>
                <p>Coba pilih kategori lain</p>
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
        let currentCategory = 'Semua';
        
        // Load photos on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadPhotos(currentCategory);
            
            // Add click event to filter buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    // Remove active class from all buttons
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Load photos for selected category
                    currentCategory = this.dataset.category;
                    loadPhotos(currentCategory);
                });
            });
        });
        
        function loadPhotos(category) {
            const photos = getPhotosByCategory(category);
            const container = document.getElementById('galleryContainer');
            const noResults = document.getElementById('noResults');
            
            container.innerHTML = '';
            
            if (photos.length === 0) {
                noResults.style.display = 'block';
                return;
            }
            
            noResults.style.display = 'none';
            
            photos.forEach(photo => {
                const col = document.createElement('div');
                col.className = 'col-md-4';
                col.innerHTML = `
                    <div class="photo-card" onclick="window.location.href='detail.php?id=${photo.id}'">
                        <div class="photo-image">
                            <img src="${photo.thumbnail}" alt="${photo.title}">
                            <span class="photo-badge">${photo.category}</span>
                        </div>
                        <div class="photo-info">
                            <h3 class="photo-title">${photo.title}</h3>
                            <p class="photo-location">📍 ${photo.location}</p>
                            
                            <div class="pricing-section">
                                <div class="price-item">
                                    <span class="price-label">💻 Lisensi Pribadi</span>
                                    <span class="price-value">${formatRupiah(photo.pricePersonal)}</span>
                                </div>
                                <div class="price-item">
                                    <span class="price-label">🏢 Lisensi Komersial</span>
                                    <span class="price-value">${formatRupiah(photo.priceCommercial)}</span>
                                </div>
                                <div class="price-item">
                                    <span class="price-label">🖼️ Versi Cetak (30x45cm)</span>
                                    <span class="price-value">${formatRupiah(photo.pricePrint)}</span>
                                </div>
                            </div>
                            
                            <button class="btn-buy" onclick="event.stopPropagation(); buyPhoto(${photo.id})">
                                Beli Sekarang
                            </button>
                        </div>
                    </div>
                `;
                container.appendChild(col);
            });
        }
        
        function buyPhoto(photoId) {
            // In a real implementation, this would redirect to Gumroad or payment gateway
            alert('Fitur pembayaran akan segera tersedia!\n\nAnda akan diarahkan ke halaman checkout untuk foto ID: ' + photoId);
            // window.location.href = 'https://gumroad.com/l/photo-' + photoId;
        }
    </script>
</body>
</html>
