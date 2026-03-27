# Laravel Blog API Documentation

## Overview
A robust RESTful API for a blog application built with Laravel and JWT authentication.

## Base URL
```
http://your-domain.com/api
```

## Authentication
The API uses JWT (JSON Web Tokens) for authentication. Include the token in the Authorization header:
```
Authorization: Bearer <your_token>
```

---

## Endpoints

### Authentication

#### Register User
```http
POST /api/auth/register
```

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "email_verified_at": null,
            "created_at": "2024-01-01T00:00:00.000000Z",
            "updated_at": "2024-01-01T00:00:00.000000Z"
        },
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
        "token_type": "Bearer",
        "expires_in": 3600
    }
}
```

#### Login User
```http
POST /api/auth/login
```

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Successfully logged in",
    "data": {
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
        "token_type": "Bearer",
        "expires_in": 3600,
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        }
    }
}
```

#### Logout User
```http
POST /api/auth/logout
```
*Requires authentication*

**Response (200):**
```json
{
    "success": true,
    "message": "Successfully logged out"
}
```

#### Refresh Token
```http
POST /api/auth/refresh
```
*Requires authentication*

**Response (200):**
```json
{
    "success": true,
    "message": "Successfully logged in",
    "data": {
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
        "token_type": "Bearer",
        "expires_in": 3600,
        "user": {...}
    }
}
```

#### Get User Profile
```http
GET /api/auth/profile
```
*Requires authentication*

**Response (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "email_verified_at": null,
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z",
        "posts": [...],
        "comments": [...]
    }
}
```

#### Update User Profile
```http
PUT /api/auth/profile
```
*Requires authentication*

**Request Body:**
```json
{
    "name": "John Updated",
    "email": "john.updated@example.com",
    "password": "newpassword123",
    "password_confirmation": "newpassword123"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Profile updated successfully",
    "data": {...}
}
```

---

### Posts

#### List All Posts
```http
GET /api/posts
```

**Query Parameters:**
- `search` - Search in title and body
- `tag` - Filter by tag slug
- `user_id` - Filter by user ID
- `published` - Filter by published status (true/false)
- `sort_by` - Sort field (created_at, title, views, comments_count)
- `sort_order` - Sort order (asc, desc)
- `page` - Page number for pagination

**Response (200):**
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "title": "Getting Started with Laravel",
                "slug": "getting-started-with-laravel",
                "body": "Laravel is a PHP framework...",
                "views": 150,
                "published_at": "2024-01-01T00:00:00.000000Z",
                "created_at": "2024-01-01T00:00:00.000000Z",
                "updated_at": "2024-01-01T00:00:00.000000Z",
                "user": {...},
                "tags": [...],
                "comments": [...],
                "comments_count": 5
            }
        ],
        "first_page_url": "http://your-domain.com/api/posts?page=1",
        "from": 1,
        "last_page": 5,
        "last_page_url": "http://your-domain.com/api/posts?page=5",
        "next_page_url": "http://your-domain.com/api/posts?page=2",
        "path": "http://your-domain.com/api/posts",
        "per_page": 15,
        "prev_page_url": null,
        "to": 15,
        "total": 50
    }
}
```

#### Get Single Post
```http
GET /api/posts/{id}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "Getting Started with Laravel",
        "slug": "getting-started-with-laravel",
        "body": "Laravel is a PHP framework...",
        "views": 151,
        "published_at": "2024-01-01T00:00:00.000000Z",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z",
        "user": {...},
        "tags": [...],
        "comments": [...]
    }
}
```

#### Create Post
```http
POST /api/posts
```
*Requires authentication*

**Request Body:**
```json
{
    "title": "My New Post",
    "body": "This is the content of my new post.",
    "tags": [1, 2, 3],
    "published_at": "2024-01-01T00:00:00.000000Z"
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "Post created successfully",
    "data": {...}
}
```

#### Update Post
```http
PUT /api/posts/{id}
```
*Requires authentication (owner only)*

**Request Body:**
```json
{
    "title": "Updated Title",
    "body": "Updated content.",
    "tags": [1, 2],
    "published_at": "2024-01-01T00:00:00.000000Z"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Post updated successfully",
    "data": {...}
}
```

#### Delete Post
```http
DELETE /api/posts/{id}
```
*Requires authentication (owner only)*

**Response (200):**
```json
{
    "success": true,
    "message": "Post deleted successfully"
}
```

#### Get User's Posts
```http
GET /api/user/posts
```
*Requires authentication*

**Response (200):**
```json
{
    "success": true,
    "data": {...}
}
```

#### Get Popular Posts
```http
GET /api/posts/popular?limit=10
```

**Response (200):**
```json
{
    "success": true,
    "data": [...]
}
```

#### Get Recent Posts
```http
GET /api/posts/recent?limit=10
```

