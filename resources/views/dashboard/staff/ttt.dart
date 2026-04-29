import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:prakash_group_of_education/Models/ExamSubject.dart';
import 'package:prakash_group_of_education/Models/Helper.dart';
import 'package:prakash_group_of_education/Models/Marks.dart';
import 'dart:convert';

import '../../Config/ApiUrls.dart';
import '../../Config/StaticValues.dart';
import '../../Theme/SchoolTheam.dart';

// Define the ClassList model
class ClassList {
  final String className;
  final String classSlug;

  ClassList({required this.className, required this.classSlug});

  factory ClassList.fromJson(Map<String, dynamic> json) {
    return ClassList(
      className: json['class_name'],
      classSlug: json['class_slug'],
    );
  }
}

// Define the Student model
class Student {
  final String rollNo;
  final String firstName;
  final String middleName;
  final String lastName;
  final String fatherName;

  Student({
    required this.rollNo,
    required this.firstName,
    required this.middleName,
    required this.lastName,
    required this.fatherName,
  });

  factory Student.fromJson(Map<String, dynamic> json) {
    return Student(
      rollNo: json['roll_no'],
      firstName: json['first_name'] ?? '',
      middleName: json['middle_name'] ?? '',
      lastName: json['last_name'] ?? '',
      fatherName: json['father_name'] ?? '',
    );
  }
}

class UploadMarks extends StatefulWidget {
  final String staffId;
  UploadMarks({required this.staffId});

  @override
  _UploadMarksState createState() => _UploadMarksState();
}

class _UploadMarksState extends State<UploadMarks> {
  String selectedClass   = ''; // Selected class
  String selectedExam    = ''; // Selected exam
  String selectedSubject = ''; // Selected subject
  String selectedMedium = 'ENGLISH'; // Selected subject
  String selectedStream = 'All'; // Selected subject
  String selectedSide   = 'All'; // Selected subject
  String selectedSection = 'A1'; // Selected subject
  List<Student> students = []; // List to store student details
  List<Marks> marks = []; // List to store student details
  List<Map<String, dynamic>> _classList = [];
  List<Map<String, dynamic>> _examList = []; // List to store exam details
  List<Map<String, dynamic>> _subjectList = []; // List to store subject details
  List<ExamSubject> subjectList = [];
  Map<String, String> _theoryMarks = {}; // Map to store theory marks
  Map<String, String> _practicalMarks = {}; // Map to store practical marks
  Map<String, String> _remarks = {}; // For storing remarks
  Map<String, String> _grades = {}; // For storing grades
  bool _loading = true;
  int theoryMaxMarks = 0;
  int practMaxMarks = 0;
  ExamSubject? subjectObject = null;
  String? session = StaticValues.session;

  @override
  void initState() {
    super.initState();
    _fetchClassList();
  }

  Future<void> _fetchClassList() async {
    final response = await http.get(Uri.parse(await ApiUrls.classList));

    if (response.statusCode == 200) {
      Map<String, dynamic> data = json.decode(response.body);
      List<Map<String, dynamic>> classes = [];

      classes.add({'label': 'Class', 'value': ''});
      for (var classObj in data['classes']) {
        classes.add({
          'label': classObj['class_name'],
          'value': classObj['class_slug'],
        });
      }
      setState(() {
        _classList = classes;
        selectedClass = _classList.isNotEmpty ? _classList[1]['value'] : ''; // Default to the first class
        _loading = false;
      });
      // _fetchExamList(selectedClass); // Fetch exams after fetching classes
    } else {
      throw Exception('Failed to load class list');
    }
  }

  Future<void> _fetchExamList(String classSlug) async {

    final response = await http.get(Uri.parse(await ApiUrls.exam_list + '?session=$session&class=$classSlug&section=$selectedSection&stream=$selectedStream&side=$selectedSide&medium=$selectedMedium'));

    if (response.statusCode == 200) {
      Map<String, dynamic> data = json.decode(response.body);
      List<Map<String, dynamic>> exams = [];

      exams.add({'label': 'Exam', 'value': ''});
      for (var examObj in data['exams']) {
        exams.add({
          'label': examObj['exam_name'], // Adjust based on your actual API response
          'value': examObj['exam_slug'],  // Adjust based on your actual API response
        });
      }

      if (exams.length <= 1) { // If there's only the default item
        setState(() {
          exams.clear();
          exams.add({'label': 'Exam', 'value': ''});
          _examList = exams;
          selectedExam = _examList.isNotEmpty ? _examList[0]['value'] : '';
        });
        _showNoExamsAlert(); // Show alert if no exams are available
      } else {
        setState(() {
          _examList = exams;
          selectedExam = _examList.isNotEmpty ? _examList[0]['value'] : ''; // Default to the first exam if available
        });
      }
    } else {
      throw Exception('Failed to load exam list');
    }
  }

