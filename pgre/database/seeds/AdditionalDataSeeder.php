<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AdditionalDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Add more brands
        \DB::table('brands')->insert([
            [
                'name' => 'Samsung',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Apple',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Dell',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'HP',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Lenovo',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Asus',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Acer',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Microsoft',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // Add more equipment types
        \DB::table('equipment_types')->insert([
            [
                'name' => 'Tablet',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Smartphone',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Servidor',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Switch de Rede',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Router',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Cabo de Rede',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Adaptador USB',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Webcam',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // Add more equipment models
        \DB::table('equipment_models')->insert([
            [
                'name' => 'Galaxy Tab S7',
                'brand_id' => 12, // Samsung
                'equipment_type_id' => 6, // Tablet
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'iPhone 13',
                'brand_id' => 13, // Apple
                'equipment_type_id' => 7, // Smartphone
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Latitude 5520',
                'brand_id' => 14, // Dell
                'equipment_type_id' => 1, // Laptop
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Pavilion 15',
                'brand_id' => 15, // HP
                'equipment_type_id' => 1, // Laptop
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'ThinkPad X1',
                'brand_id' => 16, // Lenovo
                'equipment_type_id' => 1, // Laptop
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Surface Pro 8',
                'brand_id' => 19, // Microsoft
                'equipment_type_id' => 6, // Tablet
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Cisco Catalyst 2960',
                'brand_id' => 1, // Cisco
                'equipment_type_id' => 9, // Switch de Rede
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'TP-Link Archer C7',
                'brand_id' => 2, // TP-Link
                'equipment_type_id' => 10, // Router
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // Add more equipment
        \DB::table('equipment')->insert([
            [
                'name' => 'Tablet Samsung Galaxy Tab S7',
                'reference' => 'TAB-S7-001',
                'serial_number' => 'SN-TAB-S7-001',
                'brand_id' => 12,
                'equipment_model_id' => 13,
                'equipment_type_id' => 6,
                'stock' => 5,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'iPhone 13 - 128GB',
                'reference' => 'IPH-13-001',
                'serial_number' => 'SN-IPH-13-001',
                'brand_id' => 13,
                'equipment_model_id' => 14,
                'equipment_type_id' => 7,
                'stock' => 3,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Laptop Dell Latitude 5520',
                'reference' => 'LAP-DELL-001',
                'serial_number' => 'SN-DELL-5520-001',
                'brand_id' => 14,
                'equipment_model_id' => 15,
                'equipment_type_id' => 1,
                'stock' => 8,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Laptop HP Pavilion 15',
                'reference' => 'LAP-HP-001',
                'serial_number' => 'SN-HP-PAV-001',
                'brand_id' => 15,
                'equipment_model_id' => 16,
                'equipment_type_id' => 1,
                'stock' => 6,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Tablet Microsoft Surface Pro 8',
                'reference' => 'TAB-SURF-001',
                'serial_number' => 'SN-SURF-PRO-001',
                'brand_id' => 19,
                'equipment_model_id' => 18,
                'equipment_type_id' => 6,
                'stock' => 4,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Switch Cisco Catalyst 2960',
                'reference' => 'SW-CISCO-001',
                'serial_number' => 'SN-CISCO-2960-001',
                'brand_id' => 1,
                'equipment_model_id' => 19,
                'equipment_type_id' => 9,
                'stock' => 2,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Router TP-Link Archer C7',
                'reference' => 'ROUT-TPL-001',
                'serial_number' => 'SN-TPL-ARCHER-001',
                'brand_id' => 2,
                'equipment_model_id' => 20,
                'equipment_type_id' => 10,
                'stock' => 3,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Cabo de Rede Cat6 - 5m',
                'reference' => 'CAB-CAT6-001',
                'serial_number' => null,
                'brand_id' => 3,
                'equipment_model_id' => 1,
                'equipment_type_id' => 11,
                'stock' => 50,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Webcam Logitech C920',
                'reference' => 'CAM-LOG-001',
                'serial_number' => 'SN-LOG-C920-001',
                'brand_id' => 4,
                'equipment_model_id' => 2,
                'equipment_type_id' => 13,
                'stock' => 10,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Adaptador USB-C para HDMI',
                'reference' => 'ADAP-USB-001',
                'serial_number' => null,
                'brand_id' => 5,
                'equipment_model_id' => 3,
                'equipment_type_id' => 12,
                'stock' => 25,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
