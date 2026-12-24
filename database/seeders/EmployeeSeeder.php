<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $photo = 'employees/94Ev37a6nV3uk7YEKQMtOdFSG5L30QqronpzxYTU.jpg';

        $departments = Department::pluck('id', 'name');
        $fallbackDepartmentId = $departments->first();

        if (! $fallbackDepartmentId) {
            $this->call(DepartmentSeeder::class);
            $departments = Department::pluck('id', 'name');
            $fallbackDepartmentId = $departments->first();
        }

        $employees = [
            ['name' => 'Arjun', 'email' => 'arjun@company.com', 'phone' => '9876543201', 'age' => '26', 'gender' => 'male', 'department' => 'Development', 'address' => 'MG Road, Kochi, Kerala'],
            ['name' => 'Aswan', 'email' => 'aswan@company.com', 'phone' => '9876543202', 'age' => '25', 'gender' => 'male', 'department' => 'Development', 'address' => 'Technopark Road, Trivandrum, Kerala'],
            ['name' => 'Aswin', 'email' => 'aswin@company.com', 'phone' => '9876543203', 'age' => '27', 'gender' => 'male', 'department' => 'DevOps', 'address' => 'Infopark Phase 1, Kakkanad, Kochi'],
            ['name' => 'Rosemol', 'email' => 'rosemol@company.com', 'phone' => '9876543204', 'age' => '24', 'gender' => 'female', 'department' => 'Human Resources', 'address' => 'Kanjirappally, Kottayam, Kerala'],
            ['name' => 'Anumol', 'email' => 'anumol@company.com', 'phone' => '9876543205', 'age' => '25', 'gender' => 'female', 'department' => 'UI/UX Design', 'address' => 'Aluva, Ernakulam, Kerala'],
            ['name' => 'Joshve', 'email' => 'joshve@company.com', 'phone' => '9876543206', 'age' => '28', 'gender' => 'male', 'department' => 'Development', 'address' => 'Nagercoil, Kanyakumari, Tamil Nadu'],
            ['name' => 'Manova', 'email' => 'manova@company.com', 'phone' => '9876543207', 'age' => '26', 'gender' => 'male', 'department' => 'Testing', 'address' => 'Marthandam, Kanyakumari, Tamil Nadu'],
            ['name' => 'Hepzi', 'email' => 'hepzi@company.com', 'phone' => '9876543208', 'age' => '24', 'gender' => 'female', 'department' => 'Marketing', 'address' => 'Thuckalay, Kanyakumari, Tamil Nadu'],
            ['name' => 'Mohammad Noufel', 'email' => 'mohammad.noufel@company.com', 'phone' => '9876543209', 'age' => '29', 'gender' => 'male', 'department' => 'Sales', 'address' => 'Mavoor Road, Kozhikode, Kerala'],
            ['name' => 'Akshay', 'email' => 'akshay@company.com', 'phone' => '9876543210', 'age' => '26', 'gender' => 'male', 'department' => 'Support', 'address' => 'Swaraj Round, Thrissur, Kerala'],
            ['name' => 'Kalish', 'email' => 'kalish@company.com', 'phone' => '9876543211', 'age' => '27', 'gender' => 'male', 'department' => 'Operations', 'address' => 'Gandhipuram, Coimbatore, Tamil Nadu'],
            ['name' => 'Kanishk', 'email' => 'kanishk@company.com', 'phone' => '9876543212', 'age' => '25', 'gender' => 'male', 'department' => 'Finance', 'address' => 'Anna Nagar, Chennai, Tamil Nadu'],
            ['name' => 'Neethu', 'email' => 'neethu@company.com', 'phone' => '9876543213', 'age' => '26', 'gender' => 'female', 'department' => 'Customer Success', 'address' => 'Pattom, Trivandrum, Kerala'],
            ['name' => 'Abhinav', 'email' => 'abhinav@company.com', 'phone' => '9876543214', 'age' => '28', 'gender' => 'male', 'department' => 'Development', 'address' => 'Indiranagar, Bengaluru, Karnataka'],
            ['name' => 'Hari', 'email' => 'hari@company.com', 'phone' => '9876543215', 'age' => '30', 'gender' => 'male', 'department' => 'Administration', 'address' => 'Adyar, Chennai, Tamil Nadu'],
            ['name' => 'Meera', 'email' => 'meera@company.com', 'phone' => '9876543216', 'age' => '25', 'gender' => 'female', 'department' => 'Human Resources', 'address' => 'Vyttila, Kochi, Kerala'],
            ['name' => 'Rahul', 'email' => 'rahul@company.com', 'phone' => '9876543217', 'age' => '27', 'gender' => 'male', 'department' => 'Testing', 'address' => 'Koramangala, Bengaluru, Karnataka'],
            ['name' => 'Divya', 'email' => 'divya@company.com', 'phone' => '9876543218', 'age' => '26', 'gender' => 'female', 'department' => 'Marketing', 'address' => 'RS Puram, Coimbatore, Tamil Nadu'],
            ['name' => 'Karthik', 'email' => 'karthik@company.com', 'phone' => '9876543219', 'age' => '29', 'gender' => 'male', 'department' => 'Support', 'address' => 'Madurai Main Road, Madurai, Tamil Nadu'],
            ['name' => 'Sneha', 'email' => 'sneha@company.com', 'phone' => '9876543220', 'age' => '24', 'gender' => 'female', 'department' => 'UI/UX Design', 'address' => 'Edappally, Kochi, Kerala'],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['email' => $employee['email']],
                [
                    'department_id' => $departments[$employee['department']] ?? $fallbackDepartmentId,
                    'name' => $employee['name'],
                    'phone' => $employee['phone'],
                    'age' => $employee['age'],
                    'gender' => $employee['gender'],
                    'address' => $employee['address'],
                    'profile_photo' => $photo,
                ]
            );
        }
    }
}

