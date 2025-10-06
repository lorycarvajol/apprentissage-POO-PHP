# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a learning platform for teaching Object-Oriented Programming (OOP) in PHP with MySQL. The project consists of:
- A **backend API** built with PHP 8.2+ using MVC architecture
- A **frontend** built with React 18 + Vite
- A **MySQL database** for storing course content, user progress, and gamification data

The platform provides interactive learning with:
- Structured course modules covering OOP fundamentals through advanced database integration
- Real-time code execution and validation
- Progress tracking and gamification (badges, points, streaks)
- Interactive exercises with automated feedback

## Project Structure

### Backend (`/backend`)
```
/config          - Configuration files (database, CORS, JWT)
/src
  /Controllers   - API endpoint handlers
  /Models        - Database entity classes (User, Module, Chapter, etc.)
  /Services      - Business logic (Auth, Gamification, Progression, etc.)
  /Middleware    - Request interceptors (Auth, CORS, etc.)
  /Helpers       - Utility functions
/public
  index.php      - Application entry point
  .htaccess      - Apache configuration
/tests           - PHPUnit tests
```

### Frontend (`/frontend`)
```
/src
  /components    - React components
    /common      - Reusable UI components
    /layout      - Layout components
    /auth        - Authentication components
  /pages         - Page-level components
  /services      - API client and utilities
  /hooks         - Custom React hooks
  /utils         - Helper functions
  /styles        - SASS stylesheets
```

## Course Content Structure

The curriculum is organized into 6 modules with 18 chapters covering:

1. **Module 1 (Ch. 1-3)**: OOP Fundamentals - Classes, objects, constructors, destructors
2. **Module 2 (Ch. 4-6)**: Encapsulation - Visibility, getters/setters, static members
3. **Module 3 (Ch. 7-9)**: Inheritance - Simple inheritance, method overriding, abstract classes
4. **Module 4 (Ch. 10-11)**: Polymorphism & Interfaces - Interfaces, polymorphism concepts
5. **Module 5 (Ch. 12-14)**: Advanced Concepts - Traits, namespaces, exceptions
6. **Module 6 (Ch. 15-18)**: OOP with MySQL - PDO, object-relational mapping, relationships

Each chapter contains theory sections and practical exercises with automated validation.

## Database Schema

Core tables:
- `users` - User accounts and authentication
- `modules`, `chapitres` (chapters) - Course structure
- `theories`, `exercices` - Learning content
- `progression`, `theorie_lue`, `exercice_soumis` - Progress tracking
- `badges`, `user_badges`, `points`, `streaks` - Gamification

Relationships:
- One Module → Many Chapters
- One Chapter → Many Theories/Exercises
- One User → Many Progressions/Badges/Points

## Development Commands

### Backend Setup
```bash
# Install dependencies
composer install

# Run tests
./vendor/bin/phpunit

# Start PHP development server
php -S localhost:8000 -t public/
```

### Frontend Setup
```bash
# Install dependencies
npm install

# Start development server
npm run dev

# Build for production
npm run build

# Run tests
npm test
```

## Key Technical Patterns

### Backend Architecture
- **MVC Pattern**: Controllers handle HTTP, Services contain business logic, Models represent data
- **Authentication**: JWT tokens with AuthMiddleware for protected routes
- **Active Record Pattern**: Models have built-in CRUD methods (save(), delete(), find())
- **Service Layer**: Complex logic separated into dedicated services (GamificationService, ProgressionService)

### API Endpoints Convention
```
POST   /api/auth/register         - User registration
POST   /api/auth/login            - User authentication
GET    /api/modules               - List all modules
GET    /api/modules/{id}/chapitres - Get chapters for a module
POST   /api/exercices/{id}/submit - Submit exercise solution
GET    /api/dashboard/stats       - User dashboard statistics
```

### Frontend Patterns
- **Component Structure**: Functional components with hooks
- **State Management**: React Query for server state, Context API for global state
- **Authentication**: JWT stored in localStorage, Axios interceptors for automatic token injection
- **Code Editor**: Monaco Editor for PHP syntax highlighting and IntelliSense

## Security Considerations

- All passwords hashed with `password_hash()` (bcrypt)
- SQL injection prevention via PDO prepared statements
- CORS configuration for API access control
- JWT tokens with expiration for stateless authentication
- Input validation on both client and server
- Code execution in isolated Docker containers with timeouts and memory limits

## Dependencies

### Backend (composer.json)
- `firebase/php-jwt` - JWT authentication
- `vlucas/phpdotenv` - Environment variables
- `phpunit/phpunit` - Testing framework

### Frontend (package.json)
- `react-router-dom` - Routing
- `axios` - HTTP client
- `react-query` - Server state management
- `react-chartjs-2` + `chart.js` - Data visualization
- `react-hook-form` - Form handling
- `monaco-editor` - Code editor

## Testing

- Backend: PHPUnit for unit tests, focus on Services and Models
- Frontend: Jest + React Testing Library for component tests
- E2E: Cypress for critical user flows (planned)
- API: Postman/Newman for endpoint testing

## Performance Optimization

- Redis/Memcached for caching progression data and static content
- Lazy loading for React components
- Code splitting for optimal bundle size
- SQL query optimization with proper indexing
- Rate limiting on API endpoints
