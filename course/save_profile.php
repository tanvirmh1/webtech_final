<!DOCTYPE html>
<html>
<head>
    <title>Save Profile</title>
    <style>
        body { font-family: sans-serif; background: #12101c; color: white; padding: 40px; }
        .form-box { background: #1e1b2f; padding: 20px; border-radius: 8px; width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; background: #12101c; border: 1px solid #2d2844; color: white; border-radius: 5px; }
        button { background: #8b5cf6; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Create Profile</h2>
        <form action="index.php" method="POST">
            <input type="text" name="name" placeholder="Enter Name" required>
            <input type="text" name="course" placeholder="Enter Course" required>
            <button type="submit" name="save_btn">Save Profile</button>
        </form>
    </div>
</body>
</html>