**Response (200):**
```json
{
    "success": true,
    "data": [...]
}
```

#### Publish Post
```http
POST /api/posts/{id}/publish
```
*Requires authentication (owner only)*

**Response (200):**
```json
{
    "success": true,
    "message": "Post published successfully",
    "data": {...}
}
```

#### Unpublish Post
```http
POST /api/posts/{id}/unpublish
```
*Requires authentication (owner only)*

**Response (200):**
```json
{
    "success": true,
    "message": "Post unpublished successfully",
    "data": {...}
}
```

---

### Comments

#### List Comments for Post
```http
GET /api/posts/{post_id}/comments
```

**Response (200):**
```json
{
    "success": true,
    "data": {...}
}
```

#### Get Single Comment
```http
GET /api/posts/{post_id}/comments/{comment_id}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "body": "Great post!",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z",
        "user": {...}
    }
}
```

#### Create Comment
```http
POST /api/posts/{post_id}/comments
```
*Requires authentication*

**Request Body:**
```json
{
    "body": "This is a comment on the post."
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "Comment created successfully",
    "data": {...}
}
```

#### Update Comment
```http
PUT /api/posts/{post_id}/comments/{comment_id}
```
*Requires authentication (owner only)*

**Request Body:**
```json
{
    "body": "Updated comment text."
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Comment updated successfully",
    "data": {...}
}
```

#### Delete Comment
```http
DELETE /api/posts/{post_id}/comments/{comment_id}
```
*Requires authentication (owner only)*

**Response (200):**
```json
{
    "success": true,
    "message": "Comment deleted successfully"
}
```

#### Get User's Comments
```http
GET /api/user/comments
```
*Requires authentication*

**Response (200):**
```json
{
    "success": true,
    "data": {...}
}
```

---

### Tags

#### List All Tags
```http
GET /api/tags
```

**Query Parameters:**
- `search` - Search by name
- `sort_by` - Sort field (name, posts_count)
- `sort_order` - Sort order (asc, desc)

**Response (200):**
```json
{
    "success": true,
    "data": {...}
}
```

#### Get Single Tag
```http
GET /api/tags/{id}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Laravel",
        "slug": "laravel",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z",
        "posts_count": 10,
        "posts": [...]
    }
}
```

#### Create Tag
```http
POST /api/tags
```
*Requires authentication*

**Request Body:**
```json
{
    "name": "New Tag"
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "Tag created successfully",
    "data": {...}
}
```

#### Update Tag
```http
PUT /api/tags/{id}
```
*Requires authentication*

**Request Body:**
```json
{
    "name": "Updated Tag"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Tag updated successfully",
    "data": {...}
}
```

#### Delete Tag
```http
DELETE /api/tags/{id}
```
*Requires authentication*

**Response (200):**
```json
{
    "success": true,
    "message": "Tag deleted successfully"
}
```

#### Get Popular Tags
```http
GET /api/tags/popular?limit=10
```

**Response (200):**
```json
{
    "success": true,
    "data": [...]
}
```

---

## Error Responses

### Validation Error (422)
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "title": ["The title field is required."],
        "email": ["The email has already been taken."]
    }
}
```

### Unauthorized (401)
```json
{
    "message": "Unauthenticated."
}
```

### Forbidden (403)
```json
{
    "success": false,
    "message": "Unauthorized"
}
```

### Not Found (404)
```json
{
    "message": "No query results for model [App\\Models\\Post] 999"
}
```

---

## Setup Instructions

1. **Install dependencies:**
```bash
composer install
```

2. **Configure environment:**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Configure database in .env:**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_blog
DB_USERNAME=root
DB_PASSWORD=
```

4. **Run migrations:**
```bash
php artisan migrate
```

5. **Seed database (optional):**
```bash
php artisan db:seed
```

6. **Generate JWT secret:**
```bash
php artisan jwt:secret
```

7. **Start server:**
```bash
php artisan serve
```

---

## Testing with Sample Data

After running the seeder, you can test with these credentials:

**Admin User:**
- Email: admin@example.com
- Password: password

**Regular Users:**
- Email: john@example.com
- Password: password

- Email: jane@example.com
- Password: password

---

## Features

- ✅ JWT Authentication (Register, Login, Logout, Refresh)
- ✅ User Profile Management
- ✅ CRUD Operations for Posts, Comments, and Tags
- ✅ Pagination Support
- ✅ Search and Filter Functionality
- ✅ Tag-based Filtering
- ✅ User-specific Content
- ✅ Publish/Unpublish Posts
- ✅ View Count Tracking
- ✅ Soft Deletes for Posts
- ✅ Relationship Loading (Eager Loading)
- ✅ Input Validation
- ✅ Error Handling
- ✅ CORS Support
