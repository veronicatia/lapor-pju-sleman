<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('assets/app/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0d6efd">
</head>
<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js')
    .then(function(registration) {
        console.log('Service Worker registered', registration);
    })
    .catch(function(error) {
        console.log('Service Worker failed', error);
    });
}
</script>

<body>

</div>
    <div class="max-w-screen-sm mx-auto bg-white min-vh-100 p-3">
      
    @yield('content')

    @include('includes.nav-mobile')

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
        <script>

let deferredPrompt;

window.addEventListener(
    "beforeinstallprompt",
    (e) => {

        console.log("Install available");

        e.preventDefault();

        deferredPrompt = e;

        const dismissed =
            localStorage.getItem(
                "install_dismissed"
            );

        if (!dismissed) {

            document
                .getElementById(
                    "installBanner"
                )
                .style.display =
                "block";

        }

    }
);

function installApp() {

    if (!deferredPrompt) return;

    deferredPrompt.prompt();

    deferredPrompt.userChoice.then(() => {

        deferredPrompt = null;

        document
            .getElementById(
                "installBanner"
            )
            .style.display =
            "none";

    });

}

function dismissInstall() {

    localStorage.setItem(
        "install_dismissed",
        "true"
    );

    document
        .getElementById(
            "installBanner"
        )
        .style.display =
        "none";

}

</script>

    @yield('scripts')
    @stack('styles')
@stack('scripts')


</body>

</html>