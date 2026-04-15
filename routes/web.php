<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\BasicController;
use App\Http\Controllers\ParameterController;
use App\Http\Controllers\ViewController;
use App\Http\Controllers\MiddlewareController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//Basic Routing in laravel
Route::get('/', function () {
    return 'Hello World';
});

Route::get('/name/{id}',function($id){
    return "Hello". $id;
});

//Parameter based routing
//simple routing 
Route::get('/hello/{name}',function($name){
    return "Hello ". $name;
});
//Optional Routing
Route::get('/hi/{name?}', function ($name = 'Guest') {
    return "hi " . $name;
});
//Multiple routing
Route::get('/user/{id}/{name}', function ($id, $name) {
    return "User ID: $id, Name: $name";
});
//Parameter with validation
Route::get('/product/{id}', function ($id) {
    return "Product ID: " . $id;
})->where('id', '[0-9]+');

//View Routes
Route::get('/product',function(){
    return view('welcome');
});
//Passing data
Route::get('/passingdata',function(){
    return view('data',['name'=>'hardik']);
});
//passing multiple data
Route::get('multipledata',function(){
    return view('multipledata',['name'=>'hardik', 'age'=>'18']);
});
//passing data through compace and loop
Route::get('/compact',function(){
    $students=['a','b','c','d','e'];
    return view('compact',compact('students'));
});
//Attach custom header
Route::get('/header1',function(){
    return response('header added')->header('X-App-Name','Hardik');
});
//Attach multiple header
Route::get('/multipleheader',function(){
    return response('Multiple header')->header('X-App-Name','abc')->header('X-version','1,0');
});
Route::get('/setcookie',function(){
    return response('Cookie Set')->cookie('username','hardik');
});
Route::get('/getcookie', function (Request $request) {
    $name = $request->cookie('username');
    return $name;
});
//Cookie+Header
Route::get('/login', function () {
    return response()->json([
        'message' => 'Login Successful'
    ])
    ->header('X-Auth', 'Token123')
    ->cookie('token', 'abc123', 60);
})->name('login');
//Secure cookies
Route::get('/securecookie', function () {
    return response("Secure Cookie")
        ->cookie('secure_data', '12345', 60, null, null, true, true);
});
//Basic JSON Response
Route::get('/api/user',function(){
    $name=([
        'name'=>'hardik', 'age'=>21
    ]);
    return response($name);
});
//Basic JSON Response with status code
Route::get('/api/user1',function(){
    return response()->json([
        'name'=>'Hardik',
        'age'=>22
    ],201);
});
//Redirect Route
Route::get('/redirect',function(){
    return redirect('/api/user');
});
//Named Route and Redirect to named route
Route::get('/dashboard', function () {
    return "Dashboard Page";
})->name('dashboard');

Route::get('/go-dashboard', function () {
    return redirect()->route('dashboard');
});
//UNIT-3
//Basic controller method
Route::get('/basiccontroller',[BasicController::class,'show']);
//parameterized controller
Route::get('/parametercontroller/{id}',[ParameterController::class,'show']);
//Controller Returning view
Route::get('/viewcontroller/{name}',[ViewController::class,'show']);
//Middleware Route
Route::get('/middleware',[MiddlewareController::class,'show']);

//Age Check Route
Route::get('/checkage/{age}', function($age) {
    return "Access Granted! Your age is: " . $age;
})->middleware('AgeCheck');

// Login Page
Route::get('/login', function () {
    return "Login Page (simulate login using /do-login)";
});

// Simulate Login
Route::get('/do-login', function (Request $request) {
    $request->session()->put('user', 'Hardik');
    return "Logged In Successfully";
});

// Dashboard (Protected)
Route::get('/dashboard', function () {
    return "Welcome to Dashboard";
})->middleware('check.login');

// Logout
Route::get('/logout', function (Request $request) {
    $request->session()->forget('user');
    return "Logged Out";
});
//Template inheritence route 
Route::get('/template', function () {
    return view('home');
});
//Named Routes
Route::get('/home',function(){
    return "Home Page";
})->name('home');
//Route with url generation
Route::get('/dashboard', function () {
    return "Dashboard";
})->name('dashboard');

Route::get('/test', function () {
    return route('dashboard');
});
//Redirect to named routes
Route::get('/namedredirect',function(){
    return redirect()->route('dashboard');
});
//Secure Routes Pending
//Parameter Constraints
Route::get('/pc/{id}',function($id){
    return "Hello". $id;
})->where('id','[0-9]+');
//Multiple paramaeter constraints
Route::get('/user/{name}/{age}', function ($name, $age) {
    return "Name: $name, Age: $age";
})->where([
    'name' => '[A-Za-z]+',
    'age' => '[0-9]+'
]);
//Route group with middleware
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return "Dashboard";
    });
    Route::get('/profile', function () {
        return "Profile";
    });
});
//Route Prefixing
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return "Admin Dashboard";
    });
    Route::get('/users', function () {
        return "Admin Users";
    });
});
//Domain Routing
Route::domain('admin.test')->group(function () {
    Route::get('/', function () {
        return "Admin Dashboard";
    });
});
//Multiple domains
Route::domain('admin.test')->group(function () {
    Route::get('/', fn() => "Admin Panel");
});

Route::domain('user.test')->group(function () {
    Route::get('/', fn() => "User Panel");
});
//Get Current URL
Route::get('/current', function () {
    return "Current URL: " . url()->current();
});
//Get full url
Route::get('/fullurl', function () {
    return "full URL: " . url()->full();
});
//Generate url of a route
Route::get('/tempurl',function(){
    return 'testing';
});
Route::get('/generate-url',function(){
    return url('/tempurl');
});
//Generate url of named route
Route::get('/dashboard', function () {
    return "Dashboard";
})->name('dashboard');
Route::get('/go-dashboard', function () {
    return route('dashboard');
});
//temp routes
Route::get('/style', function () {
    return view('temp');
});