<form action="{{ route('courses.update', $course) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $course->name }}">

    <input type="number" name="price" value="{{ $course->price }}">

    <button type="submit">Cập nhật</button>
</form>