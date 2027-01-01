<?php

function renderArtistCard(array $artistData, $artistLink): string {
    $name = htmlspecialchars($artistData["name"]);
    $cover = htmlspecialchars($artistData["cover"]);

    return <<<HTML
        <li>
            <a href="$artistLink">
            <article class="artist-card">
                <img src="$cover" alt="$name"
                     class="artist-card-image" loading="lazy" />

                <div>
                    <div class="artist-card-name">$name</div>
                    <div class="artist-card-type">Artiste</div>
                </div>
            </article>
            </a>
        </li>
    HTML;
}


function renderArtistHeader(array $artistData): string {
    $name = htmlspecialchars($artistData["name"]);
    $cover = htmlspecialchars($artistData["cover"]);
    $listeners = formatListeners((int) $artistData["monthly_listeners"]);

    return <<<HTML
        <header class="artist-hero">
            <img src="$cover" alt="" aria-hidden="true"
                 class="artist-hero-background" />

            <div class="artist-hero-overlay"></div>

            <div class="artist-hero-content">
                <a href="artists.php" class="artist-back-link">
                    ← Artistes
                </a>

                <div class="artist-hero-details">
                    <img src="$cover" alt="$name"
                         class="artist-hero-cover" />

                    <div>
                        <div class="artist-hero-label">ARTISTE</div>
                        <h1 class="artist-hero-title">$name</h1>
                        <div class="artist-hero-listeners">
                            $listeners auditeurs mensuels
                        </div>
                    </div>
                </div>
            </div>
        </header>
    HTML;
}


function renderSongRow(array $songData, int $position, bool $isLiked): string {
    $name = htmlspecialchars($songData["name"]);
    $cover = htmlspecialchars($songData["cover"]);
    $duration = formatDuration((int) $songData["duration"]);
    $note = (float) $songData["note"];
    $songId = htmlspecialchars($songData["id"]);

    if ($isLiked === true) {
        $likeIconHTML = <<<HTML
            <svg viewBox="0 0 24 24"
                 width="22"
                 height="22"
                 fill="currentColor"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
            </svg>
        HTML;
        $likeLabel = htmlspecialchars("Ne plus aimer cette chanson");
    } else {
        $likeIconHTML = <<<HTML
            <svg viewBox="0 0 24 24"
                 width="22"
                 height="22"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
            </svg>
        HTML;
        $likeLabel = htmlspecialchars("Aimer cette chanson");
    }

    return <<<HTML
        <tr class="song-row">
            <td class="song-position">$position</td>

            <td>
                <div class="song-main">
                    <img src="$cover" alt="$name"
                         class="song-cover" loading="lazy" />

                    <span class="song-name">$name</span>
                </div>
            </td>

            <td class="song-rating">★ $note</td>
            <td class="song-duration">$duration</td>

            <td class="liked-song">
            <form action="like_song.php" method="POST" class="auth-form">
                <input type="hidden" name="song_id" value="$songId">
                <button type="submit" class="like-button" aria-label="$likeLabel">$likeIconHTML</button>
            </form>
            </td>
        </tr>
    HTML;
}

function renderAlbumCard(array $albumData, $albumLink): string {
    $name = htmlspecialchars($albumData["name"]);
    $cover = htmlspecialchars($albumData["cover"]);
    $year = null !== $albumData["release_date"]
        ? date("Y", strtotime($albumData["release_date"]))
        : "—";

    return <<<HTML
        <li>
            <a href="$albumLink">
            <article class="album-card">
                <img src="$cover" alt="$name"
                     class="album-card-image" loading="lazy" />

                <div>
                    <div class="album-card-name">$name</div>
                    <div class="album-card-type">$year • Album</div>
                </div>
            </article>
            </a>
        </li>
    HTML;
}

function renderAlbumHeader(array $albumData, string $songsCount): string {
    $albumName = htmlspecialchars($albumData["name"]);
    $artistName = htmlspecialchars($albumData["artist_name"]);
    $cover = htmlspecialchars($albumData["cover"]);

    $year = substr($albumData["release_date"], 0, 4);

    return <<<HTML
        <header class="album-header">

            <a href="artist.php?id={$albumData["artist_id"]}"
               class="artist-back-link">
                ← $artistName
            </a>

            <div class="album-header-content">
                <img src="$cover" alt="Pochette de $albumName"
                     class="album-cover" />

                <div class="album-info">
                    <span class="album-label">ALBUM</span>
                    <h1 class="album-title">$albumName</h1>
                    <p class="album-artist">$artistName</p>
                    <p class="album-meta">$year · $songsCount</p>
                </div>
            </div>

        </header>
    HTML;
}

