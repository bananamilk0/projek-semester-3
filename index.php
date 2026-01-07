<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delicious Cafe - Sweet Treats</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <header class="hero-section">
        <nav class="navbar">
            <div class="logo">Wiwin Mart</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="admin/logout.php">admin</a></li>
                <!-- <li><a href="#">Blog</a></li> -->
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="produk.php">Produk</a></li>
            </ul>
        </nav>
        
        <div class="hero-content">
            <p class="sub-headline">Herbs Product</p>
            <h1>High Quality<br>Premium Quality</h1>
            <!-- <div class="hero-buttons">
                <a href="#products" class="btn btn-primary">Shop Now</a>
                <a href="#" class="btn btn-outline">Learn More</a>
            </div> -->
        </div>
    </header>

    <section class="welcome-section">
        <div class="welcome-container">
            
            <div class="welcome-content">
                <h2 class="section-title" style="text-align: left; margin-top: 0;">Welcome To Wiwin Mart</h2>
                <p class="welcome-text">
                    Kami menyediakan berbagai produk herbal premium. hidup sehat bersama keluarga dimulai dari sini.
                </p>
                
                <ul class="welcome-list">
                    <li>
                        <i class="fas fa-check-circle icon-check"></i>
                        <span>Bahan baku organik dan segar berkualitas tinggi.</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle icon-check"></i>
                        <span>Harga terjangkau dan merakyat.</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle icon-check"></i>
                        <span>Tanpa bahan pengawet buatan yang berbahaya.</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle icon-check"></i>
                        <span>Jaminan puas setelah mencoba produk.</span>
                    </li>
                </ul>

                <!-- <a href="#products" class="add-cart-btn" style="position: static; transform: none; margin-top: 30px;">
                    Read More <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                </a> -->
            </div>

            <div class="welcome-image-leaf">
                <img src="logo" alt="logo">
            </div>

        </div>
    </section>

    <section class="category-banner">   
    <div class="cat-card">
        <div class="cat-bg-red">
            <h3>Visi</h3>
            <a href="#" class="cat-btn-link" onclick="openModal(this)" 
               data-title="Visi Kami" 
               data-desc="Selalu menggunakan bahan-bahan berkualitas tinggi, melayani dengan setulus hati, selalu berinovasi untuk terus.">
                <i class="fas fa-arrow-right"></i> Detail
            </a>
        </div>
        <!-- <img src="img/" alt="Visi" class="cat-food-img"> -->
    </div>

    <div class="cat-card">
        <div class="cat-bg-red">
            <h3>Misi</h3>
            <a href="#" class="cat-btn-link" onclick="openModal(this)" 
               data-title="Misi Kami" 
               data-desc="Menjadi toko herbal terdepan yang menyajikan kehangatan dan kualitas terbaik di setiap produk, serta menjadi pilihan utama keluarga Indonesia.">
                <i class="fas fa-arrow-right"></i> Detail
            </a>
        </div>
        <!-- <img src="img/" alt="Misi" class="cat-food-img"> -->
    </div>

    <div class="cat-card">
        <div class="cat-bg-red">
            <h3>Motto</h3>
            <a href="#" class="cat-btn-link" onclick="openModal(this)" 
               data-title="Motto Kami" 
               data-desc="Setulus Hati, Semanis gula. Melayani dengan cinta untuk kepuasan pelanggan.">
                <i class="fas fa-arrow-right"></i> Detail
            </a>
        </div>
        <!-- <img src="img/" alt="Motto" class="cat-food-img"> -->
    </div>

    <div id="detailModal" class="modal-overlay">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Judul</h2>
            <hr class="divider">
            <p id="modalDesc">Deskripsi akan muncul di sini...</p>
            <!-- <button class="btn btn-primary" onclick="closeModal()">Tutup</button> -->
        </div>
    </div>
    </section>

    <section class="story-section">
        <div class="story-container">
            
            <div class="story-content">
                <h2 class="story-title">Our Story</h2>
                <p class="story-desc">
                    "Berawal dari kecintaan terhadap produk segar dan lokal, Wiwin Mart mengenalkan langsung para konsumen dengan ahli herbal. Kami percaya pada rantai bisnis yang transparan, memberdayakan masyarakat lokal, dan menyediakan produk sehat dan berkelanjutan yang menjaga kehidupan."
                </p>
                <!-- <a href="#" class="btn btn-green">Discover Our Markets</a> -->
            </div>

            <div class="story-gallery">
                <div class="story-img-card small">
                    <img src="img/hni1.jpg" alt="Farmer">
                </div>
                
                <div class="story-img-card tall">
                    <img src="img/hni2.jpg" alt="Gardening">
                </div>
                
                <div class="story-img-card small">
                    <img src="img/hni3.jpg" alt="Vegetables">
                </div>
            </div>

        </div>
    </section>

    <!-- <section class="promo-section">
        <div class="promo-content">
            <h2>20% Off Your First Order</h2>
            <p>Suspendisse ac rhoncus nisl, ex tempor urna. Curabitur vel bibendum.</p>
            <a href="#" class="btn btn-primary">Learn More</a>
        </div>
    </section> -->

    <section class="popular-section" id="products">
        <h2 class="section-title">Items Popular</h2>

        <div class="popular-grid">
            <div class="popular-card">
                <div class="card-img-wrapper">
                    <img src="img/hni4.png" alt="produk1" onclick="openImageModal(this)">
                </div>
                <!-- <div class="price-tag">$20</div> -->

                <div class="card-content">
                    <h3>Susu Kambing Etawa</h3>
                    <p>Susu kambing etawa yang tak hanya terasa enak dan segar, tapi juga membantu pencernaan dalam tubuh, serta menjaga daya tahan tubuh anak anda</p>
                    <!-- <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i> </div> -->
                </div>
                <!-- <button class="add-cart-btn">DETAIL</button> -->
            </div>

            <div class="popular-card">
                <div class="card-img-wrapper">
                    <img src="img/hni5.png" alt="produk2" onclick="openImageModal(this)">
                </div>
                <!-- <div class="price-tag">$24</div> -->

                <div class="card-content">
                    <h3>Sari Buah</h3>
                    <p>Kandungan yang melimpah dari berbagai jenis buah, sayur dan juga madu, menjadikannya produk yang efektif untuk menjaga daya tahan tubuh</p>
                    <!-- <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div> -->
                </div>
                <!-- <button class="add-cart-btn">DETAIL</button> -->
            </div>

            <div class="popular-card">
                <div class="card-img-wrapper">
                    <img src="img/hni6.png" alt="produk3" onclick="openImageModal(this)">
                </div>
                <!-- <div class="price-tag">$30</div> -->

                <div class="card-content">
                    <h3>MHS (Minyak Herba Sinergi)</h3>
                    <p>Minyak yang sangat ampuh dalam berbagai pengobatan luar, terbukti di berbagai kalangan usia dan jenis luka</p>
                    <!-- <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i> 
                    </div> -->
                </div>
                <!-- <button class="add-cart-btn">DETAIL</button> -->
            </div>

        </div>
    </section>

    <section class="promo-section">
        <div class="promo-content">
            <h2>Ada Tawaran Menarik Nih</h2>
            <p></p>
            <a href="produk.php" class="btn btn-primary">Dapatkan Promonya</a>
        </div>
    </section>

    
