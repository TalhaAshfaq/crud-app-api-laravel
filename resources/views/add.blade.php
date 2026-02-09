
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> 
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand btn btn-primary" href="{{ route('tasks') }}">Go back</a>
    <div class="d-flex ms-auto align-items-center">
    <a class="nav-link text-white active" aria-current="page" href="{{ route('dashboard') }}">Dashboard</a>

    <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
        @csrf
        <a class="nav-link text-white" href="{{ route('logout') }}" 
           onclick="event.preventDefault(); this.closest('form').submit();">
            Logout
        </a>
    </form>
</div>
  </div>
</nav>

<div class="card p-5" >
<form action="{{ route('store') }}" method="post">
    @csrf
    <h1 class="text-center m-5">Welcome To JSYS Tech Please fill this form</h1>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Name</label>
    <input type="text" name="name" value="{{ old('name') }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    @error('name')
    <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
    @enderror
    </div>

    <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Phone Number</label>
    <input type="text" name="number" value="{{ old('number') }}" class="form-control" id="exampleInputEmail1" aria-de>
    @error('number')
    <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
    @enderror
    </div>

   <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email</label>
    <input type="text" name="email" value="{{ old('email') }}" class="form-control" id="exampleInputEmail1" aria-de>
    @error('email')
    <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
    @enderror
    </div>

  <button type="submit" class="btn btn-primary">Submit</button>


 </form>
  </div> 
 
