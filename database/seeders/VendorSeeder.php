<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            [
                'name' => 'Netflix',
                'website' => 'https://netflix.com',
                'description' => 'Streaming entertainment service',
            ],
            [
                'name' => 'Spotify',
                'website' => 'https://spotify.com',
                'description' => 'Music and podcast streaming',
            ],
            [
                'name' => 'Microsoft 365',
                'website' => 'https://microsoft.com/microsoft-365',
                'description' => 'Office productivity suite',
            ],
            [
                'name' => 'Adobe Creative Cloud',
                'website' => 'https://adobe.com/creativecloud',
                'description' => 'Design and creative software',
            ],
            [
                'name' => 'GitHub Pro',
                'website' => 'https://github.com',
                'description' => 'Version control and development platform',
            ],
            [
                'name' => 'AWS',
                'website' => 'https://aws.amazon.com',
                'description' => 'Cloud computing services',
            ],
            [
                'name' => 'Figma',
                'website' => 'https://figma.com',
                'description' => 'Design and prototyping platform',
            ],
            [
                'name' => 'Notion',
                'website' => 'https://notion.so',
                'description' => 'All-in-one workspace',
            ],
        ];

        foreach ($vendors as $vendor) {
            Vendor::create($vendor);
        }
    }
}
