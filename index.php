<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aviary Ink | Custom Art, Murals & Graphic Design in NY</title>
  <meta name="description" content="Aviary Ink offers bespoke artistic services including custom murals, fine art, digital illustrations, and expert graphic design in New York, NY.">
  <meta name="author" content="Aviary Ink">
  <link rel="icon" href="favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: rgb(28, 163, 226);
      --primary-light-color: rgb(118, 200, 238);
      --primary-dark-color: rgb(19, 114, 158);
      --warm-accent-color: hsla(35, 40%, 90%, 1);
      --background-light-color: rgb(250, 249, 246);
      --text-dark-color: rgb(40, 40, 40);
      --text-light-color: rgb(255, 255, 255);
      --gradient-overlay: rgba(10, 20, 30, 0.7);
      --border-radius: 12px;
      --shadow-medium: 0 4px 12px rgba(0,0,0,0.15);
      --heading-font: 'Playfair Display', serif;
      --body-font: 'Manrope', system-ui, sans-serif;
      --heading-weight: 700;
      --body-weight: 300;
    }

    body {
      font-family: var(--body-font);
      font-weight: var(--body-weight);
      color: var(--text-dark-color);
      background-color: var(--background-light-color);
      overflow-x: hidden;
    }

    h1, h2, h3, h4, h5, h6 {
      font-family: var(--heading-font);
      font-weight: var(--heading-weight);
      color: var(--text-dark-color);
    }

    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
      border-radius: var(--border-radius);
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      background-color: var(--primary-dark-color);
      border-color: var(--primary-dark-color);
      transform: scale(1.03);
    }

    .btn-accent {
      background-color: var(--warm-accent-color);
      color: var(--text-dark-color);
      border: 1px solid var(--warm-accent-color);
      border-radius: var(--border-radius);
      transition: all 0.3s ease;
    }
    .btn-accent:hover {
      background-color: var(--primary-light-color);
      border-color: var(--primary-light-color);
      color: var(--text-light-color);
      transform: scale(1.03);
    }

    .navbar {
      background-color: transparent;
      transition: background-color 0.4s ease-in-out;
    }
    .navbar.scrolled {
      background-color: rgba(255, 255, 255, 0.95);
      box-shadow: var(--shadow-medium);
    }
    .navbar-brand, .nav-link {
      color: var(--text-light-color) !important;
      font-weight: var(--heading-weight);
      transition: color 0.3s ease;
    }
    .navbar.scrolled .navbar-brand, .navbar.scrolled .nav-link {
      color: var(--text-dark-color) !important;
    }
    .navbar .nav-link:hover {
      color: var(--primary-color) !important;
    }

    .hero-section {
      position: relative;
      background-size: cover;
      background-position: center;
      color: var(--text-light-color);
      text-align: center;
      padding: 10rem 0; /* spacious */
      min-height: 80vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .hero-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--gradient-overlay);
    }
    .hero-content {
      position: relative;
      z-index: 10;
      max-width: 900px;
      margin: 0 auto;
      padding: 0 15px;
    }
    .hero-content h1 {
      font-size: clamp(2.5rem, 5vw, 4.5rem);
      margin-bottom: 1rem;
      color: var(--text-light-color);
    }
    .hero-content p {
      font-size: clamp(1rem, 2vw, 1.25rem);
      margin-bottom: 2rem;
      color: var(--warm-accent-color);
      font-weight: var(--body-weight);
    }

    .section-spacing {
      padding: 6rem 0; /* spacious */
    }

    .img-fluid-rounded {
      border-radius: var(--border-radius);
      box-shadow: var(--shadow-medium);
      transition: transform 0.3s ease;
    }
    .img-fluid-rounded:hover {
      transform: scale(1.02);
    }

    .card {
      border-radius: var(--border-radius);
      border: none;
      box-shadow: var(--shadow-medium);
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: scale(1.02);
    }
    .card-img-top {
      border-top-left-radius: var(--border-radius);
      border-top-right-radius: var(--border-radius);
    }
    .icon-container {
      width: 64px;
      height: 64px;
      background-color: var(--primary-light-color);
      border-radius: var(--border-radius);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
    }
    .icon-container svg {
      fill: var(--text-light-color);
      width: 32px;
      height: 32px;
    }

    .gallery-item {
      overflow: hidden;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow-medium);
    }
    .gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }
    .gallery-item:hover img {
      transform: scale(1.05);
    }

    .testimonial-card {
      background-color: var(--text-light-color);
      border-radius: var(--border-radius);
      padding: 2rem;
      box-shadow: var(--shadow-medium);
      margin-bottom: 1.5rem;
      transition: transform 0.3s ease;
    }
    .testimonial-card:hover {
      transform: scale(1.02);
    }
    .testimonial-card .avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 1rem;
    }
    .testimonial-card.large {
      grid-column: span 2;
    }
    @media (max-width: 767.98px) {
      .testimonial-card.large {
        grid-column: span 1;
      }
    }

    /* Contact Form Styling */
    .form-control {
      border-radius: var(--border-radius);
      border: 1px solid rgba(0, 0, 0, 0.1);
      padding: 0.75rem 1rem;
    }
    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.25rem rgba(var(--primary-color), 0.25);
    }
    textarea.form-control {
      min-height: 120px;
      resize: vertical;
    }

    footer {
      background-color: var(--text-dark-color);
      color: var(--text-light-color);
      padding: 3rem 0;
    }
    footer a {
      color: var(--primary-light-color);
      text-decoration: none;
      transition: color 0.3s ease;
    }
    footer a:hover {
      color: var(--warm-accent-color);
    }

    /* Cookie Consent Banner */
    #cookieConsentBanner {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: var(--text-dark-color);
        color: var(--text-light-color);
        padding: 1rem 0;
        text-align: center;
        z-index: 1000;
        display: none; /* Hidden by default */
        box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
    }
    #cookieConsentBanner p {
        margin-bottom: 0.5rem;
    }
    #cookieConsentBanner button {
        background-color: var(--primary-color);
        color: var(--text-light-color);
        border: none;
        padding: 0.5rem 1.5rem;
        border-radius: var(--border-radius);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    #cookieConsentBanner button:hover {
        background-color: var(--primary-dark-color);
        transform: scale(1.05);
    }
  </style>
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg fixed-top py-3">
      <div class="container">
        <a class="navbar-brand fs-4" href="#">Aviary Ink</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="#home">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#studio">Studio</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#services">Services</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#clients">Clients</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#contact">Contact</a>
            </li>
            <li class="nav-item ms-lg-3">
              <a class="btn btn-accent px-4 py-2" href="#contact">Commission Art</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
