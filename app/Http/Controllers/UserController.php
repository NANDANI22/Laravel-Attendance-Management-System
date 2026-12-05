<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\attendanceLeave;
use App\Models\Holiday;
use App\Models\YearlyHoliday;

class UserController extends Controller
{

public function createAdmin(){

$email = 'masurkarn383@gmail.com';
if(User::where('email' , $email)->exists()){
  return redirect('/login')->with('error' , 'This email is already registered');
}
    User::create([
     'name' => 'Nandani',
     'email' => $email,
     'password' => Hash::make('987654321'),
     'role' => 'Admin'
    ]);
    return 'Admin Created Successfully';
}
  
    public function login(Request $request){
      $request -> validate([
   'email' => 'required|email',
    'password' => 'required|min:6'
      ],
      [
        'email.required' => 'Please enter your email',
        'password.required' => 'Please enter your password'
      ]);

      $user = User::where('email', $request->email)->first();
      if(!$user || !Hash::check($request -> password , $user -> password)){
       return redirect('/login')->with('error' , 'Invalid email or password');
      }
      if($user->role != $request->role){
       return redirect('/login')->with('error' , 'Selected role does not match');
      }
      Auth::login($user);
      $request -> session() -> regenerate();
    
      if($user->role == 'Admin'){
        return redirect('/read')->with('loginSuccess', 'login Successful as an admin');
      }
      return redirect('/userRead')->with('loginSuccess', 'login Successful');
    }
    public function logout(){
      Auth::logout();
      return redirect('/login');
    }
    public function userRead(){
     $attendanceMonth = request(('attendance_month'), date('n'));
     $attendanceYear = request(('attendance_year'),date('Y'));
     $userId = Auth::user()->id;
     $leaveRequests = attendanceLeave::where('user_id', $userId)
    ->whereMonth('leave_date', $attendanceMonth)
    ->whereYear('leave_date', $attendanceYear)
    ->get();
     $attendanceRecords = Attendance::where('user_id', $userId)->whereMonth('date' , $attendanceMonth)->whereYear('date' , $attendanceYear)
     ->get();
     $holidayDates = Holiday::whereMonth('date', $attendanceMonth)
    ->whereYear('date', $attendanceYear)
    ->pluck('date')
    ->map(fn($date) => date('Y-m-d', strtotime($date)))
    ->toArray();

$workingAttendance = $attendanceRecords->filter(function ($record) use ($holidayDates) {
    $date = date('Y-m-d', strtotime($record->date));

    return date('N', strtotime($date)) != 7
        && !in_array($date, $holidayDates)
        && $record->status != 'H';
});

$totalPresent = $workingAttendance->where('status', 'P')->count();
$totalAbsent = $workingAttendance->where('status', 'A')->count();
$totalMedical = $workingAttendance->where('status', 'M')->count();

$totalHoliday = $attendanceRecords->where('status', 'H')->count();
$holidaySelectedYear = request('year', now()->year);

$holidays = YearlyHoliday::whereYear('date', $holidaySelectedYear)
    ->orderBy('date', 'asc')
    ->get();
      return view('userRead' , compact('attendanceMonth' , 'attendanceYear' ,'attendanceRecords' , 'totalPresent' , 'totalAbsent' , 'totalMedical' , 'totalHoliday' , 'leaveRequests' , 'holidaySelectedYear' , 'holidays'));
    }
    
   public function create(){
    return view('create');
   }
   public function register(Request $request){
    $validator = \Illuminate\Support\Facades\Validator::make (
      $request -> all(),
      [
     'name' => 'required',
'email' => 'required|email|unique:users,email',
     'password' => 'required|min:6',
     'role' => 'required'
    ], 
    [
      'name.required' => 'Please enter your name',
      'email.required' => 'Please enter your valid email',
      'password.required' => 'Please enter your password',
     'email.unique'=> 'This email is already registered , Please use another email',
     'role.required' => 'Please select users role',
    ]
    );
    if($validator -> fails()){
      return response()->json([
   'success' => false,
   'errors' => $validator->errors()->all(),
      ],422);
    }
    $user = User::create([
     'name'=> $request -> name ,
'email' => $request -> email,
'password' => Hash::make($request -> password),
'role' => $request -> role,
    ]);
return response() -> json([
'success' => true,
'message' => 'User Created Successfully',
]);
  }
    public function read(){
$users = User::orderBy('name', 'asc')->paginate(15);
      $leaveRequest = attendanceLeave::with('user')
      ->where('status' , 'pending')
        ->latest()
        ->get();

        $medicalRequest = attendanceLeave::with('user')
        ->latest()
        ->get();

        $selectedYear = request('year', now()->year);
        $allYearlyHolidays = YearlyHoliday::orderBy('date')->get();

$holidays = $allYearlyHolidays->filter(function ($holiday) use ($selectedYear) {
    return date('Y', strtotime($holiday->date)) == $selectedYear;
});

$totalHolidays = $holidays->count();

$totalHolidays = $holidays->count();
$admin = Auth::user();
return view('read', compact(
    'users',
    'leaveRequest',
    'medicalRequest',
    'holidays',
    'selectedYear',
    'totalHolidays',
    'allYearlyHolidays',
    'admin'
));    }
     
