# Migration Order & Dependency Map

## Urutan Eksekusi

```
000001  create_users_table
          └── password_reset_tokens
          └── sessions
          
         [Spatie migrations via vendor:publish]
          └── create_permission_tables
              ├── permissions
              ├── roles
              ├── model_has_permissions
              ├── model_has_roles
              └── role_has_permissions

000002  create_projects_table
          └── FK: owner_id → users.id

000003  create_project_user_table  (PIVOT)
          ├── FK: project_id → projects.id
          ├── FK: user_id    → users.id
          └── FK: invited_by → users.id (nullable)

000004  create_tasks_table
          ├── FK: project_id  → projects.id
          ├── FK: parent_id   → tasks.id (nullable, self-referential)
          ├── FK: assigned_to → users.id (nullable)
          ├── FK: pic_id      → users.id (nullable)
          └── FK: created_by  → users.id

000005  create_task_comments_table
          ├── FK: task_id   → tasks.id
          ├── FK: user_id   → users.id
          └── FK: parent_id → task_comments.id (nullable, threaded)

000006  create_task_attachments_table
          ├── Polymorphic: attachable (Task | TaskComment)
          └── FK: uploaded_by → users.id

000007  create_time_logs_table
          ├── FK: task_id → tasks.id
          └── FK: user_id → users.id

000008  create_activities_table
          ├── Polymorphic: subject  (any model)
          ├── Polymorphic: causer   (any model, usually User)
          └── FK: project_id → projects.id (nullable)

000009  create_notifications_table
          ├── Polymorphic: notifiable (usually User)
          └── FK: project_id → projects.id (nullable)

000010  create_labels_table
          ├── FK: project_id → projects.id
          └── label_task pivot
              ├── FK: label_id → labels.id
              └── FK: task_id  → tasks.id
```

## Install Steps

```bash
# 1. Install Spatie permission package
composer require spatie/laravel-permission

# 2. Publish Spatie migrations (run BEFORE our migrations)
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# 3. Run all migrations
php artisan migrate

# 4. Seed roles, permissions, and dummy data
php artisan db:seed
```

## ENV Requirements

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=projectms
DB_USERNAME=postgres
DB_PASSWORD=secret
```

## Key Design Decisions

| Decision | Reasoning |
|---|---|
| `softDeletes` on users/projects/tasks | Preserve history, allow restore |
| `nullableMorphs` on activities | Survive subject deletion without FK violation |
| `position` on tasks | Kanban drag-drop ordering without re-ordering entire set |
| `settings` JSON on projects | Extensible config without schema changes |
| `duration_minutes` pre-computed on time_logs | Fast SUM aggregation for reporting |
| Composite indexes on `[project_id, status]` | Primary Kanban query pattern |
