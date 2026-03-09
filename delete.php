<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "myshop";

// Create connection
$connection = new mysqli($servername, $username, $password, $database);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Check if delete is confirmed
if (isset($_POST["confirm_delete"]) && isset($_POST["id"])) {
    $id = $_POST["id"];

    $sql = "DELETE FROM clients WHERE id = $id";

    if ($connection->query($sql) === TRUE) {
        $connection->close();
        header("location: /myshop/index.php?message=Client+deleted+successfully");
        exit;
    } else {
        echo "Error deleting record: " . $connection->error;
        exit;
    }
}

// Show confirmation form if ID is provided
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // Get client details to show in confirmation
    $sql = "SELECT name FROM clients WHERE id = $id";
    $result = $connection->query($sql);
    $client = $result->fetch_assoc();

    if (!$client) {
        header("location: /myshop/index.php");
        exit;
    }
} else {
    header("location: /myshop/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Client - My Shop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container my-5">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h4>Confirm Delete</h4>
                    </div>
                    <div class="card-body">
                        <p class="lead">Are you sure you want to delete <strong><?php echo $client['name']; ?></strong>?</p>
                        <p class="text-danger">This action cannot be undone!</p>

                        <form method="post">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <button type="submit" name="confirm_delete" class="btn btn-danger">Yes, Delete</button>
                            <a href="/myshop/index.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>