    public function update($id){
       $user = User::findOrFail($id);
       return view('edit' , compact('user'));
    }
public function saveUpdate(Request $request , $id){
  $request->session()->flash('showEdit' , true);
         $user = User::findorFail($id);
         $request -> validateWithBag('update' , [
  'name' => 'required',
'email' => 'required|email|unique:users,email,' . $user -> id,
  'role' => 'required'
         ],
         [
'email.unique' => 'This email is already registered! Please use a different email.',         
]);
         
       $user->update([
        'name' => $request -> name,
        'email' => $request -> email,
        'role' => $request -> role ,
       ]);
       return redirect('/read')->with('updateSuccess' , 'Updated users data successfully for ' . $user -> name );
    }
   
     public function deleteList(){
      $users = User::all();
      return view('delete' , compact('users'));
    }

    public function userDelete($id){
    $user = User::findOrFail($id);
    $user->attendances()->delete();
    $user->delete();
    return redirect('/read')->with('deleteSuccess', 'User data deleted successfully');
}
public function attendance(Request $request)
{
    $month = $request->input('month', now()->month);
    $year = $request->input('year', now()->year);

    $users = User::orderBy('name', 'asc')
                 ->paginate(15)
                 ->withQueryString();

    $startDate = now()->setDate($year, $month, 1)->startOfMonth();
    $endDate = $startDate->copy()->endOfMonth();

    $records = Attendance::whereBetween('date', [$startDate, $endDate])
                         ->get()
                         ->groupBy('user_id');

    // Holiday dates - YearlyHoliday + Holiday dono se
    $holidayDates = YearlyHoliday::whereBetween('date', [$startDate, $endDate])
                         ->pluck('date')
                         ->map(fn($date) => date('Y-m-d', strtotime($date)))
                         ->toArray();

    $holidayDates2 = Holiday::whereBetween('date', [$startDate, $endDate])
                         ->pluck('date')
                         ->map(fn($date) => date('Y-m-d', strtotime($date)))
                         ->toArray();

    $holidayDates = array_merge($holidayDates, $holidayDates2);

    // Total Working Days = Total din - Sunday - Pure Holidays
    $totalWorkingDaysAll = 0;
    for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
        if ($d->isSunday()) continue;
        if (in_array($d->toDateString(), $holidayDates)) continue;
        $totalWorkingDaysAll++;
    }

