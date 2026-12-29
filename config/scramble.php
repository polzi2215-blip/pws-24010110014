<?php

use Dedoc\Scramble\Http\Middleware\RestrictedDocsAccess;

return [
    'api_path' => 'api',

    'api_domain' => null,

    'export_path' => 'api.json',

    'cache' => [
        'key' => 'scramble.openapi',
        'store' => 'file',
    ],

    'openapi_version' => \Dedoc\Scramble\OpenApiVersion::V3_1,

    'info' => [
        'version' => env('API_VERSION', '0.0.1'),

        'description' => <<<'MD'
# Web Service API Wilayah

REST API untuk mengelola data wilayah Indonesia yang terdiri dari Province (Provinsi), City (Kota), dan District (Kecamatan).

## Autentikasi

API menggunakan autentikasi JWT (JSON Web Token).

Cara menggunakan API:

1. Kirim request POST ke `/api/auth/login`.
2. Masukkan email dan password yang valid.
3. Salin `access_token` dari respons login.
4. Gunakan token pada header setiap request yang membutuhkan autentikasi.

Format header:

`Authorization: Bearer <access_token>`

## Hak Akses

| Fitur | Admin | User |
|---|---|---|
| Melihat data wilayah | Ya | Ya |
| Menambah data wilayah | Ya | Tidak |
| Mengubah data wilayah | Ya | Tidak |
| Menghapus data wilayah | Ya | Tidak |
| Memulihkan data wilayah | Ya | Tidak |

## Keterangan

- Pengguna harus login untuk mengakses endpoint API yang dilindungi.
- Pengelolaan data wilayah memerlukan permission `manage-regions`.
- Pemulihan data wilayah memerlukan permission `restore-regions`.
- Data yang dihapus menggunakan mekanisme Soft Delete.
- API menggunakan HTTP status code untuk menunjukkan hasil request, termasuk 401, 403, 404, 409, dan 422.
MD,
    ],

    'ui' => [
        'title' => null,
    ],

    'dev_tools' => [
        'enabled' => env('SCRAMBLE_DEV_TOOLS', env('APP_DEBUG', false)),
    ],

    'renderer' => 'elements',

    'renderers' => [
        'elements' => [
            'view' => 'scramble::docs',
            'theme' => 'light',
            'hideTryIt' => false,
            'hideSchemas' => false,
            'logo' => '',
            'tryItCredentialsPolicy' => 'include',
            'layout' => 'responsive',
            'router' => 'hash',
        ],

        'scalar' => [
            'view' => 'scramble::scalar',
            'cdn' => 'https://cdn.jsdelivr.net/npm/@scalar/api-reference',
            'theme' => 'laravel',
            'proxyUrl' => 'https://proxy.scalar.com',
            'darkMode' => false,
            'showDeveloperTools' => 'never',
            'agent' => ['disabled' => true],
            'credentials' => 'include',
        ],

        'fabric' => [
            'view' => 'scramble::fabric',
        ],
    ],

    'servers' => null,

    'enum_cases_description_strategy' => 'description',

    'enum_cases_names_strategy' => false,

    'enum_cases_auto_description_strategy' => false,

    'flatten_deep_query_parameters' => true,

    'middleware' => [
        'web',
        RestrictedDocsAccess::class,
    ],

    'extensions' => [],

    'security_strategy' =>
        \Dedoc\Scramble\SecurityDocumentation\MiddlewareAuthSecurityStrategy::class,
];