<main>
    <section id="home" class="hero-section" style="background-image: url('images/hero-art-studio-background.jpeg');">
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <h1 class="display-3">Bringing Spaces to Life with Custom Art</h1>
        <p class="lead">Welcome to Aviary Ink, a Brooklyn-based creative studio specializing in stunning murals, digital illustrations, and bespoke graphic design.</p>
        <a href="#gallery" class="btn btn-accent btn-lg mt-3">Explore Our Work</a>
      </div>
    </section>

    <section id="studio" class="section-spacing text-center bg-white">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <span class="badge bg-primary-light text-dark mb-3 px-3 py-2 rounded-pill">About The Studio</span>
            <h2 class="display-5 mb-4">Artistic Vision Woven Into Every Detail</h2>
            <p class="lead text-muted mb-5">At Aviary Ink, we believe that art is not just a decoration; it's an experience. Located at the heart of the creative community on Humboldt Street, NY, our talented artists blend classical fine art techniques with modern digital tools to deliver bespoke creations. Whether you're a local business looking for a bold mural or an individual seeking a unique custom portrait, our organic, flowing style brings pure imagination into reality.</p>
            <img src="images/about-artist-workspace.jpeg" class="img-fluid-rounded mt-4" alt="Aviary Ink studio interior with natural light and canvases" width="896" height="640">
          </div>
        </div>
      </div>
    </section>

    <section id="services" class="section-spacing">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="display-5">Our Artistic Services</h2>
          <p class="lead text-muted">Comprehensive creative solutions from canvas to commercial facades.</p>
        </div>
        <div class="row g-4 justify-content-center">
          <div class="col-md-6 col-lg-3">
            <div class="card p-3 h-100 text-center">
              <div class="icon-container mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-droplet"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.32 0z"/></svg>
              </div>
              <img src="images/service-custom-murals.jpeg" class="card-img-top mb-3" alt="Large scale outdoor mural painting process" width="512" height="384">
              <div class="card-body p-0">
                <h3 class="h5 card-title">Custom Murals</h3>
                <p class="card-text text-muted">Transform interior and exterior walls into breathtaking landmarks with hand-painted, site-specific murals.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card p-3 h-100 text-center">
              <div class="icon-container mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
              </div>
              <img src="images/service-digital-illustration.jpeg" class="card-img-top mb-3" alt="Digital painting on a tablet display" width="512" height="384">
              <div class="card-body p-0">
                <h3 class="h5 card-title">Digital Illustrations</h3>
                <p class="card-text text-muted">High-resolution, dynamic digital art perfect for editorial usage, branding, or personal prints.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card p-3 h-100 text-center">
              <div class="icon-container mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-layout"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
              </div>
              <img src="images/service-graphic-design.jpeg" class="card-img-top mb-3" alt="Graphic design brand identity mockups" width="512" height="384">
              <div class="card-body p-0">
                <h3 class="h5 card-title">Graphic Design</h3>
                <p class="card-text text-muted">Visually stunning brand identity, logo design, and marketing collateral blending art with commercial appeal.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card p-3 h-100 text-center">
              <div class="icon-container mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-image"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
              </div>
              <img src="images/service-fine-art.jpeg" class="card-img-top mb-3" alt="Gallery wall displaying framed fine art prints" width="512" height="384">
              <div class="card-body p-0">
                <h3 class="h5 card-title">Fine Art Sales</h3>
                <p class="card-text text-muted">Browse and purchase original canvas paintings and limited-edition fine art prints from our resident artists.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="gallery" class="section-spacing bg-white">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="display-5">Featured Commissions</h2>
          <p class="lead text-muted">A curated selection of our finest installations and canvas pieces.</p>
        </div>
        <div class="row g-4 masonry-grid">
          <div class="col-md-6 col-lg-4">
            <div class="gallery-item">
              <img src="images/portfolio-botanical-mural.jpeg" alt="Large botanical mural in a cafe" class="img-fluid" width="640" height="896">
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="gallery-item">
              <img src="images/portfolio-abstract-canvas.jpeg" alt="Colorful abstract oil painting on canvas" class="img-fluid" width="640" height="640">
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="gallery-item">
              <img src="images/portfolio-brand-illustration.jpeg" alt="Digital illustration for a boutique brand" class="img-fluid" width="640" height="640">
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="clients" class="section-spacing">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="display-5">Collector & Client Testimonials</h2>
          <p class="lead text-muted">What people say about their Aviary Ink experience.</p>
        </div>
        <div class="row justify-content-center">
          <div class="col-md-8 col-lg-6 mb-4">
            <div class="testimonial-card large">
              <div class="d-flex align-items-center mb-3">
                <img src="images/testimonial-sarah.jpeg" alt="Portrait of Sarah Jenkins" class="avatar me-3" width="128" height="128">
                <div>
                  <h4 class="h6 mb-0">Sarah Jenkins</h4>
                  <p class="text-muted mb-0">Creative Director</p>
                </div>
              </div>
              <p class="mb-0 fs-5 lh-base">"Aviary Ink absolutely transformed our office space. The custom mural they designed perfectly captures our company's spirit while bringing a warm, organic flow to the environment. The team was professional, accommodating, and insanely talented. It’s the first thing every visitor compliments."</p>
            </div>
          </div>
        </div>
        <div class="row justify-content-center">
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="testimonial-card">
              <div class="d-flex align-items-center mb-3">
                <img src="images/testimonial-marcus.jpeg" alt="Portrait of Marcus Torres" class="avatar me-3" width="128" height="128">
                <div>
                  <h4 class="h6 mb-0">Marcus Torres</h4>
                  <p class="text-muted mb-0">Art Collector</p>
                </div>
              </div>
              <p class="mb-0">"The fine art canvas I purchased breathes life into my living room. Truly captivating work."</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="testimonial-card">
              <div class="d-flex align-items-center mb-3">
                <img src="images/testimonial-elena.jpeg" alt="Portrait of Elena Rostova" class="avatar me-3" width="128" height="128">
                <div>
                  <h4 class="h6 mb-0">Elena Rostova</h4>
                  <p class="text-muted mb-0">Brand Manager</p>
                </div>
              </div>
              <p class="mb-0">"Their digital illustrations gave our packaging the exact vibrant, nature-inspired pop we needed."</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="testimonial-card">
              <div class="d-flex align-items-center mb-3">
                <img src="images/testimonial-sophia.jpeg" alt="Portrait of Sophia Chen" class="avatar me-3" width="128" height="128">
                <div>
                  <h4 class="h6 mb-0">Sophia Chen</h4>
                  <p class="text-muted mb-0">Restaurant Owner</p>
                </div>
              </div>
              <p class="mb-0">"Our cafe's new mural is a masterpiece. It draws so much attention and creates a unique atmosphere for our guests. Exceptional talent!"</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="testimonial-card">
              <div class="d-flex align-items-center mb-3">
                <img src="images/testimonial-david.jpeg" alt="Portrait of David Miller" class="avatar me-3" width="128" height="128">
                <div>
                  <h4 class="h6 mb-0">David Miller</h4>
                  <p class="text-muted mb-0">Homeschool Educator</p>
                </div>
              </div>
              <p class="mb-0">"The custom educational illustrations have been a huge hit with my students. Engaging and beautifully made."</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="testimonial-card">
              <div class="d-flex align-items-center mb-3">
                <img src="images/testimonial-priya.jpeg" alt="Portrait of Priya Sharma" class="avatar me-3" width="128" height="128">
                <div>
                  <h4 class="h6 mb-0">Priya Sharma</h4>
                  <p class="text-muted mb-0">Small Business Owner</p>
                </div>
              </div>
              <p class="mb-0">"Aviary Ink crafted a logo and brand kit that truly represents my vision. Highly communicative and incredibly skilled."</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="contact" class="section-spacing bg-white">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8 text-center mb-5">
            <h2 class="display-5">Start Your Project</h2>
            <p class="lead text-muted">Ready to commission a piece or discuss a graphic design project? Reach out to Aviary Ink today.</p>
          </div>
        </div>
        <div class="row justify-content-center">
          <div class="col-lg-6">
            <form action="#" method="POST" class="needs-validation" novalidate>
              <div class="mb-3">
                <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required>
                <div class="invalid-feedback">Please enter your name.</div>
              </div>
              <div class="mb-3">
                <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" required>
                <div class="invalid-feedback">Please enter a valid email address.</div>
              </div>
              <div class="mb-3">
                <select class="form-select" id="service" name="service">
                  <option selected disabled>Select a Service...</option>
                  <option value="Custom Artwork">Custom Artwork</option>
                  <option value="Mural Inquiry">Mural Inquiry</option>
                  <option value="Graphic Design">Graphic Design</option>
                  <option value="Fine Art Sales">Fine Art Sales</option>
                  <option value="Other">Other</option>
                </select>
              </div>
              <div class="mb-4">
                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Tell us about your artistic vision..." required></textarea>
                <div class="invalid-feedback">Please describe your project.</div>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-accent btn-lg">Send Inquiry</button>
              </div>
            </form>
            <div class="text-center mt-5">
              <h3 class="h5">Connect With Us:</h3>
              <p class="mb-1"><strong>Address:</strong> 725 Humboldt Street, New York, New York, 11222, USA</p>
              <p class="mb-1"><strong>Phone:</strong> <a href="tel:+14328708105" class="text-decoration-none">+14328708105</a></p>
              <p class="mb-0"><strong>Email:</strong> <a href="mailto:info@<?php echo $_SERVER['HTTP_HOST']; ?>" class="text-decoration-none">info@<?php echo $_SERVER['HTTP_HOST']; ?></a></p>
              <div class="mt-4">
                <iframe
                  title="Google Maps location of Aviary Ink studio"
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d151187.30099497184!2d-74.0084326574972!3d40.71277626135893!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c2598a4421b589%3A0x6b8bc82794df624c!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sus!4v1701900000000!5m2!1sen!2sus"
                  width="100%" height="300" style="border:0; border-radius:var(--border-radius);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<footer>
    <div class="container text-center">
      <p class="mb-2">&copy; 2024 Aviary Ink. All rights reserved.</p>
      <p class="mb-3">Crafting visual stories in the heart of New York.</p>
      <div class="mb-0">
        <a href="./privacy.html" class="mx-2">Privacy Policy</a>
        <a href="./tos.html" class="mx-2">Terms of Service</a>
      </div>
    </div>
  </footer>

  <div id="cookieConsentBanner" class="py-3">
    <div class="container d-flex flex-column flex-md-row justify-content-center align-items-center">
        <p class="mb-2 mb-md-0 me-md-3">We use cookies to ensure you get the best experience on our website. By continuing to use this site, you agree to our use of cookies.</p>
        <button id="acceptCookies">Accept</button>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Form validation
    (function () {
      'use strict'
      var forms = document.querySelectorAll('.needs-validation')
      Array.prototype.slice.call(forms)
        .forEach(function (form) {
          form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
              event.preventDefault()
              event.stopPropagation()
            }
            form.classList.add('was-validated')
          }, false)
        })
    })()

    // Cookie Consent Script
    document.addEventListener('DOMContentLoaded', function() {
        const consentBanner = document.getElementById('cookieConsentBanner');
        const acceptButton = document.getElementById('acceptCookies');
        const cookieName = 'consent_Aviary Ink_cookie_accepted'; // Unique cookie name

        function getCookie(name) {
            const nameEQ = name + "=";
            const ca = document.cookie.split(';');
            for(let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) === ' ') c = c.substring(1, c.length);
                if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
            }
            return null;
        }

        function setCookie(name, value, days) {
            let expires = "";
            if (days) {
                const date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + (value || "")  + expires + "; path=/";
        }

        if (!getCookie(cookieName)) {
            consentBanner.style.display = 'block';
        }

        acceptButton.addEventListener('click', function() {
            setCookie(cookieName, 'true', 30); // Cookie lasts for 30 days
            consentBanner.style.display = 'none';
        });
    });
  </script>
</body>
</html>