<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 500px;
        }

        .success-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .success-icon {
            color: #28a745;
            font-size: 3rem;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card success-card">
            <div class="card-body text-center p-5">
                <!-- Success Icon -->
                <div class="success-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor"
                        class="bi bi-check-circle" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                        <path
                            d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z" />
                    </svg>
                </div>

                <!-- Success Message -->
                <h3 class="card-title mb-3">Payment Successful!</h3>
                <p class="card-text text-muted mb-4">
                    Your payment has been processed successfully. You can now access your games library.
                </p>

                <!-- Simple Redirect Form -->
                <form method="GET" action="/library/games" class="mt-4">
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            Go to Games Library
                        </button>
                    </div>
                </form>

                <!-- Optional: Direct link alternative -->
                <div class="mt-3">
                    <a href="/library/games" class="text-decoration-none">
                        Or click here if you're not redirected automatically
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Optional: Auto-redirect after 5 seconds
        setTimeout(function() {
            window.location.href = "/library/games";
        }, 5000);
    </script>
</body>

</html>
