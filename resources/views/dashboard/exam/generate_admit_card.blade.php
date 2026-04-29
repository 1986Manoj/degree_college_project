@extends('layouts.dashboardapp')

@section('content')
<div class="container no-print">
    <div class="card p-3 mb-4 shadow-sm border-0">
        <div class="row">
            <div class="col-md-2 col-sm-6">
                <div class="form-group mb-1">
                    <label class="small font-weight-bold">Class</label>
                    <select id="class-select" name="class" class="form-control form-control-sm">
                        <option value="">Select Class</option>
                        @foreach ($classes as $class)
                            <option value='{{ $class->class_slug }}'>{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-1 col-sm-6">
                <div class="form-group mb-1">
                    <label class="small font-weight-bold">Section</label>
                    <select id="section" name="section" class="form-control form-control-sm">
                        @foreach ($sections as $section)
                            <option value='{{ $section['value'] }}'>{{ $section['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-1 col-sm-6">
                <div class="form-group mb-1">
                    <label class="small font-weight-bold">Medium</label>
                    <select id="medium" name="medium" class="form-control form-control-sm">
                        @foreach ($mediums as $medium)
                            <option value='{{ $medium['value'] }}'>{{ $medium['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="form-group mb-1">
                    <label class="small font-weight-bold">Stream</label>
                    <select id="stream" name="stream" class="form-control form-control-sm">
                        @foreach ($streams as $stream)
                            <option value='{{ $stream['value'] }}'>{{ $stream['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="form-group mb-1">
                    <label class="small font-weight-bold">Side</label>
                    <select id="side" name="side" class="form-control form-control-sm">
                        @foreach ($sides as $side)
                            <option value='{{ $side['value'] }}'>{{ $side['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="col-md-2 col-sm-6">
                <div class="form-group mb-1">
                    <label class="small font-weight-bold">Exam</label>
                    <select id="exam-select" name="exam" class="form-control form-control-sm">
                        <option value="">1. Click Load List</option>
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <label>&nbsp;</label>
                <button type="button" id="load-exam-button" class="btn btn-dark btn-sm btn-block">Load Exam List</button>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-3">
                <input type="text" id="class_roll_no" class="form-control form-control-sm" placeholder="Roll No (Optional)">
            </div>
            <div class="col-md-3">
                <button type="button" id="admit-card-button" class="btn btn-primary btn-sm btn-block">2. Generate Cards</button>
            </div>
            <div class="col-md-3">
                <button id="printAdmitCards" class="btn btn-success btn-sm btn-block">3. Print Cards</button>
            </div>
        </div>
    </div>
</div>

<div id="printableContent"></div>

<style>
/* Base Style Improvements */
#printableContent { width: 100%; padding: 0; margin: 0 auto; display: block; }

.id-card-wrapper { 
    width: 100%; 
    box-sizing: border-box; 
    padding: 2mm 8mm; /* Side padding for punch holes or safety */
    page-break-inside: avoid;
}

.id-card { 
    background: #fff; 
    border: 2px solid #000; 
    padding: 3px 10px; 
    border-radius: 5px; 
    box-sizing: border-box; 
    position: relative;
    z-index: 1;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    width: 100%; /* Take full available width */
}

.id-card::before {
    content: "";
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    width: 250px; height: 250px;
    background-image: var(--bg-logo);
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
    opacity: 0.08; z-index: -1; 
}

@media print {
    @page { 
        size: A4 portrait; 
        margin: 0mm; /* Browser margins zeroed */
    }
    body { margin: 0; padding: 0; -webkit-print-color-adjust: exact; }
    body * { visibility: hidden; }
    
    #printableContent, #printableContent * { visibility: visible !important; }
    #printableContent { 
        position: absolute; 
        left: 0; 
        top: 0; 
        width: 100% !important; 
        margin: 0 !important;
        padding: 0 !important;
    }

    .id-card-wrapper { 
        width: 100% !important;
        height: 33.33vh; /* Exact 1/3 of A4 height */
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .id-card { 
        height: 96%; /* Slight gap between cards */
        width: 100%;
        border: 2.5px solid #000; 
    }
    
    .id-card-wrapper:nth-child(3n) { page-break-after: always; }
    .no-print { display: none !important; }
}

/* Internal elements - No changes to logic */
.school-name { margin: 0; font-size: 22px; font-weight: 900; text-transform: uppercase; line-height: 1.1; }
.admit-badge { margin: 2px 0; padding: 2px 15px; font-size: 14px; font-weight: 900; border: 2px solid #000; border-radius: 3px; display: inline-block; }

.detail-container { 
    display: flex; 
    width: 100%; 
    margin-top: 5px; 
    border-top: 1.5px solid #000;
    border-bottom: 1.5px solid #000;
    padding: 4px 0;
}
.detail-col { flex: 1; display: flex; flex-direction: column; justify-content: center; }
.detail-item { font-size: 14px; font-weight: 800; line-height: 1.2; padding-left: 5px; }

.photo-col { width: 85px; display: flex; justify-content: flex-end; padding-right: 2px; }
.student-photo-box {
    width: 70px;
    height: 80px;
    border: 1.5px solid #000;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
}
.student-photo-box img { width: 100%; height: 100%; object-fit: cover; }

.shift-time-label { font-size: 13px; font-weight: 800; margin: 4px 0; text-align: center; }

.dateSheetTable { width: 100%; border-collapse: collapse; }
.dateSheetTable th { 
    background-color: #f2f2f2 !important; 
    font-size: 14px; 
    padding: 2px;
}
.dateSheetTable td { 
    border: 1.2px solid #000; 
    padding: 3px 2px; 
    text-align: center; 
    font-size: 14.5px; 
    font-weight: 800; 
    line-height: 1.1;
}

.sign-section { margin-top: auto; padding-top: 5px; }
.signature-container { height: 35px; display: flex; align-items: flex-end; justify-content: center; }
.signature-label { border-top: 1.5px solid #000; font-size: 12px; font-weight: bold; width: 85%; margin: 0 auto; text-align: center; }

.notice-section { 
    margin-top: 3px; 
    border-top: 1.5px solid #000; 
    padding: 2px 5px; 
    margin-left: -10px; 
    margin-right: -10px; 
    width: calc(100% + 20px);
}
.notice-section p { margin: 0; font-size: 11px; font-weight: 700; text-align: center; }
</style>

<script>
// No changes made to script as per your request to keep structure same
$(document).ready(function() {
    const client = "{{ $client }}";
    const signONE = "{{ asset(getSchoolPrincipalSignatureByClass($client, 'ONE')) }}";
    const signTEN = "{{ asset(getSchoolPrincipalSignatureByClass($client, 'TEN')) }}";

    const monthNamesEn = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    const currentMonthEn = monthNamesEn[new Date().getMonth()];

    let examData = { schedule: [], details: {} };

    $('#load-exam-button').on('click', function() {
        let cls = $("#class-select").val();
        if(!cls) return alert('Select Class');
        $.get('/api/exam_list/' + client, { class: cls }, function(res) {
            let options = '<option value="">Select Exam</option>';
            if(res.exams) res.exams.forEach(e => options += `<option value="${e.id}">${e.exam_name}</option>`);
            $('#exam-select').html(options);
        });
    });

    $('#admit-card-button').on('click', function() {
        const examId = $('#exam-select').val();
        if(!examId) return alert('Select Exam');
        $('#printableContent').html('<h4 class="text-center no-print">Generating...</h4>');

        $.when(
            $.get(`/api/getExamShedule/${client}`, { exam_id: examId }),
            $.get(`/${client}/exam/${examId}/details`),
            $.get(`/${client}/studentListWithCompleteInfoForAdmitCard`, {
                class: $("#class-select").val(),
                section: $("#section").val(),
                medium: $("#medium").val(),
                side: $("#side").val(),
                stream: $("#stream").val(),
                class_roll_no: $("#class_roll_no").val()
            })
        ).done(function(resSched, resDet, resStud) {
            examData.schedule = resSched[0].data;
            examData.details = resDet[0].exam;
            renderCards(resStud[0].students);
        });
    });

    function renderCards(students) {
        let html = '';
        const s1 = formatTime(examData.details.shift1_start_time) + ' to ' + formatTime(examData.details.shift1_end_time);
        const s2 = formatTime(examData.details.shift2_start_time) + ' to ' + formatTime(examData.details.shift2_end_time);

        students.forEach((s) => {
            const isSen = ["SIX","SEVEN","EIGHT","NINE","TEN","ELEVEN","TWELVE"].includes(s.className?.toUpperCase());
            const logo = isSen ? "{{ asset(getSchoolLogo($client, 'TEN')) }}" : "{{ asset(getSchoolLogoByClass($client, 'ONE')) }}";
            const sName = isSen ? "{{ getSchoolNameByClass($client, 'TEN') }}" : "{{ getSchoolNameByClass($client, 'ONE') }}";
            const sign = isSen ? signTEN : signONE;
            
            const studentPic = s.pic;
            const photoUrl = studentPic ? `${studentPic}` : ''; 

            let dobFormatted = '--';
            if(s.dob) {
                let parts = s.dob.split('-');
                dobFormatted = parts.length === 3 ? parts[2] + '-' + parts[1] + '-' + parts[0] : s.dob;
            }

            // let noticeContent = s?.feesInfo?.status === 'Defaulter' 
            //     ? `<b>Note:</b> Balance fees ₹${s?.feesInfo?.due_fees} till ${currentMonthEn}.` 
            //     : `<b>Note:</b> Admit card is mandatory for examination.`;
            
            let noticeContent = s?.feesInfo?.status === 'Defaulter' 
    ? `<b>Warning:</b> Please clear your pending fees for ${currentMonthEn}. / कृपया ${currentMonthEn} तक की अपनी बकाया फीस जमा करें।` 
    : `<b>Note:</b> Admit card is mandatory for examination. / परीक्षा के लिए प्रवेश पत्र अनिवार्य है।`;

            html += `
            <div class="id-card-wrapper">
                <div class="id-card" style="--bg-logo: url('${logo}')">
                    <div class="school-header text-center">
                        <table width="100%">
                            <tr>
                                <td width="12%"><img src="${logo}" width="50"></td>
                                <td width="76%">
                                    <h3 class="school-name">${sName}</h3>
                                    <div class="admit-badge">ADMIT CARD</div>
                                    <p style="margin:0; font-size:13px; font-weight:900;">${examData.details.exam_name}</p>
                                </td>
                                <td width="12%"></td>
                            </tr>
                        </table>
                    </div>

                    <div class="detail-container">
                        <div class="detail-col">
                            <div class="detail-item">Name: ${s.full_name}</div>
                            <div class="detail-item">F. Name: ${s.father_name || '--'}</div>
                            <div class="detail-item">DOB: ${dobFormatted}</div>
                        </div>
                        <div class="detail-col">
                            <div class="detail-item">Class: ${s.class} (${s.section})</div>
                            <div class="detail-item">Roll No: ${s.roll_no}</div>
                            <div class="detail-item">Ph: ${s.father_contact || '--'}</div>
                        </div>
                        <div class="photo-col">
                            <div class="student-photo-box">
                                ${photoUrl ? `<img src="https://sniic.in/${photoUrl}" onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\'no-photo-text\'>PHOTO</span>'">` : '<span class="no-photo-text">PHOTO</span>'}
                            </div>
                        </div>
                    </div>

                    <div class="shift-time-label">Shift-I: ${s1} | Shift-II: ${s2}</div>

                    <table class="dateSheetTable" width="100%">
                        <thead><tr><th width="15%">Date</th><th width="25%">Subject</th><th width="10%">Sh.</th><th width="15%">Date</th><th width="25%">Subject</th><th width="10%">Sh.</th></tr></thead>
                        <tbody>${buildTable(examData.schedule)}</tbody>
                    </table>

                    <div class="sign-section">
                        <table width="100%">
                            <tr>
                                <td width="50%" align="center"><span style="font-size:12px; font-weight:bold;">Class Teacher</span></td>
                                <td width="50%" align="center">
                                    <div class="signature-container">
                                        <img src="${sign}" style="height:45px;" onerror="this.style.display='none'">
                                    </div>
                                    <div class="signature-label">Principal Signature</div>
                                </td>
                            </tr>
                        </table>
                    </div>
                        
                    <div class="notice-section">
                        <p>${noticeContent}</p>
                    </div>
                </div> 
            </div>`;
        });
        $('#printableContent').html(html);
    }

    function buildTable(data) {
        let rows = '';
        for (let i = 0; i < data.length; i += 2) {
            let d1 = data[i], d2 = data[i+1];
            rows += `<tr>
                <td>${fmtD(d1.date)}</td><td>${d1.subjects}</td><td>${d1.shift}</td>
                ${d2 ? `<td>${fmtD(d2.date)}</td><td>${d2.subjects.replace(/_/g, ' ')}</td><td>${d2.shift}</td>` : '<td>-</td><td>-</td><td>-</td>'}
            </tr>`;
        }
        return rows;
    }
    function formatTime(t) { if(!t) return '--'; let [h, m] = t.split(':'); let ampm = h >= 12 ? 'PM' : 'AM'; return (h % 12 || 12) + ':' + m + ampm; }
    function fmtD(d) { return d ? d.split('-').reverse().join('-') : ''; }
    $('#printAdmitCards').on('click', () => window.print());
});
</script>
@endsection