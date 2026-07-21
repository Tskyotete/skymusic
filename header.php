<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
        include __DIR__ . "/conn.php";
        $company = [
            'name'         => 'SkyMusic',
            'title'        => 'SkyMusic | Stream & Download Free Mp3 Songs & Albums',
            'description'  => 'Listen to top trending music, stream albums, and download fresh mp3 hits on SkyMusic. Your ultimate home for music streaming.',
            'keywords'     => 'sky music, download mp3, stream music, boomplay, latest songs, afrobeats, hip hop, music streaming',
            'url'          => (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]",
            'image'        => 'https://' . $_SERVER['HTTP_HOST'] . '/assets/images/og-cover.jpg', // 1200x630px recommended
            'theme_color'  => '#121212', // Match your dark mode/brand color
            'twitter_handle' => '@skymusic'
        ];
    ?>
    
    <!-- Basic / Core Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Title & Basic SEO (Google) -->
    <title><?php echo htmlspecialchars($company['title']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($company['description']); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($company['keywords']); ?>">
    <meta name="author" content="<?php echo htmlspecialchars($company['name']); ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo htmlspecialchars($company['url']); ?>">

    <!-- Open Graph / Facebook / WhatsApp / LinkedIn -->
    <meta property="og:type" content="music.song"> <!-- Use 'website' for homepage, 'music.song' or 'music.album' for tracks -->
    <meta property="og:site_name" content="<?php echo htmlspecialchars($company['name']); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($company['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($company['description']); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($company['url']); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($company['image']); ?>">
    <meta property="og:image:secure_url" content="<?php echo htmlspecialchars($company['image']); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="en_US">

    <!-- Twitter / X Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="<?php echo htmlspecialchars($company['twitter_handle']); ?>">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($company['title']); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($company['description']); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($company['image']); ?>">

    <!-- Microsoft & Mobile Browser Integration -->
    <meta name="application-name" content="<?php echo htmlspecialchars($company['name']); ?>">
    <meta name="msapplication-TileColor" content="<?php echo $company['theme_color']; ?>">
    <meta name="msapplication-TileImage" content="/assets/images/mstile-144x144.png">
    <meta name="theme-color" content="<?php echo $company['theme_color']; ?>">

    <!-- Favicon Links -->
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/apple-touch-icon.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<!-- Swiper JS Library -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- Structured Data: Schema.org (Google Rich Snippets for Music) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "<?php echo $company['name']; ?>",
      "url": "<?php echo $company['url']; ?>",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "<?php echo 'https://' . $_SERVER['HTTP_HOST']; ?>/search.php?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    
    </script>
</head>
<body>

    <!-- Header Section -->
    <header class="header">
        <div class="header-container">
            
            <!-- Left: Logo & Main Navigation -->
            <div class="header-left">
                <a href="/" class="brand-logo">
                    <span class="logo-icon">🎵</span>
                    <span class="logo-text">Sky<span>Music</span></span>
                </a>
                
                <nav class="main-nav">
                    <ul>
                        <li><a href="/" class="active">Discover</a></li>
                        <li><a href="/charts.php">Charts</a></li>
                        <li><a href="/artists.php">Artists</a></li>
                        <li><a href="/genres.php">Genres</a></li>
                    </ul>
                </nav>
            </div>

            <!-- Middle: Search Bar -->
            <div class="header-center">
                <form action="/search.php" method="GET" class="search-form">
                    <div class="search-wrapper">
                        <svg class="search-icon" viewBox="0 0 24 24" width="18" height="18">
                            <path fill="currentColor" d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                        </svg>
                        <input type="text" name="q" placeholder="Search songs, artists, albums..." required autocomplete="off">
                        <button type="submit" aria-label="Search">Search</button>
                    </div>
                </form>
            </div>

            <!-- Right: Actions & User Menu -->
            <div class="header-right">
                <a href="/upload.php" class="btn-upload">
                    <svg viewBox="0 0 24 24" width="18" height="18">
                        <path fill="currentColor" d="M9 16h6v-6h4l-7-7-7 7h4zm-4 2h14v2H5z"/>
                    </svg>
                    <span>Upload</span>
                </a>
                <a href="/app" class="btn-app">Get App</a>
                <a href="/login.php" class="btn-login">Sign In</a>
            </div>

            <!-- Mobile Menu Toggle Button -->
            <button class="mobile-toggle" onclick="toggleMobileMenu()" aria-label="Toggle Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
        </div>
    </header>

    <!-- Styles for Header (Add this to your CSS file or <style> tag) -->
    <style>
        /* Base Reset & Variables */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: <?php echo $company['theme_color']; ?>;
            color: #ffffff;
        }

        /* Header Layout */
        .header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background-color: rgba(18, 18, 18, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #282828;
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 2rem;
        }

        .header-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }

        /* Brand Logo */
        .header-left {
            display: flex;
            align-items: center;
            gap: 2.5rem;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #fff;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .logo-text span {
            color: #00e676; /* Boomplay-inspired neon green accent */
        }

        /* Navigation */
        .main-nav ul {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }

        .main-nav a {
            text-decoration: none;
            color: #b3b3b3;
            font-weight: 600;
            font-size: 0.95rem;
            transition: color 0.2s ease;
        }

        .main-nav a:hover, 
        .main-nav a.active {
            color: #ffffff;
        }

        /* Search Bar */
        .header-center {
            flex: 1;
            max-width: 450px;
        }

        .search-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            background-color: #242424;
            border-radius: 50px;
            padding: 4px 6px 4px 16px;
            border: 1px solid transparent;
            transition: border-color 0.2s ease;
        }

        .search-wrapper:focus-within {
            border-color: #00e676;
        }

        .search-icon {
            color: #888;
            margin-right: 8px;
        }

        .search-wrapper input {
            background: transparent;
            border: none;
            outline: none;
            color: #fff;
            width: 100%;
            font-size: 0.9rem;
        }

        .search-wrapper input::placeholder {
            color: #757575;
        }

        .search-wrapper button {
            background-color: #00e676;
            color: #000;
            border: none;
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .search-wrapper button:hover {
            background-color: #00c853;
        }

        /* Action Buttons */
        .header-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-upload {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #fff;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .btn-upload:hover {
            background: #282828;
        }

        .btn-app {
            color: #00e676;
            border: 1px solid #00e676;
            padding: 6px 14px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-app:hover {
            background: rgba(0, 230, 118, 0.1);
        }

        .btn-login {
            background-color: #ffffff;
            color: #000000;
            padding: 8px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
            transition: transform 0.1s ease;
        }

        .btn-login:hover {
            transform: scale(1.03);
        }

        /* Mobile Responsive Elements */
        .mobile-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
        }

        .mobile-toggle span {
            width: 22px;
            height: 2px;
            background-color: #fff;
            border-radius: 2px;
        }

        /* Responsive Breakpoints */
        @media (max-width: 992px) {
            .main-nav, .btn-app {
                display: none;
            }
            
            .header-center {
                max-width: 100%;
            }
        }

        @media (max-width: 600px) {
            .header {
                padding: 0 1rem;
            }
            .btn-upload span, .btn-login {
                display: none;
            }
            .search-wrapper button {
                display: none;
            }
            .search-wrapper {
                padding: 8px 12px;
            }
        }
    </style>