  // Future<void> _fetchSubjectList(String classSlug) async {
  //   // Implement your logic for fetching subjects here
  //   setState(() {
  //     _subjectList = [
  //       {'label': 'Subject', 'value': ''},
  //       {'label': 'Mathematics', 'value': 'mathematics'},
  //       {'label': 'Science', 'value': 'science'},
  //       {'label': 'English', 'value': 'english'},
  //     ];
  //   });
  // }

  Future<void> _fetchSubjectList(String examSlug) async {
    setState(() {
      _loading = true;
    });
    final response = await http.get(Uri.parse(await ApiUrls.getExamSubjectList + '?exam_slug=$examSlug'));

    if (response.statusCode == 200) {
      Map<String, dynamic> data = json.decode(response.body);
      List<Map<String, dynamic>> subjects = [];
      subjectList.clear();
      subjects.add({'label': 'Subject', 'value': ''});
      for (var examObj in data['exam_subjects']) {
        subjectList.add(ExamSubject.fromJson(examObj));
        subjects.add({
          'label': Helper.toTitleCase(examObj['subject_id']), // Adjust based on your actual API response
          'value': examObj['subject_id'],  // Adjust based on your actual API response
        });
      }

      if (subjects.length <= 1) { // If there's only the default item
        setState(() {
          subjects.clear();
          subjects.add({'label': 'Subject', 'value': ''});
          _subjectList = subjects;
          selectedSubject = _examList.isNotEmpty ? _examList[0]['value'] : '';
        });
      } else {
        setState(() {
          _subjectList = subjects;
          selectedSubject = _subjectList.isNotEmpty ? _subjectList[0]['value'] : ''; // Default to the first exam if available
        });
      }
      setState(() {
        _loading = false;
      });
    } else {
      setState(() {
        _loading = false;
      });
      throw Exception('Failed to load exam list');

    }
  }

  Future<void> _fetchStudentList(String classSlug, String section) async {
    setState(() {
      _loading = true;
      students.clear(); // Clear previous student data
      _theoryMarks.clear(); // Clear previous theory marks
      _practicalMarks.clear(); // Clear previous practical marks
      _grades.clear();
      _remarks.clear();
    });

    final response = await http.get(Uri.parse(await ApiUrls.studentList + '?class=$classSlug&section=$section'));
    print(Uri.parse(await ApiUrls.studentList + '?class=$classSlug&section=$section'));
    if (response.statusCode == 200) {
      Map<String, dynamic> data = json.decode(response.body);
      List<Student> studentList = [];

      for (var studentData in data['students']) {
        studentList.add(Student.fromJson(studentData));
        _theoryMarks[studentData['roll_no']] = '0'; // Prefill theory marks with "0"
        _practicalMarks[studentData['roll_no']] = '0'; // Prefill practical marks with "0"
        _grades[studentData['roll_no']] = 'Grade'; // Prefill practical marks with "0"
        _remarks[studentData['roll_no']] = ''; // Prefill practical marks with "0"

      }

      setState(() {
        students = studentList; // Update the student list
        _loading = false; // Stop loading
      });
    } else {
      setState(() {
        _loading = false; // Stop loading in case of an error
      });
      throw Exception('Failed to load students');
    }
  }


