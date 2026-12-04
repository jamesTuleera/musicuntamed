@extends('layouts.home')

@section('content')



    <header class="mu-hero" id="home">
        <div class="container">
            <span class="mu-eyebrow-pill">
                Trusted by Artists &nbsp;•&nbsp; Music Promotion &nbsp;•&nbsp; AI EPK &nbsp;•&nbsp; Distribution
            </span>
            <h1>Where Music, Culture &amp; Creativity Come Alive</h1>
            <p>
                Discover the latest music, connect with emerging and established artists, explore
                fashion and lifestyle stories, and access professional music promotion and
                distribution services — all in one place.
            </p>
            <div class="mu-hero-cta">
                <a href="services.html" class="btn-mu-outline-light">Promote Your Music</a>
                <a href="#epk" class="btn-mu-solid">Create Your EPK &rarr;</a>
            </div>
        </div>
    </header>

    {{-- <div class="mu-ticker">
        <div class="mu-ticker-track" id="ticker-track"></div>
    </div> --}}



    @include('components.mu-banner-list')

    <section class="mu-section" id="trending">
        <div class="container">
            <div class="section-head-row">
                <div>
                    <div class="mu-eyebrow">Fresh Drops</div>
                    <h2 class="section-title">Trending Right Now</h2>
                    <p class="section-sub">
                        The hottest tracks making waves across genres. Stream, discover, and support
                        artists pushing the culture forward.
                    </p>
                </div>
                <a href="music.html" class="btn-mu-outline">View All Music &rarr;</a>
            </div>
            {{-- <div class="row g-4" id="trending-tracks-grid"></div> --}}



            @include('components.trending-tracks')

        </div>
    </section>

    <section class="mu-section mu-section-lavender">
        <div class="container">
            <div class="section-head-row">
                <div>
                    <div class="mu-eyebrow" style="color:var(--mu-purple-700);">The Lineup</div>
                    <h2 class="section-title">Featured Artists</h2>
                    <p class="section-sub">
                        Meet talented artists shaping today's sound. Explore their music, stories,
                        achievements, and latest releases.
                    </p>
                </div>
                <a href="#artists" class="btn-mu-outline">Discover More Artists &rarr;</a>
            </div>
            <div class="row g-4" id="artists-grid">
                <div class="col-6 col-lg-3">
                    <div class="artist-card">
                        <div class="artist-avatar"><img src="https://picsum.photos/seed/mu-artist-burnaboy/200/200"
                                alt="Burna Boy"></div>
                        <div class="artist-name">Burna Boy</div>
                        <div class="artist-meta">Afro-fusion · 3 releases this month</div>
                        <button class="btn-mu-dark">View Profile</button>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="artist-card">
                        <div class="artist-avatar"><img src="https://picsum.photos/seed/mu-artist-tems/200/200"
                                alt="Tems"></div>
                        <div class="artist-name">Tems</div>
                        <div class="artist-meta">R&amp;B / Soul · 2 releases this month</div>
                        <button class="btn-mu-dark">View Profile</button>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="artist-card">
                        <div class="artist-avatar"><img src="https://picsum.photos/seed/mu-artist-asake/200/200"
                                alt="Asake"></div>
                        <div class="artist-name">Asake</div>
                        <div class="artist-meta">Afrobeats / Fuji · 4 releases this month</div>
                        <button class="btn-mu-dark">View Profile</button>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="artist-card">
                        <div class="artist-avatar"><img src="https://picsum.photos/seed/mu-artist-ayrastarr/200/200"
                                alt="Ayra Starr"></div>
                        <div class="artist-name">Ayra Starr</div>
                        <div class="artist-meta">Afropop · 1 release this month</div>
                        <button class="btn-mu-dark">View Profile</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mu-section" id="blog">
        <div class="container">
            <div class="section-head-row">
                <div>
                    <div class="mu-eyebrow">The Blog</div>
                    <h2 class="section-title">Latest News &amp; Stories</h2>
                    <p class="section-sub">
                        Stay updated with breaking music news, exclusive interviews, entertainment
                        trends, industry insights, and cultural stories.
                    </p>
                </div>
                <a href="blog.html" class="btn-mu-outline">Read More Stories &rarr;</a>
            </div>
            <div class="row g-4" id="home-news-grid">
                <div class="col-md-4">
                    <a href="story.html?slug=amapianos-global-rise" class="track-card-link">
                        <div class="news-card">
                            <div class="news-thumb"><img src="https://picsum.photos/seed/mu-article-amapiano/1200/500"
                                    alt="Amapiano's Global Rise: Inside the Sound That Won't Slow Down"></div>
                            <div class="news-body">
                                <span class="news-tag">Industry</span>
                                <div class="news-title">Amapiano's Global Rise: Inside the Sound That Won't Slow Down
                                </div>
                                <p class="news-excerpt">What began as a regional sound out of townships near Pretoria
                                    has become one of the fastest-growing genres in the world.</p>
                                <div class="news-meta">Jul 28, 2026 · 6 min read</div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="story.html?slug=in-conversation-afro-fusion" class="track-card-link">
                        <div class="news-card">
                            <div class="news-thumb"><img src="https://picsum.photos/seed/mu-article-afrofusion/1200/500"
                                    alt="In Conversation: Rising Voices of Afro-Fusion"></div>
                            <div class="news-body">
                                <span class="news-tag">Interviews</span>
                                <div class="news-title">In Conversation: Rising Voices of Afro-Fusion</div>
                                <p class="news-excerpt">Three emerging artists talk influences, breakthroughs, and where
                                    the sound goes next.</p>
                                <div class="news-meta">Jul 30, 2026 · 5 min read</div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="story.html?slug=musicuntamed-lagos-music-wire" class="track-card-link">
                        <div class="news-card">
                            <div class="news-thumb"><img
                                    src="https://picsum.photos/seed/mu-article-partnership/1200/500"
                                    alt="MusicUntamed Partners with Lagos Music Wire"></div>
                            <div class="news-body">
                                <span class="news-tag">Partnerships</span>
                                <div class="news-title">MusicUntamed Partners with Lagos Music Wire</div>
                                <p class="news-excerpt">A new collaboration bringing distribution and coverage to a new
                                    generation of festival artists.</p>
                                <div class="news-meta">Jul 27, 2026 · 3 min read</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="mu-section-dark" id="grow-career">
        <div class="container">
            <div class="section-head-row">
                <div>
                    <div class="mu-eyebrow on-dark">For Artists</div>
                    <h2 class="section-title">Grow Your Music Career</h2>
                    <p class="section-sub">
                        Everything artists need to reach a wider audience, build their brand, and
                        maximize every release.
                    </p>
                </div>
                <a href="services.html" class="btn-mu-outline-light">View All Services &rarr;</a>
            </div>
            @include('components.services-teaser')
        </div>
    </section>

    <section class="mu-section">
        <div class="container">
            <div class="mb-4">
                <div class="mu-eyebrow">The Platform</div>
                <h2 class="section-title">Why Choose MusicUntamed?</h2>
                <p class="section-sub">Built for artists. Loved by fans. Designed to help music thrive.</p>
            </div>

            {{-- <div class="row g-4 mb-5" id="features-grid"></div> --}}

            @include('components.features-grid')




            <div class="epk-banner" id="epk">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <div class="mu-eyebrow on-purple">Sonique EPK Generator</div>
                        <h3 class="fw-bold mb-3" style="font-size:1.7rem;">
                            Build Your Professional Artist Profile with AI
                        </h3>
                        <p style="color:#dccdf2; font-size:.92rem; max-width:480px;">
                            Generate a polished Electronic Press Kit in minutes. Showcase your biography,
                            music, achievements, media assets, and social links — all from one personalized
                            profile you can share anywhere.
                        </p>
                        @include('components.epk-generator-list')
                        <a href="#epk" class="btn-mu-outline-light">Create Your AI EPK &rarr;</a>
                    </div>
                    <div class="col-lg-5">
                        <div class="epk-mock">
                            <div class="epk-url">musicuntamed.com/artist/burna-boy</div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="epk-mock-avatar">
                                    <img src="https://picsum.photos/seed/mu-epk-avatar/120/120" alt="Artist avatar">
                                </div>
                                <div class="flex-grow-1">
                                    <div class="epk-mock-line" style="width:70%;"></div>
                                    <div class="epk-mock-line" style="width:45%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mu-section-lilac" id="lifestyle">
        <div class="container">
            <div class="section-head-row mb-4">
                <div>
                    <div class="mu-eyebrow" style="color:var(--mu-purple-700);">Beyond The Music</div>
                    <h2 class="section-title">Fashion &amp; Lifestyle</h2>
                    <p class="section-sub">
                        Explore stories at the intersection of fashion, creativity, culture,
                        entertainment, and modern lifestyle.
                    </p>
                </div>
                <a href="lifestyle.html" class="btn-mu-outline">Explore Lifestyle &rarr;</a>
            </div>
            {{-- <div class="d-flex flex-wrap gap-3" id="lifestyle-pills"></div> --}}
            @include('components.fashion-pills')
        </div>
    </section>

    <section class="mu-section" id="shop">
        <div class="container">
            <div class="section-head-row">
                <div>
                    <div class="mu-eyebrow">Merch</div>
                    <h2 class="section-title">Official Merchandise</h2>
                    <p class="section-sub">
                        Support your favorite artists with exclusive apparel, accessories, and
                        limited-edition collectibles.
                    </p>
                </div>
                <a href="shop.html" class="btn-mu-outline">Shop Now &rarr;</a>
            </div>
            {{-- <div class="row g-4" id="home-merch-grid"></div> --}}
            @include('components.home-merch')
        </div>
    </section>

    <section class="mu-section-stories" id="about">
        <div class="container">
            <div class="section-head-row">
                <div>
                    <div class="mu-eyebrow on-purple">Proof</div>
                    <h2 class="section-title">Success Stories</h2>
                    <p class="section-sub">
                        Hear from artists and partners who have grown their audience and expanded their
                        reach with MusicUntamed.
                    </p>
                </div>
                <a href="#about" class="btn-mu-outline-light">Read More Stories &rarr;</a>
            </div>
            {{-- <div class="row g-4" id="stories-grid"></div> --}}
            @include('components.stories-grid')
        </div>
    </section>

    <section class="partners-row">
        <div class="container">
            <div class="mu-eyebrow" style="color:var(--mu-purple-700);">Collaborators</div>
            <h3 class="fw-bold mb-4" style="font-size:1.5rem;">Trusted by Artists, Brands &amp; Creative Partners</h3>
            <div class="d-flex flex-wrap justify-content-center gap-4 gap-md-5" id="partners-row"></div>
        </div>
    </section>

    <div id="newsletter-root"></div>


@endsection