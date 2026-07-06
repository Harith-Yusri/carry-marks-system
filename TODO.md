# TODO

## Goal
Seed the database so that each lecturer has **20 students enrolled** across their class groups, while allowing **lecturers to share the same students**.

## Steps
1. Update `database/seeders/UserSeeder.php` to create 20 students per lecturer (3 lecturers => 60 students total) with deterministic id_numbers.
2. Update `database/seeders/StudentEnrollmentSeeder.php` to:
   - find each lecturer’s class groups from `courses.lecturer_id`
   - create a shared pool of 5 students enrolled for every lecturer
   - add 15 unique-to-that-lecturer students per lecturer
3. Update `database/seeders/MarkSeeder.php` to generate marks for every assessment+enrolled student based on assessment `max_marks`.
4. Run `php artisan migrate:fresh --seed` and verify enrollment + FK + mark generation.


