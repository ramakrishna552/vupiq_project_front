@extends('layouts.app')
@section('content')
<!-- <div style="height:60px; width:100%; background: #000; "></div> -->

<section class="home-hero  hero-padding">
  <div class="container-fluid ">
    <div class="hero-container">
      <div class="row align-items-center">

        <!-- LEFT -->
        <div class="col-lg-4 col-md-4 hero-left">
          <span class="hero-badge">MORE THAN A PLATFORM</span>
          <h1 class="hero-title">
            AI That<br>
            Builds With<br>
            You
          </h1>
        </div>

        <!-- CENTER -->
        <div class="col-lg-4 col-md-4 hero-center">
          <img
            src="images/home-hero.png"
            alt="AI Robot"
            class="hero-robot img-fluid" />
        </div>

        <!-- RIGHT -->
        <div class="col-lg-4 hero-right">

          <!-- Glow -->
          <div class="right-glow"></div>

          <div class="hero-info">
            <p class="hero-desc">
              Work with an AI builder that understands your ideas, writes clean
              code, and turns them into real products in minutes — from quick
              prototypes to full-stack apps.
            </p>

            <div class="hero-actions">
              <button class="hero-btn-primary">Get Started</button>
              <button class="hero-btn-outline">See Pricing</button>
            </div>
          </div>

        </div>

      </div>
    </div>
  </div>
</section>

<div style="height:60px; width:100%; background: #000; "></div>
<!-- site setting secetion -->

