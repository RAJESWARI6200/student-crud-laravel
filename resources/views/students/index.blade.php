<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students List</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .bg-emerald {
            background-color: #046c4e;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-emerald">
    <div class="container-fluid">
        <span class="navbar-brand">Student List CRUD Application</span>
        <a href="/logout" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Students List</h3>
        <a href="/students/create" class="btn btn-success">+ Add Student</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th width="180">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
                <tr id="student-{{ $student->id }}">
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>
                        <a href="/students/{{ $student->id }}/edit" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <!-- AJAX DELETE BUTTON -->
                        <button class="btn btn-danger btn-sm"
                                onclick="deleteStudent({{ $student->id }})">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

<!-- AJAX SCRIPT -->
<script>
function deleteStudent(id) {
    if (!confirm('Are you sure you want to delete this student?')) {
        return;
    }

    fetch('/students/' + id, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('student-' + id).remove();
        }
    })
    .catch(error => {
        alert('Delete failed');
    });
}
</script>

</body>
</html>