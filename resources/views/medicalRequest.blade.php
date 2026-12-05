<style>
   
</style>
@php
    $totalRequests = $medicalRequest->count();

    $pendingRequests = $medicalRequest->filter(function ($leave) {
        return strtolower(trim($leave->status)) == 'pending';
    })->count();

    $approvedRequests = $medicalRequest->filter(function ($leave) {
        return strtolower(trim($leave->status)) == 'approved';
    })->count();

    $rejectedRequests = $medicalRequest->filter(function ($leave) {
        return strtolower(trim($leave->status)) == 'rejected';
    })->count();
@endphp

<!-- Main Header -->
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; width:100%; margin-bottom:25px; padding:25px 28px; border-radius:14px; background: #C5CA98
; box-shadow:0 5px 15px rgba(0,0,0,0.12);">

    <div style="display:flex; align-items:center; gap:15px;">
        <div style="width:48px; height:48px; border-radius:50%; background:rgba(255,255,255,0.18); display:flex; align-items:center; justify-content:center;">
            <span style="font-size:27px; color:white;">♥</span>
        </div>

        <div>
            <h4 style="margin:0; color:black; font-weight:700;">
                Employee Medical Leave Management
            </h4>
            <p style="margin:5px 0 0; font-size:13px;">
                Review employee medical leave applications, verify supporting reasons, and update approval status.
            </p>
        </div>
    </div>

    <div style="background:#F1EBD7; color:#414A24; padding:10px 18px; border-radius:25px; font-weight:600;">
        📅 {{ date('F Y') }}
    </div>
</div>
<!-- Medical Leave History Card -->
<div style="background:#FFFFFF; border-radius:16px; padding:22px; margin-top:40px; box-shadow:0 5px 18px rgba(40,61,34,0.12); border:1px solid #DCE2C5;">

    <!-- Section Heading -->
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; padding:5px 5px 20px; border-bottom:2px solid #E8EBDD; margin-bottom:20px; ">

        <div style="border-left:5px solid #7C8256; padding-left:14px;">
            <h5 style="color:#283D22; font-weight:800; margin:0; font-size:19px;">
                Medical Leave Request History
            </h5>

            <p style="color:#858B78; font-size:13px; margin:6px 0 0;">
                View and manage all employee medical leave requests
            </p>
        </div>

       <div style="display:flex; align-items:center; justify-content:flex-end; gap:10px; flex-wrap:wrap; margin-left:auto;">

            <div style="background: #E8EDDC; color:#414A24; padding:11px 18px; border-radius:10px; font-size:13px; border:1px solid #D5DDBB;">
                <b>👥 Total Requests : {{ $totalRequests }}</b>
            </div>

            <div style="background: #C5CA98; color:#414A24; padding:11px 18px; border-radius:10px; font-size:13px; border:1px solid #D5DDBB;">
                <b>☑️ Approved : <span id="approvedCount">{{ $approvedRequests }}</span></b>
            </div>

            <div style="background: #F0B8BD; color:#414A24; padding:11px 18px; border-radius:10px; font-size:13px; border:1px solid #D5DDBB;">
                <b>🚫 Rejected : <span id="rejectedCount">{{ $rejectedRequests }}</span></b>
            </div>

            <div style="background:  #FFF3CD; color: #856404; padding:11px 18px; border-radius:10px; font-size:13px; border:1px solid #D5DDBB;">
                <b>⏳ Pending : <span id="pendingCount">{{ $pendingRequests }}</span></b>
            </div>
        </div>
    </div>
    <!-- Table -->
    <div class="table-responsive">
        <table class="table align-middle text-center mb-0" style="min-width:750px;">

            <thead>
                <tr>
                    <th style="background: #C5CA98; color:white; padding:15px;">ID</th>
                    <th style="background:#C5CA98; color:white; padding:15px;">Employee Name</th>
                    <th style="background:#C5CA98; color:white; padding:15px;">Date</th>
                    <th style="background:#C5CA98; color:white; padding:15px;">Reason</th>
                    <th style="background:#C5CA98; color:white; padding:15px;">Status</th>
                    <th style="background:#C5CA98; color:white; padding:15px;">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($medicalRequest as $leave)
                    <tr style="border-bottom:1px solid #E8EBDD;">

                        <td style="padding:15px; color: #626B50; font-weight:600;">
                            {{ $loop->iteration }}
                        </td>

                        <td style="padding:15px; color:#283D22; font-weight:600;">
                            {{ $leave->user->name }}
                        </td>

                        <td style="padding:15px; color:#626B50;">
                            {{ date('d-m-Y', strtotime($leave->leave_date)) }}
                        </td>

                        <td style="padding:15px; color:#626B50;">
                            {{ $leave->reason }}
                        </td>

                        <td class="medical-status" style="padding:15px;">
                            @if(strtolower($leave->status) == 'pending')
                                <span class="badge rounded-pill" style="background: #FFF3CD; color : #856404; padding:8px 14px;">Pending</span>

                            @elseif(strtolower($leave->status) == 'approved')
                                <span class="badge rounded-pill" style="background:#DDF1E3; color: #34754B; padding:8px 14px;">Approved</span>

                            @elseif(strtolower($leave->status) == 'rejected')
                                <span class="badge rounded-pill" style="background:#F8DFE1; color: #A33D48; padding:8px 14px;">Rejected</span>
                            @endif
                        </td>

                        <td style="padding:15px;">
                            <div class="d-flex justify-content-center gap-2">

                                <form action="/approveLeave/{{ $leave->id }}" method="POST" class="medical-action-form">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" style="background:#A8D8B5; color:#245B38; border:none; border-radius:6px; padding:6px 12px;">
                                        Approve
                                    </button>
                                </form>

                                <form action="/rejectLeave/{{ $leave->id }}" method="POST" class="medical-action-form">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" style="background:#F0B8BD; color:#963B45; border:none; border-radius:6px; padding:6px 12px;">
                                        Reject
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4" style="color:#858B78;">
                            No Medical Leave Requests Found
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>
