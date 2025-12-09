<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Department;
use App\Models\Course;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get departments
        $csDept = Department::where('code', 'CS')->first();
        $eeDept = Department::where('code', 'EE')->first();
        $meDept = Department::where('code', 'ME')->first();
        $baDept = Department::where('code', 'BA')->first();
        $mathDept = Department::where('code', 'MATH')->first();

        // Create sample teachers
        $teachers = [
            [
                'name' => 'Dr. John Smith',
                'email' => 'john.smith@college.edu',
                'role' => 'teacher',
                'phone' => '+1234567896',
                'department_id' => $csDept->id,
                'employee_id' => 'EMP001',
                'qualification' => 'PhD in Computer Science',
                'specialization' => 'Software Engineering',
                'experience_years' => 10,
                'salary' => 80000,
                'joining_date' => '2020-01-15',
            ],
            [
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah.johnson@college.edu',
                'role' => 'teacher',
                'phone' => '+1234567897',
                'department_id' => $eeDept->id,
                'employee_id' => 'EMP002',
                'qualification' => 'PhD in Electrical Engineering',
                'specialization' => 'Power Systems',
                'experience_years' => 8,
                'salary' => 75000,
                'joining_date' => '2021-03-01',
            ],
            [
                'name' => 'Prof. Michael Brown',
                'email' => 'michael.brown@college.edu',
                'role' => 'teacher',
                'phone' => '+1234567898',
                'department_id' => $mathDept->id,
                'employee_id' => 'EMP003',
                'qualification' => 'PhD in Mathematics',
                'specialization' => 'Applied Mathematics',
                'experience_years' => 15,
                'salary' => 85000,
                'joining_date' => '2018-09-01',
            ],
        ];

        $createdTeachers = [];
        foreach ($teachers as $teacherData) {
            $user = User::create([
                'name' => $teacherData['name'],
                'email' => $teacherData['email'],
                'password' => Hash::make('password'),
                'role' => $teacherData['role'],
                'phone' => $teacherData['phone'],
                'is_active' => true,
            ]);

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'employee_id' => $teacherData['employee_id'],
                'department_id' => $teacherData['department_id'],
                'qualification' => $teacherData['qualification'],
                'specialization' => $teacherData['specialization'],
                'experience_years' => $teacherData['experience_years'],
                'salary' => $teacherData['salary'],
                'joining_date' => $teacherData['joining_date'],
                'status' => 'active',
            ]);

            $createdTeachers[] = $teacher;
        }

        // Create sample students
        $students = [
            [
                'name' => 'Alice Johnson',
                'email' => 'alice.johnson@student.college.edu',
                'role' => 'student',
                'phone' => '+1234567899',
                'department_id' => $csDept->id,
                'student_id' => 'STU001',
                'admission_date' => '2023-09-01',
                'guardian_name' => 'Robert Johnson',
                'guardian_phone' => '+1234567800',
            ],
            [
                'name' => 'Bob Wilson',
                'email' => 'bob.wilson@student.college.edu',
                'role' => 'student',
                'phone' => '+1234567801',
                'department_id' => $eeDept->id,
                'student_id' => 'STU002',
                'admission_date' => '2023-09-01',
                'guardian_name' => 'Mary Wilson',
                'guardian_phone' => '+1234567802',
            ],
            [
                'name' => 'Carol Davis',
                'email' => 'carol.davis@student.college.edu',
                'role' => 'student',
                'phone' => '+1234567803',
                'department_id' => $meDept->id,
                'student_id' => 'STU003',
                'admission_date' => '2023-09-01',
                'guardian_name' => 'James Davis',
                'guardian_phone' => '+1234567804',
            ],
        ];

        $createdStudents = [];
        foreach ($students as $studentData) {
            $user = User::create([
                'name' => $studentData['name'],
                'email' => $studentData['email'],
                'password' => Hash::make('password'),
                'role' => $studentData['role'],
                'phone' => $studentData['phone'],
                'is_active' => true,
            ]);

            $student = Student::create([
                'user_id' => $user->id,
                'student_id' => $studentData['student_id'],
                'department_id' => $studentData['department_id'],
                'admission_date' => $studentData['admission_date'],
                'status' => 'active',
                'guardian_name' => $studentData['guardian_name'],
                'guardian_phone' => $studentData['guardian_phone'],
                'total_credits' => 0,
            ]);

            $createdStudents[] = $student;
        }

        // Create sample courses
        $courses = [
            [
                'name' => 'Introduction to Programming',
                'code' => 'CS101',
                'description' => 'Basic programming concepts and problem solving',
                'department_id' => $csDept->id,
                'teacher_id' => $createdTeachers[0]->id,
                'credits' => 3,
                'semester' => 1,
                'type' => 'core',
            ],
            [
                'name' => 'Data Structures and Algorithms',
                'code' => 'CS201',
                'description' => 'Advanced data structures and algorithm design',
                'department_id' => $csDept->id,
                'teacher_id' => $createdTeachers[0]->id,
                'credits' => 3,
                'semester' => 2,
                'type' => 'core',
            ],
            [
                'name' => 'Circuit Analysis',
                'code' => 'EE101',
                'description' => 'Basic electrical circuit analysis',
                'department_id' => $eeDept->id,
                'teacher_id' => $createdTeachers[1]->id,
                'credits' => 3,
                'semester' => 1,
                'type' => 'core',
            ],
            [
                'name' => 'Calculus I',
                'code' => 'MATH101',
                'description' => 'Differential and integral calculus',
                'department_id' => $mathDept->id,
                'teacher_id' => $createdTeachers[2]->id,
                'credits' => 3,
                'semester' => 1,
                'type' => 'core',
            ],
        ];

        foreach ($courses as $courseData) {
            Course::create($courseData);
        }
    }
}
