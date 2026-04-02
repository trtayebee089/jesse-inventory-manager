# CLAUDE.md

## Project Overview
Build a simple inventory sync web app using **Laravel + Vue.js**.

The app will:
- authenticate users with **email + password**
- support **remember me**
- have **2 roles**:
  - `admin`
  - `user`
- allow admins to:
  - create/update/delete users
  - view all synced inventory data
  - search/filter inventory data by:
    - style
    - color
    - roll_lot
- allow normal users to:
  - log in
  - view all synced inventory data
  - use search/filter on inventory data
  - no user management access
- fetch inventory files from an **FTP account**
- client uploads **Excel/CSV files every hour**
- app checks FTP on a schedule via **cron**
- imported files may contain repeated SKUs across files
- latest file data should overwrite old qty values for the same SKU
- app must track imported files and avoid duplicate processing when possible

---

## Core Business Logic
### File Sync Rules
- Files are uploaded to FTP regularly.
- App should check FTP every hour.
- Download new files to local storage temporarily.
- Parse CSV/XLSX files.
- For each row:
  - identify by `sku`
  - latest imported file should define the newest quantity
- If SKU already exists in database:
  - update qty and related fields
- If SKU does not exist:
  - create new record
- If the same file is encountered again:
  - do not reprocess if already imported
- Keep import logs for:
  - filename
  - source path
  - file modified time
  - import status
  - imported row count
  - failed row count
  - error message if any

### Example
If old file contains:
- SKU-1 => 10
- SKU-2 => 12

and later file contains:
- SKU-1 => 7
- SKU-2 => 3
- SKU-4 => 21

then database should end up with latest values:
- SKU-1 => 7
- SKU-2 => 3
- SKU-4 => 21

---

## Recommended Tech Stack
### Backend
- Laravel
- Laravel Sanctum for SPA auth
- Spatie Laravel Permission for roles
- Laravel Excel for Excel/CSV parsing
- Laravel Scheduler + Cron for hourly sync
- Flysystem FTP adapter for FTP access

### Frontend
- Vue 3
- Vite
- Vue Router
- Pinia
- Axios
- Tailwind CSS
- PrimeVue or simple Tailwind table components for filters/table UI

### Database
- MySQL

---

## Main Modules
### 1. Authentication
Implement:
- login with email/password
- remember me
- logout
- protected routes
- role-aware navigation
- unauthorized users should be blocked from admin pages

### 2. User Management (Admin Only)
Admin can:
- list users
- create user
- edit user
- delete user
- assign role (`admin` or `user`)
- search users by name/email if needed

### 3. Inventory Data
Fields should support at minimum:
- sku
- qty
- style
- color
- roll_lot
- source_file_id
- last_synced_at
- timestamps

Admin and user can:
- view paginated table
- search/filter by:
  - sku
  - style
  - color
  - roll_lot

### 4. FTP Import System
Create:
- FTP service class
- import command
- scheduled task
- file parser service
- row validator
- import logs
- duplicate protection

### 5. Admin Monitoring
Admin can see:
- latest sync status
- imported files list
- failed imports
- row counts
- last sync time

---

## Database Design
Create tables similar to below.

### users
- id
- name
- email
- password
- remember_token
- timestamps

### roles/permissions
Use Spatie package tables

### inventory_items
- id
- sku (unique)
- qty
- style (nullable)
- color (nullable)
- roll_lot (nullable)
- source_file_id (nullable, foreign key)
- last_synced_at
- timestamps

### import_files
- id
- filename
- remote_path
- file_hash (nullable)
- last_modified_at (nullable)
- status (`pending`, `processing`, `completed`, `failed`)
- total_rows default 0
- success_rows default 0
- failed_rows default 0
- error_message nullable
- processed_at nullable
- timestamps

### import_file_rows (optional but recommended)
- id
- import_file_id
- sku
- qty
- style nullable
- color nullable
- roll_lot nullable
- row_status
- error_message nullable
- timestamps

---

## API Requirements
Build clean API endpoints for SPA usage.

### Auth
- POST `/api/login`
- POST `/api/logout`
- GET `/api/me`

### Admin User Management
- GET `/api/admin/users`
- POST `/api/admin/users`
- PUT `/api/admin/users/{id}`
- DELETE `/api/admin/users/{id}`

### Inventory
- GET `/api/inventory`
  - filters:
    - `sku`
    - `style`
    - `color`
    - `roll_lot`
    - pagination

### Import Logs
- GET `/api/admin/import-files`
- GET `/api/admin/import-files/{id}`

---

## Authorization Rules
### admin
Can:
- manage users
- see inventory
- see import logs
- run manual sync if implemented

### user
Can:
- see inventory only
- cannot manage users
- cannot access import logs unless explicitly allowed

Use policies, middleware, or role middleware consistently.

---

## Import Logic Requirements
When importing files:
1. Connect to FTP
2. List files in target directory
3. Compare against already imported files
4. Only process new or changed files
5. Read rows safely
6. Normalize headers
7. Validate required fields:
   - sku required
   - qty required and numeric
8. Upsert records into `inventory_items`
9. Link imported data to `import_files`
10. Save logs and errors
11. Mark file as completed/failed

### Upsert Rule
Use `sku` as the unique key.
For duplicate SKUs in a newer file:
- newest imported row wins

If needed, assume file order by:
- FTP file modified time ascending
- later file overrides earlier file

---

## Command and Scheduler
Create an Artisan command like:
- `php artisan inventory:sync-ftp`

Scheduler:
- run hourly

Server cron:
```bash
* * * * * php /path-to-project/artisan schedule:run >> /dev/null 2>&1