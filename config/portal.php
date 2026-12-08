<?php

return [

    'pdf' => [
        'driver' => env('PDF_DRIVER', 'html'),
        'gotenberg_url' => env('GOTENBERG_URL', 'http://gotenberg:3000'),
    ],

];
