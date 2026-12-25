<?php

function renderArtistCard(array $artistData, $artistLink): string {
    $name = htmlspecialchars($artistData["name"]);
    $cover = htmlspecialchars($artistData["cover"]);

    return <<<HTML
        <li>
            <article class="artist-card">
                <img src="$cover" alt="$name"
                     class="artist-card-image" loading="lazy" />

                <div>
                    <div class="artist-card-name">$artistLink</div>
                    <div class="artist-card-type">Artiste</div>
                </div>
            </article>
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


function renderSongRow(array $songData, int $position): string {
    $name = htmlspecialchars($songData["name"]);
    $cover = htmlspecialchars($songData["cover"]);
    $duration = formatDuration((int) $songData["duration"]);
    $note = (float) $songData["note"];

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
            <article class="album-card">
                <img src="$cover" alt="$name"
                     class="album-card-image" loading="lazy" />

                <div>
                    <div class="album-card-name">$albumLink</div>
                    <div class="album-card-type">$year • Album</div>
                </div>
            </article>
        </li>
    HTML;
}
