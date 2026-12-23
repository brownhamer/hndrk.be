<?php #=========================================================================

$HOME = onLocalhost() ? 'http://localhost:8000' : 'https://hndrk.be';

#-------------------------------------------------------------------------------
$hndrkpages = [
    'hndrk' => "hndrk.be",
];

#-------------------------------------------------------------------------------
# External link icons created using:
# https://t3.gstatic.com/faviconV2?client=SOCIAL&type=FAVICON&fallback_opts=TYPE,SIZE,URL&url=https://muzikantenbank.net/&size=16

# Links to various sites, also useable in Markdown using [BOBLINK_<key>]
$hndrklinks = [
    'hndrk' => [
        'url'  => $HOME,
        'text' => 'hndrk.be',
        #'icon' => $PATH_TO_ROOT.'/images/favicon/favicon-16.png',
        'tag'  => 'Not Born Yet',
    ],

    'alt0' => [
        'url'  => 'https://alt0.nl/',
        'text' => 'Alt0.nl',
    ],
    'bob' => [
        'url'  => 'https://bunchofbunk.nl/',
        'text' => 'BunchOfBunk.nl',
    ],
    'dgt' => [
        'url'  => 'https://degoedetweeling.net/',
        'text' => 'deGoedeTweeling.net',
    ],
    'nieklin' => [
        'url'  => 'https://nieklin.nl/',
        'text' => 'Nieklin.nl',
    ],
    'mail' => [
        'url'  => 'mailto:dgd@hndrk.be',
        'text' => 'Mail',
    ],
];

#============================================================================ ?>
