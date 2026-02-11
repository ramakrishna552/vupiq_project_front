@extends('layouts.app')
@section('content')

<div style="height: 60px; width: 100%; background:#000;"></div>

<section class="faq-hero-wrapper">
  <div class="faq-hero-container d-flex align-items-start justify-content-between">

    <!-- LEFT CONTENT -->
    <div class="faq-content">
      <p class="faq-subtitle">
        GOT QUESTIONS? WE’VE GOT ANSWERS
      </p>

      <h1 class="faq-title text-white">
        Clear answers to help you build with confidence.
      </h1>

      <div class="faq-breadcrumb">
        <span>Home</span>
        <span class="mx-2">»</span>
        <span class="active">FAQ’s</span>
      </div>
    </div>

    <!-- RIGHT IMAGE -->
    <div class="faq-image">
      <img src="{{ asset('images/ai-hand.png') }}" alt="AI Hand">
    </div>

  </div>
</section>

<div style="height: 60px; width: 100%; background:#000;"></div>
<!-- faq section -->

<section class="faq-section">
  <div class="faq-section-inner d-flex">

    <!-- LEFT CONTENT -->
    <div class="faq-left d-flex flex-column justify-content-between">
      <div class="faq-text text-white">
        <span class="faq-tag">QUICK ANSWERS</span>

        <h2 class="faq-heading">
          Frequently Asked<br>Questions
        </h2>

        <p class="faq-description">
          Get clear, quick answers to common questions about our platform,
          pricing, features, and support. Need more help?
          Our team is always here for you.
        </p>
      </div>

      <div class="faq-robot">
        <img src="images/robot-qa.png" alt="Robot">
      </div>
    </div>

    <!-- RIGHT FAQ -->
    <div class="faq-right">
      <div class="faq-item active">
        <div class="faq-question">
          What kind of support do you offer?
          <span class="faq-icon">⌄</span>
        </div>
        <div class="faq-answer">
          We provide documentation, FAQs, and responsive customer support
          to help you at every step.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          Is VUPIQ suitable for businesses and startups?
          <span class="faq-icon">⌄</span>
        </div>
        <div class="faq-answer">
          We provide documentation, FAQs, and responsive customer support
          to help you at every step.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          Can I customize the website after it’s generated?
          <span class="faq-icon">⌄</span>
        </div>
        <div class="faq-answer">
          We provide documentation, FAQs, and responsive customer support
          to help you at every step.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          How fast can I create website?
          <span class="faq-icon">⌄</span>
        </div>
        <div class="faq-answer">
          We provide documentation, FAQs, and responsive customer support
          to help you at every step.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          Do I need coding skills to use VUPIQ?
          <span class="faq-icon">⌄</span>
        </div>
        <div class="faq-answer">
          We provide documentation, FAQs, and responsive customer support
          to help you at every step.
        </div>
      </div>
    </div>

  </div>
</section>

<!-- faq e -->

<div style="height: 60px; width: 100%; background:#000;"></div>

