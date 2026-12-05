
<style>
    .medical-page {
        padding: 25px;
        color: #232F3E;
    }

    .medical-page-header {
        margin-bottom: 25px;
    }

    .medical-page-header h3 {
        color: #414A24;
        font-weight: 700;
    }

    .medical-request-card {
        background: #FFFFFF;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(65, 74, 36, 0.08);
        border: 1px solid #DDE1C5;
    }

    .medical-card-title {
        color: #414A24;
        font-weight: 700;
        font-size: 20px;
        margin-bottom: 20px;
    }

    .form-label {
        color: #414A24;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control {
        border: 1px solid #C5CA98;
        border-radius: 8px;
        padding: 11px 13px;
    }

    .form-control:focus {
        border-color: #7C8256;
        box-shadow: 0 0 0 0.2rem rgba(124, 130, 86, 0.15);
    }

    .medical-submit-btn {
        background: #7C8256;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 11px 25px;
        font-weight: 600;
        transition: 0.3s;
    }

    .medical-submit-btn:hover {
        background: #414A24;
        color: white;
    }

    .medical-table {
        border: 1px solid #E6E8C8;
    }

    .medical-table thead th {
        background: #C5CA98;
        color: #414A24;
        font-weight: 700;
        padding: 13px;
        white-space: nowrap;
    }

    .medical-table tbody td {
        padding: 13px;
        color: #414A24;
        border-color: #E6E8C8;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-approved {
        background: #DDF1E3;
        color: #267442;
    }

    .status-rejected {
        background: #F8DFE1;
        color: #B42332;
    }

    .status-pending {
        background: #FFF3CD;
        color: #856404;
    }

    @media (max-width: 768px) {
        .medical-page {
            padding: 15px;
        }

        .medical-request-card {
            padding: 17px;
        }
    }
</style>

<div class="medical-page">
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3 shadow"
         style="z-index: 2000; min-width: 300px; text-align: center;">
        {{ session('success') }}

        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif
    <div class="medical-page-header">
        <h3>
            <i class="bi bi-calendar2-plus me-2"></i>
            Medical Leave Request
        </h3>
        <p class="text-muted mb-0">
            Submit your medical leave request and check its status.
        </p>
    </div>
    <!-- Medical Leave Request Form -->
    <div class="medical-request-card">
        <h5 class="medical-card-title">
            <i class="bi bi-pencil-square me-2"></i>
            Apply for Medical Leave
        </h5>
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ url('/submitLeave') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="leaveDate" class="form-label">
                    Leave Date
                </label>

                <input
                    type="date"
                    name="leaveDate"
                    id="leaveDate"
                    class="form-control"
                    value="{{ old('leaveDate') }}"
                    required>
            </div>
            <div class="mb-4">
                <label for="reason" class="form-label">
                    Reason
                </label>
                <textarea
                    name="reason"
                    id="reason"
                    class="form-control"
                    rows="4"
                    placeholder="Enter your medical leave reason..."
                    required
                >{{ old('reason') }}</textarea>
            </div>
            <button type="submit" class="medical-submit-btn">
                <i class="bi bi-send me-2"></i>
                Submit Request
            </button>
        </form>
    </div>
    <!-- Leave Request History -->
    <div class="medical-request-card">
        <h5 class="medical-card-title">
            <i class="bi bi-clock-history me-2"></i>
            Leave Request History
        </h5>
        <div class="table-responsive">
            <table class="table medical-table text-center align-middle mb-0">
                <thead>
                    <tr>
                        <th>Leave Date</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveRequests as $leave)
                        <tr>
                            <td>
                                {{ date('d-m-Y', strtotime($leave->leave_date)) }}
                            </td>
                            <td>
                                {{ $leave->reason }}
                            </td>
                            <td>
                                @if(strtolower(trim($leave->status)) == 'approved')
                                    <span class="status-badge status-approved">
                                        Approved
                                    </span>
                                @elseif(strtolower(trim($leave->status)) == 'rejected')
                                    <span class="status-badge status-rejected">
                                        Rejected
                                    </span>
                                @else
                                    <span class="status-badge status-pending">
                                        Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-muted py-4">
                                No leave requests found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
