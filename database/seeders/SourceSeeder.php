<?php

namespace Database\Seeders;

use App\Models\Source;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SourceSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //create 10 enabled sources
        Source::factory()->count(10)->create();

        //create 1 default source
        Source::factory()->isDefault()->create();

        //create 1 disabled source
        Source::factory()->isNotEnabled()->create();
    }


}
