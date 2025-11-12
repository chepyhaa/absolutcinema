<?php
session_start();
require_once 'config.php';

// Получаем ID фильма из URL
$movie_id = $_GET['id'] ?? 0;

if (!$movie_id) {
    header('Location: index.php');
    exit;
}

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->prepare("
    SELECT m.*, GROUP_CONCAT(g.name) as genre_names
    FROM Movies m
    LEFT JOIN movie_genre mg ON m.id_movie = mg.id_movie
    LEFT JOIN `Genres` g ON mg.id_genre = g.id_genre
    WHERE m.id_movie = ?
    GROUP BY m.id_movie
");
$stmt->execute([$movie_id]);
$movie = $stmt->fetch();



if (!$movie) {
    echo "Фильм не найден!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($movie['title'] ?? 'Фильм'); ?></title>
    <style>
        body{
            color: white;
            background:#131315 ;
            font-family: "Inter", sans-serif;
            padding: 12px;
        }
        a{
            text-decoration: none;
        }
        .movie-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px;

        }
        .movie-year{
            
        }
        .movie-header {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }
        .movie-poster {
            width: 400px;
            height: 550px;
            object-fit: cover;
            border-radius: 10px;
        }
        .movie-info {
            flex: 1;
        }
        .movie-title {
            font-size: 2em;
            margin-bottom: 10px;
        }
        .movie-meta {
            color: #666;
            margin-bottom: 10px;
        }
        .movie-description {
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            
            text-decoration: none;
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
    <div class="movie-page">
        <div class="movie-header">
            <?php if (!empty($movie['poster'])): ?>
                <img src="<?php echo $movie['poster']; ?>" class="movie-poster">
            <?php endif; ?>
            
            <div class="movie-info">
                <h1 class="movie-title"><?php echo htmlspecialchars($movie['title'] ?? 'Без названия'); ?></h1>
                 <div class="movie-genre">
                     <strong>Жанры:</strong> <?php echo $movie['genre_names'] ?? 'Не указан'; ?>
                 </div>
                <div class="movie-meta">
                    <div class="movie-year">
                        <strong>Год:</strong> <?php echo $movie['year'] ?? 'Не указан'; ?>
                    </div>

                    <?php if (!empty($movie['rating'])): ?>
                        <div><strong>Рейтинг:</strong> ⭐ <?php echo $movie['rating']; ?>/10</div>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($movie['description'])): ?>
                    <div class="movie-description">
                        <h3>Описание</h3>
                        <p><?php echo nl2br(htmlspecialchars($movie['description'])); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
            <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? 0) == 1): ?>
        <div>
            <a class="btn" href="edit_movie.php?id=<?php echo $movie['id_movie']; ?>">Редактировать</a>
            <a class="btn" href="delete_movie.php?id=<?php echo $movie['id_movie']; ?>" 
               onclick="return confirm('Удалить этот фильм?')">Удалить</a>
               
        </div>
        
            <?php endif; ?>
    </div>
</body>
</html>