<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Part;
use App\Models\PartImage;
use App\Models\PartVehicleFitment;
use App\Models\VehicleModel;
use App\Models\VehicleYear;
use Illuminate\Database\Seeder;

class PartSeeder extends Seeder
{
    public function run(): void
    {
        // Helper to get category/sub-category IDs
        $cat    = fn(string $name) => Category::whereNull('parent_id')->where('name', $name)->first()?->id;
        $subcat = fn(string $name) => Category::whereNotNull('parent_id')->where('name', $name)->first()?->id;

        // Parts data: [category, subcategory, name, part_number, oem_number, manufacturer, price, sale_price, stock, description]
        $parts = [

            // ======== BRAKES ========
            [
                'category'     => 'Brakes',
                'subcategory'  => 'Brake Pads',
                'name'         => 'Front Brake Pad Set — C-Class / E-Class / CLA',
                'part_number'  => 'MBP-BRK-001',
                'oem_number'   => '0054209420',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 89.95,
                'sale_price'   => null,
                'stock'        => 45,
                'description'  => 'Genuine OEM front brake pad set. Direct fit for C-Class (W205), E-Class (W213), and CLA (C117/C118). Low-dust formula with wear indicator.',
                'models'       => ['C-Class', 'E-Class', 'CLA'],
                'years'        => [2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => true,
            ],
            [
                'category'     => 'Brakes',
                'subcategory'  => 'Brake Rotors',
                'name'         => 'Front Brake Rotor Disc — E-Class W213',
                'part_number'  => 'MBP-BRK-002',
                'oem_number'   => 'A2134210312',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 149.00,
                'sale_price'   => 129.00,
                'stock'        => 30,
                'description'  => 'Genuine OEM ventilated front brake rotor for E-Class W213 (2016–2023). Sold individually.',
                'models'       => ['E-Class'],
                'years'        => [2016, 2017, 2018, 2019, 2020, 2021, 2022, 2023],
                'featured'     => true,
            ],
            [
                'category'     => 'Brakes',
                'subcategory'  => 'Brake Calipers',
                'name'         => 'Rear Brake Caliper — S-Class W222',
                'part_number'  => 'MBP-BRK-003',
                'oem_number'   => 'A2224233198',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 285.00,
                'sale_price'   => null,
                'stock'        => 12,
                'description'  => 'Genuine OEM rear brake caliper for S-Class W222. Includes integrated electric parking brake motor.',
                'models'       => ['S-Class'],
                'years'        => [2014, 2015, 2016, 2017, 2018, 2019, 2020],
                'featured'     => false,
            ],
            [
                'category'     => 'Brakes',
                'subcategory'  => 'Brake Pads',
                'name'         => 'Rear Brake Pad Set — GLE / GLS AMG',
                'part_number'  => 'MBP-BRK-004',
                'oem_number'   => 'A0064205920',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 119.95,
                'sale_price'   => 99.95,
                'stock'        => 28,
                'description'  => 'OEM rear brake pad set for GLE and GLS with AMG Sport Package. Includes wear sensor.',
                'models'       => ['GLE', 'GLS'],
                'years'        => [2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => false,
            ],
            [
                'category'     => 'Brakes',
                'subcategory'  => 'ABS Components',
                'name'         => 'ABS Wheel Speed Sensor — Front Left — C-Class',
                'part_number'  => 'MBP-BRK-005',
                'oem_number'   => 'A2049057200',
                'manufacturer' => 'Bosch',
                'price'        => 65.00,
                'sale_price'   => null,
                'stock'        => 22,
                'description'  => 'OEM-spec ABS wheel speed sensor, front left. Fits C-Class W205 (2015–2021). Bosch OE supplier.',
                'models'       => ['C-Class'],
                'years'        => [2015, 2016, 2017, 2018, 2019, 2020, 2021],
                'featured'     => false,
            ],

            // ======== ENGINE ========
            [
                'category'     => 'Engine',
                'subcategory'  => 'Engine Gaskets & Seals',
                'name'         => 'Valve Cover Gasket Set — M274 Engine',
                'part_number'  => 'MBP-ENG-001',
                'oem_number'   => 'A2740160221',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 54.95,
                'sale_price'   => null,
                'stock'        => 35,
                'description'  => 'Complete valve cover gasket set for M274 2.0L turbo engine. Fits C-Class W205, E-Class W213, GLC, CLA, GLA (2014–2022).',
                'models'       => ['C-Class', 'E-Class', 'GLC', 'CLA', 'GLA'],
                'years'        => [2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => true,
            ],
            [
                'category'     => 'Engine',
                'subcategory'  => 'Timing Components',
                'name'         => 'Timing Chain Kit — M272 / M273 V6 / V8',
                'part_number'  => 'MBP-ENG-002',
                'oem_number'   => 'A2720500911',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 389.00,
                'sale_price'   => 349.00,
                'stock'        => 8,
                'description'  => 'Complete timing chain kit for M272 (V6) and M273 (V8) engines. Includes chains, tensioners, and guides. Fits E-Class, S-Class, ML-Class, R-Class (2005–2013).',
                'models'       => ['E-Class', 'S-Class', 'ML-Class'],
                'years'        => [2005, 2006, 2007, 2008, 2009, 2010, 2011, 2012, 2013],
                'featured'     => true,
            ],
            [
                'category'     => 'Engine',
                'subcategory'  => 'Oil System',
                'name'         => 'Oil Pan — M271 / M274 Engine',
                'part_number'  => 'MBP-ENG-003',
                'oem_number'   => 'A2710141402',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 175.00,
                'sale_price'   => null,
                'stock'        => 14,
                'description'  => 'Genuine OEM aluminum oil pan for M271 and M274 4-cylinder engines. Fits C-Class W204/W205, SLK, CLA, GLA.',
                'models'       => ['C-Class', 'SLK', 'CLA', 'GLA'],
                'years'        => [2010, 2011, 2012, 2013, 2014, 2015, 2016, 2017, 2018],
                'featured'     => false,
            ],
            [
                'category'     => 'Engine',
                'subcategory'  => 'Cooling System',
                'name'         => 'Thermostat with Housing — M276 V6',
                'part_number'  => 'MBP-ENG-004',
                'oem_number'   => 'A2762000315',
                'manufacturer' => 'Mahle',
                'price'        => 98.00,
                'sale_price'   => 82.00,
                'stock'        => 19,
                'description'  => 'OEM-spec thermostat assembly with housing for M276 3.5L V6 engine. Fits E-Class, S-Class, GLE, ML-Class (2012–2019). Mahle OE supplier.',
                'models'       => ['E-Class', 'S-Class', 'GLE', 'ML-Class'],
                'years'        => [2012, 2013, 2014, 2015, 2016, 2017, 2018, 2019],
                'featured'     => false,
            ],
            [
                'category'     => 'Engine',
                'subcategory'  => 'Engine Mounts',
                'name'         => 'Engine Mount Set (Left + Right) — C-Class / GLC',
                'part_number'  => 'MBP-ENG-005',
                'oem_number'   => 'A2052407117',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 142.00,
                'sale_price'   => null,
                'stock'        => 20,
                'description'  => 'Pair of genuine OEM engine mounts for C-Class W205 and GLC X253 with M274 engine (2015–2022).',
                'models'       => ['C-Class', 'GLC'],
                'years'        => [2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => false,
            ],

            // ======== FILTERS ========
            [
                'category'     => 'Filters',
                'subcategory'  => 'Oil Filters',
                'name'         => 'Engine Oil Filter — M274 / M260 4-Cylinder',
                'part_number'  => 'MBP-FLT-001',
                'oem_number'   => 'A2761800009',
                'manufacturer' => 'Mann-Filter',
                'price'        => 18.95,
                'sale_price'   => null,
                'stock'        => 120,
                'description'  => 'Genuine OEM-spec oil filter for all M274 and M260 4-cylinder engines. Fits C-Class, E-Class, GLC, GLA, GLB, CLA, A-Class (2013–2024). Mann-Filter OE supplier.',
                'models'       => ['C-Class', 'E-Class', 'GLC', 'GLA', 'GLB', 'CLA', 'A-Class'],
                'years'        => [2013, 2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022, 2023, 2024],
                'featured'     => true,
            ],
            [
                'category'     => 'Filters',
                'subcategory'  => 'Air Filters',
                'name'         => 'Engine Air Filter — C-Class W205',
                'part_number'  => 'MBP-FLT-002',
                'oem_number'   => 'A2700940004',
                'manufacturer' => 'Mann-Filter',
                'price'        => 29.95,
                'sale_price'   => null,
                'stock'        => 80,
                'description'  => 'High-flow OEM-spec engine air filter for C-Class W205 with M274 engine (2015–2021).',
                'models'       => ['C-Class'],
                'years'        => [2015, 2016, 2017, 2018, 2019, 2020, 2021],
                'featured'     => false,
            ],
            [
                'category'     => 'Filters',
                'subcategory'  => 'Cabin Air Filters',
                'name'         => 'Cabin Air / Pollen Filter — E-Class W213',
                'part_number'  => 'MBP-FLT-003',
                'oem_number'   => 'A2138350047',
                'manufacturer' => 'Mann-Filter',
                'price'        => 24.95,
                'sale_price'   => 19.95,
                'stock'        => 65,
                'description'  => 'HEPA-grade cabin air filter with activated charcoal for E-Class W213 (2016–2023). Removes dust, pollen, and odors.',
                'models'       => ['E-Class'],
                'years'        => [2016, 2017, 2018, 2019, 2020, 2021, 2022, 2023],
                'featured'     => false,
            ],
            [
                'category'     => 'Filters',
                'subcategory'  => 'Fuel Filters',
                'name'         => 'Fuel Filter — S-Class W222 / GLE / GLS',
                'part_number'  => 'MBP-FLT-004',
                'oem_number'   => 'A0000921401',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 48.00,
                'sale_price'   => null,
                'stock'        => 30,
                'description'  => 'Genuine OEM fuel filter for S-Class W222, GLE W166/W167, and GLS X167 (2014–2022).',
                'models'       => ['S-Class', 'GLE', 'GLS'],
                'years'        => [2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => false,
            ],

            // ======== SUSPENSION ========
            [
                'category'     => 'Suspension',
                'subcategory'  => 'Control Arms & Bushings',
                'name'         => 'Front Lower Control Arm — C-Class W205',
                'part_number'  => 'MBP-SUS-001',
                'oem_number'   => 'A2053302511',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 189.00,
                'sale_price'   => 165.00,
                'stock'        => 16,
                'description'  => 'Genuine OEM front lower control arm with ball joint for C-Class W205 (2015–2021). Sold individually.',
                'models'       => ['C-Class'],
                'years'        => [2015, 2016, 2017, 2018, 2019, 2020, 2021],
                'featured'     => true,
            ],
            [
                'category'     => 'Suspension',
                'subcategory'  => 'Shocks & Struts',
                'name'         => 'Front Shock Absorber — E-Class W213',
                'part_number'  => 'MBP-SUS-002',
                'oem_number'   => 'A2133231700',
                'manufacturer' => 'Bilstein',
                'price'        => 245.00,
                'sale_price'   => null,
                'stock'        => 10,
                'description'  => 'OEM-spec front shock absorber for E-Class W213 non-air suspension (2016–2023). Bilstein OE supplier.',
                'models'       => ['E-Class'],
                'years'        => [2016, 2017, 2018, 2019, 2020, 2021, 2022, 2023],
                'featured'     => false,
            ],
            [
                'category'     => 'Suspension',
                'subcategory'  => 'Air Suspension',
                'name'         => 'Rear Air Suspension Strut — S-Class W222',
                'part_number'  => 'MBP-SUS-003',
                'oem_number'   => 'A2223209113',
                'manufacturer' => 'Continental',
                'price'        => 549.00,
                'sale_price'   => 489.00,
                'stock'        => 6,
                'description'  => 'Genuine OEM rear air suspension strut (AIRMATIC) for S-Class W222 (2014–2020). Sold individually.',
                'models'       => ['S-Class'],
                'years'        => [2014, 2015, 2016, 2017, 2018, 2019, 2020],
                'featured'     => true,
            ],
            [
                'category'     => 'Suspension',
                'subcategory'  => 'Wheel Bearings & Hubs',
                'name'         => 'Front Wheel Bearing Hub Assembly — GLC X253',
                'part_number'  => 'MBP-SUS-004',
                'oem_number'   => 'A2539810006',
                'manufacturer' => 'FAG',
                'price'        => 168.00,
                'sale_price'   => null,
                'stock'        => 18,
                'description'  => 'OEM-spec front wheel bearing and hub assembly for GLC X253 (2016–2022). FAG OE supplier. Includes ABS ring.',
                'models'       => ['GLC'],
                'years'        => [2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => false,
            ],
            [
                'category'     => 'Suspension',
                'subcategory'  => 'Sway Bars & Links',
                'name'         => 'Front Sway Bar Link Set — GLE W167',
                'part_number'  => 'MBP-SUS-005',
                'oem_number'   => 'A1673200389',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 78.00,
                'sale_price'   => null,
                'stock'        => 25,
                'description'  => 'Genuine OEM front sway bar stabilizer links for GLE W167 (2020–2024). Pair (left + right).',
                'models'       => ['GLE'],
                'years'        => [2020, 2021, 2022, 2023, 2024],
                'featured'     => false,
            ],

            // ======== ELECTRICAL ========
            [
                'category'     => 'Electrical',
                'subcategory'  => 'Sensors & Switches',
                'name'         => 'Mass Air Flow Sensor (MAF) — M274 Engine',
                'part_number'  => 'MBP-ELC-001',
                'oem_number'   => 'A2760940148',
                'manufacturer' => 'Bosch',
                'price'        => 125.00,
                'sale_price'   => 109.00,
                'stock'        => 22,
                'description'  => 'OEM-spec mass airflow sensor for M274 turbo engines. Fits C-Class W205, E-Class W213, GLC, CLA, GLA (2014–2022). Bosch OE supplier.',
                'models'       => ['C-Class', 'E-Class', 'GLC', 'CLA', 'GLA'],
                'years'        => [2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => false,
            ],
            [
                'category'     => 'Electrical',
                'subcategory'  => 'Ignition System',
                'name'         => 'Ignition Coil Pack — M274 / M260 4-Cylinder',
                'part_number'  => 'MBP-ELC-002',
                'oem_number'   => 'A2709060100',
                'manufacturer' => 'Delphi',
                'price'        => 42.00,
                'sale_price'   => null,
                'stock'        => 55,
                'description'  => 'Individual ignition coil for M274 and M260 4-cylinder engines. Most applications require 4. Fits C-Class, E-Class, GLC, CLA, GLA, A-Class, GLB (2013–2024).',
                'models'       => ['C-Class', 'E-Class', 'GLC', 'CLA', 'GLA', 'A-Class', 'GLB'],
                'years'        => [2013, 2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022, 2023, 2024],
                'featured'     => false,
            ],
            [
                'category'     => 'Electrical',
                'subcategory'  => 'Starters & Alternators',
                'name'         => 'Alternator — M276 V6 3.5L',
                'part_number'  => 'MBP-ELC-003',
                'oem_number'   => 'A0009063507',
                'manufacturer' => 'Valeo',
                'price'        => 298.00,
                'sale_price'   => 265.00,
                'stock'        => 7,
                'description'  => 'Remanufactured OEM-spec alternator for M276 V6 3.5L engine. Fits E-Class W212/W213, S-Class W221/W222, GLE, ML-Class (2012–2019).',
                'models'       => ['E-Class', 'S-Class', 'GLE', 'ML-Class'],
                'years'        => [2012, 2013, 2014, 2015, 2016, 2017, 2018, 2019],
                'featured'     => false,
            ],

            // ======== LIGHTING ========
            [
                'category'     => 'Lighting',
                'subcategory'  => 'Headlights & Assemblies',
                'name'         => 'LED Headlight Assembly — Left — C-Class W205',
                'part_number'  => 'MBP-LGT-001',
                'oem_number'   => 'A2059067803',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 895.00,
                'sale_price'   => 799.00,
                'stock'        => 4,
                'description'  => 'Genuine OEM left LED headlight assembly for C-Class W205 (2019–2021). Includes LED DRL, turn signal. Driver side.',
                'models'       => ['C-Class'],
                'years'        => [2019, 2020, 2021],
                'featured'     => true,
            ],
            [
                'category'     => 'Lighting',
                'subcategory'  => 'Taillights & Assemblies',
                'name'         => 'LED Taillight Assembly — Right — E-Class W213',
                'part_number'  => 'MBP-LGT-002',
                'oem_number'   => 'A2139060651',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 425.00,
                'sale_price'   => null,
                'stock'        => 9,
                'description'  => 'Genuine OEM right LED taillight assembly for E-Class W213 (2016–2020). Passenger side.',
                'models'       => ['E-Class'],
                'years'        => [2016, 2017, 2018, 2019, 2020],
                'featured'     => false,
            ],
            [
                'category'     => 'Lighting',
                'subcategory'  => 'Bulbs & LEDs',
                'name'         => 'Xenon HID Bulb D1S — Various MB Models',
                'part_number'  => 'MBP-LGT-003',
                'oem_number'   => 'N072601009020',
                'manufacturer' => 'Osram',
                'price'        => 68.00,
                'sale_price'   => 58.00,
                'stock'        => 40,
                'description'  => 'Genuine Osram D1S 85V 35W Xenon HID headlight bulb. Fits numerous MB models with Bi-Xenon headlights (2005–2018). Sold individually.',
                'models'       => ['C-Class', 'E-Class', 'S-Class', 'GLE', 'GLC', 'CLS'],
                'years'        => [2005, 2006, 2007, 2008, 2009, 2010, 2011, 2012, 2013, 2014, 2015, 2016, 2017, 2018],
                'featured'     => false,
            ],

            // ======== BODY PARTS ========
            [
                'category'     => 'Body Parts',
                'subcategory'  => 'Side Mirrors',
                'name'         => 'Door Mirror Housing — Left — GLC X253',
                'part_number'  => 'MBP-BDY-001',
                'oem_number'   => 'A2538101600',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 195.00,
                'sale_price'   => null,
                'stock'        => 11,
                'description'  => 'Genuine OEM left door mirror housing for GLC X253 (2016–2022). Does not include mirror glass or motor.',
                'models'       => ['GLC'],
                'years'        => [2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => false,
            ],
            [
                'category'     => 'Body Parts',
                'subcategory'  => 'Grilles',
                'name'         => 'Front Grille — C-Class W205 AMG Style',
                'part_number'  => 'MBP-BDY-002',
                'oem_number'   => 'A2058880023',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 320.00,
                'sale_price'   => 285.00,
                'stock'        => 5,
                'description'  => 'Genuine OEM AMG Sport front grille for C-Class W205 (2015–2018). Gloss black with chrome accents.',
                'models'       => ['C-Class'],
                'years'        => [2015, 2016, 2017, 2018],
                'featured'     => true,
            ],

            // ======== TRANSMISSION ========
            [
                'category'     => 'Transmission',
                'subcategory'  => 'Transmission Mounts',
                'name'         => 'Transmission Mount — 7G-Tronic — C/E/GLC Class',
                'part_number'  => 'MBP-TRN-001',
                'oem_number'   => 'A2122400318',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 85.00,
                'sale_price'   => null,
                'stock'        => 20,
                'description'  => 'Genuine OEM transmission mount for 7G-Tronic 722.9 automatic transmission. Fits C-Class, E-Class, GLC, CLS (2007–2022).',
                'models'       => ['C-Class', 'E-Class', 'GLC', 'CLS'],
                'years'        => [2007, 2008, 2009, 2010, 2011, 2012, 2013, 2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => false,
            ],
            [
                'category'     => 'Transmission',
                'subcategory'  => 'Transmission Fluid & Gaskets',
                'name'         => 'Automatic Transmission Service Kit — 7G-Tronic',
                'part_number'  => 'MBP-TRN-002',
                'oem_number'   => 'A0002770802',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 145.00,
                'sale_price'   => 125.00,
                'stock'        => 15,
                'description'  => 'Complete 7G-Tronic transmission service kit. Includes pan gasket, filter, drain plug, and 6L of MB 236.14 ATF. Fits most W205, W213, W222, X253 models.',
                'models'       => ['C-Class', 'E-Class', 'S-Class', 'GLC', 'GLE'],
                'years'        => [2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021],
                'featured'     => true,
            ],

            // ======== INTERIOR ========
            [
                'category'     => 'Interior',
                'subcategory'  => 'Steering Wheels & Column',
                'name'         => 'AMG Sport Steering Wheel — C/E/GLC Class',
                'part_number'  => 'MBP-INT-001',
                'oem_number'   => 'A0004601803',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 650.00,
                'sale_price'   => null,
                'stock'        => 3,
                'description'  => 'Genuine OEM AMG sport steering wheel with perforated leather grip and flat-bottom design. Fits C-Class W205, E-Class W213, GLC X253 (2015–2022). Airbag not included.',
                'models'       => ['C-Class', 'E-Class', 'GLC'],
                'years'        => [2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => false,
            ],
            [
                'category'     => 'Interior',
                'subcategory'  => 'Climate Control',
                'name'         => 'Blower Motor — C-Class W205 / GLC X253',
                'part_number'  => 'MBP-INT-002',
                'oem_number'   => 'A2058209708',
                'manufacturer' => 'Valeo',
                'price'        => 138.00,
                'sale_price'   => 119.00,
                'stock'        => 13,
                'description'  => 'OEM-spec HVAC blower fan motor for C-Class W205 and GLC X253 (2015–2022). Valeo OE supplier.',
                'models'       => ['C-Class', 'GLC'],
                'years'        => [2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => false,
            ],

            // ======== MAINTENANCE ========
            [
                'category'     => 'Maintenance',
                'subcategory'  => 'Spark Plugs & Glow Plugs',
                'name'         => 'Spark Plug Set (4x) — M274 4-Cylinder',
                'part_number'  => 'MBP-MNT-001',
                'oem_number'   => 'A0031593003',
                'manufacturer' => 'NGK',
                'price'        => 48.00,
                'sale_price'   => null,
                'stock'        => 75,
                'description'  => 'Set of 4 NGK iridium spark plugs for M274 and M260 4-cylinder engines. Fits C-Class, E-Class, GLC, GLA, GLB, CLA, A-Class (2013–2024).',
                'models'       => ['C-Class', 'E-Class', 'GLC', 'GLA', 'GLB', 'CLA', 'A-Class'],
                'years'        => [2013, 2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022, 2023, 2024],
                'featured'     => false,
            ],
            [
                'category'     => 'Maintenance',
                'subcategory'  => 'Wiper Blades',
                'name'         => 'Wiper Blade Set (Front) — E-Class W213',
                'part_number'  => 'MBP-MNT-002',
                'oem_number'   => 'A2138200145',
                'manufacturer' => 'Bosch',
                'price'        => 36.00,
                'sale_price'   => 29.00,
                'stock'        => 50,
                'description'  => 'OEM-spec Bosch Aerotwin front wiper blade set for E-Class W213 (2016–2023). Driver 26" + Passenger 19".',
                'models'       => ['E-Class'],
                'years'        => [2016, 2017, 2018, 2019, 2020, 2021, 2022, 2023],
                'featured'     => false,
            ],
            [
                'category'     => 'Maintenance',
                'subcategory'  => 'Service Kits',
                'name'         => 'Oil Change Service Kit — M274 Engine (0W-20)',
                'part_number'  => 'MBP-MNT-003',
                'oem_number'   => 'KIT-M274-OIL',
                'manufacturer' => 'Mercedes-Benz OEM',
                'price'        => 79.95,
                'sale_price'   => 69.95,
                'stock'        => 60,
                'description'  => 'Complete oil change kit for M274 engine. Includes 5 quarts MB 229.5 0W-20 full synthetic oil + OEM filter. Fits C-Class, E-Class, GLC, CLA, GLA (2014–2022).',
                'models'       => ['C-Class', 'E-Class', 'GLC', 'CLA', 'GLA'],
                'years'        => [2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022],
                'featured'     => true,
            ],
            [
                'category'     => 'Maintenance',
                'subcategory'  => 'Belts & Hoses',
                'name'         => 'Serpentine Drive Belt — M274 / M260',
                'part_number'  => 'MBP-MNT-004',
                'oem_number'   => 'A2702003300',
                'manufacturer' => 'Continental',
                'price'        => 38.00,
                'sale_price'   => null,
                'stock'        => 42,
                'description'  => 'OEM-spec serpentine belt for M274 and M260 4-cylinder engines. Fits C-Class W205, GLC, CLA, GLA, GLB, A-Class (2015–2024). Continental OE supplier.',
                'models'       => ['C-Class', 'GLC', 'CLA', 'GLA', 'GLB', 'A-Class'],
                'years'        => [2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022, 2023, 2024],
                'featured'     => false,
            ],
        ];

        $created = 0;

        foreach ($parts as $data) {
            $categoryId    = $cat($data['category']);
            $subCategoryId = $subcat($data['subcategory']);

            if (! $categoryId) {
                $this->command->warn("Category not found: {$data['category']}");
                continue;
            }

            $part = Part::updateOrCreate(
                ['part_number' => $data['part_number']],
                [
                    'category_id'         => $categoryId,
                    'sub_category_id'     => $subCategoryId,
                    'name'                => $data['name'],
                    'oem_number'          => $data['oem_number'],
                    'manufacturer'        => $data['manufacturer'],
                    'description'         => $data['description'],
                    'price'               => $data['price'],
                    'sale_price'          => $data['sale_price'],
                    'stock_quantity'      => $data['stock'],
                    'low_stock_threshold' => 5,
                    'is_active'           => true,
                    'is_featured'         => $data['featured'],
                    'is_oem'              => true,
                ]
            );

            // ---- Attach fitments ----
            $modelNames = $data['models'];
            $years      = $data['years'];

            $vehicleModels = VehicleModel::whereIn('name', $modelNames)->get();
            $vehicleYears  = VehicleYear::whereIn('year', $years)->get();

            foreach ($vehicleModels as $vm) {
                foreach ($vehicleYears as $vy) {
                    // Only attach if this model actually exists in this year
                    $exists = \DB::table('vehicle_model_years')
                        ->where('vehicle_model_id', $vm->id)
                        ->where('vehicle_year_id', $vy->id)
                        ->exists();

                    if ($exists) {
                        PartVehicleFitment::updateOrCreate([
                            'part_id'          => $part->id,
                            'vehicle_model_id' => $vm->id,
                            'vehicle_year_id'  => $vy->id,
                        ]);
                    }
                }
            }

            // ---- Add or update part image placeholder for newly seeded parts ----
            $imagePath = 'parts/' . strtolower($data['part_number']) . '.jpg';

            PartImage::updateOrCreate(
                ['part_id' => $part->id, 'image_path' => $imagePath],
                ['is_primary' => true, 'sort_order' => 0]
            );

            $created++;
        }

        $this->command->info("✓ Parts seeded: {$created} parts with fitments.");
    }
}
