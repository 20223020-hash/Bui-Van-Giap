<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Http\Requests\CourseRequest;
use Illuminate\Support\Str;
use App\Models\Enrollment;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $courses = Course::withCount('lessons')
        ->paginate(5);

    return view('courses.index', compact('courses'));
    dd("OK INDEX");
}

    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    return view('courses.create');
}
    /**
     * Store a newly created resource in storage.
     */
   public function store(CourseRequest $request)
{
    $data = $request->validated();

    // upload ảnh
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('courses');
    }

    // tạo slug
    $data['slug'] = Str::slug($request->name);

    Course::create($data);

    return redirect()->route('courses.index')
        ->with('success', 'Thêm thành công');
}

    /**
     * Display the specified resource.
     */
   public function show(Course $course)
{
    $course->load('lessons');

    return view('courses.show', compact('course'));
}

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(Course $course)
{
    return view('courses.edit', compact('course'));
}

    /**
     * Update the specified resource in storage.
     */
   public function update(CourseRequest $request, Course $course)
{
    $data = $request->validated();

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('courses');
    }

    $course->update($data);

    return redirect()->route('courses.index')
        ->with('success', 'Cập nhật thành công');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
{
    $course->delete();

    return back()->with('success', 'Đã xóa');
}
    public function enroll(Request $request, Course $course)
{
    Enrollment::create([
        'course_id' => $course->id,
        'student_id' => $request->student_id
    ]);

    return back()->with('success', 'Đăng ký thành công');
}
}
