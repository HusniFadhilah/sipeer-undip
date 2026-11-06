<?php

return [
    'default_subject_prefix' => '[DIPONEGORO]',
    'default_from_name' => 'Universitas Diponegoro',

    'senders' => [
        'academic' => [
            'enabled' => env('NEWSLETTER_ACADEMIC_ENABLED', false),
            'mailer' => 'newsletter_academic',
            'address' => env('NEWSLETTER_ACADEMIC_USERNAME'),
            'name' => env('NEWSLETTER_ACADEMIC_FROM_NAME', env('MAIL_FROM_NAME', 'SIPEER UNDIP')),
        ],
        'employer' => [
            'enabled' => env('NEWSLETTER_EMPLOYER_ENABLED', false),
            'mailer' => 'newsletter_employer',
            'address' => env('NEWSLETTER_EMPLOYER_USERNAME'),
            'name' => env('NEWSLETTER_EMPLOYER_FROM_NAME', env('MAIL_FROM_NAME', 'SIPEER UNDIP')),
        ],
    ],
];
