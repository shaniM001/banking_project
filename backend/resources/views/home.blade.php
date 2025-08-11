<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SanasaBank - Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-800">

  <!-- Navbar -->
  <header class="flex justify-between items-center p-6 shadow-md bg-white sticky top-0 z-50">
    <div class="text-2xl font-bold text-indigo-700">SanasaBank</div>
    <nav class="space-x-6 hidden md:block">
      <a href="#" class="text-gray-600 hover:text-indigo-700">Home</a>
      <a href="#services" class="text-gray-600 hover:text-indigo-700">Services</a>
      <a href="#" class="text-gray-600 hover:text-indigo-700">About</a>
      <a href="#" class="text-gray-600 hover:text-indigo-700">Contact</a>
    </nav>
    <a href="#" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition">Apply Now</a>
  </header>

  <!-- Hero Section -->
  <section class="grid grid-cols-1 md:grid-cols-2 items-center p-10 gap-10 bg-gradient-to-r from-white to-blue-50">
    <div>
      <h1 class="text-4xl font-bold mb-4 leading-tight">
        Stay In Control Of Your <span class="text-indigo-600">Finances</span>
      </h1>
      <p class="text-gray-600 mb-6">
        Secure banking. Fast transactions. Trusted service from SanasaBank.
      </p>
      <a href="#" class="bg-indigo-600 text-white px-5 py-3 rounded-md hover:bg-indigo-700 transition">Create Account</a>
    </div>
    <div>
      <img src="bank-img/bank-n3.jpg" alt="Happy customer" class="rounded-xl shadow-2xl">
    </div>
  </section>

  <!-- Why Choose Us -->
  <section class="py-16 bg-white" id="features">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="text-3xl font-bold text-center text-blue-700 mb-12">Why Choose Sanasa Bank?</h2>
      <div class="grid md:grid-cols-3 gap-8 text-center">
        <!-- Secure Banking -->
        <div class="p-6 shadow-xl rounded-xl hover:shadow-2xl transition hover:scale-105 duration-300 bg-gradient-to-br from-white to-blue-100">
          <img src="/src/bank-img/3sec.png" alt="Secure" class="mx-auto w-12 mb-4">
          <h3 class="text-2xl font-bold mb-2">Secure Banking</h3>
          <p class="text-gray-600">We use top-tier security protocols to keep your information safe.</p>
        </div>
        <!-- Instant Transfers -->
        <div class="p-6 shadow-xl rounded-xl hover:shadow-2xl transition hover:scale-105 duration-300 bg-gradient-to-br from-white to-blue-100">
          <img src="/src/bank-img/trans.png" alt="Transfer" class="mx-auto w-12 mb-4">
          <h3 class="text-2xl font-bold mb-2">Instant Transfers</h3>
          <p class="text-gray-600">Send and receive money anytime, anywhere instantly.</p>
        </div>
        <!-- 24/7 Support (Highlighted) -->
        <div class="p-8 shadow-2xl rounded-xl bg-gradient-to-tr from-blue-50 to-blue-200 text-black hover:scale-105 transition duration-300">
          <img src="/src/bank-img/service.jpg" alt="Support" class="mx-auto w-14 mb-4">
          <h3 class="text-2xl font-bold mb-2">24/7 Support</h3>
          <p>Our team is available anytime to assist you with friendly, fast and reliable support.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section -->
<section class="py-16 bg-gray-50" id="services">
  <div class="text-center mb-12">
    <h2 class="text-3xl font-bold text-indigo-700">Our Services</h2>
    <p class="text-gray-600 mt-2">Explore our wide range of digital banking services designed for your convenience.</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 px-6">
    <!-- Money Transfer -->
    <div class="bg-indigo-200  border-indigo-300 p-6 rounded-lg shadow hover:shadow-xl  transition text-center">
      <img src="https://img.icons8.com/ios-filled/50/000000/money-transfer.png" class="mx-auto mb-3"/>
      <h3 class="font-semibold mb-1">Money Transfer</h3>
      <p class="text-sm text-gray-500">Send money instantly to any local or international account.</p>
    </div>

    <!-- Withdraw -->
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-xl hover:bg-indigo-200 hover:scale-105 duration-400 transition text-center">
      <img src="https://img.icons8.com/ios-filled/50/000000/withdrawal.png" class="mx-auto mb-3"/>
      <h3 class="font-semibold mb-1">Withdraw</h3>
      <p class="text-sm text-gray-500">Easily withdraw funds from your account at any time.</p>
    </div>

    <!-- Bank Deposit -->
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-xl hover:bg-indigo-200 transition text-center hover:scale-105 duration-400">
      <img src="https://img.icons8.com/ios-filled/50/000000/bank.png" class="mx-auto mb-3"/>
      <h3 class="font-semibold mb-1">Bank Deposit</h3>
      <p class="text-sm text-gray-500">Deposit cash or cheques securely into your bank account.</p>
    </div>

    <!-- Online Payment -->
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-xl hover:bg-indigo-200 transition text-center hover:scale-105 duration-400">
      <img src="https://img.icons8.com/?size=50&id=77128&format=png&color=000000" class="mx-auto mb-3"/>
      <h3 class="font-semibold mb-1">Online Payment</h3>
      <p class="text-sm text-gray-500">Pay for goods, services and bills online with ease.</p>
    </div>

    <!-- Loan Services -->
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-xl hover:bg-indigo-200 transition text-center hover:scale-105 duration-400">
      <img src="https://img.icons8.com/?size=50&id=2806&format=png&color=000000" class="mx-auto mb-3"/>
      <h3 class="font-semibold mb-1">Loan Services</h3>
      <p class="text-sm text-gray-500">Apply for personal, home or business loans with low rates.</p>
    </div>

    <!-- Bill Payments -->
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-xl hover:bg-indigo-200 transition text-center hover:scale-105 duration-400">
      <img src="https://img.icons8.com/ios-filled/50/bill.png" class="mx-auto mb-3"/>
      <h3 class="font-semibold mb-1">Bill Payments</h3>
      <p class="text-sm text-gray-500">Settle your utility and telecom bills instantly online.</p>
    </div>

    <!-- Open Account -->
    <div class="bg-white p-6 rounded-lg shadow hover:shadow-xl hover:bg-indigo-200 transition text-center hover:scale-105 duration-400">
      <img src="https://img.icons8.com/ios-filled/50/add-user-group-man-man.png" class="mx-auto mb-3"/>
      <h3 class="font-semibold mb-1">Open Account</h3>
      <p class="text-sm text-gray-500">Open savings or current accounts within minutes.</p>
    </div>

</section>


  <!-- Footer -->
  <footer class="bg-gray-800 text-white p-6 text-center">
    © 2025 SanasaBank. All rights reserved.
  </footer>

</body>
</html>
