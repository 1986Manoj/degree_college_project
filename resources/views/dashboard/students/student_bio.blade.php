<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Bio Data</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 100%; margin: 0 auto; }
        .header { text-align: center; font-size: 20px; font-weight: bold; }
        .details { margin-top: 20px; }
        .details table { width: 100%; border-collapse: collapse; }
        .details td { padding: 5px; border: 1px solid #ddd; }
        .photo { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            Student Bio Data
        </div>

        <div class="photo">
            @if($student->pic)
                <img src="{{ public_path('uploads/students/' . $student->pic) }}" width="100px">
            @else
                <p>No Photo Available</p>
            @endif
        </div>

        <div class="details">
            <table>
                <tr>
                    <td><strong>Full Name:</strong></td>
                    <td>{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</td>
                </tr>
                <tr>
                    <td><strong>Roll No:</strong></td>
                    <td>{{ $student->roll_no }}</td>
                </tr>
                <tr>
                    <td><strong>Class:</strong></td>
                    <td>{{ $student->class }}</td>
                </tr>
                <tr>
                    <td><strong>Section:</strong></td>
                    <td>{{ $student->section }}</td>
                </tr>
                <tr>
                    <td><strong>Gender:</strong></td>
                    <td>{{ $student->gender }}</td>
                </tr>
                <tr>
                    <td><strong>Date of Birth:</strong></td>
                    <td>{{ $student->dob }}</td>
                </tr>
                <tr>
                    <td><strong>Address:</strong></td>
                    <td>{{ $student->address }}, {{ $student->district }}, {{ $student->state }}</td>
                </tr>
                <tr>
                    <td><strong>Father's Name:</strong></td>
                    <td>{{ $student->father_name }}</td>
                </tr>
                <tr>
                    <td><strong>Father's Contact:</strong></td>
                    <td>{{ $student->father_contact }}</td>
                </tr>
                <tr>
                    <td><strong>Mother's Name:</strong></td>
                    <td>{{ $student->mother_name }}</td>
                </tr>
                <tr>
                    <td><strong>Nationality:</strong></td>
                    <td>{{ $student->nationality }}</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
