@extends('layouts.home')
@section('content')
<header class="services-hero">
  <div class="container text-center">
    <div class="mu-eyebrow on-purple">Services &amp; Rate Card</div>
    <h1>Everything Your Music Career Needs</h1>
    <p>
      From distribution to press coverage, pick the services that fit where you are in
      your career — no bundles you don't need.
    </p>
    <a href="#contact" class="btn-mu-solid">Talk to Our Team →</a>
  </div>
</header>



<section class="mu-section">
  <div class="container">
    <div class="mb-4">
      <div class="mu-eyebrow" style="color:var(--mu-purple-700);">What We Offer</div>
      <h2 class="section-title">Our Services</h2>
    </div>
    <div class="row g-4" id="services-grid"><div class="col-md-6 col-lg-4">
    <a href="service.html?slug=music-distribution" class="service-card">
      <div class="service-card-icon"></div>
      <h3 class="service-card-title">Music Distribution</h3>
      <p class="service-card-desc">Get your music on Spotify, Apple Music, Boomplay, Audiomack, YouTube Music, and 150+ platforms worldwide — fast, reliable, and built for African artists reaching global audiences.</p>
      <div class="service-card-footer">
        <span class="service-card-price">From ₦15,000 / release</span>
        <span class="btn-mu-outline">View Details →</span>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="service.html?slug=music-promotion" class="service-card">
      <div class="service-card-icon"></div>
      <h3 class="service-card-title">Music Promotion</h3>
      <p class="service-card-desc">Targeted ad campaigns and influencer seeding to put your track in front of real, engaged listeners who already stream artists like you.</p>
      <div class="service-card-footer">
        <span class="service-card-price">From ₦15,000 / campaign</span>
        <span class="btn-mu-outline">View Details →</span>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="service.html?slug=playlist-pitching" class="service-card">
      <div class="service-card-icon"></div>
      <h3 class="service-card-title">Playlist Pitching</h3>
      <p class="service-card-desc">Direct pitching to curators across editorial and independent playlists in your genre, ahead of your release date.</p>
      <div class="service-card-footer">
        <span class="service-card-price">From ₦15,000 / track</span>
        <span class="btn-mu-outline">View Details →</span>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="service.html?slug=press-pr" class="service-card">
      <div class="service-card-icon"></div>
      <h3 class="service-card-title">Press &amp; PR</h3>
      <p class="service-card-desc">Professional press coverage, blog features, and a media-ready press kit to build credibility with fans and industry contacts.</p>
      <div class="service-card-footer">
        <span class="service-card-price">From ₦15,000 / package</span>
        <span class="btn-mu-outline">View Details →</span>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="service.html?slug=social-campaigns" class="service-card">
      <div class="service-card-icon"></div>
      <h3 class="service-card-title">Social Media Campaigns</h3>
      <p class="service-card-desc">Custom short-form content and paid social strategy tailored to your release timeline, across every platform that matters.</p>
      <div class="service-card-footer">
        <span class="service-card-price">From ₦15,000 / month</span>
        <span class="btn-mu-outline">View Details →</span>
      </div>
    </a>
  </div></div>
  </div>
</section>



