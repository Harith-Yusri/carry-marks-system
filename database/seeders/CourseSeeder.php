<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            ['CSC402', 'PROGRAMMING I', 'Introduction to basic programming concepts and logic.'],
            ['CSC413', 'INTRODUCTION TO INTERACTIVE MULTIMEDIA', 'Fundamentals of multimedia elements and interactive design.'],
            ['CSC429', 'COMPUTER ORGANIZATION AND ARCHITECTURE', 'Hardware components and system architecture principles.'],
            ['CTU552', 'PHILOSOPHY AND CURRENT ISSUES', 'Study of philosophy and contemporary national/global issues.'],
            ['HBU111', 'NATIONAL KESATRIA I', 'Co-curricular activity focusing on discipline and leadership.'],
            ['ITT400', 'INTRODUCTION TO DATA COMMUNICATION AND NETWORKING', 'Basics of data transmission and network models.'],
            ['MAT406', 'FOUNDATION MATHEMATICS', 'Fundamental mathematical concepts for computer science.'],
            ['CSC404', 'PROGRAMMING II', 'Advanced programming concepts and data structures.'],
            ['CSC520', 'PRINCIPLES OF OPERATING SYSTEMS', 'Core concepts of OS, processes, and memory management.'],
            ['CSC574', 'DYNAMIC WEB APPLICATION DEVELOPMENT', 'Creating interactive and dynamic web applications.'],
            ['HBU121', 'NATIONAL KESATRIA II', 'Continuation of Kesatria co-curricular program.'],
            ['ICT450', 'DATABASE DESIGN AND DEVELOPMENT', 'Principles of relational databases and SQL.'],
            ['MAT421', 'CALCULUS I', 'Limits, derivatives, and integrals for computing applications.'],
            ['STA416', 'APPLIED PROBABILITY AND STATISTICS', 'Statistical methods and probability theory.'],
            ['CSC435', 'OBJECT-ORIENTED PROGRAMMING', 'Paradigm of OOP using classes and objects.'],
            ['CSC510', 'DISCRETE STRUCTURES', 'Mathematical logic, sets, and graph theory.'],
            ['CTU554', 'VALUES AND CIVILIZATION II', 'Understanding ethics and human civilization.'],
            ['HBU131', 'NATIONAL KESATRIA III', 'Advanced level of Kesatria co-curricular program.'],
            ['ITT450', 'INFORMATION AND NETWORK SECURITY', 'Principles of securing data and network infrastructures.'],
            ['ITT501', 'NETCENTRIC FUNDAMENTALS', 'Core concepts of net-centric computing environments.'],
            ['ITT531', 'PRINCIPLES OF NETWORKING', 'In-depth study of network protocols and routing.'],
            ['TAG401', 'INTRODUCTORY ARABIC (LEVEL I)', 'Basic Arabic language skills.'],
            ['ISP542', 'FUNDAMENTALS OF ARTIFICIAL INTELLIGENCE', 'Intro to AI algorithms, search, and logic.'],
            ['ITT545', 'WEB ENGINEERING', 'Methodologies for developing robust web systems.'],
            ['ITT557', 'WEB APPLICATION SECURITY', 'Securing web apps against vulnerabilities.'],
            ['ITT569', 'INTERNET OF THINGS (IOT)', 'Concepts and protocols for IoT devices.'],
            ['ITT588', 'FRONT-END TECHNOLOGY', 'Client-side web development and UI/UX implementation.'],
            ['LCC401', 'ENGLISH FOR MEDIATING TEXTS', 'Professional English reading and comprehension.'],
            ['TAC451', 'INTRODUCTORY ARABIC (LEVEL II)', 'Intermediate Arabic language skills.'],
            ['CSP600', 'PROJECT FORMULATION', 'Formulate research proposals and plan the final year project.'],
            ['ICT602', 'MOBILE TECHNOLOGY AND DEVELOPMENT', 'Learn the development and architecture of mobile applications.'],
            ['ITT550', 'NETWORK DESIGN AND MANAGEMENT', 'Network architecture, design, and enterprise network management.'],
            ['ITT626', 'BACK-END TECHNOLOGY', 'Advanced back-end development, server-side scripting, and APIs.'],
            ['ITT661', 'EMERGENT TECHNOLOGY', 'Explore new and upcoming technological trends in computer science.'],
            ['LCC500', 'ENGLISH FOR WORKPLACE COMMUNICATION', 'Develop professional English communication skills for the workplace.'],
            ['TAC501', 'INTRODUCTORY ARABIC (LEVEL III)', 'Advanced communication skills and vocabulary for Arabic.'],
            ['CSP650', 'PROJECT', 'Execution and final presentation of the Final Year Project.'],
            ['EET699', 'ENGLISH EXIT TEST', 'Standardized English proficiency assessment.'],
            ['ENT600', 'TECHNOLOGY ENTREPRENEURSHIP', 'Fundamentals of starting and managing tech businesses.'],
            ['ICT652', 'ETHICAL, SOCIAL, AND PROFESSIONAL ISSUES IN ICT', 'Professional ethics and legal aspects in IT.'],
            ['ITT420', 'NETWORK AND SYSTEM ADMINISTRATION', 'Practical management of servers and networks.'],
            ['ITT632', 'MOBILE CLOUD COMPUTING', 'Integration of cloud computing into mobile environments.'],
            ['CST688', 'COMPUTING SCIENCE INDUSTRIAL TRAINING', 'Industry internship and practical experience.'],
        ];

        foreach ($courses as $index => [$code, $name, $description]) {
            Course::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'description' => $description,
                    'lecturer_id' => ($index % 3) + 1,
                    'max_marks' => 100,
                ]
            );
        }
    }
}