<section class="site-settings-section">

  <div class="settings-wrapper">

    <div class="header-site">
      <h2 class="settings-title">Site Settings</h2>
      <svg class="sglow" width="513" height="114" viewBox="0 0 513 114" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g filter="url(#filter0_d_932_864)">
          <path d="M4 56.9998L64 56V58L4 56.9998Z" fill="#B0C2FE" />
        </g>
        <g filter="url(#filter1_d_932_864)">
          <rect x="64" y="58" width="2" height="385" transform="rotate(-90 64 58)" fill="#B0C2FE" />
        </g>
        <g filter="url(#filter2_d_932_864)">
          <path d="M509 56.9998L449 56V58L509 56.9998Z" fill="#B0C2FE" />
        </g>
        <defs>
          <filter id="filter0_d_932_864" x="0" y="52" width="68" height="10" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
            <feFlood flood-opacity="0" result="BackgroundImageFix" />
            <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
            <feOffset />
            <feGaussianBlur stdDeviation="2" />
            <feComposite in2="hardAlpha" operator="out" />
            <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0" />
            <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_932_864" />
            <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_932_864" result="shape" />
          </filter>
          <filter id="filter1_d_932_864" x="8" y="0" width="497" height="114" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
            <feFlood flood-opacity="0" result="BackgroundImageFix" />
            <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
            <feMorphology radius="12" operator="dilate" in="SourceAlpha" result="effect1_dropShadow_932_864" />
            <feOffset />
            <feGaussianBlur stdDeviation="22" />
            <feComposite in2="hardAlpha" operator="out" />
            <feColorMatrix type="matrix" values="0 0 0 0 1 0 0 0 0 1 0 0 0 0 1 0 0 0 0.32 0" />
            <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_932_864" />
            <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_932_864" result="shape" />
          </filter>
          <filter id="filter2_d_932_864" x="445" y="52" width="68" height="10" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
            <feFlood flood-opacity="0" result="BackgroundImageFix" />
            <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
            <feOffset />
            <feGaussianBlur stdDeviation="2" />
            <feComposite in2="hardAlpha" operator="out" />
            <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0" />
            <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_932_864" />
            <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_932_864" result="shape" />
          </filter>
        </defs>
      </svg>

      <!-- <div class="sglow"> </div> -->
      <p class="settings-desc mb-4">
        Please start by selecting your desired Select Type, Font Family, and Color from the option on the left.
        Once selected, choose the pages you need.
      </p>
    </div>

    <div class="row g-4">

      <!-- LEFT -->
      <div class="col-lg-6">

        <!-- SELECT TYPE -->
        <div class="settings-block" style="height:215px;">
          <div class="block-title">Select Type</div>
          <div class="type-scroll">
            <label class="option-card active ">
              <input type="radio" name="siteType" checked>
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M17 18C17.5304 18 18.0391 18.2107 18.4142 18.5858C18.7893 18.9609 19 19.4696 19 20C19 20.5304 18.7893 21.0391 18.4142 21.4142C18.0391 21.7893 17.5304 22 17 22C16.4696 22 15.9609 21.7893 15.5858 21.4142C15.2107 21.0391 15 20.5304 15 20C15 18.89 15.89 18 17 18ZM1 2H4.27L5.21 4H20C20.2652 4 20.5196 4.10536 20.7071 4.29289C20.8946 4.48043 21 4.73478 21 5C21 5.17 20.95 5.34 20.88 5.5L17.3 11.97C16.96 12.58 16.3 13 15.55 13H8.1L7.2 14.63L7.17 14.75C7.17 14.8163 7.19634 14.8799 7.24322 14.9268C7.29011 14.9737 7.3537 15 7.42 15H19V17H7C6.46957 17 5.96086 16.7893 5.58579 16.4142C5.21071 16.0391 5 15.5304 5 15C5 14.65 5.09 14.32 5.24 14.04L6.6 11.59L3 4H1V2ZM7 18C7.53043 18 8.03914 18.2107 8.41421 18.5858C8.78929 18.9609 9 19.4696 9 20C9 20.5304 8.78929 21.0391 8.41421 21.4142C8.03914 21.7893 7.53043 22 7 22C6.46957 22 5.96086 21.7893 5.58579 21.4142C5.21071 21.0391 5 20.5304 5 20C5 18.89 5.89 18 7 18ZM16 11L18.78 6H6.14L8.5 11H16Z" fill="white" />
              </svg>
              <div><small>E-commerces</small><br><small>Website</small></div>
            </label>


            <label class="option-card">
              <input type="radio" name="siteType">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20.25 8.25H15V3C15 2.40326 14.7629 1.83097 14.341 1.40901C13.919 0.987053 13.3467 0.75 12.75 0.75H3.75C3.15326 0.75 2.58097 0.987053 2.15901 1.40901C1.73705 1.83097 1.5 2.40326 1.5 3V22.5C1.5 22.6989 1.57902 22.8897 1.71967 23.0303C1.86032 23.171 2.05109 23.25 2.25 23.25H7.125C7.22446 23.25 7.31984 23.2105 7.39017 23.1402C7.46049 23.0698 7.5 22.9745 7.5 22.875V19.5211C7.5 19.1175 7.81031 18.7711 8.21391 18.7509C8.31531 18.7461 8.41666 18.7618 8.5118 18.7972C8.60693 18.8327 8.69389 18.8871 8.76739 18.9571C8.84089 19.0271 8.8994 19.1114 8.93938 19.2047C8.97937 19.298 8.99999 19.3985 9 19.5V22.875C9 22.9745 9.03951 23.0698 9.10983 23.1402C9.18016 23.2105 9.27554 23.25 9.375 23.25H21.75C21.9489 23.25 22.1397 23.171 22.2803 23.0303C22.421 22.8897 22.5 22.6989 22.5 22.5V10.5C22.5 9.90326 22.2629 9.33097 21.841 8.90901C21.419 8.48705 20.8467 8.25 20.25 8.25ZM4.5975 20.2439C4.44217 20.2642 4.28438 20.2354 4.14627 20.1615C4.00816 20.0875 3.89667 19.9722 3.82744 19.8317C3.75822 19.6911 3.73473 19.5325 3.76028 19.3779C3.78583 19.2234 3.85914 19.0807 3.96991 18.9699C4.08068 18.8591 4.22336 18.7858 4.37791 18.7603C4.53247 18.7347 4.69114 18.7582 4.83167 18.8274C4.9722 18.8967 5.08752 19.0082 5.16145 19.1463C5.23539 19.2844 5.26422 19.4422 5.24391 19.5975C5.22247 19.7614 5.14747 19.9137 5.03057 20.0306C4.91367 20.1475 4.76142 20.2225 4.5975 20.2439ZM4.5975 16.4939C4.44217 16.5142 4.28438 16.4854 4.14627 16.4115C4.00816 16.3375 3.89667 16.2222 3.82744 16.0817C3.75822 15.9411 3.73473 15.7825 3.76028 15.6279C3.78583 15.4734 3.85914 15.3307 3.96991 15.2199C4.08068 15.1091 4.22336 15.0358 4.37791 15.0103C4.53247 14.9847 4.69114 15.0082 4.83167 15.0774C4.9722 15.1467 5.08752 15.2582 5.16145 15.3963C5.23539 15.5344 5.26422 15.6922 5.24391 15.8475C5.22247 16.0114 5.14747 16.1637 5.03057 16.2806C4.91367 16.3975 4.76142 16.4725 4.5975 16.4939ZM4.5975 12.7439C4.44217 12.7642 4.28438 12.7354 4.14627 12.6615C4.00816 12.5875 3.89667 12.4722 3.82744 12.3317C3.75822 12.1911 3.73473 12.0325 3.76028 11.8779C3.78583 11.7234 3.85914 11.5807 3.96991 11.4699C4.08068 11.3591 4.22336 11.2858 4.37791 11.2603C4.53247 11.2347 4.69114 11.2582 4.83167 11.3274C4.9722 11.3967 5.08752 11.5082 5.16145 11.6463C5.23539 11.7844 5.26422 11.9422 5.24391 12.0975C5.22247 12.2614 5.14747 12.4137 5.03057 12.5306C4.91367 12.6475 4.76142 12.7225 4.5975 12.7439ZM4.5975 8.99391C4.44217 9.01422 4.28438 8.98539 4.14627 8.91145C4.00816 8.83752 3.89667 8.7222 3.82744 8.58167C3.75822 8.44114 3.73473 8.28247 3.76028 8.12791C3.78583 7.97335 3.85914 7.83068 3.96991 7.71991C4.08068 7.60914 4.22336 7.53583 4.37791 7.51028C4.53247 7.48473 4.69114 7.50822 4.83167 7.57744C4.9722 7.64667 5.08752 7.75816 5.16145 7.89627C5.23539 8.03438 5.26422 8.19217 5.24391 8.3475C5.22247 8.51142 5.14747 8.66367 5.03057 8.78057C4.91367 8.89747 4.76142 8.97247 4.5975 8.99391ZM4.5975 5.24391C4.44217 5.26422 4.28438 5.23539 4.14627 5.16145C4.00816 5.08752 3.89667 4.9722 3.82744 4.83167C3.75822 4.69114 3.73473 4.53247 3.76028 4.37791C3.78583 4.22336 3.85914 4.08068 3.96991 3.96991C4.08068 3.85914 4.22336 3.78583 4.37791 3.76028C4.53247 3.73473 4.69114 3.75822 4.83167 3.82744C4.9722 3.89667 5.08752 4.00816 5.16145 4.14627C5.23539 4.28438 5.26422 4.44217 5.24391 4.5975C5.22247 4.76142 5.14747 4.91367 5.03057 5.03057C4.91367 5.14747 4.76142 5.22247 4.5975 5.24391ZM8.3475 16.4939C8.19217 16.5142 8.03438 16.4854 7.89627 16.4115C7.75816 16.3375 7.64667 16.2222 7.57744 16.0817C7.50822 15.9411 7.48473 15.7825 7.51028 15.6279C7.53583 15.4734 7.60914 15.3307 7.71991 15.2199C7.83068 15.1091 7.97335 15.0358 8.12791 15.0103C8.28247 14.9847 8.44114 15.0082 8.58167 15.0774C8.7222 15.1467 8.83752 15.2582 8.91145 15.3963C8.98539 15.5344 9.01422 15.6922 8.99391 15.8475C8.97247 16.0114 8.89747 16.1637 8.78057 16.2806C8.66367 16.3975 8.51142 16.4725 8.3475 16.4939ZM8.3475 12.7439C8.19217 12.7642 8.03438 12.7354 7.89627 12.6615C7.75816 12.5875 7.64667 12.4722 7.57744 12.3317C7.50822 12.1911 7.48473 12.0325 7.51028 11.8779C7.53583 11.7234 7.60914 11.5807 7.71991 11.4699C7.83068 11.3591 7.97335 11.2858 8.12791 11.2603C8.28247 11.2347 8.44114 11.2582 8.58167 11.3274C8.7222 11.3967 8.83752 11.5082 8.91145 11.6463C8.98539 11.7844 9.01422 11.9422 8.99391 12.0975C8.97247 12.2614 8.89747 12.4137 8.78057 12.5306C8.66367 12.6475 8.51142 12.7225 8.3475 12.7439ZM8.3475 8.99391C8.19217 9.01422 8.03438 8.98539 7.89627 8.91145C7.75816 8.83752 7.64667 8.7222 7.57744 8.58167C7.50822 8.44114 7.48473 8.28247 7.51028 8.12791C7.53583 7.97335 7.60914 7.83068 7.71991 7.71991C7.83068 7.60914 7.97335 7.53583 8.12791 7.51028C8.28247 7.48473 8.44114 7.50822 8.58167 7.57744C8.7222 7.64667 8.83752 7.75816 8.91145 7.89627C8.98539 8.03438 9.01422 8.19217 8.99391 8.3475C8.97247 8.51142 8.89747 8.66367 8.78057 8.78057C8.66367 8.89747 8.51142 8.97247 8.3475 8.99391ZM8.3475 5.24391C8.19217 5.26422 8.03438 5.23539 7.89627 5.16145C7.75816 5.08752 7.64667 4.9722 7.57744 4.83167C7.50822 4.69114 7.48473 4.53247 7.51028 4.37791C7.53583 4.22336 7.60914 4.08068 7.71991 3.96991C7.83068 3.85914 7.97335 3.78583 8.12791 3.76028C8.28247 3.73473 8.44114 3.75822 8.58167 3.82744C8.7222 3.89667 8.83752 4.00816 8.91145 4.14627C8.98539 4.28438 9.01422 4.44217 8.99391 4.5975C8.97247 4.76142 8.89747 4.91367 8.78057 5.03057C8.66367 5.14747 8.51142 5.22247 8.3475 5.24391ZM12.0975 20.2439C11.9422 20.2642 11.7844 20.2354 11.6463 20.1615C11.5082 20.0875 11.3967 19.9722 11.3274 19.8317C11.2582 19.6911 11.2347 19.5325 11.2603 19.3779C11.2858 19.2234 11.3591 19.0807 11.4699 18.9699C11.5807 18.8591 11.7234 18.7858 11.8779 18.7603C12.0325 18.7347 12.1911 18.7582 12.3317 18.8274C12.4722 18.8967 12.5875 19.0082 12.6615 19.1463C12.7354 19.2844 12.7642 19.4422 12.7439 19.5975C12.7225 19.7614 12.6475 19.9137 12.5306 20.0306C12.4137 20.1475 12.2614 20.2225 12.0975 20.2439ZM12.0975 16.4939C11.9422 16.5142 11.7844 16.4854 11.6463 16.4115C11.5082 16.3375 11.3967 16.2222 11.3274 16.0817C11.2582 15.9411 11.2347 15.7825 11.2603 15.6279C11.2858 15.4734 11.3591 15.3307 11.4699 15.2199C11.5807 15.1091 11.7234 15.0358 11.8779 15.0103C12.0325 14.9847 12.1911 15.0082 12.3317 15.0774C12.4722 15.1467 12.5875 15.2582 12.6615 15.3963C12.7354 15.5344 12.7642 15.6922 12.7439 15.8475C12.7225 16.0114 12.6475 16.1637 12.5306 16.2806C12.4137 16.3975 12.2614 16.4725 12.0975 16.4939ZM12.0975 12.7439C11.9422 12.7642 11.7844 12.7354 11.6463 12.6615C11.5082 12.5875 11.3967 12.4722 11.3274 12.3317C11.2582 12.1911 11.2347 12.0325 11.2603 11.8779C11.2858 11.7234 11.3591 11.5807 11.4699 11.4699C11.5807 11.3591 11.7234 11.2858 11.8779 11.2603C12.0325 11.2347 12.1911 11.2582 12.3317 11.3274C12.4722 11.3967 12.5875 11.5082 12.6615 11.6463C12.7354 11.7844 12.7642 11.9422 12.7439 12.0975C12.7225 12.2614 12.6475 12.4137 12.5306 12.5306C12.4137 12.6475 12.2614 12.7225 12.0975 12.7439ZM12.0975 8.99391C11.9422 9.01422 11.7844 8.98539 11.6463 8.91145C11.5082 8.83752 11.3967 8.7222 11.3274 8.58167C11.2582 8.44114 11.2347 8.28247 11.2603 8.12791C11.2858 7.97335 11.3591 7.83068 11.4699 7.71991C11.5807 7.60914 11.7234 7.53583 11.8779 7.51028C12.0325 7.48473 12.1911 7.50822 12.3317 7.57744C12.4722 7.64667 12.5875 7.75816 12.6615 7.89627C12.7354 8.03438 12.7642 8.19217 12.7439 8.3475C12.7225 8.51142 12.6475 8.66367 12.5306 8.78057C12.4137 8.89747 12.2614 8.97247 12.0975 8.99391ZM12.0975 5.24391C11.9422 5.26422 11.7844 5.23539 11.6463 5.16145C11.5082 5.08752 11.3967 4.9722 11.3274 4.83167C11.2582 4.69114 11.2347 4.53247 11.2603 4.37791C11.2858 4.22336 11.3591 4.08068 11.4699 3.96991C11.5807 3.85914 11.7234 3.78583 11.8779 3.76028C12.0325 3.73473 12.1911 3.75822 12.3317 3.82744C12.4722 3.89667 12.5875 4.00816 12.6615 4.14627C12.7354 4.28438 12.7642 4.44217 12.7439 4.5975C12.7225 4.76142 12.6475 4.91367 12.5306 5.03057C12.4137 5.14747 12.2614 5.22247 12.0975 5.24391ZM20.8125 21.75H15V9.75H20.25C20.4489 9.75 20.6397 9.82902 20.7803 9.96967C20.921 10.1103 21 10.3011 21 10.5V21.5625C21 21.6122 20.9802 21.6599 20.9451 21.6951C20.9099 21.7302 20.8622 21.75 20.8125 21.75Z" fill="white" />
                <path d="M18.75 18.75C18.6017 18.75 18.4567 18.794 18.3333 18.8764C18.21 18.9588 18.1139 19.0759 18.0571 19.213C18.0003 19.35 17.9855 19.5008 18.0144 19.6463C18.0434 19.7918 18.1148 19.9254 18.2197 20.0303C18.3246 20.1352 18.4582 20.2066 18.6037 20.2356C18.7492 20.2645 18.9 20.2497 19.037 20.1929C19.1741 20.1361 19.2912 20.04 19.3736 19.9167C19.456 19.7933 19.5 19.6483 19.5 19.5C19.5 19.3011 19.421 19.1103 19.2803 18.9697C19.1397 18.829 18.9489 18.75 18.75 18.75ZM18.75 15C18.6017 15 18.4567 15.044 18.3333 15.1264C18.21 15.2088 18.1139 15.3259 18.0571 15.463C18.0003 15.6 17.9855 15.7508 18.0144 15.8963C18.0434 16.0418 18.1148 16.1754 18.2197 16.2803C18.3246 16.3852 18.4582 16.4567 18.6037 16.4856C18.7492 16.5145 18.9 16.4997 19.037 16.4429C19.1741 16.3861 19.2912 16.29 19.3736 16.1667C19.456 16.0433 19.5 15.8983 19.5 15.75C19.5 15.5511 19.421 15.3603 19.2803 15.2197C19.1397 15.079 18.9489 15 18.75 15ZM18.75 11.25C18.6017 11.25 18.4567 11.294 18.3333 11.3764C18.21 11.4588 18.1139 11.5759 18.0571 11.713C18.0003 11.85 17.9855 12.0008 18.0144 12.1463C18.0434 12.2918 18.1148 12.4254 18.2197 12.5303C18.3246 12.6352 18.4582 12.7067 18.6037 12.7356C18.7492 12.7645 18.9 12.7497 19.037 12.6929C19.1741 12.6361 19.2912 12.54 19.3736 12.4167C19.456 12.2933 19.5 12.1483 19.5 12C19.5 11.8011 19.421 11.6103 19.2803 11.4697C19.1397 11.329 18.9489 11.25 18.75 11.25ZM15.75 18.75C15.6017 18.75 15.4567 18.794 15.3333 18.8764C15.21 18.9588 15.1139 19.0759 15.0571 19.213C15.0003 19.35 14.9855 19.5008 15.0144 19.6463C15.0434 19.7918 15.1148 19.9254 15.2197 20.0303C15.3246 20.1352 15.4582 20.2066 15.6037 20.2356C15.7492 20.2645 15.9 20.2497 16.037 20.1929C16.1741 20.1361 16.2912 20.04 16.3736 19.9167C16.456 19.7933 16.5 19.6483 16.5 19.5C16.5 19.3011 16.421 19.1103 16.2803 18.9697C16.1397 18.829 15.9489 18.75 15.75 18.75ZM15.75 15C15.6017 15 15.4567 15.044 15.3333 15.1264C15.21 15.2088 15.1139 15.3259 15.0571 15.463C15.0003 15.6 14.9855 15.7508 15.0144 15.8963C15.0434 16.0418 15.1148 16.1754 15.2197 16.2803C15.3246 16.3852 15.4582 16.4567 15.6037 16.4856C15.7492 16.5145 15.9 16.4997 16.037 16.4429C16.1741 16.3861 16.2912 16.29 16.3736 16.1667C16.456 16.0433 16.5 15.8983 16.5 15.75C16.5 15.5511 16.421 15.3603 16.2803 15.2197C16.1397 15.079 15.9489 15 15.75 15ZM15.75 11.25C15.6017 11.25 15.4567 11.294 15.3333 11.3764C15.21 11.4588 15.1139 11.5759 15.0571 11.713C15.0003 11.85 14.9855 12.0008 15.0144 12.1463C15.0434 12.2918 15.1148 12.4254 15.2197 12.5303C15.3246 12.6352 15.4582 12.7067 15.6037 12.7356C15.7492 12.7645 15.9 12.7497 16.037 12.6929C16.1741 12.6361 16.2912 12.54 16.3736 12.4167C16.456 12.2933 16.5 12.1483 16.5 12C16.5 11.8011 16.421 11.6103 16.2803 11.4697C16.1397 11.329 15.9489 11.25 15.75 11.25Z" fill="white" />
              </svg>
              <div><small>Business</small><br><small>Website</small></div>

            </label>
            <label class="option-card">
              <input type="radio" name="siteType">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20.772 10.155L19.404 6.051C19.2056 5.45348 18.8238 4.9337 18.3131 4.56551C17.8024 4.19732 17.1886 3.99944 16.559 4H7.441C6.81139 3.99944 6.19761 4.19732 5.68688 4.56551C5.17615 4.9337 4.79445 5.45348 4.596 6.051L3.228 10.155C2.86422 10.3072 2.55356 10.5636 2.33507 10.8918C2.11657 11.2201 2 11.6057 2 12V17C2 17.738 2.404 18.376 3 18.723V21C3 21.2652 3.10536 21.5196 3.29289 21.7071C3.48043 21.8946 3.73478 22 4 22H5C5.26522 22 5.51957 21.8946 5.70711 21.7071C5.89464 21.5196 6 21.2652 6 21V19H18V21C18 21.2652 18.1054 21.5196 18.2929 21.7071C18.4804 21.8946 18.7348 22 19 22H20C20.2652 22 20.5196 21.8946 20.7071 21.7071C20.8946 21.5196 21 21.2652 21 21V18.723C21.3034 18.549 21.5556 18.2981 21.7311 17.9956C21.9067 17.6932 21.9994 17.3497 22 17V12C22 11.6057 21.8834 11.2201 21.6649 10.8918C21.4464 10.5636 21.1358 10.3072 20.772 10.155ZM7.441 6H16.558C16.989 6 17.371 6.274 17.507 6.684L18.613 10H5.387L6.492 6.684C6.55835 6.4848 6.68572 6.31153 6.85605 6.18876C7.02638 6.06599 7.23104 5.99995 7.441 6ZM5.5 16C5.30295 15.9999 5.10785 15.9611 4.92582 15.8856C4.7438 15.8101 4.57842 15.6995 4.43913 15.5602C4.29984 15.4208 4.18937 15.2553 4.11403 15.0733C4.03868 14.8912 3.99993 14.696 4 14.499C4.00007 14.302 4.03894 14.1068 4.11441 13.9248C4.18988 13.7428 4.30046 13.5774 4.43984 13.4381C4.57922 13.2988 4.74467 13.1884 4.92675 13.113C5.10882 13.0377 5.30395 12.9989 5.501 12.999C5.89896 12.9991 6.28056 13.1573 6.56187 13.4388C6.84317 13.7203 7.00113 14.102 7.001 14.5C7.00087 14.898 6.84265 15.2796 6.56116 15.5609C6.27967 15.8422 5.89796 16.0001 5.5 16ZM18.5 16C18.303 15.9999 18.1078 15.9611 17.9258 15.8856C17.7438 15.8101 17.5784 15.6995 17.4391 15.5602C17.2998 15.4208 17.1894 15.2553 17.114 15.0733C17.0387 14.8912 16.9999 14.696 17 14.499C17.0001 14.302 17.0389 14.1068 17.1144 13.9248C17.1899 13.7428 17.3005 13.5774 17.4398 13.4381C17.5792 13.2988 17.7447 13.1884 17.9267 13.113C18.1088 13.0377 18.304 12.9989 18.501 12.999C18.899 12.9991 19.2806 13.1573 19.5619 13.4388C19.8432 13.7203 20.0011 14.102 20.001 14.5C20.0009 14.898 19.8427 15.2796 19.5612 15.5609C19.2797 15.8422 18.898 16.0001 18.5 16Z" fill="white" />
              </svg>
              <div><small>Car Rental</small><br><small>Website</small></div>
            </label>
            <label class="option-card">
              <input type="radio" name="siteType">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11 6H13V4H11V6ZM12 12C10.7333 12 9.525 11.7373 8.375 11.212C7.225 10.6867 6.1 10.0993 5 9.45V8C5 7.45 5.196 6.97933 5.588 6.588C5.98 6.19667 6.45067 6.00067 7 6H9V3C9 2.71667 9.096 2.47933 9.288 2.288C9.48 2.09667 9.71733 2.00067 10 2H14C14.2833 2 14.521 2.096 14.713 2.288C14.905 2.48 15.0007 2.71733 15 3V6H17C17.55 6 18.021 6.196 18.413 6.588C18.805 6.98 19.0007 7.45067 19 8V9.45C17.9 10.1 16.775 10.6877 15.625 11.213C14.475 11.7383 13.2667 12.0007 12 12ZM7 22V21C6.45 21 5.97933 20.8043 5.588 20.413C5.19667 20.0217 5.00067 19.5507 5 19V11.7C5.93333 12.2667 6.896 12.75 7.888 13.15C8.88 13.55 9.91733 13.8167 11 13.95V15H13V13.95C14.0833 13.8167 15.121 13.55 16.113 13.15C17.105 12.75 18.0673 12.2667 19 11.7V19C19 19.55 18.8043 20.021 18.413 20.413C18.0217 20.805 17.5507 21.0007 17 21V22H15V21H9V22H7Z" fill="white" />
              </svg>
              <div><small> Travel</small><br><small>Website</small></div>

            </label>

            <label class="option-card">
              <input type="radio" name="siteType">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11 6H13V4H11V6ZM12 12C10.7333 12 9.525 11.7373 8.375 11.212C7.225 10.6867 6.1 10.0993 5 9.45V8C5 7.45 5.196 6.97933 5.588 6.588C5.98 6.19667 6.45067 6.00067 7 6H9V3C9 2.71667 9.096 2.47933 9.288 2.288C9.48 2.09667 9.71733 2.00067 10 2H14C14.2833 2 14.521 2.096 14.713 2.288C14.905 2.48 15.0007 2.71733 15 3V6H17C17.55 6 18.021 6.196 18.413 6.588C18.805 6.98 19.0007 7.45067 19 8V9.45C17.9 10.1 16.775 10.6877 15.625 11.213C14.475 11.7383 13.2667 12.0007 12 12ZM7 22V21C6.45 21 5.97933 20.8043 5.588 20.413C5.19667 20.0217 5.00067 19.5507 5 19V11.7C5.93333 12.2667 6.896 12.75 7.888 13.15C8.88 13.55 9.91733 13.8167 11 13.95V15H13V13.95C14.0833 13.8167 15.121 13.55 16.113 13.15C17.105 12.75 18.0673 12.2667 19 11.7V19C19 19.55 18.8043 20.021 18.413 20.413C18.0217 20.805 17.5507 21.0007 17 21V22H15V21H9V22H7Z" fill="white" />
              </svg>
              <div><small> Travel</small><br><small>Website</small></div>
            </label>
            <label class="option-card">
              <input type="radio" name="siteType">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11 6H13V4H11V6ZM12 12C10.7333 12 9.525 11.7373 8.375 11.212C7.225 10.6867 6.1 10.0993 5 9.45V8C5 7.45 5.196 6.97933 5.588 6.588C5.98 6.19667 6.45067 6.00067 7 6H9V3C9 2.71667 9.096 2.47933 9.288 2.288C9.48 2.09667 9.71733 2.00067 10 2H14C14.2833 2 14.521 2.096 14.713 2.288C14.905 2.48 15.0007 2.71733 15 3V6H17C17.55 6 18.021 6.196 18.413 6.588C18.805 6.98 19.0007 7.45067 19 8V9.45C17.9 10.1 16.775 10.6877 15.625 11.213C14.475 11.7383 13.2667 12.0007 12 12ZM7 22V21C6.45 21 5.97933 20.8043 5.588 20.413C5.19667 20.0217 5.00067 19.5507 5 19V11.7C5.93333 12.2667 6.896 12.75 7.888 13.15C8.88 13.55 9.91733 13.8167 11 13.95V15H13V13.95C14.0833 13.8167 15.121 13.55 16.113 13.15C17.105 12.75 18.0673 12.2667 19 11.7V19C19 19.55 18.8043 20.021 18.413 20.413C18.0217 20.805 17.5507 21.0007 17 21V22H15V21H9V22H7Z" fill="white" />
              </svg>
              <div><small> Travel</small><br><small>Website</small></div>
            </label>
            <label class="option-card">
              <input type="radio" name="siteType">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11 6H13V4H11V6ZM12 12C10.7333 12 9.525 11.7373 8.375 11.212C7.225 10.6867 6.1 10.0993 5 9.45V8C5 7.45 5.196 6.97933 5.588 6.588C5.98 6.19667 6.45067 6.00067 7 6H9V3C9 2.71667 9.096 2.47933 9.288 2.288C9.48 2.09667 9.71733 2.00067 10 2H14C14.2833 2 14.521 2.096 14.713 2.288C14.905 2.48 15.0007 2.71733 15 3V6H17C17.55 6 18.021 6.196 18.413 6.588C18.805 6.98 19.0007 7.45067 19 8V9.45C17.9 10.1 16.775 10.6877 15.625 11.213C14.475 11.7383 13.2667 12.0007 12 12ZM7 22V21C6.45 21 5.97933 20.8043 5.588 20.413C5.19667 20.0217 5.00067 19.5507 5 19V11.7C5.93333 12.2667 6.896 12.75 7.888 13.15C8.88 13.55 9.91733 13.8167 11 13.95V15H13V13.95C14.0833 13.8167 15.121 13.55 16.113 13.15C17.105 12.75 18.0673 12.2667 19 11.7V19C19 19.55 18.8043 20.021 18.413 20.413C18.0217 20.805 17.5507 21.0007 17 21V22H15V21H9V22H7Z" fill="white" />
              </svg>
              <div><small> Travel</small><br><small>Website</small></div>
            </label>
            <label class="option-card">
              <input type="radio" name="siteType">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11 6H13V4H11V6ZM12 12C10.7333 12 9.525 11.7373 8.375 11.212C7.225 10.6867 6.1 10.0993 5 9.45V8C5 7.45 5.196 6.97933 5.588 6.588C5.98 6.19667 6.45067 6.00067 7 6H9V3C9 2.71667 9.096 2.47933 9.288 2.288C9.48 2.09667 9.71733 2.00067 10 2H14C14.2833 2 14.521 2.096 14.713 2.288C14.905 2.48 15.0007 2.71733 15 3V6H17C17.55 6 18.021 6.196 18.413 6.588C18.805 6.98 19.0007 7.45067 19 8V9.45C17.9 10.1 16.775 10.6877 15.625 11.213C14.475 11.7383 13.2667 12.0007 12 12ZM7 22V21C6.45 21 5.97933 20.8043 5.588 20.413C5.19667 20.0217 5.00067 19.5507 5 19V11.7C5.93333 12.2667 6.896 12.75 7.888 13.15C8.88 13.55 9.91733 13.8167 11 13.95V15H13V13.95C14.0833 13.8167 15.121 13.55 16.113 13.15C17.105 12.75 18.0673 12.2667 19 11.7V19C19 19.55 18.8043 20.021 18.413 20.413C18.0217 20.805 17.5507 21.0007 17 21V22H15V21H9V22H7Z" fill="white" />
              </svg>
              <div><small> Travel</small><br><small>Website</small></div>
            </label>
          </div>
        </div>

        <!-- FONT -->
        <!-- <div class="settings-block">
          <div class="block-title">Select Font Family</div>
          <div class="row g-3">
            <div class="col-6">
              <label class="form-label">Heading</label>
              <select class="form-select dark-select"></select> <i class="fa-solid fa-angle-down"></i>