<section class="pricing-section">
  <div class="container text-center">
    <div class="mu-eyebrow on-purple">Simple Pricing</div>
    <h2 class="section-title" style="color:#fff;">Pick Your Plan</h2>
    <div class="row g-4 justify-content-center mt-4" id="plans-grid">
    <div class="col-md-4">
      <div class="plan-card ">
        
        <div class="plan-name">Starter</div>
        <div class="plan-price">₦15,000<span>/month</span></div>
        <ul class="plan-features"><li><svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"></path></svg>1 track distribution</li><li><svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"></path></svg>Basic playlist pitching</li><li><svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"></path></svg>Email support</li></ul>
        <button class="btn-mu-dark plan-btn plan-btn-alt">Get Started</button>
      </div>
    </div>
  
    <div class="col-md-4">
      <div class="plan-card plan-card-popular">
        <span class="plan-badge">Most Popular</span>
        <div class="plan-name">Growth</div>
        <div class="plan-price">₦25,000<span>/month</span></div>
        <ul class="plan-features"><li><svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"></path></svg>3 track distribution</li><li><svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"></path></svg>Promotion campaign included</li><li><svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"></path></svg>Priority playlist pitching</li><li><svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"></path></svg>Chat support</li></ul>
        <button class="btn-mu-dark plan-btn">Get Started</button>
      </div>
    </div>
  
    <div class="col-md-4">
      <div class="plan-card ">
        
        <div class="plan-name">Pro</div>
        <div class="plan-price">₦45,000<span>/month</span></div>
        <ul class="plan-features"><li><svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"></path></svg>Unlimited distribution</li><li><svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"></path></svg>Full promotion + PR package</li><li><svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"></path></svg>Social media campaigns</li><li><svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M13.485 1.431a1.5 1.5 0 0 1 .084 2.118l-7.5 8.25a1.5 1.5 0 0 1-2.15.048l-3.75-3.75a1.5 1.5 0 1 1 2.122-2.122l2.628 2.628 6.447-7.088a1.5 1.5 0 0 1 2.119-.084Z"></path></svg>Dedicated account manager</li></ul>
        <button class="btn-mu-dark plan-btn plan-btn-alt">Get Started</button>
      </div>
    </div>
  </div>
  </div>
</section>





<section class="mu-section">
  <div class="container">
    <div class="mb-4">
      <div class="mu-eyebrow" style="color:var(--mu-purple-700);">Questions</div>
      <h2 class="section-title">Frequently Asked Questions</h2>
    </div>
    <div class="accordion-mu" id="services-faq-accordion">
        <div class="accordion-item-mu open">
          <button type="button" class="accordion-item-mu-header" onclick="toggleAccordionItem(this)">
            <span>How long does music distribution take?</span>
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="accordion-chevron">
              <path d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708Z"></path>
            </svg>
          </button>
          <p class="accordion-item-mu-body">Most releases go live on all platforms within 3-5 business days of approval.</p>
        </div>
      
        <div class="accordion-item-mu ">
          <button type="button" class="accordion-item-mu-header" onclick="toggleAccordionItem(this)">
            <span>Can I upgrade my plan later?</span>
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="accordion-chevron">
              <path d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708Z"></path>
            </svg>
          </button>
          <p class="accordion-item-mu-body">Yes, you can upgrade or add services anytime from your Artist Dashboard — no long-term lock-in.</p>
        </div>
      
        <div class="accordion-item-mu ">
          <button type="button" class="accordion-item-mu-header" onclick="toggleAccordionItem(this)">
            <span>Do you guarantee playlist placement?</span>
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="accordion-chevron">
              <path d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708Z"></path>
            </svg>
          </button>
          <p class="accordion-item-mu-body">We guarantee pitching to relevant curators, but placement itself is never guaranteed by any platform or service.</p>
        </div>
      
        <div class="accordion-item-mu ">
          <button type="button" class="accordion-item-mu-header" onclick="toggleAccordionItem(this)">
            <span>What genres do you support?</span>
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="accordion-chevron">
              <path d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708Z"></path>
            </svg>
          </button>
          <p class="accordion-item-mu-body">All genres — with deep experience in Afrobeats, Amapiano, R&amp;B, Hip-Hop, and Gospel.</p>
        </div>
      
        <div class="accordion-item-mu ">
          <button type="button" class="accordion-item-mu-header" onclick="toggleAccordionItem(this)">
            <span>How do I get paid from streams?</span>
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="accordion-chevron">
              <path d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708Z"></path>
            </svg>
          </button>
          <p class="accordion-item-mu-body">Royalties are collected from all platforms and paid out monthly directly to your linked account.</p>
        </div>
      </div>
  </div>
</section>
@endsection