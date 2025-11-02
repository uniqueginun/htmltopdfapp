<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $snappy = app()->make('snappy.pdf');
    
    // Convert header image to base64 for embedding
    $headerImagePath = public_path('header.png');
    $headerImageBase64 = base64_encode(file_get_contents($headerImagePath));
    $headerImage = 'data:image/png;base64,' . $headerImageBase64;

    // --- create SVG watermark ---
    $text = 'الحرمين';
    // SVG with rotation, font-size, and enough padding to control spacing when repeated
    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300">
  <style>
    @font-face {
      /* If you rely on a custom font, embed via base64 or ensure it's installed on the server */
    }
    .wm { font-family: "Sakkal Majalla", "Arial", sans-serif; font-size:60px; fill: #000000; fill-opacity:0.06; }
  </style>
  <g transform="translate(200,150) rotate(-20)">
    <text class="wm" x="0" y="0" text-anchor="middle" alignment-baseline="middle">$text</text>
  </g>
</svg>
SVG;
    
    // Create data URI for HTML usage
    $svgEncoded = rawurlencode($svg);
    $watermarkDataUri = "data:image/svg+xml;charset=utf-8," . $svgEncoded;

    // Set high quality options with header and footer
    $snappy->setOptions([
        'page-size' => 'A4',
        'margin-top' => 53,
        'margin-right' => 0,
        'margin-bottom' => 25,
        'margin-left' => 0,
        'encoding' => 'UTF-8',
        'enable-local-file-access' => true,
        'disable-smart-shrinking' => true,
        'header-html' => view('pdf.header', ['headerImage' => $headerImage])->render(),
        'footer-html' => view('pdf.footer')->render(),
        'footer-center' => '[page] / [toPage]',
        'footer-font-name' => 'Sakkal Majalla',
        'footer-font-size' => '12',
        'footer-spacing' => 10,
        'header-spacing' => 10,
    ]);

    // Render the welcome blade view
    $html = view('welcome', ['watermarkDataUri' => $watermarkDataUri])->render();

    return response()->stream(function () use ($snappy, $html) {
        echo $snappy->getOutputFromHtml($html);
    }, 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="file.pdf"',
    ]);
});
