<div class=" py-4">
        <div class="w-75 mx-auto bg-white shadow-sm rounded pt-0 p-4 ">
            
          <div id="createMessage" style=" height: 10px; margin-bottom: 20px; position:relative;"></div>
          <h2 class="text-center text-primary mb-4 mt-1">
                <b>Create User</b>
            </h2>
            <form action ="/create" method = "POST"  id="createForm" >
                @csrf
                <div class = "mb-4 py-2">
                    <label for="exampleInputEmail1" class="form-label">
                    <b>Name</b>
                    </label>
                    <input type="text" name = "name" class="form-control" id="exampleInputEmail1">
                </div>
                <div class="mb-4">
                    <label for="exampleInputEmail1" class="form-label">
                       <b>Email Address</b>
                    </label>
                    <input type="email" name = "email" class="form-control" id="exampleInputEmail1">
                </div>
                <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">
                       <b>Password</b>
                    </label>
                    <input type="password" name = "password" class="form-control" id="exampleInputPassword1">
                </div>
    <div class = "mb-4">
        <label class="form-label"><b>Role</b></label>
        <select class="form-select" name = "role" aria-label="Default select example">
        <option value="Admin" {{ $user->role == 'Admin' ? 'selected' : '' }}>Admin</option>
        <option value="User" {{ $user->role == 'User' ? 'selected' : '' }}>User</option>
        </select>
    </div>
    <div class="d-flex gap-3 mt-4">
        <button type="submit" class="btn btn-primary">
     <b>Create User</b>
        </button>
     <a href="/read" class = "btn btn-secondary"><b>Cancel</b></a>
     </div>
    </form>
    </div>
</div>