<section class="explore-section">
        <h2 class="section-title">Album</h2>
        
        <div class="categories">
            <button class="cat-btn active" onclick="filterSelection('all')">All</button>
            <button class="cat-btn" onclick="filterSelection('kakashi')">Herbs Product</button>
            <button class="cat-btn" onclick="filterSelection('gojo')">Health Food</button>
            <button class="cat-btn" onclick="filterSelection('tengen')">Cosmetic</button>
        </div>

        <div class="explore-grid">
            <?php
            // Panggil Koneksi (Jika belum dipanggil di atas)
            include_once 'koneksi.php';
            
            // Ambil semua foto dari database
            $albumQ = mysqli_query($conn, "SELECT * FROM album_galeri ORDER BY id DESC");
            
            while($foto = mysqli_fetch_assoc($albumQ)){
                // Class filter sesuai kategori di database
                $kategoriClass = strtolower($foto['kategori']); 
            ?>
            
            <div class="explore-item <?php echo $kategoriClass; ?>">
                <img src="admin/uploads/<?php echo $foto['gambar']; ?>" 
                     alt="<?php echo $foto['judul']; ?>"
                     onclick="openImageModal(this)">
            </div>

            <?php } ?>
        </div>
    </section>

    <footer class="dark-footer">
        
        <div class="footer-contact-strip">
            <div class="container">
                <div class="footer-contact-grid">
                    
                    <div class="contact-item">
                        <div class="icon-circle">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-text">
                            <span class="label">PHONE NUMBER</span>
                            <span class="value">085-777-413-707</span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="icon-circle">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <span class="label">EMAIL ADDRESS</span>
                            <span class="value">info@wiwinmart.com</span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="icon-circle">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <span class="label">OUR ADDRESS</span>
                            <span class="value">Perum Graha Ciantra Indah Blok b7 no 10, <br>Kab.Bekasi, Kec.Cikarang, 17532</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="footer-main-content">
            <div class="container">
                
                <div class="footer-logo">
                    <h2><span></span></h2>
                </div>

                <div class="footer-socials">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; Copyright 2025 wiwinmart. All Rights Reserved.
            
            </p>
            </li>
        </div>

    </footer>

    <div id="imagePopupModal" class="modal-overlay image-modal-type" onclick="closeImageModal()">
        <span class="close-btn-img">&times;</span>
        <img class="modal-content-img" id="img01">
    </div>

    <script>

    // Fungsi Filter Kategori (Explore More)
    function filterSelection(c) {
        var x, i;
        x = document.getElementsByClassName("explore-item");
        if (c == "all") c = "";
        
        // Loop melalui semua elemen dan sembunyikan/tampilkan sesuai kategori
        for (i = 0; i < x.length; i++) {
            removeClass(x[i], "show");
            if (x[i].className.indexOf(c) > -1) addClass(x[i], "show");
        }
    }

    // Fungsi pembantu untuk menambah class
    function addClass(element, name) {
        var i, arr1, arr2;
        arr1 = element.className.split(" ");
        arr2 = name.split(" ");
        for (i = 0; i < arr2.length; i++) {
            if (arr1.indexOf(arr2[i]) == -1) {
                element.className += " " + arr2[i];
            }
        }
    }

    // Fungsi pembantu untuk menghapus class
    function removeClass(element, name) {
        var i, arr1, arr2;
        arr1 = element.className.split(" ");
        arr2 = name.split(" ");
        for (i = 0; i < arr2.length; i++) {
            while (arr1.indexOf(arr2[i]) > -1) {
                arr1.splice(arr1.indexOf(arr2[i]), 1);
            }
        }
        element.className = arr1.join(" ");
    }

    // Menangani tombol aktif pada kategori
    var btnContainer = document.querySelector(".categories");
    var btns = btnContainer.getElementsByClassName("cat-btn");
    for (var i = 0; i < btns.length; i++) {
        btns[i].addEventListener("click", function() {
            var current = document.getElementsByClassName("active");
            current[0].className = current[0].className.replace(" active", "");
            this.className += " active";
        });
    }

    // Inisialisasi: Tampilkan semua saat pertama load
    filterSelection("all");

    // Tambahan CSS dinamis untuk animasi filter agar terlihat halus
    // Kita inject style ini lewat JS atau bisa ditaruh di CSS
    document.head.insertAdjacentHTML("beforeend", `<style>
        .explore-item { display: none; }
        .explore-item.show { display: block; animation: fadeIn 0.5s; }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>`);

    // Fungsi Simulasi Add to Cart
    function addToCart(productName) {
        alert(productName + " telah ditambahkan ke keranjang belanja Anda!");
    }

    // --- LOGIKA MODAL POPUP ---

    var modal = document.getElementById("detailModal");
    var modalTitle = document.getElementById("modalTitle");
    var modalDesc = document.getElementById("modalDesc");
    var modalContentBox = document.querySelector(".modal-content");

    // Fungsi Buka Modal
    function openModal(element) {
        // Mencegah link berpindah halaman
        event.preventDefault(); 
        
        // Ambil data dari atribut tombol (data-title & data-desc)
        var title = element.getAttribute("data-title");
        var desc = element.getAttribute("data-desc");
        
        // Masukkan data ke dalam elemen modal
        modalTitle.innerText = title;
        modalDesc.innerHTML = desc; // Gunakan innerHTML agar bisa baca <br> (enter)
        
        // Tampilkan modal dengan mengubah display flex
        modal.style.display = "flex";
        
        // Sedikit delay agar animasi scale bisa berjalan
        setTimeout(() => {
            modal.classList.add("active");
        }, 10);
    }

    // Fungsi Tutup Modal
    function closeModal() {
        modal.classList.remove("active");
        
        // Tunggu animasi selesai baru hilangkan display
        setTimeout(() => {
            modal.style.display = "none";
        }, 300);
    }

    // Tutup modal jika user klik di area gelap (luar kotak putih)
    window.onclick = function(event) {
        if (event.target == modal) {
            closeModal();
        }
    }

    // =========================================
    // LOGIKA MODAL POPUP GAMBAR
    // =========================================
    
    var imgModal = document.getElementById("imagePopupModal");
    var modalImg = document.getElementById("img01");

    function openImageModal(element) {
        // Tampilkan wadah
        imgModal.style.display = "flex";
        // Ambil gambar dari yang diklik
        modalImg.src = element.src;
        
        // Animasi muncul
        setTimeout(() => {
            imgModal.classList.add("active");
        }, 10);
    }

    function closeImageModal() {
        imgModal.classList.remove("active");
        // Tunggu animasi selesai baru hilangkan
        setTimeout(() => {
            imgModal.style.display = "none";
        }, 300);
    }
        
    </script>
</body>
</html>