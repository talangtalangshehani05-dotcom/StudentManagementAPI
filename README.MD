# Student Management API

## Project Description
The Student Management API is a simple PHP-based API that displays student information in JSON format. It demonstrates Continuous Integration and Continuous Deployment (CI/CD) using GitHub Actions, Docker, and Render.

## Technologies Used
- PHP 8.2
- Docker
- GitHub
- GitHub Actions
- Render
- Visual Studio Code

## API Endpoints

**Welcome Endpoint**

https://studentmanagementapi-wrfz.onrender.com/index.php

**Student Records Endpoint**

https://studentmanagementapi-wrfz.onrender.com/api/students.php

## Testing

The project includes:

- **Unit Test:** Checks the student data and verifies the number of student records.
- **API Integration Test:** Checks whether the API returns the expected student information.

To run the unit test locally:

```bash
php tests/test_student_data.php
```

To run the API integration test, start the PHP server and run:

```bash
php -S 127.0.0.1:8000 -t .
```

In another terminal:

```bash
API_URL=http://127.0.0.1:8000/api/students.php php tests/test_api.php
```

## CI/CD Pipeline

The project uses GitHub Actions to automate the following tasks:

1. Get the latest project code.
2. Set up PHP 8.2.
3. Run the unit test.
4. Start the PHP development server.
5. Run the API integration test.
6. Build the Docker image.

The workflow runs automatically when changes are pushed to the `main` branch. It can also be started manually through the GitHub Actions page.

## Deployment

The API is deployed using Render.

Render is configured to deploy after CI checks pass. After deployment, Render checks the `/index.php` endpoint to monitor the service.

## How to Manually Run the Workflow

1. Open the GitHub repository.
2. Click **Actions**.
3. Select **Student Management API CI/CD**.
4. Click **Run workflow**.
5. Select the `main` branch.
6. Click **Run workflow** again.

## Conclusion

This project demonstrates how CI/CD automates testing, Docker image building, and deployment. It helps ensure that the API is tested before new changes are deployed online.