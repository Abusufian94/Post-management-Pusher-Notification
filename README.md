# Laravel Post Management App

A scalable Laravel application demonstrating best practices like eager loading, repository pattern, and service providers for code reusability. Features real-time admin notifications via Echo + Pusher for post/comment creation. Includes server-side DataTables, custom middleware (isAdmin, isUser, activity for ActivityLog), and policy-based permissions for editing/deleting user-owned content.

## Features
- **Real-Time Notifications**: Alerts admins on post/comment creation.
- **Server-Side DataTables**: Efficient, searchable admin tables.
- **Role-Based Access**: Middleware for admin/user filtering; ActivityLog tracking.
- **Authorization Policies**: Users can only edit/delete their own content.
- **Social Login**: Integrated with Laravel Socialite.
- **Admin CRUD**: Full operations for Users, Posts, and Comments.

## Installation
1. Clone the repo:
   ```
   git clone https://github.com/yourusername/laravel-post-management.git
   cd laravel-post-management
   ```
2. Install dependencies:
   ```
   composer install
   npm install && npm run dev
   ```
3. Copy `.env.example` to `.env` and configure (DB, PUSHER_APP_KEY, etc.).
4. Generate app key and migrate:
   ```
   php artisan key:generate
   php artisan migrate
   php artisan db:seed  # Optional: Seed sample data
   ```
5. Run the server:
   ```
   php artisan serve
   ```
6. Access: `/admin/dashboard` (login as admin) or `/login` for users.

## Packages Installed
- **Admin Panel**: `"jeroennoten/laravel-adminlte": "^3.15"`
- **Social Login**: `"laravel/socialite": "^5.23"`
- **Real-Time Notifications**: `"pusher/pusher-php-server": "^7.2"`
- **DataTables**: `"yajra/laravel-datatables-oracle": "^12.6"`

## Database & Migrations
- Tables: `users`, `roles`, `comments`, `posts`, `activity_logs`.
- Run `php artisan migrate` to set up.

## Models
- `User` (with roles relationship)
- `Role`
- `Comment` (belongs to Post/User)
- `Post` (belongs to User, hasMany Comments)
- `ActivityLog` (belongs to User; tracks method, URL, IP, user-agent)

## Authorization Policies
- `CommentPolicy`: Authorizes view/update/delete for own comments.
- `PostPolicy`: Authorizes view/update/delete for own posts.

## Custom Middleware
- `isAdmin`: Filters routes for admin role.
- `isUser`: Filters routes for user role.
- `ActivityLog`: Logs user activity (method, URL, IP, agent).

## Architecture: Services & Repository Pattern
- **Services** (Business Logic/DI):
  - `PostService`, `CommentService` (under `app/Services/`).
  - Providers: `PostServiceProvider`, `CommentServiceProvider` (singleton binding for DI).
- **Repositories** (Admin CRUD Abstraction):
  - Interfaces: `UserInterface`, `PostInterface`, `CommentInterface` (under `app/Repositories/Interfaces/`).
  - Implementations: `UserRepository`, `PostRepository`, `CommentRepository` (under `app/Repositories/`).
  - `RepositoryServiceProvider`: Binds interfaces to repositories.

## Admin CRUD Operations
- **Entities**: Users, Posts, Comments.
- **List**: Yajra server-side DataTables (searchable, paginated).
- **Validation**: Form Requests (e.g., `StorePostRequest`).
- **Controllers**: Constructor-injected repositories; calls repo methods for CRUD.
- Example: `UserController` uses `UserRepository` for index/store/update/destroy.

## Usage
- **Admin**: Manage users/posts/comments via `/admin/*`.
- **User**: Create/view/edit own posts/comments; social login enabled.
- **Real-Time**: Notifications trigger on creation.

## Contributing
1. Fork the repo.
2. Create a feature branch (`git checkout -b feature/amazing-feature`).
3. Commit changes (`git commit -m 'Add amazing feature'`).
4. Push (`git push origin feature/amazing-feature`).
5. Open a Pull Request.

## License
MIT License. See [LICENSE](LICENSE) for details.

---

*Built with Laravel 11+ | Questions? Open an issue!*