<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - Snappy Pages</title>
  <!-- MDBootstrap -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.0.0/mdb.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.0.0/mdb.min.js"></script>

  <style>
    body {
      background-color: white;
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }

    .logo {
      width: 300px;
      margin-bottom: 0px;
    }

    form {
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    label {
      color: #C11D1B;
      display: block;
      text-align: left;
      margin: 10px 0 5px 5px;
      font-size: 14px;
    }

    .form-control {
      border-radius: 30px;
      border: 1.5px solid #C11D1B;
      padding: 12px 20px;
      background-color: transparent;
      color: #C11D1B;
      width: 100%;
    }

    .form-control:focus {
      outline: none;
      border-color: #A31513;
    }

    .btn-signup {
      background-color: #C11D1B;
      color: white;
      border-radius: 30px;
      padding: 10px;
      width: 100%;
      border: none;
      margin-top: 20px;
      cursor: pointer;
    }

    .btn-signup:hover {
      background-color: #A31513;
    }

    .error {
      color: red;
      font-size: 12px;
      text-align: left;
      margin-left: 5px;
    }

    .alert {
      width: 100%;
      max-width: 400px;
      padding: 10px 15px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .alert-danger {
      background-color: #FFD2D2;
      color: #D8000C;
    }

    .alert-success {
      background-color: #DFF2BF;
      color: #4F8A10;
    }
  </style>
</head>

<body>

  <!-- ✅ Global Validation Messages di atas Logo -->
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul style="margin:0; padding-left:18px;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if(session('ok'))
    <div class="alert alert-success">
      {{ session('ok') }}
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger">
      {{ session('error') }}
    </div>
  @endif

  <!-- Logo -->
  <img src="{{ asset('images/logo.svg') }}" alt="Snappy Pages Logo" class="logo">

  <!-- Form Sign Up -->
  <form method="POST" action="{{ route('user.register') }}">
    @csrf

    <div class="mb-3">
      <label for="first_name">First Name</label>
      <input type="text" id="first_name" name="first_name" class="form-control" placeholder="Enter your first name"
        value="{{ old('first_name') }}">
      @error('first_name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label for="last_name">Last Name</label>
      <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Enter your last name"
        value="{{ old('last_name') }}">
      @error('last_name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label for="email">Email</label>
      <input type="text" id="email" name="email" class="form-control" placeholder="Enter your email"
        value="{{ old('email') }}">
      @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password">
      @error('password') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label for="password_confirmation">Confirm Password</label>
      <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
        placeholder="Confirm your password">
      @error('password_confirmation') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn-signup">Sign Up</button>
    <p style="margin-top: 10px;">Already have an account? <a href="{{ route('login') }}">Login</a>

  </form>
</body>

</html>