@extends('layouts.dashboardapp')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="pd-20 card-box mb-30">
            <h4 class="text-blue h4">View Exam Syllabus</h4>

            <div class="row">
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Exam Type</label>
                        <select id="exam-type-select" class="form-control">
                            <option value="">-Select-</option>
                            @foreach ($examTypes as $examType)
                                <option value="{{ $examType['value'] }}">{{ $examType['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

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
                    <div class="form-group">
                        <label>Medium</label>
                        <select id="medium-select" class="form-control">
                            <option value="ENGLISH">ENGLISH</option>
                            <option value="HINDI">HINDI</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label>Stream</label>
                        <select id="stream-select" class="form-control">
                            @foreach ($streams as $stream)
                                <option value="{{ $stream['value'] }}">{{ $stream['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label>Side</label>
                        <select id="side-select" class="form-control">
                            <option value="ALL">ALL</option>
                            @foreach ($sides as $side)
                                <option value="{{ $side['value'] }}">{{ $side['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-12 text-right mt-2">
                    <button type="button" id="fetch-syllabus" class="btn btn-primary">
                        <i class="fa fa-search"></i> Load Exam Syllabus
                    </button>
                </div>
            </div>
        </div>

        <div id="action-bar" class="mb-3 text-right" style="display:none;">
            <button type="button" class="btn btn-dark" onclick="printAllSyllabus()">
                <i class="fa fa-print"></i> Print Full Syllabus
            </button>
        </div>

        <div id="syllabus-accordion" class="accordion mt-3"></div>
    </div>
</div>

<style>
    .collapse-btn { text-decoration: none !important; color: #1b00ff; font-weight: 600; width: 100%; text-align: left; padding: 15px 20px; background: #fff; border: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
    .collapse-btn:hover { background: #f9f9f9; }
    .chapter-row { border-bottom: 1px solid #f1f1f1; padding: 10px 0; display: flex; align-items: flex-start; }
    .chapter-no { min-width: 100px; font-weight: bold; color: #777; font-size: 13px; }
    .chapter-name { flex-grow: 1; font-size: 14px; color: #333; }
    .extra-box { background: #fffdf2; border: 1px solid #f1c40f; padding: 15px; border-radius: 6px; }
</style>

<script>
let globalSyllabusData = [];

$(document).ready(function() {
    $('#fetch-syllabus').on('click', function() {
        const btn = $(this);
        const filters = {
            class_slug: $('#class-select').val(),
            exam_slug:  $('#exam-type-select').val(),
            section:    $('#section-select').val(),
            stream:     $('#stream-select').val(),
            side:       $('#side-select').val(),
            medium:     $('#medium-select').val()
        };

        if(!filters.class_slug || !filters.exam_slug) {
            alert("Please select Class and Exam Type first.");
            return;
        }

        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Fetching Data...');

        $.ajax({
            url: 'https://sniic.in/api/getExamSyllabusList/{{$client}}',
            type: 'GET',
            data: filters,
            success: function(response) {
                if (response.status === "FOUND") {
                    globalSyllabusData = response.data;
                    renderSyllabus(response.data);
                    $('#action-bar').show();
                } else {
                    $('#syllabus-accordion').html('<div class="alert alert-warning text-center">No record found.</div>');
                    $('#action-bar').hide();
                }
            },
            complete: function() { btn.prop('disabled', false).html('<i class="fa fa-search"></i> Load Exam Syllabus'); }
        });
    });

    function renderSyllabus(data) {
        let html = '';
        data.forEach((item, index) => {
            let chaptersHtml = '';
            item.chapters.forEach(ch => {
                const name = (ch.chapter_detail && ch.chapter_detail.chapter_name) ? ch.chapter_detail.chapter_name : '---';
                const num  = (ch.chapter_detail && ch.chapter_detail.chapter_no) ? ch.chapter_detail.chapter_no : ch.chapter_id;
                chaptersHtml += `<div class="chapter-row"><span class="chapter-no">Chapter ${num}</span><div class="chapter-name">${name}</div></div>`;
            });

            html += `
            <div class="card mb-2 border-0 shadow-sm">
                <button class="btn collapse-btn" type="button" data-toggle="collapse" data-target="#col${item.id}">
                    <span><i class="fa fa-book mr-2"></i> ${item.subject_slug.replace(/_/g, ' ')}</span>
                    <i class="fa fa-chevron-down"></i>
                </button>
                <div id="col${item.id}" class="collapse ${index === 0 ? 'show' : ''}" data-parent="#syllabus-accordion">
                    <div class="card-body bg-white border-top">
                        <div class="row">
                            <div class="col-md-8">${chaptersHtml || '<p>No chapters assigned.</p>'}</div>
                            <div class="col-md-4">
                                <div class="extra-box">
                                    <h6 class="text-dark font-weight-bold">Instructions:</h6>
                                    <p class="small mb-0">${item.extra_syllabus_points || 'Follow regular textbook.'}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
        });
        $('#syllabus-accordion').html(html);
    }
});

function printAllSyllabus() {
    if (globalSyllabusData.length === 0) return;
    const logoUrl = "{{ asset(getSchoolLogo($client)) }}";
    // Get filter labels for header
    const exam = $('#exam-type-select option:selected').text();
    const className = $('#class-select option:selected').text();
    const section = $('#section-select option:selected').text();
    const stream = $('#stream-select option:selected').text();
    const side = $('#side-select option:selected').text();
    
    let printWin = window.open('', '_blank');
    let html = `<html><head><title>Print Syllabus</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
         .school-header { display: flex; align-items: center; border-bottom: 2px solid #1b00ff; padding-bottom: 10px; margin-bottom: 15px; }
         .header-text { text-align: center; flex-grow: 1; margin-right: 70px; }
        .info-bar { text-align: center; margin-bottom: 20px; font-size: 14px; background: #f9f9f9; padding: 10px; border: 1px solid #ddd; }
        .subject-card { border: 1px solid #000; margin-bottom: 20px; page-break-inside: avoid; }
        .subject-head { background: #eee; padding: 8px 12px; border-bottom: 1px solid #000; font-weight: bold; text-transform: uppercase; }
        .chapter-table { width: 100%; border-collapse: collapse; }
        .chapter-table td { padding: 6px 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        .instr { padding: 8px 12px; font-size: 12px; background: #fffdf2; border-top: 1px solid #eee; }
    </style></head><body>`;

    // School Title and Header
    html += `
               <div class="school-header">
             <img src="${logoUrl}" style="height:70px; width:70px; border-radius:10px; object-fit:contain;">
             <div class="header-text">
                <h2 class="mb-0">{{ getSchoolName($client)}}</h2>
                <h4 style="margin:5px 0;">${exam} SYLLABUS</h4>
                <small>Session: {{getCurrentSession()}} | Date: ${new Date().toLocaleDateString()}</small>
             </div>
             </div>
            `;

    // Main Filter Info (Only once at top)
    html += `<div class="info-bar">
                <strong>Class:</strong> ${className} | 
                <strong>Section:</strong> ${section} | 
                <strong>Stream:</strong> ${stream} | 
                <strong>Side:</strong> ${side} | 
                <strong>Session:</strong> ${globalSyllabusData[0].session}
            </div>`;

    // Subjects Loop
    globalSyllabusData.forEach(item => {
        html += `<div class="subject-card">
                    <div class="subject-head">SUBJECT: ${item.subject_slug.replace(/_/g, ' ')} ${item.subject_part || ''}</div>
                    <table class="chapter-table">`;
        
        item.chapters.forEach(ch => {
            const name = ch.chapter_detail ? ch.chapter_detail.chapter_name : '---';
            const num = ch.chapter_detail ? ch.chapter_detail.chapter_no : ch.chapter_id;
            html += `<tr><td style="width:100px; font-weight:bold;">Chapter ${num}</td><td>${name}</td></tr>`;
        });

        html += `</table>
                 <div class="instr"><strong>Special Instructions:</strong> ${item.extra_syllabus_points || 'Study thoroughly.'}</div>
                 </div>`;
    });

    html += `<div style="margin-top:50px; display:flex; justify-content:space-between;">
                <div style="border-top:1px solid #000; width:200px; text-align:center;">Subject Teacher</div>
                <div style="border-top:1px solid #000; width:200px; text-align:center;">Principal Signature</div>
            </div>`;

    html += `</body></html>`;

    printWin.document.write(html);
    printWin.document.close();
    setTimeout(() => { printWin.print(); printWin.close(); }, 600);
}
</script>
@endsection