# Yenda Shoe Company Application

## Overview
The Yenda Shoe Company Application is an automated web application designed to streamline the management of daily activities, client orders, employee communication, and financial tracking. Built with PHP and Bootstrap 5, this application provides a user-friendly interface for both employees and management.

## Features
- **Activity Tracking**: Manage and track daily activities with the ability to create, update, and delete activities.
- **Order Management**: Handle client orders efficiently, including creating new orders, updating existing ones, and retrieving order details.
- **Employee Communication**: Facilitate communication among employees with messaging capabilities.
- **Finance Tracking**: Monitor financial records, including income and expenses, and generate financial summaries.

## Technologies Used
- PHP: Server-side scripting language for application logic.
- Bootstrap 5: Front-end framework for responsive design and styling.
- MySQL: Database management system for storing application data.

## Installation
1. Clone the repository:
   ```
   git clone <repository-url>
   ```
2. Navigate to the project directory:
   ```
   cd yenda-shoe-company-app
   ```
3. Install dependencies using Composer:
   ```
   composer install
   ```
4. Configure your database settings in `src/config/database.php`.
5. Set up your environment variables by copying `.env.example` to `.env` and updating the values as needed.
6. Start the local server:
   ```
   php -S localhost:8000 -t public
   ```
7. Access the application in your web browser at `http://localhost:8000`.

## Usage
- Navigate through the application using the menu to access different sections: Activities, Orders, Communication, and Finance.
- Use the provided forms to manage activities, orders, and financial records.
- Communicate with team members through the messaging feature.

## Future Enhancements
- Implement user authentication and role-based access control.
- Add reporting features for better insights into activities and finances.
- Integrate with third-party services for payment processing and inventory management.

## Contributing
Contributions are welcome! Please submit a pull request or open an issue for any enhancements or bug fixes.

## License
This project is licensed under the MIT License. See the LICENSE file for details.