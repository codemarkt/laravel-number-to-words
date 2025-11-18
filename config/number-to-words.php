<?php

return [
    'locale' => env('NUMBER_TO_WORDS_LOCALE', null),
    'fallback_locale' => env('NUMBER_TO_WORDS_FALLBACK_LOCALE', 'en'),
    'case' => env('NUMBER_TO_WORDS_CASE', 'lowercase'), // lowercase|uppercase|ucfirst
    'separator' => env('NUMBER_TO_WORDS_SEPARATOR', ' '),
];
