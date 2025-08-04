 <?php
// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'my');

// ✅ FIXED: Connection check added
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ✅ FIXED: Corrected 'password' spelling & POST variables
if (isset($_POST['submit'])) {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $phone    = $_POST['phone'];
    $text     = $_POST['text'];

    // ✅ FIXED: '$Email' (wrong case) changed to '$email'
    $query = "INSERT INTO protfolio (name, Email, password, phone, text) 
              VALUES ('$name', '$email', '$password', '$phone', '$text')";

    $run = mysqli_query($conn, $query);

    if ($run) {
        echo "Data inserted successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
