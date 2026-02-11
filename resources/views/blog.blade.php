@extends('layouts.app')
@section('content')
<div style="height: 60px; width: 100%; background:#000;"></div>
<section class="faq-hero-wrapper">
    <div class="faq-hero-container d-flex align-items-start justify-content-between">

        <!-- LEFT CONTENT -->
        <div class="faq-content">
            <p class="faq-subtitle">
                OUR BLOG
            </p>

            <h1 class="faq-title text-white">
                Thoughts, guides, and updates from<br>
                the VUPIQ Build team.
            </h1>

            <div class="faq-breadcrumb">
                <span>Home</span>
                <span class="mx-2">»</span>
                <span class="active">Blog</span>
            </div>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="faq-image">
            <img src="{{ asset('images/ai-hand.png') }}" alt="AI Hand">
        </div>

    </div>
</section>
<!-- hero sec -->
<div style="height: 60px; width: 100%; background:#000;"></div>
<!-- blog s -->

<section class="blog-section">
  <div class="container-fluid px-0">
    <!-- HEADER -->
    <div class="creations-header">
      <span class="creations-label">KNOWLEDGE HUB</span>
      <h1 class="creations-title">From Our Blog</h1>
      <p class="creations-desc">
        Access expert insights, product updates, and practical resources for faster launches and scalable growth.
      </p>
    </div>

    <!-- BLOG GRID -->
    <div class="container px-0">
      <div class="row g-4">

        <!-- CARD -->
        <div class="col-lg-4 col-md-6 col-12">
          <div class="blog-card">
            <img src="images/blog1.png" alt="Blog" class="img-fluid">
            <h3>Why No-Code Platforms Are the Future of Web Development</h3>
            <a href="{{ route('blogdetail') }}" class="read-more">Read More →</a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
          <div class="blog-card">
            <img src="images/blog2.png" alt="Blog" class="img-fluid">
            <h3>AI vs Traditional Web Design: Which Is Better for Startups?</h3>
            <a href="#" class="read-more">Read More →</a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
          <div class="blog-card">
            <img src="images/blog3.png" alt="Blog" class="img-fluid">
            <h3>Essential Features to Look For in a Modern Website</h3>
            <a href="#" class="read-more">Read More →</a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
          <div class="blog-card">
            <img src="images/blog4.png" alt="Blog" class="img-fluid">
            <h3>Top 10 Benefits of Using an AI Website Builder</h3>
            <a href="#" class="read-more">Read More →</a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
          <div class="blog-card">
            <img src="images/blog5.png" alt="Blog" class="img-fluid">
            <h3>How AI Is Transforming Website Building in 2025</h3>
            <a href="#" class="read-more">Read More →</a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
          <div class="blog-card">
            <img src="images/blog6.png" alt="Blog" class="img-fluid">
            <h3>How to Launch a Professional Website in Minutes</h3>
            <a href="#" class="read-more">Read More →</a>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>
<!-- <style>

/* =========================
   BLOG SECTION
========================= */
.blog-section {
  background: #000;
  padding: 64px 80px;
}

/* Tablet */
@media (max-width: 991px) {
  .blog-section {
    padding: 64px 32px;
  }

  /* pesronse */
 
}

/* Mobile */
@media (max-width: 767px) {
  .blog-section {
    padding: 48px 20px;
  }

  /* respne */

}

/* =========================
   HEADER
========================= */
.creations-header {
  max-width: 1280px;
  margin-bottom: 48px;
}

.creations-label {
  font-family: Orbitron;
  font-size: 14px;
  letter-spacing: 0.02em;
  color: #A882FF;
  margin-bottom: 8px;
  display: inline-block;
}

.creations-title {
  font-family: Orbitron;
  font-weight: 900;
  font-size: 48px;
  line-height: 64px;
  color: #fff;
  margin-bottom: 16px;
}

.creations-desc {
  font-family: Lato;
  font-size: 20px;
  line-height: 28px;
  color: #DBDBDB;
  max-width: 640px;
}

