<?php

// Template for site/config/main.php (main.php is git-ignored).
// Copy this file to main.php and adjust as needed.

return [
    'language' => 'de',
    'locale' => 'de_DE',
    'theme' => 'default',
    'enabledPlugins' => 'twig,markdown,imagine,admin',
    'plugins' => [
        'markdown' => [
            'flavor' => 'gfm',
        ],
        'imagine' => [
            'collections' => [
                'gallery' => [
                    'cache' => true,
                    'quality' => 90,
                    'filters' => [
                        'thumbnail' => [
                            'size' => [800, 800],
                            'mode' => 'inset',
                        ],
                    ],
                ],
            ],
        ],
    ],
    'components' => [
        'urlManager' => [
            'niceUrls' => true,
        ],
    ],
    'imap' => [
        'mailbox' => '{mail.example.com:993/imap/ssl}INBOX',
        'username' => '<username>',
        'password' => '<password>',
    ],
];
