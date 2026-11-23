<?php

require_once __DIR__ . '/../Model/Item.php';

class ItemController {
    public function index(): void {
        // 1. Capture request inputs
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $category = isset($_GET['category']) ? $_GET['category'] : '';

        // 2. Fetch processed data from Model
        $items = Item::getFilteredItems($search, $category);

        // 3. Pass data to View and display HTML
        require_once __DIR__ . '/../View/menu-page.php';
    }
}