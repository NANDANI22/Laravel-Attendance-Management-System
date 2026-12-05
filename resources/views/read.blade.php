<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
    .pagination {
    justify-content: center;
    gap: 4px;
}

.pagination .page-link {
    font-size: 13px;
    padding: 5px 11px;
    color: #414A24;
}

.pagination .page-item.active .page-link {
    background-color: #C5CA98;
    border-color: #C5CA98;
    color: white;
}

.pagination .page-link:focus {
    box-shadow: none;
}
</style>
</head>
<body>
<ul class="nav flex-column position-fixed top-0 start-0 bg-light p-3 vh-100 shadow"
        style="width: 200px;">
        <h3 class="mb-4"><i>Admin Panel</i></h3>
<a class="nav-link" href="/read" onclick="showUsers()">Users Data</a>

<!-- Pehle tha: onclick="showAttendance()" -->
<a class="nav-link" href="/read?section=attendance">Attendance</a>
<a class="nav-link" href="/read?section=adminYearlyPage">Yearly Holiday</a>
<a class="nav-link" href="/read?section=medicalRequest">Leave Records</a>
<a class = "nav-link" href="/read?section=settingAdmin">Setting</a>

       <form action="/logout" method = "POST">
        @csrf 
        <button type = "button" class="nav-link text-danger"
        data-bs-toggle = "modal"
        data-bs-target = "#logoutModal">
           <b>Logout</b>
        </button>
       </form>
</ul>
    <div style="margin-left: 220px; padding: 20px 10px;">
        <div id = "usersData">
<h1 class="text-center mb-3" style="color: #C5CA98;">
    <b>Admin Dashboard</b>
</h1>
   <p class = "text-center text-success">Welcome , {{Auth::user()->name}}!</p>

<div  class="table-responsive shadow-sm p-2 bg-white rounded">
    <div class = "bg-light border rounded py-2 px-2 mb-3">
        <span class ="text-secondary"><b>Manage Users</b></span>
    </div>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class = "btn btn-primary d-flex  align-items-center justify-content-center">
<b>Total Users : {{ \App\Models\User::count() }}</b>
    </div>

   <button type = "button" class = "btn btn-success btn"
          data-bs-toggle= "modal"
          data-bs-target = "#createModal">
  <b>+ Create User</b>
    </button>
</div>
<table class="table table-striped table-hover table-sm align-middle mb-0 w-100" style = "background : #C5CA98;">
    <thead class="table-light table-hover">
    <tr>
      <th scope="col" class = "fs-5 fw-bold  py-3 px-3 ">#</th>
      <th scope="col"  class = "fs-5 fw-bold  py-3 px-3 ">Name</th>
      <th scope="col"  class = "fs-5 fw-bold  py-3 px-3 ">Email</th>
      <th scope="col"  class = "fs-5 fw-bold  py-3 px-3 ">Role</th>
      <th scope = "col"  class = "fs-5 fw-bold  py-3 px-3 ">Update</th>
      <th scope = "col" class = "fs-5 fw-bold  py-3 px-3 ">Delete</th>
    </tr>
  </thead>
  <tbody>
      @foreach($users as $user)
<tr>

<td class="py-3 px-3">
    {{ $users->firstItem() + $loop->index }}
</td>
<td class = "py-3 px-3" >{{$user->name}}</td>
<td class = "py-3 px-3" >{{$user->email}}</td>
<td class = "py-3 px-3" >
    @if($user -> role == 'Admin')
    <span class = "text-primary">Admin</span>
    @else
    <span class = "text-success">User</span>
    @endif
</td>
<td class="py-3 px-3">
<button type="button" class="btn btn-info btn-sm shadow"
            onclick="showEdit({{ $user->id }})">
        Edit
    </button>
</td>
<td class = "py-3 px-3" >
        <button type = "button" class="btn btn-danger btn-sm shadow" 
        onclick = "showDelete({{$user -> id}})" >
        Delete </button>
</td>
    </tr>
    @endforeach
     </tbody>
</table>
<div class="d-flex justify-content-center mt-3">
    {{ $users->onEachSide(1)->links('pagination::simple-bootstrap-5') }}
</div>

<div class="text-muted small text-center mt-2">
    Showing {{ $users->firstItem() ?? 0 }}
    to {{ $users->lastItem() ?? 0 }}
    of {{ $users->total() }} users
</div>
</div>
</div>
  @if(session('loginSuccess'))
        <div class = "alert alert-success alert-dismissible position-fixed top-0 start-50 translate-middle-x mt-2" role="alert"">
      {{session('loginSuccess')}}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

        </div>
        @endif
