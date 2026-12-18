<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Management System</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <h1>Student Management System</h1>

    <form id="student-form">

        <input
            type="text"
            id="name"
            placeholder="Student Name"
            required
        >

        <input
            type="email"
            id="email"
            placeholder="Student Email"
            required
        >

        <input
            type="text"
            id="course"
            placeholder="Course"
            required
        >

        <button type="submit">
            Add Student
        </button>

    </form>

    <h2>Student Records</h2>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="student-list"></tbody>

    </table>

    <script src="script.js"></script>

</body>
</html>
