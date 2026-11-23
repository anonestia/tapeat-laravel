<?php

// Load Controller
require_once __DIR__ . '/app/Controller/ItemController.php';

// Instantiate Controller and run default index action
$controller = new ItemController();
$controller->index();