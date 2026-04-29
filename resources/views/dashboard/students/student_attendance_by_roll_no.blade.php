<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet"/>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<div class="container-fluid">

    <input type="hidden" id="roll_no" value="{{ $roll_no }}">
    <input type="hidden" id="client" value="{{ $client }}">

    <!-- Loader -->
    <div id="attendance-loader" style="display:none;">
        <p>Loading attendance...</p>
    </div>

    <div id="attendance-content" style="display:none;">

        <!-- Overall Summary -->
        <div class="card p-3 mb-3">
            <h5>Overall Attendance Summary</h5>
            <div id="attendance-summary"></div>
        </div>

        <!-- Monthly Summary -->
        <div class="card p-3 mb-3">
            <h5>Monthly Summary</h5>
            <div id="monthly-summary"></div>
        </div>

        <!-- Calendar -->
        <div class="card p-3">
            <h5>Attendance Calendar</h5>
            <div id="attendance-calendar"></div>
        </div>

    </div>

</div>
<script>
$(document).ready(function () {

    let calendar = null;
    let attendanceLoaded = false;

    // ==============================
    // LOAD WHEN TAB IS OPENED
    // ==============================
    $('a[data-bs-toggle="tab"], a[data-toggle="tab"]').on('shown.bs.tab', function (e) {

        if ($(e.target).attr('href') === '#attendance') {

            if (!attendanceLoaded) {
                loadAttendance();
            } else {
                setTimeout(function(){
                    if(calendar){
                        calendar.render();
                        calendar.updateSize();
                    }
                }, 300);
            }
        }
    });

    // ==============================
    // LOAD ATTENDANCE API
    // ==============================
    function loadAttendance() {

        let rollNo = $('#roll_no').val();
        let client = $('#client').val();

        $('#attendance-loader').show();
        $('#attendance-content').hide();

        $.ajax({
            url: "/" + client + "/filterStudentAttendanceByRollNO",
            type: "GET",
            data: { roll_no: rollNo },

            success: function (response) {

                attendanceLoaded = true;

                $('#attendance-loader').hide();
                $('#attendance-content').show();

                renderOverallSummary(response);
                renderMonthlySummary(response.daily_attendance);
                renderCalendar(response.daily_attendance);
            }
        });
    }

    // ==============================
    // OVERALL SUMMARY
    // ==============================
    function renderOverallSummary(response){

        $('#attendance-summary').html(`
            <div class="row text-center">
                <div class="col-md-3"><strong>Working Days</strong><div>${response.working_days}</div></div>
                <div class="col-md-3 text-success"><strong>Present</strong><div>${response.present_days}</div></div>
                <div class="col-md-3 text-danger"><strong>Absent</strong><div>${response.absent_days}</div></div>
                <div class="col-md-3"><strong>Percentage</strong><div>${response.percentage}%</div></div>
            </div>
        `);
    }

    // ==============================
    // MONTHLY SUMMARY
    // ==============================
    function renderMonthlySummary(dailyData){

        let monthly = {};

        dailyData.forEach(function(item){

            let date = new Date(item.attendance_date);
            let monthYear = date.toLocaleString('default', { month: 'long', year: 'numeric' });

            if(!monthly[monthYear]){
                monthly[monthYear] = { present: 0, absent: 0 };
            }

            if(item.status === "Present"){
                monthly[monthYear].present++;
            } else {
                monthly[monthYear].absent++;
            }
        });

        let html = `<div class="row">`;

        for(let month in monthly){
            html += `
                <div class="col-md-3 mb-3">
                    <div class="border rounded p-2 text-center">
                        <strong>${month}</strong>
                        <div class="text-success">Present: ${monthly[month].present}</div>
                        <div class="text-danger">Absent: ${monthly[month].absent}</div>
                    </div>
                </div>
            `;
        }

        html += `</div>`;

        $('#monthly-summary').html(html);
    }

    // ==============================
    // CALENDAR RENDER
    // ==============================
    function renderCalendar(dailyData){

        let events = [];

        dailyData.forEach(function(item){

            events.push({
                title: item.status,
                start: item.attendance_date,
                allDay: true,
                backgroundColor: item.status === "Present" ? "#28a745" : "#dc3545",
                borderColor: item.status === "Present" ? "#28a745" : "#dc3545"
            });

        });

        let calendarEl = document.getElementById('attendance-calendar');

        if(calendar){
            calendar.destroy();
        }

        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 600,
            handleWindowResize: true,
            events: events
        });

        calendar.render();

        // 🔥 FIX FOR TAB RENDER ISSUE
        setTimeout(function(){
            calendar.updateSize();
            window.dispatchEvent(new Event('resize'));
        }, 400);
    }

});
</script>
