<?php

return [

  'paths' => ['api/*'],

  'allowed_methods' => ['*'],

  'allowed_origins' => ['http://localhost:40080'], // ← Remix側のURLを明示

  'allowed_origins_patterns' => [],

  'allowed_headers' => ['*'],

  'exposed_headers' => [],

  'max_age' => 0,

  'supports_credentials' => true, // ← フロントエンドとバックエンド間での認証情報の共有を許可

];
