<div style="width: 100%; max-width: 540px; min-height: 360px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 12px 32px rgba(0, 0, 0, 0.14); margin: 0 auto; padding: 0; box-sizing: border-box;">
<div style="background-color: #E6E8C8; padding: 18px 24px; margin: 0; width: 100%; display: flex; align-items: center; justify-content: space-between; box-sizing: border-box;">
        <div style="font-size: 20px; font-weight: 700; color: #1f2937; display: flex; align-items: center; gap: 10px; margin: 0;">
            <span>📌</span>
            <span>Mark New Holiday</span>
        </div>
    </div>
  
    <form id="holidayForm" style="padding: 24px; margin: 0; box-sizing: border-box;">
        @csrf

        <div style="margin-bottom: 18px;">
            <label for="leaveDate" style="display: block; font-size: 12px; font-weight: 700; letter-spacing: 0.4px; color: #4b5563; margin-bottom: 8px; text-transform: uppercase;">
                SELECT HOLIDAY DATE
            </label>
            <input type="date"
                   id="leaveDate"
                   name="date"
                   required
                   style="width: 100%; padding: 11px 14px; font-size: 14px; color: #1f2937; background-color: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 18px;">
            <label for="holidayReason" style="display: block; font-size: 12px; font-weight: 700; letter-spacing: 0.4px; color: #4b5563; margin-bottom: 8px; text-transform: uppercase;">
                HOLIDAY REASON / OCCASION
            </label>
            <input type="text"
                   id="holidayReason"
                   name="reason"
                   placeholder="e.g., Diwali, Republic Day..."
                   style="width: 100%; padding: 11px 14px; font-size: 14px; color: #1f2937; background-color: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; box-sizing: border-box;">
        </div>

        <div style="display: flex; justify-content: flex-start; align-items: center; gap: 12px; margin-top: 24px;">
             <button type="button"
                    id="clearPicker"
                    style="background-color: #ffffff; color: #374151; border: 1px solid #cbd5e1; border-radius: 8px; padding: 9px 20px; font-size: 14px; font-weight: 600; cursor: pointer;">
                Clear
            </button>
        
        <button type="button"
                    id="cancelHoliday"
                    style="background-color: #ffffff; color: #374151; border: 1px solid #cbd5e1; border-radius: 8px; padding: 9px 20px; font-size: 14px; font-weight: 600; cursor: pointer;">
                Cancel
            </button>
            <button type="submit"
                    id="markHoliday"
                    style="background-color: #2e7d32; color: #ffffff; border: none; border-radius: 8px; padding: 9px 22px; font-size: 14px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 10px rgba(46, 125, 50, 0.22);">
                ✓ Mark as Holiday
            </button>
        </div>
    </form>
    <script>
      

document.addEventListener('DOMContentLoaded', function () {

    let holidayForm = document.getElementById('holidayForm');

    document.getElementById('clearPicker').onclick = () => {
        holidayForm.reset();
    };

    document.getElementById('cancelHoliday').onclick = () => {
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('markLeaveModal')
        ).hide();
    };

    document.getElementById('closeHolidaySuccess').onclick = () => {
        document.getElementById('holidaySuccessPopup').style.display = 'none';
    };

    holidayForm.addEventListener('submit', function(e) {

        e.preventDefault();
        e.stopPropagation();

        let formData = new FormData(holidayForm);

        fetch('/markLeave', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })

        .then(res => res.json())

        .then(data => {

            if (!data.holiday) {
                throw new Error(data.message || 'Something went wrong!');
            }

            // Show green success popup
            let successPopup = document.getElementById('holidaySuccessPopup');
            successPopup.style.display = 'flex';

            let holiday = data.holiday;

            let dateParts = holiday.date.split('-');
            let formattedDate = dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0];

            let day = new Date(holiday.date).toLocaleDateString('en-US', {
                weekday: 'long',
                timeZone: 'UTC'
            });

            let tableBody = document.getElementById('holidayTableBody');

            let existingRow = document.getElementById('holiday-row-' + holiday.id);

            if (existingRow) {

                existingRow.cells[1].textContent = formattedDate;
                existingRow.cells[2].textContent = holiday.reason;
                existingRow.cells[3].textContent = day;

            } else {

                let newRow = document.createElement('tr');
                newRow.id = 'holiday-row-' + holiday.id;

                newRow.innerHTML = `
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>
                        <button type="button" class="btn btn-sm btn-primary"
                            onclick="editHoliday(${holiday.id})">Edit</button>

                        <button type="button" class="btn btn-sm btn-danger"
                            onclick="deleteHoliday(${holiday.id})">Delete</button>
                    </td>
                `;

                newRow.cells[1].textContent = formattedDate;
                newRow.cells[2].textContent = holiday.reason;
                newRow.cells[3].textContent = day;

                tableBody.appendChild(newRow);
            }

            let rows = Array.from(tableBody.querySelectorAll('tr'));

            rows.sort((a, b) => {
                let dateA = a.cells[1].textContent.split('-').reverse().join('-');
                let dateB = b.cells[1].textContent.split('-').reverse().join('-');
                return dateA.localeCompare(dateB);
            });

            rows.forEach(row => tableBody.appendChild(row));

            tableBody.querySelectorAll('tr').forEach((row, index) => {
                row.cells[0].textContent = index + 1;
            });

            let holidayCells = document.querySelectorAll(
                `[data-attendance-date="${holiday.date}"]`
            );

            holidayCells.forEach(holidayCell => {
                holidayCell.innerHTML = `
                    <div class="border rounded bg-secondary-subtle text-secondary
                    d-flex align-items-center justify-content-center"
                    style="width:24px; height:24px; margin:auto; font-size:11px;">
                        H
                    </div>
                `;
            });

            holidayForm.reset();

        })

        .catch(error => {
            alert(error.message);
        });

    });

});

</script>
</div>