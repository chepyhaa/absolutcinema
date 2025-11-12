
<?php
session_start();
require_once 'config.php';


$stmt = $pdo->query("SELECT * FROM Genres");
$genres = $stmt ? $stmt->fetchAll() : [];
if (isset($_POST['title'])){
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
    
    // Добавление фильма
    if (isset($_POST['add_movie'])) {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $year = $_POST['year'] ?? '';
        $poster = '';
        
    
        $poster = '';
        if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
            $poster_url = '/nuriev.a.r/posters/' . uniqid() . '_' . $_FILES['poster']['name'];
            $poster='/var/www'.$poster_url;
            move_uploaded_file($_FILES['poster']['tmp_name'], $poster);
        }
        if (!is_dir('posters')) {
        mkdir('posters', 0777, true);
        }
    
        // Добавляем фильм
        $stmt = $pdo->prepare("INSERT INTO Movies (title, description, year, poster) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $year, $poster_url]);
        $movie_id = $pdo->lastInsertId();
        
        // Добавляем выбранные жанры
        $selected_genres = $_POST['Genres'] ?? [];
            foreach ($selected_genres as $genre_id) {
                $stmt = $pdo->prepare("INSERT INTO movie_genre (id_movie, id_genre) VALUES (?, ?)");
                $stmt->execute([$movie_id, $genre_id]);
            }
        
        echo "Фильм добавлен!";

        
  
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Админка</title>

     <style>
         *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            color: white;
            background:#131315 ;
            font-family: "Inter", sans-serif;
            padding: 12px;
        }
        
        .title{
            text-align: center;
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
        
        .btn{
            padding: 3px 12px 3px 12px;
            background-color: white;
            color: #131315;
            border: none;
            border-radius: 22px;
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
    <a href="index.php" class="btn"><</a>  
    <h1 class="title">Админ панель</h1>

    
    <h2>Добавить фильм</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Название:</label>
            <input type="text" name="title" required>
        </div>
        
        <div class="form-group">
            <label>Описание:</label>
            <textarea name="description"></textarea>
        </div>
        
        <div class="form-group">
            <label>Год:</label>
            <input type="number" name="year" required>
        </div>
        
        <div class="form-group">
            <label>Жанры:</label>
            <div class="checkbox-group">
                <?php foreach ($genres as $genre): ?>
                <span><?php echo htmlspecialchars($genre['name']); ?></span>
                <input type="checkbox" name="genres[]" value="<?php echo $genre['id_genre']; ?>" >
                <?php endforeach; ?>
            </div>
        </div>
        </div>
        <div>
            <label>Постер:</label>
            <input type="file" name="poster" accept="image/*">
        </div>
        <br>
        <button class="btn" type="submit" name="add_movie">Добавить фильм</button>
    </form>
</body>
</html>