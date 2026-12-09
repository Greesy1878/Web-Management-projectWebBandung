<?php

namespace App\Database;

use Illuminate\Database\Connectors\PostgresConnector;

class NeonPostgresConnector extends PostgresConnector
{
    protected function getDsn($config)
    {
        $host = $config['host'] ?? '';

        if (! str_ends_with($host, '.neon.tech')) {
            return parent::getDsn($config);
        }

        $endpoint = explode('.', $host, 2)[0];
        $endpoint = preg_replace('/-pooler$/', '', $endpoint);

        if (! preg_match('/^ep-[a-z0-9-]+$/i', $endpoint)) {
            return parent::getDsn($config);
        }

        return parent::getDsn($config).";options='endpoint={$endpoint}'";
    }
}
