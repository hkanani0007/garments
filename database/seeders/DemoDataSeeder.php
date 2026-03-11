<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\BankDetail;
use App\Models\Product;
use App\Models\ProductFabric;
use App\Models\FPTEntry;
use App\Models\GPTEntry;
use App\Models\PPEntry;
use App\Models\PhotoshootEntry;
use App\Models\SizeGrading;
use App\Models\CuttingDetail;
use App\Models\LineAssignment;
use App\Models\QCProcess;
use App\Models\ThreadCutting;
use App\Models\Button;
use App\Models\HandWork;
use App\Models\Press;
use App\Models\PackagingBox;
use App\Models\PackagingItem;
use App\Models\ExportDetail;
use App\Models\RateSetting;
use App\Models\SystemSetting;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // ─────────────────────────────────────────────
        // 1. ADMIN USERS (keep existing or create)
        // ─────────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'full_name'      => 'Admin User 1',
                'mobile_number'  => '9999999991',
                'password'       => Hash::make('12345678'),
                'user_type'      => 'admin',
                'status'         => 1,
            ]
        );

        $admin2 = User::firstOrCreate(
            ['email' => 'admin2@admin.com'],
            [
                'full_name'      => 'Admin User 2',
                'mobile_number'  => '9999999992',
                'password'       => Hash::make('12345678'),
                'user_type'      => 'admin',
                'status'         => 1,
            ]
        );

        // ─────────────────────────────────────────────
        // 2. ROLE USERS (approved)
        // ─────────────────────────────────────────────
        $roleUsers = [];
        $roles = [
            'manager'        => ['name' => 'Rajesh Patel',   'email' => 'rajesh@nikhiltrading.com',   'mobile' => '9876543001'],
            'main_master'    => ['name' => 'Suresh Kumar',   'email' => 'suresh@nikhiltrading.com',   'mobile' => '9876543002'],
            'cutting_master' => ['name' => 'Amit Sharma',    'email' => 'amit@nikhiltrading.com',     'mobile' => '9876543003'],
            'line_master'    => ['name' => 'Vikram Singh',   'email' => 'vikram@nikhiltrading.com',   'mobile' => '9876543004'],
            'qc_master'      => ['name' => 'Priya Verma',    'email' => 'priya@nikhiltrading.com',    'mobile' => '9876543005'],
            'thread_cutting' => ['name' => 'Mahesh Verma',   'email' => 'mahesh.t@nikhiltrading.com',  'mobile' => '9876543007'],
            'button'         => ['name' => 'Deepak Jha',     'email' => 'deepak.b@nikhiltrading.com',  'mobile' => '9876543008'],
            'hand_work'      => ['name' => 'Anita Devi',     'email' => 'anita.h@nikhiltrading.com',   'mobile' => '9876543009'],
            'press'          => ['name' => 'Rahul Das',      'email' => 'rahul.p@nikhiltrading.com',   'mobile' => '9876543010'],
            'packaging'      => ['name' => 'Sunita Saini',   'email' => 'sunita.pkg@nikhiltrading.com','mobile' => '9876543011'],
            'export'         => ['name' => 'Kiran Desai',    'email' => 'kiran@nikhiltrading.com',    'mobile' => '9876543006'],
        ];

        foreach ($roles as $role => $info) {
            $user = User::firstOrCreate(
                ['email' => $info['email']],
                [
                    'full_name'      => $info['name'],
                    'mobile_number'  => $info['mobile'],
                    'password'       => Hash::make('12345678'),
                    'user_type'      => $role,
                    'status'         => 1,
                ]
            );
            BankDetail::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'account_holder_name' => $info['name'],
                    'account_number'      => '10200' . rand(10000000, 99999999),
                    'ifsc_code'           => 'SBIN0' . rand(100000, 999999),
                    'status'              => 'approved',
                ]
            );
            $roleUsers[$role] = $user;
        }

        // ─────────────────────────────────────────────
        // 3. PENDING USERS (for verification page)
        // ─────────────────────────────────────────────
        $pendingUsers = [
            ['name' => 'Mahesh Joshi',    'email' => 'mahesh@test.com',   'mobile' => '9876543020', 'role' => 'thread_cutting'],
            ['name' => 'Deepak Yadav',    'email' => 'deepak@test.com',   'mobile' => '9876543021', 'role' => 'button'],
            ['name' => 'Anita Gupta',     'email' => 'anita@test.com',    'mobile' => '9876543022', 'role' => 'hand_work'],
            ['name' => 'Rahul Mehta',     'email' => 'rahul@test.com',    'mobile' => '9876543023', 'role' => 'press'],
            ['name' => 'Sunita Devi',     'email' => 'sunita@test.com',   'mobile' => '9876543024', 'role' => 'packaging'],
        ];

        foreach ($pendingUsers as $pu) {
            $user = User::firstOrCreate(
                ['email' => $pu['email']],
                [
                    'full_name'      => $pu['name'],
                    'mobile_number'  => $pu['mobile'],
                    'password'       => Hash::make('12345678'),
                    'user_type'      => $pu['role'],
                    'status'         => 0,
                    'created_at'     => Carbon::now()->subDays(rand(1, 10)),
                ]
            );
            BankDetail::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'account_holder_name' => $pu['name'],
                    'account_number'      => '20300' . rand(10000000, 99999999),
                    'ifsc_code'           => 'HDFC0' . rand(100000, 999999),
                    'status'              => 'pending',
                ]
            );
        }

        // 2 rejected users
        $rejectedUsers = [
            ['name' => 'Gopal Reddy',  'email' => 'gopal@test.com',  'mobile' => '9876543030', 'role' => 'press',  'rejected_step' => 'personal'],
            ['name' => 'Neha Agarwal', 'email' => 'neha@test.com',   'mobile' => '9876543031', 'role' => 'packaging', 'rejected_step' => 'bank'],
        ];

        foreach ($rejectedUsers as $ru) {
            User::firstOrCreate(
                ['email' => $ru['email']],
                [
                    'full_name'      => $ru['name'],
                    'mobile_number'  => $ru['mobile'],
                    'password'       => Hash::make('12345678'),
                    'user_type'      => $ru['role'],
                    'status'         => 2,
                    'reject_reason'  => 'Rejected at ' . $ru['rejected_step'],
                    'created_at'     => Carbon::now()->subDays(rand(5, 15)),
                ]
            );
        }

        // ─────────────────────────────────────────────
        // 4. PRODUCTS (20 products)
        // ─────────────────────────────────────────────
        $manager  = $roleUsers['manager'];
        $mainMast = $roleUsers['main_master'];
        $cutMast  = $roleUsers['cutting_master'];
        $lineMast = $roleUsers['line_master'];
        $qcMast   = $roleUsers['qc_master'];

        $productData = [
            ['d_number' => 'D-1001', 'vendor_code' => 'VC-A10', 'fabric_name' => 'Cotton Jersey 180GSM',  'fabric_content' => '100% Cotton',          'fabric_gsm' => '180', 'category' => 'T-Shirt',  'sizes' => ['S','M','L','XL'],     'fabric_colors' => ['White','Black','Navy'],     'per_color_pieces' => 200, 'total_pieces' => 600,  'matte_size' => '42x26'],
            ['d_number' => 'D-1002', 'vendor_code' => 'VC-B20', 'fabric_name' => 'Pique Knit 220GSM',     'fabric_content' => '60% Cotton 40% Poly',   'fabric_gsm' => '220', 'category' => 'Polo',     'sizes' => ['M','L','XL','XXL'],   'fabric_colors' => ['Red','Blue','Green'],       'per_color_pieces' => 150, 'total_pieces' => 450,  'matte_size' => '44x28'],
            ['d_number' => 'D-1003', 'vendor_code' => 'VC-C30', 'fabric_name' => 'French Terry 300GSM',   'fabric_content' => '80% Cotton 20% Poly',   'fabric_gsm' => '300', 'category' => 'Hoodie',   'sizes' => ['S','M','L','XL'],     'fabric_colors' => ['Black','Grey','Maroon'],    'per_color_pieces' => 100, 'total_pieces' => 300,  'matte_size' => '46x30'],
            ['d_number' => 'D-1004', 'vendor_code' => 'VC-D40', 'fabric_name' => 'Fleece 280GSM',         'fabric_content' => '100% Polyester',        'fabric_gsm' => '280', 'category' => 'Jogger',   'sizes' => ['M','L','XL'],         'fabric_colors' => ['Black','Navy'],             'per_color_pieces' => 250, 'total_pieces' => 500,  'matte_size' => '40x24'],
            ['d_number' => 'D-1005', 'vendor_code' => 'VC-E50', 'fabric_name' => 'Twill Cotton 200GSM',   'fabric_content' => '100% Cotton',           'fabric_gsm' => '200', 'category' => 'Shorts',   'sizes' => ['S','M','L','XL'],     'fabric_colors' => ['Beige','Brown','Green'],    'per_color_pieces' => 180, 'total_pieces' => 540,  'matte_size' => '38x22'],
            ['d_number' => 'D-1006', 'vendor_code' => 'VC-F60', 'fabric_name' => 'Washed Denim 320GSM',   'fabric_content' => '98% Cotton 2% Spandex', 'fabric_gsm' => '320', 'category' => 'Jacket',   'sizes' => ['M','L','XL'],         'fabric_colors' => ['Blue','Black'],             'per_color_pieces' => 120, 'total_pieces' => 240,  'matte_size' => '48x32'],
            ['d_number' => 'D-1007', 'vendor_code' => 'VC-G70', 'fabric_name' => 'Rib Knit 160GSM',       'fabric_content' => '95% Cotton 5% Lycra',   'fabric_gsm' => '160', 'category' => 'T-Shirt',  'sizes' => ['S','M','L','XL','XXL'], 'fabric_colors' => ['White','Pink','Yellow'],  'per_color_pieces' => 200, 'total_pieces' => 600,  'matte_size' => '42x26'],
            ['d_number' => 'D-1008', 'vendor_code' => 'VC-H80', 'fabric_name' => 'Lycra Jersey 190GSM',   'fabric_content' => '92% Cotton 8% Lycra',   'fabric_gsm' => '190', 'category' => 'Polo',     'sizes' => ['S','M','L','XL'],     'fabric_colors' => ['Orange','Navy','White'],    'per_color_pieces' => 160, 'total_pieces' => 480,  'matte_size' => '44x28'],
            ['d_number' => 'D-1009', 'vendor_code' => 'VC-I90', 'fabric_name' => 'Brushed Fleece 340GSM', 'fabric_content' => '70% Cotton 30% Poly',   'fabric_gsm' => '340', 'category' => 'Hoodie',   'sizes' => ['M','L','XL','XXL'],   'fabric_colors' => ['Grey','Black','Red'],       'per_color_pieces' => 90,  'total_pieces' => 270,  'matte_size' => '46x30'],
            ['d_number' => 'D-1010', 'vendor_code' => 'VC-J01', 'fabric_name' => 'Terry Loop 240GSM',     'fabric_content' => '100% Cotton',           'fabric_gsm' => '240', 'category' => 'Jogger',   'sizes' => ['S','M','L','XL'],     'fabric_colors' => ['Navy','Grey','Black'],      'per_color_pieces' => 200, 'total_pieces' => 600,  'matte_size' => '40x24'],
            ['d_number' => 'D-1011', 'vendor_code' => 'VC-K11', 'fabric_name' => 'Poplin 130GSM',         'fabric_content' => '100% Cotton',           'fabric_gsm' => '130', 'category' => 'Shorts',   'sizes' => ['M','L','XL'],         'fabric_colors' => ['Cream','Brown'],            'per_color_pieces' => 300, 'total_pieces' => 600,  'matte_size' => '38x22'],
            ['d_number' => 'D-1012', 'vendor_code' => 'VC-L12', 'fabric_name' => 'Interlock 200GSM',      'fabric_content' => '100% Cotton',           'fabric_gsm' => '200', 'category' => 'T-Shirt',  'sizes' => ['S','M','L','XL'],     'fabric_colors' => ['Black','White','Blue','Red'], 'per_color_pieces' => 150, 'total_pieces' => 600, 'matte_size' => '42x26'],
            ['d_number' => 'D-1013', 'vendor_code' => 'VC-M13', 'fabric_name' => 'Lacoste 210GSM',        'fabric_content' => '100% Cotton',           'fabric_gsm' => '210', 'category' => 'Polo',     'sizes' => ['M','L','XL'],         'fabric_colors' => ['Green','White','Navy'],     'per_color_pieces' => 180, 'total_pieces' => 540,  'matte_size' => '44x28'],
            ['d_number' => 'D-1014', 'vendor_code' => 'VC-N14', 'fabric_name' => 'Velour 350GSM',         'fabric_content' => '80% Cotton 20% Poly',   'fabric_gsm' => '350', 'category' => 'Hoodie',   'sizes' => ['S','M','L','XL'],     'fabric_colors' => ['Maroon','Black'],           'per_color_pieces' => 100, 'total_pieces' => 200,  'matte_size' => '46x30'],
            ['d_number' => 'D-1015', 'vendor_code' => 'VC-O15', 'fabric_name' => 'Waffle Knit 170GSM',    'fabric_content' => '100% Cotton',           'fabric_gsm' => '170', 'category' => 'T-Shirt',  'sizes' => ['S','M','L','XL','XXL'], 'fabric_colors' => ['White','Grey','Pink'],    'per_color_pieces' => 200, 'total_pieces' => 600,  'matte_size' => '42x26'],
            ['d_number' => 'D-1016', 'vendor_code' => 'VC-P16', 'fabric_name' => 'Canvas 280GSM',         'fabric_content' => '100% Cotton',           'fabric_gsm' => '280', 'category' => 'Jacket',   'sizes' => ['M','L','XL'],         'fabric_colors' => ['Brown','Green','Black'],    'per_color_pieces' => 100, 'total_pieces' => 300,  'matte_size' => '48x32'],
            ['d_number' => 'D-1017', 'vendor_code' => 'VC-Q17', 'fabric_name' => 'Slub Jersey 175GSM',    'fabric_content' => '100% Cotton',           'fabric_gsm' => '175', 'category' => 'T-Shirt',  'sizes' => ['S','M','L','XL'],     'fabric_colors' => ['Blue','Yellow','White'],    'per_color_pieces' => 220, 'total_pieces' => 660,  'matte_size' => '42x26'],
            ['d_number' => 'D-1018', 'vendor_code' => 'VC-R18', 'fabric_name' => 'Nylon Taslan 150GSM',   'fabric_content' => '100% Nylon',            'fabric_gsm' => '150', 'category' => 'Shorts',   'sizes' => ['S','M','L','XL'],     'fabric_colors' => ['Black','Navy','Red'],       'per_color_pieces' => 200, 'total_pieces' => 600,  'matte_size' => '38x22'],
            ['d_number' => 'D-1019', 'vendor_code' => 'VC-S19', 'fabric_name' => 'Ponte Roma 260GSM',     'fabric_content' => '65% Rayon 30% Nylon 5% Spandex', 'fabric_gsm' => '260', 'category' => 'Jogger', 'sizes' => ['M','L','XL','XXL'], 'fabric_colors' => ['Black','Grey'],          'per_color_pieces' => 250, 'total_pieces' => 500,  'matte_size' => '40x24'],
            ['d_number' => 'D-1020', 'vendor_code' => 'VC-T20', 'fabric_name' => 'Mesh Polo 195GSM',      'fabric_content' => '100% Polyester',        'fabric_gsm' => '195', 'category' => 'Polo',     'sizes' => ['S','M','L','XL'],     'fabric_colors' => ['White','Red','Blue','Black'], 'per_color_pieces' => 150, 'total_pieces' => 600, 'matte_size' => '44x28'],
        ];

        $products = [];
        foreach ($productData as $i => $pd) {
            $product = Product::firstOrCreate(
                ['d_number' => $pd['d_number']],
                [
                    'vendor_code'     => $pd['vendor_code'],
                    'fabric_content'  => $pd['fabric_content'],
                    'date'            => Carbon::now()->subDays(rand(1, 45)),
                    'per_color_pieces' => $pd['per_color_pieces'],
                    'fabric_gsm'      => $pd['fabric_gsm'],
                    'category'        => $pd['category'],
                    'fabric_name'     => $pd['fabric_name'],
                    'total_pieces'    => $pd['total_pieces'],
                    'matte_size'      => $pd['matte_size'],
                    'sizes'           => $pd['sizes'],
                    'fabric_colors'   => $pd['fabric_colors'],
                    'created_by'      => $manager->id,
                ]
            );
            $products[] = $product;
        }

        // ─────────────────────────────────────────────
        // 5. PRODUCT FABRICS (Fabric In-House Entry)
        // ─────────────────────────────────────────────
        foreach ($products as $idx => $product) {
            $colors = is_array($product->fabric_colors) ? $product->fabric_colors : json_decode($product->fabric_colors, true);
            foreach ($colors as $color) {
                ProductFabric::firstOrCreate(
                    ['product_id' => $product->id, 'fabric_color' => $color],
                    [
                        'meters'     => rand(50, 200) + (rand(0, 99) / 100),
                        'created_by' => $manager->id,
                    ]
                );
            }
        }

        // ─────────────────────────────────────────────
        // 6. WORKFLOW ENTRIES (varying stages of completion)
        // ─────────────────────────────────────────────

        // Products 1-5: Fully through (up to QC/Packaging/Exported)
        for ($i = 0; $i < 5; $i++) {
            $product = $products[$i];
            $colors  = is_array($product->fabric_colors) ? $product->fabric_colors : json_decode($product->fabric_colors, true);

            // FPT Entries
            foreach ($colors as $color) {
                FPTEntry::firstOrCreate(
                    ['product_id' => $product->id, 'color' => $color],
                    [
                        'fpt_data'     => json_encode(['weight' => rand(150,400), 'shrinkage' => rand(2,8) . '%']),
                        'status'       => 'approved',
                        'submitted_at' => Carbon::now()->subDays(rand(20,35)),
                        'approved_by'  => $admin->id,
                        'approved_at'  => Carbon::now()->subDays(rand(18,30)),
                        'created_by'   => $mainMast->id,
                    ]
                );
            }

            // GPT Entry
            GPTEntry::firstOrCreate(
                ['product_id' => $product->id],
                [
                    'gpt_data'     => json_encode(['measurements' => ['chest' => 42, 'length' => 28, 'sleeve' => 24]]),
                    'status'       => 'approved',
                    'submitted_at' => Carbon::now()->subDays(rand(15,25)),
                    'approved_by'  => $admin->id,
                    'approved_at'  => Carbon::now()->subDays(rand(13,22)),
                    'created_by'   => $mainMast->id,
                ]
            );

            // PP Entry
            PPEntry::firstOrCreate(
                ['product_id' => $product->id],
                [
                    'pp_data'      => json_encode(['sample_approved' => true, 'comments' => 'PP sample approved']),
                    'status'       => 'approved',
                    'submitted_at' => Carbon::now()->subDays(rand(12,20)),
                    'approved_by'  => $admin->id,
                    'approved_at'  => Carbon::now()->subDays(rand(10,18)),
                    'created_by'   => $mainMast->id,
                ]
            );

            // Cutting Details
            foreach ($colors as $color) {
                CuttingDetail::firstOrCreate(
                    ['product_id' => $product->id, 'color' => $color],
                    [
                        'total_meter_kgs' => rand(100,300),
                        'wastage'         => rand(5,20),
                        'used_fabric'     => rand(80,280),
                        'layer_meter'     => rand(10,30),
                        'layer_count'     => rand(5,15),
                        'balance'         => rand(5,30),
                        'status'          => 'approved',
                        'submitted_at'    => Carbon::now()->subDays(rand(8,15)),
                        'approved_by'     => $admin->id,
                        'created_by'      => $cutMast->id,
                    ]
                );
            }

            // Line Assignments
            $sizes = is_array($product->sizes) ? $product->sizes : json_decode($product->sizes, true);
            foreach (array_slice($colors, 0, 2) as $color) {
                foreach ($sizes as $size) {
                    LineAssignment::firstOrCreate(
                        ['product_id' => $product->id, 'color' => $color, 'size' => $size],
                        [
                            'kariger_name'  => 'Kariger-' . rand(1,10),
                            'machine_number' => 'M-' . rand(1,20),
                            'given_pcs'     => $product->per_color_pieces / count($sizes),
                            'received_pcs'  => ($product->per_color_pieces / count($sizes)) - rand(0,5),
                            'created_by'    => $lineMast->id,
                        ]
                    );
                }
            }

            // QC Process
            foreach (array_slice($colors, 0, 2) as $color) {
                QCProcess::firstOrCreate(
                    ['product_id' => $product->id, 'color' => $color],
                    ['created_by' => $qcMast->id]
                );
            }
        }

        // Products 6-10: Partial (up to Cutting stage)
        for ($i = 5; $i < 10; $i++) {
            $product = $products[$i];
            $colors  = is_array($product->fabric_colors) ? $product->fabric_colors : json_decode($product->fabric_colors, true);

            foreach ($colors as $color) {
                FPTEntry::firstOrCreate(
                    ['product_id' => $product->id, 'color' => $color],
                    [
                        'fpt_data'     => json_encode(['weight' => rand(150,400), 'shrinkage' => rand(2,8) . '%']),
                        'status'       => 'approved',
                        'submitted_at' => Carbon::now()->subDays(rand(5,12)),
                        'approved_by'  => $admin->id,
                        'approved_at'  => Carbon::now()->subDays(rand(3,10)),
                        'created_by'   => $mainMast->id,
                    ]
                );
            }

            GPTEntry::firstOrCreate(
                ['product_id' => $product->id],
                [
                    'gpt_data'     => json_encode(['measurements' => ['chest' => 44, 'length' => 29]]),
                    'status'       => 'approved',
                    'submitted_at' => Carbon::now()->subDays(rand(4,8)),
                    'approved_by'  => $admin->id,
                    'approved_at'  => Carbon::now()->subDays(rand(2,6)),
                    'created_by'   => $mainMast->id,
                ]
            );
        }

        // Products 11-15: FPT pending approval
        for ($i = 10; $i < 15; $i++) {
            $product = $products[$i];
            $colors  = is_array($product->fabric_colors) ? $product->fabric_colors : json_decode($product->fabric_colors, true);

            foreach ($colors as $color) {
                FPTEntry::firstOrCreate(
                    ['product_id' => $product->id, 'color' => $color],
                    [
                        'fpt_data'     => json_encode(['weight' => rand(150,400), 'shrinkage' => rand(2,8) . '%']),
                        'status'       => 'pending',
                        'submitted_at' => Carbon::now()->subDays(rand(1,3)),
                        'created_by'   => $mainMast->id,
                    ]
                );
            }
        }

        // Products 16-20: Only Fabric entry done (earliest stage)
        // Already have ProductFabric entries from step 5

        // ─────────────────────────────────────────────
        // 7. RATE SETTINGS
        // ─────────────────────────────────────────────

        // Global rate
        RateSetting::firstOrCreate(
            ['product_id' => null],
            [
                'kariger_rate'        => 12.00,
                'thread_cutting_rate' => 2.50,
                'button_rate'         => 3.00,
                'handwork_rate'       => 5.00,
                'press_rate'          => 4.00,
                'created_by'          => $admin->id,
            ]
        );

        // Product-specific overrides for first 3 products
        foreach (array_slice($products, 0, 3) as $product) {
            RateSetting::firstOrCreate(
                ['product_id' => $product->id],
                [
                    'kariger_rate'        => rand(10,18) + 0.5,
                    'thread_cutting_rate' => rand(2,5) + 0.5,
                    'button_rate'         => rand(2,6) + 0.0,
                    'handwork_rate'       => rand(4,8) + 0.5,
                    'press_rate'          => rand(3,7) + 0.0,
                    'created_by'          => $admin->id,
                ]
            );
        }

        // ─────────────────────────────────────────────
        // 8. SYSTEM SETTINGS
        // ─────────────────────────────────────────────
        $settings = [
            'alteration_time_limit'  => '24',
            'alteration_debit_price' => '5.00',
        ];

        foreach ($settings as $key => $value) {
            SystemSetting::firstOrCreate(
                ['key' => $key],
                [
                    'value'      => $value,
                    'updated_by' => $admin->id,
                ]
            );
        }

        $this->command->info('✅ Demo data seeded successfully!');
        $this->command->info('   Admin login:  admin@admin.com / 12345678');
        $this->command->info('   Products:     20 products at various workflow stages');
        $this->command->info('   Users:        6 approved + 5 pending + 2 rejected');
    }
}
