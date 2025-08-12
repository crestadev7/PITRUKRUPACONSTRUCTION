<!-- User Header (matches provided screenshot) -->

<style>
body {
  margin: 0 !important;
  padding: 0 !important;
  background: #223a5c;
}
.site-header {
  background: #223a5c;
  box-shadow: 0 2px 12px rgba(44,62,80,0.08);
  padding: 0;
  position: relative;
  z-index: 100;
}
.site-header .container-fluid {
  max-width: 100vw;
}
.site-header .site-header-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  min-height: 64px;
  padding: 0 1.5rem;
}
.site-header-logo {
  display: flex;
  align-items: center;
  gap: 1rem;
}
.site-header-logo img {
  height: 40px;
  width: auto;
  display: block;
  border: none;
  box-shadow: none;
  background: none;
  padding: 0;
}
.site-header-title {
  font-size: 2rem;
  font-weight: bold;
  color: #fff;
  letter-spacing: 1px;
  text-decoration: none;
}
.site-header-title .orange {
  color: #f89b3c;
}
.site-header-nav {
  display: flex;
  gap: 2rem;
  align-items: center;
}
.site-header-nav a {
  color: #fff;
  font-weight: bold;
  text-decoration: none;
  font-size: 1.1rem;
  transition: color 0.2s;
}
.site-header-nav a:hover {
  color: #f89b3c;
}
.site-header-toggle {
  display: none;
  background: none;
  border: none;
  color: #fff;
  font-size: 2rem;
  cursor: pointer;
}
@media (max-width: 991px) {
  .site-header {
    margin-top: 0 !important;
    padding-top: 0 !important;
  }
  .site-header-nav {
    display: none;
  }
  .site-header-toggle {
    display: block;
  }
  .site-header-row {
    min-height: 56px;
    padding: 0 1rem;
  }
}
.site-header-nav-mobile {
  display: none;
  flex-direction: column;
  background: #223a5c;
  box-shadow: 0 8px 32px rgba(44,62,80,0.10);
  position: absolute;
  top: 56px;
  right: 0;
  left: 0;
  z-index: 999;
}
.site-header-nav-mobile a {
  color: #fff;
  font-weight: bold;
  text-decoration: none;
  font-size: 1.1rem;
  padding: 1rem 2rem;
  border-bottom: 1px solid #2c5283;
}
.site-header-nav-mobile a:last-child {
  border-bottom: none;
}
@media (max-width: 480px) {
  .site-header {
    margin-top: 0 !important;
    padding-top: 0 !important;
  }
  .site-header-title {
    font-size: 1.1rem;
  }
  .site-header-logo img {
    height: 28px;
  }
  .site-header-row {
    min-height: 48px;
    padding: 0 0.5rem;
  }
  .site-header-nav-mobile a {
    font-size: 0.95rem;
    padding: 0.6rem 1rem;
  }
}
</style>
<header class="site-header">
  <div class="container-fluid px-0">
    <div class="site-header-row">
      <div class="site-header-logo">
        <a href="index.php"><img src="assets/img/logo-main.webp" alt="Logo"></a>
        <a href="index.php" class="site-header-title">PITRUKRUPA <span class="orange">CONSTRUCTION</span></a>
      </div>
      <button class="site-header-toggle" aria-label="Toggle menu"><i class="fas fa-bars"></i></button>
      <nav class="site-header-nav">
        <a href="index.php">Home</a>
        <a href="#categories">Services</a>
        <a href="#contact">Contact</a>
      </nav>
    </div>
    <nav class="site-header-nav-mobile">
      <a href="index.php">Home</a>
      <a href="#categories">Services</a>
      <a href="#contact">Contact</a>
    </nav>
  </div>
</header>
<script>
// Hamburger menu toggle for mobile
document.addEventListener('DOMContentLoaded', function() {
  var toggle = document.querySelector('.site-header-toggle');
  var mobileNav = document.querySelector('.site-header-nav-mobile');
  if (toggle && mobileNav) {
    toggle.addEventListener('click', function() {
      if (mobileNav.style.display === 'flex') {
        mobileNav.style.display = 'none';
      } else {
        mobileNav.style.display = 'flex';
      }
    });
    document.addEventListener('click', function(e) {
      if (!mobileNav.contains(e.target) && !toggle.contains(e.target)) {
        mobileNav.style.display = 'none';
      }
    });
  }
});
</script>
<script>

// Dropdown menu logic (click only, no hover)
document.addEventListener('DOMContentLoaded', function() {
  var dropdown = document.querySelector('.user-header-nav-dropdown');
  if (dropdown) {
    var link = dropdown.querySelector('a');
    var menu = dropdown.querySelector('.user-header-dropdown-menu');
    var isOpen = false;
    link.addEventListener('click', function(e) {
      e.preventDefault();
      isOpen = !isOpen;
      menu.style.display = isOpen ? 'block' : 'none';
    });
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
      if (!dropdown.contains(e.target)) {
        menu.style.display = 'none';
        isOpen = false;
      }
    });
  }

  // Scroll to service section on homepage
  window.scrollToServiceSection = function(sectionId) {
    if (window.location.pathname.endsWith('index.php') || window.location.pathname === '/' || window.location.pathname === '/index.php') {
      var el = document.getElementById(sectionId);
      if (el) {
        el.scrollIntoView({behavior: 'smooth', block: 'start'});
      }
    } else {
      window.location.href = 'index.php#' + sectionId;
    }
  }
});
</script>
