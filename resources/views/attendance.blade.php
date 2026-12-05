<style>
    html, body {
        background-color: #E6E8C8;
        overflow-x: hidden;
    }
html {
    scrollbar-gutter: stable;
}

body {
    padding-right: 0 !important;
}
   
.attendance-header {
    background-color: #C5CA98
;
    width: calc(100% + 48px);
    padding: 28px 24px;
    margin-top: -24px;
    margin-left: -30px;
    margin-right: -24px;
    position: relative;
    z-index: 10;

    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: nowrap;
    box-sizing: border-box;
    transform: translateX(0);
}

    .summary-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .summary-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.18) !important;
    }

    .attendance-table,
    .attendance-table th,
    .attendance-table td {
        font-size: 13px;
        --bs-table-bg: #E6E8C8;
        --bs-table-striped-bg: #E6E8C8;
        --bs-table-hover-bg: #DCE0B8;
        --bs-table-border-color: #C5CA98
;
        background-color: #E6E8C8 !important;
        border: 1px solid #C5CA98
 !important;
    }

    .attendance-table thead th {
        font-size: 13.5px;
        background-color: #c5ca98 !important;
        color: #111827 !important;
        font-weight: 700 !important;
        border-bottom: 2px solid #C5CA98
 !important;
    }
</style>
@php
   $monthNumber = (int) request('attendance_month', date('n'));
   $selectedYear = (int) request('attendance_year', date('Y'));
   $totalDays = cal_days_in_month(CAL_GREGORIAN, $monthNumber, $selectedYear);

   $holidayDates = \App\Models\YearlyHoliday::whereMonth('date', $monthNumber)
       ->whereYear('date', $selectedYear)
       ->pluck('date')
       ->map(fn($date) => date('Y-m-d', strtotime($date)))
       ->toArray();

   $holidayCount = 0;

   for ($day = 1; $day <= $totalDays; $day++) {
       $cellDate = sprintf('%04d-%02d-%02d', $selectedYear, $monthNumber, $day);

       $isSunday = date('w', strtotime($cellDate)) == 0;
       $isAddedHoliday = in_array($cellDate, $holidayDates);

       if ($isSunday || $isAddedHoliday) {
           $holidayCount++;
       }
   }

   $attendanceRecords = \App\Models\Attendance::whereMonth('date', $monthNumber)
       ->whereYear('date', $selectedYear)
       ->get()
       ->keyBy(fn($row) => $row->user_id.'_'.$row->date);
@endphp

<div class="container-fluid mb-4 mt-0 px-0">
    <div class="attendance-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2 class="mb-1">
                🗓️ Attendance Module
            </h2>
            <h6 style="font-size:12px; margin-left: 48px;" class="gap-3 text-dark mb-0">
Manage daily student attendance, track leaves & view the annual holiday calendar.
            </h6>
        </div>

<div class="d-flex align-items-center flex-nowrap gap-1 ms-auto"
     style="flex-shrink: 0;">
     
                 <div class="btn d-flex align-items-center rounded-4 justify-content-center px-2 py-2"
                 style="font-size: 12px; background-color: #2D7DFF; color: white; border: none;">
                 <b>👥 Total Users : {{ \App\Models\User::count() }}</b>
            </div>
              <button class="btn btn-secondary rounded-4 shadow px-2 py-2 text-nowrap"
            style="font-size:12px;"><b>
        Total Holidays : {{ $holidayCount }}</b>
    </button>
            <div class="dropdown">
                <button class="btn rounded-3 shadow position-relative"
                        type="button"
                        data-bs-toggle="dropdown"
                        style="width:35px; height:35px; padding:0; display:flex; align-items:center; justify-content:center; background-color: #E6E8C8;">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="20" height="20"
                         fill="#111827"
                         viewBox="0 0 16 16">
                        <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6"/>
                    </svg>

                    @if($leaveRequest->count() > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $leaveRequest->count() }}
                        </span>
                    @endif
                </button>
   <div class="dropdown-menu dropdown-menu-end shadow p-3"
     data-bs-popper="static"
     style="width:320px; max-height:350px; overflow-y:auto;">
        <h6>Attendance Requests</h6>
        @forelse($leaveRequest as $leave)
          <div class="border rounded p-2 mb-2">

                <b>{{ $leave->user->name }}</b>

                <div class="small text-secondary">
                    Leave Date: {{ $leave->leave_date }}
                </div>

                <div class="small">
                    Reason: {{ $leave->reason }}
                </div>

                <span class="badge bg-warning text-dark mt-2">
                    {{ $leave->status }}
                </span>
