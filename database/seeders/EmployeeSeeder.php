<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees')->delete();
        $employess = [
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'middle_name' => 'A',
                'date_of_birth' => '1990-01-01',
                'email' => 'employee1@test.com',
                'address' => '123 Main St',
                'zip_code' => '12345',
                'phone_number' => '+962790000001',
                'email_verified_at' => '2023-01-01',
                'date_of_birth' => '1990-01-01',
                'date_of_joining' => '2020-01-01',
                'department_id' => 1,
                'country_id' => 1,
                'state_id' => 1,
                'city_id' => 1,
            ],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'middle_name' => 'B',
                'date_of_birth' => '1985-05-15',
                'email' => 'employee2@test.com',
                'address' => '456 Elm St',
                'zip_code' => '67890',
                'phone_number' => '+962790000002',
                'email_verified_at' => '2023-02-01',
                'date_of_birth' => '1985-05-15',
                'date_of_joining' => '2019-03-15',
                'department_id' => 2,
                'country_id' => 1,
                'state_id' => 2,
                'city_id' => 3,
            ],
            [
                'first_name' => 'Alice',
                'last_name' => 'Johnson',
                'middle_name' => 'C',
                'date_of_birth' => '1992-09-30',
                'email' => 'employee3@test.com',
                'address' => '789 Oak St',
                'zip_code' => '54321',
                'phone_number' => '+962790000003',
                'email_verified_at' => '2023-03-01',
                'date_of_birth' => '1992-09-30',
                'date_of_joining' => '2021-06-20',
                'department_id' => 1,
                'country_id' => 1,
                'state_id' => 1,
                'city_id' => 2,
            ],
        ];
        DB::table('employees')->insert($employess);
    }
}
