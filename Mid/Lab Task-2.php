<!DOCTYPE html>
<html>
<head>
  <title>Student Registration</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 30px;
      background-color: #f0f8ff;
    }
 
    h2 {
      text-align: center;
      color: #003366;
    }
 
    form {
      background-color: #c4ebf0ff;
      padding: 20px;
      border-radius: 10px;
      width: 300px;
      margin: 0 auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
 
    input, select, button {
      width: 100%;
      padding: 8px;
      margin-top: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
 
    button {
      background-color: #003366;
      color: white;
      cursor: pointer;
    }
 
    button:hover {
      background-color: #aa000eff;
    }
 
    #output {
      margin-top: 20px;
      text-align: center;
      font-size: 16px;
      color: #e90a15ff;
    }
 
    #error {
      margin-top: 10px;
      color: red;
      text-align: center;
    }
  </style>
</head>
<body>
 
<section id="registration">
<center>
  <h1>Student Registration</h1>
</center>
 <section id="registration">
  <form id="registration-form">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <label for="confirmPassword">Confirm Password:</label>
                <input type="password" id="confirmPassword" name="confirm-password" required>

                <button type="submit">Register</button>
            </form>
            <div id="registration-message"></div>
         </section>
 
<section id="course-selection">
            <h2>Course Selection</h2>
            <input type="text" id="course-name" placeholder="Enter course name">
            <button id="add-course">Add Course</button>

            <ul id="course-list"></ul>
        </section>
        
  <script>
   document.getElementById('registration-form').addEventListener'submit', function (event) 
            event.preventDefault(); 

            var  fullName = document.getElementById('full-name').value;
            var email = document.getElementById('email').value;
            var password = document.getElementById('password').value;
            var confirmPassword = document.getElementById('confirm-password').value;
            var errorDiv = document.getElementById('registration-message');

 
       errorDiv.innerHTML = "";
      outputDiv.innerHTML = "";
     
      if (!fullName || !email || !password || !confirmPassword) {
                errorDiv.innerHTML = "Please fill in all fields.";
        return false;
            }

            if (!email.includes('@')) {
                errorDiv.innerHTML = " Email should contain @";
        return false;
            }

           if (password != confirmPassword) {
        errorDiv.innerHTML = " Password and Confirm Password Do not match.";
        return false;
      }

       const courseInput = document.getElementById('course-name');
        const addCourseButton = document.getElementById('add-course');
        const courseList = document.getElementById('course-list');

        addCourseButton.addEventListener'click', function () 
            const courseName = courseInput.value.trim();

            if (courseName === '') {
                alert('Please enter a course name.');
                return;
            }

          
 outputDiv.innerHTML = 
        <strong>Registration Complete!</strong><br><br>
        Full Name: ${name}<br>
        Email: ${email}<br>
    ;
 
      
  </script>
 
</body>
</html>

