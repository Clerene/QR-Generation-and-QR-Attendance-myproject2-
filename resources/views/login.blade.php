<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <form action= "{{ route('user.login') }}" method="POST" class="p-4 bg-white rounded shadow-sm" style="width: 300px;">
        @csrf
        <h4 class="mb-3 text-center">Login</h4>

        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>

        @if(session('error'))
            <div class="text-danger mt-2 text-center">{{ session('error') }}</div>
        @endif
    </form>
</body>
</html>