<div class="d-flex gap-2 mt-2">

<form action="/approveLeave/{{ $leave->id }}"
      method="POST"
      class="leave-action-form">
    @csrf
    <button type="submit" class="btn btn-success btn-sm">
        Approve
    </button>
</form>

<form action="/rejectLeave/{{ $leave->id }}"
      method="POST"
      class="leave-action-form">
    @csrf
    <button type="submit" class="btn btn-danger btn-sm">
        Reject
    </button>
</form>
</div>
</div>
@empty
<p class="text-muted text-start mb-0">No pending requests</p>
 @endforelse
<button type="submit" class="btn btn-danger mt-2">cancel</button>
</div>
</div>
</div>
</div>
      <div class="d-flex align-items-center gap-2 w-100 mt-4 px-0 rounded-4">

  <button class="btn btn-outline-dark px-4 py-1" id="monthButton" style="min-width:150px;">
        📆 {{ strtoupper(date('M', mktime(0,0,0,$monthNumber,1))) }} / {{ $selectedYear }}
</button>

    <div id="monthPicker" class="bg-white border rounded shadow p-2 position-absolute"
         style="display:none;z-index:1050;width:200px;top:10px;left: 250px;">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <button class="btn btn-sm btn-light" onclick="changeYear(-1)">❮</button>
            <b id="yearText"></b>
            <button class="btn btn-sm btn-light" onclick="changeYear(1)">❯</button>
        </div>

        <div class="row g-1">
            @foreach(['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] as $i => $m)
                <div class="col-4">
                    <button class="btn btn-sm w-100 month-btn text-dark border"
                            data-month="{{ $i+1 }}">{{ $m }}</button>
                </div>
            @endforeach
        </div>

        <button class="btn btn-sm btn-secondary w-100 mt-2" id="cancelPicker">Cancel</button>
    </div>
<div class="position-relative" style="width:200px;">

    <input type="text"
           id="employeeSearch"
           class="form-control"
           placeholder="🔍 Search Employee..."
           style="height:36px;
                  font-size:13px;
                  border:1px solid #7C8256;
                  border-radius:8px;
                  padding-right:50px;">

    <button type="button"
            id="clearSearch"
            style="display:none;
                   position:absolute;
                   right:8px;
                   top:50%;
                   transform:translateY(-50%);
                   border:none;
                   background:transparent;
                   color:#7C8256;
                   font-size:12px;
                   font-weight:bold;
                   cursor:pointer;">
        Clear
    </button>
</div>
</button>
<div class="ms-auto d-flex align-items-center gap-2">
    <div class="d-flex align-items-center gap-2 px-2 py-1 rounded-3 shadow-sm"
         style="background-color:#F5F6DF; border:1px solid #C5CA98; white-space:nowrap; font-size:11px;">
        <span class="text-success"><b style="color:#198754;">● P  - Present</b></span>
        <span class="text-danger"><b style="color:#DC3545;">●  A - Absent</b> </span>
        <span class="text-warning"><b style="color:#FFC107;">● M - Medical</b> </span>
        <span class="text-secondary"><b style="color:#6C757D;">● H - Holiday</b> </span>
    </div>
</div>
</div>
</div>
<div class="table-responsive mt-3">
    <table class="table table-bordered table-hover align-middle mb-0 attendance-table " style="min-width: max-content; table-layout: fixed;">
        <thead >
            <tr>
          <th rowspan="2" class="text-center" style="width:55px; height:42px; padding:6px 5px; font-size:16px;">S.No.</th>
<th rowspan="2" class="text-start" style="width:155px; height:42px; padding:6px 8px; font-size:16px;">Name</th>
@for($i = 1; $i <= $totalDays; $i++)
<th class="text-center" style="width:42px; height:42px; padding:6px 3px; font-size:16px;">
    {{ $i }}
</th>
@endfor
<th class="text-dark text-center align-middle" style="width:75px; height:42px; padding:6px 5px; font-size:12.5px;">
    P/A/M
</th>
<th class="text-dark text-center align-middle" style="width:75px; height:42px; padding:6px 5px; font-size:12.5px;">
  Percentage
</th>
</tr>
<tr>
          @for($i=1; $i<=$totalDays; $i++)
          @php
          $cellDate = sprintf('%04d-%02d-%02d' , $selectedYear, $monthNumber, $i);
$weekDay = date('D', strtotime($cellDate));
$isSunday = date('w' , strtotime($cellDate))==0;
$isHoliday = $isSunday || in_array($cellDate , $holidayDates);
@endphp
@endfor
  </tr>
</thead>
        <tbody>
            @foreach($users as $user)
                <tr class="employee-row">
<td class="py-3 px-3">
    {{ $users->firstItem() + $loop->index }}
</td>
                    <td>{{ $user->name }}</td>
                    @for($i = 1; $i <= $totalDays; $i++)
                        @php
                            $cellDate = sprintf('%04d-%02d-%02d', $selectedYear, $monthNumber, $i);
                            $savedStatus = $attendanceRecords->get($user->id.'_'.$cellDate)?->status;

                            
    $isSunday = date('w', strtotime($cellDate)) == 0;
    $isHoliday = $isSunday || in_array($cellDate , $holidayDates);

    $displayStatus = $isSunday ? 'H' : $savedStatus;
                        @endphp

                        <td class="text-center" data-attendance-date="{{ $cellDate }}">
                            @if($isHoliday)
                              <div class="border rounded bg-secondary-subtle text-secondary
                    d-flex align-items-center justify-content-center"
             style="width:24px; height:24px; margin:auto; font-size:11px; line-height:1;">
            H
        </div>
                            @else
                            <div class="dropdown">
                                <button class="btn border rounded-pill p-1 
                                    {{ $savedStatus == 'P' ? 'bg-success-subtle fw-bold text-success' : ($savedStatus == 'A' ? 'bg-danger-subtle fw-bold text-danger' : ($savedStatus == 'M' ? 'bg-warning-subtle fw-bold text-warning' : '')) }}"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    data-user-id="{{ $user->id }}"
                                    data-date="{{ $cellDate }}"
style="width:24px;height:24px;padding:0; font-size:11px; line-height:1; font-weight:700 !important;">
                                  {{ $savedStatus }}
                                </button>
                                
                                <ul class="dropdown-menu" style="min-width:0;width:40px;padding:0;">
                                    <li>
                                        <button class="dropdown-item text-success px-2" type="button" data-status="P">P</button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item text-danger px-2" type="button" data-status="A">A</button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item text-warning px-2" type="button" data-status="M">M</button>
                                    </li>
                                </ul>
                            </div>
                            
                    @endif
                        </td>
                    @endfor
                  @php
$userAttendance = $attendanceRecords->where('user_id', $user->id)
    ->filter(function ($record) use ($holidayDates) {
        $recordDate = date('Y-m-d', strtotime($record->date));

        $isSunday = date('w', strtotime($recordDate)) == 0;
        $isHoliday = in_array($recordDate, $holidayDates);

        return !$isSunday && !$isHoliday;
});

$userPresent = $userAttendance->where('status', 'P')->count();
$userAbsent = $userAttendance->where('status', 'A')->count();
$userMedical = $userAttendance->where('status', 'M')->count();

// Total Working Days = Total din - Sunday - Holiday
$totalWorkingDays = 0;

for ($day = 1; $day <= $totalDays; $day++) {
    $currentDate = sprintf('%04d-%02d-%02d', $selectedYear, $monthNumber, $day);

    $isSunday = date('w', strtotime($currentDate)) == 0;
    $isHoliday = in_array($currentDate, $holidayDates);

    if (!$isSunday && !$isHoliday) {
        $totalWorkingDays++;
    }
}

// FIXED: Pehle yaha count($dates) tha jo error de raha tha
// Ab sahi Total Working Days - Medical

$percentage = $totalWorkingDays > 0
    ? round((($userPresent - $userAbsent) / $totalWorkingDays) * 100, 2)
    : 0;

if ($percentage < 0) $percentage = 0;
@endphp              
           <td class="text-center " id="userCounts-{{ $user->id }}">
    <span class="text-success">{{ $userPresent }}</span>/
    <span class="text-danger">{{ $userAbsent }}</span>/
    <span class="text-warning">{{ $userMedical }}</span>
</td>
<td class="text-center" id="percentage-{{ $user->id }}">
    {{ $percentage }}%
</td>
 </td>
 </tr> 
 @endforeach
 <tr id="notFoundRow" style="display:none;">
    <td colspan="{{ $totalDays + 3 }}"
        class="text-center text-danger fw-bold p-3">
        Employee Not Found!
    </td>
</tr>
@if($users->currentPage() == $users->lastPage())

    {{-- Total Present --}}
    <tr class="summary-row">
        <td colspan="2" class="text-success fw-bold"
            style="background-color:#DCFCE7; min-width:250px; font-size:16px;">
            Total Present
        </td>

        @for($i = 1; $i <= $totalDays; $i++)
            @php
                $cellDate = sprintf('%04d-%02d-%02d', $selectedYear, $monthNumber, $i);
                $presentCount = $attendanceRecords->where('status', 'P')->where('date', $cellDate)->count();
                $isSunday = date('w', strtotime($cellDate)) == 0;
                $isHoliday = $isSunday || in_array($cellDate, $holidayDates);
            @endphp

            <td class="text-center">
                <div class="border rounded bg-secondary-subtle text-success fw-bold p-1"
                     id="presentC-{{ $cellDate }}">
                    @if($isHoliday)
                        <span class="text-secondary">H</span>
                    @else
                        {{ $presentCount }}
                    @endif
                </div>
            </td>
        @endfor
    </tr>

    {{-- Total Absent --}}
    <tr class="summary-row">
        <td colspan="2" class="text-danger fw-bold"
            style="background-color:#F8D7DA; font-size:16px;">
            Total Absent
        </td>

        @for($i = 1; $i <= $totalDays; $i++)
            @php
                $cellDate = sprintf('%04d-%02d-%02d', $selectedYear, $monthNumber, $i);
                $absentCount = $attendanceRecords->where('status', 'A')->where('date', $cellDate)->count();
                $isSunday = date('w', strtotime($cellDate)) == 0;
                $isHoliday = $isSunday || in_array($cellDate, $holidayDates);
            @endphp

            <td class="text-center">
                <div class="border rounded bg-secondary-subtle text-danger fw-bold p-1"
                     id="absentC-{{ $cellDate }}">
                    @if($isHoliday)
                        <span class="text-secondary">H</span>
                    @else
                        {{ $absentCount }}
                    @endif
                </div>
            </td>
        @endfor
    </tr>

    {{-- Total Medical --}}
    <tr class="summary-row">
        <td colspan="2" class="text-warning fw-bold"
            style="background-color:#FEF3C7; font-size:16px;">
            Total Medical
        </td>

        @for($i = 1; $i <= $totalDays; $i++)
            @php
                $cellDate = sprintf('%04d-%02d-%02d', $selectedYear, $monthNumber, $i);
                $medicalCount = $attendanceRecords->where('status', 'M')->where('date', $cellDate)->count();
                $isSunday = date('w', strtotime($cellDate)) == 0;
                $isHoliday = $isSunday || in_array($cellDate, $holidayDates);
            @endphp

            <td class="text-center">
                <div class="border rounded bg-secondary-subtle text-warning fw-bold p-1"
                     id="medicalC-{{ $cellDate }}">
                    @if($isHoliday)
                        <span class="text-secondary">H</span>
                    @else
                        {{ $medicalCount }}
                    @endif
                </div>
            </td>
        @endfor
    </tr>

@endif
</tbody>
</table>
<div class="d-flex justify-content-center mt-3">
{{ $users->appends(['section' => 'attendance'])->onEachSide(1)->links('pagination::simple-bootstrap-5') }}
</div>

<div class="text-muted small text-center mt-2">
    Showing {{ $users->firstItem() ?? 0 }}
    to {{ $users->lastItem() ?? 0 }}
    of {{ $users->total() }} users
</div>
</div>

</div>
<div class="modal fade" id="markLeaveModal" tabindex="-1">

    <!-- SUCCESS POPUP: WHITE MODAL BOX KE BAHAR -->
    <div id="holidaySuccessPopup"
         style="display:none;
         position:absolute;
         top:20px;
         left:50%;
         transform:translateX(-50%);
         z-index:2;
         background:#E8F5E9;
         border:1px solid #81C784;
         color:#2E7D32;
         padding:12px 18px;
         border-radius:10px;
         width:500px;
         max-width:calc(100% - 30px);
         align-items:center;
         justify-content:space-between;
         box-sizing:border-box;">

        <div style="display:flex; align-items:center; gap:10px;">
            <span style="font-size:22px;">✓</span>

            <div>
                <strong>Holiday Marked Successfully!</strong>
                <div style="font-size:13px;">
                    Your holiday has been successfully added.
                </div>
            </div>
        </div>

        <button type="button"
                id="closeHolidaySuccess"
                style="border:none; background:transparent;
                color:#2E7D32; font-size:22px; cursor:pointer;">
            &times;
        </button>
    </div>
<div class="modal fade" id="medicalRequestModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content" style="background-color:#E6E8C8;">
            <div class="modal-body" style="padding:0;">
                <div id="medicalRequest" style="background-color:#ffffff; min-height:100vh;">
                    @include('medicalRequest')
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let year = {{$selectedYear}};
let month = {{$monthNumber}};
let picker = document.getElementById('monthPicker');

document.getElementById('monthButton').onclick = () =>{
    picker.style.display = 'block';
}

document.getElementById('cancelPicker').onclick = () =>{
    picker.style.display = 'none';
    year = {{$selectedYear}};
    month = {{$monthNumber}};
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
        url.searchParams.set('section', 'attendance');
        url.searchParams.set('attendance_month', month);
        url.searchParams.set('attendance_year', year);
        window.location.href = url;
    };
});

