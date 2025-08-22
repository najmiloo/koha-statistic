<?php

// app/Http/Controllers/StatisticsController.php
namespace App\Http\Controllers;

use Inertia\Inertia;

class StatisticsController extends Controller
{
    public function index()
    {
        $data = [
            // 📊 Bar Chart (Top 5 Borrowed Categories)
            'topCategories' => [
                ['category' => 'Fiction', 'count' => 250],
                ['category' => 'Science', 'count' => 180],
                ['category' => 'History', 'count' => 100],
                ['category' => 'Comics', 'count' => 70],
                ['category' => 'Technology', 'count' => 45],
            ],

            // 🥧 Pie Chart (Borrowings by Item Type)
            'itemTypes' => [
                ['type' => 'Books', 'value' => 400],
                ['type' => 'Magazines', 'value' => 120],
                ['type' => 'DVDs', 'value' => 80],
                ['type' => 'eBooks', 'value' => 200],
            ],

            // 📈 Line Chart (Monthly Borrowings)
            'monthlyBorrowings' => [
                ['month' => 'Jan', 'borrowed' => 120],
                ['month' => 'Feb', 'borrowed' => 150],
                ['month' => 'Mar', 'borrowed' => 130],
                ['month' => 'Apr', 'borrowed' => 170],
                ['month' => 'May', 'borrowed' => 200],
                ['month' => 'Jun', 'borrowed' => 160],
                ['month' => 'Jul', 'borrowed' => 180],
                ['month' => 'Aug', 'borrowed' => 140],
                ['month' => 'Sep', 'borrowed' => 190],
                ['month' => 'Oct', 'borrowed' => 210],
                ['month' => 'Nov', 'borrowed' => 170],
                ['month' => 'Dec', 'borrowed' => 220],
            ],

            // 📉 Histogram (Borrowing Frequency per Patron)
            'borrowingFrequency' => [
                ['range' => '1 book', 'count' => 50],
                ['range' => '2–5 books', 'count' => 120],
                ['range' => '6–10 books', 'count' => 80],
                ['range' => '11–20 books', 'count' => 40],
                ['range' => '21+ books', 'count' => 10],
            ],
        ];

        return Inertia::render('Index', [
            'stats' => $data
        ]);
    }
}

