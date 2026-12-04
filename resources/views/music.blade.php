@extends('layouts.home')
@section('content')


<header class="music-hero">
  <div class="container text-center">
    <div class="mu-eyebrow on-purple">The Music Library</div>
    <h1>Discover the Sound of Now</h1>
    <p>
      Browse new releases, search by artist, title, genre, or tag, and stream the tracks
      shaping the culture right now.
    </p>
    <form class="music-search-bar" id="music-search-form">
      <input type="text" id="music-search-input" placeholder="Search by title, artist, genre, or tag...">
      <button type="submit">Search</button>
    </form>
    <a href="#submit-music" class="btn-mu-solid mt-4 d-inline-block">Submit Your Music &rarr;</a>
  </div>
</header>

<div class="genre-filter-bar">
  <div class="container">
    <div class="genre-filter-scroll" id="genre-filter-scroll"></div>
  </div>
</div>

<section class="mu-section pb-0">
  <div class="container">
    <div class="mu-eyebrow">Just Dropped</div>
    <h2 class="section-title mb-4">New Releases</h2>
    <div class="release-scroll" id="new-releases-scroll">
    <a href="track.html?slug=soso-5" class="release-card">
      <div class="release-art">
        <img src="https://picsum.photos/seed/mu-track-soso-5/500/500" alt="Soso">
        <span class="track-genre-badge">Afrobeats</span>
      </div>
      <div class="track-info">
        <div class="track-title">Soso</div>
        <div class="track-meta">Omah Lay</div>
      </div>
    </a>
  
    <a href="track.html?slug=terminator-6" class="release-card">
      <div class="release-art">
        <img src="https://picsum.photos/seed/mu-track-terminator-6/500/500" alt="Terminator">
        <span class="track-genre-badge">Hip-Hop</span>
      </div>
      <div class="track-info">
        <div class="track-title">Terminator</div>
        <div class="track-meta">Odumodublvck</div>
      </div>
    </a>
  
    <a href="track.html?slug=sability-7" class="release-card">
      <div class="release-art">
        <img src="https://picsum.photos/seed/mu-track-sability-7/500/500" alt="Sability">
        <span class="track-genre-badge">Afrobeats</span>
      </div>
      <div class="track-info">
        <div class="track-title">Sability</div>
        <div class="track-meta">Asake</div>
      </div>
    </a>
  
    <a href="track.html?slug=marry-me-8" class="release-card">
      <div class="release-art">
        <img src="https://picsum.photos/seed/mu-track-marry-me-8/500/500" alt="Marry Me">
        <span class="track-genre-badge">Afropop</span>
      </div>
      <div class="track-info">
        <div class="track-title">Marry Me</div>
        <div class="track-meta">Ayra Starr</div>
      </div>
    </a>
  
    <a href="track.html?slug=marry-me-remix-9" class="release-card">
      <div class="release-art">
        <img src="https://picsum.photos/seed/mu-track-marry-me-remix-9/500/500" alt="Marry Me (Remix)">
        <span class="track-genre-badge">Afropop</span>
      </div>
      <div class="track-info">
        <div class="track-title">Marry Me (Remix)</div>
        <div class="track-meta">Ayra Starr</div>
      </div>
    </a>
  
    <a href="track.html?slug=higher-10" class="release-card">
      <div class="release-art">
        <img src="https://picsum.photos/seed/mu-track-higher-10/500/500" alt="Higher">
        <span class="track-genre-badge">R&amp;B</span>
      </div>
      <div class="track-info">
        <div class="track-title">Higher</div>
        <div class="track-meta">Tems</div>
      </div>
    </a>
  </div>
  </div>
</section>






