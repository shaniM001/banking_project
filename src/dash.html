<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SanasaBank Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-blue-900 font-sans text-gray-800">

  <!-- Mobile Header -->
  <header class="bg-blue-800 text-white p-4 flex justify-between items-center lg:hidden">
    <h1 class="text-xl font-bold">SanasaBank</h1>
    <button id="menu-btn" class="text-white focus:outline-none">
      <!-- Hamburger Icon -->
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>
  </header>

  <div class="flex flex-col lg:flex-row min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="w-full lg:w-64 bg-blue-800 text-white flex-col p-6 hidden lg:flex"> 
    

      <h1 class="text-xl font-bold mb-8 hidden lg:block">SanasaBank</h1>
      <nav class="flex flex-col gap-4 text-sm">
        <a href="#" class="hover:text-blue-300">🏠 Dashboard</a>
        <a href="#" class="hover:text-blue-300">💼 My Accounts</a>
        <a href="#" class="hover:text-blue-300">💸 Fund Transfer</a>
        <a href="#" class="hover:text-blue-300">📋 Transactions</a>
        <a href="#" class="hover:text-blue-300">💳 Cards & Loans</a>
        <a href="#" class="hover:text-blue-300">⚙️ Settings</a>
        <a href="#" class="hover:text-blue-300 mt-4">🚪 Logout</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 bg-white p-4 sm:p-6 lg:p-8 overflow-y-auto">
      <h2 class="text-xl sm:text-2xl font-bold mb-6">Welcome, John!</h2>

      <!-- Account Summary -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8">
        <div class="bg-blue-100 p-4 rounded-xl shadow">
          <p class="text-sm text-gray-600">Main Account</p>
          <p class="text-2xl font-bold text-blue-700">Rs. 152,300.00</p>
          <p class="text-xs text-gray-500 mt-1">Account No: 1234567890</p>
        </div>
        <div class="bg-green-100 p-4 rounded-xl shadow">
          <p class="text-sm text-gray-600">Savings Account</p>
          <p class="text-2xl font-bold text-green-700">Rs. 42,500.00</p>
          <p class="text-xs text-gray-500 mt-1">Account No: 9876543210</p>
        </div>
        <div class="bg-yellow-100 p-4 rounded-xl shadow">
          <p class="text-sm text-gray-600">Credit Usage</p>
          <p class="text-2xl font-bold text-yellow-700">45%</p>
          <p class="text-xs text-gray-500 mt-1">Limit: Rs. 100,000</p>
        </div>
      </div>

      <!-- Charts & Transactions -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        <!-- Bar Chart -->
        <div class="col-span-1 lg:col-span-2 bg-gray-100 p-4 rounded-xl shadow">
          <h3 class="font-semibold mb-2">Monthly Spending</h3>
          <canvas id="spendingChart"></canvas>
        </div>

        <!-- Pie Chart -->
        <div class="bg-gray-100 p-4 rounded-xl shadow">
          <h3 class="font-semibold mb-2">Expense Breakdown</h3>
          <canvas id="expenseChart"></canvas>
        </div>
      </div>

      <!-- Recent Transactions -->
      <div class="bg-gray-100 p-4 sm:p-6 rounded-xl shadow mt-8 overflow-x-auto">
        <h3 class="font-semibold mb-4">Recent Transactions</h3>
        <table class="w-full text-sm min-w-[600px]">
          <thead>
            <tr class="text-left text-gray-600 border-b">
              <th class="pb-2">Date</th>
              <th class="pb-2">Description</th>
              <th class="pb-2">Amount</th>
              <th class="pb-2">Type</th>
            </tr>
          </thead>
          <tbody>
            <tr class="border-b">
              <td class="py-2">2025-06-01</td>
              <td>Fund Transfer to Nimal</td>
              <td class="text-red-600">-Rs. 5,000</td>
              <td>Debit</td>
            </tr>
            <tr class="border-b">
              <td class="py-2">2025-05-29</td>
              <td>Salary Deposit</td>
              <td class="text-green-600">+Rs. 45,000</td>
              <td>Credit</td>
            </tr>
            <tr class="border-b">
              <td class="py-2">2025-05-27</td>
              <td>Utility Bill - CEB</td>
              <td class="text-red-600">-Rs. 3,200</td>
              <td>Debit</td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>

  <!-- Charts Script -->
  <script>
    // Chart JS - Spending Chart
    new Chart(document.getElementById("spendingChart"), {
      type: "bar",
      data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May"],
        datasets: [{
          label: "Rs.",
          data: [22000, 18000, 25000, 20000, 27000],
          backgroundColor: "#3b82f6"
        }]
      }
    });

    // Chart JS - Pie Chart
    new Chart(document.getElementById("expenseChart"), {
      type: "pie",
      data: {
        labels: ["Bills", "Groceries", "Transfers", "Entertainment"],
        datasets: [{
          data: [30, 25, 30, 15],
          backgroundColor: ["#f59e0b", "#10b981", "#6366f1", "#ef4444"]
        }]
      }
    });

    // Sidebar Toggle Logic
    const menuBtn = document.getElementById('menu-btn');
    const sidebar = document.getElementById('sidebar');
    menuBtn.addEventListener('click', () => {
      sidebar.classList.toggle('hidden');
    });
  </script>
</body>
</html>

</body>
</html>