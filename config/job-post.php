<?php

return [
    // Dedicated queue so job posts deadline close.
    // Run: php artisan queue:work --queue=job-deadlines,default
    'queue' => env('POLL_QUEUE', 'job-deadlines'),
];
