<?php

return [
    'driver' => getenv('CACHE_DRIVER') ?: 'redis',
    'ttl' => 300,
];