  Future<void> _fetchStudentMarksList(String classSlug, String section, String examSlug, String subjectSlug) async {
    setState(() {
      _loading = true;
      marks.clear(); // Clear previous student data
      _theoryMarks.clear(); // Clear previous theory marks
      _practicalMarks.clear(); // Clear previous practical marks
      _grades.clear();
      _remarks.clear();
    });

    final response = await http.get(Uri.parse(await ApiUrls.getStudentSubjectMarks + '?class=$classSlug&section=$section&exam_slug=$examSlug&subject_slug=$subjectSlug'));

    if (response.statusCode == 200) {
      Map<String, dynamic> data = json.decode(response.body);
      List<Marks> marksList = [];

      for (var studentData in data['marks']) {
        marksList.add(Marks.fromJson(studentData));
        _theoryMarks[studentData['roll_no']] = studentData['theory_obtain_marks'].toString(); // Prefill theory marks with "0"
        _practicalMarks[studentData['roll_no']] = studentData['practical_obtain_marks'].toString();
        _grades[studentData['roll_no']] = studentData['grade']?? 'Grade';
        _remarks[studentData['roll_no']] = studentData['remarks'] ?? '';

      }

      setState(() {
        marks = marksList; // Update the student list
        _loading = false; // Stop loading
      });
    } else {
      setState(() {
        _loading = false; // Stop loading in case of an error
      });
      throw Exception('Failed to load students');
    }
  }


