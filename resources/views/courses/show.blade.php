<h2>{{ $course->name }}</h2>

<h3>Danh sách bài học</h3>

<ul>
@foreach($course->lessons as $lesson)
    <li>{{ $lesson->title }}</li>
@endforeach
</ul>
<h3>Học viên</h3>

<ul>
@foreach($course->students as $student)
    <li>{{ $student->name }}</li>
@endforeach
</ul>