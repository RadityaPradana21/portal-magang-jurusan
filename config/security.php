<?php

return [
    // true hanya jika header keamanan TIDAK dipasang oleh Nginx (lihat SecurityHeaders middleware)
    'headers_in_app' => (bool) env('SECURITY_HEADERS_IN_APP', false),
];