<section class="creations-section">
  <!-- HEADER -->
  <!-- <div class="creations-header d-flex justify-content-between align-items-start flex-wrap gap-4">
    <div>
      <span class="creations-label">CREATIONS</span>

      <h1 class="creations-title">No Code. Still Powerful.</h1>

      <p class="creations-desc">
        Discover the amazing projects our customers build using Visercode's AI-driven no-code platform.
      </p>
    </div>

    <a href="#" class="creations-btn">Try it Now</a>
  </div> -->

  <div class="creations-header">
    <div class="creations-top">
      <span class="creations-label">CREATIONS</span>
      <h1 class="creations-title">No Code. Still Powerful.</h1>
    </div>

    <div class="creations-bottom">
      <p class="creations-desc">
        Discover the amazing projects our customers build using Visercode's AI-driven no-code platform.
      </p>

      <a href="#" class="creations-btn">Try it Now</a>
    </div>
  </div>
  <!-- CARDS GRID -->
  <div class="creations-cards">

    <!-- TOP LEFT -->
    <div class="project-card card-lg">
      <div class="time-badge"><span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8.22894 2.65457V2.28027H3.77173V2.65418C3.77173 2.65418 4.44965 4.54185 5.72178 5.41323V6.32015C5.72178 6.32015 4.31856 7.68586 3.77173 9.2553V9.68329H8.22854V9.2553C7.51746 7.5224 6.27849 6.32015 6.27849 6.32015V5.41323C8.00863 3.92671 8.22894 2.65457 8.22894 2.65457Z" fill="white" />
            <path d="M9.83518 1.95953V1.28556H10.4744V0H1.52563V1.28556H2.16565V1.95953C2.16565 2.98885 4.01226 5.79923 4.09873 6.00178C4.01384 6.20472 2.16565 9.0155 2.16565 10.0405V10.7137H1.52563V12H10.4744V10.7137H9.83518V10.0405C9.83518 9.01115 7.98778 6.21854 7.88907 5.9998C7.98778 5.78146 9.83518 2.98806 9.83518 1.95953ZM9.19674 10.0405V10.7137H2.80448V10.0405C2.80448 9.30096 4.76283 6.37055 4.76283 5.9998C4.76283 5.62906 2.80448 2.69944 2.80448 1.95993V1.28556H9.19635V1.95953C9.19635 2.69904 7.22142 5.62866 7.22142 5.99941C7.22142 6.37015 9.19674 9.30096 9.19674 10.0405Z" fill="white" />
          </svg>
          14 hours ago</span></div>

      <div class="card-body-custom">
        <h3 class="project-title">AI Visual Studio</h3>
        <p class="project-author">Hasan</p>
      </div>

      <div class="project-image">
        <img src="images/vs-faq.png" alt="">
      </div>
    </div>

    <!-- TOP RIGHT -->
    <div class="project-card card-md">
      <div class="time-badge"><span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8.22894 2.65457V2.28027H3.77173V2.65418C3.77173 2.65418 4.44965 4.54185 5.72178 5.41323V6.32015C5.72178 6.32015 4.31856 7.68586 3.77173 9.2553V9.68329H8.22854V9.2553C7.51746 7.5224 6.27849 6.32015 6.27849 6.32015V5.41323C8.00863 3.92671 8.22894 2.65457 8.22894 2.65457Z" fill="white" />
            <path d="M9.83518 1.95953V1.28556H10.4744V0H1.52563V1.28556H2.16565V1.95953C2.16565 2.98885 4.01226 5.79923 4.09873 6.00178C4.01384 6.20472 2.16565 9.0155 2.16565 10.0405V10.7137H1.52563V12H10.4744V10.7137H9.83518V10.0405C9.83518 9.01115 7.98778 6.21854 7.88907 5.9998C7.98778 5.78146 9.83518 2.98806 9.83518 1.95953ZM9.19674 10.0405V10.7137H2.80448V10.0405C2.80448 9.30096 4.76283 6.37055 4.76283 5.9998C4.76283 5.62906 2.80448 2.69944 2.80448 1.95993V1.28556H9.19635V1.95953C9.19635 2.69904 7.22142 5.62866 7.22142 5.99941C7.22142 6.37015 9.19674 9.30096 9.19674 10.0405Z" fill="white" />
          </svg>
          14 hours ago</span></div>

      <div class="card-body-custom">
        <h3 class="project-title">Insight Flow Analytics Panel</h3>
        <p class="project-author">Hasan</p>
      </div>

      <div class="project-image">
        <img src="images/insight-faq.png" alt="">
      </div>
    </div>

    <!-- BOTTOM 3 -->
    <div class="project-card card-sm">
      <div class="time-badge"><span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8.22894 2.65457V2.28027H3.77173V2.65418C3.77173 2.65418 4.44965 4.54185 5.72178 5.41323V6.32015C5.72178 6.32015 4.31856 7.68586 3.77173 9.2553V9.68329H8.22854V9.2553C7.51746 7.5224 6.27849 6.32015 6.27849 6.32015V5.41323C8.00863 3.92671 8.22894 2.65457 8.22894 2.65457Z" fill="white" />
            <path d="M9.83518 1.95953V1.28556H10.4744V0H1.52563V1.28556H2.16565V1.95953C2.16565 2.98885 4.01226 5.79923 4.09873 6.00178C4.01384 6.20472 2.16565 9.0155 2.16565 10.0405V10.7137H1.52563V12H10.4744V10.7137H9.83518V10.0405C9.83518 9.01115 7.98778 6.21854 7.88907 5.9998C7.98778 5.78146 9.83518 2.98806 9.83518 1.95953ZM9.19674 10.0405V10.7137H2.80448V10.0405C2.80448 9.30096 4.76283 6.37055 4.76283 5.9998C4.76283 5.62906 2.80448 2.69944 2.80448 1.95993V1.28556H9.19635V1.95953C9.19635 2.69904 7.22142 5.62866 7.22142 5.99941C7.22142 6.37015 9.19674 9.30096 9.19674 10.0405Z" fill="white" />
          </svg>
          14 hours ago</span></div>
      <div class="card-body-custom">
        <h3 class="project-title">AgentX AI Landing Experience</h3>
        <p class="project-author">Hasan</p>
      </div>
      <div class="project-image">
        <img src="images/agent-faq.png" alt="">
      </div>
    </div>

    <div class="project-card card-sm">
      <div class="time-badge"><span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8.22894 2.65457V2.28027H3.77173V2.65418C3.77173 2.65418 4.44965 4.54185 5.72178 5.41323V6.32015C5.72178 6.32015 4.31856 7.68586 3.77173 9.2553V9.68329H8.22854V9.2553C7.51746 7.5224 6.27849 6.32015 6.27849 6.32015V5.41323C8.00863 3.92671 8.22894 2.65457 8.22894 2.65457Z" fill="white" />
            <path d="M9.83518 1.95953V1.28556H10.4744V0H1.52563V1.28556H2.16565V1.95953C2.16565 2.98885 4.01226 5.79923 4.09873 6.00178C4.01384 6.20472 2.16565 9.0155 2.16565 10.0405V10.7137H1.52563V12H10.4744V10.7137H9.83518V10.0405C9.83518 9.01115 7.98778 6.21854 7.88907 5.9998C7.98778 5.78146 9.83518 2.98806 9.83518 1.95953ZM9.19674 10.0405V10.7137H2.80448V10.0405C2.80448 9.30096 4.76283 6.37055 4.76283 5.9998C4.76283 5.62906 2.80448 2.69944 2.80448 1.95993V1.28556H9.19635V1.95953C9.19635 2.69904 7.22142 5.62866 7.22142 5.99941C7.22142 6.37015 9.19674 9.30096 9.19674 10.0405Z" fill="white" />
          </svg>
          14 hours ago</span></div>
      <div class="card-body-custom">
        <h3 class="project-title">Depth Frame 3D Gallery</h3>
        <p class="project-author">Hasan</p>
      </div>
      <div class="project-image">
        <img src="images/gall-faq.png" alt="">
      </div>
    </div>

    <div class="project-card card-sm">
      <div class="time-badge"><span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8.22894 2.65457V2.28027H3.77173V2.65418C3.77173 2.65418 4.44965 4.54185 5.72178 5.41323V6.32015C5.72178 6.32015 4.31856 7.68586 3.77173 9.2553V9.68329H8.22854V9.2553C7.51746 7.5224 6.27849 6.32015 6.27849 6.32015V5.41323C8.00863 3.92671 8.22894 2.65457 8.22894 2.65457Z" fill="white" />
            <path d="M9.83518 1.95953V1.28556H10.4744V0H1.52563V1.28556H2.16565V1.95953C2.16565 2.98885 4.01226 5.79923 4.09873 6.00178C4.01384 6.20472 2.16565 9.0155 2.16565 10.0405V10.7137H1.52563V12H10.4744V10.7137H9.83518V10.0405C9.83518 9.01115 7.98778 6.21854 7.88907 5.9998C7.98778 5.78146 9.83518 2.98806 9.83518 1.95953ZM9.19674 10.0405V10.7137H2.80448V10.0405C2.80448 9.30096 4.76283 6.37055 4.76283 5.9998C4.76283 5.62906 2.80448 2.69944 2.80448 1.95993V1.28556H9.19635V1.95953C9.19635 2.69904 7.22142 5.62866 7.22142 5.99941C7.22142 6.37015 9.19674 9.30096 9.19674 10.0405Z" fill="white" />
          </svg>
          14 hours ago</span></div>
      <div class="card-body-custom">
        <h3 class="project-title">Intelligent Shader Hero Design</h3>
        <p class="project-author">Hasan</p>
      </div>
      <div class="project-image">
        <img src="images/ui-faq.png" alt="">
      </div>
    </div>

  </div>
