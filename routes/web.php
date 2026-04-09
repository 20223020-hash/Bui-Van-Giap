<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Course;

use App\Http\Controllers\CourseController;

Route::resource('courses', CourseController::class);

Route::get('/test-relation', function () {
    $course = Course::with('lessons', 'students')->first();

    return $course;
});
Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        return "Kết nối DB thành công";
    } catch (\Exception $e) {
        return "Lỗi: " . $e->getMessage();
    }
Route::post('courses/{course}/enroll', [CourseController::class, 'enroll']);
Route::get('/test', function () {
    $course = \App\Models\Course::with('lessons', 'students')->first();

    return $course;
});
});