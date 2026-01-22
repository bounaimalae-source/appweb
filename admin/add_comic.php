<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "kids_learning");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $title = $_POST['title'];
    $description = $_POST['description'];
    
    // Handle PDF upload
    $target_dir = "uploads/comics/";
    if (!file_exists("../" . $target_dir)) {
        mkdir("../" . $target_dir, 0777, true);
    }

    $target_file = $target_dir . basename($_FILES["pdf"]["name"]);
    $pdfFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $pdfFileType;
    $target_file = $target_dir . $new_filename;

    // Check file size
    if ($_FILES["pdf"]["size"] > 10000000) {
        echo "Sorry, your file is too large.";
        exit();
    }

    // Allow only PDF files
    if($pdfFileType != "pdf") {
        echo "Sorry, only PDF files are allowed.";
        exit();
    }

    if (move_uploaded_file($_FILES["pdf"]["tmp_name"], "../" . $target_file)) {
        // Generate preview image from first page of PDF
        $preview_dir = "uploads/comics/previews/";
        if (!file_exists("../" . $preview_dir)) {
            mkdir("../" . $preview_dir, 0777, true);
        }
        
        $preview_filename = uniqid() . '.jpg';
        $preview_path = $preview_dir . $preview_filename;
        
        // Use ImageMagick to convert first page of PDF to JPG
        exec("convert -density 300 ../" . $target_file . "[0] -quality 90 ../" . $preview_path);
        
        $sql = "INSERT INTO comics (title, description, pdf_path, preview_image) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $title, $description, $target_file, $preview_path);
        
        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Sorry, there was an error uploading your file.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Comic - Admin Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Londrina+Solid&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Londrina Solid', cursive;
        }

        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e1f5fe 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            color: #2196F3;
            margin-bottom: 2rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-size: 1.2rem;
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        input[type="text"]:focus,
        textarea:focus,
        input[type="file"]:focus {
            border-color: #2196F3;
            outline: none;
        }

        .submit-btn {
            background: #2196F3;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }

        .submit-btn:hover {
            background: #1976D2;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            margin-bottom: 1.5rem;
            color: #2196F3;
            text-decoration: none;
            font-size: 1.1rem;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            background: rgba(33, 150, 243, 0.1);
            transition: all 0.3s ease;
        }

        .back-link:hover {
            background: rgba(33, 150, 243, 0.2);
            transform: translateX(-5px);
        }

        .back-link::before {
            content: "←";
            margin-right: 0.5rem;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Comic</h1>
        <a href="manage_comics.php" class="back-link">← Back to Comics</a>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Comic Title:</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" required></textarea>
            </div>
            <div class="form-group">
                <label for="pdf">PDF File:</label>
                <input type="file" id="pdf" name="pdf" accept=".pdf" required>
            </div>
            <button type="submit" class="submit-btn">Add Comic</button>
        </form>
    </div>
</body>
</html> 