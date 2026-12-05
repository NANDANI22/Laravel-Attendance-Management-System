<div style="display:flex; justify-content:space-between; align-items:center; width:100%; margin:0 0 25px 0; background-color: #E6E8C8; padding:14px 20px; border-radius:0;">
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
       <div class="table-responsive" style="margin-top: 25px;">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>S.No.</th>
                    <th>Date</th>
                    <th>Reason</th>
                    <th>Day</th>
                    <th>Action</th>
                </tr>
            </thead>
           <tbody id="holidayTableBody">
    @foreach(\App\Models\Holiday::orderBy('date', 'asc')->get() as $holiday)
        @php
            $day = date('l', strtotime($holiday->date));
        @endphp

        <tr id="holiday-row-{{ $holiday->id }}">
            <td>{{$loop ->iteration}}</td>
            <td id="holiday-date-{{ $holiday->id }}">
    {{ date('d-m-Y', strtotime($holiday->date)) }}
</td>

<td id="holiday-reason-{{ $holiday->id }}">
    {{ $holiday->reason }}
</td>

<td id="holiday-day-{{ $holiday->id }}">
    {{ $day }}
</td>
 <td>
    <button type="button"
            class="btn btn-sm btn-primary"
onclick="editHoliday(
    {{ $holiday->id }},
    '{{ $holiday->date }}',
    {{ json_encode($holiday->reason) }}
)">
        <i class="bi bi-pencil-square"></i> Edit
    </button>

    <button type="button"
            class="btn btn-sm btn-danger"
            onclick="showDeleteHoliday({{ $holiday->id }})">
        <i class="bi bi-trash"></i> Delete
    </button>
</td>
        </tr>
    @endforeach
</tbody>
</table>
</div>

<div id="editHolidaySuccessPopup"
     style="display:none;
     position:fixed;
     top:20px;
     left:50%;
     transform:translateX(-50%);
     z-index:2000;
     background: #2E7D32;
     border:1px solid #288f02;
     color: #ffff;
     padding:12px 18px;
     border-radius:10px;
     width:400px;
     max-width:calc(100vw - 30px);
     align-items:center;
     justify-content:space-between;
     box-sizing:border-box;">

    <div style="display:flex; align-items:center; gap:10px;">
        <span style="font-size:22px;">✓</span>
        <div>
            <strong>Holiday Updated Successfully!</strong>
            <div style="font-size:13px;">
                The holiday has been successfully updated.
            </div>
        </div>
    </div>

    <button type="button"
            id="closeEditSuccess"
            style="border:none; background:transparent;
            color: #ffff; font-size:55px; cursor:pointer;">
        &times;
    </button>
</div>
<div id="deleteHolidaySuccessPopup"
     style="display:none;
     position:fixed;
     top:20px;
     left:50%;
     transform:translateX(-50%);
     z-index:2000;
     background: #c60d0d;
     border:1px solid #d70909;
     color: #ffff;
     padding:12px 18px;
     border-radius:10px;
     width:400px;
     max-width:calc(100vw - 30px);
     align-items:center;
     justify-content:space-between;
     box-sizing:border-box;">

    <div style="display:flex; align-items:center; gap:10px;">
        <span style="font-size:22px;">✓</span>
        <div>
            <strong>Holiday Deleted Successfully!</strong>
            <div style="font-size:13px;">
                The holiday has been successfully deleted.
            </div>
        </div>
    </div>

    <button type="button"
            id="closeDeleteSuccess"
            style="border:none; background:transparent;
            color: #ffff; font-size:55px; cursor:pointer;">
        &times;
    </button>
</div>

