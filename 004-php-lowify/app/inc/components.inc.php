<?php

function renderArtistCard(array $artistData): string {
    $name = $artistData["name"];
    $cover = $artistData["cover"];

    return <<<HTML
        <li class="col">
            <div class="card h-100 bg-body-tertiary border-0 rounded-3 p-2 p-sm-3">
                <div class="ratio ratio-1x1 mb-3">
                    <img src="$cover" alt="$name" class="rounded-circle object-fit-cover shadow" loading="lazy" />
                </div>
                <div class="card-body p-0">
                    <div class="fw-bold text-truncate">$name</div>
                    <div class="small text-body-secondary">Artiste</div>
                </div>
            </div>
        </li>
    HTML;
}
