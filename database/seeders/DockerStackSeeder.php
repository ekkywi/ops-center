<?php

namespace Database\Seeders;

use App\Models\DockerStack;
use Illuminate\Database\Seeder;

class DockerStackSeeder extends Seeder
{
    public function run()
    {
        // Kosongkan tabel sebelum seed agar tidak duplikat
        DockerStack::truncate();

        $stacks = [
            [
                'label' => '🟢 Node.js (Alpine)',
                'value' => 'node',
                'image' => 'bitnami/node',
                'tags'  => ['20', '22', '24', 'latest'],
                'default_port' => 3000,
                // Node.js biasanya butuh NODE_ENV (production/development)
                'env_keys' => ['NODE_ENV', 'PORT'],
            ],
            [
                'label' => '🔴 Laravel (Bitnami)',
                'value' => 'laravel',
                'image' => 'bitnami/laravel',
                'tags'  => ['11', '12', '13', 'latest'],
                'default_port' => 8000,
                // Laravel butuh App Key dan Koneksi Database
                'env_keys' => ['APP_KEY', 'APP_DEBUG', 'DB_HOST', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD'],
            ],
            [
                'label' => '🐍 Python (Slim)',
                'value' => 'python',
                'image' => 'python',
                'tags'  => ['3.12-slim', '3.13-slim', '3.14-rc-slim'],
                'default_port' => 8000,
                // Python murni biasanya tidak mewajibkan env khusus, kita set NULL
                'env_keys' => null,
            ],
            [
                'label' => '🐹 Go (Golang)',
                'value' => 'go',
                'image' => 'golang',
                'tags'  => ['1.24-alpine', '1.25-alpine', 'latest'],
                'default_port' => 8080,
                // Golang juga biasanya konfigurasi via code/flag, kita set NULL
                'env_keys' => null,
            ],
            [
                'label' => '🐘 PostgreSQL',
                'value' => 'postgres',
                'image' => 'bitnami/postgresql',
                'tags'  => ['16', '17', '18', 'latest'],
                'default_port' => 5432,
                // Bitnami Postgres butuh password & user
                'env_keys' => ['POSTGRESQL_PASSWORD', 'POSTGRESQL_USERNAME', 'POSTGRESQL_DATABASE'],
            ],
            [
                'label' => '🐬 MySQL Database',
                'value' => 'mysql',
                'image' => 'bitnami/mysql',
                'tags'  => ['8.0', '8.4', '9.0', 'latest'],
                'default_port' => 3306,
                // Bitnami MySQL standard envs
                'env_keys' => ['MYSQL_ROOT_PASSWORD', 'MYSQL_DATABASE', 'MYSQL_USER', 'MYSQL_PASSWORD'],
            ],
            [
                'label' => '🔺 Redis (Cache)',
                'value' => 'redis',
                'image' => 'bitnami/redis',
                'tags'  => ['7.2', '7.4', '8.0', 'latest'],
                'default_port' => 6379,
                // Redis butuh password
                'env_keys' => ['REDIS_PASSWORD'],
            ],
            [
                'label' => '🕸️ Nginx Web Server',
                'value' => 'nginx',
                'image' => 'bitnami/nginx',
                'tags'  => ['1.26', '1.28', 'latest'],
                'default_port' => 80,
                // Nginx Static biasanya tidak butuh env variable
                'env_keys' => null,
            ],
        ];

        foreach ($stacks as $stack) {
            DockerStack::create($stack);
        }
    }
}
