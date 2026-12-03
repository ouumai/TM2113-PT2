# Canvas Totebag Office System

A database-driven web management system built using a **custom PHP MVC framework** and **MySQL**. Developed progressively from static front-end templates into a dynamic backend application, this system manages back-office operations for **canvas totebags** with full CRUD functionality and secure database interactions.

## Core Modules & Database Schema
The relational database consists of five core tables (`products`, `customers`, `staffs`, `orders`, and `order_details`) supporting end-to-end management across the following areas:
* **Products:** Full CRUD management for product catalog and category-specific attributes.
* **Customers:** Manage customer profiles and contact records.
* **Staffs:** Administer staff information and system records.
* **Orders & Order Details:** Process customer orders, link itemized products, and generate order invoices.

## Architecture & Project Structure
Built around a custom **Model-View-Controller (MVC)** pattern to separate business logic, data access and presentation:

```text
├── controllers/    # Request handling and application logic
├── core/           # Base classes, routing, and PDO database connection
├── images/         # Product and system media assets
├── models/         # Database queries using PDO prepared statements
├── views/          # Bootstrap-styled UI templates
└── index.php       # Application entry point
