<div style="display:flex; justify-content:space-between; align-items:center; width:100%; margin:0 0 25px 0; background-color:#E6E8C8; padding:14px 20px; border-radius:0;">
    <h4 style="margin:0;">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#606C38" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
            <rect x="7" y="14" width="2" height="2" fill="#606C38"></rect>
            <rect x="11" y="14" width="2" height="2" fill="#606C38"></rect>
            <rect x="15" y="14" width="2" height="2" fill="#606C38"></rect>
        </svg>
        Yearly Holiday Management
    </h4>
<div class="d-flex gap-2">
       <button type="button"
                id="cancelYearlyHoliday"
                style=" color:#414A24; border:1px solid #D0D4A8; border-radius:8px; padding:9px 16px; font-weight:600;">
            Cancel
        </button>
</div>
</div>

    <form action="/yearlyHolidayUser" method="POST">
       <div class="table-responsive" style="margin-top: 25px;">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>S.No.</th>
                    <th>Date</th>
                    <th>Reason</th>
                    <th>Day</th>
                 
                </tr>
            </thead>
           <tbody id="holidayTableBody">
    @foreach(\App\Models\Holiday::orderBy('date', 'asc')->get() as $holiday)

        @php
            $day = date('l', strtotime($holiday->date));
        @endphp

        <tr id="holiday-row-{{ $holiday->id }}">
            <td><b>{{$loop ->iteration}}</b></td>
            <td id="holiday-date-{{ $holiday->id }}">
    {{ date('d-m-Y', strtotime($holiday->date)) }}
</td>

<td id="holiday-reason-{{ $holiday->id }}">
    {{ $holiday->reason }}
</td>

<td id="holiday-day-{{ $holiday->id }}">
    {{ $day }}
</td>
 </tr>
    @endforeach
</tbody>
</table>
</div>
    </form>

    <script>
        document.getElementById('cancelYearlyHoliday').onclick = () => {
    bootstrap.Modal.getOrCreateInstance(
        document.getElementById('yearlyHolidayUserModal')
    ).hide();
};
    </script>
</div>