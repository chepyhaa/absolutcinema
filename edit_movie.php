<?php
session_start();
require_once 'config.php';

// Проверка админа
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 0) != 1) {
    header('Location: login.php');
    exit;
}

$movie_id = $_GET['id'] ?? 0;
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Получаем данные фильма
$stmt = $pdo->prepare("SELECT * FROM Movies WHERE id_movie = ?");
$stmt->execute([$movie_id]);
$movie = $stmt->fetch();

if (!$movie) {
    echo "Фильм не найден";
    exit;
}

// Обновление фильма
if (isset($_POST['update_movie'])) {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $year = $_POST['year'] ?? '';
    
    // Если загружен новый постер
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $poster_name = uniqid() . '_' . $_FILES['poster']['name'];
        $poster = 'posters/' . $poster_name;
        move_uploaded_file($_FILES['poster']['tmp_name'], $poster);
    } else {
        $poster = $movie['poster'];
    }
    
    $stmt = $pdo->prepare("UPDATE Movies SET title = ?, description = ?, year = ?, poster = ? WHERE id_movie = ?");
    $stmt->execute([$title, $description, $year, $poster, $movie_id]);
    
    header("Location: movie.php?id=$movie_id");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Редактировать фильм</title>
    <style>
         *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            justify-content: center;
            color: white;
            background:#131315 ;
            font-family: "Inter", sans-serif;
            padding: 12px;
            margin: 0 auto;
            
        }
        
        .container{
            margin-top: 10px;
            margin-left: 2%;
        }
        
        h1{
            text-align: center;
            margin-bottom: 10px;
        }
        

        
        a{
            text-decoration: none;
        }
        .checkbox-group {
            display:flex;
            flex-wrap: wrap;
            gap: 10px;


        }
        .checkbox-item {
            display: flex;
            align-items: center;
            text-align: center;
            margin-bottom: 10px;


        }
        
        .checkbox-item input{

            

        }
        .form-group {
            margin: 15px 0;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input{
            min-width: 30%;
            margin-bottom: 5px;
            padding: 6px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        textarea {
            margin-bottom: 10px;
            padding: 8px;
            width: 500px;
            height: 200px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        
        .back-btn{
            padding: 3px 12px 3px 12px;
            background-color: white;
            color: #131315;
            border: none;
            border-radius: 22px;
            cursor: pointer;
            font-size: 16px;
            transition:0.3s;
        }
        
        .back-btn:hover {
            background-color: #131315;
            color: white;
        }
        
        .btn{
            margin-top: 20px;
            min-width: 30%;
            padding: 12px;
            background-color: white;
            color: #131315;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition:0.3s;
        }
  
        .btn:hover {
            background-color: #131315;
            color: white;
        }
    </style>
</head>
<body>
    <a class="back-btn"  href="movie.php?id=<?php echo $movie_id; ?>"><</a>
    <div class="container">
        <h1>Редактировать фильм</h1>
        <form method="POST" enctype="multipart/form-data">
            <div>
                <label>Название:</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($movie['title']); ?>" required>
            </div>
            
            <div>
                <label>Описание:</label>
                <textarea name="description"><?php echo htmlspecialchars($movie['description']); ?></textarea>
            </div>
            
            <div>
                <label>Год:</label>
                <input type="number" name="year" value="<?php echo $movie['year']; ?>" required>
            </div>
    
            <div>
                <label>Постер:</label>
                <input type="file" name="poster" accept="image/*">
                <?php if (!empty($movie['poster'])): ?>
                    <div>
                        <p>Текущий постер: </p>
                        <img src="<?php echo $movie['poster']; ?>" width="150">
                    </div>
                <?php endif; ?>
            </div>
            
            <button class="btn" type="submit" name="update_movie">Обновить</button>
        </form>
    </div>
</body>
</html>