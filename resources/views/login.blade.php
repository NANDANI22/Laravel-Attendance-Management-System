<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

   <body>
    <div class="container min-vh-100 d-flex justify-content-center align-items-start pt-4 mt-4">
        <div class="w-50">
            <h1 class="text-center mb-4">
                <b class="text-primary">Login Page</b>
            </h1>

            <form action ="/login" method = "POST">
                @csrf
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">
                        <b>Email Address</b>
                    </label>
                    <input type="email" name = "email" class="form-control" id="exampleInputEmail1" placeholder="Enter your email" required>
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">
                        <b>Password</b>
                    </label>
                    <input type="password" name = "password" class="form-control" id="exampleInputPassword1" placeholder="Enter your password">
                </div>

        
    <div class = "mb-4">
        <label class="form-label"><b> Select Role</b></label>
        <select class="form-select" name = "role" aria-label="Default select example">
        <option value="Admin">Admin</option>
        <option value="User">User</option>
        </select>
    </div>
                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>
                
            </form>
              <!-- Validation errors show -->
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible position-fixed top-0 start-50 translate-middle-x mt-2" role="alert" >
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
  @if(session('error'))
    <div class=" text-center alert alert-danger alert-dismissible position-fixed top-0 start-50 translate-middle-x mt-2" role="alert">
        {{ session('error') }}
 <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

    </div>
@endif
      @if(session('loginSuccess'))
        <div class = "alert alert-success alert-dismissible position-fixed top-0 start-50 translate-middle-x mt-2" role="alert">
      {{session('loginSuccess')}}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

        </div>
        @endif
       </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>