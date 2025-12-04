<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicesPricingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // DB::table('services_pricing')->insert([
        //     'service_id' => 21,
        //     'sub1_pack_name' => 'Original',
        //     'sub1_price' => 175,
        //     'sub2_pack_name' => 'Package of 3',
        //     'sub2_price' => 500,
        //     'sub3_pack_name' => 'Package of 6',
        //     'sub3_price' => 1000,
        // ]);
        

        // DB::table('services_pricing')->insert([
        //     'service_id' => 13922, // Replace with actual service ID
        //     'sub1_pack_name' => 'Purify',
        //     'sub1_price' => 200.00,
        //     'sub2_pack_name' => 'Package of 3',
        //     'sub2_price' => 575.00,
        //     'sub3_pack_name' => 'Package of 6',
        //     'sub3_price' => 1025.00,
        // ]);
        
        // // Inserting data for the Advanced Service
        // DB::table('services_pricing')->insert([
        //     'service_id' => 13922,
        //     'sub1_pack_name' => 'Advanced',
        //     'sub1_price' => 200.00,
        //     'sub2_pack_name' => 'Package of 3',
        //     'sub2_price' => 575.00,
        //     'sub3_pack_name' => 'Package of 6',
        //     'sub3_price' => 1175.00,
        // ]);
        
        // // Inserting data for the Precision Plus Service
        // DB::table('services_pricing')->insert([
        //     'service_id' => 13922,
        //     'sub1_pack_name' => 'Precision Plus',
        //     'sub1_price' => 225.00,
        //     'sub2_pack_name' => 'Package of 3',
        //     'sub2_price' => 650.00,
        //     'sub3_pack_name' => 'Package of 6',
        //     'sub3_price' => 1350.00,
        // ]);
        
        // // Inserting data for the Purify with Precision Plus Service
        // DB::table('services_pricing')->insert([
        //     'service_id' => 13922,
        //     'sub1_pack_name' => 'Purify with Precision Plus',
        //     'sub1_price' => 225.00,
        //     'sub2_pack_name' => 'Package of 3',
        //     'sub2_price' => 650.00,
        //     'sub3_pack_name' => 'Package of 6',
        //     'sub3_price' => 1350.00,
        // ]);

        // DB::table('services_pricing')->insert([
            
        //         'service_id' => 13923,
        //         'sub1_pack_name' => 'ENDOLIFT',
        //         'sub1_price' => 1800.00,
        //         'sub2_pack_name' => '2nd area - Same appointment',
        //         'sub2_price' => 900.00,
        //         'sub3_pack_name' => null,
        //         'sub3_price' => null,
            
        // ]);
        
        // DB::table('services_pricing')->insert([
        //     // Dermal Filler with a range of prices
        //     [
        //         'service_id' => 13925,
        //         'sub1_pack_name' => 'Dermal Filler (per syringe)',
        //         'sub1_price' => 450.00,
        //         'sub2_pack_name' => 'Dermal Filler (per syringe)',
        //         'sub2_price' => 750.00,
        //     ],
        //     // Mini Lip
        //     [
        //         'service_id' => 13925,
        //         'sub1_pack_name' => 'Mini Lip',
        //         'sub1_price' => 225.00,
        //         'sub2_pack_name' => null, // Set to null since it's not needed
        //         'sub2_price' => null, // Set to null since it's not needed
        //     ],
        //     // Standard Lip Fill
        //     [
        //         'service_id' => 13925,
        //         'sub1_pack_name' => 'Standard Lip Fill',
        //         'sub1_price' => 450.00,
        //         'sub2_pack_name' => null, // Set to null since it's not needed
        //         'sub2_price' => null, // Set to null since it's not needed
        //     ],
        // ]);

        // DB::table('services_pricing')->insert([
        //     // PRF, Microneedling, LED, Pepfactor Pricing
        //     [
        //         'service_id' => 13926, // Service ID
        //         'sub1_pack_name' => '3 ml PRF / Microneedling / LED / Pepfactor',
        //         'sub1_price' => 750.00, // Price for 3 ml PRF
        //         'sub2_pack_name' => 'Package of 4',
        //         'sub2_price' => 2850.00, // Package of 4
        //         'sub3_pack_name' => 'Package of 6',
        //         'sub3_price' => 4300.00, // Package of 6
        //     ],
        // ]);

        // DB::table('services_pricing')->insert([
            // AT-Face Full Pricing
            // [
            //     'service_id' => 13928, // Service ID for AT-Face Full
            //     'sub1_pack_name' => 'AT-Face Full',
            //     'sub1_price' => 150.00, // Price for single treatment
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 450.00, // Package of 4
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 875.00, // Package of 6
            // ],
        // ]);

        DB::table('services_pricing')->insert([
            // AT-Face Full Pricing
            // [
            //     'service_id' => 13928, // Service ID for AT-Face Full
            //     'sub1_pack_name' => 'AT-Body (Back or Chest or Lower Body)',
            //     'sub1_price' => 200.00, // Price for single treatment
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 600.00, // Package of 4
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1175.00, // Package of 6
            // ],
            
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Areola',
            //     'sub1_price' => 150.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 600.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 875.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Arm Half',
            //     'sub1_price' => 150.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 600.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 875.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Arm Full',
            //     'sub1_price' => 250.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 600.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 875.00, 
            // ],

            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Chest',
            //     'sub1_price' => 350.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 1400.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 2075.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Leg Half',
            //     'sub1_price' => 275.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 1100.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1625.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Leg Full',
            //     'sub1_price' => 325.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 1300.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1925.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Underarm',
            //     'sub1_price' => 200.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 800.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1175.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Back Half',
            //     'sub1_price' => 250.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 1000.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1475.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Back Full',
            //     'sub1_price' => 500.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 2000.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 2975.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Bikini',
            //     'sub1_price' => 200.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 800.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1175.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Brazillian',
            //     'sub1_price' => 250.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 1000.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1475.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Buttocks',
            //     'sub1_price' => 300.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 1200.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1575.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Chin',
            //     'sub1_price' => 150.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 600.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 875.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Lip',
            //     'sub1_price' => 150.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 600.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 875.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Neck',
            //     'sub1_price' => 175.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 700.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1025.00, 
            // ],
            // [
            //     'service_id' => 13929, 
            //     'sub1_pack_name' => 'HR Stomach',
            //     'sub1_price' => 250.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 1000.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1475.00, 
            // ],
            // [
            //     'service_id' => 13930, 
            //     'sub1_pack_name' => 'SR-Arms Full',
            //     'sub1_price' => 350.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 1400.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 2075.00, 
            // ],
            // [
            //     'service_id' => 13930, 
            //     'sub1_pack_name' => 'SR-Arms Half',
            //     'sub1_price' => 175.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 700.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1025.00, 
            // ],
            // [
            //     'service_id' => 13930, 
            //     'sub1_pack_name' => 'SR-Declotee',
            //     'sub1_price' => 275.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 1100.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1625.00, 
            // ],
            // [
            //     'service_id' => 13930, 
            //     'sub1_pack_name' => 'SR-Face Full',
            //     'sub1_price' => 300.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 1200.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1575.00, 
            // ],
            // [
            //     'service_id' => 13930, 
            //     'sub1_pack_name' => 'SR-Face Half',
            //     'sub1_price' => 200.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 800.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1175.00, 
            // ],
            // [
            //     'service_id' => 13930, 
            //     'sub1_pack_name' => 'SR-Hands',
            //     'sub1_price' => 175.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 700.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1025.00, 
            // ],
            // [
            //     'service_id' => 13930, 
            //     'sub1_pack_name' => 'SR Neck',
            //     'sub1_price' => 175.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 700.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1025.00, 
            // ],


            // [
            //     'service_id' => 13931, 
            //     'sub1_pack_name' => 'VT-Spot',
            //     'sub1_price' => 100.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 300.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 575.00, 
            // ],
            // [
            //     'service_id' => 13931, 
            //     'sub1_pack_name' => 'VT-Rosacea',
            //     'sub1_price' => 200.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 600.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1175.00, 
            // ],
            // [
            //     'service_id' => 13931, 
            //     'sub1_pack_name' => 'VT- Spider Vein',
            //     'sub1_price' => 150.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 450.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 875.00, 
            // ],


            // [
            //     'service_id' => 13931, 
            //     'sub1_pack_name' => 'VT- Spider Vein',
            //     'sub1_price' => 150.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 450.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 875.00, 
            // ],
            // [
            //     'service_id' => 13931, 
            //     'sub1_pack_name' => 'VT- Spider Vein',
            //     'sub1_price' => 150.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 450.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 875.00, 
            // ],
            
            // [
            //     'service_id' => 13932, 
            //     'sub1_pack_name' => 'LadyLIFT Vaginal Rejuvenation Laser (series of 4)',
            //     'sub1_price' => 2400.00, 
            //     // 'sub2_pack_name' => 'Package of 4',
            //     // 'sub2_price' => 450.00, 
            //     // 'sub3_pack_name' => 'Package of 6',
            //     // 'sub3_price' => 875.00, 
            // ],
            // [
            //     'service_id' => 13932, 
            //     'sub1_pack_name' => 'Total LadyLIFT Pkg: Laser with PRF (series of 4/3)',
            //     'sub1_price' => 3900.00, 
            //     // 'sub2_pack_name' => 'Package of 4',
            //     // 'sub2_price' => 450.00, 
            //     // 'sub3_pack_name' => 'Package of 6',
            //     // 'sub3_price' => 875.00, 
            // ],
            // [
            //     'service_id' => 13937, 
            //     'sub1_pack_name' => 'Skin Pen Microneedling',
            //     'sub1_price' => 325.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 950.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1900.00, 
            // ],
            // [
            //     'service_id' => 13937, 
            //     'sub1_pack_name' => 'RF Microneedling',
            //     'sub1_price' => 350.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 1025.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 2050.00, 
            // ],
            
            // [
            //     'service_id' => 13940, 
            //     'sub1_pack_name' => 'SS-30 minute',
            //     'sub1_price' => 125.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 375.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 725.00, 
            // ],
            
            // [
            //     'service_id' => 13937, 
            //     'sub1_pack_name' => 'SS-60 minute',
            //     'sub1_price' => 250.00, 
            //     'sub2_pack_name' => 'Package of 4',
            //     'sub2_price' => 750.00, 
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1475.00, 
            // ],
            // [
            //     'service_id' => 13937,
            //     'sub1_pack_name' => 'Single Session',
            //     'sub1_price' => 325.00,
            //     'sub2_pack_name' => 'Package of 3',
            //     'sub2_price' => 950.00,
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 1900.00,
            // ],
            // [
            //     'service_id' => 13940,
            //     'sub1_pack_name' => 'SS-30 minute',
            //     'sub1_price' => 125.00,
            //     'sub2_pack_name' => 'Package of 3',
            //     'sub2_price' => 375.00,
            //     'sub3_pack_name' => 'Package of 6',
            //     'sub3_price' => 725.00,
            // ],
            [
                'service_id' => 13946,
                'sub1_pack_name' => 'Skin Pen Microneedling w/PRF',
                'sub1_price' => 625.00,
                'sub2_pack_name' => 'Package of 3',
                'sub2_price' => 1850.00,
                'sub3_pack_name' => 'Package of 6',
                'sub3_price' => 3700.00,
            ],
            [
                'service_id' => 13946,
                'sub1_pack_name' => 'RF Microneedling w/PRF',
                'sub1_price' => 650.00,
                'sub2_pack_name' => 'Package of 3',
                'sub2_price' => 1925.00,
                'sub3_pack_name' => 'Package of 6',
                'sub3_price' => 3850.00,
            ]
        ]);
    }
}
