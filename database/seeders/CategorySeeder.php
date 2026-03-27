<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            [
                'name'        => 'Brakes',
                'icon'        => 'fa-circle-stop',
                'description' => 'Brake pads, rotors, calipers, brake lines, and complete brake system components.',
                'children'    => [
                    'Brake Pads', 'Brake Rotors', 'Brake Calipers',
                    'Brake Lines & Hoses', 'Brake Master Cylinders',
                    'Brake Boosters', 'ABS Components', 'Parking Brake',
                ],
            ],
            [
                'name'        => 'Engine',
                'icon'        => 'fa-gear',
                'description' => 'Engine components, gaskets, timing, cooling, and oil system parts.',
                'children'    => [
                    'Engine Gaskets & Seals', 'Timing Components', 'Engine Mounts',
                    'Pistons & Rings', 'Crankshaft & Bearings', 'Camshaft & Valvetrain',
                    'Oil System', 'Cooling System', 'Turbocharger & Supercharger',
                    'Intake Manifold', 'Exhaust Manifold',
                ],
            ],
            [
                'name'        => 'Filters',
                'icon'        => 'fa-filter',
                'description' => 'Oil filters, air filters, cabin filters, and fuel filters.',
                'children'    => [
                    'Oil Filters', 'Air Filters', 'Cabin Air Filters',
                    'Fuel Filters', 'Transmission Filters', 'Hydraulic Filters',
                ],
            ],
            [
                'name'        => 'Suspension',
                'icon'        => 'fa-car-side',
                'description' => 'Control arms, shocks, struts, springs, sway bars, and steering components.',
                'children'    => [
                    'Control Arms & Bushings', 'Shocks & Struts', 'Coil Springs',
                    'Air Suspension', 'Sway Bars & Links', 'Ball Joints',
                    'Tie Rods', 'Wheel Bearings & Hubs', 'Steering Rack & Pinion',
                    'Power Steering Pump',
                ],
            ],
            [
                'name'        => 'Electrical',
                'icon'        => 'fa-bolt',
                'description' => 'Sensors, switches, wiring, ECU modules, and lighting electronics.',
                'children'    => [
                    'Sensors & Switches', 'ECU & Control Modules', 'Wiring & Connectors',
                    'Starters & Alternators', 'Batteries & Charging', 'Fuses & Relays',
                    'Ignition System', 'Horn & Accessories',
                ],
            ],
            [
                'name'        => 'Lighting',
                'icon'        => 'fa-lightbulb',
                'description' => 'Headlights, taillights, fog lights, turn signals, and bulbs.',
                'children'    => [
                    'Headlights & Assemblies', 'Taillights & Assemblies',
                    'Fog Lights', 'Turn Signals & Side Markers',
                    'Interior Lighting', 'Bulbs & LEDs', 'Daytime Running Lights',
                ],
            ],
            [
                'name'        => 'Body Parts',
                'icon'        => 'fa-car',
                'description' => 'Hoods, fenders, bumpers, doors, mirrors, and exterior body panels.',
                'children'    => [
                    'Hoods', 'Fenders', 'Front Bumpers', 'Rear Bumpers',
                    'Doors & Panels', 'Side Mirrors', 'Grilles',
                    'Trunk Lids & Tailgates', 'Windshields & Glass',
                    'Moldings & Trim',
                ],
            ],
            [
                'name'        => 'Transmission',
                'icon'        => 'fa-sliders',
                'description' => 'Automatic and manual transmission parts, clutch, driveshaft, and differentials.',
                'children'    => [
                    'Automatic Transmission', 'Manual Transmission',
                    'Clutch Components', 'Driveshaft & Axles',
                    'Transfer Case', 'Differential', 'Transmission Mounts',
                    'Transmission Fluid & Gaskets',
                ],
            ],
            [
                'name'        => 'Interior',
                'icon'        => 'fa-couch',
                'description' => 'Seats, door panels, dashboard, climate control, and interior accessories.',
                'children'    => [
                    'Seats & Upholstery', 'Door Panels & Handles',
                    'Dashboard & Trim', 'Climate Control', 'Floor Mats & Carpets',
                    'Sunroof & Moonroof', 'Steering Wheels & Column',
                    'Center Console & Armrests',
                ],
            ],
            [
                'name'        => 'Maintenance',
                'icon'        => 'fa-wrench',
                'description' => 'Service kits, fluids, wiper blades, spark plugs, and routine maintenance parts.',
                'children'    => [
                    'Service Kits', 'Spark Plugs & Glow Plugs', 'Wiper Blades',
                    'Belts & Hoses', 'Fluids & Lubricants', 'Fuel System',
                    'Exhaust & Emissions', 'Battery Accessories',
                ],
            ],
        ];

        $parentOrder = 0;
        foreach ($catalog as $parentData) {
            $parent = Category::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($parentData['name'])],
                [
                    'parent_id'   => null,
                    'name'        => $parentData['name'],
                    'icon'        => $parentData['icon'],
                    'description' => $parentData['description'],
                    'is_active'   => true,
                    'sort_order'  => $parentOrder++,
                ]
            );

            $childOrder = 0;
            foreach ($parentData['children'] as $childName) {
                $baseSlug = \Illuminate\Support\Str::slug($childName);
                $slug     = $baseSlug;
                $i        = 1;
                while (Category::where('slug', $slug)->where('id', '!=', optional(Category::where('slug', $slug)->first())->id)->exists()) {
                    $slug = $baseSlug . '-' . $i++;
                }

                Category::updateOrCreate(
                    [
                        'parent_id' => $parent->id,
                        'name'      => $childName,
                    ],
                    [
                        'slug'       => $slug,
                        'is_active'  => true,
                        'sort_order' => $childOrder++,
                    ]
                );
            }
        }

        $total    = Category::whereNull('parent_id')->count();
        $children = Category::whereNotNull('parent_id')->count();
        $this->command->info("✓ Categories seeded: {$total} parent categories, {$children} sub-categories.");
    }
}
