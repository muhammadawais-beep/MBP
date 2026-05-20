<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@mbp.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $accountant = User::create([
            'name' => 'Accountant User',
            'email' => 'accountant@mbp.com',
            'password' => Hash::make('password'),
            'role' => 'accountant',
        ]);

        $storekeeper = User::create([
            'name' => 'Storekeeper User',
            'email' => 'storekeeper@mbp.com',
            'password' => Hash::make('password'),
            'role' => 'storekeeper',
        ]);

        // Create categories
        $categories = [
            ['name' => 'Soaps', 'description' => 'Bar soaps and liquid soaps'],
            ['name' => 'Detergents', 'description' => 'Laundry detergents and washing powders'],
            ['name' => 'Paper Products', 'description' => 'Tissue papers, paper towels, toilet papers'],
            ['name' => 'Toilet Cleaners', 'description' => 'Toilet bowl cleaners and disinfectants'],
            ['name' => 'Hand Hygiene', 'description' => 'Hand wash, hand sanitizers'],
            ['name' => 'General Cleaning', 'description' => 'Floor cleaners, multi-purpose cleaners'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create units
        $units = [
            ['name' => 'Pieces', 'abbreviation' => 'pcs'],
            ['name' => 'Boxes', 'abbreviation' => 'box'],
            ['name' => 'Cartons', 'abbreviation' => 'ctn'],
            ['name' => 'Liters', 'abbreviation' => 'L'],
            ['name' => 'Kilograms', 'abbreviation' => 'kg'],
            ['name' => 'Rolls', 'abbreviation' => 'roll'],
            ['name' => 'Packs', 'abbreviation' => 'pack'],
        ];

        foreach ($units as $unit) {
            Unit::create($unit);
        }

        // Create suppliers
        $suppliers = [
            [
                'name' => 'CleanCo Supplies Sdn Bhd',
                'contact_person' => 'Ahmad bin Abdullah',
                'phone' => '03-1234 5678',
                'email' => 'ahmad@cleanco.com',
                'address' => 'No. 12, Jalan Industri, Shah Alam, Selangor',
            ],
            [
                'name' => 'ProClean Distributor',
                'contact_person' => 'Mary Tan',
                'phone' => '03-8765 4321',
                'email' => 'mary@proclean.com',
                'address' => 'Lot 5, Jalan Kilang, Petaling Jaya, Selangor',
            ],
            [
                'name' => 'HygieneMax Trading',
                'contact_person' => 'Kumar Rajan',
                'phone' => '012-345 6789',
                'email' => 'kumar@hygienemax.com',
                'address' => 'Unit 3B, Kompleks Perdagangan, KL',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        // Create customers
        $customers = [
            [
                'name' => 'Sunshine Supermarket',
                'contact_person' => 'Lisa Wong',
                'phone' => '03-9876 5432',
                'email' => 'lisa@sunshine.com',
                'address' => 'No. 88, Jalan Utama, Subang Jaya, Selangor',
            ],
            [
                'name' => 'Hotel Grand Pacific',
                'contact_person' => 'David Lim',
                'phone' => '03-2345 6789',
                'email' => 'david@grandpacific.com',
                'address' => 'Jalan Sultan Ismail, Kuala Lumpur',
            ],
            [
                'name' => 'GreenLeaf Cafe Chain',
                'contact_person' => 'Nurul Huda',
                'phone' => '011-2345 6789',
                'email' => 'nurul@greenleaf.com',
                'address' => 'Plaza Mont Kiara, KL',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        // Create products
        $products = [
            [
                'category_id' => 1,
                'unit_id' => 1,
                'name' => 'Dettol Bar Soap',
                'description' => 'Antibacterial bar soap 100g',
                'sku' => 'SOAP-001',
                'unit_price' => 3.50,
                'reorder_level' => 50,
            ],
            [
                'category_id' => 2,
                'unit_id' => 5,
                'name' => 'Surf Detergent Powder',
                'description' => 'Washing powder 1kg',
                'sku' => 'DET-001',
                'unit_price' => 8.90,
                'reorder_level' => 30,
            ],
            [
                'category_id' => 3,
                'unit_id' => 6,
                'name' => 'Toilet Paper Roll',
                'description' => '3-ply toilet tissue roll',
                'sku' => 'TSSR-001',
                'unit_price' => 1.80,
                'reorder_level' => 100,
            ],
            [
                'category_id' => 4,
                'unit_id' => 4,
                'name' => 'Harpic Toilet Cleaner',
                'description' => 'Toilet bowl cleaner 500ml',
                'sku' => 'HARP-001',
                'unit_price' => 7.50,
                'reorder_level' => 20,
            ],
            [
                'category_id' => 5,
                'unit_id' => 4,
                'name' => 'Dettol Hand Wash',
                'description' => 'Antibacterial hand wash 250ml',
                'sku' => 'HW-001',
                'unit_price' => 9.90,
                'reorder_level' => 40,
            ],
            [
                'category_id' => 6,
                'unit_id' => 4,
                'name' => 'Mr. Muscle Floor Cleaner',
                'description' => 'Multi-purpose floor cleaner 1L',
                'sku' => 'FLOOR-001',
                'unit_price' => 12.50,
                'reorder_level' => 15,
            ],
            [
                'category_id' => 1,
                'unit_id' => 2,
                'name' => 'Lifebuoy Soap Pack',
                'description' => 'Lifebuoy bar soap 6-pack',
                'sku' => 'SOAP-002',
                'unit_price' => 15.90,
                'reorder_level' => 25,
            ],
            [
                'category_id' => 2,
                'unit_id' => 4,
                'name' => 'Dynamo Liquid Detergent',
                'description' => 'Liquid laundry detergent 1.5L',
                'sku' => 'DET-002',
                'unit_price' => 18.90,
                'reorder_level' => 20,
            ],
            [
                'category_id' => 3,
                'unit_id' => 7,
                'name' => 'Facial Tissue Pack',
                'description' => 'Softex facial tissue 200 sheets',
                'sku' => 'TISSUE-001',
                'unit_price' => 4.50,
                'reorder_level' => 60,
            ],
            [
                'category_id' => 5,
                'unit_id' => 4,
                'name' => 'Purell Hand Sanitizer',
                'description' => 'Alcohol-based hand sanitizer 500ml',
                'sku' => 'SANIT-001',
                'unit_price' => 22.00,
                'reorder_level' => 30,
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create($productData);
            Inventory::create([
                'product_id' => $product->id,
                'quantity_on_hand' => 0,
                'quantity_reserved' => 0,
                'last_updated' => now(),
            ]);
        }
    }
}
