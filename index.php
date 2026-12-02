<?php
if (isset($_POST['submit'])) {
 $name = htmlspecialchars($_POST['name']);
 $email = htmlspecialchars($_POST['email']);
 $phone = htmlspecialchars($_POST['phone']);
 $gender = htmlspecialchars($_POST['gender']);
 $course = htmlspecialchars($_POST['course']);
 $address = htmlspecialchars($_POST['address']);
}
?>
<!DOCTYPE html>
<html>
<head>
 <title>Online Registration Form</title>
 <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
 <style>
 * {
 box-sizing: border-box;
 }
 body { margin: 0;
 font-family: Arial, sans-serif;
 background: linear-gradient(135deg, #ffe0eb, #f8b8d0);
 color: #333;
 }
 header {
 background: linear-gradient(135deg, #c13b70, #ed79a5);
 color: white;
 text-align: center;
 padding: 25px;
 }
 header h1 {
 margin: 0;
 }
 .container {
 max-width: 650px;
 background: white;
 margin: 35px auto;
 padding: 30px;
 border-radius: 15px;
 box-shadow: 0 5px 20px #d99bb5;
 } h2 {
 text-align: center;
 color: #c13b70;
 margin-bottom: 25px;
 }
 label {
 display: block;
 margin-top: 15px;
 font-weight: bold;
 color: #71304c;
 }
 input, select, textarea {
 width: 100%;
 padding: 12px;
 margin-top: 7px;
 border: 1px solid #e5a6bf;
 border-radius: 6px;
 font-size: 15px;
 }
 input:focus, select:focus, textarea:focus {
 outline: none; border: 2px solid #d94f83;
 }
 textarea {
 resize: vertical;
 height: 90px;
 }
 button {
 width: 100%;
 padding: 13px;
 margin-top: 22px;
 background-color: #d94f83;
 color: white;
 border: none;
 border-radius: 6px;
 font-size: 16px;
 cursor: pointer;
 }
 button:hover {
 background-color: #8e3155;
 }
 .result { max-width: 650px;
 background: white;
 margin: 25px auto;
 padding: 25px;
 border-radius: 12px;
 border-left: 5px solid #35a56b;
 box-shadow: 0 4px 15px #d99bb5;
 }
 .result h2 {
 color: #278653;
 }
 .result p {
 padding: 8px;
 background: #fff0f5;
 border-radius: 5px;
 }
 footer {
 background-color: #8e3155;
 color: white;
 text-align: center;
 padding: 15px;
 margin-top: 35px; }
 @media(max-width: 600px) {
 .container, .result {
 margin: 20px;
 padding: 20px;
 }
 }
 </style>
</head>
<body>
<header>
 <h1>Student Registration Portal</h1>
 <p>Fill in the details to register</p>
</header>
<div class="container">
 <h2>Registration Form</h2>
 <form method="POST" id="registrationForm">
 <label>Full Name</label> <input type="text" name="name" id="name" required>
 <label>Email Address</label>
 <input type="email" name="email" id="email" required>
 <label>Phone Number</label>
 <input type="tel" name="phone" id="phone" pattern="[0-9]{10}" 
maxlength="10" required>
 <label>Gender</label>
 <select name="gender" required>
 <option value="">Select Gender</option>
 <option value="Male">Male</option>
 <option value="Female">Female</option>
 <option value="Other">Other</option>
 </select>
 <label>Select Course</label>
 <select name="course" required>
 <option value="">Select Course</option>
 <option value="Computer Science">Computer Science</option>
 <option value="Information Science">Information Science</option>
 <option value="Electronics">Electronics</option>
 <option value="Mechanical">Mechanical</option>
 <option value="Civil">Civil</option> </select>
 <label>Address</label>
 <textarea name="address" required></textarea>
 <button type="submit" name="submit">Submit Registration</button>
 </form>
</div>
<?php if (isset($_POST['submit'])) { ?>
<div class="result">
 <h2>Registration Successful!</h2>
 <p><strong>Name:</strong> <?php echo $name; ?></p>
 <p><strong>Email:</strong> <?php echo $email; ?></p>
 <p><strong>Phone:</strong> <?php echo $phone; ?></p>
 <p><strong>Gender:</strong> <?php echo $gender; ?></p> <p><strong>Course:</strong> <?php echo $course; ?></p>
 <p><strong>Address:</strong> <?php echo nl2br($address); ?></p>
</div>
<?php } ?>
<footer>
 <p>© 2026 Student Registration Portal</p>
</footer>
<script>
 $(document).ready(function() {
 $("#registrationForm").submit(function(event) {
 var name = $("#name").val().trim();
 var email = $("#email").val().trim();
 var phone = $("#phone").val().trim();
 if (name === "" || email === "" || phone === "") {
 alert("Please fill all required fields.");
 event.preventDefault();
 } else if (!/^[0-9]{10}$/.test(phone)) {
 alert("Please enter a valid 10-digit phone number.");
 event.preventDefault();
 }
 });
 });
</script>
</body>
</html>