@extends('layouts.dashboardapp')

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Class Course Status</h4>
            </div>
        </div>

        <!-- Dropdown for Class and Section -->
        <div>
            <select id="classSelect" class="form-control" style="display:inline-block; width:auto;">
                <option value="">Select Class</option>
                @foreach($schoolclasses as $class)
                    <option value="{{ $class->class_slug }}">{{ $class->class_name }}</option>
                @endforeach
            </select>
            <select id="sectionSelect" class="form-control" style="display:inline-block; width:auto; margin-left: 10px;">
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
                <option value="E">E</option>
            </select>
            <button id="fetchDataBtn" class="btn btn-primary" style="margin-left: 10px;">Fetch Data</button>
        </div>

        <!-- Container for displaying cards -->
        <div id="subjectCardsContainer" class="mt-3"></div>
    </div>
</div>

<!-- Template for a subject card -->
<script type="text/template" id="subjectCardTemplate">
    <div class="card mt-3">
        <div class="card-header">
            <div>
                <h5><%= subject_name %></h5>
            </div>
        </div>
        <div class="card-body d-flex">
            <!-- Left side: Subject info -->
            <div class="col-md-6">

                <p><strong>Teacher:</strong> <%= teacher_name %></p>
                <p><strong>Staff ID:</strong> <%= staff_id %></p>
                <p><strong>Contact:</strong> <%= teacher_contact %></p>
                <p><strong>Total Chapter's:</strong> <%= parseInt(last_chapter_no) %></p>
                <p><strong>Completion:</strong> <%= course_comp_per %>%</p>
            </div>

            <!-- Right side: Chapters details -->
            <div class="col-md-6">

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Chapter No.</th>
                            <th>Chapter Name</th>
                            <th>Description</th>
                            <th>Completion Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <% if (chapters_detail && chapters_detail.length > 0) { %>
                            <% chapters_detail.forEach(function(chapter) { %>
                                <tr>
                                    <td><%= parseInt(chapter.unit_or_chapter_no) %></td>
                                    <td><%= chapter.chapter_name %></td>
                                    <td><%= chapter.description %></td>
                                    <td><%= new Date(chapter.created_at).toLocaleDateString('en-GB') %></td>
                                </tr>
                            <% }); %>
                        <% } else { %>
                            <tr><td colspan="4">No chapters available.</td></tr>
                        <% } %>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</script>

<script src="https://cdn.jsdelivr.net/npm/underscore@1.13.4/underscore-min.js"></script>
<script>
    document.getElementById('fetchDataBtn').addEventListener('click', function () {
        var client = "{{ $client }}"; // Client from Blade template
        const classSlug = document.getElementById('classSelect').value;
        const section = document.getElementById('sectionSelect').value;

        if (!classSlug || !section) {
            alert('Please select both class and section.');
            return;
        }

        fetch(`/api/classWiseSubjectList/${client}?class=${classSlug}&section=${section}`)
            .then(response => response.json())
            .then(data => {
                if (data.subjects && data.subjects.length > 0) {
                    const container = document.getElementById('subjectCardsContainer');
                    container.innerHTML = '';
                    const template = _.template(document.getElementById('subjectCardTemplate').innerHTML);

                    data.subjects.forEach(subject => {
                        container.innerHTML += template(subject);
                    });
                } else {
                    alert('No subjects found.');
                }
            })
            .catch(error => {
                console.error('Error fetching data:', error);
                alert('Failed to fetch data. Please try again.');
            });
    });
</script>

@endsection
