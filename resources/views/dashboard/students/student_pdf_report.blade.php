<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Student Report</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;700&display=swap');
        body {
            font-family: 'Noto Sans Devanagari', 'freeserif', 'DejaVu Sans', sans-serif;
            font-size: 10px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px;
            text-align: left;
            word-wrap: break-word;
        }
        th {
            background-color: #f2f2f2;
        }
        @page {
            margin: 15px;
        }
    </style>
</head>
<body>

    <h2>Student Report</h2>

    @php
        $columnLabels = [
            'course_name' => 'Course',
            'class_name' => 'Class',
            'subjects_group' => 'Major Subjects',
            'other_subjects_group' => 'Other Subjects',
            'name' => 'Name',
            'roll_no' => 'Roll No',
            'gender' => 'Gender',
            'dob' => 'DOB',
            'category' => 'Category',
            'religion' => 'Religion',
            'caste' => 'Caste',
            'nationality' => 'Nationality',
            'blood_group' => 'Blood Group',
            'marital_status' => 'Marital Status',
            'adhar_no' => 'Aadhar No',
            'u_dise_no' => 'U-Dise No',
            'pen_no' => 'PEN No',
            'sr_no' => 'SR No',
            'apaar_id' => 'Apaar Id',
            'father_name' => 'Father Name',
            'mother_name' => 'Mother Name',
            'parents_income' => 'Income',
            'address' => 'Address',
            'district' => 'District',
            'state' => 'State',
            'pin_code' => 'Pin Code',
            'contact_no' => 'Contact No',
            'whatsapp_no' => 'Whatsapp No',
            'local_guardian_name' => 'Local Guardian',
            'relation' => 'Relation',
            'local_address' => 'Local Address',
            'local_guardian_contact' => 'Local Contact',
            'last_school_name' => 'Last School',
            'leaved_time' => 'Leaved Time',
            'group' => 'Group'
        ];
    @endphp

    <table>
        <thead>
            <tr>
                <th>Sr No.</th>
                @foreach($selectedColumns as $col)
                    <th>{{ $columnLabels[$col] ?? $col }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    @foreach($selectedColumns as $col)
                        <td>{{ $student[$col] ?? '' }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
