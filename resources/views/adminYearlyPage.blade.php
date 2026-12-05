<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yearly Holidays</title>
    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            background-color: #F8F9F3;
            color: #2A2A1A;
        }
 .summary-card{
            transition : transform 0.3s ease, box-shadow 0.3s ease;
        }
        .summary-card:hover{
            transform : translateY(-8px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.18) !important;
        }
        /* Responsive 12-Month Grid */
        .months-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 10px;
        }
        @media (max-width: 1199.98px) {
            .months-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        @media (max-width: 767.98px) {
            .months-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 479.98px) {
            .months-grid {
                grid-template-columns: repeat(1, minmax(0, 1fr));
            }
        }

        /* Calendar Cells */
        .calendar-day-cell {
            padding: 4px 1px;
            border-radius: 6px;
            transition: transform 0.12s ease, background-color 0.12s ease;
           
        }
        .calendar-day-cell:hover {
            background-color: #EFF2E4;
            transform: scale(1.08);
            cursor: pointer;
        }
        .holiday-day-cell {
            background-color: #FFF3B0 !important;
            color: #2A2A1A !important;
            font-weight: 700 !important;
            border-radius: 6px;
            box-shadow: inset 0 0 0 1px #E0B800;
            cursor: pointer;
        }
        .holiday-day-cell:hover {
            background-color: #FFE66D !important;
        }
        .today-day-cell {
            box-shadow: inset 0 0 0 1.5px #606C38;
            font-weight: 700;
        }

        /* Legend & Pills */
        .holiday-legend-dot {
            display: inline-block;
            width: 11px;
            height: 11px;
            border-radius: 3px;
            background-color: #FFF3B0;
            border: 1px solid #E0B800;
            vertical-align: middle;
        }
        .today-legend-dot {
            display: inline-block;
            width: 11px;
            height: 11px;
            border-radius: 3px;
            border: 1.5px solid #606C38;
            vertical-align: middle;
        }

        /* Table Styling */
        .holiday-table th {
            background-color: #EFF2E4;
            color: #2A2A1A;
            font-size: 12px;
            font-weight: 700;
            border-bottom: 1.5px solid #D8D8C0 !important;
            padding: 10px 14px;
            white-space: nowrap;
        }
        .holiday-table td {
            font-size: 12.5px;
            color: #333329;
            padding: 10px 14px;
            vertical-align: middle;
            border-bottom: 1px solid #ECECE0;
        }
        .holiday-table tbody tr {
            transition: background-color 0.15s ease;
        }
        .holiday-table tbody tr:hover {
            background-color: #FAFBF5;
        }
        .row-flash {
            background-color: #FFF8D6 !important;
        }
        .btn-action-edit {
            border: 1px solid #7C8256;
            color: #4E5929;
            background: transparent;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 7px;
            transition: all 0.15s ease;
        }
        .btn-action-edit:hover {
            background-color: #7C8256;
            color: #fff;
        }
        .btn-action-delete {
            border: 1px solid #E57373;
            color: #C62828;
            background: transparent;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 7px;
            transition: all 0.15s ease;
        }
        .btn-action-delete:hover {
            background-color: #E57373;
            color: #fff;
        }

        .olive-input:focus {
            border-color: #606C38 !important;
            box-shadow: 0 0 0 0.2rem rgba(124, 130, 86, 0.2) !important;
        }
        /* Delete Confirmation Modal */
.delete-modal-content {
    width: 100%;
    max-width: 460px;
    margin: auto;
    border: none;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 35px rgba(0,0,0,0.25);
}

.delete-icon {
    width: 65px;
    height: 65px;
    background-color: #FDE8E8;
    color: #DC3545;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    margin: 5px auto 15px;
}

.delete-modal-content .btn-delete-confirm {
    background-color: #DC3545;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 9px 25px;
    font-weight: 600;
}
.delete-modal-content .btn-delete-confirm,
.delete-modal-content .btn-delete-cancel {
    display: inline-block;
    cursor: pointer;
    font-size: 13px;
}
.delete-modal-content .btn-delete-confirm:hover {
    background-color: #B02A37;
}

.delete-modal-content .btn-delete-cancel {
    background-color: #F1F2EC;
    color: #444;
    border: 1px solid #D8D8C0;
    border-radius: 8px;
    padding: 9px 25px;
}
.sunday-day-cell {
    color: #F08080 !important;
}
    </style>
</head>
<body>

@php
$selectedYear = (int) ($selectedYear ?? now()->year);
    $todayKey = now()->format('Y-m-d');

 $holidays = $holidays ?? collect();

    // Selected year ke holidays ko 'Y-m-d' => Holiday Name map mein convert karna
  $holidayMap = [];

foreach ($holidays as $holiday) {
    $parsed = \Carbon\Carbon::parse($holiday->date);

    if ((int)$parsed->year === $selectedYear) {
        $key = $parsed->format('Y-m-d');

        $holidayMap[$key] = isset($holidayMap[$key])
            ? $holidayMap[$key] . ', ' . $holiday->reason
            : $holiday->reason;
    }
}

    $totalHolidays = $totalHolidays ?? count($holidayMap);
@endphp

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show text-center"
         role="alert"
         style="position:absolute;
                top:15px;
                left:50%;
                transform:translateX(-50%);
                width:90%;
                max-width:400px;
                z-index:1050;
                border-radius:10px;">

        <strong>{{ session('success') }}</strong>

        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif
<div id="deleteSuccessAlert">
@if(session('deleteSuccess'))
    <div class="alert alert-success alert-dismissible fade show text-center"
         role="alert"
         style="position:absolute;
                top:15px;
                left:50%;
                transform:translateX(-50%);
                width:90%;
                max-width:400px;
                z-index:1050;
                border-radius:10px;">

        <strong>{{ session('deleteSuccess') }}</strong>

        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif
</div>
@if($errors->any())
    <div class="alert alert-danger text-center">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
<!-- Yearly Holiday Header -->
<div class="container-fluid mb-3 mt-0 px-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-3 rounded"
         style="background-color:#C5CA98;">

        <!-- Left Side -->
        <div>
            <h2 class="mb-1"
                style="font-size:30px; font-weight:700; color:#2A2A1A;">
                🗓️ Yearly Holidays
            </h2>

            <h6 class="mb-0"
                style="font-size:12px; margin-left:48px; color:#6B6B4A;">
                Manage holidays for the whole year
            </h6>
        </div>
        <div class="d-flex align-items-center flex-wrap gap-2 ms-auto">
            <button type="button"
                    class="btn px-3 py-2"
                    data-bs-toggle="modal"
                    data-bs-target="#holidayModal"
                    onclick="openAddModal()"
                    style="font-size:12px; background-color:#FDD835; color:#222; font-weight:600; border-radius:10px;">
                + Add Holiday
            </button>
            <div class="d-flex align-items-center px-2"
     style="width:155px; height:36px; background-color:white; border:1.5px solid #7C8256; border-radius:10px;">

    <span style="font-size:12px; font-weight:600; color:#2A2A1A;">
        Year:
    </span>
    <select id="selectedYearInput"
            class="form-select border-0 shadow-none py-0 px-1"
            style="width:98px; font-size:12px; font-weight:600; background:transparent;">

        @for($year = now()->year - 5; $year <= now()->year + 10; $year++)
            <option value="{{ $year }}"
                {{ $selectedYear == $year ? 'selected' : '' }}>
                {{ $year }}
            </option>
        @endfor
    </select>
</div>
            <a href="#holidayListSection"
               class="btn px-3 py-2 text-white text-nowrap text-decoration-none"
               style="font-size:12px; background-color:#7C8256; border-radius:10px;">
                <b>Total Holidays:<span id="headerHolidayCount">{{ $totalHolidays }}</span></b>
                <span class="ms-1">▦</span>
            </a>
        </div>
    </div>
</div>
<div class="container-fluid px-0">
    <div class="months-grid" id="yearlyCalendar">

        @for($month = 1; $month <= 12; $month++)

            @php
                $date = \Carbon\Carbon::create($selectedYear, $month, 1);
                $daysInMonth = $date->daysInMonth;
                $firstDay = $date->dayOfWeek;
            @endphp

            <div class="p-2 rounded-3 shadow-sm summary-card"
                 style="background-color:white; border:1px solid #D8D8C0;">

                <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                    <h6 class="text-center mb-0 w-100"
                        style="font-size:14px; font-weight:700; color:#606C38;">
                        {{ $date->format('F') }}
                    </h6>
                </div>

                <table class="table table-borderless text-center mb-0"
                       style="font-size:11px; table-layout:fixed;">

                    <thead>
                        <tr style="color:#7C8256; font-weight:700;">
                            <th>Su</th>
                            <th>Mo</th>
                            <th>Tu</th>
                            <th>We</th>
                            <th>Th</th>
                            <th>Fr</th>
                            <th>Sa</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php $day = 1; @endphp
                        @for($week = 0; $week < 6; $week++)
                            <tr>
                                @for($weekday = 0; $weekday < 7; $weekday++)
                                    @if(($week == 0 && $weekday < $firstDay) || $day > $daysInMonth)
                                        <td></td>
                                    @else
                                        @php
                                            $currentDateKey = sprintf('%04d-%02d-%02d', $selectedYear, $month, $day);
                                            $isHoliday = array_key_exists($currentDateKey, $holidayMap);
                                            $isToday = ($currentDateKey === $todayKey);
                                            $holidayTitle = $isHoliday ? $holidayMap[$currentDateKey] . ' (Click to view in list)' : 'Click to add holiday on ' . $currentDateKey;
                                        @endphp

                                        <td title="{{ $holidayTitle }}"
                                            data-date="{{ $currentDateKey }}"
                                            data-is-holiday="{{ $isHoliday ? '1' : '0' }}"
                                            onclick="handleCalendarDayClick(this)"
                                            class="calendar-day-cell {{ $isHoliday ? 'holiday-day-cell' : '' }} {{ $isToday ? 'today-day-cell' : '' }}"
                                            style="{{ !$isHoliday && $weekday == 0 ? 'color:#E57373; font-weight:600;' : (!$isHoliday ? 'color:#333;' : '') }}">
                                            {{ $day }}
                                        </td>
                                        @php $day++; @endphp
                                    @endif
                                @endfor
                            </tr>
                            @if($day > $daysInMonth)
                                @break
                            @endif
                        @endfor
                    </tbody>
                </table>
            </div>
        @endfor
    </div>
</div>
<!-- Year-wise Holiday List Table -->
<div id="holidayListSection" class="container-fluid px-0 mt-4">
    <div class="p-3 rounded-3 shadow-sm"
         style="background-color:#FFFFFF; border:1px solid #D8D8C0;">
        <!-- Table Top Bar -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 id="holidayListHeading" class="mb-0"
    style="font-size:18px; font-weight:700; color:#2A2A1A;">
   <b> 📋 {{ $selectedYear }} Holiday List</b>
</h2>
                <small style="font-size:11.5px; color:#6B6B4A;">
                    <span class="holiday-legend-dot me-1"></span><b>Holiday date &nbsp;•&nbsp;</b>
                    <span class="today-legend-dot me-1"></span>Today &nbsp;•&nbsp;
                    Click any date in calendar to view or add
                </small>
            </div>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <!-- Search Input -->
                <input type="text"
                       id="holidaySearchInput"
                       class="form-control form-control-sm olive-input"
                       placeholder="Search holiday or date..."
                       onkeyup="filterHolidayRows()"
                       style="width:190px; font-size:12px; border:1px solid #D8D8C0; border-radius:8px;">
                <button type="button"
                        id="resetFilterBtn"
                        class="btn btn-sm d-none"
                        onclick="resetHolidayFilters()"
                        style="font-size:11.5px; background-color:#EFF2E4; color:#4E5929; border:1px solid #C5CA98; border-radius:8px;">
                    Reset
                </button>

                <span id="tableRecordBadge"
                      class="px-3 py-1 rounded-pill"
                      style="font-size:11.5px; font-weight:600; background-color:#EFF2E4; color:#4E5929; border:1px solid #C5CA98;">
                    Year: {{ $selectedYear }} • {{ count($holidayMap) }} Holidays
                </span>
            </div>
        </div>
        <!-- Responsive Table -->
        <div class="table-responsive">
            <table class="table holiday-table mb-0" id="holidayTable">
                <thead>
                    <tr class="fw-bold">
    <th style="width:60px; font-size:16px; font-weight:700;">#</th>
    <th style="font-size:16px; font-weight:700;">Date</th>
    <th style="font-size:16px; font-weight:700;">Day</th>
    <th style="font-size:16px; font-weight:700;">Holiday Reason</th>
    <th class="text-center" style="width:150px; font-size:16px; font-weight:700;">Actions</th>
</tr>
                </thead>
                <tbody id="holidayTableBody">
                    @forelse($holidays as $index => $holiday)
                        @php
                            $hDate = \Carbon\Carbon::parse($holiday->date);
                        @endphp
                        <tr data-date="{{ $hDate->format('Y-m-d') }}"
                            data-name="{{ strtolower($holiday->reason) }}" >
                            <td class="row-index" style="font-weight:600; color:#6B6B4A;">{{ $index + 1 }}</td>
                            <td class="cell-date" data-raw-date="{{ $hDate->format('Y-m-d') }}" style="font-weight:600; color:#2A2A1A;">
                                {{ $hDate->format('d M, Y') }}
                            </td>
                            <td class="cell-day" style="color:#606C38; font-weight:600;">
                                {{ $hDate->format('l') }}
                            </td>
                            <td class="cell-name" style="font-weight:600;">
                                {{ $holiday->reason }}
                            </td>
                            <td class="text-end">
                                <button type="button"
                                        class="btn-action-edit me-1"
                                        onclick="openEditModal(this)">
                                    Edit
                                </button>
                                <button type="button"
                                        class="btn-action-delete"
                                        onclick="deleteHolidayRow(this)">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyHolidayRow">
                            <td colspan="5" class="text-center py-4" style="color:#6B6B4A;">
                                No holidays found for {{ $selectedYear }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>


<!-- Add / Edit Holiday Modal -->
<div class="modal fade" id="holidayModal" tabindex="-1" aria-labelledby="holidayModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:1px solid #D8D8C0; border-radius:14px;">
            <div class="modal-header" style="background-color:#EFF2E4; border-bottom:1px solid #D8D8C0; border-radius:14px 14px 0 0;">
                <h5 class="modal-title" id="holidayModalLabel" style="font-size:15px; font-weight:700; color:#2A2A1A;">
                    ➕ Add Holiday
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
<form id="holidayForm" method="POST" action="{{ route('storeYearlyHoliday') }}">
        @csrf
                    <div class="modal-body">
                    <input type="hidden" id="editingRowIndex" value="">

                    <div class="mb-3">
                        <label for="holidayDateInput" class="form-label" style="font-size:12px; font-weight:600; color:#2A2A1A;">
                            Holiday Date
                        </label>
                        <input type="date"
                               id="holidayDateInput"
                               name = "date"
                               class="form-control olive-input"
                               required
                               style="font-size:13px; border-radius:9px;">
                    </div>

                    <div class="mb-3">
                        <label for="holidayNameInput" class="form-label" style="font-size:12px; font-weight:600; color:#2A2A1A;">
                            Holiday Name
                        </label>
                        <input type="text"
                               id="holidayNameInput"
                               name = "reason"
                               class="form-control olive-input"
                               placeholder="e.g., Makar Sankranti"
                               required
                               style="font-size:13px; border-radius:9px;">
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #ECECE0;">
                    <button type="button"
                            class="btn btn-sm btn-light"
                            data-bs-dismiss="modal"
                            style="font-size:12px; border-radius:8px; border:1px solid #D8D8C0;">
                        Cancel
                    </button>
                    <button type="submit"
                            class="btn btn-sm"
                            style="font-size:12px; background-color:#7C8256; color:#fff; font-weight:600; border-radius:8px; padding:6px 14px;">
                        Save Holiday
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteHolidayModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content delete-modal-content">

          <div class="modal-content text-center p-4 position-relative">
            <button type="button"
        class="btn-close position-absolute top-0 end-0 m-3"
        data-bs-dismiss="modal"
        aria-label="Close"></button>

                <div class="delete-icon">
                    ⚠
                </div>

                <h5 style="font-weight:700; color:#2A2A1A;">
                    Delete Holiday?
                </h5>

                <p style="font-size:13px; color:#777; margin-top:10px;">
                    Are you sure you want to delete
                    <strong id="deleteHolidayName"></strong>?
                    <br>
                    This action cannot be undone.
                </p>

                <div class="d-flex justify-content-center gap-3 mt-4">

                    <button type="button"
                            class="btn-delete-cancel"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="button"
                            class="btn-delete-confirm"
                            onclick="confirmDeleteHoliday()">
                        Delete
                    </button>

                </div>

            </div>

        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle (agar aapke layout mein pehle se loaded nahi hai to) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
let selectedYear = {{ (int) $selectedYear }};
document.getElementById('selectedYearInput').addEventListener('change', function () {
    loadYearlyHolidays(this.value);
});

async function loadYearlyHolidays(year) {
    try {
        const response = await fetch(
            `{{ route('getYearlyHolidays') }}?year=${year}`
        );

        if (!response.ok) {
            throw new Error('Failed to load holidays');
        }

        const data = await response.json();

        selectedYear = parseInt(year);

        // Update heading and total counts
        document.getElementById('holidayListHeading').innerText =
            `📋 ${selectedYear} Holiday List`;

        document.getElementById('headerHolidayCount').innerText =
            data.totalHolidays;

        document.getElementById('tableRecordBadge').innerText =
            `${data.totalHolidays} Records`;

        // Update table
        renderHolidayTable(data.holidays);

        // Update calendar
        renderYearlyCalendar(data.holidays);

    } catch (error) {
        console.error('Error loading holidays:', error);
        alert('Unable to load holidays. Please try again.');
    }
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];
    });
}