</section>
<script>
  document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
      const item = question.closest('.faq-item');

      // Close all other items
      document.querySelectorAll('.faq-item').forEach(faq => {
        if (faq !== item) {
          faq.classList.remove('active');
        }
      });

      // Toggle current item
      item.classList.toggle('active');
    });
  });
</script>

<div style="height: 60px; width: 100%; background:#000;"></div>

<!-- home review  -->


<section class="review-section">
  <div class="review-wrapper">

    <!-- HEADER -->
    <div class="work-header mb-5">
      <span class="work-label">REVIEWS</span>
      <h2 class="work-title">Trusted by Founders and Developers Worldwide</h2>
      <p class="work-desc">
        Trusted by founders and developers worldwide, our platform helps you build faster,
        launch confidently, and scale with ease — backed by reliable tech and real results.
      </p>
    </div>

    <!-- ================= DESKTOP (GRID CAROUSEL) ================= -->
    <div class="desktop-view">
      <div class="testimonial-container">
        <div class="testimonial-bg">
          <!-- Carousel Container -->
          <div class="testimonial-carousel-container">
            <div class="testimonial-grid" id="testimonialGrid">
              <!-- Row 1 & 2 (First 4 cards - Slide 1) -->
              <div class="testimonial-slide active">
                <!-- Card 1 -->
                <div class="testimonial-card">
                  <div class="d-flex gap-3 align-items-start">
                    <div class="user-avatar">
                      <img src="images/user1.png" class="user-img" alt="Hasan">
                    </div>
                    <div>
                      <p class="testimonial-text">
                        "I love how quickly I can generate full pages. The AI suggestions are accurate,
                        and the editor is super easy to use."
                      </p>
                      <h6>Hasan</h6>
                      <span>Web Developer</span>
                    </div>
                  </div>
                </div>

                <!-- Card 2 -->
                <div class="testimonial-card">
                  <div class="d-flex gap-3 align-items-start">
                    <div class="user-avatar">
                      <img src="images/user1.png" class="user-img" alt="Sarah">
                    </div>
                    <div>
                      <p class="testimonial-text">
                        "As a founder, time is everything. This tool cut our development time by 60%,
                        allowing us to launch our MVP ahead of schedule."
                      </p>
                      <h6>Sarah</h6>
                      <span>Founder, TechStart</span>
                    </div>
                  </div>
                </div>

                <!-- Card 3 -->
                <div class="testimonial-card">
                  <div class="d-flex gap-3 align-items-start">
                    <div class="user-avatar">
                      <img src="images/user1.png" class="user-img" alt="David">
                    </div>
                    <div>
                      <p class="testimonial-text">
                        "The accuracy of AI suggestions is impressive. It understands context
                        and delivers exactly what we need for our projects."
                      </p>
                      <h6>David</h6>
                      <span>Full Stack Developer</span>
                    </div>
                  </div>
                </div>

                <!-- Card 4 -->
                <div class="testimonial-card">
                  <div class="d-flex gap-3 align-items-start">
                    <div class="user-avatar">
                      <img src="images/user1.png" class="user-img" alt="Maria">
                    </div>
                    <div>
                      <p class="testimonial-text">
                        "Being able to generate responsive pages in minutes instead of hours
                        has been a game-changer for our small team."
                      </p>
                      <h6>Maria</h6>
                      <span>Product Manager</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Row 3 & 4 (Last 4 cards - Slide 2) -->
              <div class="testimonial-slide">
                <!-- Card 5 -->
                <div class="testimonial-card">
                  <div class="d-flex gap-3 align-items-start">
                    <div class="user-avatar">
                      <img src="images/user5.png" class="user-img" alt="Hasan">
                    </div>
                    <div>
                      <p class="testimonial-text">
                        "I love how quickly I can generate full pages. The AI suggestions are accurate,
                        and the editor is super easy to use."
                      </p>
                      <h6>Hasan</h6>
                      <span>Web Developer</span>
                    </div>
                  </div>
                </div>

                <!-- Card 6 -->
                <div class="testimonial-card">
                  <div class="d-flex gap-3 align-items-start">
                    <div class="user-avatar">
                      <img src="images/user6.png" class="user-img" alt="Hasan">
                    </div>
                    <div>
                      <p class="testimonial-text">
                        "I love how quickly I can generate full pages. The AI suggestions are accurate,
                        and the editor is super easy to use."
                      </p>
                      <h6>Hasan</h6>
                      <span>Web Developer</span>
                    </div>
                  </div>
                </div>

                <!-- Card 7 -->
                <div class="testimonial-card">
                  <div class="d-flex gap-3 align-items-start">
                    <div class="user-avatar">
                      <img src="images/user7.png" class="user-img" alt="Hasan">
                    </div>
                    <div>
                      <p class="testimonial-text">
                        "I love how quickly I can generate full pages. The AI suggestions are accurate,
                        and the editor is super easy to use."
                      </p>
                      <h6>Hasan</h6>
                      <span>Web Developer</span>
                    </div>
                  </div>
                </div>

                <!-- Card 8 -->
                <div class="testimonial-card">
                  <div class="d-flex gap-3 align-items-start">
                    <div class="user-avatar">
                      <img src="images/user8.png" class="user-img" alt="Hasan">
                    </div>
                    <div>
                      <p class="testimonial-text">
                        "I love how quickly I can generate full pages. The AI suggestions are accurate,
                        and the editor is super easy to use."
                      </p>
                      <h6>Hasan</h6>
                      <span>Web Developer</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Navigation Dots -->
      <div class="carousel-controls-custom">
        <div class="carousel-indicators-custom" id="carouselIndicators">
          <!-- Dots will be generated by JavaScript -->
        </div>
      </div>
    </div>

  </div>
