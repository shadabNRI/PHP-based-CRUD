<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Edit book</title>
</head>
<body>
        <div class="container">
            <header class="d-flex justify-content-between my-4">
                 <h1>Edit book</h1>
                    <div>
                        <a href="index.php" class="btn btn-danger" >back</a>
                    </div>
            </header>
            <?php
            if(isset($_GET["id"])){
                $id = $_GET["id"];
                include("connect.php");
                $sql = "SELECT * FROM books WHERE id=$id";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_array($result);
                ?>
            <form action="process.php" method="POST">
        <div class="form-element my-4">
            <input type="text" name="title" class="form-control" value="<?php echo $row["title"]; ?>" placeholder="Book Title:">
        </div>
        <div class="form-element my-4">
            <input type="text" name="author" class="form-control"   value="<?php echo $row["author"]; ?>" placeholder="Author Name:">
        </div>
        <div class="form-element my-4">
            <select name="type" class="form-control">
                <option value="">chose your type book:</option>
                <option value="adventure"<?php if($row['type']=="adventure"){echo "selected";} ?>>adventure</option>
                <option value="fantasy" <?php if($row['type']=="fantasy"){echo "selected";} ?> >fantasy</option>
                <option value="scifi" <?php if($row['type']=="scifi"){echo "selected";} ?>>scifi</option>
                <option value="horror" <?php if($row['type']=="horror"){echo "selected";} ?>>horror</option>
            </select>
        </div>
        <div class="form-element my-4">
            <input type="text"  value="<?php echo $row["description"]; ?>" name="description" class="form-control" placeholder="book description:">
        </div>
        <input type="hidden" name="id" value='<?php echo $row['id']; ?>'>
        <div class="form-element">
            <input type="submit" class="btn btn-success" name="edit" value="Edit Book">
        </div>
    </form>
                <?php
            }
            ?>
           
        </div>
</body>
</html>