
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #E6E8C8;
            margin: 0;
        }
        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #C5CA98;
            padding: 22px 15px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
        .profile-section {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 10px;
            color: #232F3E;
            font-size: 16px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }
        .profile-section i {
            font-size: 28px;
        }
        .sidebar-divider {
            border: 0;
            border-top: 1px solid #7C8256;
            margin: 15px 5px;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 10px 0;
        }
        .sidebar-menu li {
            margin-bottom: 10px;
        }
        .sidebar-menu a,
        .sidebar-logout a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 12px;
            text-decoration: none;
            color: #232F3E;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }
        .sidebar-menu a i,
        .sidebar-logout a i {
            font-size: 19px;
        }
        .sidebar-menu a:hover,
        .sidebar-logout a:hover,
        .sidebar-menu li.active a {
            background-color: #A3AA70;
            color: #000000;
        }
        .sidebar-logout {
            margin-top: auto;
        }
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 22px;
        }
        .summary-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.18) !important;
        }
        .calendar-cell {
            min-height: 75px;
            border: 1px solid #DBEAFE;
            border-radius: 8px;
            text-align: center;
            padding: 8px;
            overflow-wrap: anywhere;
        }
        .month-picker-box {
            display: none;
            z-index: 1050;
            width: 235px;
            top: 45px;
            left: 50%;
            transform: translateX(-50%);
        }
        @media (max-width: 768px) {
            .dashboard-wrapper {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                min-height: auto;
            }
            .sidebar-logout {
                margin-top: 10px;
            }
            .main-content {
                padding: 12px;
            }
        }
    </style>
</head>
@php
    $monthNumber = (int) request('attendance_month', date('n'));
    $selectedYear = (int) request('attendance_year', date('Y'));
    $totalDays = cal_days_in_month(
        CAL_GREGORIAN,
        $monthNumber,
        $selectedYear
    );

    $firstDay = date(
        'w',
        strtotime(sprintf('%04d-%02d-01', $selectedYear, $monthNumber))
    );

    $holidayRecords = App\Models\Holiday::whereMonth('date', $monthNumber)
        ->whereYear('date', $selectedYear)
        ->get()
        ->keyBy('date');
@endphp
<body>
<div class="dashboard-wrapper">
    <div class="sidebar">
        <div class="profile-section">
            <i class="bi bi-person-circle"></i>
            <span>Welcome, {{ Auth::user()->name }}</span>
        </div>
        <hr class="sidebar-divider">
        <ul class="sidebar-menu">
           <li class="{{ !request('section') && request()->is('userRead') ? 'active' : '' }}">
    <a href="{{ url('/userRead') }}">
        <i class="bi bi-calendar-check"></i>
        <span><b>Attendance Record</b></span>
    </a>
</li>
         <li class="{{ request('section') == 'userMedicalLeave' ? 'active' : '' }}">
    <a href="{{ url('/userRead?section=userMedicalLeave') }}">
        <i class="bi bi-hospital"></i>
        <span><b>Medical Leave Request</b></span>
    </a>
</li>
<li class="{{ request()->is('yearlyHolidayUser') ? 'active' : '' }}">
    <a href="{{ url('/userRead?section=yearlyHolidayUser') }}">
        <i class="bi bi-calendar-event"></i>
        <span><b>Holiday List</b></span>
    </a>
</li>

    <li>
    <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
        <i class="bi bi-box-arrow-right"></i>
        <span><b>Logout</b></span>
    </a>
</li>   

        </ul>

       
    </div>
    <div class="main-content">
        @if(request('section') == 'yearlyHolidayUser')
        @include('yearlyHolidayUser')

        @elseif(request('section') == 'userMedicalLeave')
    @include('userMedicalLeave')
