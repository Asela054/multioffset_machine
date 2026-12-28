<?php
include "include/header.php";
include "include/topnavbar.php";
?>
<style>
/* Calendar Container */
#calendar {
    background: #ffffff;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* Header Title */
.fc-toolbar-title {
    font-size: 18px !important;
    font-weight: 600;
}

/* Buttons */
.fc-button {
    background-color: #0d6efd !important;
    border: none !important;
    border-radius: 6px !important;
}

/* Event Style */
.fc-event {
    border: none !important;
    border-radius: 6px !important;
    font-size: 12px;
    padding: 3px;
}

/* Completed */
.event-completed {
    background: linear-gradient(45deg, #28a745, #20c997) !important;
    color: #fff !important;
}

/* Pending */
.event-pending {
    background: linear-gradient(45deg, #ffc107, #fd7e14) !important;
    color: #000 !important;
}

/* Hover */
.fc-event:hover {
    transform: scale(1.03);
    transition: 0.2s;
    cursor: pointer;
}
</style>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav"><?php include "include/menubar.php"; ?></div>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid mt-3">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <!-- Header + Legend -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0 font-weight-bold text-dark">
                                <i class="fas fa-calendar-alt text-primary mr-2"></i>
                                Machine Services Calendar
                            </h4>

                            <div>
                                <span class="badge badge-success px-3 py-2 mr-2">
                                    <i class="fas fa-check-circle"></i> Completed
                                </span>
                                <span class="badge badge-warning px-3 py-2">
                                    <i class="fas fa-clock"></i> Pending
                                </span>
                            </div>
                        </div>

                        <hr>

                        <!-- Calendar -->
                        <div id="calendar"></div>

                    </div>
                </div>

            </div>
        </main>

        <?php include "include/footerbar.php"; ?>
    </div>
</div>

<?php include "include/footerscripts.php"; ?>

<!-- FullCalendar -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {

        initialView: 'dayGridMonth',
        height: 'auto',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek'
        },

        events: "<?= base_url('MachineServicesCalendar/getCalendarData') ?>",

        eventClick: function(info) {

            let status = info.event.extendedProps.status == 1 
                ? '<span class="badge badge-success">Completed</span>' 
                : '<span class="badge badge-warning">Pending</span>';

            Swal.fire({
                title: info.event.title,
                html: `
                    <div style="text-align:left">
                        <b>Estimated Hours:</b> ${info.event.extendedProps.hours}<br><br>
                        <b>Status:</b> ${status}
                    </div>
                `,
                icon: 'info',
                confirmButtonColor: '#0d6efd'
            });
        }

    });

    calendar.render();
});
</script>

<?php include "include/footer.php"; ?>