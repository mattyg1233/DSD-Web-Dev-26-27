<?php
    $errors = [];
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name = trim($_POST["customerName"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $days = trim($_POST["days"] ?? "");

    
        if (empty($name)) {
            $errors[] = "Customer name is required.";
        }

       
        if (empty($email)) {
            $errors[] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }

        
        if ($days === "") {
            $errors[] = "Number of days is required.";
        } elseif (filter_var($days, FILTER_VALIDATE_INT) === false || (int)$days < 1) {
            $errors[] = "Days must be a whole number of at least 1.";
        }
    }
?>