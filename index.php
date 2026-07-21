<?php 
include __DIR__."/header.php";
?>
<?php 
// Mock Data (Replace with database queries from your conn.php if available)
$featured_album = [
    'title' => 'African Giant Reloaded',
    'artist' => 'Burna Boy ft. Wizkid',
    'cover' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=800&auto=format&fit=crop&q=80',
    'genre' => 'Afrobeats',
    'plays' => '2.4M'
];

$trending_tracks = [
    ['id' => 1, 'title' => 'Calm Down', 'artist' => 'Rema', 'duration' => '3:39', 'cover' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=100&auto=format&fit=crop&q=80'],
    ['id' => 2, 'title' => 'Last Last', 'artist' => 'Burna Boy', 'duration' => '2:52', 'cover' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=100&auto=format&fit=crop&q=80'],
    ['id' => 3, 'title' => 'Asake - Organise', 'artist' => 'Asake', 'duration' => '2:04', 'cover' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=100&auto=format&fit=crop&q=80'],
    ['id' => 4, 'title' => 'Rush', 'artist' => 'Ayra Starr', 'duration' => '3:05', 'cover' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=100&auto=format&fit=crop&q=80']
];
?>

<!-- Hero Section Starts -->
<section class="hero-section">
    <div class="hero-container">
        
        <!-- Left: Featured Banner / Carousel -->
        <div class="hero-featured">
            <div class="featured-card">
                <img src="<?php echo $featured_album['cover']; ?>" alt="<?php echo htmlspecialchars($featured_album['title']); ?>" class="featured-bg">
                <div class="featured-overlay"></div>
                
                <div class="featured-content">
                    <span class="badge-featured">🔥 Featured Release</span>
                    <h1 class="featured-title"><?php echo htmlspecialchars($featured_album['title']); ?></h1>
                    <p class="featured-artist">By <strong><?php echo htmlspecialchars($featured_album['artist']); ?></strong> • <?php echo $featured_album['genre']; ?></p>
                    
                    <div class="featured-actions">
                        <a href="/player.php?id=1" class="btn-hero btn-play">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                            <span>Listen Now</span>
                        </a>
                        <a href="/download.php?id=1" class="btn-hero btn-download">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                                <path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/>
                            </svg>
                            <span>Download MP3</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Trending Now Sidebar -->
        <div class="hero-sidebar">
            <div class="sidebar-header">
                <h3>Top Trending</h3>
                <a href="/charts.php" class="see-all">See All</a>
            </div>

            <div class="trending-list">
                <?php foreach($trending_tracks as $index => $track): ?>
                    <div class="trending-item">
                        <span class="track-rank"><?php echo sprintf("%02d", $index + 1); ?></span>
                        <img src="<?php echo $track['cover']; ?>" alt="<?php echo htmlspecialchars($track['title']); ?>" class="track-thumb">
                        
                        <div class="track-info">
                            <a href="/song.php?id=<?php echo $track['id']; ?>" class="track-title"><?php echo htmlspecialchars($track['title']); ?></a>
                            <span class="track-artist"><?php echo htmlspecialchars($track['artist']); ?></span>
                        </div>
                        
                        <a href="/play.php?id=<?php echo $track['id']; ?>" class="quick-play-btn" title="Play">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>

<!-- Hero Section Styles -->
<style>
    .hero-section {
        padding: 2rem 0;
        background: linear-gradient(180deg, rgba(0, 230, 118, 0.05) 0%, rgba(18, 18, 18, 1) 100%);
    }

    .hero-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: 2.2fr 1fr;
        gap: 2rem;
    }

    /* Featured Banner Card */
    .featured-card {
        position: relative;
        height: 420px;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        align-items: flex-end;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    .featured-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .featured-card:hover .featured-bg {
        transform: scale(1.03);
    }

    .featured-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(0deg, rgba(18,18,18,0.95) 0%, rgba(18,18,18,0.3) 60%, rgba(0,0,0,0.1) 100%);
    }

    .featured-content {
        position: relative;
        z-index: 2;
        padding: 2.5rem;
        width: 100%;
    }

    .badge-featured {
        background-color: #00e676;
        color: #000;
        font-size: 0.75rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
        margin-bottom: 0.75rem;
    }

    .featured-title {
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 0.5rem;
        color: #ffffff;
    }

    .featured-artist {
        color: #cccccc;
        font-size: 1rem;
        margin-bottom: 1.5rem;
    }

    .featured-actions {
        display: flex;
        gap: 1rem;
    }

    .btn-hero {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 30px;
        font-weight: 700;
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .btn-play {
        background-color: #00e676;
        color: #000000;
    }

    .btn-play:hover {
        background-color: #00c853;
        transform: translateY(-2px);
    }

    .btn-download {
        background-color: rgba(255, 255, 255, 0.15);
        color: #ffffff;
        backdrop-filter: blur(5px);
    }

    .btn-download:hover {
        background-color: rgba(255, 255, 255, 0.25);
        transform: translateY(-2px);
    }

    /* Hero Sidebar */
    .hero-sidebar {
        background: #181818;
        border-radius: 16px;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        border: 1px solid #282828;
    }

    .sidebar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
    }

    .sidebar-header h3 {
        font-size: 1.2rem;
        font-weight: 700;
    }

    .see-all {
        color: #00e676;
        font-size: 0.85rem;
        text-decoration: none;
        font-weight: 600;
    }

    .trending-list {
        display: flex;
        flex-direction: column;
        gap: 0.8rem;
    }

    .trending-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 8px;
        border-radius: 8px;
        transition: background 0.2s ease;
    }

    .trending-item:hover {
        background: #242424;
    }

    .track-rank {
        font-size: 0.9rem;
        font-weight: 700;
        color: #666;
        width: 18px;
    }

    .track-thumb {
        width: 48px;
        height: 48px;
        border-radius: 6px;
        object-fit: cover;
    }

    .track-info {
        flex: 1;
        overflow: hidden;
    }

    .track-title {
        display: block;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .track-artist {
        font-size: 0.8rem;
        color: #888;
    }

    .quick-play-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: #282828;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s;
    }

    .trending-item:hover .quick-play-btn {
        background-color: #00e676;
        color: #000;
    }

    /* Mobile Responsive */
    @media (max-width: 1024px) {
        .hero-container {
            grid-template-columns: 1fr;
        }
        
        .featured-card {
            height: 350px;
        }

        .featured-title {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 600px) {
        .hero-container {
            padding: 0 1rem;
        }

        .featured-content {
            padding: 1.5rem;
        }

        .featured-actions {
            flex-direction: column;
        }

        .btn-hero {
            justify-content: center;
            width: 100%;
        }
    }
</style>

<!-- Swiper CSS (Include in <head> or right before usage) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<?php
// Mock Data (Replace with dynamic database rows from conn.php)
$new_releases = [
    ['id' => 101, 'title' => 'Timeless', 'artist' => 'Davido', 'cover' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=500&auto=format&fit=crop&q=80', 'tag' => 'Album'],
    ['id' => 102, 'title' => 'Raves & Roses', 'artist' => 'Rema', 'cover' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=500&auto=format&fit=crop&q=80', 'tag' => 'Album'],
    ['id' => 103, 'title' => 'Work of Art', 'artist' => 'Asake', 'cover' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=500&auto=format&fit=crop&q=80', 'tag' => 'Single'],
    ['id' => 104, 'title' => 'Love, Damini', 'artist' => 'Burna Boy', 'cover' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=500&auto=format&fit=crop&q=80', 'tag' => 'Album'],
    ['id' => 105, 'title' => '1999', 'artist' => 'Victony', 'cover' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=500&auto=format&fit=crop&q=80', 'tag' => 'EP'],
    ['id' => 106, 'title' => 'Tequila Ever After', 'artist' => 'Adekunle Gold', 'cover' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=500&auto=format&fit=crop&q=80', 'tag' => 'Album'],
];
?>

<!-- Music Slider Section -->
<section class="music-slider-section">
    <div class="slider-container">
        
        <!-- Section Header -->
        <div class="slider-header">
            <div>
                <h2 class="slider-title">New Releases</h2>
                <p class="slider-subtitle">Explore the latest trending tracks and albums</p>
            </div>
            
            <!-- Navigation Arrows -->
            <div class="slider-controls">
                <button class="swiper-button-prev-custom" aria-label="Previous">
                    <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
                </button>
                <button class="swiper-button-next-custom" aria-label="Next">
                    <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                </button>
            </div>
        </div>

        <!-- Swiper Container -->
        <div class="swiper music-swiper">
            <div class="swiper-wrapper">
                <?php foreach($new_releases as $item): ?>
                    <div class="swiper-slide">
                        <div class="music-card">
                            <div class="card-image-wrapper">
                                <img src="<?php echo $item['cover']; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" loading="lazy">
                                <span class="card-tag"><?php echo $item['tag']; ?></span>
                                
                                <a href="/play.php?id=<?php echo $item['id']; ?>" class="play-overlay-btn" title="Play Now">
                                    <svg viewBox="0 0 24 24" width="28" height="28" fill="currentColor">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </a>
                            </div>
                            
                            <div class="card-details">
                                <a href="/album.php?id=<?php echo $item['id']; ?>" class="music-title"><?php echo htmlspecialchars($item['title']); ?></a>
                                <a href="/artist.php?name=<?php echo urlencode($item['artist']); ?>" class="music-artist"><?php echo htmlspecialchars($item['artist']); ?></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>



<!-- Slider Styles -->
<style>
    .music-slider-section {
        padding: 2.5rem 0;
        background-color: #121212;
    }

    .slider-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .slider-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 1.5rem;
    }

    .slider-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #ffffff;
    }

    .slider-subtitle {
        color: #888888;
        font-size: 0.9rem;
        margin-top: 4px;
    }

    /* Custom Navigation Buttons */
    .slider-controls {
        display: flex;
        gap: 8px;
    }

    .swiper-button-prev-custom,
    .swiper-button-next-custom {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background-color: #242424;
        color: #ffffff;
        border: 1px solid #333333;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .swiper-button-prev-custom:hover,
    .swiper-button-next-custom:hover {
        background-color: #00e676;
        color: #000000;
        border-color: #00e676;
    }

    /* Music Card Design */
    .music-card {
        background: #181818;
        border-radius: 12px;
        padding: 12px;
        border: 1px solid #282828;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }

    .music-card:hover {
        transform: translateY(-4px);
        border-color: #383838;
    }

    .card-image-wrapper {
        position: relative;
        aspect-ratio: 1 / 1;
        border-radius: 8px;
        overflow: hidden;
    }

    .card-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .card-tag {
        position: absolute;
        top: 8px;
        left: 8px;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(4px);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
    }

    /* Play Button Hover Effect */
    .play-overlay-btn {
        position: absolute;
        bottom: 12px;
        right: 12px;
        width: 44px;
        height: 44px;
        background-color: #00e676;
        color: #000000;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        text-decoration: none;
    }

    .card-image-wrapper:hover .play-overlay-btn {
        opacity: 1;
        transform: translateY(0);
    }

    .play-overlay-btn:hover {
        transform: scale(1.08) !important;
        background-color: #00c853;
    }

    /* Text Details */
    .card-details {
        margin-top: 10px;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .music-title {
        color: #ffffff;
        font-weight: 700;
        font-size: 0.95rem;
        text-decoration: none;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .music-title:hover {
        color: #00e676;
    }

    .music-artist {
        color: #888888;
        font-size: 0.82rem;
        text-decoration: none;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .music-artist:hover {
        color: #cccccc;
    }

    @media (max-width: 600px) {
        .slider-container {
            padding: 0 1rem;
        }
    }
</style>

<!-- Initialize Swiper -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const musicSwiper = new Swiper('.music-swiper', {
            slidesPerView: 2,
            spaceBetween: 16,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.swiper-button-next-custom',
                prevEl: '.swiper-button-prev-custom',
            },
            breakpoints: {
                640: {
                    slidesPerView: 3,
                    spaceBetween: 16,
                },
                768: {
                    slidesPerView: 4,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 5,
                    spaceBetween: 20,
                },
                1280: {
                    slidesPerView: 6,
                    spaceBetween: 24,
                },
            },
        });
    });
</script>

<!-- Swiper CSS (Include in <head> if not already added) -->

<?php
// Mock Data (Replace with DB queries)
$genres = [
    ['name' => 'Afrobeats', 'count' => '1.2k+ tracks', 'icon' => '🔥', 'color' => '#e91e63'],
    ['name' => 'Hip Hop & Rap', 'count' => '850+ tracks', 'icon' => '🎤', 'color' => '#9c27b0'],
    ['name' => 'Amapiano', 'count' => '640+ tracks', 'icon' => '🎹', 'color' => '#ff9800'],
    ['name' => 'Reggae & Dancehall', 'count' => '420+ tracks', 'icon' => '🌴', 'color' => '#4caf50'],
    ['name' => 'R&B / Soul', 'count' => '510+ tracks', 'icon' => '🍷', 'color' => '#00bcd4'],
    ['name' => 'Gospel', 'count' => '300+ tracks', 'icon' => '🙏', 'color' => '#ffeb3b']
];

$featured_slides = [
    ['title' => 'Afrobeats Hits 2026', 'desc' => 'The hottest sounds dominating the charts globally right now.', 'img' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=800&auto=format&fit=crop&q=80', 'link' => '/playlist.php?id=1'],
    ['title' => 'Amapiano Explosions', 'desc' => 'Hard-hitting log drums and smooth piano melodies from South Africa.', 'img' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=800&auto=format&fit=crop&q=80', 'link' => '/playlist.php?id=2'],
    ['title' => 'Chill Vibe & R&B', 'desc' => 'Relax, unwind and vibe to smooth melodic rhythms.', 'img' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&auto=format&fit=crop&q=80', 'link' => '/playlist.php?id=3']
];
?>

<!-- Genre & Featured Slider Section -->
<section class="genre-slider-section">
    <div class="genre-slider-container">
        
        <!-- Aside Column (col-4) -->
        <aside class="genre-aside">
            <div class="aside-header">
                <h3 class="section-heading">Browse Genres</h3>
                <a href="/genres.php" class="see-all-btn">View All</a>
            </div>
            
            <div class="genre-list">
                <?php foreach($genres as $genre): ?>
                    <a href="/genre.php?name=<?php echo urlencode($genre['name']); ?>" class="genre-card">
                        <div class="genre-icon" style="background-color: <?php echo $genre['color']; ?>20; color: <?php echo $genre['color']; ?>;">
                            <?php echo $genre['icon']; ?>
                        </div>
                        <div class="genre-info">
                            <span class="genre-name"><?php echo htmlspecialchars($genre['name']); ?></span>
                            <span class="genre-count"><?php echo $genre['count']; ?></span>
                        </div>
                        <svg class="arrow-icon" viewBox="0 0 24 24" width="16" height="16"><path fill="currentColor" d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                    </a>
                <?php endforeach; ?>
            </div>
        </aside>

        <!-- Main Column (col-8)-->
        <main class="slider-main">
            <div class="main-header">
                <h3 class="section-heading">Featured Playlists</h3>
                <!-- Swiper Controls -->
                <div class="swiper-nav-buttons">
                    <button class="swiper-prev-gen" aria-label="Previous">
                        <svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
                    </button>
                    <button class="swiper-next-gen" aria-label="Next">
                        <svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                    </button>
                </div>
            </div>

            <!-- Swiper Container -->
            <div class="swiper genreSwiper">
                <div class="swiper-wrapper">
                    <?php foreach($featured_slides as $slide): ?>
                        <div class="swiper-slide">
                            <div class="featured-slide-card">
                                <img src="<?php echo $slide['img']; ?>" alt="<?php echo htmlspecialchars($slide['title']); ?>" class="slide-bg">
                                <div class="slide-overlay"></div>
                                <div class="slide-content">
                                    <span class="slide-tag">Curated Playlist</span>
                                    <h2 class="slide-title"><?php echo htmlspecialchars($slide['title']); ?></h2>
                                    <p class="slide-desc"><?php echo htmlspecialchars($slide['desc']); ?></p>
                                    <a href="<?php echo $slide['link']; ?>" class="btn-listen">
                                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                        Listen Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <!-- Pagination Dots -->
                <div class="swiper-pagination"></div>
            </div>
        </main>

    </div>
</section>

<!-- Swiper JS Library -->

<!-- CSS Styles -->
<style>
    .genre-slider-section {
        padding: 2.5rem 0;
        background-color: #121212;
    }

    .genre-slider-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: 1fr 2fr; /* 4 columns aside / 8 columns main ratio */
        gap: 2rem;
    }

    .section-heading {
        font-size: 1.4rem;
        font-weight: 800;
        color: #ffffff;
    }

    /* Aside Styles (Genres Menu) */
    .genre-aside {
        background-color: #181818;
        border: 1px solid #282828;
        border-radius: 16px;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
    }

    .aside-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.2rem;
    }

    .see-all-btn {
        color: #00e676;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
    }

    .genre-list {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .genre-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 10px 12px;
        background: #202020;
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .genre-card:hover {
        background: #282828;
        transform: translateX(4px);
    }

    .genre-icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .genre-info {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .genre-name {
        color: #ffffff;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .genre-count {
        color: #777777;
        font-size: 0.75rem;
    }

    .arrow-icon {
        color: #555555;
        transition: color 0.2s ease;
    }

    .genre-card:hover .arrow-icon {
        color: #00e676;
    }

    /* Main Styles (Swiper Slider) */
    .slider-main {
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .main-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.2rem;
    }

    .swiper-nav-buttons {
        display: flex;
        gap: 8px;
    }

    .swiper-prev-gen,
    .swiper-next-gen {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #242424;
        color: #ffffff;
        border: 1px solid #333333;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .swiper-prev-gen:hover,
    .swiper-next-gen:hover {
        background-color: #00e676;
        color: #000000;
        border-color: #00e676;
    }

    /* Slide Card */
    .featured-slide-card {
        position: relative;
        height: 400px;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        align-items: flex-end;
    }

    .slide-bg {
        position: absolute;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .slide-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(0deg, rgba(18,18,18,0.95) 0%, rgba(18,18,18,0.3) 60%, rgba(0,0,0,0) 100%);
    }

    .slide-content {
        position: relative;
        z-index: 2;
        padding: 2rem;
    }

    .slide-tag {
        color: #00e676;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .slide-title {
        font-size: 2rem;
        font-weight: 800;
        color: #ffffff;
        margin: 4px 0 8px 0;
    }

    .slide-desc {
        color: #cccccc;
        font-size: 0.95rem;
        margin-bottom: 1.2rem;
        max-width: 80%;
    }

    .btn-listen {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: #00e676;
        color: #000000;
        padding: 10px 20px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        transition: transform 0.2s ease, background-color 0.2s ease;
    }

    .btn-listen:hover {
        background-color: #00c853;
        transform: translateY(-2px);
    }

    /* Swiper Pagination Styling */
    .swiper-pagination-bullet {
        background: #ffffff;
        opacity: 0.4;
    }
    
    .swiper-pagination-bullet-active {
        background: #00e676 !important;
        opacity: 1;
        width: 20px;
        border-radius: 10px;
    }

    /* Responsive Breakpoints */
    @media (max-width: 992px) {
        .genre-slider-container {
            grid-template-columns: 1fr; /* Stack vertically on smaller screens */
        }
        
        .featured-slide-card {
            height: 320px;
        }

        .slide-title {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 600px) {
        .genre-slider-container {
            padding: 0 1rem;
        }
    }
</style>

<!-- Swiper Initialization -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const genreSwiper = new Swiper('.genreSwiper', {
            slidesPerView: 3,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 4500,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-next-gen',
                prevEl: '.swiper-prev-gen',
            },
        });
    });
</script>
<!-- Footer Section -->
<footer class="site-footer">
    <div class="footer-container">
        
        <!-- Top Footer: Brand & App Download Links -->
        <div class="footer-top">
            <div class="footer-brand">
                <a href="/" class="brand-logo">
                    <span class="logo-icon">🎵</span>
                    <span class="logo-text">Sky<span>Music</span></span>
                </a>
                <p class="brand-desc">
                    Stream, download, and discover millions of the latest songs, albums, and curated playlists anywhere, anytime.
                </p>
                <div class="app-download-badges">
                    <a href="#" class="app-badge">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 6.85c.62-.75 1.04-1.8 0.92-2.85-.9.04-2 .6-2.64 1.35-.58.67-1.09 1.76-.95 2.79 1.01.08 2.05-.54 2.67-1.29z"/></svg>
                        <div class="badge-text">
                            <small>Download on</small>
                            <span>App Store</span>
                        </div>
                    </a>
                    <a href="#" class="app-badge">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M3 20.5v-17c0-.55.33-.87.8-.57l12.8 8.5c.47.3.47.83 0 1.13L3.8 21.07c-.47.3-.8-.02-.8-.57z"/></svg>
                        <div class="badge-text">
                            <small>GET IT ON</small>
                            <span>Google Play</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Footer Navigation Columns -->
            <div class="footer-links-grid">
                <div class="footer-col">
                    <h4>Navigation</h4>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/charts.php">Top Charts</a></li>
                        <li><a href="/new-releases.php">New Releases</a></li>
                        <li><a href="/artists.php">Artists</a></li>
                        <li><a href="/playlists.php">Playlists</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Genres</h4>
                    <ul>
                        <li><a href="/genre.php?name=Afrobeats">Afrobeats</a></li>
                        <li><a href="/genre.php?name=Amapiano">Amapiano</a></li>
                        <li><a href="/genre.php?name=Hip-Hop">Hip-Hop & Rap</a></li>
                        <li><a href="/genre.php?name=Gospel">Gospel</a></li>
                        <li><a href="/genre.php?name=Reggae">Reggae & Dancehall</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="/about.php">About Us</a></li>
                        <li><a href="/contact.php">Contact & Support</a></li>
                        <li><a href="/upload.php">Artist Upload</a></li>
                        <li><a href="/privacy.php">Privacy Policy</a></li>
                        <li><a href="/terms.php">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <hr class="footer-divider">

        <!-- Bottom Footer: Social Links & Copyright -->
        <div class="footer-bottom">
            <p class="copyright">
                &copy; <?php echo date("Y"); ?> <strong><?php echo htmlspecialchars($company['name'] ?? 'SkyMusic'); ?></strong>. All rights reserved.
            </p>

            <div class="footer-socials">
                <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H7.5v-3H10V9.5C10 7.01 11.49 5.65 13.78 5.65c1.1 0 2.25.2 2.25.2v2.47h-1.27c-1.23 0-1.62.77-1.62 1.56V12h2.78l-.44 3h-2.34v6.8c4.56-.93 8-4.96 8-9.8z"/></svg></a>
                <a href="#" aria-label="Twitter"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.05c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/></svg></a>
                <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
                <a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a>
            </div>
        </div>

    </div>
</footer>

<!-- Bottom Fixed Mini Music Player (Boomplay Style) -->
<div class="fixed-mini-player">
    <div class="player-container">
        <div class="player-track">
            <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=100&auto=format&fit=crop&q=80" alt="Current Track" class="player-cover">
            <div class="player-info">
                <span class="player-title">Select a song to play</span>
                <span class="player-artist">SkyMusic Streaming</span>
            </div>
        </div>

        <div class="player-controls">
            <button class="player-btn" aria-label="Previous Track">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"/></svg>
            </button>
            <button class="player-btn btn-play-pause" aria-label="Play/Pause">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
            </button>
            <button class="player-btn" aria-label="Next Track">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
            </button>
        </div>

        <div class="player-actions">
            <button class="player-btn" aria-label="Mute/Unmute">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/></svg>
            </button>
        </div>
    </div>
</div>

<!-- Footer Styles -->
<style>
    /* Footer Layout */
    .site-footer {
        background-color: #0d0d0d;
        color: #a0a0a0;
        padding: 4rem 0 6rem 0; /* Extra bottom padding for the fixed player */
        border-top: 1px solid #222222;
        font-size: 0.9rem;
    }

    .footer-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .footer-top {
        display: grid;
        grid-template-columns: 1.2fr 2fr;
        gap: 3rem;
        margin-bottom: 3rem;
    }

    /* Brand Block */
    .brand-desc {
        margin: 1rem 0 1.5rem 0;
        line-height: 1.6;
        color: #888888;
        max-width: 380px;
    }

    .app-download-badges {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .app-badge {
        display: flex;
        align-items: center;
        gap: 10px;
        background-color: #1a1a1a;
        border: 1px solid #333333;
        color: #ffffff;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .app-badge:hover {
        border-color: #00e676;
        background-color: #222222;
    }

    .badge-text {
        display: flex;
        flex-direction: column;
    }

    .badge-text small {
        font-size: 0.65rem;
        color: #888888;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-text span {
        font-size: 0.85rem;
        font-weight: 700;
        line-height: 1.1;
    }

    /* Navigation Columns */
    .footer-links-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }

    .footer-col h4 {
        color: #ffffff;
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 1.2rem;
    }

    .footer-col ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-col li {
        margin-bottom: 0.75rem;
    }

    .footer-col a {
        color: #888888;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .footer-col a:hover {
        color: #00e676;
    }

    /* Footer Bottom */
    .footer-divider {
        border: none;
        border-top: 1px solid #222222;
        margin-bottom: 2rem;
    }

    .footer-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .copyright {
        color: #666666;
        font-size: 0.85rem;
    }

    .copyright strong {
        color: #888888;
    }

    .footer-socials {
        display: flex;
        gap: 12px;
    }

    .footer-socials a {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #1a1a1a;
        color: #aaaaaa;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .footer-socials a:hover {
        background-color: #00e676;
        color: #000000;
    }

    /* Fixed Bottom Mini Player */
    .fixed-mini-player {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 65px;
        background-color: #161616;
        border-top: 1px solid #282828;
        z-index: 2000;
        display: flex;
        align-items: center;
        padding: 0 2rem;
        backdrop-filter: blur(10px);
    }

    .player-container {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .player-track {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 250px;
    }

    .player-cover {
        width: 44px;
        height: 44px;
        border-radius: 6px;
        object-fit: cover;
    }

    .player-info {
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .player-title {
        color: #ffffff;
        font-weight: 600;
        font-size: 0.85rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .player-artist {
        color: #777777;
        font-size: 0.75rem;
    }

    .player-controls {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .player-btn {
        background: none;
        border: none;
        color: #cccccc;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.2s ease, transform 0.1s ease;
    }

    .player-btn:hover {
        color: #ffffff;
    }

    .btn-play-pause {
        width: 38px;
        height: 38px;
        background-color: #00e676;
        color: #000000;
        border-radius: 50%;
    }

    .btn-play-pause:hover {
        background-color: #00c853;
        color: #000000;
        transform: scale(1.05);
    }

    /* Responsive Breakpoints */
    @media (max-width: 992px) {
        .footer-top {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .footer-links-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .footer-container, .fixed-mini-player {
            padding: 0 1rem;
        }

        .footer-links-grid {
            grid-template-columns: 1fr;
        }

        .footer-bottom {
            flex-direction: column-reverse;
            align-items: flex-start;
        }

        .player-track {
            width: 180px;
        }

        .player-actions {
            display: none;
        }
    }
</style>

</body>
</html>