<!-- Edit Holiday Modal -->
<div class="modal fade" id="editHolidayModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"
             style="width:100%; max-width:540px; min-height:360px;
             margin:auto; border-radius:16px; overflow:hidden;
             box-shadow:0 12px 32px rgba(0,0,0,0.14);">

            <!-- Header -->
            <div style="background-color:#E6E8C8; padding:18px 24px;
                        display:flex; align-items:center;">
                <div style="font-size:20px; font-weight:700;
                            color:#1f2937; display:flex;
                            align-items:center; gap:10px;">
                    <span>📌</span>
                    <span>Edit Holiday</span>
                </div>
            </div>

            <!-- Form -->
            <form id="editHolidayForm"
                  style="padding:24px; margin:0;">

                <input type="hidden" id="editHolidayId">

                <!-- Date -->
                <div style="margin-bottom:18px;">
                    <label for="editHolidayDate"
                           style="display:block; font-size:12px;
                           font-weight:700; letter-spacing:0.4px;
                           color:#4b5563; margin-bottom:8px;">
                        SELECT HOLIDAY DATE
                    </label>

                    <input type="date"
                           id="editHolidayDate"
                           required
                           style="width:100%; padding:11px 14px;
                           font-size:14px; color:#1f2937;
                           background-color:#ffffff;
                           border:1px solid #cbd5e1;
                           border-radius:10px; box-sizing:border-box;">
                </div>

                <!-- Reason -->
                <div style="margin-bottom:18px;">
                    <label for="editHolidayReason"
                           style="display:block; font-size:12px;
                           font-weight:700; letter-spacing:0.4px;
                           color:#4b5563; margin-bottom:8px;">
                        HOLIDAY REASON / OCCASION
                    </label>

                    <input type="text"
                           id="editHolidayReason"
                           placeholder="e.g., Diwali, Republic Day..."
                           required
                           style="width:100%; padding:11px 14px;
                           font-size:14px; color:#1f2937;
                           background-color:#ffffff;
                           border:1px solid #cbd5e1;
                           border-radius:10px; box-sizing:border-box;">
                </div>

                <!-- Buttons -->
                <div style="display:flex; justify-content:flex-start;
                            align-items:center; gap:12px; margin-top:24px;">

                    <button type="button"
                            data-bs-dismiss="modal"
                            style="background:#ffffff; color:#374151;
                            border:1px solid #cbd5e1; border-radius:8px;
                            padding:9px 20px; font-size:14px;
                            font-weight:600; cursor:pointer;">
                        Cancel
                    </button>

                    <button type="button"
                            id="updateHoliday"
                            style="background:#2e7d32; color:#ffffff;
                            border:none; border-radius:8px;
                            padding:9px 22px; font-size:14px;
                            font-weight:600; cursor:pointer;">
                        ✓ Update Holiday
                    </button>

                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteHolidayModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content"
     style="max-width:540px; margin:auto; border-radius:16px;
            overflow:hidden; border:none;
            box-shadow:0 12px 32px rgba(0,0,0,0.14);">
        <div class="modal-body text-center p-4"
     style="background:#E6E8C8; min-height:220px;">

    <div style="font-size:38px; margin-bottom:12px;">🗑️</div>

    <h4 style="font-weight:700; color:#1f2937;">
        Are you sure?
    </h4>

    <p style="color:#6b7280; margin:12px 0 24px;">
        Are you sure you want to delete this holiday?
    </p>

                <button type="button"
                        class="btn btn-danger"
                        id="confirmDeleteHoliday">
                    Delete
                </button>

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

            </div>
        </div>
    </div>
</div>

    <script>
        document.getElementById('cancelYearlyHoliday').onclick = () => {
    bootstrap.Modal.getOrCreateInstance(
        document.getElementById('yearlyHolidayModal')
    ).hide();
};


function editHoliday(id, date, reason) {

    document.getElementById('editHolidayId').value = id;

    document.getElementById('editHolidayDate').value = date;

    document.getElementById('editHolidayReason').value = reason;

    let modal = new bootstrap.Modal(
        document.getElementById('editHolidayModal')
    );

    modal.show();
}

document.getElementById('updateHoliday').onclick = function () {

    let id = document.getElementById('editHolidayId').value;
    let date = document.getElementById('editHolidayDate').value;
    let reason = document.getElementById('editHolidayReason').value;

    if (!date || !reason.trim()) {
        alert('Please enter date and reason!');
        return;
    }

    fetch('/updateHoliday/' + id, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            date: date,
            reason: reason
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Update failed');
        }
        return response.json();
    })
    .then(data => {

        // Update date
        document.getElementById('holiday-date-' + id).textContent =
            date.split('-').reverse().join('-');

        // Update reason
        document.getElementById('holiday-reason-' + id).textContent =
            reason;

        // Update day
        let day = new Date(date + 'T00:00:00').toLocaleDateString(
            'en-US',
            { weekday: 'long' }
        );

        document.getElementById('holiday-day-' + id).textContent = day;

        // Close only Edit modal
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('editHolidayModal')
        ).hide();

document.getElementById('editHolidaySuccessPopup').style.display = 'flex';
    })
    .catch(error => {
        alert('Something went wrong! Holiday not updated.');
    });
};
document.getElementById('closeEditSuccess').onclick = function () {
    document.getElementById('editHolidaySuccessPopup').style.display = 'none';
};
let selectedHolidayId = null;
document.getElementById('closeDeleteSuccess').onclick = function () {
    document.getElementById('deleteHolidaySuccessPopup').style.display = 'none';
};

function showDeleteHoliday(id) {

    selectedHolidayId = id;

    let modal = new bootstrap.Modal(
        document.getElementById('deleteHolidayModal')
    );

    modal.show();
}

document.getElementById('confirmDeleteHoliday').onclick = function () {

    let id = selectedHolidayId;

    fetch('/deleteHoliday/' + id, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })

    .then(response => {
        if (!response.ok) {
            throw new Error('Delete failed');
        }

        return response.json();
    })

    .then(data => {

        // Remove deleted holiday row
        document.getElementById('holiday-row-' + id).remove();

        // Close confirmation modal
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('deleteHolidayModal')
        ).hide();

document.getElementById('deleteHolidaySuccessPopup').style.display = 'flex';

        selectedHolidayId = null;
    })

    .catch(error => {
        alert('Holiday could not be deleted!');
    });
};

    </script>
</div>