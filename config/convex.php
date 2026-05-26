<?php

return [
    'enabled' => (bool) env('CONVEX_ENABLED', false),
    'url' => env('CONVEX_URL', 'https://<your-project>.convex.cloud'),
    'deployment' => env('CONVEX_DEPLOYMENT', ''),
];
