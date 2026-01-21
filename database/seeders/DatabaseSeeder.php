<?php

namespace Database\Seeders;

use App\Models\ClassModel;
use App\Models\Exam;
use App\Models\ExamAssignment;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Classes
        $class1 = ClassModel::create([
            'name' => 'Computer Science Year 1',
            'description' => 'First year Computer Science students',
        ]);

        $class2 = ClassModel::create([
            'name' => 'Computer Science Year 2',
            'description' => 'Second year Computer Science students',
        ]);

        $class3 = ClassModel::create([
            'name' => 'Information Technology Year 1',
            'description' => 'First year IT students',
        ]);

        $class4 = ClassModel::create([
            'name' => 'Software Engineering Year 1',
            'description' => 'First year Software Engineering students',
        ]);

        // Create Lecturers
        $lecturer1 = User::create([
            'name' => 'Dr. John Smith',
            'email' => 'lecturer1@example.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
        ]);

        $lecturer2 = User::create([
            'name' => 'Prof. Sarah Johnson',
            'email' => 'lecturer2@example.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
        ]);

        $lecturer3 = User::create([
            'name' => 'Dr. Michael Chen',
            'email' => 'lecturer3@example.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
        ]);

        // Create Students - Class 1 (CS Year 1)
        $students_class1 = [
            User::create(['name' => 'Alice Johnson', 'email' => 'student1@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class1->id]),
            User::create(['name' => 'Bob Williams', 'email' => 'student2@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class1->id]),
            User::create(['name' => 'Carol Davis', 'email' => 'student3@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class1->id]),
            User::create(['name' => 'David Miller', 'email' => 'student4@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class1->id]),
        ];

        // Create Students - Class 2 (CS Year 2)
        $students_class2 = [
            User::create(['name' => 'Emma Wilson', 'email' => 'student5@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class2->id]),
            User::create(['name' => 'Frank Brown', 'email' => 'student6@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class2->id]),
            User::create(['name' => 'Grace Lee', 'email' => 'student7@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class2->id]),
            User::create(['name' => 'Henry Taylor', 'email' => 'student8@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class2->id]),
        ];

        // Create Students - Class 3 (IT Year 1)
        $students_class3 = [
            User::create(['name' => 'Ivy Martinez', 'email' => 'student9@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class3->id]),
            User::create(['name' => 'Jack Anderson', 'email' => 'student10@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class3->id]),
            User::create(['name' => 'Kate Thompson', 'email' => 'student11@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class3->id]),
        ];

        // Create Students - Class 4 (SE Year 1)
        $students_class4 = [
            User::create(['name' => 'Liam Garcia', 'email' => 'student12@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class4->id]),
            User::create(['name' => 'Mia Rodriguez', 'email' => 'student13@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class4->id]),
            User::create(['name' => 'Noah Martinez', 'email' => 'student14@example.com', 'password' => Hash::make('password'), 'role' => 'student', 'class_id' => $class4->id]),
        ];

        // Create Subjects for Class 1
        $subject1 = Subject::create(['name' => 'Programming Fundamentals', 'description' => 'Introduction to programming concepts', 'class_id' => $class1->id]);
        $subject2 = Subject::create(['name' => 'Database Systems', 'description' => 'Database design and management', 'class_id' => $class1->id]);
        $subject3 = Subject::create(['name' => 'Computer Networks', 'description' => 'Introduction to networking', 'class_id' => $class1->id]);

        // Create Subjects for Class 2
        $subject4 = Subject::create(['name' => 'Web Development', 'description' => 'Building web applications', 'class_id' => $class2->id]);
        $subject5 = Subject::create(['name' => 'Data Structures', 'description' => 'Advanced data structures and algorithms', 'class_id' => $class2->id]);
        $subject6 = Subject::create(['name' => 'Software Engineering', 'description' => 'Software development methodologies', 'class_id' => $class2->id]);

        // Create Subjects for Class 3
        $subject7 = Subject::create(['name' => 'IT Fundamentals', 'description' => 'Basic IT concepts and skills', 'class_id' => $class3->id]);
        $subject8 = Subject::create(['name' => 'System Administration', 'description' => 'Managing computer systems', 'class_id' => $class3->id]);
        $subject9 = Subject::create(['name' => 'Network Security', 'description' => 'Introduction to cybersecurity', 'class_id' => $class3->id]);

        // Create Subjects for Class 4
        $subject10 = Subject::create(['name' => 'Object-Oriented Programming', 'description' => 'OOP principles and practices', 'class_id' => $class4->id]);
        $subject11 = Subject::create(['name' => 'Software Design Patterns', 'description' => 'Common design patterns in software', 'class_id' => $class4->id]);
        $subject12 = Subject::create(['name' => 'Mobile App Development', 'description' => 'Building mobile applications', 'class_id' => $class4->id]);

        // ========== EXAMS FOR CLASS 1 ==========
        
        // Exam 1 - Programming Fundamentals
        $exam1 = Exam::create([
            'title' => 'Midterm Exam - Programming Fundamentals',
            'description' => 'This exam covers basic programming concepts including variables, loops, and functions.',
            'subject_id' => $subject1->id,
            'lecturer_id' => $lecturer1->id,
            'time_limit' => 30,
            'total_marks' => 50,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam1->id, 'question_text' => 'What is the output of the following code? int x = 5; System.out.println(x++);', 'question_type' => 'multiple_choice', 'options' => ['5', '6', '4', 'Error'], 'correct_answer' => '5', 'marks' => 10, 'order' => 1]);
        Question::create(['exam_id' => $exam1->id, 'question_text' => 'Explain the difference between a for loop and a while loop.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 2]);
        Question::create(['exam_id' => $exam1->id, 'question_text' => 'Which data type is used to store whole numbers in most programming languages?', 'question_type' => 'multiple_choice', 'options' => ['String', 'Integer', 'Float', 'Boolean'], 'correct_answer' => 'Integer', 'marks' => 10, 'order' => 3]);
        Question::create(['exam_id' => $exam1->id, 'question_text' => 'What is a function? Provide an example.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 4]);

        ExamAssignment::create(['exam_id' => $exam1->id, 'class_id' => $class1->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(1), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(7)]);

        // Exam 2 - Database Systems
        $exam2 = Exam::create([
            'title' => 'Final Exam - Database Systems',
            'description' => 'Comprehensive exam covering SQL, normalization, and database design.',
            'subject_id' => $subject2->id,
            'lecturer_id' => $lecturer1->id,
            'time_limit' => 45,
            'total_marks' => 100,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam2->id, 'question_text' => 'What does SQL stand for?', 'question_type' => 'multiple_choice', 'options' => ['Structured Query Language', 'Simple Query Language', 'Standard Query Language', 'System Query Language'], 'correct_answer' => 'Structured Query Language', 'marks' => 10, 'order' => 1]);
        Question::create(['exam_id' => $exam2->id, 'question_text' => 'Explain the concept of database normalization. What are the first three normal forms?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 30, 'order' => 2]);
        Question::create(['exam_id' => $exam2->id, 'question_text' => 'Which SQL command is used to retrieve data from a database?', 'question_type' => 'multiple_choice', 'options' => ['SELECT', 'GET', 'RETRIEVE', 'FETCH'], 'correct_answer' => 'SELECT', 'marks' => 10, 'order' => 3]);
        Question::create(['exam_id' => $exam2->id, 'question_text' => 'What is a primary key? Give an example.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 20, 'order' => 4]);
        Question::create(['exam_id' => $exam2->id, 'question_text' => 'What is the difference between INNER JOIN and LEFT JOIN?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 30, 'order' => 5]);

        ExamAssignment::create(['exam_id' => $exam2->id, 'class_id' => $class1->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(2), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(5)]);

        // Exam 3 - Computer Networks
        $exam3 = Exam::create([
            'title' => 'Quiz - Computer Networks Basics',
            'description' => 'Basic concepts of computer networking.',
            'subject_id' => $subject3->id,
            'lecturer_id' => $lecturer3->id,
            'time_limit' => 20,
            'total_marks' => 40,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam3->id, 'question_text' => 'What does TCP/IP stand for?', 'question_type' => 'multiple_choice', 'options' => ['Transmission Control Protocol/Internet Protocol', 'Transfer Control Protocol/Internet Protocol', 'Transmission Control Process/Internet Process', 'Transfer Control Process/Internet Process'], 'correct_answer' => 'Transmission Control Protocol/Internet Protocol', 'marks' => 10, 'order' => 1]);
        Question::create(['exam_id' => $exam3->id, 'question_text' => 'What is the difference between TCP and UDP?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 2]);
        Question::create(['exam_id' => $exam3->id, 'question_text' => 'What is an IP address?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 3]);

        ExamAssignment::create(['exam_id' => $exam3->id, 'class_id' => $class1->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(1), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(4)]);

        // ========== EXAMS FOR CLASS 2 ==========

        // Exam 4 - Web Development
        $exam4 = Exam::create([
            'title' => 'Midterm Exam - Web Development',
            'description' => 'This exam covers HTML, CSS, JavaScript, and basic web development concepts.',
            'subject_id' => $subject4->id,
            'lecturer_id' => $lecturer2->id,
            'time_limit' => 30,
            'total_marks' => 50,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam4->id, 'question_text' => 'Which HTML tag is used to create a hyperlink?', 'question_type' => 'multiple_choice', 'options' => ['<link>', '<a>', '<href>', '<url>'], 'correct_answer' => '<a>', 'marks' => 10, 'order' => 1]);
        Question::create(['exam_id' => $exam4->id, 'question_text' => 'What does CSS stand for?', 'question_type' => 'multiple_choice', 'options' => ['Computer Style Sheets', 'Cascading Style Sheets', 'Creative Style Sheets', 'Colorful Style Sheets'], 'correct_answer' => 'Cascading Style Sheets', 'marks' => 10, 'order' => 2]);
        Question::create(['exam_id' => $exam4->id, 'question_text' => 'Explain the difference between GET and POST requests. Give one example use-case for each.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 3]);
        Question::create(['exam_id' => $exam4->id, 'question_text' => 'What is responsive web design? Mention two techniques used to make a website responsive.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 4]);

        ExamAssignment::create(['exam_id' => $exam4->id, 'class_id' => $class2->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(1), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(7)]);

        // Exam 5 - Data Structures
        $exam5 = Exam::create([
            'title' => 'Final Exam - Data Structures',
            'description' => 'Comprehensive exam on data structures and algorithms.',
            'subject_id' => $subject5->id,
            'lecturer_id' => $lecturer2->id,
            'time_limit' => 60,
            'total_marks' => 80,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam5->id, 'question_text' => 'What is the time complexity of searching in a binary search tree?', 'question_type' => 'multiple_choice', 'options' => ['O(n)', 'O(log n)', 'O(1)', 'O(n log n)'], 'correct_answer' => 'O(log n)', 'marks' => 15, 'order' => 1]);
        Question::create(['exam_id' => $exam5->id, 'question_text' => 'Explain the difference between a stack and a queue.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 20, 'order' => 2]);
        Question::create(['exam_id' => $exam5->id, 'question_text' => 'What is the worst-case time complexity of quicksort?', 'question_type' => 'multiple_choice', 'options' => ['O(n)', 'O(n log n)', 'O(n²)', 'O(log n)'], 'correct_answer' => 'O(n²)', 'marks' => 15, 'order' => 3]);
        Question::create(['exam_id' => $exam5->id, 'question_text' => 'Describe how a hash table works and its advantages.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 30, 'order' => 4]);

        ExamAssignment::create(['exam_id' => $exam5->id, 'class_id' => $class2->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(3), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(10)]);

        // Exam 6 - Software Engineering
        $exam6 = Exam::create([
            'title' => 'Quiz - Software Engineering Principles',
            'description' => 'Basic software engineering concepts and methodologies.',
            'subject_id' => $subject6->id,
            'lecturer_id' => $lecturer2->id,
            'time_limit' => 25,
            'total_marks' => 45,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam6->id, 'question_text' => 'What is the Waterfall model in software development?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 1]);
        Question::create(['exam_id' => $exam6->id, 'question_text' => 'What is Agile methodology?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 2]);
        Question::create(['exam_id' => $exam6->id, 'question_text' => 'What is version control? Name one popular version control system.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 3]);

        ExamAssignment::create(['exam_id' => $exam6->id, 'class_id' => $class2->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(2), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(6)]);

        // ========== EXAMS FOR CLASS 3 ==========

        // Exam 7 - IT Fundamentals
        $exam7 = Exam::create([
            'title' => 'Midterm Exam - IT Fundamentals',
            'description' => 'Basic IT concepts including hardware, software, and operating systems.',
            'subject_id' => $subject7->id,
            'lecturer_id' => $lecturer3->id,
            'time_limit' => 30,
            'total_marks' => 50,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam7->id, 'question_text' => 'What is the difference between RAM and ROM?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 1]);
        Question::create(['exam_id' => $exam7->id, 'question_text' => 'What is an operating system? Give two examples.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 2]);
        Question::create(['exam_id' => $exam7->id, 'question_text' => 'What does CPU stand for?', 'question_type' => 'multiple_choice', 'options' => ['Central Processing Unit', 'Computer Processing Unit', 'Central Program Unit', 'Computer Program Unit'], 'correct_answer' => 'Central Processing Unit', 'marks' => 10, 'order' => 3]);
        Question::create(['exam_id' => $exam7->id, 'question_text' => 'Explain the difference between hardware and software.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 10, 'order' => 4]);

        ExamAssignment::create(['exam_id' => $exam7->id, 'class_id' => $class3->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(1), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(7)]);

        // Exam 8 - System Administration
        $exam8 = Exam::create([
            'title' => 'Final Exam - System Administration',
            'description' => 'System administration concepts and practices.',
            'subject_id' => $subject8->id,
            'lecturer_id' => $lecturer3->id,
            'time_limit' => 45,
            'total_marks' => 70,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam8->id, 'question_text' => 'What is user account management?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 20, 'order' => 1]);
        Question::create(['exam_id' => $exam8->id, 'question_text' => 'What is a firewall? Explain its purpose.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 20, 'order' => 2]);
        Question::create(['exam_id' => $exam8->id, 'question_text' => 'What is backup and why is it important?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 30, 'order' => 3]);

        ExamAssignment::create(['exam_id' => $exam8->id, 'class_id' => $class3->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(2), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(8)]);

        // Exam 9 - Network Security
        $exam9 = Exam::create([
            'title' => 'Quiz - Network Security Basics',
            'description' => 'Introduction to cybersecurity concepts.',
            'subject_id' => $subject9->id,
            'lecturer_id' => $lecturer3->id,
            'time_limit' => 20,
            'total_marks' => 40,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam9->id, 'question_text' => 'What is encryption?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 1]);
        Question::create(['exam_id' => $exam9->id, 'question_text' => 'What is a VPN and what is it used for?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 2]);
        Question::create(['exam_id' => $exam9->id, 'question_text' => 'What is phishing?', 'question_type' => 'multiple_choice', 'options' => ['A type of fish', 'A cyber attack method', 'A network protocol', 'A type of virus'], 'correct_answer' => 'A cyber attack method', 'marks' => 10, 'order' => 3]);

        ExamAssignment::create(['exam_id' => $exam9->id, 'class_id' => $class3->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(1), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(5)]);

        // ========== EXAMS FOR CLASS 4 ==========

        // Exam 10 - Object-Oriented Programming
        $exam10 = Exam::create([
            'title' => 'Midterm Exam - Object-Oriented Programming',
            'description' => 'OOP concepts including classes, objects, inheritance, and polymorphism.',
            'subject_id' => $subject10->id,
            'lecturer_id' => $lecturer1->id,
            'time_limit' => 40,
            'total_marks' => 60,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam10->id, 'question_text' => 'What are the four pillars of Object-Oriented Programming?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 20, 'order' => 1]);
        Question::create(['exam_id' => $exam10->id, 'question_text' => 'What is inheritance? Provide an example.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 2]);
        Question::create(['exam_id' => $exam10->id, 'question_text' => 'What is polymorphism?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 3]);
        Question::create(['exam_id' => $exam10->id, 'question_text' => 'What is encapsulation?', 'question_type' => 'multiple_choice', 'options' => ['Hiding data within a class', 'Inheriting from a parent class', 'Creating multiple objects', 'Overriding methods'], 'correct_answer' => 'Hiding data within a class', 'marks' => 10, 'order' => 4]);

        ExamAssignment::create(['exam_id' => $exam10->id, 'class_id' => $class4->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(1), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(7)]);

        // Exam 11 - Software Design Patterns
        $exam11 = Exam::create([
            'title' => 'Final Exam - Software Design Patterns',
            'description' => 'Common design patterns in software development.',
            'subject_id' => $subject11->id,
            'lecturer_id' => $lecturer1->id,
            'time_limit' => 50,
            'total_marks' => 75,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam11->id, 'question_text' => 'What is the Singleton pattern? When would you use it?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 25, 'order' => 1]);
        Question::create(['exam_id' => $exam11->id, 'question_text' => 'Explain the Factory pattern.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 25, 'order' => 2]);
        Question::create(['exam_id' => $exam11->id, 'question_text' => 'What is the Observer pattern?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 25, 'order' => 3]);

        ExamAssignment::create(['exam_id' => $exam11->id, 'class_id' => $class4->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(3), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(10)]);

        // Exam 12 - Mobile App Development
        $exam12 = Exam::create([
            'title' => 'Quiz - Mobile App Development',
            'description' => 'Basics of mobile application development.',
            'subject_id' => $subject12->id,
            'lecturer_id' => $lecturer2->id,
            'time_limit' => 25,
            'total_marks' => 45,
            'is_active' => true,
        ]);

        Question::create(['exam_id' => $exam12->id, 'question_text' => 'What are the two main mobile operating systems?', 'question_type' => 'multiple_choice', 'options' => ['iOS and Android', 'Windows and Mac', 'Linux and Unix', 'iOS and Windows'], 'correct_answer' => 'iOS and Android', 'marks' => 10, 'order' => 1]);
        Question::create(['exam_id' => $exam12->id, 'question_text' => 'What is a mobile app framework? Give one example.', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 15, 'order' => 2]);
        Question::create(['exam_id' => $exam12->id, 'question_text' => 'What is responsive design in mobile development?', 'question_type' => 'open_text', 'options' => null, 'correct_answer' => null, 'marks' => 20, 'order' => 3]);

        ExamAssignment::create(['exam_id' => $exam12->id, 'class_id' => $class4->id, 'start_date' => Carbon::now('Asia/Kuala_Lumpur')->subDays(2), 'end_date' => Carbon::now('Asia/Kuala_Lumpur')->addDays(6)]);

        // Output summary
        $this->command->info('========================================');
        $this->command->info('Sample data seeded successfully!');
        $this->command->info('========================================');
        $this->command->info('');
        $this->command->info('LECTURER CREDENTIALS:');
        $this->command->info('  Email: lecturer1@example.com / Password: password');
        $this->command->info('  Email: lecturer2@example.com / Password: password');
        $this->command->info('  Email: lecturer3@example.com / Password: password');
        $this->command->info('');
        $this->command->info('STUDENT CREDENTIALS:');
        $this->command->info('  Class 1 (CS Year 1):');
        $this->command->info('    student1@example.com - Alice Johnson');
        $this->command->info('    student2@example.com - Bob Williams');
        $this->command->info('    student3@example.com - Carol Davis');
        $this->command->info('    student4@example.com - David Miller');
        $this->command->info('  Class 2 (CS Year 2):');
        $this->command->info('    student5@example.com - Emma Wilson');
        $this->command->info('    student6@example.com - Frank Brown');
        $this->command->info('    student7@example.com - Grace Lee');
        $this->command->info('    student8@example.com - Henry Taylor');
        $this->command->info('  Class 3 (IT Year 1):');
        $this->command->info('    student9@example.com - Ivy Martinez');
        $this->command->info('    student10@example.com - Jack Anderson');
        $this->command->info('    student11@example.com - Kate Thompson');
        $this->command->info('  Class 4 (SE Year 1):');
        $this->command->info('    student12@example.com - Liam Garcia');
        $this->command->info('    student13@example.com - Mia Rodriguez');
        $this->command->info('    student14@example.com - Noah Martinez');
        $this->command->info('');
        $this->command->info('All passwords: password');
        $this->command->info('');
        $this->command->info('SUMMARY:');
        $this->command->info('  Classes: 4');
        $this->command->info('  Lecturers: 3');
        $this->command->info('  Students: 14');
        $this->command->info('  Subjects: 12');
        $this->command->info('  Exams: 12');
        $this->command->info('========================================');
    }
}
