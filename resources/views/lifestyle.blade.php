@extends('layouts.home')
@section('content')

<header class="services-hero">
  <div class="container text-center">
    <div class="mu-eyebrow on-purple">Beyond The Music</div>
    <h1>Fashion, Culture &amp; Lifestyle</h1>
    <p>Stories at the intersection of fashion, creativity, and modern culture — where the sound meets the style.</p>
  </div>
</header>


<section class="mu-section pb-0">
  <div class="container">
    <div class="category-pills-row" id="lifestyle-category-pills"><button type="button" class="genre-pill active" onclick="selectLifestyleCategory('All')">All</button><button type="button" class="genre-pill " onclick="selectLifestyleCategory('Fashion')">Fashion</button><button type="button" class="genre-pill " onclick="selectLifestyleCategory('Street Culture')">Street Culture</button><button type="button" class="genre-pill " onclick="selectLifestyleCategory('Entertainment')">Entertainment</button><button type="button" class="genre-pill " onclick="selectLifestyleCategory('Lifestyle')">Lifestyle</button><button type="button" class="genre-pill " onclick="selectLifestyleCategory('Events')">Events</button><button type="button" class="genre-pill " onclick="selectLifestyleCategory('Celebrity')">Celebrity</button></div>
  </div>
</section>



<section class="mu-section pb-0">
  <div class="container" id="lifestyle-featured-post">
    <a href="story.html?slug=new-wave-lagos-fashion" class="featured-post">
      <img src="https://picsum.photos/seed/mu-article-lagos-fashion/1200/500" alt="The New Wave: Inside Lagos's Underground Fashion Scene">
      <div class="featured-post-body">
        <span class="news-tag">Street Culture</span>
        <h3>The New Wave: Inside Lagos's Underground Fashion Scene</h3>
        <p>From thrifted Ankara remixes to genre-bending streetwear, a new generation of Lagos designers is rewriting what African fashion looks like.</p>
        <span class="btn-mu-solid d-inline-block">Read the Story →</span>
      </div>
    </a>
  </div>
</section>




