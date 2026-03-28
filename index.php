<?php
// Database se data nikalne ka logic
// $row = mysqli_fetch_assoc($result); 
?>

<div class="portfolio-card" style="text-align: center; font-family: Arial;">
    <img src="uploads/<?php echo $row['profile_pic']; ?>" style="width:150px; border-radius:50%;">
    <h1><?php echo $row['name']; ?></h1>
    <p><?php echo $row['bio']; ?></p>
</div>

