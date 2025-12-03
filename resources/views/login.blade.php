<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Snappy Pages</title>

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
      margin-bottom: 20px;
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

    .btn-login {
      background-color: #C11D1B;
      color: white;
      border-radius: 30px;
      padding: 10px;
      width: 100%;
      border: none;
      margin-top: 20px;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
    }

    .btn-login:hover {
      background-color: #A31513;
    }

    .error-message {
      color: red;
      font-size: 14px;
      margin: 5px 0 10px 5px;
      text-align: left;
    }

    .flash-message {
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
      width: 100%;
      box-sizing: border-box;
    }

    .flash-success {
      background-color: #DFF2BF;
      color: #4F8A10;
      border: 1px solid #4F8A10;
    }

    .flash-error {
      background-color: #FFD2D2;
      color: #D8000C;
      border: 1px solid #D8000C;
    }

    .signup-link {
      margin-top: 20px;
      text-align: center;
      color: #666;
    }

    .signup-link a {
      color: #C11D1B;
      text-decoration: none;
      font-weight: bold;
    }

    .signup-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <!-- Logo Snappy Pages -->
  <img src="{{ asset('images/logo.svg') }}" alt="Snappy Pages Logo" class="logo">

  <!-- Form Login -->
  <form method="POST" action="{{ route('user.login') }}">
    @csrf
    
    <!-- Flash Messages -->
    @if(session('success'))
      <div class="flash-message flash-success">
        {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="flash-message flash-error">
        {{ session('error') }}
      </div>
    @endif

    <!-- Display validation errors -->
    @if($errors->any())
      <div class="flash-message flash-error">
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <div class="mb-3">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" 
             placeholder="Enter your email" value="{{ old('email') }}" required>
      @error('email')
        <div class="error-message">{{ $message }}</div>
      @enderror
    </div>
    
    <div class="mb-3">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" 
             placeholder="Enter your password" required>
      @error('password')
        <div class="error-message">{{ $message }}</div>
      @enderror
    </div>
    
    <button type="submit" class="btn-login">Sign In</button>
  </form>

  <div class="signup-link">
    Don't have an account? <a href="{{ route('signup.form') }}">Sign Up</a>
  </div>
</body>
</html>