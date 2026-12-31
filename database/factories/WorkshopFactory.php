<?php

namespace Database\Factories;

use App\Models\Workshop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Workshop>
 */
class WorkshopFactory extends Factory
{
    /**
     * Realistic sample workshops (title, category, description).
     * The factory goes through them in order, so seeded titles do not repeat.
     *
     * @var list<array{title: string, category: string, description: string}>
     */
    private const SAMPLE_WORKSHOPS = [
        ['title' => 'Laravel MVC Web Development Bootcamp', 'category' => 'Web Development', 'description' => 'A hands-on introduction to building web applications with Laravel, covering routing, controllers, Blade templates and Eloquent models.'],
        ['title' => 'UI/UX Design Fundamentals with Figma', 'category' => 'UI/UX Design', 'description' => 'Learn wireframing, interactive prototyping and user research techniques to design clear and usable interfaces in Figma.'],
        ['title' => 'Cybersecurity and Network Defense Basics', 'category' => 'Cybersecurity', 'description' => 'Understand common web vulnerabilities, basic penetration testing and practical steps to secure networks and web applications.'],
        ['title' => 'Data Analysis with Python and Pandas', 'category' => 'Data Science', 'description' => 'Clean, explore and visualize real datasets using Python, Pandas and Matplotlib through guided practical exercises.'],
        ['title' => 'Responsive Websites with HTML, CSS and Bootstrap', 'category' => 'Web Development', 'description' => 'Build modern responsive pages that work on phones, tablets and desktops using semantic HTML, CSS and the Bootstrap grid.'],
        ['title' => 'Designing Mobile App Interfaces', 'category' => 'UI/UX Design', 'description' => 'Explore mobile design patterns, navigation, typography and color, then design a complete app screen flow from scratch.'],
        ['title' => 'Ethical Hacking: Web Application Security', 'category' => 'Cybersecurity', 'description' => 'Practice finding and fixing SQL injection, XSS and CSRF vulnerabilities in a safe lab environment.'],
        ['title' => 'Introduction to Machine Learning', 'category' => 'Data Science', 'description' => 'Learn the core ideas of supervised learning and build your first prediction models using scikit-learn.'],
        ['title' => 'JavaScript Essentials for Beginners', 'category' => 'Web Development', 'description' => 'Learn variables, functions, events and DOM manipulation to make web pages interactive with modern JavaScript.'],
        ['title' => 'User Research and Usability Testing', 'category' => 'UI/UX Design', 'description' => 'Plan interviews, run usability tests and turn user feedback into clear design improvements.'],
        ['title' => 'Linux Security and System Hardening', 'category' => 'Cybersecurity', 'description' => 'Secure Linux servers by managing users and permissions, configuring firewalls and monitoring system logs.'],
        ['title' => 'SQL for Data Analysis', 'category' => 'Data Science', 'description' => 'Write SQL queries to filter, join and summarize data, and answer real business questions from a database.'],
        ['title' => 'Git and GitHub for Team Projects', 'category' => 'Web Development', 'description' => 'Use branches, pull requests and merge conflict resolution to collaborate smoothly on group software projects.'],
        ['title' => 'Design Systems and Visual Branding', 'category' => 'UI/UX Design', 'description' => 'Create reusable components, color palettes and typography rules that keep a product consistent across all screens.'],
        ['title' => 'Digital Forensics Fundamentals', 'category' => 'Cybersecurity', 'description' => 'Learn how investigators collect, preserve and analyze digital evidence from computers and mobile devices.'],
        ['title' => 'Data Visualization with Power BI', 'category' => 'Data Science', 'description' => 'Turn raw data into interactive dashboards and reports that communicate insights clearly to decision makers.'],
        ['title' => 'Building REST APIs with Laravel', 'category' => 'Web Development', 'description' => 'Design and build RESTful endpoints, return JSON responses and test them using Postman.'],
        ['title' => 'Accessibility in Web Design', 'category' => 'UI/UX Design', 'description' => 'Design inclusive interfaces that follow accessibility guidelines for color contrast, keyboard navigation and screen readers.'],
        ['title' => 'Cloud Security Essentials', 'category' => 'Cybersecurity', 'description' => 'Understand identity management, encryption and secure configuration for applications hosted in the cloud.'],
        ['title' => 'Statistics for Data Science', 'category' => 'Data Science', 'description' => 'Review probability, distributions and hypothesis testing, and apply them to make data-driven decisions.'],
    ];

    /**
     * Realistic trainer names.
     *
     * @var list<string>
     */
    private const TRAINERS = [
        'Dr. Ahmad Al-Khatib', 'Eng. Sara Mansour', 'Eng. Tariq Haddad', 'Dr. Layla Omari',
        'Dr. Omar Al-Zoubi', 'Eng. Rania Khalil', 'Dr. Hasan Al-Masri', 'Eng. Noor Al-Hassan',
        'Dr. Khaled Shdeifat', 'Eng. Dana Al-Rawashdeh', 'Dr. Yousef Bani Hani', 'Eng. Hala Al-Momani',
    ];

    /** Position in SAMPLE_WORKSHOPS for the next workshop. */
    private static int $nextSample = 0;

    public function definition(): array
    {
        $sample = self::SAMPLE_WORKSHOPS[self::$nextSample++ % count(self::SAMPLE_WORKSHOPS)];
        $location = fake()->randomElement(array_keys(Workshop::locations()));

        return [
            'title' => $sample['title'],
            'category' => $sample['category'],
            'trainer' => fake()->randomElement(self::TRAINERS),
            'date' => fake()->dateTimeBetween('+1 week', '+3 months')->format('Y-m-d'),
            // Never more seats than the chosen room allows (labs 25, halls 50)
            'seats' => fake()->numberBetween(0, Workshop::maxSeatsFor($location)),
            'location' => $location,
            'description' => $sample['description'],
        ];
    }
}
