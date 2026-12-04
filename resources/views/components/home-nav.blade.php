<nav class="navbar navbar-expand-lg mu-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.html">
            <div class="mu-brand-mark">M</div>
            <div class="mu-brand-text">Music<span>Untamed</span></div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
            aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav mx-auto my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="{{ route('music') }}">Music</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="{{ route('services') }}">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="{{ route('lifestyle') }}">Lifestyle</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="shop.html">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="blog.html">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="about.html">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="contact.html">Contact</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <a href="cart.html" class="navbar-cart-link">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path d="M3 3h2l2.4 12.4a2 2 0 0 0 2 1.6h8.4a2 2 0 0 0 2-1.6L22 8H6" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                        <circle cx="9" cy="21" r="1.4"></circle>
                        <circle cx="18" cy="21" r="1.4"></circle>
                    </svg>
                    <span id="navbar-cart-badge" class="navbar-cart-badge">4</span>
                </a>
                <a href="#login" class="fw-semibold" style="color:var(--mu-ink); font-size:.92rem;">Log In</a>
                <a href="#create-account" class="btn-mu-outline">Create Account</a>
            </div>
        </div>
    </div>
</nav>