const MUSIC_PAGE_SIZE = 12;

// Small page-level state (this replaces React's useState for this page).
let musicState = {
  query: "",
  genre: "All",
  visibleCount: MUSIC_PAGE_SIZE
};

function selectGenre(genre) {
  musicState.genre = genre;
  musicState.visibleCount = MUSIC_PAGE_SIZE;
  renderGenreFilter();
  renderAllMusicGrid();
}

function renderGenreFilter() {
  document.getElementById("genre-filter-scroll").innerHTML = pillsHTML(genres, musicState.genre, "selectGenre");
}

function renderNewReleases() {
  document.getElementById("new-releases-scroll").innerHTML = newReleaseTracks.map(releaseCardHTML).join("");
}

function getFilteredTracks() {
  const q = musicState.query.trim().toLowerCase();
  return allMusicTracks.filter((track) => {
    const matchesGenre = musicState.genre === "All" || track.genre === musicState.genre;
    const matchesQuery =
      !q ||
      track.title.toLowerCase().includes(q) ||
      track.artist.toLowerCase().includes(q) ||
      track.genre.toLowerCase().includes(q);
    return matchesGenre && matchesQuery;
  });
}

function renderAllMusicGrid() {
  const filtered = getFilteredTracks();
  const visible = filtered.slice(0, musicState.visibleCount);
  const grid = document.getElementById("all-music-grid");
  const countLabel = document.getElementById("all-music-count");
  const loadMoreWrap = document.getElementById("all-music-load-more-wrap");

  const totalLabel = filtered.length === allMusicTracks.length ? totalTrackCount : filtered.length;
  countLabel.textContent = `Showing ${visible.length} of ${totalLabel} tracks`;

  if (visible.length === 0) {
    grid.innerHTML = `<p class="section-sub">No tracks match your search. Try a different title, artist, or genre.</p>`;
  } else {
    grid.innerHTML = `<div class="row g-4">${visible
      .map((t) => `<div class="col-6 col-md-4 col-lg-2">${trackCardHTML(t)}</div>`)
      .join("")}</div>`;
  }

  if (musicState.visibleCount < filtered.length) {
    loadMoreWrap.innerHTML = `<button class="btn-mu-outline" onclick="loadMoreTracks()">Load More Tracks</button>`;
  } else {
    loadMoreWrap.innerHTML = "";
  }
}

function loadMoreTracks() {
  musicState.visibleCount += MUSIC_PAGE_SIZE;
  renderAllMusicGrid();
}

document.addEventListener("DOMContentLoaded", () => {
  renderGenreFilter();
  renderNewReleases();
  renderAllMusicGrid();

  const form = document.getElementById("music-search-form");
  const input = document.getElementById("music-search-input");
  form.addEventListener("submit", (e) => {
    e.preventDefault();
    musicState.query = input.value;
    musicState.visibleCount = MUSIC_PAGE_SIZE;
    renderAllMusicGrid();
  });
});
