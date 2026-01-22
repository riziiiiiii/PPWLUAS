<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Laboratory;
use App\Models\Tool;
use App\Models\Loan;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as FakerFactory;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = FakerFactory::create('id_ID');

        // ========== CREATE USERS ==========
        // Admin User
        $admin = User::create([
            'name' => 'Admin LabConnect',
            'email' => 'admin@labconnect.test',
            'faculty' => 'Fakultas Teknik',
            'student_id' => 'ADM001',
            'role' => 'admin',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
            'address' => 'Jl. Teknik No. 123',
            'reputation_score' => 100,
            'is_active' => true
        ]);

        // Lab Staff
        $labStaff = User::create([
            'name' => 'Staff Laboratorium',
            'email' => 'staff@labconnect.test',
            'faculty' => 'Fakultas MIPA',
            'student_id' => 'STA001',
            'role' => 'lab_staff',
            'password' => Hash::make('password123'),
            'phone' => '081234567891',
            'address' => 'Jl. MIPA No. 456',
            'reputation_score' => 95,
            'is_active' => true
        ]);

        // Create 10 regular users MANUALLY
        $users = [];
        for ($i = 1; $i <= 10; $i++) {
            $user = User::create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'faculty' => $faker->randomElement([
                    'Fakultas Teknik',
                    'Fakultas MIPA', 
                    'Fakultas Kedokteran',
                    'Fakultas Ekonomi',
                    'Fakultas Hukum',
                    'Fakultas Pertanian'
                ]),
                'student_id' => 'STD' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'role' => 'user',
                'password' => Hash::make('password123'),
                'phone' => $faker->phoneNumber(),
                'address' => $faker->address(),
                'reputation_score' => $faker->numberBetween(80, 100),
                'is_active' => true
            ]);
            $users[] = $user;
        }

        // ========== CREATE CATEGORIES ==========
        $categoriesData = [
            ['name' => 'Elektronika', 'slug' => 'elektronika', 'color' => '#3b82f6', 'icon' => 'cpu'],
            ['name' => 'Biologi', 'slug' => 'biologi', 'color' => '#10b981', 'icon' => 'microscope'],
            ['name' => 'Kimia', 'slug' => 'kimia', 'color' => '#8b5cf6', 'icon' => 'flask-conical'],
            ['name' => 'Fisika', 'slug' => 'fisika', 'color' => '#f59e0b', 'icon' => 'atom'],
            ['name' => 'Mekanika', 'slug' => 'mekanika', 'color' => '#ef4444', 'icon' => 'wrench'],
            ['name' => 'Komputer', 'slug' => 'komputer', 'color' => '#06b6d4', 'icon' => 'monitor'],
        ];

        $categories = [];
        foreach ($categoriesData as $categoryData) {
            $categories[] = Category::create($categoryData);
        }

        // ========== CREATE LABORATORIES ==========
        $laboratoriesData = [
            [
                'name' => 'Lab Elektro Utama',
                'code' => 'ELK-001',
                'location' => 'Gedung Teknik Lt. 3',
                'user_id' => $labStaff->id,
                'description' => 'Laboratorium elektronika dengan peralatan lengkap',
                'contact_person' => 'Dr. Andi Wijaya',
                'contact_phone' => '081234567892',
                'is_active' => true
            ],
            [
                'name' => 'Lab Mikrobiologi',
                'code' => 'BIO-001',
                'location' => 'Gedung MIPA Lt. 2',
                'user_id' => $labStaff->id,
                'description' => 'Laboratorium biologi untuk penelitian mikroorganisme',
                'contact_person' => 'Prof. Sri Rahayu',
                'contact_phone' => '081234567893',
                'is_active' => true
            ],
            [
                'name' => 'Lab Kimia Analitik',
                'code' => 'KIM-001',
                'location' => 'Gedung MIPA Lt. 1',
                'user_id' => $labStaff->id,
                'description' => 'Laboratorium untuk analisis kimia',
                'contact_person' => 'Dr. Budi Santoso',
                'contact_phone' => '081234567894',
                'is_active' => true
            ],
            [
                'name' => 'Workshop Mesin',
                'code' => 'MEK-001',
                'location' => 'Gedung Teknik Lt. 1',
                'user_id' => $labStaff->id,
                'description' => 'Workshop untuk praktikum mesin dan alat berat',
                'contact_person' => 'Ir. Joko Purnomo',
                'contact_phone' => '081234567895',
                'is_active' => true
            ]
        ];

        $laboratories = [];
        foreach ($laboratoriesData as $labData) {
            $laboratories[] = Laboratory::create($labData);
        }

        // ========== CREATE TOOLS ==========
        $toolsData = [
            // Elektronika
            [
                'name' => 'Oscilloscope RIGOL DS-1102',
                'slug' => 'oscilloscope-rigol-ds-1102',
                'code' => 'ELK-001',
                'category_id' => 1,
                'laboratory_id' => 1,
                'description' => '2-channel digital oscilloscope 100MHz dengan fitur decoding serial. Cocok untuk analisis sinyal elektronik.',
                'specifications' => 'Bandwidth: 100MHz, Sampling Rate: 1GSa/s, Channels: 2, Display: 7 inch TFT LCD',
                'stock' => 5,
                'max_loan_days' => 7,
                'status' => 'available',
                'hourly_rate' => 10000,
                'daily_rate' => 50000,
                'requires_training' => true,
                'is_active' => true,
                'total_loans' => 15
            ],
            [
                'name' => 'Function Generator AFG-2225',
                'slug' => 'function-generator-afg-2225',
                'code' => 'ELK-002',
                'category_id' => 1,
                'laboratory_id' => 1,
                'description' => 'Function generator 25MHz dengan arbitrary waveform. Mendukung berbagai bentuk gelombang.',
                'specifications' => 'Frequency: 1μHz - 25MHz, Waveforms: Sine, Square, Triangle, Pulse, Arb',
                'stock' => 3,
                'max_loan_days' => 5,
                'status' => 'available',
                'hourly_rate' => 8000,
                'daily_rate' => 30000,
                'requires_training' => false,
                'is_active' => true,
                'total_loans' => 8
            ],
            [
                'name' => 'Multimeter Digital Fluke',
                'slug' => 'multimeter-digital-fluke',
                'code' => 'ELK-003',
                'category_id' => 1,
                'laboratory_id' => 1,
                'description' => 'Multimeter digital presisi untuk pengukuran tegangan, arus, dan resistansi.',
                'specifications' => 'DC Voltage: 0.1mV - 1000V, AC Voltage: 0.1mV - 750V, Resistance: 0.1Ω - 50MΩ',
                'stock' => 12,
                'max_loan_days' => 14,
                'status' => 'available',
                'hourly_rate' => 2000,
                'daily_rate' => 10000,
                'requires_training' => false,
                'is_active' => true,
                'total_loans' => 25
            ],
            // Biologi
            [
                'name' => 'Mikroskop Digital Olympus',
                'slug' => 'mikroskop-digital-olympus',
                'code' => 'BIO-001',
                'category_id' => 2,
                'laboratory_id' => 2,
                'description' => 'Mikroskop digital dengan kamera 5MP untuk penelitian biologi.',
                'specifications' => 'Magnification: 4x-100x, Camera: 5MP, Illumination: LED',
                'stock' => 4,
                'max_loan_days' => 10,
                'status' => 'borrowed',
                'hourly_rate' => 15000,
                'daily_rate' => 75000,
                'requires_training' => true,
                'is_active' => true,
                'total_loans' => 12
            ],
            [
                'name' => 'PCR Thermal Cycler',
                'slug' => 'pcr-thermal-cycler',
                'code' => 'BIO-002',
                'category_id' => 2,
                'laboratory_id' => 2,
                'description' => 'Thermal cycler 96-well untuk Polymerase Chain Reaction.',
                'specifications' => 'Wells: 96, Temperature Range: 0-100°C, Gradient: Yes',
                'stock' => 2,
                'max_loan_days' => 14,
                'status' => 'available',
                'hourly_rate' => 20000,
                'daily_rate' => 100000,
                'requires_training' => true,
                'is_active' => true,
                'total_loans' => 6
            ],
            [
                'name' => 'High-Speed Centrifuge',
                'slug' => 'high-speed-centrifuge',
                'code' => 'BIO-003',
                'category_id' => 2,
                'laboratory_id' => 2,
                'description' => 'Centrifuge kecepatan tinggi untuk pemisahan sampel biologi.',
                'specifications' => 'Max Speed: 15,000 rpm, Capacity: 12x1.5mL, Temperature Control: 4-40°C',
                'stock' => 3,
                'max_loan_days' => 7,
                'status' => 'available',
                'hourly_rate' => 12000,
                'daily_rate' => 60000,
                'requires_training' => true,
                'is_active' => true,
                'total_loans' => 9
            ],
            // Kimia
            [
                'name' => 'Spectrophotometer UV-Vis',
                'slug' => 'spectrophotometer-uv-vis',
                'code' => 'KIM-001',
                'category_id' => 3,
                'laboratory_id' => 3,
                'description' => 'Spectrophotometer untuk analisis kimia dengan range UV-Visible.',
                'specifications' => 'Range: 190-1100nm, Resolution: 0.1nm, Cell Holder: 8 positions',
                'stock' => 3,
                'max_loan_days' => 7,
                'status' => 'available',
                'hourly_rate' => 16000,
                'daily_rate' => 80000,
                'requires_training' => true,
                'is_active' => true,
                'total_loans' => 11
            ],
            [
                'name' => 'pH Meter Digital',
                'slug' => 'ph-meter-digital',
                'code' => 'KIM-002',
                'category_id' => 3,
                'laboratory_id' => 3,
                'description' => 'pH meter digital dengan kalibrasi otomatis.',
                'specifications' => 'Range: 0-14 pH, Accuracy: ±0.01 pH, Temperature Compensation: Automatic',
                'stock' => 8,
                'max_loan_days' => 5,
                'status' => 'available',
                'hourly_rate' => 5000,
                'daily_rate' => 25000,
                'requires_training' => false,
                'is_active' => true,
                'total_loans' => 18
            ],
            // Fisika
            [
                'name' => 'Spectrometer Laser',
                'slug' => 'spectrometer-laser',
                'code' => 'FIS-001',
                'category_id' => 4,
                'laboratory_id' => 1,
                'description' => 'Spectrometer untuk analisis spektrum cahaya laser.',
                'specifications' => 'Range: 400-700nm, Resolution: 0.1nm, Detector: CCD array',
                'stock' => 2,
                'max_loan_days' => 5,
                'status' => 'maintenance',
                'hourly_rate' => 12000,
                'daily_rate' => 60000,
                'requires_training' => true,
                'is_active' => true,
                'total_loans' => 7
            ],
            [
                'name' => 'Oscilloscope Analog',
                'slug' => 'oscilloscope-analog',
                'code' => 'FIS-002',
                'category_id' => 4,
                'laboratory_id' => 1,
                'description' => 'Oscilloscope analog 50MHz untuk pengukuran dasar.',
                'specifications' => 'Bandwidth: 50MHz, Channels: 2, Display: CRT',
                'stock' => 6,
                'max_loan_days' => 7,
                'status' => 'available',
                'hourly_rate' => 8000,
                'daily_rate' => 40000,
                'requires_training' => false,
                'is_active' => true,
                'total_loans' => 14
            ],
            // Mekanika
            [
                'name' => 'Digital Torque Wrench',
                'slug' => 'digital-torque-wrench',
                'code' => 'MEK-001',
                'category_id' => 5,
                'laboratory_id' => 4,
                'description' => 'Torque wrench digital untuk pengukuran torsi presisi.',
                'specifications' => 'Range: 5-200 Nm, Accuracy: ±1%, Display: LCD digital',
                'stock' => 6,
                'max_loan_days' => 3,
                'status' => 'available',
                'hourly_rate' => 5000,
                'daily_rate' => 25000,
                'requires_training' => true,
                'is_active' => true,
                'total_loans' => 10
            ],
            [
                'name' => 'Vernier Caliper Digital',
                'slug' => 'vernier-caliper-digital',
                'code' => 'MEK-002',
                'category_id' => 5,
                'laboratory_id' => 4,
                'description' => 'Jangka sorong digital untuk pengukuran dimensi presisi.',
                'specifications' => 'Range: 0-150mm, Resolution: 0.01mm, Accuracy: ±0.02mm',
                'stock' => 15,
                'max_loan_days' => 10,
                'status' => 'available',
                'hourly_rate' => 2000,
                'daily_rate' => 10000,
                'requires_training' => false,
                'is_active' => true,
                'total_loans' => 22
            ],
            // Komputer
            [
                'name' => 'Arduino Starter Kit',
                'slug' => 'arduino-starter-kit',
                'code' => 'KOM-001',
                'category_id' => 6,
                'laboratory_id' => 1,
                'description' => 'Kit lengkap untuk belajar pemrograman Arduino.',
                'specifications' => 'Board: Arduino Uno, Components: Sensor, LEDs, Resistors, Breadboard',
                'stock' => 15,
                'max_loan_days' => 14,
                'status' => 'available',
                'hourly_rate' => 3000,
                'daily_rate' => 15000,
                'requires_training' => false,
                'is_active' => true,
                'total_loans' => 30
            ],
            [
                'name' => 'Raspberry Pi 4 Kit',
                'slug' => 'raspberry-pi-4-kit',
                'code' => 'KOM-002',
                'category_id' => 6,
                'laboratory_id' => 1,
                'description' => 'Kit Raspberry Pi 4 dengan aksesori lengkap.',
                'specifications' => 'Board: Raspberry Pi 4B 4GB, Included: Case, Power Supply, SD Card, HDMI Cable',
                'stock' => 8,
                'max_loan_days' => 14,
                'status' => 'borrowed',
                'hourly_rate' => 5000,
                'daily_rate' => 25000,
                'requires_training' => false,
                'is_active' => true,
                'total_loans' => 16
            ]
        ];

        $tools = [];
        foreach ($toolsData as $toolData) {
            $tools[] = Tool::create($toolData);
        }

        // ========== CREATE LOANS (Peminjaman) ==========
        $loanPurposes = [
            'Penelitian tugas akhir',
            'Praktikum mata kuliah',
            'Proyek penelitian dosen',
            'Kompetisi karya ilmiah',
            'Pengembangan produk',
            'Pengujian sampel'
        ];

        $supervisors = [
            'Dr. Andi Wijaya',
            'Prof. Sri Rahayu', 
            'Dr. Budi Santoso',
            'Ir. Joko Purnomo',
            'Dr. Rina Susanti',
            'Prof. Agus Setiawan'
        ];

        // Create loans for each user
        foreach ($users as $user) {
            // Pending loan
            Loan::create([
                'loan_code' => 'LN-' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 6)),
                'user_id' => $user->id,
                'tool_id' => $tools[0]->id, // Oscilloscope
                'quantity' => 1,
                'start_date' => now()->addDays(2)->format('Y-m-d'),
                'end_date' => now()->addDays(9)->format('Y-m-d'),
                'duration_days' => 7,
                'purpose' => $faker->randomElement($loanPurposes) . ' tentang analisis sinyal elektronik',
                'supervisor' => $faker->randomElement($supervisors),
                'status' => 'pending',
                'admin_notes' => null,
                'approved_at' => null,
                'returned_at' => null,
                'total_cost' => 350000,
                'rating' => null,
                'review' => null
            ]);

            // Active loan
            Loan::create([
                'loan_code' => 'LN-' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 6)),
                'user_id' => $user->id,
                'tool_id' => $tools[3]->id, // Mikroskop
                'quantity' => 1,
                'start_date' => now()->subDays(2)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                'duration_days' => 7,
                'purpose' => $faker->randomElement($loanPurposes) . ' untuk praktikum mikrobiologi',
                'supervisor' => $faker->randomElement($supervisors),
                'status' => 'active',
                'admin_notes' => 'Disetujui untuk keperluan akademik',
                'approved_at' => now()->subDays(3),
                'returned_at' => null,
                'total_cost' => 525000,
                'rating' => null,
                'review' => null
            ]);

            // Completed loan
            Loan::create([
                'loan_code' => 'LN-' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 6)),
                'user_id' => $user->id,
                'tool_id' => $tools[12]->id, // Arduino
                'quantity' => 2,
                'start_date' => now()->subDays(15)->format('Y-m-d'),
                'end_date' => now()->subDays(8)->format('Y-m-d'),
                'duration_days' => 7,
                'purpose' => $faker->randomElement($loanPurposes) . ' untuk proyek IoT',
                'supervisor' => $faker->randomElement($supervisors),
                'status' => 'completed',
                'admin_notes' => 'Peminjaman berjalan lancar',
                'approved_at' => now()->subDays(16),
                'returned_at' => now()->subDays(8),
                'total_cost' => 210000,
                'rating' => $faker->numberBetween(4, 5),
                'review' => 'Alat dalam kondisi baik dan sangat membantu penelitian'
            ]);

            // Rejected loan
            Loan::create([
                'loan_code' => 'LN-' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 6)),
                'user_id' => $user->id,
                'tool_id' => $tools[1]->id, // Function Generator
                'quantity' => 1,
                'start_date' => now()->addDays(3)->format('Y-m-d'),
                'end_date' => now()->addDays(10)->format('Y-m-d'),
                'duration_days' => 7,
                'purpose' => $faker->randomElement($loanPurposes) . ' untuk eksperimen',
                'supervisor' => $faker->randomElement($supervisors),
                'status' => 'rejected',
                'admin_notes' => 'Alat sedang dalam perawatan rutin',
                'approved_at' => null,
                'returned_at' => null,
                'total_cost' => 210000,
                'rating' => null,
                'review' => null
            ]);
        }

        // Create some notifications
        foreach ($users as $user) {
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'Selamat Datang di LabConnect',
                'message' => 'Selamat datang di platform peminjaman alat laboratorium. Mulai eksplorasi alat yang tersedia!',
                'type' => 'info',
                'is_read' => false,
                'data' => null
            ]);
        }

        $this->command->info('✅ Database berhasil diisi dengan data contoh!');
        $this->command->info('👑 Admin Login: admin@labconnect.test / password123');
        $this->command->info('👨‍🔬 Staff Login: staff@labconnect.test / password123');
        $this->command->info('👤 User Login: ' . ($users[0]->email ?? 'user@example.com') . ' / password123');
        $this->command->info('📊 Total Data:');
        $this->command->info('   - Users: ' . User::count());
        $this->command->info('   - Categories: ' . Category::count());
        $this->command->info('   - Laboratories: ' . Laboratory::count());
        $this->command->info('   - Tools: ' . Tool::count());
        $this->command->info('   - Loans: ' . Loan::count());
    }
}