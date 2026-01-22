<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db_connect.php';

$error = '';
$success = '';

// Get comic details
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM comics WHERE id = ?");
        $stmt->execute([$id]);
        $comic = $stmt->fetch();
        
        if (!$comic) {
            header("Location: manage_comics.php");
            exit();
        }
    } catch(PDOException $e) {
        $error = "Error fetching comic: " . $e->getMessage();
    }
} else {
    header("Location: manage_comics.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    try {
        // Handle PDF upload if new one is provided
        $pdf_path = $comic['pdf_path'];
        if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = "../uploads/comics/";
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION));
            if ($file_extension !== 'pdf') {
                throw new Exception("Only PDF files are allowed.");
            }
            
            $new_filename = uniqid() . '.pdf';
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['pdf']['tmp_name'], $upload_path)) {
                // Delete old PDF
                if (file_exists("../" . $comic['pdf_path'])) {
                    unlink("../" . $comic['pdf_path']);
                }
                $pdf_path = "uploads/comics/" . $new_filename;
            }
        }
        
        // Update comic in database
        $stmt = $pdo->prepare("UPDATE comics SET title = ?, description = ?, pdf_path = ? WHERE id = ?");
        $stmt->execute([$title, $description, $pdf_path, $id]);
        
        // Log the action
        $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details) VALUES (?, 'update', 'Updated comic ID: ?')");
        $stmt->execute([$_SESSION['admin_id'], $id]);
        
        $success = "Comic updated successfully!";
        
        // Refresh comic data
        $stmt = $pdo->prepare("SELECT * FROM comics WHERE id = ?");
        $stmt->execute([$id]);
        $comic = $stmt->fetch();
        
    } catch(Exception $e) {
        $error = "Error updating comic: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Comic - Admin Dashboard</title>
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
            font-size: 1.1rem;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: #2196F3;
            outline: none;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #2196F3;
        }

        .btn-primary:hover {
            background: #1976D2;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #757575;
            margin-left: 1rem;
        }

        .btn-secondary:hover {
            background: #616161;
            transform: translateY(-2px);
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 10px;
            text-align: center;
        }

        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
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
        <h1>Edit Comic</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($comic['title']); ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" required><?php echo htmlspecialchars($comic['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="pdf">PDF File</label>
                <input type="file" id="pdf" name="pdf" accept=".pdf">
                <small>Leave empty to keep current PDF</small>
            </div>

            <button type="submit" class="btn btn-primary">Update Comic</button>
            <a href="manage_comics.php" class="btn btn-secondary">Cancel</a>
        </form>

        <a href="manage_comics.php" class="back-link">← Back to Manage Comics</a>
    </div>
</body>
</html> 