/* =========================
   BLOG CARD
========================= */
.blog-card {
  background: transparent;
  color: #fff;
  transition: transform .3s ease;
}

.blog-card img {
  width: 100%;
  height: 240px;
  object-fit: cover;
  border-radius: 16px;
  margin-bottom: 16px;
}

.blog-card h3 {
  font-family: Orbitron;
  font-size: 18px;
  line-height: 26px;
  margin-bottom: 8px;

  /* TEXT TRUNCATION */
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* .blog-card a {
  font-family: Orbitron;
  font-size: 14px;
  text-decoration: none;
  color: #fff;
} */

.blog-card:hover {
  transform: translateY(-6px);
}

/*  */

/* =========================
   BLOG CARD HOVER EFFECTS
========================= */

/* Image zoom */
.blog-card img {
  transition: transform 2.0s ease;
  /* 0.4 */
}

.blog-card:hover img {
  transform: scale(1.20);
  /* 1.08 */
}

/* Read more gradient hover */
.blog-card a {
  position: relative;
  display: inline-block;
  font-family: Orbitron;
  font-size: 14px;
  color: #ffffff;
  transition: all 0.3s ease;
}

/* Gradient text on hover */
.blog-card:hover a {
  background: linear-gradient(
    101.67deg,
    #93C3FD 0%,
    #7D86ED 45.89%,
    #5B63ED 100%
  );
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* Smooth card lift */
.blog-card {
  transition: transform 0.3s ease;
}

/* .blog-card:hover {
  transform: translateY(-6px);
} */

/* Prevent image overflow */
.blog-card img {
  border-radius: 16px;
}

.blog-card {
  overflow: hidden;
}

.read-more,
.read-more:hover,
.read-more:focus,
.read-more:active {
  text-decoration: none;
}

/*  */
.blog-card-img {
  overflow: hidden;
  border-radius: 16px;
}

.blog-card-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.45s ease;
}

/* Desktop hover */
.blog-card:hover .blog-card-img img {
  transform: scale(1.08);
}

/* Mobile touch */
.blog-card:active .blog-card-img img,
.blog-card:focus-within .blog-card-img img {
  transform: scale(1.08);
}


.read-more {
  font-family: Orbitron;
  font-size: 16px;
  color: #ffffff;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  text-decoration: none;
  transition: all 0.4s ease;
}

/* Gradient hover */
.blog-card:hover .read-more,
.blog-card:active .read-more,
.blog-card:focus-within .read-more {
  background: linear-gradient(90deg, #8f5bff, #2fdcff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* Arrow animation */
.read-more span {
  transition: transform 0.3s ease;
}

.blog-card:hover .read-more span,
.blog-card:active .read-more span,
.blog-card:focus-within .read-more span {
  transform: translate(6px);
 
}

.blog-card {
  cursor: pointer;
  -webkit-tap-highlight-color: transparent;
}

/*  */

</style> -->
<div style="height: 60px; width: 100%; background:#000;"></div>
<!-- blog sec e -->

<!-- take get s -->
<section class="take-action-section">
  <div class="take-action-container">

    <div class="row align-items-center">

      <!-- IMAGE -->
      <div class="col-lg-6 order-1 order-lg-2 image-col">
        <div class="image-wrap">
          <img
            src="{{ asset('images/take-action.png') }}"
            alt="Take Action"
            class="take-image"
          >
        </div>
      </div>

      <!-- TEXT -->
      <div class="col-lg-6 order-2 order-lg-1 text-col">
        <span class="take-label">TAKE ACTION</span>

        <h2 class="take-title">Start Building</h2>

        <p class="take-desc">
          Join us today and experience the next generation of productivity
          tools. Sign up now and unlock your potential!
        </p>

        <a href="#" class="take-btn">Get Started</a>
      </div>

    </div>

  </div>
</section>

<div style="height: 60px; width: 100%; background:#000;"></div>

@endsection