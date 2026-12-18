<?php

header("Content-Type: application/json");

require_once "../db.php";

$method = $_SERVER["REQUEST_METHOD"];

try {

    // GET: Display all students
    if ($method === "GET") {

        $result = $conn->query(
            "SELECT * FROM students ORDER BY id DESC"
        );

        $students = [];

        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }

        echo json_encode($students);
    }

    // POST: Add a student
    elseif ($method === "POST") {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $name = trim($data["name"] ?? "");
        $email = trim($data["email"] ?? "");
        $course = trim($data["course"] ?? "");

        if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $course === "") {
            http_response_code(400);

            echo json_encode([
                "message" => "Enter valid student details"
            ]);

            exit;
        }

        $stmt = $conn->prepare(
            "INSERT INTO students (name, email, course)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sss", $name, $email, $course);

        $stmt->execute();

        http_response_code(201);

        echo json_encode([
            "message" => "Student added successfully"
        ]);
    }

    // PUT: Update a student
    elseif ($method === "PUT") {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id = (int)($data["id"] ?? 0);
        $name = trim($data["name"] ?? "");
        $email = trim($data["email"] ?? "");
        $course = trim($data["course"] ?? "");

        if ($id <= 0 || $name === "" ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $course === "") {

            http_response_code(400);

            echo json_encode([
                "message" => "Invalid student details"
            ]);

            exit;
        }

        $stmt = $conn->prepare(
            "UPDATE students
             SET name = ?, email = ?, course = ?
             WHERE id = ?"
        );

        $stmt->bind_param("sssi", $name, $email, $course, $id);

        $stmt->execute();

        echo json_encode([
            "message" => "Student updated successfully"
        ]);
    }

    // DELETE: Delete a student
    elseif ($method === "DELETE") {

        $id = (int)($_GET["id"] ?? 0);

        if ($id <= 0) {
            http_response_code(400);

            echo json_encode([
                "message" => "Invalid student ID"
            ]);

            exit;
        }

        $stmt = $conn->prepare(
            "DELETE FROM students WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        $stmt->execute();

        echo json_encode([
            "message" => "Student deleted successfully"
        ]);
    }

    else {

        http_response_code(405);

        echo json_encode([
            "message" => "Method not allowed"
        ]);
    }

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        "message" => "Server error"
    ]);
}

?>
