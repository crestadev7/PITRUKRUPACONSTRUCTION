# Pitrukrupa Construction Website

## Overview

A full-stack responsive construction website showcasing services like furniture, plumbing, renovation, electrical work, and flooring. The platform features both client-facing pages for service display and an admin interface for content management. Built with a traditional web stack focusing on simplicity and ease of maintenance.

## User Preferences

Preferred communication style: Simple, everyday language.

## System Architecture

### Frontend Architecture
- **Technology Stack**: HTML5, CSS3, JavaScript, Bootstrap
- **Design Approach**: Mobile-first responsive design with CSS Grid and Flexbox
- **Styling Strategy**: Custom CSS with CSS variables for theming and Bootstrap for rapid prototyping
- **JavaScript Architecture**: Vanilla JavaScript with modular functions for smooth scrolling, lazy loading, and interactive features

### Backend Architecture
- **Server Technology**: PHP (Core PHP or Laravel framework)
- **Routing**: Traditional PHP file-based routing or Laravel's route system
- **File Organization**: Separation of concerns with dedicated directories for assets, includes, and functionality
- **Media Handling**: Local file upload system storing media in `/static/uploads/` directory

### Database Design
- **Database System**: MySQL
- **Schema Strategy**: 
  - Sections table for service categories (furniture, plumbing, etc.)
  - Media table for images and videos linked to sections
  - Admin authentication table for user management
- **Relationships**: One-to-many relationship between sections and media files

### Authentication & Authorization
- **Admin Access**: Session-based authentication for admin panel
- **Security**: Basic PHP session management with login/logout functionality
- **Access Control**: Admin-only routes for content management features

### Content Management System
- **Admin Dashboard**: CRUD operations for sections and media
- **File Upload System**: Server-side validation for image and video file types and sizes
- **Media Organization**: Categorized storage system linking media to specific service sections

## External Dependencies

### Frontend Libraries
- **Bootstrap**: CSS framework for responsive design and UI components
- **Custom CSS**: Variables-based theming system for consistent styling

### Backend Dependencies
- **PHP**: Server-side scripting language
- **MySQL**: Relational database for data persistence
- **XAMPP**: Local development environment stack

### Hosting & Deployment
- **Development**: XAMPP localhost environment
- **Production**: cPanel or shared hosting with PHP and MySQL support
- **Media Storage**: Local server storage for uploaded images and videos

### Browser Compatibility
- **Modern Browsers**: Support for ES6+ JavaScript features
- **Responsive Design**: Bootstrap grid system for cross-device compatibility
- **Progressive Enhancement**: Graceful degradation for older browsers