>
                <option>Special Elite</option>
                <option>Montserrat</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label">Body</label>
              <select class="form-select dark-select">
                <option>Poppins</option>
                <option>Inter</option>
              </select>
            </div>
          </div>
        </div> -->

        <div class="settings-block">
          <div class="block-title">Select Font Family</div>

          <div class="row g-3">
            <!-- Heading -->
            <div class="col-6">
              <label class="form-label">Heading</label>

              <div class="select-wrapper">
                <select class="form-select dark-select">
                  <option>Special Elite</option>
                  <option>Montserrat</option>
                </select>
                <i class="fa-solid fa-angle-down select-icon"></i>
              </div>
            </div>

            <!-- Body -->
            <div class="col-6">
              <label class="form-label">Body</label>

              <div class="select-wrapper">
                <select class="form-select dark-select">
                  <option>Poppins</option>
                  <option>Inter</option>
                </select>
                <i class="fa-solid fa-angle-down select-icon"></i>
              </div>
            </div>
          </div>
        </div>


        <!-- COLORS -->
        <div class="settings-block">
          <div class="block-title">Select Color</div>
          <div class="color-row">

            <div class="color-item active">
              <div>Primary Color</div>
              <div style="display: flex;flex-direction:row-reverse;gap:10px;"><span>#EF4444</span>
                <div class="color-dot" style="background:#EF4444"></div>
              </div>

            </div>
            <div class="color-item">

              <div>Secondary Color</div>
              <div style="display: flex;flex-direction:row-reverse;gap:10px;"><span>#44E4EF</span>
                <div class="color-dot" style="background:#44E4EF"></div>
              </div>

            </div>
            <div class="color-item">
              <div>Neutral Color</div>
              <div style="display: flex;flex-direction:row-reverse;gap:10px;"><span>#FFFFFF</span>
                <div class="color-dot" style="background:#FFFFFF"></div>
              </div>

            </div>
          </div>
        </div>

        <!-- PAGES -->
        <!-- <div class="settings-block">
            <div class="block-title">Site Pages</div>
            <div class="row g-3">
              <div class="col-4"><label class="page-chip"><input type="radio"> Home</label></div>
              <div class="col-4"><label class="page-chip"><input type="radio"> About</label></div>
              <div class="col-4"><label class="page-chip"><input type="radio"> Services</label></div>
              <div class="col-4"><label class="page-chip"><input type="radio"> Products</label></div>
              <div class="col-4"><label class="page-chip"><input type="radio"> Home</label></div>
              <div class="col-4"><label class="page-chip"><input type="radio"> About</label></div>
              <div class="col-6"><label class="page-chip"><input type="radio"> Services</label></div>
              <div class="col-6"><label class="page-chip"><input type="radio"> Products</label></div>
            </div>
          </div> -->

        <div class="settings-block">
          <div class="block-title">Site Pages</div>

          <div class="pages-scroll-x sp">
            <div class="pages-grid">

              <!-- ===== SET 1 ===== -->
              <label class="page-chip"><input type="radio">Home</label>
              <label class="page-chip"><input type="radio">About</label>
              <label class="page-chip"><input type="radio">Service details</label>

              <label class="page-chip"><input type="radio">Products</label>
              <label class="page-chip"><input type="radio">Cart</label>
              <label class="page-chip"><input type="radio">Checkout</label>

              <label class="page-chip"><input type="radio">Services</label>
              <label class="page-chip"><input type="radio">Products</label>
              <label class="page-chip"><input type="radio">Blog details</label>

              <!-- ===== SET 2 (REPEAT SAME STRUCTURE) ===== -->
              <label class="page-chip"><input type="radio">Home</label>
              <label class="page-chip"><input type="radio">About</label>
              <label class="page-chip"><input type="radio">Service details</label>

              <label class="page-chip"><input type="radio">Products</label>
              <label class="page-chip"><input type="radio">Cart</label>
              <label class="page-chip"><input type="radio">Checkout</label>

              <label class="page-chip"><input type="radio">Services</label>
              <label class="page-chip"><input type="radio">Products</label>
              <label class="page-chip"><input type="radio">Blog details</label>

            </div>
          </div>
        </div>

      </div>

      <!-- RIGHT -->
      <div class="col-lg-6">
        <div class="preview-panel">
          <div class="preview-box">
            <img src="images/siteset.png" class="img-fluid mb-4">
            <h3 class="preview-title">Customize Your Site</h3>
            <p class="preview-desc">
              Please start by selecting your desired Select Type, Font Family, and Color from the options on the left.
            </p>
          </div>
          <!-- <button class="generate-btn w-100">⚡ Generate Website</button> -->
        </div>
        <div>
          <button class="generate-btn w-100"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M13.2499 5.61406H9.8077L12.903 1.70312C12.9671 1.62031 12.9093 1.5 12.8046 1.5H6.81239C6.76864 1.5 6.72645 1.52344 6.70458 1.5625L2.65614 8.55469C2.6077 8.6375 2.66707 8.74219 2.76395 8.74219H5.48895L4.09207 14.3297C4.06239 14.4516 4.20926 14.5375 4.29989 14.45L13.3358 5.82812C13.4171 5.75156 13.3624 5.61406 13.2499 5.61406Z" fill="white" />
            </svg>
            Generate Website</button>
        </div>
      </div>

    </div>
  </div>

  </div>