showPicker();

    showPicker();
document.addEventListener('click', function(e) {

    let option = e.target.closest('[data-status]');
    if (!option) return;

    let box = option.closest('.dropdown').querySelector('[data-user-id]');
    let status = option.dataset.status;

    fetch('/saveAttendance', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            user_id: box.dataset.userId,
            date: box.dataset.date,
            status: status
        })
    })
    .then(res => {
        if (!res.ok) 
        return res.json().then(data => {
    alert(data.message);
     throw new Error();

    });
    return res.json();
    })
    .then(data => {
        box.textContent = status;
        document.getElementById('userCounts-' + box.dataset.userId).innerHTML =
    `<span class="text-success">${data.userPresent}</span>/<span class="text-danger">${data.userAbsent}</span>/<span class="text-warning">${data.userMedical}</span>`;
       document.getElementById('percentage-' + box.dataset.userId).innerHTML =
    data.percentageTotal + '%';
    let presentBox = document.getElementById('presentC-' + box.dataset.date);
let absentBox = document.getElementById('absentC-' + box.dataset.date);
let medicalBox = document.getElementById('medicalC-' + box.dataset.date);

if (presentBox) {
    presentBox.textContent = data.presentCount;
}

if (absentBox) {
    absentBox.textContent = data.absentCount;
}

if (medicalBox) {
    medicalBox.textContent = data.medicalCount;
}
        box.classList.remove('text-success', 'text-danger', 'text-warning',
            'bg-success-subtle' , 'bg-danger-subtle' , 'bg-warning-subtle'
        );
        box.classList.add(
            status == 'P' ? 'text-success' :
            status == 'A' ? 'text-danger' : 'text-warning'
        );
        box.classList.add(
            status == 'P' ? 'bg-success-subtle' :
            status == 'A' ? 'bg-danger-subtle' : 'bg-warning-subtle'
        );
    })
     .catch(() => alert('Attendance not saved!'));
});