    foreach ($users as $user) {
        $working = ($records[$user->id] ?? collect())->filter(function ($record) use ($holidayDates) {
            $date = date('Y-m-d', strtotime($record->date));
            return date('N', strtotime($date)) != 7
                && !in_array($date, $holidayDates)
                && $record->status != 'H';
        });

        $user->presentCount = $working->where('status', 'P')->count();
        $user->absentCount = $working->where('status', 'A')->count();
        $user->medicalCount = $working->where('status', 'M')->count();
$totalWorkingDays = $totalWorkingDaysAll;

$user->percentage = $totalWorkingDays > 0
    ? max(0, round((($user->presentCount - $user->absentCount) / $totalWorkingDays) * 100, 2))
    : 0;
    }
    return view('attendance', compact('users', 'month', 'year'));
}

    public function saveAttendance(Request $request){
    $request -> validate([
    'user_id' =>'required|exists:users,id',
    'date'=>'required|date',
    'status'=>'required|in:P,A,M,H'
    ]);
   
      Attendance::updateOrCreate(
        [
            'user_id' => $request->user_id,
            'date' => $request->date
        ],
        [
            'status' => $request->status
        ]
    );
    $attendanceCount = Attendance::where('date' , $request -> date)->get();
    $presentCount = $attendanceCount->where('status' , 'P')->count();
    $absentCount = $attendanceCount->where('status' ,'A')->count();
    $medicalCount = $attendanceCount->where('status' , 'M')->count();
    $holidayCount = $attendanceCount->where('status' , 'H')->count();

   $userAttendance = Attendance::where('user_id', $request->user_id)
    ->whereMonth('date', date('m', strtotime($request->date)))
    ->whereYear('date', date('Y', strtotime($request->date)))
    ->get();

$month = date('m', strtotime($request->date));
$year = date('Y', strtotime($request->date));

$holidayDates = YearlyHoliday::whereMonth('date', $month)
    ->whereYear('date', $year)
    ->pluck('date')
    ->map(fn($date) => date('Y-m-d', strtotime($date)))
    ->toArray();

$holidayDates2 = Holiday::whereMonth('date', $month)
    ->whereYear('date', $year)
    ->pluck('date')
    ->map(fn($date) => date('Y-m-d', strtotime($date)))
    ->toArray();

$holidayDates = array_merge($holidayDates, $holidayDates2);

$workingAttendance = $userAttendance->filter(function ($record) use ($holidayDates) {
    $recordDate = date('Y-m-d', strtotime($record->date));
    return date('w', strtotime($recordDate)) != 0
        && !in_array($recordDate, $holidayDates)
        && $record->status != 'H';
});

$userPresent = $workingAttendance->where('status', 'P')->count();
$userAbsent = $workingAttendance->where('status', 'A')->count();
$userMedical = $workingAttendance->where('status', 'M')->count();

// Total Working Days = us mahine ke din - Sunday - Holiday - Medical
$start = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
$end = $start->copy()->endOfMonth();
$totalWorkingDaysAll = 0;
for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
    if ($d->isSunday()) continue;
    if (in_array($d->toDateString(), $holidayDates)) continue;
    $totalWorkingDaysAll++;
}
$totalWorkingDays = $totalWorkingDaysAll;

$percentageTotal = $totalWorkingDays > 0
    ? max(0, round((($userPresent - $userAbsent) / $totalWorkingDays) * 100, 2))
    : 0;

   return response() -> json([
      'success' => true,
        'message' => 'Attendance saved successfully',
        'presentCount' => $presentCount,
        'absentCount' => $absentCount,
        'medicalCount' => $medicalCount,
        'holidayCount' => $holidayCount,
        'userPresent' => $userPresent,
        'userAbsent' => $userAbsent,
        'userMedical' => $userMedical,
        'percentageTotal' => $percentageTotal
   ]);
    }
 public function submitLeave(Request $request){
    $request -> validate([
   'leaveDate' => 'required|date',
   'reason' => 'required|string'
    ]);
    attendanceLeave::create([
'user_id' => Auth::id(),
'leave_date' => $request -> leaveDate,
'reason' => $request -> reason,
'status' => 'pending'
    ]);
return redirect('/userRead?section=userMedicalLeave')
    ->with('success', 'Medical leave request sent successfully'); }

public function approveLeave($id){
    $leave = attendanceLeave::findOrFail($id);
    $leave->update([
        'status' => 'approved'
    ]);
    return response()->json([
        'success' => true,
        'status' => 'approved',
        'message' => 'Medical leave approved successfully!',
        'approvedCount' => attendanceLeave::where('status', 'approved')->count(),
        'rejectedCount' => attendanceLeave::where('status', 'rejected')->count(),
        'pendingCount' => attendanceLeave::where('status', 'pending')->count()
    ]);
}

public function rejectLeave($id){
    $leave = attendanceLeave::findOrFail($id);
    $leave->update([
        'status' => 'rejected'
    ]);
    return response()->json([
        'success' => true,
        'status' => 'rejected',
        'message' => 'Medical leave rejected successfully!',
        'approvedCount' => attendanceLeave::where('status', 'approved')->count(),
        'rejectedCount' => attendanceLeave::where('status', 'rejected')->count(),
        'pendingCount' => attendanceLeave::where('status', 'pending')->count()
    ]);
}

public function markLeave(Request $request){
$request -> validate([
'date' => 'required|date',
'reason' => 'required|string'
],[
  'date.required' => 'Please select a date',
  'reason.required' => 'Please enter a valid reason'
]
);
$holiday = Holiday::updateOrCreate(
    ['date' => $request->date],
    ['reason' => $request->reason]
);
return response() -> json([
'message' => 'Holiday marked successfully!',
 'holiday' => [
        'id' => $holiday->id,
        'date' => $holiday->date,
        'reason' => $holiday->reason
    ]
]);
}

