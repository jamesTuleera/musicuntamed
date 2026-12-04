<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · Music Unltamed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/styles.css') }}" rel="stylesheet">
    <style>
        .login-hero {
            background: radial-gradient(circle at 30% 30%, #f9772f 0%, rgba(249, 119, 47, 0) 55%), linear-gradient(160deg, var(--purple-900), var(--purple-950));
            color: #fff;
            min-height: 100vh;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .login-stat b {
            display: block;
            font-size: 1.3rem
        }

        .login-stat span {
            font-size: .8rem;
            opacity: .75
        }
    </style>
</head>

<body>
    <div class="container-fluid p-0">
        <div class="row g-0" style="min-height:100vh">
            <div class="col-lg-6 login-hero">
                <div class="d-flex align-items-center gap-2 fw-bold"><span style="font-size:1.4rem">🎧</span> Music
                    Unltamed</div>
                <div>
                    <h1 class="fw-bold display-6">Your Music.<br>Your Platform.<br>Your Rules.</h1>
                    <p class="mt-3" style="max-width:420px;opacity:.85">Join thousands of artists distributing music,
                        building their brand, and generating professional press kits with AI — all in one place.</p>
                </div>
                <div class="d-flex gap-4">
                    <div class="login-stat"><b>12,000+</b><span>Artists</span></div>
                    <div class="login-stat"><b>45,000+</b><span>Releases</span></div>
                    <div class="login-stat"><b>150+</b><span>Countries</span></div>
                </div>
            </div>
            <div class="col-lg-6 d-flex align-items-center">
                @yield('content')
            </div>
        </div>
    </div>
</body>

</html>