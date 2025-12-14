<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registration form</title>
<style>
        .error { color: red; font-size: 14px; }
    </style>
</head>
<body>
    <?php
    $name= $email= $password= $confirm ="";
    $error = [];

    if ($_SERVER["REQUEST_METHOD"]=="POST") {
        $name=trim($_POST['name']);
        $email=trim($_POST['email']);
        $password=$_POST['password'];
        $confirm=$_POST['confirm'];
    


//name validation
    if(empty($name)){
        $error['name']="Name is required";
    }
    elseif (!preg_match('/^[A-Za-z ]+$/', $name)) {
        $error['name']="Name must only contain letters";
    }

//email validation
    if(empty($email)){
        $error['email']="email is required";
    }
    elseif (!preg_match("/@.+\.com$/", $email)) {
        $error['email']="Email must contain @ and '.com'";
        
    }
    //  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    //     $error['email'] = "Invalid email format";
    // }

//password validation
    if (empty($password)){
        $error['password']="Please enter the password"; 
    }
    elseif(strlen($password)<8){
        $error['password']="Password must be atleast 8 characters";
    }
    elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)){
        $error['password']="Password must contain atleast 1 special character";
    }
//  elseif (!preg_match('/[0-9]/', $password)) {
//     $errors["password"] = "Password must contain at least one number.";
// }

//confirm password validation
    if (empty($confirm)) {
    $error['confirm'] = "Please confirm your password";
}
    elseif ($confirm !== $password) {
        $error['confirm']="Password do not match";
    }

//data in json
    if (empty($error)) {
          echo "<p style='color:green;'>Registration successful!</p>";

        $file = 'users.json';

        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }
        $data = [
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];
       
        $user = json_decode(file_get_contents($file), true);
        $user[] = $data;
        file_put_contents($file, json_encode($user, JSON_PRETTY_PRINT));
    }
}

?>  
  
    <h2>Registration form</h2>

    <form  method="POST" action="" id="form">

            <label>Name:</label>
            <input type="text" name="name"  placeholder="Enter your name"><br>
            <div class="error"><?php echo $error["name"] ?? "" ?></div>

            <label>Email:</label>
            <input type="text" name="email" placeholder="Enter your email"><br>
            <div class="error"><?php echo $error["email"] ?? "" ?></div>

            <label>Password:</label>
            <input type="text" name="password" placeholder="Enter your password"><br>
            <div class="error"><?php echo $error["password"] ?? "" ?></div>

            <label>Confirm password</label>
            <input type="text" name="confirm" placeholder="Confirm your password"><br>
            <div class="error"><?php echo $error["confirm"] ?? "" ?></div>

            <button type="submit" id="button">Submit</button>
        </form>

</body>
</html>