<section class="mu-section pt-0">
  <div class="container">
    <h2 class="section-title mb-4">Latest Stories</h2>
    <div id="lifestyle-grid"><div class="row g-4"><div class="col-md-6 col-lg-4">
    <a href="story.html?slug=new-wave-lagos-fashion" class="track-card-link">
      <div class="news-card">
        <div class="news-thumb"><img src="https://picsum.photos/seed/mu-article-lagos-fashion/1200/500" alt="The New Wave: Inside Lagos's Underground Fashion Scene"></div>
        <div class="news-body">
          <span class="news-tag">Street Culture</span>
          <div class="news-title">The New Wave: Inside Lagos's Underground Fashion Scene</div>
          <p class="news-excerpt">From thrifted Ankara remixes to genre-bending streetwear, a new generation of Lagos designers is rewriting what African fashion looks like.</p>
          <div class="news-meta">Jul 29, 2026 · 6 min read</div>
        </div>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="story.html?slug=lagos-fashion-week-boldest-looks" class="track-card-link">
      <div class="news-card">
        <div class="news-thumb"><img src="https://picsum.photos/seed/mu-article-fashionweek/1200/500" alt="Lagos Fashion Week: The Boldest Looks of the Season"></div>
        <div class="news-body">
          <span class="news-tag">Fashion</span>
          <div class="news-title">Lagos Fashion Week: The Boldest Looks of the Season</div>
          <p class="news-excerpt">Standout runway moments and the designers pushing Nigerian fashion forward.</p>
          <div class="news-meta">Jul 26, 2026 · 5 min read</div>
        </div>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="story.html?slug=amapiano-biggest-night-out" class="track-card-link">
      <div class="news-card">
        <div class="news-thumb"><img src="https://picsum.photos/seed/mu-article-nightout/1200/500" alt="Inside Amapiano's Biggest Night Out"></div>
        <div class="news-body">
          <span class="news-tag">Entertainment</span>
          <div class="news-title">Inside Amapiano's Biggest Night Out</div>
          <p class="news-excerpt">A look at how amapiano culture is showing up on dance floors far beyond South Africa.</p>
          <div class="news-meta">Jul 24, 2026 · 4 min read</div>
        </div>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="story.html?slug=wellness-rituals-nigerian-creatives" class="track-card-link">
      <div class="news-card">
        <div class="news-thumb"><img src="https://picsum.photos/seed/mu-article-wellness/1200/500" alt="5 Wellness Rituals Nigerian Creatives Swear By"></div>
        <div class="news-body">
          <span class="news-tag">Lifestyle</span>
          <div class="news-title">5 Wellness Rituals Nigerian Creatives Swear By</div>
          <p class="news-excerpt">How musicians, stylists, and creatives stay grounded between releases and shoots.</p>
          <div class="news-meta">Jul 21, 2026 · 4 min read</div>
        </div>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="story.html?slug=amvca-red-carpet-highlights" class="track-card-link">
      <div class="news-card">
        <div class="news-thumb"><img src="https://picsum.photos/seed/mu-article-amvca/1200/500" alt="AMVCA 2026: Red Carpet Highlights"></div>
        <div class="news-body">
          <span class="news-tag">Events</span>
          <div class="news-title">AMVCA 2026: Red Carpet Highlights</div>
          <p class="news-excerpt">The looks, the moments, and the styling choices that stood out on the red carpet.</p>
          <div class="news-meta">Jul 20, 2026 · 5 min read</div>
        </div>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="story.html?slug=afrobeats-stars-shaping-global-fashion" class="track-card-link">
      <div class="news-card">
        <div class="news-thumb"><img src="https://picsum.photos/seed/mu-article-globalfashion/1200/500" alt="How Afrobeats Stars Are Shaping Global Fashion"></div>
        <div class="news-body">
          <span class="news-tag">Celebrity</span>
          <div class="news-title">How Afrobeats Stars Are Shaping Global Fashion</div>
          <p class="news-excerpt">From runway front rows to brand campaigns, artists are becoming fashion tastemakers.</p>
          <div class="news-meta">Jul 19, 2026 · 5 min read</div>
        </div>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="story.html?slug=rise-of-ankara-in-streetwear" class="track-card-link">
      <div class="news-card">
        <div class="news-thumb"><img src="https://picsum.photos/seed/mu-article-ankara/1200/500" alt="The Rise of Ankara in Streetwear"></div>
        <div class="news-body">
          <span class="news-tag">Fashion</span>
          <div class="news-title">The Rise of Ankara in Streetwear</div>
          <p class="news-excerpt">Traditional print meets streetwear silhouette in a growing design movement.</p>
          <div class="news-meta">Jul 17, 2026 · 4 min read</div>
        </div>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="story.html?slug=day-in-the-life-lagos-stylist" class="track-card-link">
      <div class="news-card">
        <div class="news-thumb"><img src="https://picsum.photos/seed/mu-article-stylist/1200/500" alt="A Day in the Life of a Lagos Stylist"></div>
        <div class="news-body">
          <span class="news-tag">Lifestyle</span>
          <div class="news-title">A Day in the Life of a Lagos Stylist</div>
          <p class="news-excerpt">Behind the scenes of building looks for some of the industry's biggest names.</p>
          <div class="news-meta">Jul 15, 2026 · 4 min read</div>
        </div>
      </div>
    </a>
  </div><div class="col-md-6 col-lg-4">
    <a href="story.html?slug=alte-culture-nigerian-identity" class="track-card-link">
      <div class="news-card">
        <div class="news-thumb"><img src="https://picsum.photos/seed/mu-article-alte/1200/500" alt="Alté Culture Is Redefining Nigerian Identity"></div>
        <div class="news-body">
          <span class="news-tag">Street Culture</span>
          <div class="news-title">Alté Culture Is Redefining Nigerian Identity</div>
          <p class="news-excerpt">How a subculture built on music and fashion became a movement of its own.</p>
          <div class="news-meta">Jul 14, 2026 · 5 min read</div>
        </div>
      </div>
    </a>
  </div></div></div>
    <div class="text-center mt-5" id="lifestyle-load-more-wrap"><button class="btn-mu-outline" onclick="loadMoreLifestyleStories()">Load More Stories</button></div>
  </div>
</section>




<div class="newsletter-wrap">
  <div class="newsletter-card cta-banner">
    <h2>Wear the Culture</h2>
    <p>Shop official merchandise from your favorite artists — apparel, accessories, and limited drops.</p>
    <a href="shop.html" class="btn-mu-dark" style="width:auto; display:inline-block;">Shop Now →</a>
  </div>
</div>

@endsection