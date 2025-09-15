<?php include("db.php")?>
<?php
    if(isset($_POST['save_task']))
    {
        $title = $_POST['title'];
        $description = $_POST['description'];

        $sql = "INSERT INTO task(title, description) VALUES('$title','$description')";
        $result = mysqli_query($conn,$sql);
        if(!$result)
        {
            echo "query error";
        }

        $_SESSION["message"] = 'Task saved successfully';
        $_SESSION["message_type"] = 'success';
        header("location:index.php");
    }
?>