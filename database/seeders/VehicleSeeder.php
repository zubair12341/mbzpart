<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VehicleMake;
use App\Models\VehicleModel;
use App\Models\VehicleYear;
use Illuminate\Support\Str;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        // ---- 1. Seed years 1990–2024 ----
        $yearIds = [];
        foreach (range(2024, 1990) as $yr) {
            $record = VehicleYear::firstOrCreate(['year' => $yr], ['is_active' => true]);
            $yearIds[$yr] = $record->id;
        }
        $this->command->info('✓ Vehicle years seeded (1990–2024).');

        // ---- 2. Seed makes ----
        $makes = [
            ['name' => 'Mercedes-Benz', 'slug' => 'mercedes-benz'],
            ['name' => 'Mercedes-AMG',  'slug' => 'mercedes-amg'],
            ['name' => 'Mercedes-EQ',   'slug' => 'mercedes-eq'],
            ['name' => 'Maybach',        'slug' => 'maybach'],
        ];

        $makeIds = [];
        foreach ($makes as $make) {
            $record = VehicleMake::updateOrCreate(
                ['slug' => $make['slug']],
                ['name' => $make['name'], 'is_active' => true, 'sort_order' => 0]
            );
            $makeIds[$make['slug']] = $record->id;
        }
        $this->command->info('✓ Vehicle makes seeded.');

        // ---- 3. Model catalog with year ranges ----
        // Format: [make_slug, model_name, trim_or_null, from_year, to_year]
        $models = [

            // ── C-Class ──
            ['mercedes-benz', 'C-Class',    null,         1993, 2024],
            ['mercedes-benz', 'C-Class',    'AMG C43',    2016, 2024],
            ['mercedes-benz', 'C-Class',    'AMG C63',    2008, 2024],
            ['mercedes-benz', 'C-Class',    'AMG C63 S',  2015, 2024],
            ['mercedes-benz', 'C-Class',    '4MATIC',     2005, 2024],

            // ── E-Class ──
            ['mercedes-benz', 'E-Class',    null,         1994, 2024],
            ['mercedes-benz', 'E-Class',    'AMG E43',    2017, 2019],
            ['mercedes-benz', 'E-Class',    'AMG E53',    2019, 2024],
            ['mercedes-benz', 'E-Class',    'AMG E63',    2007, 2024],
            ['mercedes-benz', 'E-Class',    'AMG E63 S',  2015, 2024],
            ['mercedes-benz', 'E-Class',    '4MATIC',     2003, 2024],

            // ── S-Class ──
            ['mercedes-benz', 'S-Class',    null,         1992, 2024],
            ['mercedes-benz', 'S-Class',    'AMG S63',    2007, 2024],
            ['mercedes-benz', 'S-Class',    'AMG S65',    2007, 2020],
            ['mercedes-benz', 'S-Class',    '4MATIC',     2014, 2024],

            // ── GLC ──
            ['mercedes-benz', 'GLC',        null,         2016, 2024],
            ['mercedes-benz', 'GLC',        'AMG GLC43',  2017, 2024],
            ['mercedes-benz', 'GLC',        'AMG GLC63',  2017, 2024],
            ['mercedes-benz', 'GLC',        '4MATIC',     2016, 2024],
            ['mercedes-benz', 'GLC Coupe',  null,         2017, 2024],

            // ── GLE ──
            ['mercedes-benz', 'GLE',        null,         2016, 2024],
            ['mercedes-benz', 'GLE',        'AMG GLE53',  2020, 2024],
            ['mercedes-benz', 'GLE',        'AMG GLE63',  2016, 2024],
            ['mercedes-benz', 'GLE',        '4MATIC',     2016, 2024],
            ['mercedes-benz', 'GLE Coupe',  null,         2016, 2024],

            // ── GLS ──
            ['mercedes-benz', 'GLS',        null,         2017, 2024],
            ['mercedes-benz', 'GLS',        'AMG GLS63',  2021, 2024],
            ['mercedes-benz', 'GLS',        '4MATIC',     2017, 2024],

            // ── A-Class ──
            ['mercedes-benz', 'A-Class',    null,         2019, 2024],
            ['mercedes-benz', 'A-Class',    'AMG A35',    2020, 2024],
            ['mercedes-benz', 'A-Class',    'AMG A45',    2020, 2024],

            // ── CLA ──
            ['mercedes-benz', 'CLA',        null,         2014, 2024],
            ['mercedes-benz', 'CLA',        'AMG CLA35',  2020, 2024],
            ['mercedes-benz', 'CLA',        'AMG CLA45',  2015, 2024],
            ['mercedes-benz', 'CLA',        '4MATIC',     2014, 2024],

            // ── CLS ──
            ['mercedes-benz', 'CLS',        null,         2006, 2024],
            ['mercedes-benz', 'CLS',        'AMG CLS53',  2019, 2024],
            ['mercedes-benz', 'CLS',        'AMG CLS63',  2007, 2018],

            // ── G-Class ──
            ['mercedes-benz', 'G-Class',    null,         1990, 2024],
            ['mercedes-benz', 'G-Class',    'AMG G63',    2013, 2024],
            ['mercedes-benz', 'G-Class',    'AMG G65',    2013, 2018],

            // ── GLA ──
            ['mercedes-benz', 'GLA',        null,         2015, 2024],
            ['mercedes-benz', 'GLA',        'AMG GLA35',  2020, 2024],
            ['mercedes-benz', 'GLA',        'AMG GLA45',  2015, 2024],
            ['mercedes-benz', 'GLA',        '4MATIC',     2015, 2024],

            // ── GLB ──
            ['mercedes-benz', 'GLB',        null,         2020, 2024],
            ['mercedes-benz', 'GLB',        'AMG GLB35',  2020, 2024],
            ['mercedes-benz', 'GLB',        '4MATIC',     2020, 2024],

            // ── SL ──
            ['mercedes-benz', 'SL',         null,         1990, 2024],
            ['mercedes-benz', 'SL',         'AMG SL43',   2023, 2024],
            ['mercedes-benz', 'SL',         'AMG SL55',   2023, 2024],
            ['mercedes-benz', 'SL',         'AMG SL63',   2009, 2024],

            // ── SLK / SLC ──
            ['mercedes-benz', 'SLK',        null,         1997, 2016],
            ['mercedes-benz', 'SLC',        null,         2017, 2020],

            // ── Sprinter ──
            ['mercedes-benz', 'Sprinter',   null,         2003, 2024],
            ['mercedes-benz', 'Sprinter',   '2500',       2003, 2024],
            ['mercedes-benz', 'Sprinter',   '3500',       2003, 2024],

            // ── Metris ──
            ['mercedes-benz', 'Metris',     null,         2016, 2023],

            // ── GLK ──
            ['mercedes-benz', 'GLK',        null,         2010, 2015],

            // ── ML-Class ──
            ['mercedes-benz', 'ML-Class',   null,         1998, 2015],
            ['mercedes-benz', 'ML-Class',   'AMG ML63',   2007, 2015],

            // ── R-Class ──
            ['mercedes-benz', 'R-Class',    null,         2006, 2012],

            // ── B-Class ──
            ['mercedes-benz', 'B-Class',    null,         2014, 2017],

            // ── AMG GT ──
            ['mercedes-amg',  'AMG GT',     null,         2016, 2024],
            ['mercedes-amg',  'AMG GT',     'S',          2016, 2024],
            ['mercedes-amg',  'AMG GT',     'R',          2018, 2023],
            ['mercedes-amg',  'AMG GT',     '4-Door',     2019, 2024],
            ['mercedes-amg',  'AMG GT',     '63 S',       2019, 2024],

            // ── EQ (Electric) ──
            ['mercedes-eq',   'EQS',        null,         2022, 2024],
            ['mercedes-eq',   'EQS',        'AMG EQS53',  2023, 2024],
            ['mercedes-eq',   'EQE',        null,         2023, 2024],
            ['mercedes-eq',   'EQB',        null,         2022, 2024],
            ['mercedes-eq',   'EQA',        null,         2022, 2024],
            ['mercedes-eq',   'EQS SUV',    null,         2023, 2024],
            ['mercedes-eq',   'EQE SUV',    null,         2023, 2024],

            // ── Maybach ──
            ['maybach',       'S-Class',    null,         2021, 2024],
            ['maybach',       'S-Class',    'S580',       2021, 2024],
            ['maybach',       'S-Class',    'S680',       2022, 2024],
            ['maybach',       'GLS',        null,         2021, 2024],
            ['maybach',       'EQS',        null,         2023, 2024],
        ];

        $created = 0;
        foreach ($models as [$makeSlug, $modelName, $trim, $fromYear, $toYear]) {
            if (!isset($makeIds[$makeSlug])) continue;

            $baseSlug  = Str::slug($modelName . ($trim ? '-' . $trim : '') . '-' . $makeSlug);
            $slug      = $baseSlug;
            $i         = 1;
            while (VehicleModel::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $i++;
            }

            $model = VehicleModel::updateOrCreate(
                [
                    'vehicle_make_id' => $makeIds[$makeSlug],
                    'name'            => $modelName,
                    'trim'            => $trim,
                ],
                [
                    'slug'      => $slug,
                    'is_active' => true,
                    'sort_order'=> 0,
                ]
            );

            // Attach all years in range
            $yearRange = range($fromYear, $toYear);
            $pivotData = [];
            foreach ($yearRange as $yr) {
                if (isset($yearIds[$yr])) {
                    $pivotData[] = ['vehicle_year_id' => $yearIds[$yr]];
                }
            }

            // Sync year relationships via vehicle_model_years pivot
            foreach ($pivotData as $pivot) {
                \DB::table('vehicle_model_years')->updateOrInsert([
                    'vehicle_model_id' => $model->id,
                    'vehicle_year_id'  => $pivot['vehicle_year_id'],
                ]);
            }

            $created++;
        }

        $this->command->info("✓ Vehicle models seeded ({$created} models with year ranges).");
    }
}
