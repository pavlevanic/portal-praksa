<?php

return [
    
    'mentor_github_ids' => array_values(array_filter(array_map('trim', explode(',', (string) env('MENTOR_GITHUB_IDS', ''))))),

    'pdf' => [
        'driver' => env('PDF_DRIVER', 'html'),
        'gotenberg_url' => env('GOTENBERG_URL', 'http://gotenberg:3000'),
    ],

    'practice' => [
        'study_year' => env('PRACTICE_STUDY_YEAR', 'I година МАС'),
        'school_year' => env('PRACTICE_SCHOOL_YEAR', '2026./2027.'),
        'study_program' => env('PRACTICE_STUDY_PROGRAM', 'Информатика'),
        'center' => env('PRACTICE_CENTER', 'W3 Lab digital solutions d.o.o.'),
        'supervisor' => env('PRACTICE_SUPERVISOR', 'Владимир Вучковић'),
        'mentor' => env('PRACTICE_MENTOR', 'др Марко Смилић, доцент'),
        'center_short' => env('PRACTICE_CENTER_SHORT', 'W3 Lab'),
        'required_days' => env('PRACTICE_REQUIRED_DAYS', 15),
    ],

];
