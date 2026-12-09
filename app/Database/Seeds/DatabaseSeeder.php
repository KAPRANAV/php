<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Seed Users
        $users = [
            [
                'name'          => 'Elena Vance',
                'email'         => 'admin@northstar.io',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Marcus Chen',
                'email'         => 'hr@northstar.io',
                'password_hash' => password_hash('hr123456', PASSWORD_DEFAULT),
                'role'          => 'hr_manager',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];
        $this->db->table('users')->ignore(true)->insertBatch($users);

        // Seed Departments
        $departments = [
            ['code' => 'ENG', 'name' => 'Engineering', 'manager_name' => 'Nadia Patel', 'location' => 'Floor 4 · West Wing', 'budget' => 1450000.00, 'description' => 'Core platform architecture, backend services, and web infrastructure.', 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'DES', 'name' => 'Product Design', 'manager_name' => "Liam O'Connor", 'location' => 'Floor 3 · Studio B', 'budget' => 620000.00, 'description' => 'User research, interface systems, and brand design.', 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'OPS', 'name' => 'People & Operations', 'manager_name' => 'Marcus Chen', 'location' => 'Floor 2 · Suite 201', 'budget' => 480000.00, 'description' => 'Talent acquisition, employee experience, and workplace operations.', 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'FIN', 'name' => 'Finance & Legal', 'manager_name' => 'Claire Dubois', 'location' => 'Floor 5 · East Wing', 'budget' => 540000.00, 'description' => 'Corporate accounting, payroll compliance, and commercial contracts.', 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'MKT', 'name' => 'Growth & Marketing', 'manager_name' => 'Hannah Brooks', 'location' => 'Floor 3 · Studio A', 'budget' => 510000.00, 'description' => 'Demand generation, lifecycle campaigns, and product positioning.', 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'SUP', 'name' => 'Customer Success', 'manager_name' => 'Devon Morales', 'location' => 'Floor 2 · Suite 210', 'budget' => 430000.00, 'description' => 'Enterprise onboarding, technical support, and account renewals.', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('departments')->ignore(true)->insertBatch($departments);

        // Fetch department IDs by code
        $deptRows = $this->db->table('departments')->get()->getResultArray();
        $deptMap  = [];
        foreach ($deptRows as $row) {
            $deptMap[$row['code']] = $row['id'];
        }

        // Seed Employees
        $employees = [
            ['employee_code' => 'EMP-1001', 'first_name' => 'Nadia', 'last_name' => 'Patel', 'email' => 'nadia.patel@northstar.io', 'phone' => '+1 (415) 555-0142', 'department_id' => $deptMap['ENG'] ?? null, 'job_title' => 'VP of Engineering', 'employment_type' => 'Full-time', 'status' => 'Active', 'salary' => 185000.00, 'hire_date' => '2021-03-15', 'address' => '742 Evergreen Terrace, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1002', 'first_name' => 'Julian', 'last_name' => 'Mercer', 'email' => 'julian.mercer@northstar.io', 'phone' => '+1 (415) 555-0188', 'department_id' => $deptMap['ENG'] ?? null, 'job_title' => 'Staff Backend Engineer', 'employment_type' => 'Full-time', 'status' => 'Active', 'salary' => 158000.00, 'hire_date' => '2022-06-01', 'address' => '1180 Howard St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1003', 'first_name' => 'Priya', 'last_name' => 'Nair', 'email' => 'priya.nair@northstar.io', 'phone' => '+1 (415) 555-0194', 'department_id' => $deptMap['ENG'] ?? null, 'job_title' => 'Senior Frontend Engineer', 'employment_type' => 'Full-time', 'status' => 'Active', 'salary' => 146000.00, 'hire_date' => '2022-09-12', 'address' => '450 Mission St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1004', 'first_name' => 'Tomas', 'last_name' => 'Kowalski', 'email' => 'tomas.kowalski@northstar.io', 'phone' => '+1 (415) 555-0167', 'department_id' => $deptMap['ENG'] ?? null, 'job_title' => 'Site Reliability Engineer', 'employment_type' => 'Full-time', 'status' => 'On Leave', 'salary' => 142000.00, 'hire_date' => '2023-01-23', 'address' => '920 Bryant St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1005', 'first_name' => 'Liam', 'last_name' => "O'Connor", 'email' => 'liam.oconnor@northstar.io', 'phone' => '+1 (415) 555-0119', 'department_id' => $deptMap['DES'] ?? null, 'job_title' => 'Head of Design', 'employment_type' => 'Full-time', 'status' => 'Active', 'salary' => 162000.00, 'hire_date' => '2021-08-09', 'address' => '305 Valencia St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1006', 'first_name' => 'Sora', 'last_name' => 'Takahashi', 'email' => 'sora.takahashi@northstar.io', 'phone' => '+1 (415) 555-0155', 'department_id' => $deptMap['DES'] ?? null, 'job_title' => 'Senior Product Designer', 'employment_type' => 'Full-time', 'status' => 'Active', 'salary' => 134000.00, 'hire_date' => '2023-04-17', 'address' => '612 Guerrero St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1007', 'first_name' => 'Amara', 'last_name' => 'Okafor', 'email' => 'amara.okafor@northstar.io', 'phone' => '+1 (415) 555-0131', 'department_id' => $deptMap['DES'] ?? null, 'job_title' => 'UX Researcher', 'employment_type' => 'Contract', 'status' => 'Active', 'salary' => 98000.00, 'hire_date' => '2024-02-05', 'address' => '880 Harrison St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1008', 'first_name' => 'Marcus', 'last_name' => 'Chen', 'email' => 'marcus.chen@northstar.io', 'phone' => '+1 (415) 555-0108', 'department_id' => $deptMap['OPS'] ?? null, 'job_title' => 'People Operations Lead', 'employment_type' => 'Full-time', 'status' => 'Active', 'salary' => 128000.00, 'hire_date' => '2021-11-01', 'address' => '210 Townsend St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1009', 'first_name' => 'Rachel', 'last_name' => 'Kim', 'email' => 'rachel.kim@northstar.io', 'phone' => '+1 (415) 555-0173', 'department_id' => $deptMap['OPS'] ?? null, 'job_title' => 'Technical Recruiter', 'employment_type' => 'Full-time', 'status' => 'Active', 'salary' => 104000.00, 'hire_date' => '2023-07-10', 'address' => '540 Folsom St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1010', 'first_name' => 'Claire', 'last_name' => 'Dubois', 'email' => 'claire.dubois@northstar.io', 'phone' => '+1 (415) 555-0126', 'department_id' => $deptMap['FIN'] ?? null, 'job_title' => 'Finance Controller', 'employment_type' => 'Full-time', 'status' => 'Active', 'salary' => 152000.00, 'hire_date' => '2022-02-14', 'address' => '1450 Sutter St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1011', 'first_name' => 'Owen', 'last_name' => 'Gallagher', 'email' => 'owen.gallagher@northstar.io', 'phone' => '+1 (415) 555-0161', 'department_id' => $deptMap['FIN'] ?? null, 'job_title' => 'Payroll & Compliance Analyst', 'employment_type' => 'Part-time', 'status' => 'Active', 'salary' => 76000.00, 'hire_date' => '2024-05-20', 'address' => '390 Hayes St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1012', 'first_name' => 'Hannah', 'last_name' => 'Brooks', 'email' => 'hannah.brooks@northstar.io', 'phone' => '+1 (415) 555-0149', 'department_id' => $deptMap['MKT'] ?? null, 'job_title' => 'Director of Growth', 'employment_type' => 'Full-time', 'status' => 'Active', 'salary' => 148000.00, 'hire_date' => '2022-05-02', 'address' => '775 Brannan St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1013', 'first_name' => 'Mateo', 'last_name' => 'Silva', 'email' => 'mateo.silva@northstar.io', 'phone' => '+1 (415) 555-0190', 'department_id' => $deptMap['MKT'] ?? null, 'job_title' => 'Content Strategist', 'employment_type' => 'Contract', 'status' => 'Inactive', 'salary' => 82000.00, 'hire_date' => '2023-10-09', 'address' => '125 King St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
            ['employee_code' => 'EMP-1014', 'first_name' => 'Devon', 'last_name' => 'Morales', 'email' => 'devon.morales@northstar.io', 'phone' => '+1 (415) 555-0138', 'department_id' => $deptMap['SUP'] ?? null, 'job_title' => 'Customer Success Manager', 'employment_type' => 'Full-time', 'status' => 'Active', 'salary' => 118000.00, 'hire_date' => '2023-03-06', 'address' => '415 Berry St, San Francisco, CA', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('employees')->ignore(true)->insertBatch($employees);
    }
}
