# Online Examination and Student Management Portal

A Laravel 11 application for managing online examinations and student records. Built as per YP Technical Assessment requirements.

## Quick Start (Windows + Laragon)

1. Start **Laragon** (Apache + MySQL)
2. Create database: `online_exam`
3. In project folder:

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
```

4. Open: `http://online-exam-portal.test` (or run `php artisan serve`)

## Test Credentials

### Lecturer Account
- Email: `lecturer@example.com`
- Password: `password`

### Student Account
- Email: `student@example.com`
- Password: `password`
- Class: `Class A`

## Features

### Core Features

1. **Role-Based Access Control**
   - **Lecturer**: Create exams, classes, subjects, and assign exams to classes
   - **Student**: Take assigned exams and view results

2. **Authentication**
   - Secure login/registration with Laravel Breeze
   - Role selection during registration

3. **Exam Creation (Lecturer)**
   - Create exams with multiple-choice and open-text questions
   - Set time limits (in minutes)
   - Assign exams to specific classes
   - Set start and end dates for exam availability

4. **Class Management**
   - Create and manage classes
   - Assign students to classes during registration

5. **Subject Management**
   - Create subjects and associate them with classes
   - Organize exams by subject

6. **Exam Taking (Student)**
   - View only exams assigned to their class
   - Take exams with real-time timer
   - Auto-submit when time expires

7. **Results and Grading**
   - Automatic grading for multiple-choice questions
   - View detailed results with scores

## Technical Requirements

- **Framework**: Laravel 11
- **Authentication**: Laravel Breeze
- **Database**: MySQL
- **PHP**: ^8.2
- **Node.js**: Required for Vite asset builds

## Installation

### Prerequisites

- PHP 8.2+
- Composer
- Node.js + npm
- MySQL (Laragon recommended on Windows)

### Steps

1. **Install dependencies**
```bash
composer install
npm install
```

2. **Configure environment**
```bash
copy .env.example .env
php artisan key:generate
```

3. **Update `.env` database settings**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=online_exam
DB_USERNAME=root
DB_PASSWORD=
```

4. **Run migrations**
```bash
php artisan migrate
```

5. **Build assets**
```bash
npm run dev
```

## Database Schema

- `users` - User information with role (lecturer/student) and class assignment
- `classes` - Class information
- `subjects` - Subject information linked to classes
- `exams` - Exam information with time limits
- `questions` - Exam questions (multiple-choice or open-text)
- `exam_assignments` - Links exams to classes with start/end dates
- `exam_attempts` - Tracks student exam attempts
- `exam_answers` - Stores student answers

## Usage

### For Lecturers

1. Register/Login as Lecturer
2. Create Classes
3. Create Subjects (associate with classes)
4. Create Exams (add questions, set time limit)
5. Assign Exams to Classes

### For Students

1. Register/Login as Student (select class during registration)
2. View Dashboard (see assigned exams)
3. Take Exam (timer enforced)
4. View Results

## Important Notes

- Students can only access exams assigned to their class
- Exams have time limits enforced during exam taking
- Multiple-choice questions are auto-graded
- Open-text questions require manual grading (if implemented)

## Troubleshooting

- **Assets not loading**: Run `npm install` then `npm run dev`
- **Database errors**: Verify `.env` DB settings and ensure database exists
- **App key missing**: Run `php artisan key:generate`
