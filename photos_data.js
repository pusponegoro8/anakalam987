// Photography Portfolio Data
let photosData = [
    {
        id: 1,
        title: "Sunrise at Bromo",
        category: "Alam",
        location: "Gunung Bromo, Jawa Timur",
        story: "Pagi yang dingin di ketinggian 2.329 mdpl, matahari mulai muncul dari balik Gunung Semeru. Moment magis yang hanya bisa dinikmati oleh mereka yang rela bangun pukul 3 pagi.",
        camera: "Canon EOS 5D Mark IV",
        lens: "Canon EF 24-70mm f/2.8L II USM",
        settings: "ISO 400, f/8, 1/250s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&q=80"
    },
    {
        id: 2,
        title: "Jakarta Skyline",
        category: "Urban",
        location: "Jakarta Pusat",
        story: "Gedung-gedung pencakar langit Jakarta yang menjulang tinggi, diabadikan dari rooftop salah satu gedung tertinggi di ibu kota. Cahaya golden hour memberikan nuansa hangat pada beton dan kaca.",
        camera: "Sony A7R IV",
        lens: "Sony FE 16-35mm f/2.8 GM",
        settings: "ISO 200, f/11, 1/125s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1555400038-63f5ba517a47?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1555400038-63f5ba517a47?w=400&q=80"
    },
    {
        id: 3,
        title: "Traditional Dancer",
        category: "Potret",
        location: "Yogyakarta",
        story: "Penari tradisional Jawa dengan kostum lengkap dan riasan sempurna. Ekspresi wajah yang tenang namun penuh makna, mencerminkan keanggunan budaya Jawa.",
        camera: "Nikon D850",
        lens: "Nikon AF-S 85mm f/1.4G",
        settings: "ISO 800, f/2.8, 1/160s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1583225214464-9296029427aa?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1583225214464-9296029427aa?w=400&q=80"
    },
    {
        id: 4,
        title: "Minimalist Coffee",
        category: "Minimalis",
        location: "Studio, Bandung",
        story: "Secangkir kopi hitam dengan komposisi minimalis. Kesederhanaan yang berbicara banyak tentang keindahan dalam hal-hal sederhana.",
        camera: "Fujifilm X-T4",
        lens: "Fujifilm XF 56mm f/1.2 R",
        settings: "ISO 160, f/2.8, 1/200s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&q=80"
    },
    {
        id: 5,
        title: "Product Photography",
        category: "Bisnis",
        location: "Studio, Jakarta",
        story: "Fotografi produk profesional dengan pencahayaan studio yang sempurna. Cocok untuk kebutuhan e-commerce dan marketing material.",
        camera: "Canon EOS R5",
        lens: "Canon RF 50mm f/1.2L USM",
        settings: "ISO 100, f/8, 1/125s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&q=80"
    },
    {
        id: 6,
        title: "Rice Terrace Bali",
        category: "Alam",
        location: "Tegalalang, Bali",
        story: "Sawah terasering yang ikonik di Bali. Hijau yang menyejukkan mata dan pola yang indah hasil karya petani lokal selama ratusan tahun.",
        camera: "Sony A7 III",
        lens: "Sony FE 24-105mm f/4 G OSS",
        settings: "ISO 100, f/11, 1/60s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=400&q=80"
    },
    {
        id: 7,
        title: "Street Photography",
        category: "Urban",
        location: "Surabaya",
        story: "Kehidupan jalanan Surabaya yang dinamis. Momen candid yang menangkap esensi kehidupan urban Indonesia.",
        camera: "Fujifilm X100V",
        lens: "Built-in 23mm f/2",
        settings: "ISO 800, f/5.6, 1/250s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=400&q=80"
    },
    {
        id: 8,
        title: "Portrait Session",
        category: "Potret",
        location: "Studio, Jakarta",
        story: "Sesi potret profesional dengan pencahayaan natural dan latar belakang minimalis. Menangkap kepribadian subjek dengan sempurna.",
        camera: "Canon EOS R6",
        lens: "Canon RF 85mm f/1.2L USM",
        settings: "ISO 400, f/1.8, 1/200s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80"
    },
    {
        id: 9,
        title: "Minimal Architecture",
        category: "Minimalis",
        location: "Jakarta",
        story: "Arsitektur modern dengan garis-garis bersih dan komposisi geometris yang sempurna. Keindahan dalam kesederhanaan.",
        camera: "Sony A7R IV",
        lens: "Sony FE 24mm f/1.4 GM",
        settings: "ISO 100, f/8, 1/125s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1511818966892-d7d671e672a2?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1511818966892-d7d671e672a2?w=400&q=80"
    },
    {
        id: 10,
        title: "Corporate Event",
        category: "Bisnis",
        location: "Jakarta Convention Center",
        story: "Dokumentasi acara korporat dengan kualitas profesional. Menangkap momen-momen penting dalam event bisnis Anda.",
        camera: "Nikon Z6 II",
        lens: "Nikon Z 24-70mm f/2.8 S",
        settings: "ISO 1600, f/2.8, 1/160s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1511578314322-379afb476865?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1511578314322-379afb476865?w=400&q=80"
    },
    {
        id: 11,
        title: "Waterfall Paradise",
        category: "Alam",
        location: "Tumpak Sewu, Jawa Timur",
        story: "Air terjun spektakuler dengan ketinggian 120 meter. Keindahan alam Indonesia yang masih tersembunyi dan menakjubkan.",
        camera: "Canon EOS 5D Mark IV",
        lens: "Canon EF 16-35mm f/2.8L III USM",
        settings: "ISO 100, f/16, 2s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?w=400&q=80"
    },
    {
        id: 12,
        title: "Night Market",
        category: "Urban",
        location: "Malioboro, Yogyakarta",
        story: "Kehidupan malam di pasar tradisional Malioboro. Cahaya lampu dan aktivitas pedagang menciptakan atmosfer yang unik.",
        camera: "Sony A7S III",
        lens: "Sony FE 35mm f/1.4 GM",
        settings: "ISO 3200, f/1.4, 1/60s",
        pricePersonal: 15000,
        priceCommercial: 45000,
        pricePrint: 99000,
        image: "https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&q=80",
        thumbnail: "https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400&q=80"
    }
];

// Get photos by category
function getPhotosByCategory(category) {
    if (category === 'Semua' || !category) {
        return photosData;
    }
    return photosData.filter(photo => photo.category === category);
}

// Get photo by ID
function getPhotoById(id) {
    return photosData.find(photo => photo.id == id);
}

// Get related photos (same category, exclude current)
function getRelatedPhotos(photoId, limit = 3) {
    const currentPhoto = getPhotoById(photoId);
    if (!currentPhoto) return [];
    
    return photosData
        .filter(photo => photo.category === currentPhoto.category && photo.id !== photoId)
        .slice(0, limit);
}

// Get featured photos for homepage
function getFeaturedPhotos(limit = 6) {
    return photosData.slice(0, limit);
}

// Format currency
function formatRupiah(amount) {
    return 'Rp' + amount.toLocaleString('id-ID');
}
