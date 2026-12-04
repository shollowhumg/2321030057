<?php
    if (isset($_POST['tenTheLoai'])) {
        $tenTheLoai = trim($_POST['tenTheLoai']);

        if ($tenTheLoai !== '') {
            $statement = mysqli_prepare($conn, "INSERT INTO the_loai (ten_the_loai) VALUES (?)");
            mysqli_stmt_bind_param($statement, "s", $tenTheLoai);

            if (mysqli_stmt_execute($statement)) {
                header("location: index.php?trang=theloai");
                exit;
            } else {
                echo "Thêm thể loại không thành công!";
            }
        } else {
            echo "Vui lòng nhập tên thể loại!";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm thể loại</h1>
    <form action="index.php?trang=themtheloai" method="POST">
        <div>
            <p>Tên thể loại</p>
            <input name="tenTheLoai" type="text">
        </div>
        
        
        
        <div>
           <button>Thêm</button>
        </div>
    </form>
</body>
</html>