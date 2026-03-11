<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Load separated V1 routes
require __DIR__ . '/v1/auth-api.php';
require __DIR__ . '/v1/admin-api.php';
