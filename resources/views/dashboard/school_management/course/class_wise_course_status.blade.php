@extends('layouts.dashboardapp')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="pd-20 card-box mb-30">
            <h4 class="text-blue h4">Syllabus Management</h4>

            <div class="row">
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Class</label>
                        <select id="class-select" class="form-control">
                            <option value="">Select Class</option>
                            @foreach ($classes as $class)
                                <option value='{{ $class->class_slug }}'>{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label>Section</label>
                        <select id="section-select" class="form-control">
                            <option value="">-Select-</option>
                            @foreach ($sections as $section)
                                <option value="{{ $section['value'] }}">{{ $section['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <label>Medium</label>
                    <select id="medium-select" class="form-control">
                        <option value="ENGLISH">ENGLISH</option>
                        <option value="HINDI">HINDI</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Stream</label>
                    <select id="stream-select" class="form-control">
                        @foreach ($streams as $stream)
                            <option value="{{ $stream['value'] }}">{{ $stream['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Side</label>
                    <select id="side-select" class="form-control">
                        <option value="ALL">ALL</option>
                        @foreach ($sides as $side)
                            <option value="{{ $side['value'] }}">{{ $side['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>&nbsp;</label><br>
                    <button type="button" id="fetch-syllabus" class="btn btn-primary btn-block">
                        <i class="fa fa-search"></i> Load Syllabus
                    </button>
                </div>
            </div>
        </div>

        <div id="action-bar" class="mb-3 text-right" style="display:none;">
            <button type="button" class="btn btn-dark shadow-sm" onclick="printAllSyllabus()">
                <i class="fa fa-print"></i> Print Full Syllabus
            </button>
        </div>

        <div id="syllabus-accordion" class="accordion mt-3">
            </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
/**
 * Helper to handle printing
 * @param {string} htmlContent - The HTML to print
 * @param {string} title - The Header Title
 */
function triggerPrint(htmlContent, title) {
    const printWindow = window.open('', '', 'height=700,width=900');
    printWindow.document.write('<html><head><title>Syllabus - ' + title + '</title>');
    printWindow.document.write('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">');
    printWindow.document.write(`
        <style>
            body { padding: 40px; font-family: sans-serif; }
            .print-header { text-align: center; border-bottom: 2px solid #333; margin-bottom: 30px; padding-bottom: 10px; }
            .subject-block { margin-bottom: 40px; page-break-inside: avoid; }
            .subject-title { background: #eee; padding: 10px; border: 1px solid #ccc; font-weight: bold; text-transform: uppercase; }
            .book-title { color: #1b00ff; font-weight: bold; margin-top: 15px; display: block; }
            table { width: 100%; border-collapse: collapse; margin-top: 5px; }
            th, td { border: 1px solid #999 !important; padding: 8px !important; }
            .no-print { display: none !important; }
        </style>
    `);
    printWindow.document.write('</head><body>');
    printWindow.document.write('<div class="print-header"><h1>Syllabus Report</h1><p>' + title + '</p></div>');
    printWindow.document.write(htmlContent);
    printWindow.document.write('</body></html>');
    
    printWindow.document.close();
    printWindow.focus();
    
    setTimeout(function() {
        printWindow.print();
        printWindow.close();
    }, 750);
}

// Print specific Book
function printSection(divId, subjectName, bookName) {
    const content = document.getElementById(divId).innerHTML;
    const title = subjectName + " - " + bookName;
    triggerPrint(content, title);
}

// Print Everything
function printAllSyllabus() {
    const classVal = $('#class-select option:selected').text();
    const sectionVal = $('#section-select option:selected').text();
    const content = $('#syllabus-accordion').html();
    triggerPrint(content, "Full Syllabus: " + classVal + " (" + sectionVal + ")");
}

$(document).ready(function() {
    $('#fetch-syllabus').on('click', function() {
        const btn = $(this);
        const data = {
            class: $('#class-select').val(),
            section: $('#section-select').val(),
            medium: $('#medium-select').val(),
            stream: $('#stream-select').val(),
            side: $('#side-select').val()
        };

        if(!data.class || !data.section) {
            alert("Please select Class and Section.");
            return;
        }

        btn.html('<i class="fa fa-spinner fa-spin"></i> Loading...').prop('disabled', true);
        $('#action-bar').hide();

        const apiUrl = `https://sniic.in/api/getSyllabusList/{{$client}}?class_slug=${data.class}&section=${data.section}&stream=${data.stream}&side=${data.side}&medium=${data.medium}`;

        $.ajax({
            url: apiUrl,
            type: 'GET',
            success: function(response) {
                btn.html('<i class="fa fa-search"></i> Load Syllabus').prop('disabled', false);
                const container = $('#syllabus-accordion');
                container.empty();

                if (response.status === "SUCCESS" && response.data.length > 0) {
                    $('#action-bar').show();
                    
                    const groupedBySubject = {};
                    response.data.forEach(item => {
                        if (!groupedBySubject[item.subject_slug]) groupedBySubject[item.subject_slug] = [];
                        groupedBySubject[item.subject_slug].push(item);
                    });

                    let subIdx = 0;
                    for (const subject in groupedBySubject) {
                        subIdx++;
                        let subjectCard = `
                        <div class="card mb-3 border-radius-10 subject-block">
                            <div class="card-header bg-primary cursor-pointer collapsed no-print" data-toggle="collapse" data-target="#subContent${subIdx}">
                                <h5 class="mb-0 text-white font-16">
                                    <i class="fa fa-folder mr-2"></i> ${subject}
                                    <span class="float-right toggle-icon"><i class="fa fa-plus"></i></span>
                                </h5>
                            </div>
                            <div class="subject-title d-none d-print-block">${subject}</div>

                            <div id="subContent${subIdx}" class="collapse">
                                <div class="card-body p-0">
                                    ${groupedBySubject[subject].map((book, bookIdx) => {
                                        const uniqueId = `area_${subIdx}_${bookIdx}`;
                                        return `
                                        <div class="book-group border-bottom p-2">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="book-title">
                                                    <i class="fa fa-book mr-1"></i> ${book.book_name} (${book.subject_part})
                                                </span>
                                                <button type="button" class="btn btn-sm btn-outline-danger no-print" onclick="printSection('${uniqueId}', '${subject}', '${book.book_name}')">
                                                    <i class="fa fa-print"></i> Print Book
                                                </button>
                                            </div>
                                            
                                            <div id="${uniqueId}">
                                                <table class="table mb-0 table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th width="15%">Ch. No</th>
                                                            <th>Chapter Name</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        ${book.chapters.map(ch => `
                                                            <tr>
                                                                <td>${ch.chapter_no}</td>
                                                                <td class="text-uppercase small font-weight-bold">${ch.chapter_name}</td>
                                                            </tr>
                                                        `).join('')}
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>`;
                                    }).join('')}
                                </div>
                            </div>
                        </div>`;
                        container.append(subjectCard);
                    }
                } else {
                    container.html('<div class="alert alert-warning text-center">No syllabus data found.</div>');
                }
            },
            error: function() {
                btn.html('<i class="fa fa-search"></i> Load Syllabus').prop('disabled', false);
                alert("Connection error.");
            }
        });
    });
});
</script>

<style>
    .cursor-pointer { cursor: pointer; }
    .border-radius-10 { border-radius: 8px !important; overflow: hidden; }
    .card-header .toggle-icon i:before { content: "\f068"; }
    .card-header.collapsed .toggle-icon i:before { content: "\f067"; }
    .text-blue { color: #1b00ff; }
    .font-16 { font-size: 16px; }
    
    /* Ensure tables look good in the UI but print buttons hide during a full page print */
    @media print {
        .no-print { display: none !important; }
        .collapse { display: block !important; height: auto !important; }
    }
</style>
@endsection