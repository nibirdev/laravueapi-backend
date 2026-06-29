<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $tasks = [
            ['title' => 'Learn Laravel Routing', 'status' => 'done', 'priority' => 'high'],
            ['title' => 'Build CRUD API', 'status' => 'done', 'priority' => 'high'],
            ['title' => 'Setup Vue Frontend', 'status' => 'pending', 'priority' => 'medium'],
            ['title' => 'Add Authentication', 'status' => 'pending', 'priority' => 'high'],
            ['title' => 'Write Tests', 'status' => 'pending', 'priority' => 'low'],
            ['title' => 'Deploy to Server', 'status' => 'pending', 'priority' => 'low'],
            ['title' => 'Setup Redis', 'status' => 'pending', 'priority' => 'medium'],
            ['title' => 'Add Rate Limiting', 'status' => 'done', 'priority' => 'medium'],
            ['title' => 'Configure CORS', 'status' => 'done', 'priority' => 'low'],
            ['title' => 'Add Pagination', 'status' => 'pending', 'priority' => 'high'],
            ['title' => 'Optimize Queries', 'status' => 'pending', 'priority' => 'medium'],
            ['title' => 'Setup CI/CD', 'status' => 'pending', 'priority' => 'low'],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
