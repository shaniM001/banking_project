<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register - SanasaBank</title>
  <link href="../src/output.css" rel="stylesheet" />
</head>

<body class="bg-blue-50 flex items-center justify-center min-h-screen">
  <form action="#" method="POST" class="bg-gradient-to-r from-blue-50 via-blue-100 to-blue-200 shadow-lg rounded-xl p-2 w-full  max-w-md space-y-1">
    <h2 class="text-2xl font-bold text-center text-gray-800">Create an Account</h2>

    <div class="flex justify-between ">
      <!--...........name...........-->
      <div>
        <label for="fname" class="block text-sm font-medium text-gray-700">First Name</label>
        <input type="text" id="fname" name="fname" required class="bg-white mt-0 w-full p-0 border border-gray-300 rounded-md  transition-all duration-500 transform focus-within:scale-105 focus-within:shadow-md" /> 
      </div>
    <div >
        <label for="lname" class="block text-sm font-medium text-gray-700 ">Last Name</label>
        <input type="text" id="lname" name="lname" required class="bg-white mt-0 w-full p-0 border border-gray-300 rounded-md transition-all duration-500 transform focus-within:scale-105 focus-within:shadow-md">
      </div>
    </div>
      <!--..........address...........-->
      <div>
        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
        <input type="text" id="address" name="address" required class="bg-white mt-0 p-0 w-full border border-gray-300 rounded-md transition-all duration-500 transform focus-within:scale-105 focus-within:shadow-md">
      </div>
      <!--............email...........-->
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 ">Email</label>
        <input type="email" id="email" name="email" required class="bg-white mt-0 w-full p-0 border border-gray-300 rounded-md transition-all duration-500 transform focus-within:scale-105 focus-within:shadow-md" />
      </div>
      <!--..............NIC............-->
      <div class="flex justify-between">
      <div>
        <label for="nic" class="block text-sm font-medium text-gray-700">NIC/Passport Num</label>
        <input type="text" id="nic" name="nic" required class="bg-white mt-0 w-full p-0 border border-gray-300 rounded-md transition-all duration-500 transform focus-within:scale-105 focus-within:shadow-md">
      </div>
      <!--....................gender..................-->
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-0">Gender</label>
      <div class="flex items-center space-x-1">
        <label class="inline-flex items-center ">
          <input type="radio" name="gender" value="male" class="form-radio " required>
          <span class="ml-0 text-gray-700">Male</span>
        </label>
        <label class="inline-flex items-center ">
          <input type="radio" name="gender" value="female" class="form-radio" required>
          <span class="ml-0 text-gray-700">Female</span>
        </label>
      </div>
      </div>
    </div>
    
        <!-- Date of Birth Dropdowns -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
        <div class="flex gap-2 mt-0">
          <!-- Year -->
          <select id="dob-year" name="dob_year" required class="w-1/6 h-2  border border-gray-300 rounded-md">
            <option value="">Year</option>
          </select>

          <!-- Month -->
          <select id="dob-month" name="dob_month" required class="w-1/4 h-2 border border-gray-300 rounded-md">
            <option value="">Month</option>
          </select>

          <!-- Day -->
          <select id="dob-day" name="dob_day" required class="w-1/6 h-2 border border-gray-300 rounded-md">
            <option value="">Day</option>
          </select>
        </div>
      </div>
      </div>
      <!--...........contact_no.............-->
      <div>
        <label for="contact" class="block text-sm font-medium text-gray-700">Contact No</label>
        <input type="text" id="contact" name="contact" required class="bg-white mt-0 w-1/2 p-0 border border-gray-300 rounded-md transition-all duration-500 transform focus-within:scale-105 focus-within:shadow-md">
      </div>

      <!-- Has Account Option -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-0">Do you already have an account?</label>
        <div class="flex items-center space-x-1">
          <label class="inline-flex items-center">
            <input type="radio" name="has_account" value="yes" class="form-radio" required>
            <span class="ml-1">Yes</span>
          </label>
          <label class="inline-flex items-center">
            <input type="radio" name="has_account" value="no" class="form-radio" required>
            <span class="ml-1">No</span>
          </label>
        </div>
      </div>

      <!-- Existing Account Number (Hidden Initially) -->
        <div id="existing-account-fields" class="hidden">
          <label for="existing_acc_no" class="block text-sm font-medium text-gray-700 mt-1">Enter Your Account Number</label>
          <input type="text" name="existing_acc_no" id="existing_acc_no"
                class="bg-white mt-0 w-full border border-gray-300 rounded-md p-0 transition-all duration-500 transform focus-within:scale-105 focus-within:shadow-md"
                placeholder="e.g., SAN0012345678">
        </div>
      </div>

      <!--............password...........--> 
      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" id="password" name="password" required class="bg-white mt-0 w-full p-0 border border-gray-300 rounded-md transition-all duration-500 transform focus-within:scale-105 focus-within:shadow-md" />
      </div>
      <!--...........confirm_password..................-->  
      <div>
        <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required class="bg-white mt-0 w-full p-0 border border-gray-300 rounded-md transition-all duration-500 transform focus-within:scale-105 focus-within:shadow-md" />
      </div>

      <!--................register....................-->
      <div >
      <button type="submit" class="w-full bg-blue-600 text-white py-0.5 px-1 rounded-md hover:bg-blue-700 transition">Register</button>
    </div>

    <p class="mt-2 text-sm text-center">
      Already have an account?
      <a href="login.html" class="text-blue-600 hover:underline">Login here</a>
     </p>
  
</form>

    <!-- JavaScript to b'day -->
    <script>
      const yearSelect = document.getElementById("dob-year");
      const monthSelect = document.getElementById("dob-month");
      const daySelect = document.getElementById("dob-day");

      // Populate years
      const currentYear = new Date().getFullYear();
      for (let y = currentYear; y >= 1900; y--) {
        yearSelect.innerHTML += `<option value="${y}">${y}</option>`;
      }

      // Populate months
      const months = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
      ];
      months.forEach((month, index) => {
        monthSelect.innerHTML += `<option value="${index + 1}">${month}</option>`;
      });

      // Populate days based on selected year + month
      function updateDays() {
        const year = parseInt(yearSelect.value);
        const month = parseInt(monthSelect.value);
        if (!year || !month) return;

        const daysInMonth = new Date(year, month, 0).getDate();
        daySelect.innerHTML = `<option value="">Day</option>`;
        for (let d = 1; d <= daysInMonth; d++) {
          daySelect.innerHTML += `<option value="${d}">${d}</option>`;
        }
      }

      yearSelect.addEventListener("change", updateDays);
      monthSelect.addEventListener("change", updateDays);
    </script>

      <!-- ..................has account............ -->
      <script>
        const yesRadio = document.querySelector('input[name="has_account"][value="yes"]');
        const noRadio = document.querySelector('input[name="has_account"][value="no"]');
        const existingFields = document.getElementById('existing-account-fields');

        yesRadio.addEventListener('change', () => {
          existingFields.classList.remove('hidden');
        });

        noRadio.addEventListener('change', () => {
          existingFields.classList.add('hidden');
        });
      </script>


</body>
</html>
