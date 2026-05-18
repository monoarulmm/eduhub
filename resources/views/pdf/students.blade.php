<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student List HEA</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            /* ✅ Bangla + English font support */
            font-size: 12px;
            margin: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th {
            background: #f2f2f2;
            font-weight: bold;
            text-align: left;
        }

        th,
        td {
            padding: 6px 8px;
        }
    </style>
</head>

<body>
    <h2>Student List</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Student ID</th>
                <th>Phone</th>
                <th>Batch</th>
                <th>Course</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->stu_id }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->batch->name ?? '-' }}</td>
                    <td>{{ $student->course->name ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>Total Students:</strong> {{ count($students) }}</p>

    <script type="text/javascript">
        window.onload = function() {
            window.print();
        }
    </script>

</body>

</html>
