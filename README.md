# FoodShare – Food Surplus Sharing System

## Project Description
FoodShare is a web-based Food Surplus Sharing System designed to connect food donors with food recipients. The system allows donors to share surplus food, recipients to search for available food and submit requests, and staff to manage donations and requests.

## Project Modules
1. Authentication & Profile Management
2. Food Donation Management
3. Food Search & Request Management
4. Donation & Request Administration
5. Report Management

## Technology Stack
- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL

## Project Structure
FoodShare/
├── assets/
│   ├── images/
│   └── uploads/
├── css/
├── js/
├── config/
├── includes/
├── modules/
│   ├── authentication/
│   ├── donation/
│   ├── request/
│   ├── administration/
│   └── reports/
├── database/
├── index.php
├── README.md
└── .gitignore

## User Roles
- Food Donor
- Food Recipient
- Food Bank Staff

## Git Branching Guidelines
- `main` – Stable project version.
- `develop` – Integration branch for the team.
- `feature/*` – Individual module development branches.

## Development Guidelines
1. Always create or switch to your assigned feature branch before coding.
2. Pull the latest changes from `develop` before starting new work.
3. Commit changes with clear and meaningful messages.
4. Push your feature branch to GitHub.
5. Create a Pull Request to merge completed work into `develop`.
6. Do not push unfinished code directly to `main`.

## Database
The MySQL database export will be stored in the `database/` directory as an SQL file when available.
