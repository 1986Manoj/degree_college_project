@extends('layouts.dashboardapp')


@section('content')
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .report-card {
            width: 900px;
            margin: 20px auto;
            background: #fff;

            padding: 20px;

        }

        .headerresult {
            text-align: center;

            padding-bottom: 10px;
        }

        .headerresult h1 {
            margin: 0;
            font-size: 26px;
            color: #800000;
        }

        .headerresult h2 {
            margin: 5px 0;
            font-size: 22px;
        }

        .headerresult p {
            margin: 5px 0;
            font-size: 16px;
        }

        .info-section {
            margin-top: 20px;
        }

        .info-section table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .info-section td {
            padding: 8px;
            border: 1px solid #000;
        }

        .info-section td:first-child {
            width: 50%;
        }

        .grades-section {
            margin-top: 20px;
        }

        .grades-section table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .grades-section th,
        .grades-section td {
            border: 1px solid #000;
            text-align: center;
            padding: 8px;
        }

        .grades-section th {
            background-color: #f1f1f1;
        }

        .grades-section td.subject {
            text-align: left;
            padding-left: 10px;
        }

        .co-scholastic {
            margin-top: 20px;
            font-size: 14px;
        }

        .co-scholastic table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .co-scholastic th,
        .co-scholastic td {
            border: 1px solid #000;
            text-align: center;
            padding: 5px;
        }

        .remarks-section {
            margin-top: 20px;
            font-size: 14px;
        }

        .remarks-section table {
            width: 100%;
            border-collapse: collapse;
        }

        .remarks-section td {
            padding: 10px;
            border: 1px solid #000;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 14px;
        }

        .signature-section span {
            display: inline-block;
        }

        .grading-scale {
            margin-top: 20px;
            font-size: 14px;
        }

        .grading-scale table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .grading-scale th,
        .grading-scale td {
            border: 1px solid #000;
            text-align: center;
            padding: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 12px;
        }

        table.outer-table {
            width: 100%;
            border-collapse: separate; /* Allows spacing between cells */
            border-spacing: 5px; /* Adjust this value for vertical gap */
        }
    </style>
    <div class="row">

        <div class="col-md-12">
            <div class="report-card">
                <div class="headerresult">
                    <h1 style="color: red; font-family: Arial, Helvetica, sans-serif; font-size: 40px;"><b>H.M. PUBLIC
                            SCHOOL</b></h1>
                    <h4 style=" font-family: Arial, Helvetica">Parsiya Buzurg, Maharajganj <br>
                        <small>Mob. - 9918224532, 8081072216</small>
                    </h4>

                    <p> <b>ACADEMIC SESSION : 2024-2025 </b></p>
                    <p><b>REPORT CARD</b></p>
                </div>

                <div>
                    <table>
                        <tr>
                            <td><strong>Student's Name:</strong> Rajkumar</td>
                            <td><strong style="margin-left: 300px;">Roll No:</strong> 15</td>
                        </tr>
                        <tr>
                            <td><strong>Father's Name:</strong> Mr. Rampat</td>

                        </tr>

                        <tr>

                            <td><strong>Mother's Name:</strong> Mrs. Kiran Devi</td>
                        </tr>

                        <tr>
                            <td><strong>Date of Birth:</strong> 01-01-2007</td>

                        </tr>
                        <tr>
                            <td><strong>Class/Section:</strong> VI</td>
                        </tr>
                        <tr>
                            <td><strong>Address:</strong> Ramwapur</td>
                            <td></td>
                        </tr>
                    </table>
                </div>

                <div class="grades-section">
                    <table>
                        <thead>
                            <tr style="background-color : yellow;">
                                <th style="background-color : yellow;">Scholastic Areas</th>
                                <th style="background-color : yellow;" colspan="6">Term-1 (100 Marks)</th>
                                <th style="background-color : yellow;" colspan="6">Term-2 (100 Marks)</th>

                            </tr>
                            <tr>
                                <th rowspan="2" style="background-color : skyblue;">Sub Name</th>
                                <th style="background-color : skyblue;">Periodic Test</th>
                                <th style="background-color : skyblue;">Notebook</th>
                                <th style="background-color : skyblue;">SEA</th>
                                <th style="background-color : skyblue;">Half Yearly</th>
                                <th style="background-color : skyblue;">Total</th>
                                <th style="background-color : skyblue;">Grade</th>



                                <th style="background-color : skyblue;">Periodic Test</th>
                                <th style="background-color : skyblue;">Notebook</th>
                                <th style="background-color : skyblue;">SEA</th>
                                <th style="background-color : skyblue;">Half Yearly</th>
                                <th style="background-color : skyblue;">Total</th>
                                <th style="background-color : skyblue;">Grade</th>
                            </tr>

                            <tr>

                                <th style="background-color : skyblue;">10</th>
                                <th style="background-color : skyblue;">5</th>
                                <th style="background-color : skyblue;">5</th>
                                <th style="background-color : skyblue;">80</th>
                                <th style="background-color : skyblue;">100</th>
                                <th style="background-color : skyblue;"> </th>



                                <th style="background-color : skyblue;">10</th>
                                <th style="background-color : skyblue;">5</th>
                                <th style="background-color : skyblue;">5</th>
                                <th style="background-color : skyblue;">80</th>
                                <th style="background-color : skyblue;">100</th>
                                <th style="background-color : skyblue;"> </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="subject">English</td>
                                <td>10</td>
                                <td>5</td>
                                <td>5</td>
                                <td>80</td>
                                <td>100</td>
                                <td>A1</td>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="subject">Hindi</td>
                                <td>8</td>
                                <td>6</td>
                                <td>4</td>
                                <td>66</td>
                                <td>84</td>
                                <td>A2</td>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="subject">Mathematics</td>
                                <td>7</td>
                                <td>4</td>
                                <td>5</td>
                                <td>48</td>
                                <td>64</td>
                                <td>B2</td>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="subject">Science</td>
                                <td>8</td>
                                <td>5</td>
                                <td>6</td>
                                <td>56</td>
                                <td>75</td>
                                <td>B1</td>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="subject">Social Studies</td>
                                <td>9</td>
                                <td>7</td>
                                <td>6</td>
                                <td>72</td>
                                <td>94</td>
                                <td>A1</td>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="subject">Computer</td>
                                <td>8</td>
                                <td>6</td>
                                <td>6</td>
                                <td>66</td>
                                <td>86</td>
                                <td>A2</td>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="subject">G.K.</td>
                                <td>10</td>
                                <td>6</td>
                                <td>5</td>
                                <td>92</td>
                                <td>113</td>
                                <td>A1</td>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="subject">SANSKRIT</td>
                                <td>10</td>
                                <td>6</td>
                                <td>5</td>
                                <td>92</td>
                                <td>113</td>
                                <td>A1</td>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>

                            <tr>
                                <td class="subject">DRAWING</td>
                                <td>10</td>
                                <td>6</td>
                                <td>5</td>
                                <td>92</td>
                                <td>113</td>
                                <td>A1</td>

                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="grades-section">
                    <table>
                        <td style="background-color:pink;">MARKS OBTAINED</td>
                        <td>/</td>
                        <td style="background-color:pink;">MARKS OBTAINED</td>
                        <td>/</td>
                        <table>

                            <table>
                                <td style="background-color:pink;">Overall Marks</td>
                                <td>/</td>
                                <td style="background-color:pink;">Percentage</td>
                                <td>/</td>
                                <td style="background-color:pink;">Grade</td>
                                <td></td>
                                <td style="background-color:pink;">Rank</td>
                                <td></td>
                            </table>

                </div>

                <table style="width: 100% !important;" class="outer-table">
                    <tr>
                        <td>
                            <div>
                                <table class="grades-section" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="background-color:yellow;">Co-Scholastic Areas: Term-1<br>
                                                [ on a 3 point (A-C) grading scale ]</th>
                                            <th style="background-color:yellow;">Grade</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Work Education (or Pre-vocation Education)</td>
                                            <td>A</td>
                                        </tr>
                                        <tr>
                                            <td>Art Education</td>
                                            <td>A</td>
                                        </tr>
                                        <tr>
                                            <td>Health & Physical Education</td>
                                            <td>A</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="grades-section" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <td></td>
                                            <td>Grade</td>
                                        </tr>
                                        <tr>
                                            <td> Discipline: Term-1<br>
                                                [ on a 3 point (A-C) grading scale ]</td>
                                            <td> A </td>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </td>
                        <td>
                            <div>
                                <table class="grades-section" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="background-color:yellow;">Co-Scholastic Areas: Term-1<br>
                                                [ on a 3 point (A-C) grading scale ]</th>
                                            <th style="background-color:yellow;">Grade</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Work Education (or Pre-vocation Education)</td>
                                            <td>A</td>
                                        </tr>
                                        <tr>
                                            <td>Art Education</td>
                                            <td>A</td>
                                        </tr>
                                        <tr>
                                            <td>Health & Physical Education</td>
                                            <td>A</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="grades-section" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <td></td>
                                            <td>Grade</td>
                                        </tr>
                                        <tr>
                                            <td> Discipline: Term-1<br>
                                                [ on a 3 point (A-C) grading scale ]</td>
                                            <td> A </td>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </td>
                    </tr>
                </table>

                <br>
                <div>
                    <table>
                        <tr>
                            <th>Class Teacher's Remarks:</th><td>______________________________</td>
                            <th colspan="2">Attendance:</th><td>______________________________</td>
                        </tr>

                        <tr>
                            <td><strong>Promoted to Class:</strong>---------------------------------</td>
                            <td><strong> &nbsp; &nbsp; &nbsp;Result:</strong>----------------------</td>

                        </tr>

                        <tr>
                            <td><strong>place:</strong>---------------------------------</td>
                        </tr>
                        <tr>
                            <td><strong>Date:</strong>---------------------------------</td>
                            <td><strong>Signature Of Class Teacher:</strong></td>
                            <td><strong> &nbsp; &nbsp; &nbsp; Signature Of Principal:</strong></td>
                        </tr>
                    </table>
                </div>
                <br>
                <hr>

                <div class="grading-scale">
                    <center>
                        <h3>Instructions</h3>
                        <p> Grading scale for scholastic areas: Grades are awarded on a 8 - point grading scale as follows -
                        </p>
                    </center>
                    <table>
                        <thead>
                            <tr>
                                <th>Marks Range</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>91-100</td>
                                <td>A1</td>
                            </tr>
                            <tr>
                                <td>81-90</td>
                                <td>A2</td>
                            </tr>
                            <tr>
                                <td>71-80</td>
                                <td>B1</td>
                            </tr>
                            <tr>
                                <td>61-70</td>
                                <td>B2</td>
                            </tr>
                            <tr>
                                <td>51-60</td>
                                <td>C1</td>
                            </tr>
                            <tr>
                                <td>41-50</td>
                                <td>C2</td>
                            </tr>
                            <tr>
                                <td>33-40</td>
                                <td>D</td>
                            </tr>
                            <tr>
                                <td>32 & Below</td>
                                <td>E (Needs Improvement)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>


            </div>

        </div>
    </div>
@endsection
