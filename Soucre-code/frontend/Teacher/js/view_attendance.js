attendanceChoice = document.getElementById('attendance-options');
dailyAttendance = document.getElementById('daily-attendance');
totalAttendance = document.getElementById('total-attendance');
attendanceTableHeader = document.getElementById('attendance-choice');

// Add an event listener for the 'change' event
attendanceChoice.addEventListener('change', () => {
   if (attendanceChoice.value === 'Daily'){

       // Get all elements with the class 'taken'
       const takenDays = document.querySelectorAll('.taken');

       // Check if any elements were found
       if (takenDays.length > 0) {
           // Get the last element in the list
           const lastTakenDay = takenDays[takenDays.length - 1];

           // Add the 'selected' class to the last element
           lastTakenDay.classList.add('selected');
       }

       dailyAttendance.style.display = 'table';
       totalAttendance.style.display = 'none';
       attendanceDate = document.querySelector('.selected');
       day = attendanceDate.textContent;
       attendanceTableHeader.textContent = `Attendance for ${day}`
   }
   else{
       selectedDate = document.querySelector('.selected');
       if (selectedDate != null) selectedDate.classList.remove('selected');
       dailyAttendance.style.display = 'none';
       totalAttendance.style.display = 'table';
       attendanceTableHeader.textContent = "Total Net Attendance"
   }
});
