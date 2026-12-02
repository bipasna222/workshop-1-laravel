<h1>Edit Course</h1>

<form action="/courses/{{ $course->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Course Name:</label>
    <input type="text" name="name" value="{{ $course->name }}" required>
    <br><br>

    <label>Description:</label>
    <textarea name="description">{{ $course->description }}</textarea>
    <br><br>

    <label>Duration (Weeks):</label>
    <input type="number" name="duration" value="{{ $course->duration }}" required>
    <br><br>

    <label>Fee:</label>
    <input type="number" step="0.01" name="fee" value="{{ $course->fee }}" required>
    <br><br>

    <label>Difficulty:</label>
    <select name="difficulty" required>
        <option value="Easy" {{ $course->difficulty == 'Easy' ? 'selected' : '' }}>Easy</option>
        <option value="Medium" {{ $course->difficulty == 'Medium' ? 'selected' : '' }}>Medium</option>
        <option value="Hard" {{ $course->difficulty == 'Hard' ? 'selected' : '' }}>Hard</option>
    </select>
    <br><br>

    <label>Status:</label>
    <select name="is_active" required>
        <option value="1" {{ $course->is_active ? 'selected' : '' }}>Active</option>
        <option value="0" {{ !$course->is_active ? 'selected' : '' }}>Inactive</option>
    </select>
    <br><br>

    <button type="submit">Update Course</button>
</form>

<a href="/courses">Back to Courses</a>