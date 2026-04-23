<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/students') }}">🎓 Student Management System</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h3>Student Details</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Student ID:</th>
                                <td>{{ $student->student_id }}</td>
                            </tr>
                            <tr>
                                <th>Full Name:</th>
                                <td>{{ $student->full_name }}</td>
                            </tr>
                            <tr>
                                <th>Course:</th>
                                <td>{{ $student->course }}</td>
                            </tr>
                            <tr>
                                <th>Year Level:</th>
                                <td>
                                    @if($student->year_level == 1) 1st Year
                                    @elseif($student->year_level == 2) 2nd Year
                                    @elseif($student->year_level == 3) 3rd Year
                                    @else 4th Year
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $student->email }}</td>
                            </tr>
                            <tr>
                                <th>Created:</th>
                                <td>{{ $student->created_at->format('F d, Y h:i A') }}</td>
                            </tr>
                        </table>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ url('/students') }}" class="btn btn-secondary">Back to List</a>
                            <div>
                                <a href="{{ url('/students/' . $student->id . '/edit') }}" class="btn btn-warning">Edit</a>
                                <form action="{{ url('/students/' . $student->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this student?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>