</section>

<script>
  // Select Type
  document.querySelectorAll('.option-card').forEach(card => {
    card.onclick = () => {
      document.querySelectorAll('.option-card').forEach(c => c.classList.remove('active'));
      card.classList.add('active');
    }
  });

  // Colors
  document.querySelectorAll('.color-item').forEach(item => {
    item.onclick = () => {
      document.querySelectorAll('.color-item').forEach(i => i.classList.remove('active'));
      item.classList.add('active');
    }
  });
</script>

<div style="height:60px; width:100%; background: #000; "></div>

<!-- creation seciton 123-->
<section class="creations-section">

  <!-- HEADER -->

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

<div style="height:60px; width:100%; background: #000; "></div>
<!-- feature section -->

<section class="feature-section">
  <div class="container-fluid ">

    <!-- Header -->
    <div class="work-header">
      <span class="work-label">CORE FEATURE</span>

      <h1 class="work-title">Powerful Features Built for Every Creator</h1>

      <p class="work-desc">
        Everything you need to build, customize, and launch professional websites faster with AI—no coding required.
      </p>
    </div>


    <!-- Feature Box -->
    <div class="feature-box mx-auto">
      <div class="row g-4 align-items-center">

        <!-- LEFT : Timeline -->
        <div class="col-lg-6">
          <div class="timeline">

            <div class="timeline-item">
              <span class="step text-white" style="width:60px;">&nbsp;01&nbsp;&nbsp;&nbsp;|&nbsp;</span>
              <div>
                <h5>AI Site Builder</h5>
                <p>Generate and customize sites with advanced AI – no coding required.</p>
              </div>
            </div>

            <div class="timeline-item">
              <span class="step text-white" style="width:60px;">&nbsp;02&nbsp;&nbsp;|&nbsp;</span>
              <div>
                <h5>Zero Coding</h5>
                <p>Build and develop visually without thinking a single line of code.</p>
              </div>
            </div>

            <div class="timeline-item">
              <span class="step text-white" style="width:60px;">&nbsp;03&nbsp;&nbsp;|&nbsp;</span>
              <div>
                <h5>Custom Section</h5>
                <p>Choose from a library of professionally designed sections.</p>
              </div>
            </div>

            <div class="timeline-item">
              <span class="step text-white" style="width:60px;">&nbsp;04&nbsp;&nbsp;|&nbsp;</span>
              <div>
                <h5>Fast Deployment</h5>
                <p>Publish your site instantly with a single click.</p>
              </div>
            </div>

          </div>
        </div>

        <!-- RIGHT : Image -->
        <div class="col-lg-6">
          <div class="feature-image">
            <img src="images/feature-site.png" alt="Feature UI" class="img-fluid">
          </div>
        </div>

      </div>
    </div>

  </div>
</section>

<div style="height:60px; width:100%; background: #000; "></div>

