@extends('layouts.app')

@section('content')
<div style="height: 60px; width: 100%; background:#000;"></div>
<section class="faq-hero-wrapper">
  <div class="faq-hero-container d-flex align-items-start justify-content-between" style="font-family: 'Orbitron', sans-serif;">

    <!-- LEFT CONTENT -->
    <div class="faq-content">
      <p class="faq-subtitle" style="font-family:'Orbitron', sans-serif;">
        CONTACT OUR TEAM
      </p>

      <h1 class="faq-title text-white">
        Questions, ideas, or support —<br>
        let’s talk.
      </h1>

      <div class="faq-breadcrumb">
        <span>Home</span>
        <span class="mx-2">»</span>
        <span class="active">Contact</span>
      </div>
    </div>

    <!-- RIGHT IMAGE -->
    <div class="faq-image">
      <img src="{{ asset('images/ai-hand.png') }}" alt="AI Hand">
    </div>

  </div>
</section>
<!-- hero -->
<div style="height: 60px; width: 100%; background:#000;"></div>
<!-- contact -->
<section class="contact-section">
  <div class="contact-container">

    <!-- HEADER -->
    <div class="creations-header">
      <span class="creations-label">SAY HELLO</span>
      <h1 class="creations-title">Get In Touch With Us</h1>
      <p class="creations-desc">
        How quick is quick? We balance speed with quality to deliver top-notch design—without cutting corners.
      </p>
    </div>

    <!-- CONTENT -->
    <div class="row g-5 align-items-start">

      <!-- FORM -->
      <div class="col-lg-6 col-md-12 order-1">
        <div class="contact-form">
          <form>

            <div class="form-group">
              <label>Name <span>*</span></label>
              <input type="text" placeholder="Enter Your Name">
            </div>

            <div class="form-group">
              <label>Email <span>*</span></label>
              <input type="email" placeholder="Enter Your Email">
            </div>

            <div class="form-group">
              <label>Subject <span>*</span></label>
              <input type="text" placeholder="Enter Your Mobile Number">
            </div>

            <div class="form-group">
              <label>Message <span>*</span></label>
              <textarea placeholder="Enter Your Message"></textarea>
            </div>

            <button type="submit" class="send-btn">
              Send Message
            </button>

          </form>
        </div>
      </div>

      <!-- INFO -->
      <div class="col-lg-6 col-md-12 order-2">
        <div class="contact-info">

          <div class="info-item">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect width="36" height="36" rx="8" fill="url(#paint0_linear_189_915)" />
              <path d="M13.3327 7.5C13.916 7.5 16.2493 12.75 16.2493 13.3333C16.2493 14.5 14.4993 15.6667 13.916 16.8333C13.3327 18 14.4993 19.1667 15.666 20.3333C16.121 20.7883 17.9993 22.6667 19.166 22.0833C20.3327 21.5 21.4993 19.75 22.666 19.75C23.2493 19.75 28.4993 22.0833 28.4993 22.6667C28.4993 25 26.7493 26.75 24.9993 27.3333C23.2493 27.9167 22.0827 27.9167 19.7493 27.3333C17.416 26.75 15.666 26.1667 12.7493 23.25C9.83268 20.3333 9.24935 18.5833 8.66602 16.25C8.08268 13.9167 8.08268 12.75 8.66602 11C9.24935 9.25 10.9993 7.5 13.3327 7.5Z" fill="white" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M20.332 12.2129C21.102 12.5746 21.802 13.0646 22.3854 13.6596C22.957 14.2312 23.4354 14.9196 23.7854 15.6662" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M21.5 7.79199C23.145 8.22366 24.615 9.07533 25.7817 10.242C26.9367 11.4087 27.7883 12.867 28.2083 14.5003" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <defs>
                <linearGradient id="paint0_linear_189_915" x1="0" y1="0" x2="41.6596" y2="8.60736" gradientUnits="userSpaceOnUse">
                  <stop stop-color="#93C3FD" />
                  <stop offset="0.458904" stop-color="#7D86ED" />
                  <stop offset="1" stop-color="#5B63ED" />
                </linearGradient>
              </defs>
            </svg>

            <div>
              <h4>Call Us</h4>
              <p>Prefer to talk? Call our team and get quick assistance from our experts..</p>
              <a href="tel:+447453597415">+44 7453-59-7415</a>
            </div>
          </div>

          <div class="info-item">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect width="36" height="36" rx="8" fill="url(#paint0_linear_189_927)" />
              <path d="M17.531 5.88631C17.6712 5.79728 17.8339 5.75 18 5.75C18.1661 5.75 18.3288 5.79728 18.469 5.88631L26.8795 11.2378C27.5909 11.6909 28.1148 12.3857 28.3547 13.1943L18 18.7558L7.6505 13.1768C7.89283 12.3755 8.41437 11.6875 9.1205 11.2378L17.531 5.88631ZM7.5 15.0843V23.2498C7.5 24.1781 7.86875 25.0683 8.52513 25.7247C9.1815 26.3811 10.0717 26.7498 11 26.7498H25C25.9283 26.7498 26.8185 26.3811 27.4749 25.7247C28.1313 25.0683 28.5 24.1781 28.5 23.2498V15.1018L18.4148 20.5198C18.2873 20.5884 18.1448 20.6244 18 20.6244C17.8552 20.6244 17.7127 20.5884 17.5852 20.5198L7.5 15.0843Z" fill="white" />
              <defs>
                <linearGradient id="paint0_linear_189_927" x1="0" y1="0" x2="41.6596" y2="8.60736" gradientUnits="userSpaceOnUse">
                  <stop stop-color="#93C3FD" />
                  <stop offset="0.458904" stop-color="#7D86ED" />
                  <stop offset="1" stop-color="#5B63ED" />
                </linearGradient>
              </defs>
            </svg>

            <div>
              <h4>Email Us</h4>
              <p>Have a question or need support? Send us an email and we’ll get back to you shortly..</p>
              <a href="mailto:info@vupiqbuild.com">vupiqbuild.com</a>
            </div>
          </div>

          <div class="info-item">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect width="36" height="36" rx="8" fill="url(#paint0_linear_189_936)" />
              <path d="M13.3327 7.5C13.916 7.5 16.2493 12.75 16.2493 13.3333C16.2493 14.5 14.4993 15.6667 13.916 16.8333C13.3327 18 14.4993 19.1667 15.666 20.3333C16.121 20.7883 17.9993 22.6667 19.166 22.0833C20.3327 21.5 21.4993 19.75 22.666 19.75C23.2493 19.75 28.4993 22.0833 28.4993 22.6667C28.4993 25 26.7493 26.75 24.9993 27.3333C23.2493 27.9167 22.0827 27.9167 19.7493 27.3333C17.416 26.75 15.666 26.1667 12.7493 23.25C9.83268 20.3333 9.24935 18.5833 8.66602 16.25C8.08268 13.9167 8.08268 12.75 8.66602 11C9.24935 9.25 10.9993 7.5 13.3327 7.5Z" fill="white" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M20.332 12.2129C21.102 12.5746 21.802 13.0646 22.3854 13.6596C22.957 14.2312 23.4354 14.9196 23.7854 15.6662" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M21.5 7.79199C23.145 8.22366 24.615 9.07533 25.7817 10.242C26.9367 11.4087 27.7883 12.867 28.2083 14.5003" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <defs>
                <linearGradient id="paint0_linear_189_936" x1="0" y1="0" x2="41.6596" y2="8.60736" gradientUnits="userSpaceOnUse">
                  <stop stop-color="#93C3FD" />
                  <stop offset="0.458904" stop-color="#7D86ED" />
                  <stop offset="1" stop-color="#5B63ED" />
                </linearGradient>
              </defs>
            </svg>

            <div>
              <h4>Find Us</h4>
              <p>Visit us or reach out anytime—we’re always happy to connect..</p>
              <!-- <span>Yousufguda, Hyderabad, Telangana, India.</span> -->
              <a href="tel:+447453597415">Yousufguda, Hyderabad, Telangana, India.</a>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<div style="height: 60px; width: 100%; background:#000;"></div>

<section class="map-section">
  <div class="map-container">

    <div class="creations-header">
      <span class="creations-label">OUR LOCATION</span>
      <h2 class="creations-title">Find Us on the Map</h2>
      <p class="creations-desc">
        Easily locate us and get directions to our office.
      </p>
    </div>

    <div class="map-box">
      <iframe
        src="https://www.google.com/maps/embed?..."
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

  </div>
</section>

@endsection