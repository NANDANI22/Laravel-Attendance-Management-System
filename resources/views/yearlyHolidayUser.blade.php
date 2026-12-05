
<style>
    .holiday-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        margin-bottom: 25px;
        background: linear-gradient(135deg, #E6E8C8, #F3F4E8);
        border-left: 5px solid #606C38;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(65, 74, 36, 0.07);
    }

    .holiday-heading .heading-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #C5CA98;
        border-radius: 10px;
        color: #414A24;
    }

    .holiday-heading h4 {
        margin: 0;
        color: #414A24;
        font-size: 19px;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .holiday-table-wrapper {
        background: #FFFFFF;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(65, 74, 36, 0.08);
        border: 1px solid #E8EBDD;
    }

    .holiday-table {
        min-width: 750px;
        width: 100%;
        border-collapse: collapse;
    }

    .holiday-table thead th {
        background: #C5CA98;
        color: #414A24;
        padding: 16px 18px;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.4px;
        border: none;
    }

    .holiday-table tbody td {
        padding: 16px 18px;
        color: #626B50;
        font-size: 14px;
        border-bottom: 1px solid #EDF0E5;
    }

    .holiday-table tbody tr {
        transition: background 0.2s ease;
    }

    .holiday-table tbody tr:hover {
        background: #F5F6EB;
    }

    .holiday-table tbody tr:last-child td {
        border-bottom: none;
    }

    .holiday-sno {
        color: #414A24;
        font-weight: 700;
    }

    .holiday-reason {
        color: #414A24;
        font-weight: 600;
    }

    .holiday-date {
        font-weight: 600;
        white-space: nowrap;
    }

    .holiday-day {
        display: inline-block;
        background: #E6E8C8;
        color: #414A24;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .holiday-empty {
        padding: 30px !important;
        color: #858B70 !important;
        font-size: 14px;
    }
</style>

<div class="holiday-heading">
    <div class="heading-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
             viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
            <rect x="7" y="14" width="2" height="2" fill="currentColor"></rect>
            <rect x="11" y="14" width="2" height="2" fill="currentColor"></rect>
            <rect x="15" y="14" width="2" height="2" fill="currentColor"></rect>
        </svg>
    </div>

    <h4>Yearly Holiday List</h4>
    <div class="d-flex justify-content-end ms-auto mb-3 mt-3">
    <form action="{{ url('/userRead') }}" method="GET">
        <input type="hidden" name="section" value="yearlyHolidayUser">

        <select name="year" class="form-select"
                onchange="this.form.submit()"
                style="width:150px; border:1px solid #C5CA98;">

            @for($year = now()->year - 5; $year <= now()->year + 10; $year++)
                <option value="{{ $year }}"
                    {{ $holidaySelectedYear == $year ? 'selected' : '' }}>
                    {{ $year }}
                </option>
            @endfor

        </select>
    </form>
</div>
</div>

<div class="table-responsive holiday-table-wrapper">
    <table class="holiday-table text-center mb-0">
        <thead>
            <tr>
                <th>S.No.</th>
                <th>Holiday Reason</th>
                <th>Date</th>
                <th>Day</th>
            </tr>
        </thead>

        <tbody>
@forelse($holidays as $holiday)
                @php
                    $holidayDate = \Carbon\Carbon::parse($holiday->date);
                @endphp

                <tr>
                    <td class="holiday-sno">
                        {{ $loop->iteration }}
                    </td>

                    <td class="holiday-reason">
                        {{ $holiday->reason }}
                    </td>

                    <td class="holiday-date">
                        {{ $holidayDate->format('d-m-Y') }}
                    </td>

                    <td>
                        <span class="holiday-day">
                            {{ $holidayDate->format('l') }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center holiday-empty">
                        No holidays available.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>