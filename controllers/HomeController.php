<?php
namespace Controllers;

use Models\Topic;

class HomeController
{
    public function view(): void
    {
        $filter = isset($_GET['filter']) ? trim((string)$_GET['filter']) : '';

        $topics = Topic::all_with_posts($filter);

        view('home', [
            'topics' => $topics,
            'filter' => $filter,
            'title' => 'Startseite'
        ]);
    }
}