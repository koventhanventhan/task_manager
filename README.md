# Internal Task Manager (Laravel 12)

An internal team Task Manager built with **Laravel 12**, **PHP 8.2+**, **MySQL**, and **Tailwind CSS** Blade views.

## Features Implemented

- **Authentication & Dashboard**
  - Registration with name (max 100), unique email, password (min 8, confirmed), and optional UAE phone (`05XXXXXXXX` regex validation).
  - Automatic login after registration and redirect to the dashboard.
  - Login/Logout with clear credential errors and old email retention.
  - Auth-protected routes with guest redirect to login.
  - Dashboard displaying **My Projects**, **Tasks Assigned to Me**, and **My Open Tasks**.
- **Database, Foreign Keys & Eloquent Relationships**
  - Tables: `users`, `projects`, `tasks` (with `softDeletes`), `tags`, and `tag_task` (unique `task_id` + `tag_id` pair).
  - Deleting a project cascades and deletes its tasks (`ON DELETE CASCADE`).
  - Deleting a user sets `assigned_to` to `NULL` on their assigned tasks (`ON DELETE SET NULL`).
  - Defined relationships: `User::projects()`, `Project::owner()`, `Project::tasks()`, `Task::project()`, `Task::assignee()`, `User::assignedTasks()`, `Task::tags()`, `Tag::tasks()`, and `User::tasks()` (`hasManyThrough`).
  - `Model::preventLazyLoading()` enabled outside production and eager loading (`with`, `withCount`) used across list and detail pages.
- **CRUD & Authorization**
  - **Projects (Owner only):** Paginated list (10/page) with `tasks_count` and `done_tasks_count`, create/edit validation (`name` max 150, `deadline` today or later), show page with status filter, and delete with confirmation modal.
  - **Tasks (Nested under Projects):** `/projects/{project}/tasks`, assignee dropdown, tag checkboxes synced via `$task->tags()->sync()`, Form Request validation, and a **My Tasks** page with status, priority, and title search filters.
  - **Policies:** `ProjectPolicy` and `TaskPolicy` enforce that only project owners can edit/delete projects and tasks, assignees can view their tasks and update only their status, and unauthorized users receive a **403 Forbidden** response.
  - **Tags:** Simple CRUD accessible to any logged-in user.

## Tag Deletion Behavior

When a tag attached to one or more tasks is deleted, it is **detached from those tasks while the tasks themselves are preserved**.

- **How it works:** In the `tag_task` pivot table migration, `tag_id` defines a foreign key with `->constrained()->cascadeOnDelete()`.
- **Why this choice was made:** Tags are shared labels across the team (e.g., `Urgent`, `Bug`). Removing an obsolete label should never delete or break active work items (`tasks`); detaching the pivot rows keeps all task histories intact while maintaining referential integrity.

## Setup Instructions

1. **Clone the repository & install dependencies:**
   ```bash
   git clone https://github.com/koventhanventhan/task_manager.git
   cd task_manager
   composer install
   npm install
   npm run build
   ```
2. **Create `.env` and generate application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Ensure `.env` points to your local MySQL database (`task_manager`):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_manager
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. **Create the MySQL database & run migrations + seeder:**
   ```sql
   CREATE DATABASE task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   ```bash
   php artisan migrate:fresh --seed
   ```
   The seeder creates **3 users**, **5 projects**, **30 tasks**, and **6 tags** with random tags attached to tasks.
4. **Start the application:**
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000`.

## Test Login Credentials

| Role | Name | Email | Password |
| --- | --- | --- | --- |
| Primary Test User | Test User | `test@example.com` | `password` |
| Teammate | Sara Ahmed | `sara@example.com` | `password` |
| Teammate | Omar Hassan | `omar@example.com` | `password` |

## Running Automated Tests

```bash
php artisan test
```
Tests run against an in-memory SQLite database with foreign key constraints enabled (configured in `phpunit.xml`), so your seeded MySQL database remains untouched.
