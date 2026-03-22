# Expense API (Laravel)

## Description
This project demonstrates CRUD (Create, Read, Update, Delete) operations using Laravel framework and MySQL database.

## Features
- Create expense
- View all expenses
- View single expense
- Update expense
- Delete expense

##  Technologies Used
- PHP (Laravel)
- MySQL (XAMPP)
- Postman (API Testing)

##  Installation Steps
1. Clone the repository
2. Navigate to project folder:
   cd expense-api
3. Install dependencies:
   composer install
4. Configure .env file
5. Run migrations:
   php artisan migrate
6. Start server:
   php artisan serve

##  API Endpoints

| GET | /expenses | Get all expenses |
| GET | /expenses/{id} | Get single expense |
| POST | /expenses | Create expense |
| PUT | /expenses/{id} | Update expense |
| DELETE | /expenses/{id} | Delete expense |

##  Testing
API endpoints are tested using Postman.

##  Author
Namratha Reddy