// Employee Search

let employeeSearch = document.getElementById('employeeSearch');
let clearSearch = document.getElementById('clearSearch');
let notFoundRow = document.getElementById('notFoundRow');

employeeSearch.addEventListener('input', function () {

    let searchValue = this.value.toLowerCase().trim();

    let rows = document.querySelectorAll('.employee-row');
    let summaryRows = document.querySelectorAll('.summary-row');

    let found = 0;

    // Show or hide clear (×) button
    clearSearch.style.display = searchValue ? 'block' : 'none';

    // Search employee by name
    rows.forEach(function (row) {

        let employeeName = row.cells[1].textContent.toLowerCase().trim();

        if (employeeName.startsWith(searchValue)) {
            row.style.display = '';
            found++;
        } else {
            row.style.display = 'none';
        }

    });
    // Hide summary rows while searching
    summaryRows.forEach(function (row) {
        row.style.display = searchValue ? 'none' : '';
    });

    // Show Employee Not Found message
    notFoundRow.style.display =
        searchValue && found === 0 ? '' : 'none';

});
// Clear search using × button
clearSearch.addEventListener('click', function () {

    employeeSearch.value = '';

    // Run input event again to restore all rows
    employeeSearch.dispatchEvent(new Event('input'));

});
// Approve / Reject without page reload
document.addEventListener('submit', function(e) {
    let form = e.target.closest('.leave-action-form');
    if (!form) return;
    e.preventDefault();

    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {

        if (data.success) {

            let messageBox = document.getElementById('leaveMessage');

            if (!messageBox) {
                messageBox = document.createElement('div');
                messageBox.id = 'leaveMessage';
                document.body.appendChild(messageBox);
            }

            messageBox.className = data.status === 'approved'
                ? 'alert alert-success shadow'
                : 'alert alert-danger shadow';
messageBox.innerHTML = `
    <span>${data.message}</span>
    <button type="button" id="closeLeaveMessage"
        style="border:none;
               background:transparent;
               font-size:22px;
               font-weight:bold;
               cursor:pointer;
               color:inherit;
               margin-left:15px;">
        &times;
    </button>
`;

messageBox.style.display = 'flex';
messageBox.style.alignItems = 'center';
messageBox.style.justifyContent = 'center';
document.getElementById('closeLeaveMessage').onclick = function() {
    messageBox.style.display = 'none';
    clearTimeout(window.leaveMessageTimer);
};

            messageBox.style.cssText = `
                display: block;
                position: fixed;
                top: 15px;
                left: 50%;
                transform: translateX(-50%);
                z-index: 99999;
                min-width: 350px;
                max-width: 90%;
                text-align: center;
                font-weight: 600;
                padding: 14px 20px;
            `;

            clearTimeout(window.leaveMessageTimer);

            window.leaveMessageTimer = setTimeout(() => {
                messageBox.style.display = 'none';
            }, 3000);

            let requestCard = form.closest('.border.rounded');

            if (requestCard) {
                requestCard.remove();
            }

            let badge = document.querySelector('.dropdown > button .badge');

            if (badge) {
                badge.textContent = data.pendingCount;

                if (data.pendingCount == 0) {
                    badge.remove();
                }
            }

        }

    })
    .catch(error => {
        console.error(error);
    });

});
</script>