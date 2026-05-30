<?php
/*
References:
- PHP Manual (Sessions, Output Buffering, Exit Control): https://www.php.net/manual/en/
- Bootstrap 5 Documentation (Alerts, Buttons, Layout): https://getbootstrap.com/docs/5.3/
- Bootstrap 5 Quick Snippets (VS Code Extension)
- CSS layout tweaked using Composer tool and Intelliphense (VS Code)
- 4222COMP Tutorial 17 (strcuture and methodology)
*/
require_once(__DIR__.'\oo_bll.inc.php');
require_once(__DIR__.'\fn_dal.inc.php');
//render the info in the phone summary card
function renderPhoneSummary(BLLSmartphone $phone): string {
    $phimgref = "img/phone/{$phone->id}.png";
    $phimg = file_exists($phimgref) ? $phimgref : "img/phone/blank.png";

    $toSummary= <<<HTML
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow">
            <img src="$phimg" class="card-img-top" alt="{$phone->model}">
            <div class="card-body">
                <h5 class="card-title">{$phone->model}</h5>
                <p class="card-text"><strong>Manufacturer:</strong> {$phone->manufacturer}</p>
                <p class="card-text"><strong>Score:</strong> {$phone->ratingScore}/10</p>
                <a href="smartphone.php?id={$phone->id}" class="btn btn-primary">More Info</a>
            </div>
        </div>
    </div>
HTML;
    
    return $toSummary;
}
//render info and assosiated images with the phone details page
function renderPhoneDetails(BLLSmartphone $phone): string {
    $phimgref = "img/phone/{$phone->id}.png";
    $phimg = file_exists($phimgref) ? $phimgref : "img/phone/blank.png";

    $toDetails = <<<OV
    <div class="container my-4">
        <div class="card shadow">
            <div class="row no-gutters">
                <div class="col-md-4">
                    <img src="$phimg" class="img-fluid p-3" alt="{$phone->model}">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h2 class="card-title">{$phone->model}</h2>
                        <h5 class="card-subtitle mb-3 text-muted">Manufacturer: {$phone->manufacturer}</h5>
                        <p><strong>Rating Score:</strong> {$phone->ratingScore}/10</p>
                        <p><strong>Screen Size:</strong> {$phone->screenSize}</p>
                        <p><strong>Screen Details:</strong> {$phone->screenDetails}</p>
                        <p><strong>Operating System:</strong> {$phone->operatingSystem}</p>
                        <p><strong>Release Date:</strong> {$phone->releaseDate}</p>
                        <p><strong>Internal Memory:</strong> {$phone->internalMemory} GB</p>
                        <p><strong>RAM:</strong> {$phone->ram}</p>
                        <p><strong>Dimensions (Width x Height x Depth):</strong> {$phone->width} x {$phone->height} x {$phone->depth}</p>
                        <p><strong>Weight:</strong> {$phone->weight}</p>
                        <p><strong>Camera Quality:</strong> {$phone->cameraQuality}</p>
                        <p><strong>Processor:</strong> {$phone->processorDetails}</p>
                        <p><strong>Recommendation:</strong> {$phone->recommendationDescription}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
OV;

    return $toDetails;
}
//reder the ranking table rows
function renderPhoneRow(BLLSmartphone $phone, int $rank): string{
    $phimgref = "img/phone/{$phone->id}.png";
    $phimg = file_exists($phimgref) ? $phimgref : "img/phone/blank.png";

    $toRow = <<<HTML
    <tr>
        <td>$rank</td>
        <td><img src="$phimg" alt="{$phone->model}" style="width: 50px; height: auto;"></td>
        <td>
            <a href="smartphone.php?id={$phone->id}">{$phone->manufacturer} - {$phone->model}</a>
        </td>
        <td>{$phone->ratingScore}/10</td>
    </tr>
    HTML;
    return $toRow;
}
//render the comments and reviews for the phone
function renderPhoneComments(array $reviews): string {
    $output = <<<HTML
    <div class="container my-4">
        <ul class="list-group">
    HTML;

    foreach ($reviews as $review) {
        $output = <<<HTML
            <li class="list-group-item">
                <div class="d-flex justify-content-between">
                    <strong>{$review['username']}</strong>
                    <span class="badge bg-primary">Rating: {$review['rating']}/10</span>
                </div>
                <p class="mt-2">{$review['comment']}</p>
                <small class="text-muted d-block text-start">Reviewed on {$review['timestamp']}</small>
            </li>
        HTML;
    }

    $output .= <<<HTML
        </ul>
    </div>
    HTML;

    return $output;
}
?>