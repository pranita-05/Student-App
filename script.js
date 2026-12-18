const API = "api/students.php";

// GET: Display students
async function loadStudents() {

    const response = await fetch(API);

    const students = await response.json();

    const table = document.getElementById("student-list");

    table.innerHTML = "";

    students.forEach(student => {

        const row = document.createElement("tr");

        [
            student.id,
            student.name,
            student.email,
            student.course
        ].forEach(value => {

            const cell = document.createElement("td");

            cell.textContent = value;

            row.appendChild(cell);

        });

        const action = document.createElement("td");

        const deleteButton = document.createElement("button");

        deleteButton.textContent = "Delete";

        deleteButton.onclick = () => deleteStudent(student.id);

        const editButton = document.createElement("button");

        editButton.textContent = "Edit";

        editButton.onclick = () => editStudent(student);

        action.append(editButton, deleteButton);

        row.appendChild(action);

        table.appendChild(row);

    });

}


// POST: Add student
document.getElementById("student-form").addEventListener("submit", async function(event) {

    event.preventDefault();

    const data = {

        name: document.getElementById("name").value,

        email: document.getElementById("email").value,

        course: document.getElementById("course").value

    };

    const response = await fetch(API, {

        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify(data)

    });

    const result = await response.json();

    alert(result.message);

    if (response.ok) {
        this.reset();
        loadStudents();
    }

});


// PUT: Update student
async function editStudent(student) {

    const name = prompt("Enter student name:", student.name);

    if (name === null) return;

    const email = prompt("Enter email:", student.email);

    if (email === null) return;

    const course = prompt("Enter course:", student.course);

    if (course === null) return;

    const response = await fetch(API, {

        method: "PUT",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({
            id: student.id,
            name: name,
            email: email,
            course: course
        })

    });

    const result = await response.json();

    alert(result.message);

    if (response.ok) loadStudents();

}


// DELETE: Delete student
async function deleteStudent(id) {

    if (!confirm("Are you sure you want to delete?")) {
        return;
    }

    const response = await fetch(API + "?id=" + encodeURIComponent(id), {

        method: "DELETE"

    });

    const result = await response.json();

    alert(result.message);

    if (response.ok) loadStudents();

}


// Load students when page opens
loadStudents();
