<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #f7f7f7, #f7f7f7);
            background-size: 100% 300px;
            background-position: 0% 100%;
            -webkit-transition: background-position 2s linear;
            transition: background-position 2s linear;
        }
        .glassmorphic {
            background: linear-gradient(90deg, #ffffff44, #ffffff44);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #ffffff44, #ffffff44);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            z-index: -1;
        }
        .gradient {
            background: linear-gradient(to bottom, #ffffff, #ffffff);
            background-size: 100% 300px;
            background-position: 0% 100%;
            -webkit-transition: background-position 2s linear;
            transition: background-position 2s linear;
        }
    </style>
</head>
<body class="bg-gray-100 h-screen">
    <div class="flex justify-center items-center h-screen">
        <div class="glassmorphic bg-emerald-600 text-white rounded-lg p-10 shadow-lg">
            <h2 class="text-3xl font-bold mb-4">Login</h2>
            <form id="login-form">
                <div class="mb-4">
                    <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" id="username" name="username" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+">
                    <div id="username-error" class="text-red-500 mt-2"></div>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-300 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500" placeholder="Password">
                    <div id="password-error" class="text-red-500 mt-2"></div>
                </div>
                <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Login</button>
            </form>
            <p class="text-gray-600 mt-4">Don't have an account? <a href="register.php" class="text-teal-500 hover:text-teal-700">Register</a></p>
        </div>
    </div>

    <script>
        const loginForm = document.getElementById('login-form');
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const response = await fetch('../backend/auth.php?action=login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, password })
            });
            const data = await response.json();
            if (data.success) {
                window.location.href = 'dashboard.php';
            } else {
                const errors = data.errors;
                if (errors.username) {
                    document.getElementById('username-error').innerText = errors.username;
                } else {
                    document.getElementById('username-error').innerText = '';
                }
                if (errors.password) {
                    document.getElementById('password-error').innerText = errors.password;
                } else {
                    document.getElementById('password-error').innerText = '';
                }
            }
        });
    </script>
</body>
</html>


This code uses Tailwind CSS to create a premium-looking login page with a glassmorphic layout and gradients. It includes a form for username and password input, with standard HTML input pattern validators to support Arabic and Latin characters. The form is submitted using AJAX with the Fetch API to the `../backend/auth.php?action=login` endpoint. The response is handled dynamically, displaying error messages if the login fails. The code also includes a link to the `register.php` page for users who don't have an account.