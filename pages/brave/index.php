<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>App favorite - Brave</title>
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
                    <a class="btn btn-ghost text-xl" href="../tidal">Tidal</a>
                    </li>

                    <li>
                    <a class="btn btn-ghost text-xl underline decoration-2" href="../brave">Brave</a>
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

                <li><a class="pl-8 text-lg" href="../tidal">Tidal</a></li>

                <li><a class="pl-8 text-lg underline decoration-2" href="../brave">Brave</a></li>
                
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
                    <a href="./" class='main-font-m'>Brave</a>
                </li>
            </ul>
        </nav>
        <main class="container mx-auto px-6 py-8 bg-gradient-to-br from-orange-600 to-red-700 text-white rounded-3xl">
            <!-- Hero Section -->
            <div class="hero min-h-screen rounded-3xl mb-16" style="background: linear-gradient(rgba(251, 146, 60, 0.8), rgba(239, 68, 68, 0.8)), url('https://brave.com/wp-content/uploads/2023/05/brave-browser-hero-bg.jpg');">
                <div class="hero-overlay bg-gradient-to-br from-orange-600/70 to-red-700/70 rounded-3xl"></div>
                <div class="hero-content text-neutral-content text-center">
                    <div class="max-w-md">
                        <div class="w-48 h-48 mx-auto mb-8 flex items-center justify-center bg-white rounded-full">
                            <img class="w-24" src="../../assets/img/brave/Brave_lion_icon.png" alt="">
                        </div>
                        <p class="text-2xl mb-6 text-white font-bold">Le navigateur qui protège votre vie privée</p>
                        <p class="py-6 text-lg text-white">Naviguez en toute sécurité avec Brave, le navigateur qui bloque les publicités et protège vos données personnelles par défaut.</p>
                        <a href="#download" class="btn bg-white text-orange-600 hover:bg-gray-200 btn-lg border-0 font-bold">Télécharger Brave</a>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="mb-16">
                <h2 class="text-4xl font-bold text-center mb-12 text-white">Pourquoi choisir Brave ?</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="card bg-white/10 backdrop-blur-sm shadow-xl border border-white/20">
                        <div class="card-body text-center">
                            <div class="text-4xl mb-4">🛡️</div>
                            <h3 class="card-title justify-center text-white">Protection de la vie privée</h3>
                            <p class="text-gray-200">Bloquez automatiquement les trackers, les publicités et les cookies indésirables</p>
                        </div>
                    </div>
                    <div class="card bg-white/10 backdrop-blur-sm shadow-xl border border-white/20">
                        <div class="card-body text-center">
                            <div class="text-4xl mb-4">⚡</div>
                            <h3 class="card-title justify-center text-white">Navigation rapide</h3>
                            <p class="text-gray-200">Jusqu'à 3x plus rapide que Chrome grâce au blocage des publicités</p>
                        </div>
                    </div>
                    <div class="card bg-white/10 backdrop-blur-sm shadow-xl border border-white/20">
                        <div class="card-body text-center">
                            <div class="text-4xl mb-4">💰</div>
                            <h3 class="card-title justify-center text-white">Brave Rewards</h3>
                            <p class="text-gray-200">Gagnez des tokens BAT en visualisant des publicités respectueuses de la vie privée</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Screenshots Mockups -->
            <div class="mb-16">
                <h2 class="text-4xl font-bold text-center mb-12 text-white">Interface utilisateur</h2>
                <div class="flex flex-col lg:flex-row gap-8 items-center justify-center">
                    <!-- Mobile Mockup -->
                    <div class="mockup-phone border-white/30 w-72">
                        <div class="camera bg-white"></div>
                        <div class="display">
                            <div class="artboard artboard-demo phone-1 bg-gradient-to-br from-orange-500 to-red-600">
                                <img src="../../assets/img/brave/brave-mobile.jpg" alt="Interface mobile Brave" class="w-full h-full object-cover rounded-lg">
                            </div>
                        </div>
                    </div>

                    <!-- Desktop Mockup -->
                    <div class="mockup-window bg-white/10 border border-white/30 w-full max-w-4xl backdrop-blur-sm">
                        <div class="bg-gradient-to-br from-orange-500/20 to-red-600/20 flex justify-center">
                            <img src="../../assets/img/brave/brave-browser.png" alt="Interface desktop Brave" class="h-full object-cover rounded-lg">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Download Section -->
            <div id="download" class="mb-16">
                <h2 class="text-4xl font-bold text-center mb-12 text-white">Télécharger Brave</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <a href="https://brave.com/download/" class="btn bg-white/20 text-white hover:bg-white/30 border-white/30 btn-lg flex flex-col h-24 items-center justify-center backdrop-blur-sm" target="_blank">
                        <svg class="w-8 h-8 mb-2" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M18.71 19.5C17.88 20.74 17 21.95 15.66 21.97C14.32 22 13.89 21.18 12.37 21.18C10.84 21.18 10.37 21.95 9.1 22C7.79 22.05 6.8 20.68 5.96 19.47C4.25 17 2.94 12.45 4.7 9.39C5.57 7.87 7.13 6.91 8.82 6.88C10.1 6.86 11.32 7.75 12.11 7.75C12.89 7.75 14.37 6.68 15.92 6.84C16.57 6.87 18.39 7.1 19.56 8.82C19.47 8.88 17.39 10.19 17.41 12.63C17.44 15.65 20.06 16.66 20.09 16.67C20.06 16.74 19.67 18.11 18.71 19.5ZM13 3.5C13.73 2.67 14.94 2.04 15.94 2C16.07 3.17 15.6 4.35 14.9 5.19C14.21 6.04 13.07 6.7 11.95 6.61C11.8 5.46 12.36 4.26 13 3.5Z"/>
                        </svg>
                        <span>iOS</span>
                    </a>
                    <a href="https://play.google.com/store/apps/details?id=com.brave.browser" class="btn bg-white/20 text-white hover:bg-white/30 border-white/30 btn-lg flex flex-col h-24 items-center justify-center backdrop-blur-sm" target="_blank">
                        <svg class="w-8 h-8 mb-2" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0,0,256,256">
                            <g fill="#ffffff" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal"><g transform="scale(8.53333,8.53333)"><path d="M9.67773,1.51563c-0.18487,0.00425 -0.3523,0.11017 -0.43532,0.2754c-0.08302,0.16523 -0.06809,0.36279 0.03884,0.51366l1.47852,2.13672c-1.4196,1.08789 -2.41389,2.70401 -2.67969,4.55859h13.83984c-0.2658,-1.85459 -1.26009,-3.4707 -2.67969,-4.55859l1.47852,-2.13672c0.10848,-0.15316 0.12207,-0.35416 0.03518,-0.52052c-0.08689,-0.16636 -0.25961,-0.27006 -0.44729,-0.26854c-0.16473,0.00152 -0.31814,0.08407 -0.41016,0.2207l-1.49023,2.15625c-1.008,-0.56485 -2.16746,-0.89258 -3.40625,-0.89258c-1.23879,0 -2.39825,0.32773 -3.40625,0.89258l-1.49023,-2.15625c-0.09509,-0.14127 -0.25553,-0.22443 -0.42578,-0.2207zM12,5c0.552,0 1,0.448 1,1c0,0.552 -0.448,1 -1,1c-0.552,0 -1,-0.448 -1,-1c0,-0.552 0.448,-1 1,-1zM18,5c0.552,0 1,0.448 1,1c0,0.552 -0.448,1 -1,1c-0.552,0 -1,-0.448 -1,-1c0,-0.552 0.448,-1 1,-1zM5,11c-0.552,0 -1,0.448 -1,1v8c0,0.552 0.448,1 1,1c0.552,0 1,-0.448 1,-1v-8c0,-0.552 -0.448,-1 -1,-1zM8,11v10c0,1.105 0.895,2 2,2v3.5c0,0.828 0.672,1.5 1.5,1.5c0.828,0 1.5,-0.672 1.5,-1.5v-3.5h4v3.5c0,0.828 0.672,1.5 1.5,1.5c0.828,0 1.5,-0.672 1.5,-1.5v-3.5c1.105,0 2,-0.895 2,-2v-10zM25,11c-0.552,0 -1,0.448 -1,1v8c0,0.552 0.448,1 1,1c0.552,0 1,-0.448 1,-1v-8c0,-0.552 -0.448,-1 -1,-1z"></path></g></g>
                        </svg>
                        <span>Android</span>
                    </a>
                    <a href="https://brave.com/download/" class="btn bg-white/20 text-white hover:bg-white/30 border-white/30 btn-lg flex flex-col h-24 items-center justify-center backdrop-blur-sm" target="_blank">
                        <svg class="w-8 h-8 mb-2" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50" style="fill:#FFFFFF;">
                            <path d="M19.852 7.761l-15 2.25C4.362 10.085 4 10.505 4 11v12c0 .553.448 1 1 1h15c.552 0 1-.447 1-1V8.75c0-.291-.127-.567-.348-.758C20.432 7.803 20.139 7.721 19.852 7.761zM45.652 4.242c-.22-.189-.512-.271-.801-.231l-21 3.15C23.362 7.235 23 7.655 23 8.15V23c0 .553.448 1 1 1h21c.552 0 1-.447 1-1V5C46 4.709 45.873 4.433 45.652 4.242zM20 26H5c-.552 0-1 .447-1 1v12c0 .495.362.915.852.989l15 2.25c.05.007.099.011.148.011.238 0 .47-.085.652-.242C20.873 41.817 21 41.541 21 41.25V27C21 26.447 20.552 26 20 26zM45 26H24c-.552 0-1 .447-1 1v14.85c0 .495.362.915.852.989l21 3.15C44.901 45.996 44.951 46 45 46c.238 0 .47-.085.652-.242C45.873 45.567 46 45.291 46 45V27C46 26.447 45.552 26 45 26z"></path>
                        </svg>
                        <span>Windows</span>
                    </a>
                    <a href="https://brave.com/download/" class="btn bg-white/20 text-white hover:bg-white/30 border-white/30 btn-lg flex flex-col h-24 items-center justify-center backdrop-blur-sm" target="_blank">
                        <svg class="w-8 h-8 mb-2" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M18.71 19.5C17.88 20.74 17 21.95 15.66 21.97C14.32 22 13.89 21.18 12.37 21.18C10.84 21.18 10.37 21.95 9.1 22C7.79 22.05 6.8 20.68 5.96 19.47C4.25 17 2.94 12.45 4.7 9.39C5.57 7.87 7.13 6.91 8.82 6.88C10.1 6.86 11.32 7.75 12.11 7.75C12.89 7.75 14.37 6.68 15.92 6.84C16.57 6.87 18.39 7.1 19.56 8.82C19.47 8.88 17.39 10.19 17.41 12.63C17.44 15.65 20.06 16.66 20.09 16.67C20.06 16.74 19.67 18.11 18.71 19.5ZM13 3.5C13.73 2.67 14.94 2.04 15.94 2C16.07 3.17 15.6 4.35 14.9 5.19C14.21 6.04 13.07 6.7 11.95 6.61C11.8 5.46 12.36 4.26 13 3.5Z"/>
                        </svg>
                        <span>macOS</span>
                    </a>
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="mb-16">
                <h2 class="text-4xl font-bold text-center mb-12 text-white">Suivez Brave</h2>
                <div class="flex justify-center space-x-6">
                    <a href="https://twitter.com/brave" class="btn btn-circle bg-white/20 text-white hover:bg-white/30 border-white/30 btn-lg backdrop-blur-sm" target="_blank">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </a>
                    <a href="https://www.facebook.com/BraveSoftware" class="btn btn-circle bg-white/20 text-white hover:bg-white/30 border-white/30 btn-lg backdrop-blur-sm" target="_blank">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="https://www.reddit.com/r/brave_browser/" class="btn btn-circle bg-white/20 text-white hover:bg-white/30 border-white/30 btn-lg backdrop-blur-sm" target="_blank">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0zm5.01 4.744c.688 0 1.25.561 1.25 1.249a1.25 1.25 0 0 1-2.498.056l-2.597-.547-.8 3.747c1.824.07 3.48.632 4.674 1.488.308-.309.73-.491 1.207-.491.968 0 1.754.786 1.754 1.754 0 .716-.435 1.333-1.01 1.614a3.111 3.111 0 0 1 .042.52c0 2.694-3.13 4.87-7.004 4.87-3.874 0-7.004-2.176-7.004-4.87 0-.183.015-.366.043-.534A1.748 1.748 0 0 1 4.028 12c0-.968.786-1.754 1.754-1.754.463 0 .898.196 1.207.49 1.207-.883 2.878-1.43 4.744-1.487l.885-4.182a.342.342 0 0 1 .14-.197.35.35 0 0 1 .238-.042l2.906.617a1.214 1.214 0 0 1 1.108-.701zM9.25 12C8.561 12 8 12.562 8 13.25c0 .687.561 1.248 1.25 1.248.687 0 1.248-.561 1.248-1.249 0-.688-.561-1.249-1.249-1.249zm5.5 0c-.687 0-1.248.561-1.248 1.25 0 .687.561 1.248 1.249 1.248.688 0 1.249-.561 1.249-1.249 0-.687-.562-1.249-1.25-1.249zm-5.466 3.99a.327.327 0 0 0-.231.094.33.33 0 0 0 0 .463c.842.842 2.484.913 2.961.913.477 0 2.105-.056 2.961-.913a.361.361 0 0 0 .029-.463.33.33 0 0 0-.464 0c-.547.533-1.684.73-2.512.73-.828 0-1.979-.196-2.512-.73a.326.326 0 0 0-.232-.095z"/>
                        </svg>
                    </a>
                    <a href="https://www.youtube.com/channel/UCFNTTISby1c_H-rm5Ww5rZg" class="btn btn-circle bg-white/20 text-white hover:bg-white/30 border-white/30 btn-lg backdrop-blur-sm" target="_blank">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="stats shadow w-full mb-16 bg-white/10 backdrop-blur-sm border border-white/20">
                <div class="stat text-white">
                    <div class="stat-figure text-white">
                        <span class="text-3xl">🚀</span>
                    </div>
                    <div class="stat-title text-gray-200">Vitesse</div>
                    <div class="stat-value text-white">3x</div>
                    <div class="stat-desc text-gray-200">Plus rapide que Chrome</div>
                </div>
                
                <div class="stat text-white">
                    <div class="stat-figure text-white">
                        <span class="text-3xl">👥</span>
                    </div>
                    <div class="stat-title text-gray-200">Utilisateurs</div>
                    <div class="stat-value text-white">50M+</div>
                    <div class="stat-desc text-gray-200">Dans le monde entier</div>
                </div>
                
                <div class="stat text-white">
                    <div class="stat-figure text-white">
                        <span class="text-3xl">🛡️</span>
                    </div>
                    <div class="stat-title text-gray-200">Trackers bloqués</div>
                    <div class="stat-value text-white">6B+</div>
                    <div class="stat-desc text-gray-200">Par mois</div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="hero bg-white/10 backdrop-blur-sm border border-white/20 text-white rounded-3xl">
                <div class="hero-content text-center">
                    <div class="max-w-md">
                        <h1 class="text-3xl font-bold mb-4 text-white">Prêt à naviguer en sécurité ?</h1>
                        <p class="mb-6 text-gray-200">Rejoignez des millions d'utilisateurs qui ont fait le choix de la confidentialité avec Brave Browser.</p>
                        <a href="https://brave.com/" class="btn bg-white text-orange-600 hover:bg-gray-200 btn-lg border-0 font-bold" target="_blank">Commencer maintenant</a>
                    </div>
                </div>
            </div>
        </main>
        <?php require_once "../../components/AppFooter.php" ?>
    </body>
</html>