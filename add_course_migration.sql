-- Migration to add course field and rename username to student_id
-- Run this if you have an existing database

-- Step 1: Add course column
ALTER TABLE users ADD COLUMN course ENUM('BSIT', 'BSBA', 'BSED') NULL AFTER password;

-- Step 2: Rename username to student_id (if needed)
-- Note: This will fail if you have existing data. Use the alternative approach below.
-- ALTER TABLE users CHANGE username student_id VARCHAR(20) UNIQUE NOT NULL;

-- Alternative approach for existing databases:
-- 1. Add new student_id column
-- ALTER TABLE users ADD COLUMN student_id VARCHAR(20) UNIQUE NULL AFTER id;
-- 2. Copy data from username to student_id (you'll need to format existing usernames)
-- UPDATE users SET student_id = username WHERE role = 'student';
-- 3. Drop the old username column
-- ALTER TABLE users DROP COLUMN username;
-- 4. Make student_id NOT NULL
-- ALTER TABLE users MODIFY COLUMN student_id VARCHAR(20) UNIQUE NOT NULL;

-- Update existing student records with default course (optional)
-- UPDATE users SET course = 'BSIT' WHERE role = 'student' AND course IS NULL;