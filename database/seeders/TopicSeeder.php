<?php

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = ['Teknologi', 'Kesehatan', 'Pendidikan', 'Lingkungan', 'Ekonomi'];

        foreach($items as $item) {
            Topic::firstOrCreate([
                'topik' => $item,
            ]);
        }
    }
}
