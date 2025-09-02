<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Entry (Database)</title>
    <link rel="stylesheet" href="bootstrap.bundle.min.js">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="shortcut icon" href="dataentry.png" type="image/png">
    <link rel="stylesheet" href="all.min.css">
    <style>
        .Main_container .navbar{
            padding: 20px 5px;
            font-size: 2em;
            color: red;
        }
    </style>
</head>
<script src="all.min.js"></script>
<body>
    <div class="container Main_container">
        <nav class="navbar navbar-light bg-light">
            <div class="container-fluid">
                <span class="navbar-brand"><em class="fa-solid fa-database"></em> Auto Data Store</span>
            </div>
        </nav>
        <div class="messageDiv">
            <span><?= isset($_COOKIE['Message']) ?  $_COOKIE['Message'] : ''; ?></span>

        </div>
        <form action="dataEntry.php" method="post" target="_self" enctype="multipart/form-data">
            <div class="container-fluid">
                <label for="formFileMultiple">Upload Your Data file</label>
                <input type="file" id="formFileMultiple" name="csvFile" required>
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><em class="fa-solid fa-floppy-disk"></em> Store</button>
            <a href="" class="btn btn-danger btn-sm"><em class="fa-solid fa-xmark"></em> Cancel</a>
        </form>
    </div>
</body>
</html>