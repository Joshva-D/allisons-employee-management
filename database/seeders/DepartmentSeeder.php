<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            'Development' => 'Software engineering and application development.',
            'Human Resources' => 'Recruitment, employee relations, and HR operations.',
            'Support' => 'Technical assistance and customer issue resolution.',
            'Testing' => 'Quality assurance, manual testing, and automation.',
            'Marketing' => 'Brand strategy, digital campaigns, and outreach.',
            'Sales' => 'Client acquisition, proposals, and revenue growth.',
            'Finance' => 'Accounting, payroll, budgeting, and compliance.',
            'Operations' => 'Daily business operations and resource planning.',
            'UI/UX Design' => 'Product interface design and user experience research.',
            'DevOps' => 'Cloud infrastructure, CI/CD pipelines, and deployments.',
            'Customer Success' => 'Client onboarding, retention, and account management.',
            'Administration' => 'Office management and administrative coordination.',
        ];

        foreach ($departments as $name => $description) {
            Department::updateOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
        }
    }
}
