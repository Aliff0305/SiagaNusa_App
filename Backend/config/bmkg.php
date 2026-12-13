<?php

return [
    'http' => [
        'timeout' => (int) env('BMKG_HTTP_TIMEOUT', 15),
        'retry_times' => (int) env('BMKG_HTTP_RETRY_TIMES', 2),
        'retry_sleep_ms' => (int) env('BMKG_HTTP_RETRY_SLEEP_MS', 500),
    ],

    'cache_prefix' => 'bmkg_feed:',

    'feeds' => [
        // Data Terbuka BMKG (TEWS) - Real-time & Terkini
        'datagempa' => [
            'url' => 'https://data.bmkg.go.id/DataMKG/TEWS/autogempa.json',
            'category' => 'realtime',
            'format' => 'json',
            'cache_bust' => false,
            'ttl' => 120,
            'sync_interval_minutes' => 1,
            'description' => 'Data gempabumi terbaru (Data Terbuka BMKG - autogempa.json)',
        ],
        'gempaterkini' => [
            'url' => 'https://data.bmkg.go.id/DataMKG/TEWS/gempaterkini.json',
            'category' => 'realtime',
            'format' => 'json',
            'cache_bust' => false,
            'ttl' => 180,
            'sync_interval_minutes' => 2,
            'description' => 'Daftar 15 gempabumi M 5.0+ terkini (Data Terbuka BMKG)',
        ],
        'gempadirasakan' => [
            'url' => 'https://data.bmkg.go.id/DataMKG/TEWS/gempadirasakan.json',
            'category' => 'realtime',
            'format' => 'json',
            'cache_bust' => false,
            'ttl' => 180,
            'sync_interval_minutes' => 2,
            'description' => 'Daftar 15 gempabumi dirasakan terkini (Data Terbuka BMKG)',
        ],
        'autogempa_xml' => [
            'url' => 'https://data.bmkg.go.id/DataMKG/TEWS/autogempa.xml',
            'category' => 'realtime',
            'format' => 'xml',
            'cache_bust' => false,
            'ttl' => 120,
            'sync_interval_minutes' => 1,
            'description' => 'Data gempabumi terbaru format XML (Data Terbuka BMKG)',
        ],
        'gempaterkini_xml' => [
            'url' => 'https://data.bmkg.go.id/DataMKG/TEWS/gempaterkini.xml',
            'category' => 'catalog',
            'format' => 'xml',
            'cache_bust' => false,
            'ttl' => 300,
            'sync_interval_minutes' => 5,
            'description' => 'Daftar 15 gempabumi M 5.0+ format XML (Data Terbuka BMKG)',
        ],
        'gempadirasakan_xml' => [
            'url' => 'https://data.bmkg.go.id/DataMKG/TEWS/gempadirasakan.xml',
            'category' => 'catalog',
            'format' => 'xml',
            'cache_bust' => false,
            'ttl' => 300,
            'sync_interval_minutes' => 5,
            'description' => 'Daftar 15 gempabumi dirasakan format XML (Data Terbuka BMKG)',
        ],
    ],
];
