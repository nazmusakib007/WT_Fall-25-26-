<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Labtask1</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    body{
    margin: 0 auto;
    height: 100vh;
    background-color: white;
}

form{
    background-color: azure;
    margin: 10px auto;
    width: 350px;
    padding: 20px;
}

#register{
    background-color: red;
    color: white;
}

#heading1{
    color: Green;
}

#addi{
    color: purple;
}
</style>
<body>
    
    <center><h1 id="heading1">Clinic Patient Registration</h1></center>
    <form action="#">
        <h3 class="attri">Full Name:</h3>
        <input type="text">
        <br>

        <h3 class="attri">Age:</h3>
        <input type="text">

        <h3 class="attri">Email:</h3>
        <input type="email">

        <h3 class="attri">Insurance Provider:</h3>
        
        <select name="Insurance" id="Providers">
            <option value="Metlife"> MTB Bangladesh</option>
            <option value="GreenDel">Asian Insurance PLC</option>
            <option value="AIUB">Getlife Insurance LTD</option>
            <option value="NSU">Pubali Insurance Bangladesh</option>
        </select>
        
        <h3 class="attri">Insurance Policy Number:</h3>
        <input type="text">

        <center><h1 id="addi">Additional Information</h1></center>

        <h3>User Name:</h3>
        <input type="text">

        <h3>Password:</h3>
        <input type="password">

        <h3>Confirm Password:</h3>
        <input type="password">

        <center><h3 id="register">Register</h3></center>
    </form>
</body>
</html>