<?php
$footerLogoPath = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../assets/img/footer.webp' : 'assets/img/footer.webp';
?>
<footer class="footer bg-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="d-flex align-items-center mb-3">
                    <img src="<?php echo $footerLogoPath; ?>" alt="Footer Logo" style="width:48px;height:48px;border-radius:12px;background:#232b36;padding:6px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                    <span class="fs-4 fw-bold ms-3">PITRUKRUPA <span style="color:#f89b3c;">CONSTRUCTION</span></span>
                </div>
                <div class="mb-2" style="color:#fff;font-weight:500;">PITRUKRUPA <span style="color:#f89b3c;">CONSTRUCTION</span> - <span class="text-white-50">Professional construction services with quality craftsmanship and reliable results.</span></div>
                <div class="d-flex gap-3 mt-4 mb-3">
                    <a href="https://www.instagram.com/pitru_const._?igsh=MTNpNHFibmNxZXoxNw==" target="_blank" class="footer-social d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;background:#232b36;border-radius:50%;color:#fff;font-size:1.5rem;"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/9737858478" target="_blank" class="footer-social d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;background:#232b36;border-radius:50%;color:#fff;font-size:1.5rem;"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="fw-bold mb-3">Services</h6>
                <ul class="list-unstyled">
                  <?php if (!empty($sections)): ?>
                    <?php foreach ($sections as $section): ?>
                      <li class="mb-2"><a href="index.php#section-<?php echo htmlspecialchars($section['slug']); ?>" onclick="scrollToServiceSection('<?php echo htmlspecialchars($section['slug']); ?>');return false;" class="text-white-50"><?php echo htmlspecialchars($section['name']); ?></a></li>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </ul>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="fw-bold mb-3">Quick Links</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-white-50">Home</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50">Contact</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50">Privacy Policy</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50">Terms of Service</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="fw-bold mb-3">Contact Info</h6>
                <div class="mb-2"><i class="fas fa-phone me-2" style="color:#f89b3c;"></i>+91-9023908440</div>
                <div class="mb-2 d-flex align-items-center"><i class="fas fa-envelope me-2" style="color:#f89b3c;"></i><span>pitrukrupaconstruction777@gmail.com</span></div>
            </div>
        </div>
        <hr style="border-color:#2c3e50;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-2">
            <div class="mb-2 mb-md-0" style="font-size:1rem;">
                &copy; <?php echo date('Y'); ?> <span style="color:#fff;">PITRUKRUPA <span style="color:#f89b3c;">CONSTRUCTION</span></span>. All rights reserved.
            </div>
            <div style="font-size:1rem;">
                Developed by <a href="https://crestadev.netlify.app/" style="color:#f89b3c;text-decoration:underline;">CRESTADEV</a>
            </div>
        </div>
    </div>
</footer>
