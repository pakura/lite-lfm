<?php

return [
    'disks' => explode(',', env('LFM_DISKS', 'local,s3,public')),
    'default_disk' => env('LFM_DEFAULT_DISK', 'local'),
    'default_path' => env('LFM_DEFAULT_PATH', 'upload'),
    'root' => fn ($user) => $user ? "users/{$user->id}" : "guests",
    'authorize' => fn ($user, string $action, string $disk, string $path) => (bool) $user,
];
