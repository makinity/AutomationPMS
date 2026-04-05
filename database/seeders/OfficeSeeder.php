<?php

namespace Database\Seeders;

use App\Models\Office;
use Illuminate\Database\Seeder;

class OfficeSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        collect([
            [
                'code' => 'ICTU',
                'name' => 'Information and Communications Technology Unit',
                'is_active' => true,
            ],
            [
                'code' => 'HRMO',
                'name' => 'Human Resource Management Office',
                'is_active' => true,
            ],
            [
                'code' => 'ODG',
                'name' => 'Office of the Director General',
                'is_active' => true,
            ],
        ])->each(fn (array $office) => Office::updateOrCreate(
            ['code' => $office['code']],
            $office,
        ));
    }
}
