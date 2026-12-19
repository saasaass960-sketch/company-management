<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $leaveTypes = [
            'Annual Leave',
            'Sick Leave',
            'Emergency Leave',
            'Unpaid Leave',
        ];

        foreach ($leaveTypes as $type) {
            DB::table('leave_types')->updateOrInsert(
                ['name' => $type],
                ['updated_at' => now()]
            );
        }
    }
}