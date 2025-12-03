<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('hello', function () {
    return view('hello');
});

Route::get('hello/today', function () {
    return view('today');
});

Route::post('test', function () {
    return date('Y-m-d H:i:s');
});


// Example 1: Basic Route Parameter, {name} is a route parameter — it captures part of the URL and passes it into your function.
Route::get('/hello/{name}', function ($name) {
    return "Hello, $name!";
});

// Example 2: Multiple Route Parameters
Route::get('/order/{user}/{id}', function ($user, $id) {
    return "User: $user ordered item #$id";
});

// Example 3: Optional Route Parameter
Route::get('/greet/{name?}', function ($name = 'Guest') {
    return "Hello, $name!";
});

// Example 4: Route Parameter with Regular Expression Constraint
// The route will only match if 'id' consists of digits only.
Route::get('/user/{id}', function ($id) {
    return "User ID: $id";
})->where('id', '[0-9]+');

// Example 5: Named Routes
// You can generate a URL to this route using route('dashboard')
Route::get('/super/secret/dashboard', function () {
    return "Welcome to your dashboard!";
})->name('dashboard');

Route::get('/go-home', function () {
    // This generates the URL for the named route 'dashboard'
    $url = route('dashboard');

    return "<a href='$url'>Redirect to Dashboard</a>";
});

// Example 6: Returning JSON Responses. If you return an array, Laravel automatically converts it to JSON.
Route::get('/status', function () {
    return [
        'status' => 'ok',
        'time'   => now(),
    ];
});


// Example 7: Redirecting to Another Route
Route::get('/start', function () {
    return redirect('/finish');
});
Route::get('/finish', function () {
    return "You've reached the finish line!";
});

// Example 8: Grouping Routes Under a Common URL Prefix
Route::prefix('admin')->group(function () {
    Route::get('/users', function () {
        return "Admin Users Page";
    });

    Route::get('/settings', function () {
        return "Admin Settings Page";
    });
});

// Example 9: Applying Middleware to a Group
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return "Your Profile";
    });

    Route::get('/account', function () {
        return "Your Account";
    });
});


/* 
    Using views with examples 
*/


// Example 1: Passing Data to a View
// You can pass data from the route into the view by sending an array as the second argument to view()
Route::get('/welcome-page', function () {
    return view('welcome-page', [
        'name' => 'Sheldon'
    ]);
});

// Example 2: Passing Multiple Variables to a View
Route::get('/profile', function () {
    return view('profile', [
        'username' => 'sheldon',
        'age' => 40,
        'city' => 'Singapore'
    ]);
});

// Example 3: Using Control Structures in a View (If Statements)
Route::get('/sale', function() {
    return view('sale', [
        'isOnSale' => true,
        'product' => 'MacBook Pro',
    ]);
});

// Example 4: Looping Through Data in a View (@foreach)
Route::get('/products', function () {
    return view('products', [
        'items' => [
            'Laptop', 'Smartphone', 'Headphone', 'Camera'
        ]
    ]);
});

// Example 5: Passing an Associative Array (Key-Value Data) to a View
Route::get('/user-info', function () {
    return view('user-info', [
        'user' => [
            'name' => 'Sheldon',
            'age' => 38,
            'occupation' => 'Software Engineer'
        ]
    ]);
});