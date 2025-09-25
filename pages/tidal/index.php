<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App favorite - Tidal</title>
    <link rel="stylesheet" href="../../assets/css/root.css">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <header class="drawer drawer-end main-font-r text-(--cta-color)">
        <input id="my-drawer-3" type="checkbox" class="drawer-toggle" />

        <!-- Contenu principal -->
        <div class="drawer-content flex flex-col w-full">
        <!-- Navbar -->
        <div class="navbar w-full">
            <!-- Logo -->
            <div class="h-full flex-1 justify-start lg:w-6/10 flex lg:justify-start items-center">
                <a class="mx-2 px-2 w-fit h-fit title-font-sm text-xl" href="./">
                    App Favorites
                </a>
            </div>

            <!-- Liens -->
            <div class="hidden lg:flex lg:justify-end">
            <ul class="flex items-center">
                <!-- Accueil -->
                <li>
                <a class="btn btn-ghost text-xl" href="../../">Accueil</a>
                </li>

                <li>
                <a class="btn btn-ghost text-xl underline decoration-2" href="../tidal">Tidal</a>
                </li>

                <li>
                <a class="btn btn-ghost text-xl" href="../brave">Brave</a>
                </li>

                <li>
                <a class="btn btn-ghost text-xl" href="../plex">Plex</a>
                </li>
            </ul>
            </div>

            <!-- Menu burger mobile -->
            <div class="flex-none lg:hidden">
            <label for="my-drawer-3" aria-label="open sidebar" class="btn btn-square btn-ghost">
                <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                class="inline-block h-6 w-6 stroke-current text-(--cta-color)"
                >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16"
                ></path>
                </svg>
            </label>
            </div>
        </div>
        </div>

        <!-- Sidebar -->
        <div class="drawer-side z-30">
        <label for="my-drawer-3" aria-label="close sidebar" class="drawer-overlay"></label>
        <ul class="menu bg-white min-h-full w-80 p-4 pt-[64px]">
            <li><a class="pl-8 text-lg" href="../../">Accueil</a></li>

            <li><a class="pl-8 text-lg underline decoration-2" href="../tidal">Tidal</a></li>

            <li><a class="pl-8 text-lg" href="../brave">Brave</a></li>
            
            <li><a class="pl-8 text-lg" href="../plex/">Plex</a></li>
        </ul>
        </div>
    </header>
    <nav class="ml-7 breadcrumbs text-lg">
        <ul>
            <li>
                <a href="../../" class='main-font-r text-gray-500'>Accueil</a>
            </li>
            <li>
                <a href="./" class='main-font-m'>Tidal</a>
            </li>
        </ul>
    </nav>
    <main class="container mx-auto px-6 py-8 bg-black text-white rounded-3xl">
        <!-- Hero Section -->
        <div class="hero min-h-screen rounded-3xl mb-16" style="background-image: url('../../assets/img/tidal/albums.jpg');">
            <div class="hero-overlay backdrop-blur-xs rounded-3xl"></div>
            <div class="hero-content text-neutral-content text-center">
                <div class="max-w-md">
                    <img src="../../assets/img/tidal/Tidal-Logo.png" alt="Tidal Logo" class="w-48 mx-auto mb-8 mix-blend-difference brightness-0 invert">
                    <p class="text-xl mb-6 text-white mix-blend-difference">Music Worth Paying For</p>
                    <p class="py-6 text-lg text-white mix-blend-difference">Découvrez la musique en qualité HiFi et Master avec TIDAL, la plateforme de streaming musical préférée des artistes.</p>
                    <a href="#download" class="btn bg-white text-black hover:bg-gray-200 btn-lg border-0">Télécharger maintenant</a>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="mb-16">
            <h2 class="text-4xl font-bold text-center mb-12 text-white">Pourquoi choisir TIDAL ?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="card bg-gray-900 shadow-xl border border-gray-800">
                    <div class="card-body text-center">
                        <div class="text-4xl mb-4">🎵</div>
                        <h3 class="card-title justify-center text-white">Qualité HiFi</h3>
                        <p class="text-gray-300">Profitez d'un son sans perte avec la qualité CD et Master Audio jusqu'à 24bit/192kHz</p>
                    </div>
                </div>
                <div class="card bg-gray-900 shadow-xl border border-gray-800">
                    <div class="card-body text-center">
                        <div class="text-4xl mb-4">🎤</div>
                        <h3 class="card-title justify-center text-white">Contenus Exclusifs</h3>
                        <p class="text-gray-300">Accédez aux derniers albums, concerts live et contenus exclusifs de vos artistes préférés</p>
                    </div>
                </div>
                <div class="card bg-gray-900 shadow-xl border border-gray-800">
                    <div class="card-body text-center">
                        <div class="text-4xl mb-4">
                            <svg viewBox="0 0 300 153" fill="none" class="w-16 h-8 mx-auto">
                                <path d="M55.5561798,83.6335178 L82.7174952,83.7716499 C85.1938121,83.7842435 87.1946103,85.7952428 87.1946103,88.2715917 L87.1946103,130.960674 L172.410017,130.960674 L172.519072,64.6597133 C172.523144,62.1838722 174.526462,60.1763765 177.00229,60.1671464 L245.567416,59.9115285 L245.567416,5 C245.567416,2.51471863 243.552697,0.5 241.067416,0.5 L60.0561798,0.5 C57.5708984,0.5 55.5561798,2.51471863 55.5561798,5 C55.5561798,13.3216841 55.5561798,13.3216841 55.5561798,21.6433682 C55.5561798,29.9650522 55.5561798,29.9650522 55.5561798,38.2867363 C55.5561798,49.2374314 55.5561798,49.2374314 55.5561798,60.5964194 C55.5561798,71.9971276 55.5561798,72.1572724 55.5561798,83.6335178 Z" stroke="#ffffff" stroke-width="2"></path>
                                <path d="M94.3820225,138.202247 L171.910112,138.202247" stroke="#ffffff" stroke-width="2" stroke-linecap="square"></path>
                                <rect stroke="#ffffff" stroke-width="2" x="165.668539" y="146.567416" width="133.831461" height="5.74157303" rx="2"></rect>
                                <path d="M176.910112,60.0505618 C174.424831,60.0505618 172.410112,62.0652804 172.410112,64.5505618 C172.410112,69.3544475 172.410112,69.3544475 172.410112,74.1583331 C172.410112,78.9622188 172.410112,78.9622188 172.410112,83.7661044 C172.410112,97.4891474 172.410112,97.4891474 172.410112,111.21219 L172.410112,137.696629 C172.410112,140.181911 174.424831,142.196629 176.910112,142.196629 L288.258427,142.196629 C290.743708,142.196629 292.758427,140.181911 292.758427,137.696629 L292.758427,64.5505618 C292.758427,62.0652804 290.743708,60.0505618 288.258427,60.0505618 L176.910112,60.0505618 Z" stroke="#ffffff" stroke-width="2"></path>
                                <path d="M42.0786517,83.6460674 C39.5933703,83.6460674 37.5786517,85.660786 37.5786517,88.1460674 C37.5786517,95.7904164 37.5786517,95.7904164 37.5786517,103.434765 C37.5786517,114.93245 37.5786517,114.93245 37.5786517,126.430135 L37.5786517,147.808989 C37.5786517,150.29427 39.5933703,152.308989 42.0786517,152.308989 L82.6404494,152.308989 C85.1257308,152.308989 87.1404494,150.29427 87.1404494,147.808989 L87.1404494,88.1460674 C87.1404494,85.660786 85.1257308,83.6460674 82.6404494,83.6460674 L42.0786517,83.6460674 Z" stroke="#ffffff" stroke-width="2"></path>
                                <path d="M5,100.5 C2.51471863,100.5 0.5,102.514719 0.5,105 C0.5,110.190071 0.5,110.190071 0.5,115.380142 C0.5,119.738135 0.5,119.738135 0.5,124.096129 C0.5,128.454122 0.5,128.454122 0.5,132.812115 L0.5,147.808989 C0.5,150.29427 2.51471863,152.308989 5,152.308989 L21.9662921,152.308989 C24.4515735,152.308989 26.4662921,150.29427 26.4662921,147.808989 L26.4662921,105 C26.4662921,102.514719 24.4515735,100.5 21.9662921,100.5 L5,100.5 Z" stroke="#ffffff" stroke-width="2"></path>
                            </svg>
                        </div>
                        <h3 class="card-title justify-center text-white">Multi-plateforme</h3>
                        <p class="text-gray-300">Disponible sur tous vos appareils : mobile, desktop, TV et systèmes audio compatibles</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Screenshots Mockups -->
        <div class="mb-16">
            <h2 class="text-4xl font-bold text-center mb-12 text-white">Interface utilisateur</h2>
            <div class="flex flex-col lg:flex-row gap-8 items-center justify-center">
                <!-- Mobile Mockup -->
                <div class="mockup-phone border-gray-600 w-72">
                    <div class="camera"></div>
                    <div class="display">
                        <div class="artboard artboard-demo phone-1">
                            <img src="../../assets/img/tidal/home-phone.png" alt="Interface mobile Tidal" class="w-full h-full object-cover rounded-lg">
                        </div>
                    </div>
                </div>

                <!-- Desktop Mockup -->
                <div class="mockup-window bg-gray-800 border border-gray-700 w-full max-w-4xl">
                    <div class="bg-gray-800 flex justify-center">
                        <img src="../../assets/img/tidal/home-desktop.png" alt="Interface desktop Tidal" class="h-full object-cover rounded-lg">
                    </div>
                </div>
            </div>
        </div>

        <!-- Download Section -->
        <div id="download" class="mb-16">
            <h2 class="text-4xl font-bold text-center mb-12 text-white">Télécharger TIDAL</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <a href="https://apps.apple.com/app/tidal-music/id913943275" class="btn bg-gray-900 text-white hover:bg-gray-800 border-gray-700 btn-lg flex flex-col h-24 items-center justify-center" target="_blank">
                    <svg class="w-8 h-8 mb-2" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18.71 19.5C17.88 20.74 17 21.95 15.66 21.97C14.32 22 13.89 21.18 12.37 21.18C10.84 21.18 10.37 21.95 9.1 22C7.79 22.05 6.8 20.68 5.96 19.47C4.25 17 2.94 12.45 4.7 9.39C5.57 7.87 7.13 6.91 8.82 6.88C10.1 6.86 11.32 7.75 12.11 7.75C12.89 7.75 14.37 6.68 15.92 6.84C16.57 6.87 18.39 7.1 19.56 8.82C19.47 8.88 17.39 10.19 17.41 12.63C17.44 15.65 20.06 16.66 20.09 16.67C20.06 16.74 19.67 18.11 18.71 19.5ZM13 3.5C13.73 2.67 14.94 2.04 15.94 2C16.07 3.17 15.6 4.35 14.9 5.19C14.21 6.04 13.07 6.7 11.95 6.61C11.8 5.46 12.36 4.26 13 3.5Z"/>
                    </svg>
                    <span>iOS</span>
                </a>
                <a href="https://play.google.com/store/apps/details?id=com.aspiro.tidal" class="btn bg-gray-900 text-white hover:bg-gray-800 border-gray-700 btn-lg flex flex-col h-24 items-center justify-center" target="_blank">
                    <svg class="w-8 h-8 mb-2" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0,0,256,256">
                        <g fill="#ffffff" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal"><g transform="scale(8.53333,8.53333)"><path d="M9.67773,1.51563c-0.18487,0.00425 -0.3523,0.11017 -0.43532,0.2754c-0.08302,0.16523 -0.06809,0.36279 0.03884,0.51366l1.47852,2.13672c-1.4196,1.08789 -2.41389,2.70401 -2.67969,4.55859h13.83984c-0.2658,-1.85459 -1.26009,-3.4707 -2.67969,-4.55859l1.47852,-2.13672c0.10848,-0.15316 0.12207,-0.35416 0.03518,-0.52052c-0.08689,-0.16636 -0.25961,-0.27006 -0.44729,-0.26854c-0.16473,0.00152 -0.31814,0.08407 -0.41016,0.2207l-1.49023,2.15625c-1.008,-0.56485 -2.16746,-0.89258 -3.40625,-0.89258c-1.23879,0 -2.39825,0.32773 -3.40625,0.89258l-1.49023,-2.15625c-0.09509,-0.14127 -0.25553,-0.22443 -0.42578,-0.2207zM12,5c0.552,0 1,0.448 1,1c0,0.552 -0.448,1 -1,1c-0.552,0 -1,-0.448 -1,-1c0,-0.552 0.448,-1 1,-1zM18,5c0.552,0 1,0.448 1,1c0,0.552 -0.448,1 -1,1c-0.552,0 -1,-0.448 -1,-1c0,-0.552 0.448,-1 1,-1zM5,11c-0.552,0 -1,0.448 -1,1v8c0,0.552 0.448,1 1,1c0.552,0 1,-0.448 1,-1v-8c0,-0.552 -0.448,-1 -1,-1zM8,11v10c0,1.105 0.895,2 2,2v3.5c0,0.828 0.672,1.5 1.5,1.5c0.828,0 1.5,-0.672 1.5,-1.5v-3.5h4v3.5c0,0.828 0.672,1.5 1.5,1.5c0.828,0 1.5,-0.672 1.5,-1.5v-3.5c1.105,0 2,-0.895 2,-2v-10zM25,11c-0.552,0 -1,0.448 -1,1v8c0,0.552 0.448,1 1,1c0.552,0 1,-0.448 1,-1v-8c0,-0.552 -0.448,-1 -1,-1z"></path></g></g>
                    </svg>
                    <span>Android</span>
                </a>
                <a href="https://desktop.tidal.com/" class="btn bg-gray-900 text-white hover:bg-gray-800 border-gray-700 btn-lg flex flex-col h-24 items-center justify-center" target="_blank">
                    <svg class="w-8 h-8 mb-2" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50" style="fill:#FFFFFF;">
                        <path d="M19.852 7.761l-15 2.25C4.362 10.085 4 10.505 4 11v12c0 .553.448 1 1 1h15c.552 0 1-.447 1-1V8.75c0-.291-.127-.567-.348-.758C20.432 7.803 20.139 7.721 19.852 7.761zM45.652 4.242c-.22-.189-.512-.271-.801-.231l-21 3.15C23.362 7.235 23 7.655 23 8.15V23c0 .553.448 1 1 1h21c.552 0 1-.447 1-1V5C46 4.709 45.873 4.433 45.652 4.242zM20 26H5c-.552 0-1 .447-1 1v12c0 .495.362.915.852.989l15 2.25c.05.007.099.011.148.011.238 0 .47-.085.652-.242C20.873 41.817 21 41.541 21 41.25V27C21 26.447 20.552 26 20 26zM45 26H24c-.552 0-1 .447-1 1v14.85c0 .495.362.915.852.989l21 3.15C44.901 45.996 44.951 46 45 46c.238 0 .47-.085.652-.242C45.873 45.567 46 45.291 46 45V27C46 26.447 45.552 26 45 26z"></path>
                    </svg>
                    <span>Windows</span>
                </a>
                <a href="https://desktop.tidal.com/" class="btn bg-gray-900 text-white hover:bg-gray-800 border-gray-700 btn-lg flex flex-col h-24 items-center justify-center" target="_blank">
                    <svg class="w-8 h-8 mb-2" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18.71 19.5C17.88 20.74 17 21.95 15.66 21.97C14.32 22 13.89 21.18 12.37 21.18C10.84 21.18 10.37 21.95 9.1 22C7.79 22.05 6.8 20.68 5.96 19.47C4.25 17 2.94 12.45 4.7 9.39C5.57 7.87 7.13 6.91 8.82 6.88C10.1 6.86 11.32 7.75 12.11 7.75C12.89 7.75 14.37 6.68 15.92 6.84C16.57 6.87 18.39 7.1 19.56 8.82C19.47 8.88 17.39 10.19 17.41 12.63C17.44 15.65 20.06 16.66 20.09 16.67C20.06 16.74 19.67 18.11 18.71 19.5ZM13 3.5C13.73 2.67 14.94 2.04 15.94 2C16.07 3.17 15.6 4.35 14.9 5.19C14.21 6.04 13.07 6.7 11.95 6.61C11.8 5.46 12.36 4.26 13 3.5Z"/>
                    </svg>
                    <span>macOS</span>
                </a>
            </div>
        </div>

        <!-- Social Media Section -->
        <div class="mb-16">
            <h2 class="text-4xl font-bold text-center mb-12 text-white">Suivez TIDAL</h2>
            <div class="flex justify-center space-x-6">
                <a href="https://twitter.com/TIDAL" class="btn btn-circle bg-white text-black hover:bg-gray-200 border-0 btn-lg" target="_blank">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                    </svg>
                </a>
                <a href="https://www.facebook.com/TIDAL" class="btn btn-circle bg-white text-black hover:bg-gray-200 border-0 btn-lg" target="_blank">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>
                <a href="https://www.instagram.com/tidal/" class="btn btn-circle bg-white text-black hover:bg-gray-200 border-0 btn-lg" target="_blank">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </a>
                <a href="https://www.youtube.com/channel/UC0uuKjSS5FvWVEr0WnXrn9Q" class="btn btn-circle bg-white text-black hover:bg-gray-200 border-0 btn-lg" target="_blank">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats shadow w-full mb-16 bg-gray-900 border border-gray-800">
            <div class="stat text-white">
                <div class="stat-figure text-white">
                    <span class="text-3xl">🎵</span>
                </div>
                <div class="stat-title text-gray-400">Morceaux</div>
                <div class="stat-value text-white">100M+</div>
                <div class="stat-desc text-gray-300">Catalogue musical complet</div>
            </div>
            
            <div class="stat text-white">
                <div class="stat-figure text-white">
                    <span class="text-3xl">🎤</span>
                </div>
                <div class="stat-title text-gray-400">Artistes</div>
                <div class="stat-value text-white">500K+</div>
                <div class="stat-desc text-gray-300">Artistes du monde entier</div>
            </div>
            
            <div class="stat text-white">
                <div class="stat-figure text-white">
                    <span class="text-3xl">🌍</span>
                </div>
                <div class="stat-title text-gray-400">Pays</div>
                <div class="stat-value text-white">60+</div>
                <div class="stat-desc text-gray-300">Disponible mondialement</div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="hero bg-gradient-to-r from-gray-900 to-black border border-gray-800 text-white rounded-3xl">
            <div class="hero-content text-center">
                <div class="max-w-md">
                    <h1 class="text-3xl font-bold mb-4 text-white">Prêt à découvrir ?</h1>
                    <p class="mb-6 text-gray-300">Commencez votre essai gratuit dès aujourd'hui et découvrez pourquoi TIDAL est la plateforme préférée des mélomanes.</p>
                    <a href="https://listen.tidal.com/" class="btn bg-white text-black hover:bg-gray-200 btn-lg border-0" target="_blank">Essai gratuit</a>
                </div>
            </div>
        </div>
    </main>
    <?php require_once "../../components/AppFooter.php" ?>
</body>
</html>