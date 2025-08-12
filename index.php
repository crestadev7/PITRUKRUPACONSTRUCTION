<?php
require_once 'config/database.php';

// Insert default sections if not present
$default_sections = [
   
];
foreach ($default_sections as $section) {
    $slug = $section['slug'];
    $exists = $conn->query("SELECT id FROM sections WHERE slug = '" . $conn->real_escape_string($slug) . "'");
    if ($exists && $exists->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO sections (name, description, slug) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $section['name'], $section['description'], $section['slug']);
        $stmt->execute();
        $stmt->close();
    }
}

// Get all categories (sections) from database
$sql = "SELECT * FROM sections ORDER BY id ASC";
$result = $conn->query($sql);
$sections = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $sections[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pitrukrupa Construction - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <!-- Responsive custom styles -->
    <style>
    /* 1. Professional Responsive Navigation Styles */
    .main-nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1.2rem 2vw;
      background: #223a5c;
      color: #fff;
      position: relative;
      z-index: 100;
      box-shadow: 0 2px 12px rgba(44,62,80,0.08);
    }
    .main-nav .nav-logo img {
      max-width: 160px;
      height: auto;
      display: block;
      filter: drop-shadow(0 2px 8px rgba(44,62,80,0.10));
    }
    .main-nav .nav-menu {
      display: flex;
      gap: 2rem;
      list-style: none;
      margin: 0;
      padding: 0;
      align-items: center;
      transition: all 0.3s cubic-bezier(.4,0,.2,1);
    }
    .main-nav .nav-menu li a {
      color: #fff;
      text-decoration: none;
      font-size: 1.1rem;
      font-weight: 500;
      padding: 0.5em 1em;
      border-radius: 4px;
      transition: background 0.2s, color 0.2s;
    }
    .main-nav .nav-menu li a:hover,
    .main-nav .nav-menu li a:focus {
      color: #f89b3c;
      background: rgba(44,62,80,0.08);
      outline: none;
    }
    .main-nav .nav-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 2rem;
      color: #fff;
      cursor: pointer;
      transition: color 0.2s;
    }
    .main-nav .nav-toggle:focus {
      color: #f89b3c;
      outline: none;
    }
    /* Hamburger menu for mobile */
    @media (max-width: 768px) {
      .main-nav {
        flex-direction: row;
        padding: 1rem 4vw;
      }
      .main-nav .nav-menu {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #223a5c;
        flex-direction: column;
        gap: 0;
        overflow: hidden;
        max-height: 0;
        box-shadow: 0 8px 32px rgba(44,62,80,0.10);
        border-radius: 0 0 12px 12px;
        transition: max-height 0.4s cubic-bezier(.4,0,.2,1);
      }
      .main-nav .nav-menu.open {
        max-height: 400px;
        transition: max-height 0.4s cubic-bezier(.4,0,.2,1);
      }
      .main-nav .nav-menu li {
        border-bottom: 1px solid #2c5283;
        padding: 1rem 2vw;
        text-align: left;
      }
      .main-nav .nav-toggle {
        display: block;
      }
    }
    @media (max-width: 480px) {
      .main-nav .nav-logo img {
        max-width: 120px;
      }
      .main-nav .nav-menu li {
        padding: 0.7rem 4vw;
      }
    }
    /* 2. Responsive Images */
    img, video {
      max-width: 100%;
      height: auto;
      display: block;
      border-radius: 8px;
      box-shadow: 0 2px 12px rgba(44,62,80,0.08);
    }
    /* 3. Responsive Hero Banner */
    .hero-banner {
      min-height: 60vh;
      padding: 8vh 0 6vh 0;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      box-shadow: 0 8px 32px rgba(44,62,80,0.10);
    }
    .hero-banner h1 {
      font-size: 2.6rem !important;
      letter-spacing: 2px;
      margin-bottom: 2vh;
      text-shadow: 0 2px 8px rgba(44,62,80,0.10);
    }
    .hero-banner .lead {
      font-size: 1.3rem !important;
      margin-bottom: 2vh;
    }
    @media (min-width: 769px) {
      .hero-banner {
        min-height: 560px;
        padding: 90px 0 70px 0;
      }
      .hero-banner h1 {
        font-size: 3.2rem;
      }
      .hero-banner .lead {
        font-size: 1.6rem;
      }
    }
    @media (max-width: 480px) {
      .hero-banner {
        min-height: 40vh;
        padding: 5vh 0 4vh 0;
      }
      .hero-banner h1 {
        font-size: 1.2rem !important;
      }
      .hero-banner .lead {
        font-size: 0.8rem !important;
      }
    }
    /* 4. Responsive Service Cards */
    .service-section .service-content {
      padding: 2rem 1rem;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(44,62,80,0.08);
    }
    .service-section .media-gallery {
      padding: 1rem;
      background: #f8f9fa;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(44,62,80,0.08);
    }
    .service-section .feature-item {
      display: flex;
      align-items: center;
      gap: 0.5em;
      font-size: 1em;
    }
    @media (max-width: 768px) {
      .service-section .service-content {
        padding: 1.2rem 0.5rem;
      }
      .service-section .media-gallery {
        padding: 0.5rem;
      }
    }
    @media (max-width: 480px) {
      .service-section .service-content {
        padding: 0.7rem 0.2rem;
      }
      .service-section .media-gallery {
        padding: 0.2rem;
      }
    }
    /* 5. Responsive Modal Gallery */
    .modal-content {
      border-radius: 0;
      box-shadow: 0 8px 32px rgba(44,62,80,0.10);
    }
    .gallery-card {
      max-width: 90vw;
      padding: 2rem 1rem;
      background: linear-gradient(135deg, #223a5c 60%, #2c5283 100%);
      border-radius: 16px;
      box-shadow: 0 2px 12px rgba(44,62,80,0.10);
    }
    @media (max-width: 768px) {
      .gallery-card {
        max-width: 98vw;
        padding: 1rem 0.5rem;
      }
    }
    /* 6. Responsive WhatsApp Button */
    .whatsapp-float {
      width: 56px;
      height: 56px;
      right: 16px;
      bottom: 16px;
      box-shadow: 0 4px 16px rgba(44,62,80,0.18);
      transition: box-shadow 0.2s;
    }
    .whatsapp-float:hover {
      background:#128c7e; color:#fff; box-shadow: 0 8px 32px rgba(44,62,80,0.20);
    }
    @media (max-width: 480px) {
      .whatsapp-float {
        width: 44px;
        height: 44px;
        right: 8px;
        bottom: 8px;
      }
      .whatsapp-float i {
        font-size: 1.5rem;
      }
    }
    /* 7. Responsive Footer */
    .footer {
      padding: 2rem 2vw;
      font-size: 1rem;
      background: #223a5c;
      color: #fff;
      box-shadow: 0 -2px 12px rgba(44,62,80,0.08);
    }
    @media (max-width: 768px) {
      .footer {
        padding: 1rem 4vw;
        font-size: 0.9rem;
      }
    }
    @media (max-width: 480px) {
      .footer {
        padding: 0.5rem 2vw;
        font-size: 0.8rem;
      }
    }
    </style>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <!-- ...existing code... -->
    
    <!-- Hero Banner Section -->
    <section class="hero-banner position-relative d-flex flex-column align-items-center justify-content-center text-center" style="background: url('assets/img/sectiob_bg.jpg') center center/cover no-repeat; min-height: 560px; padding: 90px 0 70px 0;">
        <div class="container position-relative z-2">
            <!-- Logo removed from banner section as requested -->
            <h1 class="display-1 fw-bold text-white mb-4" style="letter-spacing:3px; font-size:3.2rem;"><span style="color:#fff;">PITRUKRUPA</span> <span style="color:#f89b3c;">CONSTRUCTION</span></h1>
            <div class="lead text-white mb-3" style="font-size:1.6rem; font-weight:500;">Building Dreams with Excellence &bull; Crafting Quality Since 2015</div>
            <div class="lead text-white mb-5" style="font-size:1.2rem; font-weight:400;">Professional Construction Services with 9+ Years of Experience</div>
            <div class="row justify-content-center g-3 g-md-4">
                <div class="col-6 col-md-6 col-lg-3">
                    <div class="p-3 p-lg-4 bg-dark bg-opacity-75 rounded-4 text-white h-100 border border-secondary shadow-lg">
                        <div class="mb-2" style="font-size:2.5rem;color:#f89b3c;"><i class="fas fa-award"></i></div>
                        <div class="fw-bold fs-5">Trusted</div>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <div class="p-3 p-lg-4 bg-dark bg-opacity-75 rounded-4 text-white h-100 border border-secondary shadow-lg">
                        <div class="mb-2" style="font-size:2.5rem;color:#f89b3c;"><i class="fas fa-clock"></i></div>
                        <div class="fw-bold fs-5">9+ Years Exp.</div>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <div class="p-3 p-lg-4 bg-dark bg-opacity-75 rounded-4 text-white h-100 border border-secondary shadow-lg">
                        <div class="mb-2" style="font-size:2.5rem;color:#f89b3c;"><i class="fas fa-star"></i></div>
                        <div class="fw-bold fs-5">Quality</div>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-lg-3">
                    <div class="p-3 p-lg-4 bg-dark bg-opacity-75 rounded-4 text-white h-100 border border-secondary shadow-lg">
                        <div class="mb-2" style="font-size:2.5rem;color:#f89b3c;"><i class="fas fa-tools"></i></div>
                        <div class="fw-bold fs-5">Professional</div>
                    </div>
                </div>
    </div>
        </div>
        <div class="hero-banner-overlay position-absolute top-0 start-0 w-100 h-100" style="background:rgba(44,62,80,0.85);"></div>
    </section>

    <!-- Categories Section (Service Cards) -->
    <section id="categories" class="py-5 bg-light">
    <div class="container my-5">
        <?php
        // Build a map of icons for each section name
        $icon_map = [
            'Construction' => 'fa-building',
            'Renovation' => 'fa-home',
            'Plumbing' => 'fa-wrench',
            'Electrical Work' => 'fa-bolt',
            'Flooring' => 'fa-layer-group',
            'Color' => 'fa-palette',
            'Furniture' => 'fa-chair',
        ];
        ?>
        <?php if (!empty($sections)): ?>
            <?php foreach ($sections as $i => $section): ?>
                <?php
                    // Get all media for this section
                    $media_sql = "SELECT * FROM media WHERE section_id = " . intval($section['id']) . " ORDER BY created_at ASC";
                    $media_result = $conn->query($media_sql);
                    $media_items = [];
                    $featured_video = null;
                    $first_image = null;
                    $media_count = 0;
                    if ($media_result && $media_result->num_rows > 0) {
                        foreach ($media_result as $row) {
                            $media_items[] = $row;
                            if ($row['type'] === 'video' && !empty($row['featured'])) {
                                $featured_video = $row;
                            }
                            if (!$first_image && $row['type'] === 'image') {
                                $first_image = $row;
                            }
                        }
                        $media_count = count($media_items);
                    }
                    $icon = $icon_map[$section['name']] ?? 'fa-tools';
                    $is_even = ($i % 2 == 1);
                ?>
            <section id="section-<?php echo strtolower(str_replace(' ', '-', $section['name'])); ?>" class="service-section mb-5">
                <div class="row align-items-center">
                    <div class="col-lg-6 <?php if ($is_even) echo 'order-lg-2'; ?>">
                        <div class="service-content p-4">
                            <h2 class="section-title mb-3">
                                <i class="fas <?php echo $icon; ?> text-primary me-2"></i>
                                <?php echo htmlspecialchars($section['name']); ?>
                            </h2>
                            <p class="text-muted mb-4"><?php echo $section['description'] ? htmlspecialchars($section['description']) : ('Professional ' . strtolower($section['name']) . ' services tailored to your needs.'); ?></p>

                            <!-- Service Features -->
                            <div class="service-features">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="feature-item mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <small>Professional Quality</small>
                                        </div>
                                        <div class="feature-item mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <small>Experienced Professionals</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="feature-item mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <small>Timely Completion</small>
                                        </div>
                                        <div class="feature-item mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <small>Warranty Included</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- View Gallery Button (enabled, opens modal) -->
                            <div class="mt-4">
                                <button type="button" class="btn btn-outline-primary btn-lg watch-more-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#galleryModal"
                                    data-section-name="<?php echo htmlspecialchars($section['name']); ?>"
                                    data-media='<?php echo json_encode($media_items); ?>'>
                                    <i class="fas fa-images me-2"></i>
                                    View Gallery
                                    <?php if ($media_count): ?>
                                    <span class="badge bg-primary ms-2">
                                        <?php echo $media_count; ?>
                                    </span>
                                    <?php endif; ?>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 <?php if ($is_even) echo 'order-lg-1'; ?>">
                        <div class="media-gallery p-3">
                            <?php if ($featured_video): ?>
                                <!-- Show only Master Video with continuous autoplay -->
                                <div class="master-video-container mb-3">
                                    <div class="main-gallery-item position-relative">
                                        <video class="master-video img-fluid rounded shadow" 
                                               autoplay 
                                               muted 
                                               loop 
                                               playsinline
                                               preload="auto"
                                               onmouseover="this.style.cursor='default'"
                                               oncontextmenu="return false"
                                               style="width: 100%; height: auto; max-height: 300px; object-fit: cover; pointer-events: none;">
                                            <source src="uploads/<?php echo htmlspecialchars($featured_video['filename']); ?>" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                        <div class="master-video-badge position-absolute top-0 start-0 m-2">
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-star me-1"></i>Featured Video
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php elseif ($first_image): ?>
                                <!-- Show first image only if no master video -->
                                <div class="featured-image mb-3">
                                    <div class="main-gallery-item position-relative">
                                        <img src="uploads/<?php echo htmlspecialchars($first_image['filename']); ?>" 
                                             alt="<?php echo htmlspecialchars($section['name']); ?> - <?php echo htmlspecialchars($first_image['filename']); ?>" 
                                             class="img-fluid rounded shadow"
                                             style="width: 100%; height: auto; max-height: 300px; object-fit: cover;">
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Placeholder when no media -->
                                <div class="placeholder-media text-center p-5 bg-light rounded">
                                    <i class="fas fa-image fs-1 text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Media content coming soon</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

            <?php if ($i !== count($sections) - 1): ?>
            <hr class="section-divider">
            <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-tools fs-1 text-muted mb-3"></i>
                <h3 class="text-muted">Services Coming Soon</h3>
                <p class="text-muted">We're currently updating our service offerings. Please check back soon!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Gallery Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark text-white" style="border-radius:0;">
          <div class="modal-header align-items-center border-0 bg-dark text-white" style="padding-bottom:0; position:relative; min-height:56px;">
            <div class="d-flex align-items-center w-100">
              <h5 class="modal-title me-3 text-white" id="galleryModalLabel">Gallery</h5>
              <span id="galleryCounter" class="badge bg-secondary fs-6"></span>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="position:absolute;top:16px;right:16px;z-index:20;"></button>
          </div>
          <div class="modal-body position-relative p-0 bg-black" style="min-height:70vh;">
            <button id="galleryPrev" class="btn btn-dark position-absolute top-50 start-0 translate-middle-y z-2" style="left:10px;opacity:0.7;" aria-label="Previous"><i class="fas fa-chevron-left fa-2x"></i></button>
            <button id="galleryNext" class="btn btn-dark position-absolute top-50 end-0 translate-middle-y z-2" style="right:10px;opacity:0.7;" aria-label="Next"><i class="fas fa-chevron-right fa-2x"></i></button>
            <div id="galleryModalContent" class="d-flex flex-column align-items-center justify-content-center w-100 h-100" style="min-height:60vh;"></div>
          </div>
        </div>
      </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/9737858478" target="_blank" class="whatsapp-float" style="position:fixed;bottom:24px;right:24px;z-index:9999;background:#25d366;color:#fff;border-radius:50%;width:60px;height:60px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 16px rgba(0,0,0,0.18);text-decoration:none;">
        <i class="fab fa-whatsapp" style="font-size:2.2rem;"></i>
    </a>
    <style>
    .whatsapp-float:hover { background:#128c7e; color:#fff; }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <!-- Responsive Navigation JS -->
    <script>
    // Professional Responsive navigation toggle with accessibility and animation
    document.addEventListener('DOMContentLoaded', function() {
      const navToggle = document.querySelector('.nav-toggle');
      const navMenu = document.querySelector('.nav-menu');
      navToggle.addEventListener('click', function() {
        navMenu.classList.toggle('open');
        navToggle.setAttribute('aria-expanded', navMenu.classList.contains('open'));
      });
      // Keyboard accessibility for hamburger
      navToggle.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          navMenu.classList.toggle('open');
          navToggle.setAttribute('aria-expanded', navMenu.classList.contains('open'));
        }
      });
      // Close menu when clicking outside (mobile)
      document.addEventListener('click', function(e) {
        if (!navMenu.contains(e.target) && !navToggle.contains(e.target)) {
          navMenu.classList.remove('open');
          navToggle.setAttribute('aria-expanded', 'false');
        }
      });
    });
    </script>
    <!-- ...existing gallery modal JS code... -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
      var galleryModal = document.getElementById('galleryModal');
      var galleryModalLabel = document.getElementById('galleryModalLabel');
      var galleryModalContent = document.getElementById('galleryModalContent');
      var galleryCounter = document.getElementById('galleryCounter');
      var galleryPrev = document.getElementById('galleryPrev');
      var galleryNext = document.getElementById('galleryNext');
      var currentMedia = [];
      var currentIndex = 0;
      var currentSection = '';

      function renderGalleryItem(idx) {
        galleryModalContent.innerHTML = '';
        if (!currentMedia.length) {
          galleryModalContent.innerHTML = '<div class="text-center text-muted py-5">No media available for this section.</div>';
          galleryCounter.textContent = '';
          return;
        }
        var item = currentMedia[idx];
        var wrapper = document.createElement('div');
        wrapper.className = 'gallery-item-wrapper w-100 h-100 d-flex flex-column align-items-center justify-content-center';
        // Card container for better formatting
        var card = document.createElement('div');
        card.className = 'gallery-card bg-gradient shadow-lg rounded-4 p-4 d-flex flex-column align-items-center justify-content-center';
        card.style.maxWidth = '600px';
        card.style.width = '100%';
        card.style.background = 'linear-gradient(135deg, #223a5c 60%, #2c5283 100%)';
        card.style.boxShadow = '0 8px 32px rgba(44,62,80,0.18)';
        // Featured badge
        if (item.type === 'video' && item.featured && (item.featured === 1 || item.featured === '1' || item.featured === true || item.featured === 'true')) {
          var badge = document.createElement('span');
          badge.className = 'badge bg-warning text-dark mb-2 align-self-center px-3 py-2 fs-6';
          badge.innerHTML = '<i class="fas fa-star me-1"></i> Featured Video';
          card.appendChild(badge);
        }
        // Media
        if (item.type === 'image') {
          var img = document.createElement('img');
          img.src = 'uploads/' + item.filename;
          img.className = 'gallery-img img-fluid rounded-3 shadow mb-3 border border-2 border-light';
          img.style.maxHeight = '50vh';
          img.style.objectFit = 'cover';
          img.style.background = '#222';
          card.appendChild(img);
        } else if (item.type === 'video') {
          var vid = document.createElement('video');
          vid.src = 'uploads/' + item.filename;
          vid.className = 'gallery-video img-fluid rounded-3 shadow mb-3 border border-2 border-light';
          vid.style.maxHeight = '50vh';
          vid.style.objectFit = 'cover';
          vid.style.background = '#000';
          vid.controls = true;
          vid.playsInline = true;
          card.appendChild(vid);
        }
        // Title and info
        var info = document.createElement('div');
        info.className = 'mt-2 w-100 text-center';
        info.innerHTML = '<span class="fw-bold text-break d-block mb-2" style="font-size:1.25rem;color:#f89b3c;">' + (item.title ? item.title : '') + '</span>' +
          (item.type === 'video' && item.featured && (item.featured === 1 || item.featured === '1' || item.featured === true || item.featured === 'true') ? '<span class="badge bg-warning text-dark ms-2"><i class="fas fa-star me-1"></i> Featured</span>' : '') +
          '<span class="badge bg-info ms-2">' + item.type.toUpperCase() + '</span>';
        card.appendChild(info);
        wrapper.appendChild(card);
        galleryModalContent.appendChild(wrapper);
        // Counter
        galleryCounter.textContent = (idx + 1) + '/' + currentMedia.length;
      }

      function showGallery(idx) {
        if (!currentMedia.length) return;
        if (idx < 0) idx = currentMedia.length - 1;
        if (idx >= currentMedia.length) idx = 0;
        currentIndex = idx;
        renderGalleryItem(currentIndex);
      }

      if (galleryPrev && galleryNext) {
        galleryPrev.addEventListener('click', function(e) {
          e.preventDefault();
          showGallery(currentIndex - 1);
        });
        galleryNext.addEventListener('click', function(e) {
          e.preventDefault();
          showGallery(currentIndex + 1);
        });
      }

      document.querySelectorAll('.watch-more-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
          currentSection = this.getAttribute('data-section-name');
          currentMedia = JSON.parse(this.getAttribute('data-media'));
          currentIndex = 0;
          galleryModalLabel.textContent = currentSection + ' - Complete Gallery';
          showGallery(currentIndex);
        });
      });

      // Reset modal on close
      galleryModal.addEventListener('hidden.bs.modal', function() {
        galleryModalContent.innerHTML = '';
        galleryCounter.textContent = '';
        currentMedia = [];
        currentIndex = 0;
      });
    });
    </script>
    <!-- Smooth scroll to footer when clicking Contact -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
      var contactLinks = document.querySelectorAll('a[href="#contact"]');
      contactLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
          e.preventDefault();
          var footer = document.querySelector('footer, .footer');
          if (footer) {
            footer.scrollIntoView({ behavior: 'smooth', block: 'start' });
          }
        });
      });
    });
    </script>
</body>
</html>