<!-- work section -->
<section class="work-section">
  <div class="work-container">
    <!-- HEADER -->
    <div class="work-header">
      <span class="work-label">HOW IT WORKS</span>

      <h1 class="work-title">Launch Your Website in Minutes</h1>

      <p class="work-desc">
        Get started in three simple steps—sign up, customize your site, and generate instantly.
        Our AI-powered no-code tools make the process fast, smooth, and effortless.
      </p>
      <div class="left-glow"></div>
    </div>

    <!-- CARDS -->
    <div class="work-cards">
      <!-- Card 1 -->
      <div class="work-card dark card-1">
        <div class="card-icon">
          <svg width="60" height="60" viewBox="0 0 76 76" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="76" height="76" rx="12" fill="url(#paint0_linear_213_3277)" />
            <path d="M25.5419 27.1663C25.5419 23.8622 26.8545 20.6934 29.1908 18.357C31.5272 16.0206 34.6961 14.708 38.0002 14.708C41.3044 14.708 44.4732 16.0206 46.8096 18.357C49.146 20.6934 50.4586 23.8622 50.4586 27.1663C50.4586 30.4705 49.146 33.6393 46.8096 35.9757C44.4732 38.3121 41.3044 39.6247 38.0002 39.6247C34.6961 39.6247 31.5272 38.3121 29.1908 35.9757C26.8545 33.6393 25.5419 30.4705 25.5419 27.1663ZM37.5626 42.8985C37.6558 42.8844 37.7499 42.8765 37.8442 42.8747H38.1562C38.2516 42.8747 38.3454 42.8826 38.4379 42.8985L54.2437 45.6783L54.3261 45.6957C57.2381 46.3673 60.3667 48.2155 60.9756 51.8057L60.9842 51.8685L61.2312 53.7687V53.773C61.8032 58.1258 58.3517 61.2913 54.2762 61.2913C54.1863 61.2897 54.0966 61.2825 54.0076 61.2697H21.7242C17.6487 61.2697 14.1951 58.102 14.7692 53.747L15.0162 51.8642L15.0271 51.7992C15.6337 48.274 18.7884 46.3218 21.6939 45.6913L21.7567 45.6783L37.5626 42.8985Z" fill="white" />
            <defs>
              <linearGradient id="paint0_linear_213_3277" x1="0" y1="0" x2="87.9481" y2="18.1711" gradientUnits="userSpaceOnUse">
                <stop stop-color="#93C3FD" />
                <stop offset="0.458904" stop-color="#7D86ED" />
                <stop offset="1" stop-color="#5B63ED" />
              </linearGradient>
            </defs>
          </svg>

        </div>
        <h3 class="title1">Sign Up</h3>
        <p>Create your account in seconds and access all the tools you need to start building.</p>
        <a href="#">Register Now →</a>
      </div>

      <!-- Arrow -->
      <div class="work-arrow">

        <svg width="80" height="53" viewBox="0 0 99 53" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M94.7156 52.6853C95.2485 52.8304 95.7981 52.5161 95.9432 51.9832L98.308 43.2994C98.4531 42.7665 98.1388 42.2169 97.6059 42.0718C97.073 41.9267 96.5234 42.241 96.3783 42.7739L94.2763 50.4928L86.5574 48.3907C86.0245 48.2456 85.4749 48.56 85.3297 49.0929C85.1846 49.6257 85.499 50.1754 86.0318 50.3205L94.7156 52.6853ZM59.6869 11.4112L59.1802 12.2734L59.6869 11.4112ZM0.0481929 1.10246C0.0962506 2.10131 0.0962362 2.10131 0.0962236 2.10131C0.0962207 2.10131 0.0962092 2.10131 0.0962035 2.10131C0.096194 2.10131 0.0961886 2.10131 0.09619 2.10131C0.0961909 2.10131 0.0962137 2.10131 0.0962582 2.10131C0.0963471 2.1013 0.0965222 2.10129 0.0967833 2.10128C0.0973064 2.10125 0.0981725 2.10121 0.0993825 2.10116C0.101803 2.10104 0.105593 2.10087 0.110744 2.10063C0.121045 2.10015 0.136784 2.09944 0.157863 2.09851C0.200022 2.09666 0.263542 2.09395 0.347648 2.09061C0.51586 2.08392 0.7664 2.0747 1.09306 2.06466L1.06235 1.06513L1.03163 0.0656023C0.698751 0.0758325 0.442213 0.0852723 0.268235 0.0921848C0.181244 0.0956414 0.114889 0.0984678 0.0699478 0.100445C0.0474775 0.101433 0.0303597 0.10221 0.0186918 0.102748C0.0128574 0.103017 0.00838661 0.103225 0.00528918 0.103372C0.00374141 0.103444 0.00253628 0.103502 0.00167664 0.103542C0.00124635 0.103564 0.000903126 0.10358 0.000646182 0.103592C0.000517262 0.103599 0.000411033 0.103603 0.0003257 0.103607C0.000282585 0.10361 0.000245368 0.103612 0.000214047 0.103612C0.000198413 0.103612 0.000177987 0.103615 0.000170143 0.103615C0.000151666 0.103616 0.000135138 0.103615 0.0481929 1.10246ZM3.08621 1.01923L3.10178 2.01911C3.70398 2.00973 4.38755 2.00258 5.14411 2.00001L5.14071 1.00001L5.1373 1.84623e-05C4.37226 0.00262509 3.68057 0.00985166 3.07063 0.0193533L3.08621 1.01923ZM7.16843 1.00429L7.16092 2.00426C7.80386 2.00909 8.48276 2.01745 9.19425 2.03029L9.21228 1.03045L9.23032 0.0306123C8.51157 0.0176465 7.82565 0.00919641 7.17594 0.00431646L7.16843 1.00429ZM11.2573 1.07793L11.2289 2.07753C11.8853 2.09616 12.5632 2.11868 13.2605 2.14567L13.2991 1.14642L13.3378 0.147168C12.6334 0.119904 11.9487 0.0971565 11.2857 0.078336L11.2573 1.07793ZM15.3375 1.2359L15.2884 2.2347C15.9498 2.26719 16.6253 2.30377 17.3135 2.34488L17.3732 1.34666L17.4328 0.348435C16.7373 0.306894 16.0547 0.26993 15.3866 0.237108L15.3375 1.2359ZM19.407 1.47917L19.3365 2.47668C20.0011 2.52362 20.6754 2.57486 21.3581 2.63077L21.4397 1.6341L21.5213 0.63744C20.8309 0.580907 20.1492 0.529097 19.4775 0.481652L19.407 1.47917ZM23.4714 1.81228L23.3783 2.80793C24.0449 2.87031 24.7181 2.93726 25.3968 3.00907L25.502 2.01462L25.6073 1.02017C24.9203 0.947488 24.239 0.879744 23.5646 0.816628L23.4714 1.81228ZM27.5309 2.24217L27.4132 3.23521C28.0804 3.31436 28.7518 3.39836 29.4263 3.48747L29.5572 2.49609L29.6882 1.5047C29.0047 1.41439 28.3245 1.3293 27.6487 1.24914L27.5309 2.24217ZM31.5785 2.77742L31.4336 3.76687C32.0987 3.86424 32.7657 3.96676 33.4338 4.07469L33.5933 3.08749L33.7528 2.10029C33.0746 1.99073 32.3978 1.88671 31.7233 1.78797L31.5785 2.77742ZM35.6047 3.42851L35.4297 4.41309C36.0932 4.531 36.7567 4.65448 37.4194 4.78377L37.6109 3.80227L37.8024 2.82077C37.1283 2.68927 36.4538 2.56375 35.7797 2.44394L35.6047 3.42851ZM39.6101 4.21071L39.401 5.18861C40.0602 5.32954 40.7177 5.47649 41.3724 5.62972L41.6003 4.65603L41.8281 3.68233C41.1604 3.52607 40.4904 3.37632 39.8191 3.2328L39.6101 4.21071ZM43.5825 5.1414L43.3344 6.11014C43.9884 6.27759 44.6386 6.45164 45.2842 6.63255L45.554 5.66964L45.8238 4.70673C45.1632 4.52162 44.4985 4.34368 43.8306 4.17265L43.5825 5.1414ZM47.5121 6.24392L47.2188 7.19993C47.8637 7.3978 48.5028 7.60296 49.1351 7.81566L49.4539 6.86784L49.7727 5.92003C49.1228 5.70141 48.4667 5.4908 47.8055 5.28791L47.5121 6.24392ZM51.3761 7.54548L51.0296 8.48353C51.6619 8.71711 52.286 8.95881 52.9009 9.20889L53.2776 8.28257L53.6544 7.35625C53.0186 7.09767 52.3743 6.84818 51.7226 6.60744L51.3761 7.54548ZM55.1554 9.08523L54.7456 9.9974C55.3601 10.2735 55.9635 10.5587 56.5547 10.8533L57.0007 9.95828L57.4467 9.06325C56.8305 8.75616 56.2029 8.45956 55.5652 8.17306L55.1554 9.08523ZM58.8066 10.9083L58.321 11.7825C58.611 11.9436 58.8975 12.1072 59.1802 12.2734L59.6869 11.4112L60.1936 10.5491C59.8965 10.3745 59.596 10.2029 59.2923 10.0341L58.8066 10.9083ZM59.6869 11.4112L59.1802 12.2734C59.4477 12.4306 59.7151 12.5919 59.9822 12.7572L60.5085 11.9069L61.0347 11.0566C60.7549 10.8834 60.4746 10.7142 60.1936 10.5491L59.6869 11.4112ZM62.1282 12.958L61.5668 13.7855C62.0838 14.1363 62.5995 14.5009 63.1136 14.8785L63.7055 14.0724L64.2973 13.2664C63.7642 12.8749 63.2282 12.4959 62.6897 12.1305L62.1282 12.958ZM65.2428 15.2418L64.6245 16.0277C65.1189 16.4167 65.6113 16.8165 66.1013 17.2263L66.7428 16.4592L67.3843 15.692C66.8797 15.2701 66.3719 14.8577 65.8611 14.4559L65.2428 15.2418ZM68.2077 17.7186L67.5458 18.4682C68.0193 18.8864 68.4902 19.313 68.9582 19.7471L69.6382 19.0139L70.3183 18.2808C69.8389 17.8361 69.3559 17.3985 68.8696 16.9691L68.2077 17.7186ZM71.0382 20.3424L70.3419 21.0602C70.7977 21.5023 71.2501 21.9507 71.699 22.4044L72.4099 21.7011L73.1208 20.9978C72.6626 20.5347 72.2004 20.0767 71.7345 19.6247L71.0382 20.3424ZM73.7549 23.0869L73.0308 23.7766C73.4706 24.2384 73.9065 24.7044 74.3383 25.174L75.0744 24.4971L75.8105 23.8202C75.3711 23.3424 74.9272 22.8677 74.479 22.3972L73.7549 23.0869ZM76.3695 25.9291L75.6225 26.5939C76.0477 27.0718 76.4684 27.5522 76.8842 28.0342L77.6414 27.381L78.3985 26.7277C77.9763 26.2383 77.5489 25.7502 77.1166 25.2644L76.3695 25.9291ZM78.8915 28.8514L78.1251 29.4937C78.5379 29.9864 78.9454 30.4796 79.3471 30.9725L80.1222 30.3407L80.8973 29.7089C80.4901 29.2092 80.0768 28.709 79.658 28.2092L78.8915 28.8514ZM81.3332 31.8462L80.55 32.468C80.9513 32.9734 81.3462 33.4774 81.7344 33.9788L82.5251 33.3666L83.3158 32.7544C82.9229 32.2468 82.5229 31.7364 82.1164 31.2244L81.3332 31.8462ZM83.6986 34.901L82.9008 35.5039C83.2917 36.0212 83.6749 36.5345 84.0498 37.0424L84.8544 36.4486L85.6589 35.8547C85.2797 35.3409 84.8921 34.8216 84.4965 34.2981L83.6986 34.901ZM85.9929 38.0087L85.182 38.5939C85.5639 39.1231 85.936 39.6449 86.2977 40.1576L87.1148 39.581L87.9318 39.0045C87.5662 38.4862 87.19 37.9588 86.8039 37.4236L85.9929 38.0087ZM88.2201 41.1648L87.3972 41.7329C87.7715 42.2751 88.1326 42.8044 88.48 43.3187L89.3087 42.759L90.1374 42.1992C89.7863 41.6795 89.4214 41.1447 89.0431 40.5967L88.2201 41.1648ZM90.3787 44.3607L89.5444 44.912C89.9148 45.4726 90.2655 46.0097 90.5953 46.5203L91.4353 45.9776L92.2752 45.435C91.9418 44.9189 91.5874 44.3759 91.213 43.8094L90.3787 44.3607ZM92.4782 47.611L91.6324 48.1446C92.0117 48.7457 92.351 49.2918 92.6478 49.7749L93.4998 49.2513L94.3518 48.7277C94.051 48.2383 93.7076 47.6856 93.324 47.0775L92.4782 47.611ZM94.4962 50.8982L93.6366 51.4091C93.7933 51.6728 93.9123 51.8758 93.9919 52.0124C94.0317 52.0807 94.0616 52.1324 94.0814 52.1667C94.0913 52.1839 94.0987 52.1967 94.1035 52.2051C94.106 52.2093 94.1077 52.2124 94.1089 52.2143C94.1094 52.2153 94.1098 52.216 94.1101 52.2165C94.1102 52.2167 94.1103 52.2168 94.1103 52.2169C94.1103 52.2169 94.1103 52.2169 94.1103 52.2169C94.1103 52.2169 94.1103 52.2169 94.1103 52.2169C94.1103 52.2169 94.1103 52.2169 94.1103 52.2169C94.1103 52.2169 94.1103 52.2169 94.9784 51.7204C95.8464 51.224 95.8464 51.2239 95.8464 51.2239C95.8464 51.2239 95.8464 51.2239 95.8464 51.2239C95.8464 51.2239 95.8463 51.2238 95.8463 51.2238C95.8463 51.2237 95.8462 51.2236 95.8462 51.2235C95.8461 51.2233 95.8459 51.223 95.8457 51.2227C95.8453 51.222 95.8447 51.221 95.844 51.2197C95.8425 51.2172 95.8404 51.2135 95.8377 51.2088C95.8322 51.1992 95.8242 51.1853 95.8136 51.1669C95.7925 51.1303 95.7612 51.0763 95.72 51.0056C95.6376 50.8642 95.5156 50.6561 95.3558 50.3873L94.4962 50.8982Z" fill="white" />
        </svg>

      </div>
      <!-- Card 2 -->
      <div class="work-card light card-2">
        <div class="card-icon">
          <svg width="60" height="60" viewBox="0 0 76 76" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="76" height="76" rx="12" fill="url(#paint0_linear_213_3289)" />
            <path d="M56.9585 22.833H50.4585" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M41.792 18.5V27.1667" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M41.7918 22.833H17.9585" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M26.6252 38H17.9585" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M35.292 33.667V42.3337" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M59.1253 38H35.292" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M56.9585 53.167H50.4585" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M41.792 48.833V57.4997" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M41.7918 53.167H17.9585" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <defs>
              <linearGradient id="paint0_linear_213_3289" x1="0" y1="0" x2="87.9481" y2="18.1711" gradientUnits="userSpaceOnUse">
                <stop stop-color="#93C3FD" />
                <stop offset="0.458904" stop-color="#7D86ED" />
                <stop offset="1" stop-color="#5B63ED" />
              </linearGradient>
            </defs>
          </svg>

        </div>
        <h3 class="title1">Config Sites</h3>
        <p>Set up your site preferences, core pages, and essential details with guided options.</p>
        <a href="#">Generate Now →</a>
      </div>

      <!-- Arrow -->
      <div class="work-arrow1">

        <svg width="80" height="53" viewBox="0 0 99 53" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M94.7156 0.0354232C95.2485 -0.109695 95.7981 0.204647 95.9432 0.737526L98.308 9.42129C98.4531 9.95416 98.1388 10.5038 97.6059 10.6489C97.073 10.794 96.5234 10.4797 96.3783 9.9468L94.2763 2.2279L86.5574 4.32995C86.0245 4.47507 85.4749 4.16072 85.3297 3.62785C85.1846 3.09497 85.499 2.54535 86.0318 2.40023L94.7156 0.0354232ZM59.6869 41.3095L59.1802 40.4473L59.6869 41.3095ZM0.0481929 51.6182C0.0962506 50.6194 0.0962362 50.6194 0.0962236 50.6194C0.0962207 50.6194 0.0962092 50.6194 0.0962035 50.6194C0.096194 50.6194 0.0961886 50.6194 0.09619 50.6194C0.0961909 50.6194 0.0962137 50.6194 0.0962582 50.6194C0.0963471 50.6194 0.0965222 50.6194 0.0967833 50.6194C0.0973064 50.6194 0.0981725 50.6195 0.0993825 50.6195C0.101803 50.6197 0.105593 50.6198 0.110744 50.6201C0.121045 50.6205 0.136784 50.6213 0.157863 50.6222C0.200022 50.624 0.263542 50.6268 0.347648 50.6301C0.51586 50.6368 0.7664 50.646 1.09306 50.656L1.06235 51.6556L1.03163 52.6551C0.698751 52.6449 0.442213 52.6354 0.268235 52.6285C0.181244 52.6251 0.114889 52.6222 0.0699478 52.6203C0.0474775 52.6193 0.0303597 52.6185 0.0186918 52.618C0.0128574 52.6177 0.00838661 52.6175 0.00528918 52.6173C0.00374141 52.6173 0.00253628 52.6172 0.00167664 52.6172C0.00124635 52.6171 0.000903126 52.6171 0.000646182 52.6171C0.000517262 52.6171 0.000411033 52.6171 0.0003257 52.6171C0.000282585 52.6171 0.000245368 52.6171 0.000214047 52.6171C0.000198413 52.6171 0.000177987 52.6171 0.000170143 52.6171C0.000151666 52.6171 0.000135138 52.6171 0.0481929 51.6182ZM3.08621 51.7015L3.10178 50.7016C3.70398 50.711 4.38755 50.7181 5.14411 50.7207L5.14071 51.7207L5.1373 52.7207C4.37226 52.7181 3.68057 52.7109 3.07063 52.7013L3.08621 51.7015ZM7.16843 51.7164L7.16092 50.7164C7.80386 50.7116 8.48276 50.7033 9.19425 50.6904L9.21228 51.6903L9.23032 52.6901C8.51157 52.7031 7.82565 52.7115 7.17594 52.7164L7.16843 51.7164ZM11.2573 51.6428L11.2289 50.6432C11.8853 50.6245 12.5632 50.602 13.2605 50.575L13.2991 51.5743L13.3378 52.5735C12.6334 52.6008 11.9487 52.6235 11.2857 52.6424L11.2573 51.6428ZM15.3375 51.4848L15.2884 50.486C15.9498 50.4535 16.6253 50.4169 17.3135 50.3758L17.3732 51.374L17.4328 52.3723C16.7373 52.4138 16.0547 52.4508 15.3866 52.4836L15.3375 51.4848ZM19.407 51.2415L19.3365 50.244C20.0011 50.1971 20.6754 50.1458 21.3581 50.0899L21.4397 51.0866L21.5213 52.0833C20.8309 52.1398 20.1492 52.1916 19.4775 52.2391L19.407 51.2415ZM23.4714 50.9084L23.3783 49.9128C24.0449 49.8504 24.7181 49.7834 25.3968 49.7116L25.502 50.7061L25.6073 51.7005C24.9203 51.7732 24.239 51.841 23.5646 51.9041L23.4714 50.9084ZM27.5309 50.4785L27.4132 49.4855C28.0804 49.4063 28.7518 49.3223 29.4263 49.2332L29.5572 50.2246L29.6882 51.216C29.0047 51.3063 28.3245 51.3914 27.6487 51.4716L27.5309 50.4785ZM31.5785 49.9433L31.4336 48.9538C32.0987 48.8565 32.7657 48.7539 33.4338 48.646L33.5933 49.6332L33.7528 50.6204C33.0746 50.73 32.3978 50.834 31.7233 50.9327L31.5785 49.9433ZM35.6047 49.2922L35.4297 48.3076C36.0932 48.1897 36.7567 48.0662 37.4194 47.9369L37.6109 48.9184L37.8024 49.8999C37.1283 50.0314 36.4538 50.157 35.7797 50.2768L35.6047 49.2922ZM39.6101 48.51L39.401 47.5321C40.0602 47.3912 40.7177 47.2442 41.3724 47.091L41.6003 48.0647L41.8281 49.0384C41.1604 49.1946 40.4904 49.3444 39.8191 49.4879L39.6101 48.51ZM43.5825 47.5793L43.3344 46.6106C43.9884 46.4431 44.6386 46.2691 45.2842 46.0882L45.554 47.0511L45.8238 48.014C45.1632 48.1991 44.4985 48.377 43.8306 48.548L43.5825 47.5793ZM47.5121 46.4768L47.2188 45.5208C47.8637 45.3229 48.5028 45.1177 49.1351 44.905L49.4539 45.8529L49.7727 46.8007C49.1228 47.0193 48.4667 47.2299 47.8055 47.4328L47.5121 46.4768ZM51.3761 45.1752L51.0296 44.2372C51.6619 44.0036 52.286 43.7619 52.9009 43.5118L53.2776 44.4381L53.6544 45.3645C53.0186 45.623 52.3743 45.8725 51.7226 46.1133L51.3761 45.1752ZM55.1554 43.6355L54.7456 42.7233C55.3601 42.4472 55.9635 42.162 56.5547 41.8674L57.0007 42.7624L57.4467 43.6575C56.8305 43.9645 56.2029 44.2611 55.5652 44.5476L55.1554 43.6355ZM58.8066 41.8124L58.321 40.9382C58.611 40.7771 58.8975 40.6135 59.1802 40.4473L59.6869 41.3095L60.1936 42.1716C59.8965 42.3462 59.596 42.5178 59.2923 42.6866L58.8066 41.8124ZM59.6869 41.3095L59.1802 40.4473C59.4477 40.2901 59.7151 40.1288 59.9822 39.9635L60.5085 40.8138L61.0347 41.6641C60.7549 41.8373 60.4746 42.0065 60.1936 42.1716L59.6869 41.3095ZM62.1282 39.7627L61.5668 38.9352C62.0838 38.5844 62.5995 38.2198 63.1136 37.8422L63.7055 38.6483L64.2973 39.4543C63.7642 39.8458 63.2282 40.2248 62.6897 40.5902L62.1282 39.7627ZM65.2428 37.4789L64.6245 36.693C65.1189 36.304 65.6113 35.9042 66.1013 35.4944L66.7428 36.2615L67.3843 37.0287C66.8797 37.4506 66.3719 37.863 65.8611 38.2648L65.2428 37.4789ZM68.2077 35.0021L67.5458 34.2525C68.0193 33.8343 68.4902 33.4077 68.9582 32.9736L69.6382 33.7068L70.3183 34.4399C69.8389 34.8846 69.3559 35.3222 68.8696 35.7516L68.2077 35.0021ZM71.0382 32.3783L70.3419 31.6605C70.7977 31.2184 71.2501 30.77 71.699 30.3163L72.4099 31.0196L73.1208 31.7229C72.6626 32.186 72.2004 32.644 71.7345 33.096L71.0382 32.3783ZM73.7549 29.6338L73.0308 28.9441C73.4706 28.4823 73.9065 28.0163 74.3383 27.5467L75.0744 28.2236L75.8105 28.9005C75.3711 29.3783 74.9272 29.853 74.479 30.3235L73.7549 29.6338ZM76.3695 26.7916L75.6225 26.1268C76.0477 25.6489 76.4684 25.1685 76.8842 24.6865L77.6414 25.3397L78.3985 25.993C77.9763 26.4824 77.5489 26.9705 77.1166 27.4563L76.3695 26.7916ZM78.8915 23.8693L78.1251 23.227C78.5379 22.7343 78.9454 22.2411 79.3471 21.7482L80.1222 22.38L80.8973 23.0118C80.4901 23.5115 80.0768 24.0117 79.658 24.5115L78.8915 23.8693ZM81.3332 20.8745L80.55 20.2528C80.9513 19.7473 81.3462 19.2433 81.7344 18.7419L82.5251 19.3541L83.3158 19.9663C82.9229 20.4739 82.5229 20.9843 82.1164 21.4963L81.3332 20.8745ZM83.6986 17.8197L82.9008 17.2168C83.2917 16.6995 83.6749 16.1862 84.0498 15.6783L84.8544 16.2721L85.6589 16.866C85.2797 17.3798 84.8921 17.8991 84.4965 18.4226L83.6986 17.8197ZM85.9929 14.712L85.182 14.1269C85.5639 13.5976 85.936 13.0758 86.2977 12.5632L87.1148 13.1397L87.9318 13.7163C87.5662 14.2345 87.19 14.7619 86.8039 15.2971L85.9929 14.712ZM88.2201 11.5559L87.3972 10.9878C87.7715 10.4456 88.1326 9.91632 88.48 9.40204L89.3087 9.96175L90.1374 10.5215C89.7863 11.0412 89.4214 11.576 89.0431 12.124L88.2201 11.5559ZM90.3787 8.36003L89.5444 7.80875C89.9148 7.24815 90.2655 6.71097 90.5953 6.20044L91.4353 6.74309L92.2752 7.28575C91.9418 7.80183 91.5874 8.34477 91.213 8.91131L90.3787 8.36003ZM92.4782 5.10966L91.6324 4.5761C92.0117 3.97497 92.351 3.42891 92.6478 2.94584L93.4998 3.4694L94.3518 3.99296C94.051 4.48241 93.7076 5.03514 93.324 5.64322L92.4782 5.10966ZM94.4962 1.82249L93.6366 1.31159C93.7933 1.04791 93.9123 0.844854 93.9919 0.708265C94.0317 0.639974 94.0616 0.588302 94.0814 0.553984C94.0913 0.536822 94.0987 0.524002 94.1035 0.51561C94.106 0.511414 94.1077 0.508326 94.1089 0.506358C94.1094 0.505372 94.1098 0.504669 94.1101 0.504246C94.1102 0.504035 94.1103 0.503893 94.1103 0.503822C94.1103 0.503785 94.1103 0.503768 94.1103 0.503768C94.1103 0.503768 94.1103 0.503769 94.1103 0.503778C94.1103 0.503785 94.1103 0.503794 94.1103 0.503795C94.1103 0.503808 94.1103 0.503818 94.9784 1.00028C95.8464 1.49675 95.8464 1.49676 95.8464 1.49678C95.8464 1.49678 95.8464 1.4968 95.8464 1.49681C95.8464 1.49684 95.8463 1.49687 95.8463 1.49691C95.8463 1.49698 95.8462 1.49706 95.8462 1.49717C95.8461 1.49738 95.8459 1.49766 95.8457 1.49802C95.8453 1.49872 95.8447 1.49971 95.844 1.50097C95.8425 1.50351 95.8404 1.50717 95.8377 1.51193C95.8322 1.52147 95.8242 1.53543 95.8136 1.55376C95.7925 1.59039 95.7612 1.64443 95.72 1.71512C95.6376 1.85651 95.5156 2.06456 95.3558 2.33339L94.4962 1.82249Z" fill="white" />
        </svg>
      </div>

      <!-- Card 3 -->
      <div class="work-card dark card-3">
        <div class="card-icon">
          <svg width="60" height="60" viewBox="0 0 76 76" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="76" height="76" rx="12" fill="url(#paint0_linear_213_3311)" />
            <g clip-path="url(#clip0_213_3311)">
              <path d="M36.8854 32.3028C37.2429 31.2303 38.7574 31.2303 39.1149 32.3028L41.2111 38.598C41.6725 39.9819 42.4499 41.2392 43.4817 42.2704C44.5135 43.3017 45.7713 44.0784 47.1554 44.539L53.4474 46.6353C54.5199 46.9928 54.5199 48.5073 53.4474 48.8648L47.1521 50.961C45.7683 51.4224 44.5109 52.1998 43.4797 53.2316C42.4485 54.2634 41.6718 55.5212 41.2111 56.9053L39.1149 63.1973C39.0378 63.4321 38.8885 63.6366 38.6883 63.7816C38.4882 63.9266 38.2473 64.0047 38.0001 64.0047C37.7529 64.0047 37.5121 63.9266 37.3119 63.7816C37.1117 63.6366 36.9624 63.4321 36.8854 63.1973L34.7891 56.902C34.328 55.5185 33.5511 54.2614 32.5199 53.2302C31.4888 52.199 30.2316 51.4221 28.8481 50.961L22.5529 48.8648C22.318 48.7877 22.1135 48.6384 21.9685 48.4382C21.8235 48.238 21.7455 47.9972 21.7455 47.75C21.7455 47.5028 21.8235 47.262 21.9685 47.0618C22.1135 46.8616 22.318 46.7123 22.5529 46.6353L28.8481 44.539C30.2316 44.0779 31.4888 43.301 32.5199 42.2698C33.5511 41.2387 34.328 39.9815 34.7891 38.598L36.8854 32.3028ZM24.3306 15.731C24.3772 15.5903 24.467 15.4678 24.5872 15.381C24.7074 15.2942 24.8519 15.2475 25.0001 15.2475C25.1484 15.2475 25.2929 15.2942 25.4131 15.381C25.5332 15.4678 25.623 15.5903 25.6696 15.731L26.9274 19.5075C27.4896 21.191 28.8091 22.5105 30.4926 23.0728L34.2691 24.3305C34.4099 24.3771 34.5323 24.4669 34.6191 24.5871C34.706 24.7073 34.7527 24.8518 34.7527 25C34.7527 25.1483 34.706 25.2928 34.6191 25.413C34.5323 25.5331 34.4099 25.6229 34.2691 25.6695L30.4926 26.9273C29.6618 27.203 28.9069 27.6689 28.2879 28.2878C27.669 28.9068 27.2031 29.6617 26.9274 30.4925L25.6696 34.269C25.623 34.4098 25.5332 34.5322 25.4131 34.619C25.2929 34.7059 25.1484 34.7526 25.0001 34.7526C24.8519 34.7526 24.7074 34.7059 24.5872 34.619C24.467 34.5322 24.3772 34.4098 24.3306 34.269L23.0729 30.4925C22.7971 29.6617 22.3312 28.9068 21.7123 28.2878C21.0933 27.6689 20.3384 27.203 19.5076 26.9273L15.7311 25.6695C15.5904 25.6229 15.4679 25.5331 15.3811 25.413C15.2943 25.2928 15.2476 25.1483 15.2476 25C15.2476 24.8518 15.2943 24.7073 15.3811 24.5871C15.4679 24.4669 15.5904 24.3771 15.7311 24.3305L19.5076 23.0728C20.3384 22.797 21.0933 22.3312 21.7123 21.7122C22.3312 21.0932 22.7971 20.3383 23.0729 19.5075L24.3306 15.731ZM47.3049 12.3218C47.3369 12.2292 47.3971 12.149 47.4769 12.0922C47.5567 12.0354 47.6522 12.0049 47.7501 12.0049C47.8481 12.0049 47.9436 12.0354 48.0234 12.0922C48.1032 12.149 48.1633 12.2292 48.1954 12.3218L49.0339 14.8373C49.4076 15.9618 50.2884 16.8425 51.4129 17.2163L53.9284 18.0548C54.0209 18.0868 54.1012 18.147 54.1579 18.2268C54.2147 18.3066 54.2453 18.4021 54.2453 18.5C54.2453 18.598 54.2147 18.6935 54.1579 18.7733C54.1012 18.8531 54.0209 18.9132 53.9284 18.9453L51.4129 19.7838C50.8592 19.969 50.3561 20.2803 49.9433 20.6932C49.5304 21.106 49.2191 21.6091 49.0339 22.1628L48.1954 24.6783C48.1633 24.7708 48.1032 24.8511 48.0234 24.9078C47.9436 24.9646 47.8481 24.9952 47.7501 24.9952C47.6522 24.9952 47.5567 24.9646 47.4769 24.9078C47.3971 24.8511 47.3369 24.7708 47.3049 24.6783L46.4664 22.1628C46.2811 21.6091 45.9698 21.106 45.557 20.6932C45.1441 20.2803 44.641 19.969 44.0874 19.7838L41.5751 18.9453C41.4826 18.9132 41.4023 18.8531 41.3455 18.7733C41.2887 18.6935 41.2582 18.598 41.2582 18.5C41.2582 18.4021 41.2887 18.3066 41.3455 18.2268C41.4023 18.147 41.4826 18.0868 41.5751 18.0548L44.0906 17.2163C45.2151 16.8425 46.0959 15.9618 46.4696 14.8373L47.3049 12.3218Z" fill="white" />
            </g>
            <defs>
              <linearGradient id="paint0_linear_213_3311" x1="0" y1="0" x2="87.9481" y2="18.1711" gradientUnits="userSpaceOnUse">
                <stop stop-color="#93C3FD" />
                <stop offset="0.458904" stop-color="#7D86ED" />
                <stop offset="1" stop-color="#5B63ED" />
              </linearGradient>
              <clipPath id="clip0_213_3311">
                <rect width="52" height="52" fill="white" transform="translate(12 12)" />
              </clipPath>
            </defs>
          </svg>

        </div>
        <h3 class="title1">Start Generating</h3>
        <p>Design, customize, and launch your website instantly using no-code tools.</p>
        <a href="#">View & Publish →</a>
      </div>

    </div>

  </div>
