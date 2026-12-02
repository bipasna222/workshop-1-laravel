<h1>Add New Course</h1>

<form action="/courses" method="POST">
    @csrf

    <label>Course Name:</label>
    <input type="text" name="name" required>
    <br><br>

    <label>Description:</label>
    <textarea name="description"></textarea>
    <br><br>

    <label>Duration (Weeks):</label>
    <input type="number" name="duration" required>
    <br><br>

    <label>Fee:</label>
    <input type="number" name="fee" step="0.01" required>
    <br><br>

    <label>Difficulty:</label>
    <select name="difficulty" required>
        <option value="Easy">Easy</option>
        <option value="Medium">Medium</option>
        <option value="Hard">Hard</option>
    </select>
    <br><br>

    <label>Active:</label>
    <select name="is_active">
        <option value="1">Yes</option>
        <option value="0">No</option>
    </select>
    <br><br>

    <button type="submit">Save Course</button>
</form>

<a href="/courses">Back to Courses</a>