<section class="mu-section pt-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
      <h2 class="section-title mb-0">All Music</h2>
      <span class="track-meta" id="all-music-count">Showing 12 of 240 tracks</span>
    </div>
    <div id="all-music-grid"><div class="row g-4"><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=dumebi-11" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-dumebi-11/500/500" alt="Dumebi">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">Afrobeats</span>
        </div>
        <div class="track-info">
          <div class="track-title">Dumebi</div>
          <div class="track-meta">Rema · Jan 2026</div>
        </div>
      </div>
    </a>
  </div><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=woman-12" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-woman-12/500/500" alt="Woman">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">Amapiano</span>
        </div>
        <div class="track-info">
          <div class="track-title">Woman</div>
          <div class="track-meta">Rema · Feb 2026</div>
        </div>
      </div>
    </a>
  </div><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=charm-13" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-charm-13/500/500" alt="Charm">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">R&amp;B</span>
        </div>
        <div class="track-info">
          <div class="track-title">Charm</div>
          <div class="track-meta">Rema · Mar 2026</div>
        </div>
      </div>
    </a>
  </div><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=are-you-there-14" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-are-you-there-14/500/500" alt="Are You There">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">Hip-Hop</span>
        </div>
        <div class="track-info">
          <div class="track-title">Are You There</div>
          <div class="track-meta">Rema · Apr 2026</div>
        </div>
      </div>
    </a>
  </div><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=dumebi-15" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-dumebi-15/500/500" alt="Dumebi">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">Afropop</span>
        </div>
        <div class="track-info">
          <div class="track-title">Dumebi</div>
          <div class="track-meta">Rema · May 2026</div>
        </div>
      </div>
    </a>
  </div><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=woman-16" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-woman-16/500/500" alt="Woman">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">Gospel</span>
        </div>
        <div class="track-info">
          <div class="track-title">Woman</div>
          <div class="track-meta">Rema · Jun 2026</div>
        </div>
      </div>
    </a>
  </div><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=charm-17" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-charm-17/500/500" alt="Charm">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">Alte</span>
        </div>
        <div class="track-info">
          <div class="track-title">Charm</div>
          <div class="track-meta">Rema · Jul 2026</div>
        </div>
      </div>
    </a>
  </div><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=are-you-there-18" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-are-you-there-18/500/500" alt="Are You There">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">Highlife</span>
        </div>
        <div class="track-info">
          <div class="track-title">Are You There</div>
          <div class="track-meta">Rema · Aug 2026</div>
        </div>
      </div>
    </a>
  </div><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=dumebi-19" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-dumebi-19/500/500" alt="Dumebi">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">Afrobeats</span>
        </div>
        <div class="track-info">
          <div class="track-title">Dumebi</div>
          <div class="track-meta">Rema · Jan 2026</div>
        </div>
      </div>
    </a>
  </div><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=woman-20" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-woman-20/500/500" alt="Woman">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">Amapiano</span>
        </div>
        <div class="track-info">
          <div class="track-title">Woman</div>
          <div class="track-meta">Rema · Feb 2026</div>
        </div>
      </div>
    </a>
  </div><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=charm-21" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-charm-21/500/500" alt="Charm">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">R&amp;B</span>
        </div>
        <div class="track-info">
          <div class="track-title">Charm</div>
          <div class="track-meta">Rema · Mar 2026</div>
        </div>
      </div>
    </a>
  </div><div class="col-6 col-md-4 col-lg-2">
    <a href="track.html?slug=are-you-there-22" class="track-card-link">
      <div class="track-card">
        <div class="track-art">
          <img src="https://picsum.photos/seed/mu-track-are-you-there-22/500/500" alt="Are You There">
          <div class="vinyl"><div class="vinyl-disc"></div></div>
          <span class="track-genre-badge">Hip-Hop</span>
        </div>
        <div class="track-info">
          <div class="track-title">Are You There</div>
          <div class="track-meta">Rema · Apr 2026</div>
        </div>
      </div>
    </a>
  </div></div></div>
    <div class="text-center mt-5" id="all-music-load-more-wrap"><button class="btn-mu-outline" onclick="loadMoreTracks()">Load More Tracks</button></div>
  </div>
</section>

<section class="mu-section pt-0">
  <div class="container">
    <div class="share-sound-cta">
      <div class="d-flex align-items-center gap-3">
        <div class="share-sound-avatar"><img src="https://picsum.photos/seed/mu-share-sound/64/64" alt=""></div>
        <div>
          <h3>Ready to Share Your Sound?</h3>
          <p>Send an email to submit your music and get in front of new listeners in days, not months.</p>
        </div>
      </div>
      <a href="#submit-music" class="btn-mu-solid flex-shrink-0">Submit Music &rarr;</a>
    </div>
  </div>
</section>

@endsection