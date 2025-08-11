<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="/src/output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />"

</head>

    <body class="bg-gray-800 flex items-center justify-center min-h-screen">
      <!--
        <form action="#" method="POST" class="bg-white shadow-lg rounded-xl p-3 w-full  max-w-md space-y-2">
          <h2 class="text-2xl font-bold text-center text-gray-800">Login to Your Account</h2>
      
          <div>
            <label class="block text-sm font-medium text-gray-700">Email Address</label>
            <input type="email" name="email" required class="mt-1 block w-full px-4 py-1 border rounded-lg focus:ring-2 focus:ring-blue-400" />
          </div>
       
          <div>
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password" required class="mt-1 block w-full px-4 py-1 border rounded-lg focus:ring-2 focus:ring-blue-400" />
          </div>
      
          <button type="submit" class="w-full bg-blue-600 text-white py-1 rounded-lg hover:bg-blue-700">
            Login
          </button>

          <p class="text-center text-sm mt-4">Don't have an account?
            <a href="register.html" class="text-blue-600 font-medium underline">Sign up</a>
          </p>

        </form>
        -->

        <form action="#" method="POST" class="bg-white shadow-lg rounded-xl p-3 w-full  max-w-md space-y-2">
          <h2 class="text-2xl font-bold text-center text-gray-800">Login to Your Account</h2>

          <!-- Email Field -->
          <div class="relative transition-all duration-300 transform focus-within:scale-102 focus-within:shadow-md">
            <input 
              type="email" 
              name="email" 
              required 
              autofocus
              class="block w-full px-4 py-1 pl-7 border rounded-lg focus:ring-1 focus:ring-blue-800 focus:outline-none" 
              placeholder="Username/Email Address" 
            />
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
              <i class="fa-solid fa-user"></i>
            </div>
          </div>
      
          <!-- Password Field -->
          <div class="relative transition-all duration-300 transform focus-within:scale-[1.02] focus-within:shadow-md">
            <input 
              type="password" 
              id="password" 
              name="password" 
              required 
              class="block w-full px-4 py-1 pl-7 pr-10 border rounded-lg focus:ring-1 focus:ring-blue-800 focus:outline-none" 
              placeholder="Password" 
            />
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
              <i class="fa-solid fa-lock"></i>
            </div>
            <button 
              type="button" 
              onclick="togglePassword()" 
              class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
            >
              <i id="eyeIcon" class="fas fa-eye"></i>
            </button>
          </div>
      
          <!-- Login Button -->
          <button 
            type="submit" 
            class="w-full bg-blue-600 text-white py-1 rounded-lg hover:bg-blue-700 transition-all duration-300 transform hover:scale-[1.02] focus:shadow-md">
            Login
          </button>
      
          <!-- Signup -->
          <p class="text-center text-sm">Don't have an account?
            <a href="register.html" class="text-blue-600 font-medium underline">Sign up</a>
          </p>
        </form>
      
        <script>
          function togglePassword() {
            const passwordInput = document.getElementById("password");
            const eyeIcon = document.getElementById("eyeIcon");
        
            if (passwordInput.type === "password") {
              passwordInput.type = "text"; // Password visible
              eyeIcon.classList.remove("fa-eye");
              eyeIcon.classList.add("fa-eye-slash"); // Icon change
            } else {
              passwordInput.type = "password"; // Hide password
              eyeIcon.classList.remove("fa-eye-slash");
              eyeIcon.classList.add("fa-eye"); // Icon reset
            }
          }
        </script>
        
</body>
</html>