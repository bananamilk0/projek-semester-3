<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Delicious Cafe</title>
    <link rel="stylesheet" href="contact_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <nav class="navbar navbar-scrolled">
        <div class="logo" style="color: #ffffff;">Wiwin Mart</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="admin/logout.php">Admin</a></li>
                <!-- <li><a href="#">Blog</a></li> -->
                <li><a href="#">Contact Us</a></li>
                <li><a href="produk.php">Produk</a></li>
            </ul>
    </nav>

    <header class="contact-header">
        <div class="contact-title-box">
            <h1>Contact Us</h1>
            <p>hubungi kami jika anda memiliki pertanyaan, kami akan melayani setulus hati.</p>
        </div>
        </header>

    <section class="contact-simple-section">
        <div class="cards-grid-centered">
            
            <div class="info-card" onclick="openPhoneModal()" style="cursor: pointer;">
                <div class="icon-box"><i class="fas fa-phone-alt"></i></div>
                <h3>Phone</h3>
                <p>085-777-413-707</p>
            </div>

            <div class="info-card" onclick="openWaModal()" style="cursor: pointer;">
                <div class="icon-box"><i class="fab fa-whatsapp"></i></div>
                <h3>Whatsapp</h3>
                <p>085-777-413-707</p>
            </div>

            <div class="info-card" onclick="openEmailModal()" style="cursor: pointer;">
                <div class="icon-box"><i class="fas fa-envelope"></i></div>
                <h3>Email</h3>
                <p>info@wiwinmart.com</p>
            </div>

            <div class="info-card" onclick="openMapModal()" style="cursor: pointer;">
                <div class="icon-box"><i class="fas fa-store"></i></div>
                <h3>Our Shop</h3>
                <p>Perum Graha Ciantra Indah Blok b7 no 09, Kab.Bekasi, Kec.Cikarang, 17532</p>
            </div>

        </div>
    </section>

    <section class="contact-split-section">
        <div class="split-container">
            
            <div class="form-wrapper">
                <div id="formHeader">
                    <h2>Send Us A Message</h2>
                    <p>Give us chance to serve and bring magic to your brand.</p>
                </div>

                <form id="contactForm" class="contact-form">
                    <div class="input-group-row">
                        <div class="input-box">
                            <label>Full Name</label>
                            <input type="text" id="userName" placeholder="Bahlil Subianto" required>
                        </div>
                        <div class="input-box">
                            <label>Your Email</label>
                            <input type="email" id="userEmail" placeholder="Prabowosawit@gmail.com" required>
                        </div>
                    </div>

                    <div class="input-box">
                        <label>Your Phone</label>
                        <input type="tel" id="userPhone" placeholder="+62 857-7741-3707" required>
                    </div>

                    <div class="input-box">
                        <label>Message</label>
                        <textarea id="userMessage" placeholder="apa yang bisa kami bantu?" required></textarea>
                    </div>

                    <button type="submit" class="btn-send" id="btnSubmit">
                        Send Message <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

        <div id="phoneModal" class="modal-overlay-success">
            <div class="modal-box-success">
                
                <div style="font-size: 3.5rem; color: #007bff; margin-bottom: 20px;">
                    <i class="fas fa-phone-volume"></i>
                </div>
                
                <h2 style="color: #1a1a1a; margin-bottom: 10px;">Konfirmasi Panggilan</h2>
                <p style="color: #666; margin-bottom: 30px;">Apakah Anda ingin menghubungi nomor <b>085-777-413-707</b>?</p>
                
                <div style="display: flex; gap: 15px; justify-content: center;">
                    <button onclick="confirmCall()" class="btn-send" style="padding: 12px 25px; font-size: 0.9rem; background-color: #28a745; box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);">
                        Ya, Telepon
                    </button>
                    <button onclick="closePhoneModal()" class="btn-send" style="padding: 12px 25px; font-size: 0.9rem; background-color: #666; box-shadow: none;">
                        Batal
                    </button>
                </div>

            </div>
        </div>

                <div id="successBox" style="display: none; text-align: center; padding: 40px 20px;">
                    <div style="font-size: 4rem; color: #28a745; margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2 style="color: #1a1a1a; margin-bottom: 10px;">Pesan Terkirim!</h2>
                    <p style="color: #666; margin-bottom: 30px;">Terima kasih, data Anda telah kami simpan. Kami akan menghubungi Anda melalui Email secepatnya.</p>
                    
                    <div style="background: #f0fff4; padding: 20px; border-radius: 15px; border: 1px dashed #28a745;">
                        <h4 style="margin-bottom: 15px; color: #1a1a1a;">Ingin respon lebih cepat via WhatsApp?</h4>
                        <div style="display: flex; gap: 15px; justify-content: center;">
                            <button onclick="redirectToWA()" class="btn-send" style="background-color: #25D366; box-shadow: 0 5px 15px rgba(37, 211, 102, 0.4);">
                                <i class="fab fa-whatsapp"></i> Ya, Chat WA
                            </button>
                            <button onclick="resetForm()" class="btn-send" style="background-color: #666; box-shadow: none;">
                                Tidak
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="map-wrapper">
                <iframe 
                    src="https://maps.google.com/maps?q=Monas,%20Jakarta&t=&z=13&ie=UTF8&iwloc=&output=embed" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>

        </div>
    </section>

    <footer class="main-footer">
        <div class="footer-overlay">
            <div class="footer-container">
                    
                    <div class="footer-col">
                        <h3 class="footer-logo">Wiwin Mart</h3>
                        <p class="footer-desc">
                            Kami menyajikan Herbal terbaik dengan hangat setiap hari. Kualitas premium untuk kepuasan pelanggan di seluruh dunia.
                        </p>
                        <!-- <div class="payment-icons">
                            <i class="fab fa-cc-visa"></i>
                            <i class="fab fa-cc-mastercard"></i>
                            <i class="fab fa-cc-paypal"></i>
                            <i class="fab fa-cc-amex"></i>
                        </div> -->
                    </div>

                    <div class="footer-col">
                        <h3>Useful Links</h3>
                        <ul class="footer-links">
                            <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                            <!-- <li><a href="#"><i class="fas fa-chevron-right"></i> Blog</a></li> -->
                            <li><a href="produk.php"><i class="fas fa-chevron-right"></i> Produk</a></li>
                            <li><a href="produk.php"><i class="fas fa-chevron-right"></i> Promo</a></li>
                            <!-- <li><a href="#"><i class="fas fa-chevron-right"></i> Contact</a></li> -->
                            <!-- <li><a href="#"><i class="fas fa-chevron-right"></i> Privacy Policy</a></li> -->
                        </ul>
                    </div>

                <div class="footer-col">
                    <h3>Latest Post</h3>
                    
                    <div class="footer-post">
                            <img src="img/produk3.png" alt="post">
                            <div class="post-info">
                                <a href="#">Nama Produk</a>
                                <span>Keunggulan</span>
                            </div>
                    </div>

                    <div class="footer-post">
                        <img src="img/produk2.png" alt="post">
                        <div class="post-info">
                                <a href="#">Nama Produk</a>
                                <span>Keunggulan</span>
                        </div>
                    </div>

                    <div class="footer-post">
                            <img src="img/produk1.png" alt="post">
                            <div class="post-info">
                                <a href="#">Nama Produk</a>
                                <span>Keunggulan</span>
                            </div>
                    </div>
                </div>

                <!-- <div class="footer-col">
                        <h3>Newsletter</h3>
                        <p class="newsletter-desc">Subscribe untuk mendapatkan update menu terbaru dan diskon spesial.</p>
                        <form class="newsletter-form">
                            <input type="email" placeholder="Your Email Address">
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </form>
                </div> -->

            </div>

            <div class="footer-bottom">
                <p> Copyright 2025 wiwinmart. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <div id="waModal" class="modal-overlay-success">
        <div class="modal-box-success">
            <div style="font-size: 3.5rem; color: #25D366; margin-bottom: 20px;">
                <i class="fab fa-whatsapp"></i>
            </div>
            <h2 style="color: #1a1a1a; margin-bottom: 10px;">Chat WhatsApp</h2>
            <p style="color: #666; margin-bottom: 30px;">Apakah Anda ingin membuka WhatsApp sekarang?</p>
            <div style="display: flex; gap: 15px; justify-content: center;">
                <button onclick="confirmWa()" class="btn-send" style="padding: 12px 25px; background-color: #25D366; box-shadow: 0 5px 15px rgba(37, 211, 102, 0.4);">
                    Buka WA
                </button>
                <button onclick="closeWaModal()" class="btn-send" style="padding: 12px 25px; background-color: #666; box-shadow: none;">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <div id="emailModal" class="modal-overlay-success">
        <div class="modal-box-success">
            <div style="font-size: 3.5rem; color: #d44638; margin-bottom: 20px;">
                <i class="fas fa-envelope-open-text"></i>
            </div>
            <h2 style="color: #1a1a1a; margin-bottom: 10px;">Kirim Email</h2>
            <p style="color: #666; margin-bottom: 30px;">Kirim email ke <b>support@wiwinmart.com</b>?</p>
            <div style="display: flex; gap: 15px; justify-content: center;">
                <button onclick="confirmEmail()" class="btn-send" style="padding: 12px 25px; background-color: #d44638; box-shadow: 0 5px 15px rgba(212, 70, 56, 0.4);">
                    Ya, Kirim
                </button>
                <button onclick="closeEmailModal()" class="btn-send" style="padding: 12px 25px; background-color: #666; box-shadow: none;">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <div id="mapModal" class="modal-overlay-success">
        <div class="modal-box-success">
            <div style="font-size: 3.5rem; color: #4285F4; margin-bottom: 20px;">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <h2 style="color: #1a1a1a; margin-bottom: 10px;">Buka Peta</h2>
            <p style="color: #666; margin-bottom: 30px;">Lihat lokasi toko kami di Google Maps?</p>
            <div style="display: flex; gap: 15px; justify-content: center;">
                <button onclick="confirmMap()" class="btn-send" style="padding: 12px 25px; background-color: #4285F4; box-shadow: 0 5px 15px rgba(66, 133, 244, 0.4);">
                    Buka Maps
                </button>
                <button onclick="closeMapModal()" class="btn-send" style="padding: 12px 25px; background-color: #666; box-shadow: none;">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <script>

    // --- FITUR POPUP TELEPON ---
    const phoneModal = document.getElementById('phoneModal');

    // 1. Buka Modal
    function openPhoneModal() {
        phoneModal.style.display = 'flex';
        // Animasi masuk
        setTimeout(() => {
            phoneModal.classList.add('active'); 
            phoneModal.style.opacity = 1;
        }, 10);
    }

    // 2. Tutup Modal
    function closePhoneModal() {
        phoneModal.classList.remove('active');
        // Animasi keluar
        setTimeout(() => {
            phoneModal.style.display = 'none';
        }, 300);
    }

    // 3. Eksekusi Panggilan (Jika Klik YES)
    function confirmCall() {
        // Ini perintah untuk membuka aplikasi telepon
        window.location.href = "tel:+6285777413707";
        closePhoneModal(); // Tutup modal setelah perintah dijalankan
    }

    // --- FITUR POPUP WHATSAPP ---
    const waModal = document.getElementById('waModal');
    function openWaModal() {
        waModal.style.display = 'flex';
        setTimeout(() => { waModal.classList.add('active'); waModal.style.opacity = 1; }, 10);
    }
    function closeWaModal() {
        waModal.classList.remove('active');
        setTimeout(() => { waModal.style.display = 'none'; }, 300);
    }
    function confirmWa() {
        // Ganti Link WA Disini
        window.open("https://wa.me/6285777413707?text=Halo%20Admin...", "_blank");
        closeWaModal();
    }

    // --- FITUR POPUP EMAIL ---
    const emailModal = document.getElementById('emailModal');
    function openEmailModal() {
        emailModal.style.display = 'flex';
        setTimeout(() => { emailModal.classList.add('active'); emailModal.style.opacity = 1; }, 10);
    }
    function closeEmailModal() {
        emailModal.classList.remove('active');
        setTimeout(() => { emailModal.style.display = 'none'; }, 300);
    }
    function confirmEmail() {
        // Ganti Email Disini
        window.location.href = "mailto:support@yoursite.com";
        closeEmailModal();
    }

    // --- FITUR POPUP MAPS ---
    const mapModal = document.getElementById('mapModal');
    function openMapModal() {
        mapModal.style.display = 'flex';
        setTimeout(() => { mapModal.classList.add('active'); mapModal.style.opacity = 1; }, 10);
    }
    function closeMapModal() {
        mapModal.classList.remove('active');
        setTimeout(() => { mapModal.style.display = 'none'; }, 300);
    }
    function confirmMap() {
        // Ganti Link Maps Disini
        window.open("https://www.google.com/maps/place/STIKOM+EL+RAHMA/@-6.5902086,106.7671788,15z/data=!3m1!4b1!4m6!3m5!1s0x2e69c562df7e79d9:0x5e5bc2d049578f4e!8m2!3d-6.5902089!4d106.7856329!16s%2Fg%2F11h_6r73w3", "_blank");
        closeMapModal();
    }
        // 1. Tangkap Elemen
        const form = document.getElementById('contactForm');
        const formHeader = document.getElementById('formHeader');
        const successBox = document.getElementById('successBox');
        const btnSubmit = document.getElementById('btnSubmit');

        // Variabel untuk menyimpan data sementara
        let savedData = {};

        // 2. Event saat Tombol Send ditekan
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Mencegah reload halaman

            // Ambil Nilai Input
            const name = document.getElementById('userName').value.trim();
            const email = document.getElementById('userEmail').value.trim();
            const phone = document.getElementById('userPhone').value.trim();
            const message = document.getElementById('userMessage').value.trim();

            // Validasi Manual (Sebenarnya sudah dijaga 'required' di HTML, tapi kita double check)
            if (!name || !email || !phone || !message) {
                alert("Harap isi semua kolom!");
                return;
            }

            // Simulasi Loading
            const originalText = btnSubmit.innerHTML;
            btnSubmit.innerHTML = 'Sending... <i class="fas fa-spinner fa-spin"></i>';
            btnSubmit.disabled = true;

            // --- MENGHUBUNGI FILE PHP (DATABASE) ---
            fetch('proses_pesan.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        nama: name,
                        email: email,
                        telepon: phone,
                        pesan: message
                    })
                })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Simpan data di memori browser
                    savedData = { name, email, phone, message };

                    // Sembunyikan Form
                    form.style.display = 'none';
                    formHeader.style.display = 'none';
                    successBox.style.display = 'block';

                    // --- INI KODE ANIMASI FADE IN YANG KAMU PERTAHANKAN ---
                    successBox.style.opacity = 0;
                    let op = 0.1;
                    let timer = setInterval(function () {
                        if (op >= 1){
                            clearInterval(timer);
                        }
                        successBox.style.opacity = op;
                        successBox.style.filter = 'alpha(opacity=' + op * 100 + ")";
                        op += op * 0.1;
                    }, 10);
                    // -----------------------------------------------------

                } else {
                    alert("Gagal menyimpan: " + data.message);
                    btnSubmit.innerHTML = originalText;
                    btnSubmit.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("Terjadi kesalahan sistem.");
                btnSubmit.innerHTML = originalText;
                btnSubmit.disabled = false;
            });
        });

        // 3. Fungsi Redirect ke WhatsApp
        function redirectToWA() {
            // Nomor WA Admin (Ganti dengan nomor aslimu, format 62...)
            const nomorAdmin = "6285777413707"; 
            
            // Buat Pesan Otomatis mengambil data dari form tadi
            const textWA = `Halo Admin, saya ${savedData.name}.%0A%0AEmail: ${savedData.email}%0ANo HP: ${savedData.phone}%0A%0APesan Saya:%0A${savedData.message}`;
            
            // Buka WA
            window.open(`https://wa.me/${nomorAdmin}?text=${textWA}`, '_blank');
        }

        // 4. Fungsi Reset (Jika user pilih TIDAK)
        function resetForm() {
            // Reset Form
            form.reset();
            
            // Kembalikan Tampilan
            successBox.style.display = 'none';
            form.style.display = 'block';
            formHeader.style.display = 'block';
            
            // Reset Tombol
            btnSubmit.innerHTML = 'Send Message <i class="fas fa-arrow-right"></i>';
            btnSubmit.disabled = false;
        }
    </script>

</body>
</html>