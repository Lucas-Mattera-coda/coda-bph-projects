<?php

function renderArtistCard(array $artistData, $artistLink): string {
    $name = htmlspecialchars($artistData["name"]);
    $cover = htmlspecialchars($artistData["cover"]);

    return <<<HTML
        <li class="col">
            <div class="card h-100 bg-body-tertiary border-0 rounded-3 p-2 p-sm-3">
                <div class="ratio ratio-1x1 mb-3">
                    <img src="$cover" alt="$name" class="rounded-circle object-fit-cover shadow" loading="lazy" />
                </div>
                <div class="card-body p-0">
                    <div class="fw-bold text-truncate">$artistLink</div>
                    <div class="small text-body-secondary">Artiste</div>
                </div>
            </div>
        </li>
    HTML;
}


function renderArtistHeader(array $artistData): string {
    $name = htmlspecialchars($artistData["name"]);
    $cover = htmlspecialchars($artistData["cover"]);
    $listeners = formatListeners((int) $artistData["monthly_listeners"]);

    return <<<HTML
        <header class="position-relative overflow-hidden p-3 p-md-4 pt-5">
            <img src="$cover" alt="" aria-hidden="true" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" />
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-black bg-opacity-50 bg-gradient"></div>

            <div class="position-relative">
            <a href="artists.php" class="d-inline-block mb-4 small link-light link-underline-opacity-0 link-underline-opacity-75-hover">
                ← Artistes
            </a>
            <div class="row align-items-end g-4">
                <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                    <div class="ratio ratio-1x1">
                        <img src="$cover" alt="$name" class="rounded-circle object-fit-cover shadow-lg" />
                    </div>
                </div>
                <div class="col-12 col-sm">
                    <div class="small fw-semibold">Artiste</div>
                    <h1 class="display-3 fw-bold text-break mb-2">$name</h1>
                    <div class="text-white text-opacity-75">$listeners auditeurs mensuels</div>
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
        <tr>
            <td class="text-body-secondary text-end">$position</td>
            <td>
                <div class="d-flex align-items-center gap-3">
                    <img src="$cover" alt="$name" width="40" height="40" class="rounded-1 object-fit-cover flex-shrink-0" loading="lazy" />
                    <span class="fw-semibold text-truncate">$name</span>
                </div>
            </td>
            <td class="text-body-secondary text-nowrap">★ $note</td>
            <td class="text-body-secondary text-end font-monospace">$duration</td>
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
        <li class="col">
            <div class="card h-100 bg-body-tertiary border-0 rounded-3 p-2 p-sm-3">
                <div class="ratio ratio-1x1 mb-3">
                    <img src="$cover" alt="$name" class="rounded-2 object-fit-cover shadow" loading="lazy" />
                </div>
                <div class="card-body p-0">
                    <div class="fw-bold text-truncate text-capitalize">$albumLink</div>
                    <div class="small text-body-secondary">$year • Album</div>
                </div>
            </div>
        </li>
    HTML;
}
