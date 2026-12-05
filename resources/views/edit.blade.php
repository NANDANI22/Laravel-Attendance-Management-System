<div class = "w-75 mx-auto  bg-white shadow-sm rounded p-4">
        <h2 class = "text-center text-primary mb-4">Edit Users Data</h2>
        <form action="/update/{{$user->id}}" method = "POST">
         @csrf 
         @method('PUT')
         <div class="mb-4 py-2">
    <label class="form-label"><b>Name</b></label>
    <input type="text" name="name" class="form-control"
           value="{{ $user->name }}" required>
</div>
<div class="mb-4">
    <label class="form-label"><b>Email</b></label>
    <input type="email" name="email" class="form-control"
           value="{{ $user->email }}" required>
</div>
<div class = "mb-4">
     <label class="form-label"><b>Role</b></label>
    <select class="form-select" name = "role" aria-label="Default select example">
    <option value="Admin" {{ $user->role == 'Admin' ? 'selected' : '' }}>Admin</option>
    <option value="User" {{ $user->role == 'User' ? 'selected' : '' }}>User</option>
</select>
</div>
   <button type="submit" class="btn btn-primary"><b>Save Changes</b></button>
     <a href="/read" class = "btn btn-secondary"><b>Cancel</b></a>
        </form>
</div>
