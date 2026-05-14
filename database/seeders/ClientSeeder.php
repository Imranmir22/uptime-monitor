<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Website;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    private array $clients = [
        [
            'name' => 'client 1',
            'email' => 'client1@example.com',
            'websites' => [
                'https://google.com',
                'https://github.com',
            ],
        ],
        [
            'name' => 'client 2',
            'email' => 'client2@example.com',
            'websites' => [
                'https://stackoverflow.com',
                'https://laravel.com',
                'https://vuejs.org',
            ],
        ],
    ];

    public function run(): void
    {
        foreach ($this->clients as $clientData) {
            $client = Client::firstOrCreate(
                ['email' => $clientData['email']],
                ['name' => $clientData['name']],
            );

            foreach ($clientData['websites'] as $url) {
                Website::firstOrCreate(
                    ['client_id' => $client->id, 'url' => $url],
                );
            }
        }
    }
}
