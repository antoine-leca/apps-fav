<?php 
    const BASE_URL_PAGES = "./pages";
    $links = [
        [
            'name' => 'tidal',
            'url' => '/tidal',
            'desc' => "Plateforme de streaming musical, connue pour la qualité audio qu'elle propose : max 192kHz 24-bit FLAC",
            'img' => './assets/img/tidal/logo-tidal.jpg'
        ],
        [
            'name' => 'brave',
            'url' => '/brave',
            'desc' => 'Navigateur internet qui comprend nativement un bloqueur de pubs',
            'img' => './assets/img/brave/logo-brave.jpg'
        ],
        [
            'name' => 'plex',
            'url' => '/plex',
            'desc' => 'Application de lecture de multimédias stockés en local',
            'img' => './assets/img/plex/logo-plex.jpg'
        ],
    ];
?>

<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>App favorite - Accueil</title>
        <link rel="stylesheet" href="./assets/css/root.css">
        <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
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
                            <li>
                                <a class="btn btn-ghost text-xl underline decoration-2" href="./">Accueil</a>
                            </li>
                            <li>
                                <a class="btn btn-ghost text-xl" href="<?php echo BASE_URL_PAGES; ?>/tidal">Tidal</a>
                            </li>
                            <li>
                                <a class="btn btn-ghost text-xl" href="<?php echo BASE_URL_PAGES; ?>/brave">Brave</a>
                            </li>
                            <li>
                                <a class="btn btn-ghost text-xl" href="<?php echo BASE_URL_PAGES; ?>/plex">Plex</a>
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
                    <li><a class="pl-8 text-lg underline decoration-2" href="./">Accueil</a></li>
                    <li><a class="pl-8 text-lg" href="<?php echo BASE_URL_PAGES; ?>/tidal">Tidal</a></li>
                    <li><a class="pl-8 text-lg" href="<?php echo BASE_URL_PAGES; ?>/brave">Brave</a></li>
                    <li><a class="pl-8 text-lg" href="<?php echo BASE_URL_PAGES; ?>/plex">Plex</a></li>
                </ul>
            </div>
        </header>
        <!-- Breadcrumbs -->
        <nav class="ml-7 breadcrumbs text-lg">
            <ul>
                <li>
                    <a href="./" class="main-font-m">
                        Accueil
                    </a>
                </li>
            </ul>
        </nav>
        <main class="container mx-auto px-4 py-8">
            <h1 class="text-3xl font-bold text-center mb-32">Mes Applications Favorites</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($links as $link): ?>
                    <div class="card bg-base-100 shadow-xl">
                        <figure class="">
                            <img src="<?php echo htmlspecialchars($link['img']); ?>" 
                                 alt="Logo <?php echo htmlspecialchars($link['name']); ?>" 
                                 class="rounded-xl min-h-96 w-full object-cover" />
                        </figure>
                        <div class="card-body items-center text-center">
                            <h2 class="card-title capitalize"><?php echo htmlspecialchars($link['name']); ?></h2>
                            <p class="text-sm text-base-content/70"><?php echo htmlspecialchars($link['desc']); ?></p>
                            <div class="card-actions justify-end mt-4">
                                <a href="<?php echo BASE_URL_PAGES . htmlspecialchars($link['url']); ?>" class="btn btn-neutral">
                                    Découvrir
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
        <?php require_once "./components/AppFooter.php" ?>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </body>
</html>