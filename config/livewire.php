<?php

use App\Http\Middleware\AuthorizeAdminUpload;

return [
    'temporary_file_upload' => [
        // Keep unvalidated uploads outside public storage, regardless of the default disk.
        'disk' => 'local',
        'directory' => 'livewire-tmp',
        'rules' => [
            'required', 'file', 'max:5120',
            'mimes:jpg,jpeg,png,webp',
            'mimetypes:image/jpeg,image/png,image/webp',
            'extensions:jpg,jpeg,png,webp',
            'dimensions:max_width=8000,max_height=8000',
        ],
        // Uploads exist only in the package CMS; public enquiry preparation never uploads files.
        'middleware' => [AuthorizeAdminUpload::class, 'throttle:60,1'],
        'preview_mimes' => ['jpg', 'jpeg', 'png', 'webp'],
        'max_upload_time' => 5,
        'cleanup' => true,
    ],
];
