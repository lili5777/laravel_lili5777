<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <div class="container vh-100">
        <div class="row justify-content-center h-100">
            <div class="col-md-6 col-lg-4 my-auto">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-circle fs-1 text-secondary"></i>
                            <h2 class="h5 mb-2 fw-normal mt-2">Login</h2>
                        </div>

                        <form method="POST" action="{{route('proseslogin')}}">
                            @csrf
                            <div class="mb-3">
                                <label for="username" class="form-label small fw-semibold">Username</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light"><i
                                            class="bi bi-person text-secondary"></i></span>
                                    <input type="text" class="form-control form-control-sm" id="username"
                                        name="username" placeholder="Username">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light"><i
                                            class="bi bi-lock text-secondary"></i></span>
                                    <input type="password" class="form-control form-control-sm" id="password"
                                        name="password" placeholder="Password">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-sm btn-secondary w-100 py-2">Login</button>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-3 small text-muted">
                    &copy; 2023 Your Company
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>