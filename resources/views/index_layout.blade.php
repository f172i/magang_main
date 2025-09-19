<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Meta Tags -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="Copyright" content="Inazuma" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content="Ranyeh" />
    <meta name="rating" content="general" />
    <meta name="language" content="English" />
    <meta name="application-name" content="Inazuma" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite('resources/css/app.css')


    <meta
      name="description"
      content="Tailwind CSS Company Landing Page Template by Ranyeh."
    />
    <meta name="keywords" content="company" />
    <meta
      name="twitter:title"
      content="Inazuma | Tailwind CSS Company Landing Page"
    />
    <meta
      name="twitter:description"
      content="Tailwind CSS Company Landing Page Template by Ranyeh."
    />
    <meta name="twitter:image" content="./assets/img/inazuma-cover.png" />
    <meta
      content="Inazuma | Tailwind CSS Company Landing Page"
      property="og:title"
    />
    <meta content="Inazuma" property="og:site_name" />
    <meta
      content="Tailwind CSS Company Landing Page Template by Ranyeh."
      property="og:description"
    />
    <meta content="./assets/img/inazuma-cover.png" property="og:image" />
    <meta content="https://ranyeh24.github.io/inazuma-tailwind" property="og:url" />
    <meta content="website" property="og:type" />

    <meta name="msapplication-TileColor" content="#3d63dd" />
    <meta
      name="msapplication-TileImage"
      content="./assets/favicon/mstile-144x144.png"
    />
    <meta name="theme-color" content="#3d63dd" />

    <!-- Page title -->
    <title>Inazuma | Tailwind CSS Company Landing Page</title>

    <!-- Canonical -->
    <link rel="canonical" href="https://ranyeh24.github.io/inazuma-tailwind" />

    <!-- Favicon -->
    <link
      rel="apple-touch-icon"
      sizes="180x180"
      href="./assets/favicon/apple-touch-icon.png"
    />
    <link
      rel="icon"
      type="image/png"
      sizes="32x32"
      href="./assets/favicon/favicon-32x32.png"
    />
    <link
      rel="icon"
      type="image/png"
      sizes="194x194"
      href="./assets/favicon/favicon-194x194.png"
    />
    <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="./assets/favicon/android-chrome-192x192.png"
    />
    <link
      rel="icon"
      type="image/png"
      sizes="16x16"
      href="./assets/favicon/favicon-16x16.png"
    />
    <link rel="manifest" href="./assets/favicon/site.webmanifest.json" />
    <link
      rel="mask-icon"
      href="./assets/favicon/safari-pinned-tab.svg"
      color="#3d63dd"
    />

    <!-- CSS Plugins -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css"
    />
    <link rel="stylesheet" href="https://cdn.lineicons.com/4.0/lineicons.css" />
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link rel="stylesheet" href="./assets/css/main.css" />
    <link rel="stylesheet" href="./assets/css/language-selector.css" />
    
    <!-- Custom CSS for floating button -->
    <style>
        .float1 {
            position: fixed;
            bottom: 100px;
            right: 30px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            border: none;
            border-radius: 50%;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            z-index: 1000;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            cursor: pointer;
        }
        
        .float1:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.4);
            background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);
            color: white;
        }
        
        .float-wa {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            border: none;
            border-radius: 50%;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            z-index: 1000;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            cursor: pointer;
            text-decoration: none;
        }
        
        .float-wa:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.4);
            background: linear-gradient(135deg, #128C7E 0%, #25D366 100%);
            color: white;
            text-decoration: none;
        }
        
        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1050;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .modal-overlay.show {
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 1;
        }
        
        .modal-content {
            background: white;
            border-radius: 12px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow: hidden;
            transform: scale(0.8);
            transition: transform 0.3s ease;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
        
        .modal-overlay.show .modal-content {
            transform: scale(1);
        }
        
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: between;
            align-items: center;
        }
        
        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            color: #374151;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6b7280;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background-color 0.2s;
        }
        
        .modal-close:hover {
            background-color: #f3f4f6;
        }
        
        .modal-body {
            padding: 20px;
            text-align: center;
        }
        
        .modal-footer {
            padding: 20px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.2s;
        }
        
        .btn-secondary {
            background-color: #6b7280;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #4b5563;
        }
        
        .btn-primary {
            background-color: #3b82f6;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2563eb;
        }
        
        .search-form {
            margin-bottom: 20px;
        }
        
        .search-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.2s;
            margin-bottom: 12px;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #3b82f6;
        }
        
        .search-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
            background-color: white;
            margin-bottom: 12px;
        }
        
        .search-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .search-option {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            color: #374151;
        }
        
        .search-option:hover {
            border-color: #3b82f6;
            background-color: #f8fafc;
            color: #374151;
            text-decoration: none;
        }
        
        .search-option i {
            font-size: 1.5rem;
            margin-right: 12px;
            color: #3b82f6;
        }
        
        @media (max-width: 768px) {
            .float1 {
                bottom: 90px;
                right: 20px;
                width: 50px;
                height: 50px;
            }
            .float-wa {
                bottom: 20px;
                right: 20px;
                width: 50px;
                height: 50px;
            }
            .modal-content {
                width: 95%;
            }
            .search-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
  </head>
  <body>
  

  
    <div>
        @yield('content')
    </div>
    
    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20bertanya%20tentang%20layanan%20JDIH%20Jawa%20Tengah" 
       class="float-wa" 
       target="_blank" 
       title="Hubungi via WhatsApp">
        <i class="fab fa-whatsapp" style="font-size: 1.5rem;"></i>
    </a>
    
    <!-- Floating Search Button -->
    <button class="float1" onclick="openModal()" type="button" title="Pencarian Dokumen">
        <i class="fa fa-search" style="font-size: 1.2rem;"></i>
    </button>

    <!-- Search Modal -->
    <div class="modal-overlay" id="modalQR">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-search" style="margin-right: 8px;"></i>Pencarian Dokumen
                </h5>
                <button type="button" class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Search Form -->
                <div class="search-form">
                    <input type="text" class="search-input" placeholder="Cari dokumen, peraturan, atau keputusan...">
                    
                    <select class="search-select">
                        <option value="">Pilih Jenis Dokumen</option>
                        <option value="peraturan">Peraturan Daerah</option>
                        <option value="keputusan">Keputusan Gubernur</option>
                        <option value="instruksi">Instruksi Gubernur</option>
                        <option value="surat-edaran">Surat Edaran</option>
                        <option value="peraturan-gubernur">Peraturan Gubernur</option>
                    </select>
                    
                    <select class="search-select">
                        <option value="">Pilih Tahun</option>
                        <option value="2024">2024</option>
                        <option value="2023">2023</option>
                        <option value="2022">2022</option>
                        <option value="2021">2021</option>
                        <option value="2020">2020</option>
                    </select>
                </div>

                <!-- Quick Search Options -->
                <div class="search-options">
                    <a href="#" class="search-option">
                        <i class="fa fa-gavel"></i>
                        <div>
                            <div style="font-weight: 600;">Peraturan Daerah</div>
                            <small style="color: #6b7280;">Perda Provinsi Jawa Tengah</small>
                        </div>
                    </a>
                    
                    <a href="#" class="search-option">
                        <i class="fa fa-file-alt"></i>
                        <div>
                            <div style="font-weight: 600;">Keputusan Gubernur</div>
                            <small style="color: #6b7280;">Kepgub Jawa Tengah</small>
                        </div>
                    </a>
                    
                    <a href="#" class="search-option">
                        <i class="fa fa-clipboard-list"></i>
                        <div>
                            <div style="font-weight: 600;">Peraturan Gubernur</div>
                            <small style="color: #6b7280;">Pergub Jawa Tengah</small>
                        </div>
                    </a>
                    
                    <a href="#" class="search-option">
                        <i class="fa fa-envelope"></i>
                        <div>
                            <div style="font-weight: 600;">Surat Edaran</div>
                            <small style="color: #6b7280;">SE Gubernur Jawa Tengah</small>
                        </div>
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="performSearch()">
                    <i class="fa fa-search" style="margin-right: 4px;"></i>Cari Dokumen
                </button>
            </div>
        </div>
    </div>
    


    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
    <script src="https://unpkg.com/scrollreveal@4.0.0/dist/scrollreveal.min.js"></script>

    <script src="./assets/js/main.js"></script>
    
    <!-- Custom Modal Script -->
    <script>
        function openModal() {
            const modal = document.getElementById('modalQR');
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal() {
            const modal = document.getElementById('modalQR');
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
        
        function performSearch() {
            const searchInput = document.querySelector('.search-input');
            const searchQuery = searchInput.value.trim();
            
            if (searchQuery) {
                // Redirect to search page or perform search
                alert('Mencari: ' + searchQuery);
                // You can replace this with actual search functionality
                // window.location.href = '/search?q=' + encodeURIComponent(searchQuery);
            } else {
                alert('Masukkan kata kunci pencarian');
            }
        }
        
        // Close modal when clicking outside
        document.getElementById('modalQR').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
        
        // Enter key to search
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        performSearch();
                    }
                });
            }
        });
    </script>
    <script>
      // Scroll Reveal
      const sr = ScrollReveal({
        origin: "bottom",
        distance: "16px",
        duration: 1000,
        reset: false,
      });

      sr.reveal(`.scroll-revealed`, {
        cleanup: true,
      });

      // GLightBox
      GLightbox({
        selector: ".video-popup",
        href: "https://www.youtube.com/watch?v=r44RKWyfcFw&fbclid=IwAR21beSJORalzmzokxDRcGfkZA1AtRTE__l5N4r09HcGS5Y6vOluyouM9EM",
        type: "video",
        source: "youtube",
        width: 900,
        autoplayVideos: true,
      });

      const myGallery3 = GLightbox({
        selector: ".portfolio-box",
        type: "image",
        width: 900,
      });

      // Testimonial
      const testimonialSwiper = new Swiper(".testimonial-carousel", {
        slidesPerView: 1,
        spaceBetween: 30,

        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },

        breakpoints: {
          640: {
            slidesPerView: 2,
            spaceBetween: 30,
          },
          1024: {
            slidesPerView: 3,
            spaceBetween: 30,
          },
          1280: {
            slidesPerView: 3,
            spaceBetween: 30,
          },
        },
      });


     


    </script>
  </body>
</html>