</section>

<div style="height:60px; width:100%; background: #000; "></div>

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

<div style="height:60px; width:100%; background: #000; "></div>

<!-- reviews sec  -->

<!-- review sec tab  tabmobile ee -->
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
              <div class="testimonial-slide">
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

<!-- <style>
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
    font-family: lato !important;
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
    max-width: 1280px;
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
    /* max-width: 1104px; */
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
    margin-top: -20px;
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
    width: 121px;
    height: 132px;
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
    font-family: lato;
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
    font-family: lato;
  }

  /* Carousel Controls */
  .carousel-controls-custom {
    display: flex;
    justify-content: center;
    margin-top: 50px;
  }

  /* =========================
   INDICATORS CONTAINER
========================= */
  #carouselIndicators,
  .carousel-indicators-custom {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  /* =========================
   DOT BUTTON
========================= */
  .indicator-dot {
    width: 15px;
    height: 15px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 2px solid #6c7cff;
    /* white border */
    cursor: pointer;
    transition: all 0.3s ease;
    /* overflow: visible; */
  }

  /* ACTIVE = BLUE FILL */
  .indicator-dot.active {
    background-color: #6c7cff;
    /* BLUE */
    border-color: #fff;
    transform: scale(1.2);
  }

  /* =========================
   ARROW BUTTON
========================= */
  .indicator-arrow {
    background: none;
    border-radius: 50px;
    border: none;
    font-size: 25px;
    color: #6c7cff;
    /* same BLUE as active dot */
    cursor: pointer;
    padding-left: 6px;
    transition: transform 0.2s ease, opacity 0.2s ease;
  }

  .indicator-arrow:hover {
    transform: translateX(3px);
    opacity: 0.85;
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
</style> -->

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const testimonialGrid = document.getElementById('testimonialGrid');
    const carouselIndicators = document.getElementById('carouselIndicators');
    const slides = testimonialGrid.querySelectorAll('.testimonial-slide');

    const totalSlides = slides.length;
    let currentSlide = 0;
    let autoSlideInterval;

    carouselIndicators.innerHTML = '';

    /* =========================
       CREATE DOTS (MAX 2)
    ========================= */
    const maxDots = 1;
    const dotsCount = Math.min(totalSlides, maxDots);

    for (let i = 0; i < dotsCount; i++) {
      const dotBtn = document.createElement('button');
      dotBtn.className = 'indicator-dot';
      dotBtn.dataset.slide = i;

      if (i === 0) dotBtn.classList.add('active');

      dotBtn.addEventListener('click', () => {
        goToSlide(i);
      });

      carouselIndicators.appendChild(dotBtn);
    }

    /* =========================
       CREATE ARROW (IF NEEDED)
    ========================= */
    if (totalSlides > maxDots) {
      const arrowBtn = document.createElement('button');
      arrowBtn.className = 'indicator-arrow';
      arrowBtn.innerHTML = '→';

      arrowBtn.addEventListener('click', () => {
        goToSlide((currentSlide + 1) % totalSlides);
      });

      carouselIndicators.appendChild(arrowBtn);
    }

    /* =========================
       SLIDE FUNCTION
    ========================= */
    function goToSlide(index) {
      currentSlide = index;

      testimonialGrid.style.transform = `translateX(-${index * 50}%)`;

      document.querySelectorAll('.indicator-dot').forEach((dot, i) => {
        dot.classList.toggle('active', i === index % maxDots);
      });
    }

    /* =========================
       AUTO SLIDE
    ========================= */
    function startAutoSlide() {
      autoSlideInterval = setInterval(() => {
        goToSlide((currentSlide + 1) % totalSlides);
      }, 5000);
    }

    function stopAutoSlide() {
      clearInterval(autoSlideInterval);
    }

    startAutoSlide();

    testimonialGrid.addEventListener('mouseenter', stopAutoSlide);
    testimonialGrid.addEventListener('mouseleave', startAutoSlide);
  });
