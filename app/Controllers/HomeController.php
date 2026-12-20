<?php
declare(strict_types=1);

class HomeController
{
    public function index(): void
    {
        $tourModel = new Tour();
        $searchInput = $_GET['q'] ?? '';
        $searchQuery = is_string($searchInput) ? trim($searchInput) : '';
        $featuredTours = $searchQuery === '' ? $tourModel->getFeatured(3) : [];
        $searchResults = $searchQuery !== '' ? $tourModel->search($searchQuery) : [];

        render('home/index', [
            'title' => 'Trang chủ',
            'activePage' => 'home',
            'featuredTours' => $featuredTours,
            'searchQuery' => $searchQuery,
            'searchResults' => $searchResults,
        ]);
    }

    public function locations(): void
    {
        render('locations/index', [
            'title' => 'Địa điểm nổi bật',
            'activePage' => 'locations',
            'searchQuery' => '',
        ]);
    }
}