public function updateHoliday(Request $request, $id){
    $holiday = Holiday::findOrFail($id);
    $request->validate([
        'date' => 'required|date',
        'reason' => 'required|string'
    ]);
    $holiday->date = $request->date;
    $holiday->reason = $request->reason;
    $holiday->save();
    return response()->json([
        'message' => 'Holiday updated successfully!',
        'holiday' => $holiday
    ]);
}
public function deleteHoliday($id)
{
    $holiday = Holiday::findOrFail($id);
    $holiday->delete();
    return response()->json([
        'message' => 'Holiday deleted successfully!'
    ]);
}
public function adminYearlyPage(Request $request)
{
    $selectedYear = $request->input('year', now()->year);
    $holidays = YearlyHoliday::whereYear('date', $selectedYear)
                ->orderBy('date')
                ->get();
    $totalHolidays = $holidays->count();
    $users = User::orderBy('name', 'asc')->get();
    $leaveRequest = attendanceLeave::with('user')
        ->where('status', 'pending')
        ->latest()
        ->get();
    $medicalRequest = attendanceLeave::with('user')
        ->latest()
        ->get();
    return view('read', compact(
        'users',
        'leaveRequest',
        'medicalRequest',
        'holidays',
        'selectedYear',
        'totalHolidays'
    ));
}
public function storeYearlyHoliday(Request $request)
{
    $validated = $request->validate([
        'date' => 'required|date',
        'reason' => 'required|string|max:255'
    ]);
    YearlyHoliday::updateOrCreate(
        ['date' => $validated['date']],
        ['reason' => $validated['reason']]
    );
return redirect('/read?section=adminYearlyPage&year=' . date('Y', strtotime($validated['date'])))
    ->with('success', 'Holiday saved successfully!');
}
public function updateYearlyHoliday(Request $request, $id)
{
    $validated = $request->validate([
        'date' => 'required|date',
        'reason' => 'required|string|max:255'
    ]);
    $holiday = YearlyHoliday::findOrFail($id);
    $holiday->update($validated);
    return redirect()->route('yearlyHolidays', [
        'year' => date('Y', strtotime($validated['date']))
    ])->with('success', 'Holiday updated successfully!');
}
public function destroyYearlyHoliday($id)
{
    $holiday = YearlyHoliday::findOrFail($id);
    $year = date('Y', strtotime($holiday->date));
    $holiday->delete();
    return redirect()->route('yearlyHolidays', [
        'year' => $year
    ])->with('success', 'Holiday deleted successfully!');
}
public function getYearlyHolidays(Request $request)
{
    $year = $request->year;
    $holidays = YearlyHoliday::whereYear('date', $year)
        ->orderBy('date')
        ->get();
    return response()->json([
        'holidays' => $holidays,
        'totalHolidays' => $holidays->count()
    ]);
}
public function deleteYearlyHoliday($id)
{
    $holiday = YearlyHoliday::findOrFail($id);
    $holiday->delete();
   return response()->json([
    'success' => true,
    'deleteSuccess' => 'Holiday Deleted Successfully!',
    'message' => 'The holiday has been removed successfully.'
]);
}
public function userMedicalLeave()
{
    $leaveRequests = attendanceLeave::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();
    return view('userMedicalLeave', compact('leaveRequests'));
}
public function yearlyHolidayUser(Request $request)
{
    $selectedYear = $request->input('year', now()->year);
    $holidays = YearlyHoliday::whereYear('date', $selectedYear)
        ->orderBy('date', 'asc')
        ->get();
    return view('yearlyHolidayUser', compact('selectedYear', 'holidays'));
}
public function settingAdmin(){
     $admin = Auth::user();
     return view('settingAdmin' , compact('admin'));
}
public function updateAdminProfile(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
    ]);
    $admin = Auth::user();
    $admin->name = $validated['name'];
    $admin->email = $validated['email'];
    $admin->save();
    return response()->json([
        'success' => true,
        'message' => 'Profile updated successfully!',
        'name' => $admin->name,
        'email' => $admin->email
    ]);
}
public function updateAdminPassword(Request $request){
    $validated = $request->validate([
'current_password' => 'required',
'new_password' => 'required|min:8|confirmed'
    ]);
    $admin = Auth::user();
   if(!Hash::check($validated['current_password'], $admin->password)){
    return back()->with('error', 'Incorrect current password');
}
$admin->password = Hash::make($validated['new_password']);
$admin->save();
return back()->with('success', 'Password updated successfully!');
}
}