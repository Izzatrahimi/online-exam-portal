# Online Examination and Student Management Portal

A comprehensive Laravel 11 application for managing online examinations and student records. This portal supports two main user roles: Lecturers and Students, with role-based access control and exam management features.

## Quick start (Windows + Laragon)

1. Start **Laragon** (Apache + MySQL).
2. Create a database (example): `online_exam`
3. In the project folder:

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
```

4. Open the app:
   - If using Laragon virtual hosts: `http://online-exam-portal.test`
   - Or run `php artisan serve` and open the printed URL.

## Features

### Core Features

1. **Role-Based Access Control**
   - Lecturer role: Create and manage exams, classes, and subjects
   - Student role: Take assigned exams and view results

2. **Authentication**
   - Secure login and registration system
   - Role selection during registration
   - Session-based authentication

3. **Exam Creation (Lecturer)**
   - Create exams with multiple-choice and open-text questions
   - Set time limits for exams
   - Assign exams to specific classes
   - Set start and end dates for exam availability

4. **Class Management**
   - Create and manage classes
   - Assign students to classes
   - View class statistics

5. **Subject Management**
   - Create subjects associated with classes
   - Organize exams by subject

6. **Exam Taking (Student)**
   - View assigned exams
   - Take exams with real-time timer
   - Auto-save answers periodically
   - Automatic submission when time expires

7. **Results and Grading**
   - Automatic grading for multiple-choice questions
   - View detailed results with correct/incorrect answers
   - Score calculation and percentage display

## Technical Requirements

- **Framework**: Laravel 11
- **Authentication**: Laravel Breeze
- **Database**: MySQL (configurable)
- **PHP Version**: ^8.2
- **Node.js**: Required for Vite asset builds (for `npm run dev/build`)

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
# Windows (PowerShell/CMD)
copy .env.example .env
php artisan key:generate
```

3. **Update database configuration in `.env`** (example)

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

5. **Run the app**

```bash
# Option A: Laragon (recommended on Windows)
# - ensure the project is inside Laragon's www folder
# - open http://online-exam-portal.test

# Option B: Built-in dev server
php artisan serve
```

6. **Build assets**

```bash
# Development (watch + HMR)
npm run dev

# Production build
npm run build
```

## Database Schema

The application uses the following main tables:

- `users` - Stores user information with role (lecturer/student)
- `classes` - Stores class information
- `subjects` - Stores subject information linked to classes
- `exams` - Stores exam information
- `questions` - Stores exam questions (multiple-choice or open-text)
- `exam_assignments` - Links exams to classes
- `exam_attempts` - Tracks student exam attempts
- `exam_answers` - Stores student answers

## Usage

### For Lecturers

1. **Register/Login** as a Lecturer
2. **Create Classes** - Navigate to Classes section and create classes
3. **Create Subjects** - Create subjects and associate them with classes
4. **Create Exams** - Create exams with questions and assign them to classes
5. **Manage Exams** - View, edit, and manage exam assignments

### For Students

1. **Register/Login** as a Student (select a class during registration)
2. **View Dashboard** - See assigned exams
3. **Take Exams** - Click on an assigned exam to start
4. **Submit Exam** - Submit when finished or when time expires
5. **View Results** - Check results and scores

## Routes

### Authentication
- `GET /login` - Login page
- `POST /login` - Handle login
- `GET /register` - Registration page
- `POST /register` - Handle registration
- `POST /logout` - Logout

### Lecturer Routes (requires authentication and lecturer role)
- `GET /lecturer/dashboard` - Lecturer dashboard
- `GET /lecturer/classes` - List classes
- `POST /lecturer/classes` - Create class
- `GET /lecturer/subjects` - List subjects
- `POST /lecturer/subjects` - Create subject
- `GET /lecturer/exams` - List exams
- `POST /lecturer/exams` - Create exam
- `GET /lecturer/exams/{exam}` - View exam details

### Student Routes (requires authentication and student role)
- `GET /student/dashboard` - Student dashboard
- `GET /student/exams/{exam}` - Take exam
- `POST /student/exams/{exam}/submit` - Submit exam
- `GET /student/exams/{exam}/result` - View exam result

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   ├── Lecturer/
│   │   └── Student/
│   └── Middleware/
├── Models/
resources/
├── views/
│   ├── auth/
│   ├── lecturer/
│   ├── student/
│   └── layouts/
database/
├── migrations/
└── seeders/
routes/
└── web.php
```

## Security Features

- CSRF protection on all forms
- Role-based middleware for route protection
- Password hashing
- Session-based authentication
- Input validation on all forms

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Author

Developed as per project requirements.

## Notes

- Ensure your database `online_exam` is created before running migrations
- Students must be assigned to a class to access exams
- Exams must be assigned to classes for students to see them
- Time limits are enforced on the client side with JavaScript and server-side validation

## Troubleshooting

- **Assets not loading / styles missing**: run `npm install` then `npm run dev` (or `npm run build` for production).
- **Database connection errors**: verify `.env` DB settings match Laragon’s MySQL credentials and the database exists.
- **App key missing**: run `php artisan key:generate`.