</script>

<!-- <script>
document.addEventListener('DOMContentLoaded', function () {
  const testimonialGrid = document.getElementById('testimonialGrid');
  const carouselIndicators = document.getElementById('carouselIndicators');
  const slides = testimonialGrid.querySelectorAll('.testimonial-slide');

  const totalSlides = slides.length;
  let currentSlide = 0;
  let autoSlideInterval;

  /* =========================
     SET GRID WIDTH DYNAMICALLY
  ========================= */
  testimonialGrid.style.width = `${totalSlides * 100}%`;
  slides.forEach(slide => {
    slide.style.width = `${100 / totalSlides}%`;
  });

  /* =========================
     INDICATORS
  ========================= */
  carouselIndicators.innerHTML = '';

  // ONE dot per slide
  for (let i = 0; i < totalSlides; i++) {
    const dot = document.createElement('button');
    dot.className = 'indicator-dot';
    if (i === 0) dot.classList.add('active');

    dot.addEventListener('click', () => goToSlide(i));
    carouselIndicators.appendChild(dot);
  }

  // Arrow only if more than one slide
  if (totalSlides > 1) {
    const arrow = document.createElement('button');
    arrow.className = 'indicator-arrow';
    arrow.innerHTML = '→';

    arrow.addEventListener('click', () => {
      goToSlide((currentSlide + 1) % totalSlides);
    });

    carouselIndicators.appendChild(arrow);
  }

  /* =========================
     SLIDE FUNCTION
  ========================= */
  function goToSlide(index) {
    currentSlide = index;
    testimonialGrid.style.transform = `translateX(-${index * (50 / totalSlides)}%)`;

    document.querySelectorAll('.indicator-dot').forEach((dot, i) => {
      dot.classList.toggle('active', i === index);
    });
  }

  /* =========================
     AUTO SLIDE
  ========================= */
  function startAutoSlide() {
    autoSlideInterval = setInterval(() => {
      goToSlide((currentSlide + 1) % totalSlides);
    }, 5000);
  }

  function stopAutoSlide() {
    clearInterval(autoSlideInterval);
  }

  if (totalSlides > 1) startAutoSlide();

  testimonialGrid.addEventListener('mouseenter', stopAutoSlide);
  testimonialGrid.addEventListener('mouseleave', startAutoSlide);
});
</script> -->