function renderNavigation(): string {
    $logoutLink = "";
    $emailHTML = "";
    $loginLink = "";
    $registerLink = "";


    if (isset($_SESSION['user_id'])){
        $email = htmlspecialchars($_SESSION['user_email'], ENT_QUOTES, "UTF-8");
        $emailHTML = "<h3 class='usermail-display'>" . $email . "</h3>";
        $likedSongHTML = "<a href='liked_songs.php' class='navbar-link'>Mes likes ♥</a>";
        $logoutLink = "<a href='logout.php' class='logout-link'>Se déconnecter</a>";
    } else {
        $loginLink = "<a href='login.php' class='login-link'>Se connecter</a>";
        $registerLink = "<a href='register.php' class='register-link'>S'enregistrer</a>";
    }

    return <<<HTML
        <nav class="app-navbar">
            <a href="index.php" class="navbar-brand">
                LOW<span>IFY</span>
            </a>

            <div class="navbar-links">
                <a href="index.php" class="navbar-link">
                    Accueil
                </a>

                <a href="artists.php" class="navbar-link">
                    Artistes
                </a>

                $likedSongHTML
            </div>

            $logoutLink
            $emailHTML

            $loginLink
            $registerLink
        </nav>
    HTML;
}

function renderSearchSongRow(array $songData, int $position, bool $isLiked): string {
    $name = htmlspecialchars($songData["song_name"]);
    $cover = htmlspecialchars($songData["cover"]);
    $duration = formatDuration((int) $songData["duration"]);
    $note = (float) $songData["note"];
    $artistName = htmlspecialchars($songData["artist_name"]);
    $albumName = htmlspecialchars($songData["album_name"]);
    $songId = htmlspecialchars($songData["song_id"]);

    if ($isLiked === true) {
        $likeIconHTML = <<<HTML
            <svg viewBox="0 0 24 24"
                 width="22"
                 height="22"
                 fill="currentColor"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
            </svg>
        HTML;
        $likeLabel = htmlspecialchars("Ne plus aimer cette chanson");
    } else {
        $likeIconHTML = <<<HTML
            <svg viewBox="0 0 24 24"
                 width="22"
                 height="22"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
            </svg>
        HTML;
        $likeLabel = htmlspecialchars("Aimer cette chanson");
    }

    return <<<HTML
        <tr class="song-row search-song-row">
            <td class="song-position">$position</td>

            <td>
                <div class="song-main search-song-main">
                    <img src="$cover" alt="$name"
                         class="song-cover" loading="lazy" />

                    <div class="search-song-info">
                        <span class="song-name">$name</span>

                        <div class="search-song-meta">
                            <span class="search-song-artist">$artistName</span>
                            <span class="search-song-separator">•</span>
                            <span class="search-song-album">$albumName</span>
                        </div>
                    </div>
                </div>
            </td>

            <td class="song-rating">★ $note</td>
            <td class="song-duration">$duration</td>

            <td class="liked-song">
            <form action="like_song.php" method="POST" class="auth-form">
                <input type="hidden" name="song_id" value="$songId">
                <button type="submit" class="like-button" aria-label="$likeLabel">$likeIconHTML</button>
            </form>
            </td>
        </tr>
    HTML;

}

function renderSearchAlbumCard(array $albumData, $albumLink): string {
    $albumName = htmlspecialchars($albumData["album_name"]);
    $cover = htmlspecialchars($albumData["cover"]);
    $artistName = htmlspecialchars($albumData["artist_name"]);
    $year = null !== $albumData["release_date"]
        ? date("Y", strtotime($albumData["release_date"]))
        : "—";

    return <<<HTML
        <li>
            <a href="$albumLink">
            <article class="album-card">
                <img src="$cover" alt="$albumName"
                     class="album-card-image" loading="lazy" />

                <div>
                    <div class="album-card-name">$albumName</div>
                    <div class="album-card-type">$year • Album</div>
                    <div class="album-card-artist">$artistName</div>
                </div>
            </article>
            </a>
        </li>
    HTML;
}
