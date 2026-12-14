<?php
declare(strict_types=1);

function assetHref(string $path): string {
    return str_starts_with($path,'assets/') ? '../'.$path : $path;
}

// Use the same published previews and ordering on the homepage and dashboard.
function galleryPreviews(): array {
    $previews = static function (array $records, array $featured = []): array {
        $available = array_unique(array_filter(array_column($records, 'preview')));
        return array_values(array_unique(array_merge(array_intersect($featured, $available), $available)));
    };
    $credentials = $previews(rows('certifications'));
    $certificates = $previews(rows('certificates'), ['assets/docs/0.jpg', 'assets/docs/1.jpg', 'assets/docs/10.jpg']);
    return [
        'projects' => $previews(rows('projects'), ['assets/projects/3.jpg', 'assets/projects/0.jpg', 'assets/projects/4.jpg']),
        'certifications' => array_values(array_unique(array_merge(array_slice($certificates,0,3),$credentials,$certificates))),
        'credentials' => $credentials,
        'certificates' => $certificates,
        'services' => $previews(rows('services')),
        'resume' => $previews(rows('resume')),
    ];
}
