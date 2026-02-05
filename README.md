# Foam Factory - Web Admin Panel

A web-based admin dashboard for managing foam products, production batches, and customer orders from the Foam Factory mobile application.

## About

This is the web admin panel for the Foam Factory ordering system. While customers use the Flutter mobile app to browse products and place orders, administrators and employees use this web interface to manage the entire operation - from recording products and production batches to viewing and completing customer orders.

## Features

### Admin Dashboard
- **Product Management**: Add, edit, and manage foam product catalog
- **Production Batches**: Record and track production batches
- **Order Management**: View all customer orders from the mobile app
- **Order Completion**: Mark orders as complete and update order status
- **User Management**: Manage customer accounts and employee access

### Employee Dashboard
- View assigned orders
- Update order status
- Track production progress

## System Architecture

This project is part of a complete foam factory ordering system:

- **Mobile App (Flutter)**: Customer-facing application for browsing products and placing orders
- **Web Panel (This Repository)**: Admin interface for managing products, batches, and orders
- **Database (MySQL)**: Centralized database storing all products, orders, and user data
- **API Backend**: RESTful API connecting mobile app and web panel to the database

## Tech Stack

- **Frontend**: HTML, CSS, JavaScript
- **Styling**: Tailwind CSS
- **Backend**: PHP
- **Database**: MySQL
- **Build Tools**: PostCSS, Autoprefixer
