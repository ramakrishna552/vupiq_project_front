@extends('layouts.user')

@section('content')

<div style="height: 80px; width: 100%; background:#000;"></div>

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
                <span class="active">Your Plan</span>
            </div>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="faq-image">
            <img src="{{ asset('images/ai-hand.png') }}" alt="AI Hand">
        </div>

    </div>
</section>
<!-- user history file  -->
<div style="height: 60px; width: 100%; background:#000;"></div>
<!-- user history file -->
<section class="pricing-section">
    <!-- HEADER -->
    <div class="pricing-header">
        <span class="pricing-label">PRICING</span>
        <h1 class="pricing-title">Simple, Transparent Pricing for Every User</h1>
        <p class="pricing-desc">
            Choose a plan that fits your needs and start building powerful websites with AI—no hidden fees, no complexity.
        </p>

        <!-- TOGGLE -->
        <div class="pricing-toggle">
            <div class="toggle-bg"></div>
            <button class="toggle-btn active" data-plan="monthly">Monthly</button>
            <button class="toggle-btn" data-plan="yearly">Yearly</button>
        </div>
    </div>

    <!-- CARDS -->
    <div class="pricing-cards">
        <!-- BASIC -->
        <div class="pricing-item">
            <div class="pricing-card light" id="basic-card"></div>
            <div class="expiry-box light-expiry">
                ⚡ Expires this after 2 weeks from now
            </div>
        </div>


        <!-- PRO -->
       <div class="pricing-item">
  <div class="pricing-card dark" id="pro-card"></div>
  <div class="expiry-box dark-expiry">
    ⚡ Expires this after 2 weeks from now
  </div>
</div>

    </div>
</section>

<script>
    const data = {
        monthly: {
            basic: {
                title: "Basic",
                price: "₹199/-",
                desc: "For individuals & small projects",
                features: [
                    "Create up to 10 websites per month",
                    "Max 10 pages per website",
                    "Max 10 sections per page",
                    "AI-powered website generation",
                    "Fully mobile-responsive designs",
                    "No daily usage limits",
                    "Lifetime data availability",
                    "Priority generation queue",
                    "Dedicated priority support"
                ]


            },
            pro: {
                title: "Pro",
                price: "₹299/-",
                desc: "For creators, startups & growing business",
                features: [
                    "Create up to 10 websites per year",
                    "Max 10 pages per website",
                    "Max 10 sections per page",
                    "AI-powered website generation",
                    "Fully mobile-responsive designs",
                    "No daily usage limits",
                    "Lifetime data availability",
                    "Priority generation queue",
                    "Dedicated priority support"
                ]

            }
        },
        yearly: {
            basic: {
                title: "Basic",
                price: "₹1999/-",
                desc: "Best value yearly plan",
                features: [
                    "Create up to 10 websites per year",
                    "Max 10 pages per website",
                    "Max 10 sections per page",
                    "AI-powered website generation",
                    "Fully mobile-responsive designs",
                    "No daily usage limits",
                    "Lifetime data availability",
                    "Priority generation queue",
                    "Dedicated priority support"
                ]


            },
            pro: {
                title: "Pro",
                price: "₹2999/-",
                desc: "Advanced yearly plan",
                features: [
                    "Create up to 10 websites per year",
                    "Max 10 pages per website",
                    "Max 10 sections per page",
                    "AI-powered website generation",
                    "Fully mobile-responsive designs",
                    "No daily usage limits",
                    "Lifetime data availability",
                    "Priority generation queue",
                    "Dedicated priority support"
                ],

            }
        }
    };

    const basic = document.getElementById("basic-card");
    const pro = document.getElementById("pro-card");
    const buttons = document.querySelectorAll(".toggle-btn");
    const bg = document.querySelector(".toggle-bg");

    function render(plan) {
        const b = data[plan].basic;
        const p = data[plan].pro;

        basic.innerHTML = `
    <h3>${b.title}</h3>
    <div class="card-price">${b.price}</div>
    <p class="card-desc">${b.desc}</p>
    <button class="card-btnb">Subscribe</button>
    <p class="inc-text">Includes:</p>
    <ul class="card-features">${b.features.map(f => `<li><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M14.2501 8.74986C13.7501 11.2499 11.8652 13.6035 9.2194 14.1298C6.57362 14.6561 3.88874 13.4254 2.56037 11.0775C1.232 8.72963 1.55994 5.7944 3.37373 3.79758C5.18752 1.80075 8.25009 1.24987 10.7501 2.24987" stroke="#7D86ED" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M5.75 7.75L8.25 10.25L14.25 3.75" stroke="#7D86ED" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
 ${f}</li>`).join("")}</ul>

    

  `;

        pro.innerHTML = `
    <h3>${p.title}</h3>
    <div class="card-price">${p.price}</div>
    <p class="card-desc">${p.desc}</p>
    <button class="card-btn">Subscribe</button>
    <p class="inc-text">Includes:</p>
    <ul class="card-features">${p.features.map(f => `<li><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M14.2501 8.74986C13.7501 11.2499 11.8652 13.6035 9.2194 14.1298C6.57362 14.6561 3.88874 13.4254 2.56037 11.0775C1.232 8.72963 1.55994 5.7944 3.37373 3.79758C5.18752 1.80075 8.25009 1.24987 10.7501 2.24987" stroke="#7D86ED" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M5.75 7.75L8.25 10.25L14.25 3.75" stroke="#7D86ED" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
 ${f}</li>`).join("")}</ul>

       

  `;
    }

    buttons.forEach((btn, i) => {
        btn.addEventListener("click", () => {
            buttons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");
            bg.style.left = i === 0 ? "6px" : "50%";
            render(btn.dataset.plan);
        });
    });

    render("monthly");
</script>

@endsection