@if(session('updateSuccess'))
    <div class="alert alert-success alert-dismissible position-fixed top-0 start-50 translate-middle-x mt-2" role="alert">
        {{ session('updateSuccess') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('deleteSuccess'))
    <div class="alert alert-success alert-dismissible position-fixed top-0 start-50 translate-middle-x mt-2" role="alert">
        {{ session('deleteSuccess') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if ($errors->update->any())
    <div class="alert alert-danger alert-dismissible position-fixed top-0 start-50 translate-middle-x mt-2" role="alert" >
        @foreach ($errors->update->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class= "modal fade" id = "createModal" tabindex = "-1">
    <div class = "modal-dialog modal-dialog-centered">
        <div class = "modal-content">
            <div class = "modal-body">
            <div id = "create">
               @include('create')
            </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex = "-1">
<div class = "modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-body" id="editModalBody">
        </div>
    </div>
</div>
</div>

<div class = "modal fade" id="logoutModal" tabindex = "-1">
    <div class = "modal-dialog modal-dialog-centered" >
        <div class = "modal-content">
            <div class = "modal-body text-center p-4">
         <h3 class = "mb-3">Are you sure ?</h3>
         <p class = "text-muted">Are you sure you want to logout ?</p>
         <form action="/logout" method = "POST">
            @csrf
            <button type="submit" class= "btn btn-danger">logout</button>
             <button type = "button" class = "btn btn-secondary" data-bs-dismiss = "modal">Cancel</button>
         </form>
            </div>
        </div>
    </div>
</div>

<div class = "modal fade" id= "deleteModal" tabindex = "-1">
    <div class = "modal-dialog modal-dialog-centered">
        <div class = "modal-content">
            <div class = "modal-body text-center p-4">
              <h3 class="mb-3">Are you sure?</h3>
              <p class = "text-muted">Are you sure want to delete this user ? </p>
              <form id = "deleteForm" method = "POST">
                @csrf 
                @method('DELETE')
                <button type = "submit" class = "btn btn-danger">delete</button>
                <button type = "button" class = "btn btn-secondary" data-bs-dismiss = "modal">Cancel</button>
              </form>
            </div>
        </div>
    </div>
</div>
@foreach($users as $user)
<div id="edit-{{ $user->id }}" style="display:none;">
  @include('edit' , ['user' => $user])
</div>
@endforeach

@if(request('section') == 'attendance' || session('showAttendance'))
<div id="attendance">
    @include('attendance')
</div>
@else
<div id="attendance" style="display:none;"></div>
@endif
<div id="adminYearlyPage" style="display:none;">
    @include('adminYearlyPage', [
        'holidays' => $holidays,
        'selectedYear' => $selectedYear,
        'totalHolidays' => $totalHolidays
    ])
</div>
<div id="medicalRequest" style="display:none;" >
    @include('medicalRequest')
</div>
<div id="settingAdmin" style="display:none;">
@include('settingAdmin')
</div>
<script>
    function showAttendance(){
        document.getElementById('attendance').style.display = 'block';
        document.getElementById('usersData').style.display = 'none';
        document.getElementById('adminYearlyPage').style.display = 'none';
    }

    function showUsers(){
        document.getElementById('usersData').style.display = 'block';
        document.getElementById('attendance').style.display = 'none';
        document.getElementById('adminYearlyPage').style.display = 'none';
    }

    function showYearlyHoliday(){
        document.getElementById('adminYearlyPage').style.display = 'block';
        document.getElementById('usersData').style.display = 'none';
        document.getElementById('attendance').style.display = 'none';
    }
function showMedicalRequest(){
    document.getElementById('medicalRequest').style.display = 'block';
    document.getElementById('usersData').style.display = 'none';
    document.getElementById('attendance').style.display = 'none';
    document.getElementById('adminYearlyPage').style.display = 'none';
}
function showSettingAdmin(){
    document.getElementById('settingAdmin').style.display = 'block';
     document.getElementById('medicalRequest').style.display = 'none';
    document.getElementById('usersData').style.display = 'none';
    document.getElementById('attendance').style.display = 'none';
    document.getElementById('adminYearlyPage').style.display = 'none';
}
    @if(request('section') == 'attendance' || session('showAttendance'))
        showAttendance();
   @elseif(request('section') == 'adminYearlyPage')
    showYearlyHoliday();
@elseif(request('section') == 'medicalRequest')
    showMedicalRequest();
    @elseif(request('section') == 'settingAdmin')
    showSettingAdmin();
@else
    showUsers();
@endif
</script>
<script>
  function showEdit(id){
    let form = document.getElementById('edit-' + id);
     document.getElementById('editModalBody').innerHTML = form.innerHTML;
     let editModal = new bootstrap.Modal(
          document.getElementById('editModal')
     );
     editModal.show();
  }
</script>
<script>
    function showDelete(id){
         document.getElementById('deleteForm').action = '/delete/' + id;
         let deleteModal = new bootstrap.Modal(
             document.getElementById('deleteModal')
         );
         deleteModal.show();
    }
</script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </div>
    <!-- <script>
        @if(session('showEdit'))
        var editModal = new bootstrap.Modal(
            document.getElementById('editModal')
        );
        editModal.show();
        @endif
    </script> -->
<script>
    document.addEventListener('submit' , async function(event){
        const form = event.target;
        if(form.id !== 'createForm'){
            return;
        }
        event.preventDefault();
        event.stopImmediatePropagation();
        
const messageBox = document.getElementById('createMessage');
const submitButton = form.querySelector('button[type = "submit"]');
messageBox.innerHTML = '';
submitButton.disabled = true;

try{
    const response = await fetch(form.action ,{
      method : 'POST' ,
      body : new FormData(form),
      headers :{
      'X-Requested-With' : 'XMLHttpRequest',
      'Accept' : 'application/json'
    }
    });
    const data = await response.json();
    const alertBox = document.createElement('div');
    alertBox.className = response.ok && data.success
    ? 'alert alert-success py-2 px-3 mb-0 small'
    : 'alert alert-danger py-2 px-3 mb-0 small';
    alertBox.style.minHeight = '55px';
alertBox.style.height = 'auto';

alertBox.classList.add('alert-dismissible');
alertBox.innerHTML += `
<button type="button" class = "btn-close"  aria-label="Close"
        onclick="this.parentElement.remove()">
        </button>`;

if(response.ok && data.success){
    // alertBox.textContent = data.message;
    const message = document.createElement('div');
    message.textContent = data.message;
    alertBox.appendChild(message);

    messageBox.appendChild(alertBox);
    form.reset();
    location.reload();
}
else{
    const errors = data.errors || [
data.message ||'Something went wrong ! please try again'
    ];
    errors.forEach(function(error){
        const line = document.createElement('div');
        line.textContent = error;
        // alertBox.textContent = data.error;
        alertBox.appendChild(line);
    });
    messageBox.appendChild(alertBox);
}
} catch(error){
const alertBox = document.createElement('div');
alertBox.className = 'alert alert-danger alert-dismissible py-2 px-3 mb-0';
alertBox.textContent = 'Something went wrong. Please try again.';
messageBox.appendChild(alertBox);
}
finally{
    submitButton.disabled = false;
}
    });
</script>
<script>
document.addEventListener('submit', async function(e) {

    const form = e.target.closest('.medical-action-form');

    if (!form) return;

    e.preventDefault();

    const row = form.closest('tr');
    const button = form.querySelector('button[type="submit"]');

    button.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: new FormData(form)
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Something went wrong!');
        }

        const statusCell = row.querySelector('.medical-status');

      const oldStatus = statusCell.textContent.trim().toLowerCase();
const newStatus = data.status.toLowerCase();

const approvedCount = document.getElementById('approvedCount');
const rejectedCount = document.getElementById('rejectedCount');
const pendingCount = document.getElementById('pendingCount');

approvedCount.textContent = data.approvedCount;
rejectedCount.textContent = data.rejectedCount;
pendingCount.textContent = data.pendingCount;

statusCell.innerHTML = data.status === 'approved'
    ? '<span class="badge rounded-pill" style="background:#DDF1E3; color:#34754B; padding:8px 14px;">Approved</span>'
    : '<span class="badge rounded-pill" style="background:#F8DFE1; color:#A33D48; padding:8px 14px;">Rejected</span>';

row.querySelectorAll('.medical-action-form button').forEach(btn => {
    btn.disabled = false;
});
    const popup = document.createElement('div');

const isApproved = data.status === 'approved';

popup.style.cssText = `
    position: fixed;
    top: 15px;
    left: 50%;
    transform: translateX(-50%);
    background: ${isApproved ? '#198754' : '#DC3545'};
    color: white;
    padding: 14px 45px 14px 22px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    z-index: 999999;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    min-width: 300px;
    text-align: center;
`;

const message = document.createElement('span');
message.textContent = data.message;

const closeBtn = document.createElement('button');
closeBtn.innerHTML = '&times;';
closeBtn.style.cssText = `
    position: absolute;
    right: 12px;
    top: 8px;
    background: none;
    border: none;
    color: white;
    font-size: 23px;
    cursor: pointer;
`;

closeBtn.onclick = () => popup.remove();

popup.appendChild(message);
popup.appendChild(closeBtn);

document.body.appendChild(popup);

setTimeout(() => popup.remove(), 4000);

    } catch (error) {
        alert(error.message);
        button.disabled = false;
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>