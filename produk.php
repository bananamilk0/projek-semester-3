
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herbal Website</title>
    <link rel="stylesheet" href="produk.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo">Wiwin Mart</div>
        
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="admin/logout.php">Admin</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="produk.php" class="active">Product</a></li>
            
            <li>
            <!-- TAMBAHAN: IKON KERANJANG -->
            <div class="cart-icon" onclick="toggleCart()">
                <i class="fas fa-shopping-cart" ></i>
                <span id="cartCount">0</span>
            </div>
            </li>
        </ul>
    </nav>

    <header class="hero-header">
        <div class="background-slider">
            <div class="overlay"></div>
            <img src="img/bgp_(1).png" class="slide-img active">
            <img src="img/bgp_(2).jpg" class="slide-img">
            <img src="img/bgp_(3).jpg" class="slide-img">
            <img src="img/bgp_(4).jpg" class="slide-img">
        </div>

        <div class="text-container">
            <span class="label-new">Wiwin Mart</span>
            <h1 class="main-title">Herbal</h1>
            <h2 class="sub-title">Indonesia</h2>
        </div>
    </header>

    <section class="product-section">
        <h2 class="section-title">Products</h2>

<div class="slider-container">
        <button class="arrow-btn" onclick="moveLeft()">
            <i class="fas fa-chevron-left"></i>
        </button>

<div class="cards-wrapper" id="cardsWrapper">
    <?php
    include 'koneksi.php'; 
    
    // Ambil data produk slider
    $query = mysqli_query($conn, "SELECT * FROM produk WHERE in_slider = 1 LIMIT 5");
    
    // Fallback jika kosong
    if(mysqli_num_rows($query) == 0) {
        $query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC LIMIT 5");
    }

    while($p = mysqli_fetch_array($query)){
        // Persiapkan Data Harga & Diskon untuk dikirim ke Modal
        $harga_asli = $p['harga_asli'];
        $harga_diskon = $p['harga_diskon'];
        
        $priceNewTampil = "Rp " . number_format($harga_asli);
        $priceOldTampil = ""; // Default kosong

        // Jika ada diskon
        if($harga_diskon > 0 && $harga_diskon < $harga_asli) {
            $priceNewTampil = "Rp " . number_format($harga_diskon);
            $priceOldTampil = "Rp " . number_format($harga_asli);
        }
    ?>
        <div class="product-card" data-name="<?php echo $p['nama_produk']; ?>">
            
            <img src="admin/uploads/<?php echo $p['gambar']; ?>" 
                 alt="<?php echo $p['nama_produk']; ?>"
                 onerror="this.src='https://via.placeholder.com/300x400?text=No+Image'">
            
            <button class="slider-cart-btn"
                onclick="openModal(this)"
                data-image="admin/uploads/<?php echo $p['gambar']; ?>"
                data-name="<?php echo $p['nama_produk']; ?>"
                data-desc="<?php echo $p['deskripsi']; ?>"
                data-price-new="<?php echo $priceNewTampil; ?>"
                data-price-old="<?php echo $priceOldTampil; ?>"
                data-rating="5.0"
            >
                <i class="fas fa-shopping-cart"></i> Beli
            </button>

        </div>
    <?php } ?>
