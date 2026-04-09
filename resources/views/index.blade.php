<a href="{{ route('courses.create') }}">Thêm khóa học</a>

<table border="1">
    <tr>
        <th>Tên</th>
        <th>Giá</th>
        <th>Trạng thái</th>
        <th>Số bài học</th>
        <th>Action</th>
    </tr>

    @foreach($courses as $course)
    <tr>
        <td>{{ $course->name }}</td>
        <td>{{ $course->price }}</td>
        <td>{{ $course->status }}</td>
        <td>{{ $course->lessons_count }}</td>
        <td>
            <a href="{{ route('courses.edit', $course) }}">Sửa</a>

            <form action="{{ route('courses.destroy', $course) }}" method="POST">
                @csrf
                @method('DELETE')
                <button>Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $courses->links() }}
