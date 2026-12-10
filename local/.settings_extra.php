<?php
return array (
        'routing' => [
                'value' => [
                        'config' => ['web.php','api.php', 'x.php'],
                    ]
            ],
        // Абсолютный путь к логам; пустое значение использует /local/.logs/ в webroot.
        'x_logs_path' => [
                'value' => '',
            ],
        // Абсолютный путь к секретам
        'x_secrets_path' => [
                'value' => '',
            ]
    );
