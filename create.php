<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>add new book</title>
</head>
<body>
        <div class="container">
            <header class="d-flex justify-content-between my-4">
                 <h1>add new book</h1>
                    <div>
                        <a href="index.php" class="btn btn-danger" >back</a>
                    </div>
            </header>
            <form action="process.php" method="POST">
                <div class="form-element my-4">
                    <input type="text" name="title" class="form-control" placeholder="Book Title:">
                </div>
                <div class="form-element my-4">
                    <input type="text" name="author" class="form-control" placeholder="Author Name:">
                </div>
                <div class="form-element my-4">
                    <select name="type" class="form-control">
                        <option value="">chose your type book:</option>
                        <option value="adventure">adventure</option>
                        <option value="fantasy">fantasy</option>
                        <option value="scifi">scifi</option>
                        <option value="horror">horror</option>
                    </select>
                </div>
                <div class="form-element my-4">
                    <input type="text" name="description" class="form-control" placeholder="book description:">
                </div>
                <div class="form-element">
                    <input type="submit" class="btn btn-success" name="create" value="Add Book">
                </div>
            </form>
        </div>
</body>
</html>