</section>

<style>
  .review-section {
    background: #000;
    padding: 0 80px;
    color: #fff;

  }

  .review-wrapper {
    max-width: 1280px;
    margin: 0 auto;
  }

  .desktop-view {
    overflow: hidden;
  }

  /* Header */
  .work-label {
    color: #9b7cff;
    letter-spacing: 1px;
    font-size: 14px;
    text-transform: uppercase;
    font-weight: 600;
  }

  .work-title {
    font-size: 48px;
    margin: 12px 0;
    font-weight: 700;
  }

  .work-desc {
    max-width: 720px;
    color: #cfcfcf;
    font-size: 16px;
    line-height: 1.6;
  }

  /* Container */
  .testimonial-container {
    position: relative;
    margin-top: 60px;
  }

  /* Background container */
  .testimonial-bg {
    background: #E8E7DE;
    border-radius: 32px;
    position: static;
    overflow: hidden;
    height: 290px;
  }

  /* Carousel Container */
  .testimonial-carousel-container {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
  }

  /* Main Grid Container */
  .testimonial-grid {
    display: flex;
    transition: transform 0.5s ease;
    width: 200%;
    height: 100%;
  }

  /* Each Slide (contains 4 cards in 2x2 grid) */
  .testimonial-slide {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 3rem 1.5rem;
    width: 50%;
    flex-shrink: 0;
    padding: 0 12px;
    align-content: center;
  }

  /* Card */
  .testimonial-card {
    background: #232323;
    border-radius: 24px;
    padding: 12px;
    color: #fff;
    margin-top: -42px;
    min-height: 180px;
    transition: transform 0.3s ease;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  }

  /* Image */
  .user-avatar {
    flex-shrink: 0;
  }

  .user-img {
    width: 72px;
    height: 72px;
    border-radius: 16px;
    object-fit: cover;
    border: 2px solid rgba(255, 255, 255, 0.1);
  }

  /* Text */
  .testimonial-text {
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 16px;
    color: #e0e0e0;
  }

  .testimonial-card h6 {
    margin-top: 0;
    margin-bottom: 4px;
    font-size: 18px;
    font-weight: 600;
  }

  .testimonial-card span {
    font-size: 14px;
    color: #aaa;
  }

  /* Carousel Controls */
  .carousel-controls-custom {
    display: flex;
    justify-content: center;
    margin-top: 40px;
  }

  /* Dots */
  .carousel-indicators-custom {
    display: flex;
    gap: 12px;
  }

  .carousel-indicators-custom button {
    background: transparent;
    border: none;
    padding: 0;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
  }

  .carousel-indicators-custom .dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
  }

  .carousel-indicators-custom button.active .dot {
    background-color: #9b7cff;
    transform: scale(1.2);
  }

  /* Responsive */

  /* Tablet */
  @media (max-width: 1199px) {
    .review-section {
      padding: 0 32px;
    }
  }

  /* Tablet */
  @media (min-width: 768px) and (max-width: 991px) {
    .desktop-view {
      overflow: hidden;
    }

    .testimonial-bg {
      height: 290px;
    }

    .testimonial-slide {
      grid-template-columns: repeat(2, 1fr);
      gap: 3rem;
      /* padding: 0 12px; */
      overflow: visible;
    }

    .testimonial-card {
      height: auto;
      /* padding: 12px; */
      margin-top: -20px;
    }

    .testimonial-text {
      font-size: 10px;
    }

    .user-img {
      width: 60px;
      height: 60px;
    }
  }

  /* Mobile */
  @media (max-width: 767px) {
    .review-section {
      padding: 48px 20px;
    }

    .desktop-view {
      /* overflow: visible; */
      height: 600px;
    }

    /* Adjust background container height for mobile */
    .testimonial-bg {
      height: 420px;
      /* Increased height to show 2 cards */
      border-radius: 20px;

      padding: 0;
      /* Remove padding, use margin on cards instead */
    }

    /* Show only 2 cards per slide on mobile */
    .testimonial-slide {
      display: grid;
      grid-template-columns: (1, 1fr);
      gap: 16px;
      /* width: 50%; Each slide takes full width */
      padding: 0 16px;
      align-content: center;
      justify-content: center;
    }

    /* Show only 2 cards visible at a time */
    .testimonial-grid {
      width: 400%;
      /* 4 slides for mobile (2 cards per slide) */
    }

    .testimonial-slide {
      width: 50%;
      /* Each slide takes 25% of container (100% / 4) */
    }

    .testimonial-card {
      height: 150px;
      width: 350px;
      padding: 16px;
      margin-top: 0;
      border-radius: 16px;
    }

    .work-title {
      font-size: 10px;
    }

    /* Adjust card text for mobile */
    .testimonial-text {
      font-size: 10px;
      /* line-height: 1.5; */
    }

    .testimonial-card h6 {
      font-size: 10px;
      /* margin-bottom: 4px; */
    }

    .testimonial-card span {
      font-size: 10px;
    }

    /* Adjust avatar size for mobile */
    .user-img {
      width: 32px;
      height: 35px;
      border-radius: 12px;
    }

    /* Dots for mobile */
    .carousel-controls-custom {
      margin-top: 30px;
    }

    .carousel-indicators-custom {
      gap: 8px;
    }

    .carousel-indicators-custom .dot {
      width: 10px;
      height: 10px;
    }
  }

  /* Very small mobile devices */
  @media (max-width: 480px) {
    .testimonial-bg {
      height: 280px;
    }

    .testimonial-card {
      min-height: 140px;
      width: 350px;
      padding: 14px;
    }

    .testimonial-text {
      font-size: 10px;
    }

    .work-title {
      font-size: 32px;
    }

    .user-img {
      width: 48px;
      height: 48px;
    }
  }

  @media(max-width:425px) {
    .testimonial-card {
      min-height: 140px;
      width: 300px;
      padding: 14px;
    }
  }

  @media(max-width:375px) {
    .testimonial-card {
      min-height: 140px;
      width: 250px;
      padding: 14px;
    }
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const testimonialGrid = document.getElementById('testimonialGrid');
    const carouselIndicators = document.getElementById('carouselIndicators');

    // Get all slides
    const slides = testimonialGrid.querySelectorAll('.testimonial-slide');
    const totalSlides = slides.length;

    // Set initial state
    let currentSlide = 0;

    // Create indicators/dots - only 2 dots for 2 slides
    for (let i = 0; i < totalSlides; i++) {
      const button = document.createElement('button');
      button.setAttribute('data-slide', i);
      button.innerHTML = '<div class="dot"></div>';

      if (i === 0) {
        button.classList.add('active');
      }

      button.addEventListener('click', function() {
        goToSlide(parseInt(this.getAttribute('data-slide')));
      });

      carouselIndicators.appendChild(button);
    }

    // Function to go to a specific slide
    function goToSlide(slideIndex) {
      if (slideIndex < 0 || slideIndex >= totalSlides) return;

      currentSlide = slideIndex;

      // Calculate the translateX value (each slide is 50% width)
      const translateX = -50 * slideIndex;
      testimonialGrid.style.transform = `translateX(${translateX}%)`;

      // Update active indicator
      document.querySelectorAll('.carousel-indicators-custom button').forEach((btn, index) => {
        if (index === slideIndex) {
          btn.classList.add('active');
        } else {
          btn.classList.remove('active');
        }
      });
    }

    // Auto-advance carousel
    let autoSlideInterval;

    function startAutoSlide() {
      autoSlideInterval = setInterval(() => {
        const nextSlide = (currentSlide + 1) % totalSlides;
        goToSlide(nextSlide);
      }, 5000);
    }

    function stopAutoSlide() {
      clearInterval(autoSlideInterval);
    }

    // Start auto-slide
    startAutoSlide();

    // Pause auto-slide on hover
    testimonialGrid.addEventListener('mouseenter', stopAutoSlide);
    testimonialGrid.addEventListener('mouseleave', startAutoSlide);
  });
</script>

<!-- home site setting  -->

@endsection