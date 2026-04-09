<form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="name" placeholder="Tên khóa học">

    <input type="number" name="price" placeholder="Giá">

    <input type="file" name="image">

    <select name="status">
        <option value="draft">Draft</option>
        <option value="published">Published</option>
    </select>

    <button type="submit">Thêm</button>
</form>