<?php

return [
    'driver' => getenv('QUEUE_DRIVER') ?: 'redis',
    'default_queue' => 'default',
];