<div style="height:60px; width:100%; background: #000; "></div>

<!-- pricing sec ss -->

<section class="pricing-section">
  <!-- HEADER -->
  <div class="pricing-header">
    <span class="pricing-label">PRICING</span>
    <h1 class="pricing-title">Simple, Transparent Pricing for Every User</h1>
    <p class="pricing-desc">
      Get clear, upfront pricing with no hidden fees or surprises. Every plan is simple, honest, and designed to give you full value for what you pay.
    </p>

    <!-- TOGGLE -->
    <!-- <div class="pricing-toggle">
      <div class="toggle-bg"></div>
      <button class="toggle-btn active" data-plan="monthly">Monthly</button>
      <button class="toggle-btn" data-plan="yearly">Yearly</button>
    </div> -->
  </div>

  <!-- CARDS -->
  <div class="pricing-cards">
    <!-- BASIC -->
    <div class="pricing-card light" id="basic-card"></div>

    <!-- PRO -->
    <div class="pricing-card dark" id="pro-card"></div>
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
        ]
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
    <button class="card-btn">Subscribe</button>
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

<!-- pricing sec ee -->
<div style="height:60px; width:100%; background: #000; "></div>

<!-- take sec ss -->
<section class="take-action-section">
  <div class="take-action-container">

    <div class="row align-items-center">

      <!-- IMAGE -->
      <div class="col-lg-6 order-1 order-lg-2 image-col">
        <div class="image-wrap">
          <img
            src="{{ asset('images/take-action.png') }}"
            alt="Take Action"
            class="take-image">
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
<!-- take sec ee -->
<div style="height:60px; width:100%; background: #000; "></div>

<!-- blog sec ss -->
<section class="blog-section">
  <div class="container-fluid px-0">
    <!-- HEADER -->
    <!-- <div class="creations-header d-flex justify-content-between align-items-start flex-wrap gap-4">
      <div>
        <span class="creations-label">LATEST ARITICLES</span>

        <h1 class="creations-title">clesArti & Insights</h1>

        <p class="creations-desc">
          Stay updated with expert tips, product updates, and practical guides to help you build better, launch faster, and grow your online presence.
        </p>
      </div>

      <a href="#" class="creations-btn">View All</a>
    </div> -->
    <div class="creations-header">
      <div class="creations-top">
        <span class="creations-label">LATEST ARTICLES</span>
        <h1 class="creations-title">Articles & Insights</h1>
      </div>

      <div class="creations-bottom">
        <p class="creations-desc">
          Stay updated with expert tips, product updates, and practical guides to help you build better, launch faster, and <br> grow your online presence.
        </p>

        <a href="#" class="creations-btn">View All</a>
      </div>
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

        <!-- <div class="col-lg-4 col-md-6 col-12">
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
        </div> -->

      </div>
    </div>
  </div>
</section>
<div style="height:60px; width:100%; background: #000; "></div>
<!-- blog sec ee -->

@endsection

<!-- @section('scripts')
<script src="{{ asset('js/faqs.js') }}"></script>
@endsection -->