</div>

        <button class="arrow-btn" onclick="moveRight()">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>

        <p class="product-info" id="productName" style="margin-top:20px; font-weight:bold; color:#555;">
            Geser untuk melihat produk lainnya
        </p>
    </section>

    <section class="bestseller-section">
        <div class="section-header">
            <h2 class="bestseller-title">ALL PRODUCTS</h2>
        </div>

        <div class="bestseller-grid">
            <?php
            // LOGIKA SORTING CUSTOM:
            // 1. Promo (Paling Atas)
            // 2. Bestseller (Tengah)
            // 3. Produk Lainnya (Bawah)
            
            $sql = "SELECT * FROM produk 
                    ORDER BY 
                    CASE 
                        WHEN kategori = 'promo' THEN 1 
                        WHEN kategori = 'bestseller' THEN 2 
                        ELSE 3 
                    END ASC, 
                    id DESC"; // id DESC agar sesama kategori, produk baru muncul duluan

            $query2 = mysqli_query($conn, $sql);
            
            while($item = mysqli_fetch_array($query2)){
                
                // --- LOGIKA DISKON & BADGE (SAMA SEPERTI SEBELUMNYA) ---
                $diskonTag = "";
                $hargaTampil = "";
                
                // Cek Diskon
                if($item['harga_diskon'] > 0 && $item['harga_diskon'] < $item['harga_asli']){
                    $persen = round((($item['harga_asli'] - $item['harga_diskon']) / $item['harga_asli']) * 100);
                    $diskonTag = "<span class='discount-badge'>{$persen}%</span>";
                    $hargaTampil = "<span class='current-price'>Rp " . number_format($item['harga_diskon']) . "</span> 
                                    <span class='old-price'>Rp " . number_format($item['harga_asli']) . "</span>";
                } else {
                    $hargaTampil = "<span class='current-price'>Rp " . number_format($item['harga_asli']) . "</span>";
                }

                // Cek Badge Bestseller
                $bestsellerTag = ($item['kategori'] == 'bestseller') ? "<span class='badge-tag'>Bestseller</span>" : "";
                
                // Cek Badge Promo (Opsional: Jika ingin ada label 'Promo' khusus)
                $promoTag = ($item['kategori'] == 'promo') ? "<span class='badge-tag' style='background:#e74c3c;'>Promo</span>" : "";
                
                // Gabung tag (Promo prioritas tampil, atau mau ditampilkan dua-duanya tinggal diatur)
                $badgeTampil = $promoTag ? $promoTag : $bestsellerTag;
            ?>
            
            <div class="bestseller-card">
                <div class="image-wrapper">
                    <?php echo $diskonTag; ?>
                    <img src="admin/uploads/<?php echo $item['gambar']; ?>" alt="<?php echo $item['nama_produk']; ?>" class="bestseller-img">
                    <?php echo $badgeTampil; ?>
                </div>
                <div class="card-details">
                    <div class="title-row">
                        <h3 class="item-name"><?php echo $item['nama_produk']; ?></h3>
                        <div class="rating"><i class="fas fa-star"></i> <span>5.0</span></div>
                    </div>
                    <div class="price-row">
                        <?php echo $hargaTampil; ?>
                    </div>
                    <button class="view-btn" 
                        onclick="openModal(this)"
                        data-image="admin/uploads/<?php echo $item['gambar']; ?>"
                        data-name="<?php echo $item['nama_produk']; ?>"
                        data-desc="<?php echo $item['deskripsi']; /* Pastikan ada kolom deskripsi di db */ ?>"
                        data-price-new="Rp <?php echo number_format($item['harga_diskon'] > 0 ? $item['harga_diskon'] : $item['harga_asli']); ?>"
                        data-price-old="<?php echo ($item['harga_diskon'] > 0) ? 'Rp ' . number_format($item['harga_asli']) : ''; ?>"
                        data-rating="5.0"
                    >
                        ADD TO CART
                    </button>
                </div>
            </div>

            <?php } ?>
        </div>
    </section>


    <div id="productModal" class="modal-overlay">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            
            <div class="modal-body">
                <div class="modal-left">
                    <div class="main-img-wrapper">
                        <img src="" alt="Main Product" id="modalMainImg">
                    </div>
                    </div>

                <div class="modal-right">
                    <span class="category-tag">Cheetos Product</span>
                    
                    <h2 class="modal-title" id="modalTitle">Nama Produk</h2>
                    
                    <div class="modal-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span id="modalRating">5.0 (Review)</span>
                    </div>

                    <div class="modal-price">
                        <span class="new-price" id="modalPriceNew">Rp 0</span>
                        <span class="old-price" id="modalPriceOld"></span>
                    </div>

                    <p class="modal-description" id="modalDesc">
                        Deskripsi produk akan muncul di sini...
                    </p>

                    <div class="action-row">
                        <div class="quantity-selector">
                            <button type="button" id="btnMinus">-</button>
                            <input type="text" value="1" readonly id="modalQty">
                            <button type="button" id="btnPlus">+</button>
                        </div>
                        <button class="add-cart-btn">Add To Cart</button>
                        <button class="buy-now-btn">Buy Now</button>
                        <button class="wishlist-btn"><i class="far fa-heart"></i></button>
                    </div>
                        </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="dark-footer">
        <div class="footer-contact-strip">
            <div class="container">
                <div class="footer-contact-grid">
                    <div class="contact-item">
                        <div class="icon-circle"><i class="fas fa-phone-alt"></i></div>
                        <div class="contact-text"><span class="label">PHONE NUMBER</span><span class="value">085-777-413-707</span></div>
                    </div>
                    <div class="contact-item">
                        <div class="icon-circle"><i class="fas fa-envelope"></i></div>
                        <div class="contact-text"><span class="label">EMAIL ADDRESS</span><span class="value">info@wiwinmart.com</span></div>
                    </div>
                    <div class="contact-item">
                        <div class="icon-circle"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="contact-text"><span class="label">OUR ADDRESS</span><span class="value">Perum Graha Ciantra Indah Blok b7 no 10, <br>Kab.Bekasi, Kec.Cikarang, 17532</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-main-content">
            <div class="container">
                <div class="footer-logo"><h2><span></span></h2></div>
                <div class="footer-socials">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
                <ul class="footer-nav">
                    <li><a href="index.php">HOME</a></li>
                    <li><a href="produk.php">Produk</a></li>
                    <li><a href="contact.php">CONTACT US</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; Copyright 2025 wiwinmart. All Rights Reserved.</p>
        </div>
    </footer> 

    <div id="cartOverlay" class="cart-overlay" onclick="toggleCart()"></div>
    <div id="cartSidebar" class="cart-sidebar">
        <div class="cart-header">
            <h3>Keranjang Belanja</h3>
            <span class="close-cart" onclick="toggleCart()">&times;</span>
        </div>
        
        <div class="cart-items" id="cartItemsContainer">
            <p class="empty-cart-msg" style="text-align:center; margin-top:20px; color:#666;">Keranjang masih kosong.</p>
        </div>

        <div class="cart-footer">
            <div class="total-row">
                <span>Total:</span>
                <span id="cartTotal">Rp 0</span>
            </div>
            <button class="checkout-btn" onclick="checkoutWhatsApp()">Checkout via WhatsApp</button>
        </div>
    </div>

    <script>
        /* BAGIAN 1: BACKGROUND HEADER */
        const headerImages = document.querySelectorAll('.slide-img');
        let headerIndex = 0;
        function changeHeader() {
            if(headerImages.length > 0) {
                headerImages[headerIndex].classList.remove('active');
                headerIndex = (headerIndex + 1) % headerImages.length;
                headerImages[headerIndex].classList.add('active');
            }
        }
        setInterval(changeHeader, 3000); 

        /* BAGIAN 2: SLIDER PRODUK */
        const cards = document.querySelectorAll('.product-card');
        const productNameDisplay = document.getElementById('productName');
        let productIndex = 2; 

        function updateProductDisplay() {
            if (cards.length === 0) return;
            cards.forEach(card => card.classList.remove('active', 'prev', 'next', 'far-prev', 'far-next'));
            const total = cards.length;
            const prev = (productIndex - 1 + total) % total;
            const next = (productIndex + 1) % total;
            const farPrev = (productIndex - 2 + total) % total;
            const farNext = (productIndex + 2) % total;

            cards[productIndex].classList.add('active');
            cards[prev].classList.add('prev');
            cards[next].classList.add('next');
            cards[farPrev].classList.add('far-prev');
            cards[farNext].classList.add('far-next');

            const currentName = cards[productIndex].getAttribute('data-name');
            if(productNameDisplay) productNameDisplay.textContent = currentName;
        }

        function moveLeft() {
            productIndex = (productIndex - 1 + cards.length) % cards.length;
            updateProductDisplay();
        }
        function moveRight() {
            productIndex = (productIndex + 1) % cards.length;
            updateProductDisplay();
        }
        
        document.addEventListener('DOMContentLoaded', updateProductDisplay);
        setInterval(moveRight, 3000);


    /* =========================================
       BAGIAN 3: LOGIKA MODAL POPUP, CART, & WISHLIST
       ========================================= */
    
    // Referensi Elemen Modal
    const modal = document.getElementById("productModal");
    const modalImg = document.getElementById("modalMainImg");
    const modalTitle = document.getElementById("modalTitle");
    const modalDesc = document.getElementById("modalDesc");
    const modalPriceNew = document.getElementById("modalPriceNew");
    const modalPriceOld = document.getElementById("modalPriceOld");
    const modalRating = document.getElementById("modalRating");
    
    // Referensi Input Quantity
    const qtyInput = document.getElementById('modalQty');
    const btnMinus = document.getElementById('btnMinus');
    const btnPlus = document.getElementById('btnPlus');

    // Referensi Tombol Aksi
    const closeBtn = document.querySelector(".close-btn");
    const wishlistBtn = document.querySelector(".wishlist-btn");
    const wishlistIcon = wishlistBtn.querySelector("i");

    // --- INIT WISHLIST DARI LOCAL STORAGE ---
    // Menyimpan daftar nama produk yang disukai
    let wishlist = JSON.parse(localStorage.getItem('myWishlist')) || [];

    // FUNGSI 1: BUKA MODAL
    function openModal(button) {
        const imgPath = button.getAttribute("data-image");
        const name = button.getAttribute("data-name");
        const desc = button.getAttribute("data-desc");
        const priceNew = button.getAttribute("data-price-new");
        const priceOld = button.getAttribute("data-price-old");
        const rating = button.getAttribute("data-rating");

        // Isi Data Modal
        modalImg.src = imgPath;
        modalTitle.innerText = name;
        modalPriceNew.innerText = priceNew;
        modalPriceOld.innerText = priceOld;
        modalRating.innerText = rating + " (Reviews)";
        
        // Deskripsi Default
        modalDesc.innerText = (desc && desc !== "") ? desc : "Deskripsi detail produk herbal ini belum tersedia.";

        // Reset Quantity
        qtyInput.value = 1;

        // --- LOGIKA CEK STATUS LOVE ---
        // Jika produk ini ada di wishlist, ubah ikon jadi solid merah
        if (wishlist.includes(name)) {
            wishlistIcon.classList.remove('far'); // Hapus outline
            wishlistIcon.classList.add('fas', 'wishlist-active'); // Tambah solid & merah
        } else {
            wishlistIcon.classList.remove('fas', 'wishlist-active');
            wishlistIcon.classList.add('far');
        }

        // Tampilkan Modal
        modal.style.display = "flex";
    }

    // FUNGSI 2: TOMBOL CLOSE
    closeBtn.addEventListener("click", () => modal.style.display = "none");
    window.addEventListener("click", (e) => { if (e.target === modal) modal.style.display = "none"; });

    // FUNGSI 3: LOGIKA QUANTITY (+/-)
    btnMinus.onclick = function() {
        let val = parseInt(qtyInput.value);
        if (val > 1) qtyInput.value = val - 1;
    };
    btnPlus.onclick = function() {
        let val = parseInt(qtyInput.value);
        qtyInput.value = val + 1;
    };

    // FUNGSI 4: LOGIKA LOVE / WISHLIST
    wishlistBtn.onclick = function() {
        const currentProduct = modalTitle.innerText;

        if (wishlist.includes(currentProduct)) {
            // Jika sudah dilike -> Hapus (Unlike)
            wishlist = wishlist.filter(item => item !== currentProduct);
            wishlistIcon.classList.remove('fas', 'wishlist-active');
            wishlistIcon.classList.add('far');
        } else {
            // Jika belum dilike -> Tambah (Like)
            wishlist.push(currentProduct);
            wishlistIcon.classList.remove('far');
            wishlistIcon.classList.add('fas', 'wishlist-active');
            
            // Efek getar dikit (opsional visual feedback)
            wishlistBtn.style.transform = "scale(1.2)";
            setTimeout(() => wishlistBtn.style.transform = "scale(1)", 200);
        }
        
        // Simpan ke memori browser
        localStorage.setItem('myWishlist', JSON.stringify(wishlist));
    };

    // FUNGSI 5: PILIHAN OPSI (Size/Material)
    const optBtns = document.querySelectorAll(".opt-btn");
    optBtns.forEach(btn => {
        btn.addEventListener("click", function() {
            let siblings = this.parentElement.children;
            for (let sib of siblings) sib.classList.remove("active");
            this.classList.add("active");
        });
    });


    /* =========================================
       BAGIAN 4: LOGIKA KERANJANG & BELI
       ========================================= */
    let cart = JSON.parse(localStorage.getItem('myCart')) || [];

    // Helper: Ambil Opsi Terpilih
    function getSelectedOptions() {
        const sizeElem = document.querySelector('.option-group:nth-of-type(1) .opt-btn.active');
        const matElem = document.querySelector('.option-group:nth-of-type(2) .opt-btn.active');
        return {
            size: sizeElem ? sizeElem.innerText : '-',
            material: matElem ? matElem.innerText : '-'
        };
    }

    // A. LOGIKA TOMBOL "ADD TO CART"
    const addToCartModalBtn = document.querySelector('.add-cart-btn');
    addToCartModalBtn.onclick = function() {
        const pName = modalTitle.innerText;
        const pPrice = modalPriceNew.innerText;
        const pQty = parseInt(qtyInput.value);
        const opts = getSelectedOptions();

        // Cek duplikat di keranjang
        const existingIndex = cart.findIndex(item => item.name === pName && item.size === opts.size);

        if (existingIndex > -1) {
            cart[existingIndex].qty += pQty; // Tambah qty aja
        } else {
            cart.push({
                name: pName,
                price: pPrice,
                qty: pQty,
                size: opts.size,
                material: opts.material
            });
        }

        saveCart(); // Simpan & Update UI
        
        // Tutup Modal & Buka Sidebar
        modal.style.display = "none";
        setTimeout(() => {
            document.getElementById('cartSidebar').classList.add('open');
            document.getElementById('cartOverlay').classList.add('open');
        }, 200);
    };

    // B. LOGIKA TOMBOL "BUY NOW" (Langsung Checkout 1 Item ini)
    const buyNowModalBtn = document.querySelector('.buy-now-btn');
    buyNowModalBtn.onclick = function() {
        const pName = modalTitle.innerText;
        const pPrice = modalPriceNew.innerText;
        const pQty = qtyInput.value;
        const opts = getSelectedOptions();

        // Bersihkan harga untuk estimasi total (misal: "Rp 100.000" -> 100000)
        const cleanPrice = parseInt(pPrice.replace(/[^0-9]/g, ''));
        const totalEstimate = (cleanPrice * pQty).toLocaleString('id-ID');

        // Format Pesan WhatsApp
        let message = `Halo Admin, saya mau *BELI LANGSUNG*:\n\n`;
        message += `Produk: ${pName}\n`;
        message += `Harga: ${pPrice}\n`;
        message += `Jumlah: ${pQty}\n`;
        message += `Varian: ${opts.size}, ${opts.material}\n`;
        message += `--------------------------\n`;
        message += `*Total Bayar: Rp ${totalEstimate}*`;

        // Buka WhatsApp
        const phoneNumber = "628123456789"; 
        const url = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
        window.open(url, '_blank');
        
        // Opsional: Tutup modal setelah klik
        modal.style.display = "none";
    };

    // FUNGSI UMUM CART (Simpan, Render, Toggle)
    function saveCart() {
        localStorage.setItem('myCart', JSON.stringify(cart));
        updateCartUI();
    }

    function updateCartUI() {
        const cartContainer = document.getElementById('cartItemsContainer');
        const cartCount = document.getElementById('cartCount');
        const cartTotal = document.getElementById('cartTotal');
        
        cartContainer.innerHTML = '';
        let totalPrice = 0;
        let totalItems = 0;

        if (cart.length === 0) {
            cartContainer.innerHTML = '<p class="empty-cart-msg" style="text-align:center; padding:20px; color:#666;">Keranjang masih kosong.</p>';
        } else {
            cart.forEach((item, index) => {
                let cleanPrice = parseInt(item.price.replace(/[^0-9]/g, ''));
                let subtotal = cleanPrice * item.qty;
                totalPrice += subtotal;
                totalItems += parseInt(item.qty);

                const itemHTML = `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <h4 style="margin:0; font-size:14px; font-weight:bold;">${item.name}</h4>
                            <p style="margin:5px 0; font-size:12px; color:#666;">${item.qty} x ${item.price}</p>
                            <small style="color:#999; font-size:11px;">${item.size}, ${item.material}</small>
                        </div>
                        <div class="remove-item" onclick="removeFromCart(${index})">
                            <i class="fas fa-trash"></i>
                        </div>
                    </div>
                `;
                cartContainer.innerHTML += itemHTML;
            });
        }
        cartCount.innerText = totalItems;
        cartTotal.innerText = 'Rp ' + totalPrice.toLocaleString('id-ID');
    }

    function toggleCart() {
        document.getElementById('cartSidebar').classList.toggle('open');
        document.getElementById('cartOverlay').classList.toggle('open');
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        saveCart();
    }

    // Checkout Keranjang (Banyak Item)
    function checkoutWhatsApp() {
        if(cart.length === 0) {
            alert("Keranjang kosong!");
            return;
        }
        let message = "Halo Admin, saya ingin memesan dari Keranjang:\n\n";
        let totalBayar = document.getElementById('cartTotal').innerText;

        cart.forEach((item, i) => {
            message += `${i+1}. ${item.name} (${item.size}, ${item.material})\n`;
            message += `   Jumlah: ${item.qty} x ${item.price}\n\n`;
        });
        message += `*Total Pembayaran: ${totalBayar}*`;

        const phoneNumber = "628123456789"; 
        window.open(`https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`, '_blank');
    }

    // Init Saat Load
    document.addEventListener('DOMContentLoaded', updateCartUI);
    </script>

</body>
</html>

