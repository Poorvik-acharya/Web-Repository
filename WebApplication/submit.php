<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Summary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Application Submitted Successfully</h2>

    <p><strong>Full Name:</strong> <?php echo htmlspecialchars($_POST['fullname']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($_POST['email']); ?></p>
    <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($_POST['phone']); ?></p>
    <p><strong>Gender:</strong> <?php echo htmlspecialchars($_POST['gender']); ?></p>
    <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($_POST['address'])); ?></p>

    <br>
    <a href="index.html"><button>Go Back</button></a>
</div>

</body>
</html>