@else
    <div id="attendance">
        <h2 class="text-center mb-4">
            <b>📋 Attendance Record</b>
        </h2>
        <div class="modal fade" id="logoutModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center p-4">
                        <h3 class="mb-3">Are you sure?</h3>
                        <p class="text-muted">
                            Are you sure you want to logout?
                        </p>
                        <form action="/logout" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                Logout
                            </button>
                            <button type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                Cancel
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid px-2 mt-3">
            <div class="row g-3 align-items-stretch">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 shadow summary-card rounded-4 h-100
                                d-flex flex-column justify-content-center align-items-center"
                         style="background-color:#FFFFFF; min-height:125px;">

                        <label class="text-dark mb-2">
                            <b>
                                <i class="bi bi-calendar2-check-fill me-2"></i>
                                Select a month
                            </b>
                        </label>
                        <div class="position-relative">
                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    id="monthButton">

                                {{ date('M', mktime(0, 0, 0, $monthNumber, 1)) }}
                                - {{ $selectedYear }} ▾
                            </button>
                            <div id="monthPicker"
                                 class="month-picker-box bg-white border rounded shadow p-3 position-absolute">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <button type="button"
                                            class="btn btn-sm btn-light"
                                            onclick="changeYear(-1)">
                                        ❮
                                    </button>
                                    <b id="yearText"></b>
                                    <button type="button"
                                            class="btn btn-sm btn-light"
                                            onclick="changeYear(1)">
                                        ❯
                                    </button>
                                </div>
                                <div class="row g-2">
                                    @foreach(['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] as $i => $m)
                                        <div class="col-4">
                                            <button type="button"
                                                    class="btn btn-sm w-100 month-btn text-dark border"
                                                    data-month="{{ $i+1 }}">
                                                {{ $m }}
                                            </button>
                                        </div>
                                    @endforeach
                                    <div class="col-12">
                                        <button type="button"
                                                class="btn btn-sm btn-secondary w-100"
                                                id="cancelPicker">
                                            Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 rounded-4 text-center h-100 shadow summary-card"
                         style="background-color:#A8D5A2; min-height:125px;">
                        <h2 class="mb-1">{{ $totalPresent }}</h2>
                        <b class="text-dark">✅ Total Present</b>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 rounded-4 text-center h-100 shadow summary-card"
                         style="background-color:#F08A8A; min-height:125px;">

                        <h2 class="mb-1">{{ $totalAbsent }}</h2>
                        <b class="text-dark">❌ Total Absent</b>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 rounded-4 text-center h-100 shadow summary-card"
                         style="background-color:#F5C97B; min-height:125px;">

                        <h2 class="mb-1">{{ $totalMedical }}</h2>
                        <b class="text-dark">🏨 Total Medical Leave</b>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid mt-4 px-2 mb-3">
            <div class="row g-4">
                <div class="col-12">
                    <div class="shadow summary-card rounded-4 p-3 p-md-4"
                         style="background-color:#FFFFFF;">
                        <div class="d-flex align-items-center justify-content-center mb-4 mt-4">
                            <h5 class="mb-0 text-dark">
                                🗓️ <b>My Monthly Attendance</b>
                            </h5>
                            <span class="btn btn-sm btn-info ms-3">
                                {{ date('M', mktime(0, 0, 0, $monthNumber, 1)) }}
                                - {{ $selectedYear }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between gap-2 text-center fw-bold mb-2">
                            @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day)
                                <div class="rounded text-dark d-flex justify-content-center align-items-center"
                                     style="background-color:#FFFFFF; width:14.28%; height:38px; font-size:13px;">
                                    {{ $day }}
                                </div>
                            @endforeach
                        </div>
                        <div style="display:grid; grid-template-columns:repeat(7, 1fr); gap:8px;">
                            @for($i = 0; $i < $firstDay; $i++)
                                <div style="min-height:75px;"></div>
                            @endfor
                            @for($i = 1; $i <= $totalDays; $i++)
                                @php
                                    $cellDate = sprintf(
                                        '%04d-%02d-%02d',
                                        $selectedYear,
                                        $monthNumber,
                                        $i
                                    );
                                    $record = $attendanceRecords->firstWhere('date', $cellDate);
                                    $status = $record ? $record->status : '';
                                    $isSunday = date('N', strtotime($cellDate)) == 7;
                                    $holiday = $holidayRecords->get($cellDate);
                                    $isHoliday = $isSunday || $holiday !== null || $status == 'H';
                                    $color = $isHoliday
                                        ? 'bg-secondary-subtle text-secondary'
                                        : (
                                            $status == 'P' ? 'bg-success-subtle text-success'
                                            : (
                                                $status == 'A' ? 'bg-danger-subtle text-danger'
                                                : (
                                                    $status == 'M' ? 'bg-warning-subtle text-warning'
                                                    : ''
                                                )
                                            )
                                        );
                                @endphp
                                <div class="calendar-cell {{ $color }}">
                                    <b>{{ $i }}</b>
                                    <br>
                                    <b>
                                        @if($isHoliday)
                                            H
                                            @if($holiday)
                                                <small class="d-block" style="font-size:9px;">
                                                    {{ $holiday->reason }}
                                                </small>
                                            @endif
                                        @elseif($status == 'P')P
                                        @elseif($status == 'A')A
                                        @elseif($status == 'M')M
                                        @endif
                                    </b>
                                </div>
                            @endfor
                        </div>
                        <div class="d-flex justify-content-center align-items-center flex-wrap gap-4 mt-4">
                            <span class="text-success">
                                <b>P</b> - Present
                            </span>
                            <span class="text-danger">
                                <b>A</b> - Absent
                            </span>
                            <span class="text-warning">
                                <b>M</b> - Medical
                            </span>
                            <span class="text-secondary">
                                <b>H</b> - Holiday
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show
                        position-fixed top-0 start-50 translate-middle-x mt-2"
                 style="z-index:2000;"
                 role="alert">
                {{ session('success') }}
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

    </div>
        </div>
@endif
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let monthButton = document.getElementById('monthButton');

    if (monthButton) {

        let year = {{ $selectedYear }};
        let month = {{ $monthNumber }};

        let picker = document.getElementById('monthPicker');

        monthButton.onclick = () => {
            picker.style.display =
                picker.style.display === 'block' ? 'none' : 'block';
        };

        document.getElementById('cancelPicker').onclick = () => {
            picker.style.display = 'none';
            year = {{ $selectedYear }};
            month = {{ $monthNumber }};
            showPicker();
        };

        function showPicker() {
            document.getElementById('yearText').textContent = year;

            document.querySelectorAll('.month-btn').forEach(btn => {
                let selected = Number(btn.dataset.month) == month;

                btn.classList.toggle('bg-primary', selected);
                btn.classList.toggle('text-white', selected);
            });
        }

        function changeYear(value) {
            year += value;
            showPicker();
        }

        document.querySelectorAll('.month-btn').forEach(btn => {
            btn.onclick = function() {
                month = Number(this.dataset.month);

                let url = new URL(window.location.href);

                url.searchParams.set('attendance_month', month);
                url.searchParams.set('attendance_year', year);

                window.location.href = url;
            };
        });

        showPicker();
    }
</script>
</body>
</html>