function renderHolidayTable(holidays) {
    const tbody = document.getElementById('holidayTableBody');

    if (holidays.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center py-4">
                    No holidays found for ${selectedYear}.
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = holidays.map((holiday, index) => {
        const date = String(holiday.date).substring(0, 10);
        const dateObj = new Date(date + 'T00:00:00');

        const formattedDate = dateObj.toLocaleDateString('en-IN', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });

        const day = dateObj.toLocaleDateString('en-US', {
            weekday: 'long'
        });

        const reason = escapeHtml(holiday.reason);

        return `
<tr data-id="${holiday.id}" data-date="${date}" data-name="${reason.toLowerCase()}">
               <td class="row-index">${index + 1}</td>
                <td>${formattedDate}</td>
                <td>${day}</td>
                <td class="cell-name">${reason}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-warning"
                        onclick="openEditModal(this)">
                        Edit
                    </button>
                    <button type="button" class="btn btn-sm btn-danger"
                        onclick="deleteHolidayRow(this)">
                        Delete
                    </button>
                </td>
            </tr>
        `;
    }).join('');
} 

function renderYearlyCalendar(holidays) {
    const calendar = document.getElementById('yearlyCalendar');
    const monthNames = [
        'January', 'February', 'March', 'April',
        'May', 'June', 'July', 'August',
        'September', 'October', 'November', 'December'
    ];

    const holidayDates = {};

    holidays.forEach(holiday => {
        holidayDates[holiday.date] = holiday.reason;
    });

    const now = new Date();
    const todayKey =
        `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;

    let calendarHTML = '';

    for (let month = 0; month < 12; month++) {
        const firstDay = new Date(selectedYear, month, 1).getDay();
        const totalDays = new Date(selectedYear, month + 1, 0).getDate();

        calendarHTML += `
            <div class="p-2 rounded-3 shadow-sm summary-card"
                 style="background-color:white; border:1px solid #D8D8C0;">

                <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                    <h6 class="text-center mb-0 w-100"
                        style="font-size:14px; font-weight:700; color:#606C38;">
                        ${monthNames[month]}
                    </h6>
                </div>

                <table class="table table-borderless text-center mb-0"
                       style="font-size:11px; table-layout:fixed;">

                    <thead>
                        <tr style="color:#7C8256; font-weight:700;">
                            <th>Su</th><th>Mo</th><th>Tu</th>
                            <th>We</th><th>Th</th><th>Fr</th><th>Sa</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        let day = 1;

        for (let week = 0; week < 6; week++) {
            calendarHTML += '<tr>';

            for (let weekday = 0; weekday < 7; weekday++) {
                if ((week === 0 && weekday < firstDay) || day > totalDays) {
                    calendarHTML += '<td></td>';
                } else {
                    const dateStr =
                        `${selectedYear}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

                    const isHoliday = holidayDates[dateStr] !== undefined;
                    const isToday = dateStr === todayKey;

                    let classes = 'calendar-day-cell';
if (weekday === 0) classes += ' sunday-day-cell';
                    if (isHoliday) classes += ' holiday-day-cell';
                    if (isToday) classes += ' today-day-cell';

                    const title = isHoliday
                        ? `title="${escapeHtml(holidayDates[dateStr])}"`
                        : '';

                    calendarHTML += `
                        <td class="${classes}"
                            data-date="${dateStr}"
                            data-is-holiday="${isHoliday ? 1 : 0}"
                            ${title}
                            onclick="handleCalendarDayClick(this)">
                            ${day}
                        </td>
                    `;

                    day++;
                }
            }

            calendarHTML += '</tr>';

            if (day > totalDays) break;
        }

        calendarHTML += `
                    </tbody>
                </table>
            </div>
        `;
    }

    calendar.innerHTML = calendarHTML;
}

document.addEventListener('DOMContentLoaded', function () {
    const year = document.getElementById('selectedYearInput').value;
    loadYearlyHolidays(year);
});
    let holidayModalInstance = null;

    function getHolidayModal() {
        const el = document.getElementById('holidayModal');
        if (!holidayModalInstance) {
            holidayModalInstance = new bootstrap.Modal(el);
        }
        return holidayModalInstance;
    }

    function formatDisplayDate(isoDateStr) {
        const [y, m, d] = isoDateStr.split('-').map(Number);
        const dt = new Date(y, m - 1, d);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        return {
            formatted: `${String(d).padStart(2, '0')} ${months[m - 1]}, ${y}`,
            dayName: days[dt.getDay()]
        };
    }

  function openAddModal(prefillDate = null) {
    document.getElementById('holidayModalLabel').innerText = '➕ Add Holiday';
    document.getElementById('editingRowIndex').value = '';

    document.getElementById('holidayDateInput').value =
        prefillDate || `${selectedYear}-01-01`;

    document.getElementById('holidayDateInput').removeAttribute('min');
    document.getElementById('holidayDateInput').removeAttribute('max');

    document.getElementById('holidayNameInput').value = '';
}

    function openEditModal(btn) {
        const tr = btn.closest('tr');
        const rows = Array.from(document.querySelectorAll('#holidayTableBody tr[data-date]'));
        const idx = rows.indexOf(tr);

        document.getElementById('holidayModalLabel').innerText = '✏️ Edit Holiday';
        document.getElementById('editingRowIndex').value = idx;
        document.getElementById('holidayDateInput').value = tr.getAttribute('data-date');
        document.getElementById('holidayNameInput').value = tr.querySelector('.cell-name').innerText.trim();
        getHolidayModal().show();
    }

    function syncCalendarHighlight(dateStr, holidayName, isAdding = true) {
        const cell = document.querySelector(`.calendar-day-cell[data-date="${dateStr}"]`);
        if (!cell) return;

        if (isAdding) {
            cell.classList.add('holiday-day-cell');
            cell.setAttribute('data-is-holiday', '1');
            cell.setAttribute('title', `${holidayName} (Click to view in list)`);
        } else {
            // Check if any other row still has this date
            const remaining = Array.from(document.querySelectorAll('#holidayTableBody tr[data-date]'))
                .filter(r => r.getAttribute('data-date') === dateStr);

            if (remaining.length === 0) {
                cell.classList.remove('holiday-day-cell');
                cell.setAttribute('data-is-holiday', '0');
                cell.setAttribute('title', `Click to add holiday on ${dateStr}`);
            } else {
                const names = remaining.map(r => r.querySelector('.cell-name').innerText.trim()).join(', ');
                cell.setAttribute('title', `${names} (Click to view in list)`);
            }
        }
    }

    function renumberRowsAndUpdateCounts() {
        const rows = Array.from(document.querySelectorAll('#holidayTableBody tr[data-date]'));
        rows.forEach((tr, i) => {
            const idxCell = tr.querySelector('.row-index');
            if (idxCell) idxCell.innerText = i + 1;
        });

        const count = rows.length;
        document.getElementById('headerHolidayCount').innerText = count;
document.getElementById('tableRecordBadge').innerText =
    `Year: ${selectedYear} • ${count} Holidays`;
    }

    function saveHoliday(e) {
        e.preventDefault();

        const editIdxVal = document.getElementById('editingRowIndex').value;
        const dateVal = document.getElementById('holidayDateInput').value;
        const nameVal = document.getElementById('holidayNameInput').value.trim();
       

        if (!dateVal || !nameVal) return;

        const { formatted, dayName } = formatDisplayDate(dateVal);
    
        const tbody = document.getElementById('holidayTableBody');
        const emptyRow = document.getElementById('emptyHolidayRow');
        if (emptyRow) emptyRow.remove();

        const rows = Array.from(tbody.querySelectorAll('tr[data-date]'));

        if (editIdxVal !== '' && rows[Number(editIdxVal)]) {
            const tr = rows[Number(editIdxVal)];
            const oldDate = tr.getAttribute('data-date');

            tr.setAttribute('data-date', dateVal);
            tr.setAttribute('data-name', nameVal.toLowerCase());

            tr.querySelector('.cell-date').innerText = formatted;
            tr.querySelector('.cell-day').innerText = dayName;
            tr.querySelector('.cell-name').innerText = nameVal;

            if (oldDate !== dateVal) {
                syncCalendarHighlight(oldDate, '', false);
            }
            syncCalendarHighlight(dateVal, nameVal, true);
        } else {
            const tr = document.createElement('tr');
            tr.setAttribute('data-date', dateVal);
            tr.setAttribute('data-name', nameVal.toLowerCase());

            tr.innerHTML = `
                <td class="row-index" style="font-weight:600; color:#6B6B4A;"></td>
                <td class="cell-date" data-raw-date="${dateVal}" style="font-weight:600; color:#2A2A1A;">${formatted}</td>
                <td class="cell-day" style="color:#606C38; font-weight:600;">${dayName}</td>
                <td class="cell-name" style="font-weight:600;">${nameVal}</td>
                <td class="text-end">
                    <button type="button" class="btn-action-edit me-1" onclick="openEditModal(this)">Edit</button>
                    <button type="button" class="btn-action-delete" onclick="deleteHolidayRow(this)">Delete</button>
                </td>
            `;
            tbody.appendChild(tr);
            syncCalendarHighlight(dateVal, nameVal, true);
        }

        renumberRowsAndUpdateCounts();
        getHolidayModal().hide();
    }
let selectedDeleteRow = null;

function deleteHolidayRow(btn) {
    selectedDeleteRow = btn.closest('tr');

    const holidayName = selectedDeleteRow
        .querySelector('.cell-name')
        .innerText.trim();

    document.getElementById('deleteHolidayName').innerText = holidayName;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById('deleteHolidayModal')
    ).show();
}

async function confirmDeleteHoliday() {
    if (!selectedDeleteRow) return;

    const row = selectedDeleteRow;
    const id = row.dataset.id;

    try {
        const response = await fetch(`/deleteYearlyHoliday/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('#holidayForm input[name="_token"]').value,
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Delete failed');
        }

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('deleteHolidayModal')
        ).hide();

        selectedDeleteRow = null;

        await loadYearlyHolidays(selectedYear);

document.getElementById('deleteSuccessAlert').innerHTML = `
    <div class="alert alert-success alert-dismissible fade show text-center"
         role="alert"
         style="position:absolute;
                top:15px;
                left:50%;
                transform:translateX(-50%);
                width:90%;
                max-width:400px;
                z-index:1050;
                border-radius:10px;">

        <strong>${data.deleteSuccess}</strong>

        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
`;
    } catch (error) {
        alert(error.message);
    }
}

    function handleCalendarDayClick(cell) {
        const dateStr = cell.getAttribute('data-date');
        const isHoliday = cell.getAttribute('data-is-holiday') === '1';

        if (isHoliday) {
            document.getElementById('holidaySearchInput').value = dateStr;
            filterHolidayRows();
            document.getElementById('holidayListSection').scrollIntoView({ behavior: 'smooth' });

            const matchedRow = document.querySelector(`#holidayTableBody tr[data-date="${dateStr}"]`);
            if (matchedRow) {
                matchedRow.classList.add('row-flash');
                setTimeout(() => matchedRow.classList.remove('row-flash'), 1500);
            }
        } else {
            openAddModal(dateStr);
            getHolidayModal().show();
        }
    }

    function filterHolidayRows() {
    const query = document.getElementById('holidaySearchInput').value.trim().toLowerCase();
    const rows = Array.from(document.querySelectorAll('#holidayTableBody tr[data-date]'));
    const resetBtn = document.getElementById('resetFilterBtn');

    rows.forEach(tr => {
        const dateAttr = (tr.getAttribute('data-date') || '').toLowerCase();
        const nameAttr = (tr.getAttribute('data-name') || '').toLowerCase();
        const formattedText = tr.innerText.toLowerCase();

        const matchesQuery = !query || dateAttr.includes(query) || nameAttr.includes(query) || formattedText.includes(query);
        tr.style.display = matchesQuery ? '' : 'none';
    });

    if (query) {
        resetBtn.classList.remove('d-none');
    } else {
        resetBtn.classList.add('d-none');
    }
}
  function resetHolidayFilters() {
    document.getElementById('holidaySearchInput').value = '';
    filterHolidayRows();
}
</script>

</body>
</html>