  Future<void> _submitMarks() async {
    setState(() {
      _loading = true;
    });

    var apiUrl = Uri.parse(await ApiUrls.uploadExamMarks);

    try {
      var marksData = students.map((student) {
        return {
          'roll_no': student.rollNo,
          'theory_marks': _theoryMarks[student.rollNo] ?? '0',
          'practical_marks': _practicalMarks[student.rollNo] ?? '0',
          'grades': _grades[student.rollNo] == 'Grade' ? null : _grades[student.rollNo],
          'remarks': _remarks[student.rollNo] ?? '',
        };
      }).toList();

      var response = await http.post(apiUrl, body: json.encode({
        'class': selectedClass,
        'section': selectedSection,
        'exam_slug': selectedExam,
        'subject_slug': selectedSubject,
        'theory_max_marks':  subjectObject?.theoryMaxMarks.toString(),
        'practical_max_marks': subjectObject?.practicalMaxMarks.toString() ,
        'updated_by': widget.staffId,
        'marks': marksData
      }), headers: {
        'Content-Type': 'application/json',
      });

      if (response.statusCode == 200) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Marks submitted successfully!'),
            backgroundColor: Colors.green,
          ),
        );
      } else {
        var errorResponse = json.decode(response.body);
        String errorMessage = errorResponse['message'] ?? 'Failed to submit marks. Please try again.';

        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Error: $errorMessage'),
            backgroundColor: Colors.red,
          ),
        );
      }
    } catch (error) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Error submitting marks: $error'),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      setState(() {
        _loading = false;
      });
    }
  }

  void _showNoExamsAlert() {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: Text('No Exams Available'),
          content: Text('Please create an exam first.'),
          actions: <Widget>[
            TextButton(
              onPressed: () {
                Navigator.of(context).pop(); // Close the dialog
              },
              child: Text('OK'),
            ),
          ],
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(
          'Upload Marks',
          style: TextStyle(fontSize: 20), // Set standard font size for the title
        ),
        backgroundColor: SchoolTheme.primaryColor, // Use primary color from SchoolTheme
        foregroundColor: SchoolTheme.appBarTextColor, // Use app bar text color from SchoolTheme
      ),
      body: Stack(
        children: [
          // Main content
          _loading
              ? Container() // Placeholder if loading, can be empty
              : Column(
            children: <Widget>[
              // Dropdowns in a Card
    Card(
        margin: EdgeInsets.all(16),
    elevation: 4,
    child: ExpansionTile(
    title: Text(
    "Exam Filters",
    style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
    ),
    leading: Icon(Icons.filter_alt),
    initiallyExpanded: true, // start expanded
    children: [
    Padding(
    padding: EdgeInsets.all(16),
    child: Column(
    children: [
    // 🔹 Class & Section Row
    Row(
    children: [
    Expanded(
    child: Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
    Text("Class",
    style: TextStyle(
    fontSize: 12, fontWeight: FontWeight.bold)),
    DropdownButtonFormField(
    value: selectedClass,
    hint: Text('Select Class'),
    style:
    TextStyle(fontSize: 14, color: Colors.black),
    onChanged: (value) {
    setState(() {
    selectedClass = value.toString();
    subjectObject = null;
    });
    },
    items: _classList.map((classItem) {
    return DropdownMenuItem(
    value: classItem['value'],
    child: Text(classItem['label'],
    style: TextStyle(fontSize: 14)),
    );
    }).toList(),
    ),
    ],
    ),
    ),
    SizedBox(width: 10),
    Expanded(
    child: Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
    Text("Section",
    style: TextStyle(
    fontSize: 12, fontWeight: FontWeight.bold)),
    DropdownButtonFormField(
    value: selectedSection,
    hint: Text('Select Section'),
    style:
    TextStyle(fontSize: 14, color: Colors.black),
    onChanged: (value) {
    setState(() {
    selectedSection = value.toString();
    subjectObject = null;
    });
    },
    items: StaticValues.section
        .map((Map<String, String> value) {
    return DropdownMenuItem<String>(
    value: value['value'],
    child: Text(value['label']!),
    );
    }).toList(),
    ),
    ],
    ),
    ),
    ],
    ),

    SizedBox(height: 10),

    // 🔹 Medium & Stream
    Row(
    children: [
    Expanded(
    child: Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
    Text("Medium",
    style: TextStyle(
    fontSize: 12, fontWeight: FontWeight.bold)),
    DropdownButtonFormField(
    value: selectedMedium,
    hint: Text('Select Medium'),
    style:
    TextStyle(fontSize: 14, color: Colors.black),
    onChanged: (value) {
    setState(() {
    subjectObject = null;
    selectedMedium = value.toString();
    });
    },
    items: StaticValues.medium
        .map((Map<String, String> value) {
    return DropdownMenuItem<String>(
    value: value['value'],
    child: Text(value['label']!),
    );
    }).toList(),
    ),
    ],
    ),
    ),
    SizedBox(width: 10),
    Expanded(
    child: Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
    Text("Stream",
    style: TextStyle(
    fontSize: 12, fontWeight: FontWeight.bold)),
    DropdownButtonFormField(
    value: selectedStream,
    hint: Text('Select Stream'),
    style:
    TextStyle(fontSize: 14, color: Colors.black),
    onChanged: (value) {
    setState(() {
    selectedStream = value.toString();
    subjectObject = null;

    if (selectedStream == "Science") {
    selectedSide = ""; // force user to pick Bio/Math
    } else {
    selectedSide =
    selectedStream; // auto-assign same as stream
    }
    });
    },
    items: StaticValues.stream
        .map((Map<String, String> value) {
    return DropdownMenuItem<String>(
    value: value['value'],
    child: Text(value['label']!),
    );
    }).toList(),
    ),
    ],
    ),
    ),
    ],
    ),

    SizedBox(height: 10),

    // 🔹 Side & Exam
    Row(
    children: [
    Expanded(
    child: Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
    Text("Side",
    style: TextStyle(
    fontSize: 12, fontWeight: FontWeight.bold)),
    if (selectedStream == "Science")
    DropdownButtonFormField(
    value:
    selectedSide.isEmpty ? null : selectedSide,
    hint: Text('Select Side'),
    style: TextStyle(
    fontSize: 14, color: Colors.black),
    onChanged: (value) {
    setState(() {
    selectedSide = value.toString();
    });
    },
    items: [
    {'label': 'Bio', 'value': 'Bio'},
    {'label': 'Math', 'value': 'Math'},
    ].map((item) {
    return DropdownMenuItem<String>(
    value: item['value'],
    child: Text(item['label']!),
    );
    }).toList(),
    )
    else
    DropdownButtonFormField(
    value:
    selectedSide.isEmpty ? null : selectedSide,
    hint: Text('Select Side'),
    style: TextStyle(
    fontSize: 14, color: Colors.black),
    onChanged: (value) {
    setState(() {
    selectedSide = value.toString();
    });
    },
    items: [
    {
    'label': selectedStream,
    'value': selectedStream
    }
    ].map((Map<String, String> value) {
    return DropdownMenuItem<String>(
    value: value['value'],
    child: Text(value['label']!),
    );
    }).toList(),
    ),
    ],
    ),
    ),
    Expanded(
    child: Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
    Text("Exam",
    style: TextStyle(
    fontSize: 12, fontWeight: FontWeight.bold)),
    DropdownButtonFormField(
    value: selectedExam,
    hint: Text('Select Exam'),
    style:
    TextStyle(fontSize: 14, color: Colors.black),
    onChanged: (value) {
    setState(() {
    selectedExam = value.toString();
    _fetchSubjectList(selectedExam);
    });
    },
    items: _examList.map((exam) {
    return DropdownMenuItem(
    value: exam['value'],
    child: Text(exam['label'],
    style: TextStyle(fontSize: 14)),
    );
    }).toList(),
    ),
    ],
    ),
    ),
    ],
    ),

    SizedBox(height: 16),

    // 🔹 Fetch Exams Button
    Align(
    alignment: Alignment.centerRight,
    child: ElevatedButton.icon(
    onPressed: (selectedClass == null ||
    selectedSection == null)
    ? null
        : () {
    setState(() {
    _fetchExamList(selectedClass);
    });
    },
    icon: Icon(Icons.search),
    label: Text("Fetch Exams"),
    style: ElevatedButton.styleFrom(
    shape: RoundedRectangleBorder(
    borderRadius: BorderRadius.circular(8)),
    padding: EdgeInsets.symmetric(
    horizontal: 16, vertical: 12),
    ),
    ),
    ),

    SizedBox(height: 16),

    // 🔹 Subject Dropdown
    Row(
    children: [
    Expanded(
    child: Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
    Text("Subject",
    style: TextStyle(
    fontSize: 12, fontWeight: FontWeight.bold)),
    DropdownButtonFormField(
    value: selectedSubject,
    hint: Text('Select Subject'),
    style:
    TextStyle(fontSize: 14, color: Colors.black),
    onChanged: (value) {
    setState(() {
    selectedSubject = value.toString();
    subjectObject =
    ExamSubject.findBySubjectId(
    subjectList, selectedSubject);

    if (selectedExam.isNotEmpty) {
    _fetchSubjectList(selectedExam);
    }
    _fetchStudentList(
    selectedClass, selectedSection);
    _fetchStudentMarksList(
    selectedClass,
    selectedSection,
    selectedExam,
    selectedSubject);
    });
    },
    items: _subjectList.map((subject) {
    return DropdownMenuItem(
    value: subject['value'],
    child: Text(subject['label'],
    style: TextStyle(fontSize: 14)),
    );
    }).toList(),
    ),
    ],
    ),
    ),
    ],
    ),
    ],
    ),
    ),
    ],
    ),
    ),



    // Check if the students list is empty and display a message if so
              if (students.isEmpty)
                Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Text(
                    'No students found for this class.',
                    style: TextStyle(fontSize: 16, color: Colors.red),
                  ),
                )
              else
              // List of Students and Input Fields for Marks
              // In the ListView.builder for students
                Expanded(
                  child: ListView.builder(
                    itemCount: students.length,
                    itemBuilder: (context, index) {
                      Student student = students[index];
                      return Card(
                        margin: EdgeInsets.symmetric(vertical: 8, horizontal: 16), // More vertical space
                        child: Padding(
                          padding: const EdgeInsets.all(10), // Consistent padding
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              // Display Roll Number and Full Name
                              Text(
                                '${index + 1}. ${student.rollNo} - ${student.firstName} ${student.middleName} ${student.lastName}',
                                style: TextStyle(fontSize: 14, fontWeight: FontWeight.bold),
                                maxLines: 1,
                                overflow: TextOverflow.ellipsis,
                              ),
                              SizedBox(height: 8), // Space between name and input fields

                              // Input Fields for Marks
                              if (subjectObject?.is_grading == 0) ...[
                                Row(
                                  children: [
                                    // Theory Marks Input
                                    Expanded(
                                      child: TextField(
                                        style: TextStyle(fontSize: 12),
                                        controller: TextEditingController(text: _theoryMarks[student.rollNo]),
                                        onChanged: (value) {
                                          _theoryMarks[student.rollNo] = value;
                                          int? parsedValue = int.tryParse(value);
                                          if (parsedValue != null && parsedValue > subjectObject!.theoryMaxMarks) {
                                            ScaffoldMessenger.of(context).showSnackBar(
                                              SnackBar(
                                                content: Text('Theory Marks must be ' + subjectObject!.theoryMaxMarks.toString() + ' or less!'),
                                                duration: Duration(seconds: 2),
                                              ),
                                            );
                                          }
                                        },
                                        keyboardType: TextInputType.number,
                                        decoration: InputDecoration(
                                          labelText: 'Theory Marks' + (subjectObject != null ? '/' + subjectObject!.theoryMaxMarks.toString() : ''),
                                          labelStyle: TextStyle(fontSize: 10),
                                          border: OutlineInputBorder(
                                            borderSide: BorderSide(color: Colors.black),
                                          ),
                                          enabledBorder: OutlineInputBorder(
                                            borderSide: BorderSide(color: Colors.black),
                                          ),
                                          focusedBorder: OutlineInputBorder(
                                            borderSide: BorderSide(color: Colors.black),
                                          ),
                                        ),
                                      ),
                                    ),
                                    SizedBox(width: 8), // Space between inputs

                                    // Practical Marks Input
                                    Expanded(
                                      child: TextField(
                                        enabled: (subjectObject != null ? subjectObject!.practicalMaxMarks > 0 : true),
                                        style: TextStyle(fontSize: 12),
                                        controller: TextEditingController(text: _practicalMarks[student.rollNo]),
                                        onChanged: (value) {
                                          _practicalMarks[student.rollNo] = value;
                                          int? parsedValue = int.tryParse(value);
                                          if (parsedValue != null && parsedValue > subjectObject!.practicalMaxMarks) {
                                            ScaffoldMessenger.of(context).showSnackBar(
                                              SnackBar(
                                                content: Text('Practical Marks must be ' + subjectObject!.practicalMaxMarks.toString() + ' or less!'),
                                                duration: Duration(seconds: 2),
                                              ),
                                            );
                                          }
                                        },
                                        keyboardType: TextInputType.number,
                                        decoration: InputDecoration(
                                          labelText: 'Practical Marks' + (subjectObject != null ? '/' + subjectObject!.practicalMaxMarks.toString() : ''),
                                          labelStyle: TextStyle(fontSize: 10),
                                          border: OutlineInputBorder(
                                            borderSide: BorderSide(color: Colors.black),
                                          ),
                                          enabledBorder: OutlineInputBorder(
                                            borderSide: BorderSide(color: Colors.black),
                                          ),
                                          focusedBorder: OutlineInputBorder(
                                            borderSide: BorderSide(color: Colors.black),
                                          ),
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                              ] else if (subjectObject?.is_grading == 1) ...[
                                // Show grade dropdown if is_grading is 1
                                Row(
                                  children: [
                                    // Dropdown for grade
                                    Container(
                                      decoration: BoxDecoration(
                                        border: Border(
                                          bottom: BorderSide(color: Colors.black),
                                        ),
                                      ),
                                      width: 300,
                                      child: DropdownButtonFormField<String>(
                                        value: _grades[student.rollNo],
                                        hint: Text('Grade'),
                                        style: TextStyle(fontSize: 12, color: Colors.black),
                                        onChanged: (value) {
                                          setState(() {
                                            _grades[student.rollNo] = value!;
                                          });
                                        },
                                        items: ['Grade','A', 'B', 'C', 'D', 'E', 'F'].map((grade) {
                                          return DropdownMenuItem<String>(
                                            value: grade,
                                            child: Text(
                                              grade,
                                              style: TextStyle(fontSize: 12),
                                            ),
                                          );
                                        }).toList(),
                                      ),
                                    ),
                                  ],
                                ),
                              ],

                              SizedBox(height: 8), // Space before remarks input

                              // Always show remarks input field
                              TextField(
                                controller: TextEditingController(text: _remarks[student.rollNo]),
                                style: TextStyle(fontSize: 12),
                                onChanged: (value) {
                                  _remarks[student.rollNo] = value; // Store the remark for this student
                                },
                                decoration: InputDecoration(
                                  labelText: 'Remarks',
                                  labelStyle: TextStyle(fontSize: 10),
                                  border: OutlineInputBorder(
                                    borderSide: BorderSide(color: Colors.black),
                                  ),
                                  enabledBorder: OutlineInputBorder(
                                    borderSide: BorderSide(color: Colors.black),
                                  ),
                                  focusedBorder: OutlineInputBorder(
                                    borderSide: BorderSide(color: Colors.black),
                                  ),
                                ),
                              ),
                            ],
                          ),
                        ),
                      );
                    },
                  ),
                ),



              SizedBox(height: 16), // Space before the submit button
              ElevatedButton(
                onPressed: _submitMarks,
                child: Text('Submit Marks', style: TextStyle(fontSize: 16)),
                style: ElevatedButton.styleFrom(
                  padding: EdgeInsets.symmetric(vertical: 12, horizontal: 20), // Increased padding for the button
                ),
              ),
            ],
          ),

          // Overlay for loading indicator
          if (_loading)
            Container(
              color: Colors.black54, // Semi-transparent background
              child: Center(
                child: CircularProgressIndicator(), // Loading spinner
              ),
            ),
        ],
      ),
    );
  }
}
