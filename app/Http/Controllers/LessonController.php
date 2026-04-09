<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
class LessonController extends Controller
{
    public function store(Request $request)
{
    Lesson::create($request->all());

    return back()->with('success', 'Thêm bài học thành công');
}
}
