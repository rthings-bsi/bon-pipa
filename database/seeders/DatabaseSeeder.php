<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin Warehouse',
            'username' => 'admin',
            'email' => 'admin@spindo.com',
            'password' => bcrypt('admin123'),

        ]);
        User::factory()->create([
            'name' => 'User Repro',
            'username' => 'repro',
            'email' => 'repro_skf@spindo.com',
            'password' => bcrypt('repro123'),

        ]);

        User::factory()->create([
            'name' => 'User Warehouse',
            'username' => 'wh_skf',
            'email' => 'wh_skf@spindo.com',
            'password' => bcrypt('wh123'),

        ]);

        // Call the work centers seeding method
        $this->seedWorkCenters();
    }

    private function seedWorkCenters(): void
    {
        DB::table('work_centers')->insert([
            ['work_center' => 'CUTC-503'],
            ['work_center' => 'CUTC-508'],
            ['work_center' => 'CUTC-509'],
            ['work_center' => 'CUTC-511'],
            ['work_center' => 'CUTC-513'],
            ['work_center' => 'CUTC-514'],
            ['work_center' => 'CUTC-517'],
            ['work_center' => 'CUTC-518'],
            ['work_center' => 'CUTC-521'],
            ['work_center' => 'CUTC-522'],
            ['work_center' => 'CUTC-525'],
            ['work_center' => 'CUTH-512'],
            ['work_center' => 'CUTH-513'],
            ['work_center' => 'CUTL-501'],
            ['work_center' => 'CUTP-501'],
            ['work_center' => 'CUTP-502'],
            ['work_center' => 'CUTP-503'],
            ['work_center' => 'CUTP-504'],
            ['work_center' => 'CUTP-505'],
            ['work_center' => 'CUTP-506'],
            ['work_center' => 'CUTP-507'],
            ['work_center' => 'CUTP-508'],
            ['work_center' => 'CUTP-509'],
            ['work_center' => 'CUTP-510'],
            ['work_center' => 'CUTP-511'],
            ['work_center' => 'CUTP-512'],
            ['work_center' => 'CUTS-501'],
            ['work_center' => 'CUTS-502'],
            ['work_center' => 'DEB-502'],
            ['work_center' => 'DEB-505'],
            ['work_center' => 'DEB-510'],
            ['work_center' => 'DEB-511'],
            ['work_center' => 'EBR-511'],
            ['work_center' => 'EBR-515'],
            ['work_center' => 'EXSW-501'],
            ['work_center' => 'EXSW-502'],
            ['work_center' => 'HYD-501'],
            ['work_center' => 'HYD-502'],
            ['work_center' => 'M&P-501'],
            ['work_center' => 'M&P-502'],
            ['work_center' => 'M&P-503'],
            ['work_center' => 'M&P-504'],
            ['work_center' => 'M&P-505'],
            ['work_center' => 'MILL-501'],
            ['work_center' => 'MILL-502'],
            ['work_center' => 'MILL-503'],
            ['work_center' => 'MILL-504'],
            ['work_center' => 'MILL-505'],
            ['work_center' => 'MILL-507'],
            ['work_center' => 'MILL-508'],
            ['work_center' => 'MILL-509'],
            ['work_center' => 'MTCMEE'],
            ['work_center' => 'REP-501'],
            ['work_center' => 'SLIT-501'],
            ['work_center' => 'SLIT-502'],
            ['work_center' => 'UTILITY'],
            ['work_center' => 'WSBUBUT'],
            ['work_center' => 'WSCNC'],
            ['work_center' => 'WSSETROL'],
            ['work_center' => 'WSWELDR'],
            ['work_center' => 'WSWELDR']
        ]);
    }
}


