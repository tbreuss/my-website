<?php

// Template for site/config/main.php (main.php is git-ignored).
// Copy this file to main.php and adjust as needed.

return [
    'language' => 'de',
    'locale' => 'de_DE',
    'theme' => 'default',
    'enabledPlugins' => 'twig,markdown',
    'plugins' => [
        'markdown' => [
            'flavor' => 'gfm',
        ],
    ],
    'components' => [
        'urlManager' => [
            'niceUrls' => true,
        ],
    ],
    'imap' => [
        'mailbox' => '{mail.example.com:993/imap/ssl}INBOX',
        'username' => 'foto@example.com',
        'password' => 'secret',
    ],
];
