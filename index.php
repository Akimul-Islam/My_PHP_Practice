<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

    $name="";
    $ID="";
    $email="";
    $website="";
    $gender="";
    $nameError="";
    $IDError="";
    $emailError="";
    $websiteError="";
    $genderError="";


    if($_SERVER["REQUEST_METHOD"]=="POST")
        {
           $name=htmlspecialchars($_POST["name"]);
           $name=stripslashes($name);
           $name=trim($name);
           
           $ID=htmlspecialchars($_POST["ID"]);
           $ID=stripslashes($ID);
           $ID=trim($ID);

           $email=htmlspecialchars($_POST["email"]);
           $email=stripslashes($email);
            $email=trim($email);
            
            $website=htmlspecialchars($_POST["website"]);
            $website=stripslashes($website);
            $website=trim($website);

            $gender=htmlspecialchars($_POST["gender"]);
        
            if($name=== "" || $ID=== "" || $email=== "" || $website=== "")
            {
                $nameError="Name is required";
                $IDError="ID is required";
                $emailError="Email is required";
                $websiteError="Website is required";
            }

            if(!filter_var($email,FILTER_VALIDATE_EMAIL))
            {
                $emailError="Please enter a valid email";
                echo "<br>";
            }

           if(!filter_var($website,FILTER_VALIDATE_URL))
           {
                $websiteError="Please enter a valid website";
                echo "<br>";
           }

           if(!preg_match("/^[a-zA-Z-' ]*$/",$name))
           {
                $nameError="Please enter a valid name";
                echo "<br>";
           }

           if  (!preg_match('/^\d{2}-\d{5}-\d{1}$/', $ID))
           {
                $IDError="Please enter a valid ID";
                echo "<br>";
           }

           if(!isset($gender))
           {
                $genderError="Please select a gender";
                echo "<br>";
           }

           
           //got from AI
           $submittedData = null;

        if(
            $nameError === "" &&
            $IDError === "" &&
            $emailError === "" &&
            $websiteError === "" &&
            $genderError === ""
            ) 
        {
            $submittedData = [
                "name" => $name,
                "ID" => $ID,
                "email" => $email,
                "website" => $website,
                "gender" => $gender,
            ];

            $name = "";
            $ID = "";
            $email = "";
            $website = "";
            $gender = "";
        }


           
        }
    


?>


    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>">

        Name:<input type="text" name="name" value="<?php echo $name; ?>">
        <span style="color:red" class="error">*Required <?php echo $nameError; ?></span><br><br>
        ID:<input type="text" name="ID" value="<?php echo $ID; ?>">
        <span style="color:red" class="error">*Required <?php echo $IDError; ?></span><br><br>
        Email:<input type="email" name="email" value="<?php echo $email; ?>">
        <span style="color:red" class="error">*Required <?php echo $emailError; ?></span><br><br>
        Website:<input type="url" name="website" value="<?php echo $website; ?>">
        <span style="color:red" class="error">*Required <?php echo $websiteError; ?></span><br><br>

        Gender:
        <input type="radio" name="gender" value="male">Male
        <input type="radio" name="gender" value="female">Female
        <input type="radio" name="gender" value="other">Other
        <span style="color:red" class="error">*Required <?php echo $genderError; ?></span><br><br>


        <input type="submit" value="submit Button">

        <!-- got from AI -->
        <?php if($submittedData !== null): ?>
        <div class="submitted-output">
            <h3>Submitted Information</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($submittedData["name"]); ?></p>
            <p><strong>ID:</strong> <?php echo htmlspecialchars($submittedData["ID"]); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($submittedData["email"]); ?></p>
            <p><strong>Website:</strong> <?php echo htmlspecialchars($submittedData["website"]); ?></p>
            <p><strong>Gender:</strong> <?php echo htmlspecialchars($submittedData["gender"]); ?></p>
        </div>
    <?php endif; ?>


    </form>
    
</body>



</html>

