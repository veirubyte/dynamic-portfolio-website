<?php
declare(strict_types=1);

// Field order is also the admin form order. A trailing ? marks optional input.
return [
    'personal_info' => [
        'label' => 'About', 'item' => 'profile', 'art' => 0, 'single' => true,
        'hint' => 'Name, biography, education and contact links',
        'fields' => [
            'name' => ['Full name', 'text', 90],
            'headline' => ['Professional title', 'text', 110],
            'location' => ['Location', 'text', 100],
            'bio' => ['About me', 'long', 1600],
            'education' => ['Education', 'long', 650],
            'awards' => ['Achievements and activities', 'long?', 850],
            'email' => ['Contact email', 'email', 180],
            'github' => ['GitHub', 'url?', 600],
            'linkedin' => ['LinkedIn', 'url?', 600],
            'facebook' => ['Facebook', 'url?', 600],
            'welcome' => ['Welcome heading', 'text', 55],
        ],
    ],
    'projects' => [
        'label' => 'Projects', 'item' => 'project', 'art' => 1,
        'hint' => 'Live deployments and screenshots',
        'fields' => [
            'name' => ['Project name', 'text', 120],
            'category' => ['Category', 'text', 65],
            'description' => ['Description', 'long', 650],
            'url' => ['Live project URL', 'url', 850],
            'preview' => ['Screenshot', 'image?', 850],
        ],
    ],
    'services' => [
        'label' => 'Services', 'item' => 'service', 'art' => 2,
        'hint' => 'What you offer and how you work',
        'fields' => [
            'name' => ['Service name', 'text', 110],
            'description' => ['Description', 'long', 850],
            'preview' => ['Picture', 'image?', 850],
        ],
    ],
    'experience' => [
        'label' => 'Experience', 'item' => 'entry', 'art' => 3,
        'hint' => 'Work, leadership and education',
        'fields' => [
            'name' => ['Role or qualification', 'text', 160],
            'organization' => ['Company, organization or school', 'text', 165],
            'kind' => ['Type', 'choice', ['Work','Leadership','Education']],
            'start_date' => ['Start date', 'date', 10],
            'end_date' => ['End date (leave blank for present)', 'date?', 10],
            'description' => ['Highlights', 'long', 1000],
        ],
    ],
    'skills' => [
        'label' => 'Skills', 'item' => 'skill', 'art' => 4,
        'hint' => 'Proficiency, tools and scrolling logos',
        'fields' => [
            'name' => ['Skill name', 'text', 75],
            'category' => ['Category', 'choice', ['Languages','Frameworks & tools','Design & software','Professional']],
            'proficiency' => ['Proficiency (1–100)', 'number?', 100],
            'logo' => ['Technology logo', 'icon?', 850],
        ],
    ],
    'certifications' => [
        'label' => 'Certifications', 'item' => 'certification', 'art' => 5,
        'hint' => 'Professional credentials and validity',
        'fields' => [
            'name' => ['Credential', 'text', 160],
            'issuer' => ['Issuer', 'text', 160],
            'issued' => ['Issue date', 'date', 10],
            'expires' => ['Expiry date', 'date?', 10],
            'document' => ['Credential file or verification link', 'document', 850],
            'preview' => ['Badge', 'image?', 850],
        ],
    ],
    'certificates' => [
        'label' => 'Certificates', 'item' => 'certificate', 'art' => 6,
        'hint' => 'Courses, events and recognition',
        'fields' => [
            'name' => ['Title', 'text', 180],
            'issuer' => ['Organization', 'text', 150],
            'category' => ['Type', 'choice', ['Training','Participation','Recognition']],
            'year' => ['Year', 'year', 4],
            'document' => ['Certificate file or link', 'document', 850],
            'preview' => ['Thumbnail', 'image?', 850],
        ],
    ],
    'resume' => [
        'label' => 'Résumé', 'item' => 'résumé', 'art' => 6, 'single' => true,
        'hint' => 'Downloadable résumé and preview',
        'fields' => [
            'name' => ['Document title', 'text', 100],
            'document' => ['Résumé PDF or link', 'document', 850],
            'preview' => ['Page preview', 'image?', 850],
        ],
    ],
];
