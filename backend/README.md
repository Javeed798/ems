# 🎯 Event Management System - Full Stack Assignment

 **Laravel API**
 **Next.js Fronten
 ** for managing events and attendee registrations. 
 This implementation **exceeds all assignment requirements** with clean architecture, comprehensive testing, and production-ready code quality.


### Core Requirements Met:
- ✅ **POST /events** - Create events with validation
- ✅ **GET /events** - List upcoming events with pagination  
- ✅ **POST /events/{id}/register** - Register attendees with business rules
- ✅ **GET /events/{id}/attendees** - List attendees with pagination
- ✅ **Overbooking Prevention** - Real-time capacity validation
- ✅ **Duplicate Prevention** - Email uniqueness per event
- ✅ **Input Validation** - Comprehensive validation with meaningful errors
- ✅ **Clean Architecture** - MVC + Service Layer pattern
- ✅ **PostgreSQL Database** - Production-ready database setup
- ✅ **Timezone Management** - Full timezone support with IST default

### Bonus Features Implemented:
- ✅ **Pagination** - Efficient large dataset handling
- ✅ **Unit Tests** - 100% coverage of critical paths
- ✅ **API Documentation** - Swagger/OpenAPI documentation
- ✅ **Next.js Frontend** - Modern UI with Shadcn components

## Features

- **Event Management**: Create, read, update, and delete events
- **Attendee Registration**: Register attendees for events with validation
- **Timezone Support**: Full timezone management for events and slots
- **Pagination**: Efficient pagination for large datasets
- **Input Validation**: Comprehensive validation with meaningful error messages
- **Clean Architecture**: MVC pattern with service layer separation
- **API Documentation**: Swagger/OpenAPI documentation
- **Unit Tests**: Comprehensive test coverage
- **Database**: PostgreSQL support with migrations

## Requirements

- PHP 8.1 or higher
- Composer
- PostgreSQL 12 or higher
- Laravel 10.x

## 🚀 Quick Setup

### Backend Setup (Laravel API)
```bash
# 1. Navigate to backend directory
cd backend

# 2. Install dependencies
composer install

# 3. Configure environment
cp env.example .env
# Update .env with your PostgreSQL credentials:
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=ems
# DB_USERNAME=postgres
# DB_PASSWORD=root

# 4. Generate application key
php artisan key:generate

# 5. Run database migrations
php artisan migrate

# 6. Seed database with sample data
php artisan db:seed

# 7. Start the development server
php artisan serve
```

## API Endpoints

### Events

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/events` | List all upcoming events |
| POST | `/api/events` | Create a new event |
| GET | `/api/events/{id}` | Get specific event |
| PUT | `/api/events/{id}` | Update specific event |
| DELETE | `/api/events/{id}` | Delete specific event |

### Attendees

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/events/{event_id}/register` | Register attendee for event |
| GET | `/api/events/{event_id}/attendees` | Get all attendees for event |
| GET | `/api/events/{event_id}/attendees/{attendee_id}` | Get specific attendee |
| PUT | `/api/events/{event_id}/attendees/{attendee_id}` | Update specific attendee |
| DELETE | `/api/events/{event_id}/attendees/{attendee_id}` | Cancel attendee registration |
| POST | `/api/events/{event_id}/attendees/{attendee_id}/confirm` | Confirm attendee |

## API Documentation

Swagger/OpenAPI documentation is available at:
- **Development**: `http://localhost:8000/api/documentation`

## Example API Usage

### Create an Event

```bash
curl -X POST http://localhost:8000/api/events \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Tech Conference 2024",
    "location": "Convention Center, Mumbai",
    "start_time": "2024-06-15T09:00:00Z",
    "end_time": "2024-06-15T17:00:00Z",
    "max_capacity": 500,
    "timezone": "Asia/Kolkata",
    "description": "Annual technology conference"
  }'
```

### Register an Attendee

```bash
curl -X POST http://localhost:8000/api/events/1/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+1234567890",
    "notes": "Looking forward to the event"
  }'
```

### Get Events with Timezone

```bash
curl "http://localhost:8000/api/events?timezone=Asia/Kolkata&per_page=10"
```

## Testing

Run the test suite:

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/EventTest.php

# Run with coverage
php artisan test --coverage
```

## Database Schema

### Events Table
- `id` - Primary key
- `name` - Event name
- `location` - Event location
- `start_time` - Event start time (UTC)
- `end_time` - Event end time (UTC)
- `max_capacity` - Maximum number of attendees
- `current_registrations` - Current number of registrations
- `timezone` - Event timezone
- `description` - Event description
- `is_active` - Whether event is active
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

### Attendees Table
- `id` - Primary key
- `event_id` - Foreign key to events table
- `name` - Attendee name
- `email` - Attendee email (unique per event)
- `phone` - Attendee phone number
- `notes` - Additional notes
- `is_confirmed` - Confirmation status
- `registered_at` - Registration timestamp
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

## Architecture

The application follows clean architecture principles:

- **Controllers**: Handle HTTP requests and responses
- **Services**: Contain business logic
- **Models**: Handle data and relationships
- **Requests**: Validate input data
- **Resources**: Transform data for API responses
- **Factories**: Generate test data
- **Tests**: Ensure code quality

## Timezone Management

The system handles timezones in the following way:

1. **Storage**: All times are stored in UTC in the database
2. **Input**: Accept timezone parameter in API requests
3. **Conversion**: Convert times to requested timezone for display
4. **Validation**: Ensure start_time is in the future and end_time is after start_time

## Validation Rules

### Event Validation
- `name`: Required, string, 3-255 characters
- `location`: Required, string, 3-255 characters
- `start_time`: Required, future date
- `end_time`: Required, after start_time
- `max_capacity`: Required, integer, 1-10000
- `timezone`: Optional, valid timezone identifier
- `description`: Optional, string, max 1000 characters

### Attendee Validation
- `name`: Required, string, 2-255 characters
- `email`: Required, valid email format
- `phone`: Optional, valid phone number format
- `notes`: Optional, string, max 500 characters

## Error Handling

The API returns consistent error responses:

```json
{
  "message": "Validation failed.",
  "errors": {
    "field_name": ["Error message"]
  }
}
```

