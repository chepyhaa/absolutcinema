<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'] ?? '';
$email = $_SESSION['email'] ?? '';

require_once 'config.php';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
$stmt = $pdo->query("SELECT * FROM Movies ORDER BY id_movie DESC");
$movies = $stmt ? $stmt->fetchAll() : [];





?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>
    <style>
    
        *{
            margin: 0 ;
            padding: 0;
            box-sizing: border-box;
        }
    
        header{
            display: flex;
            margin: 0 auto;
            padding: 0;
            box-sizing: border-box;

        }
        
        .logo{
            
            text-align: center;
            margin: 30px;
        }
        
        .user-info{
            flex: 1;
            margin-top: 40px;

        }   
    
        body{
            color: white;
            background:#131315 ;
            font-family: "Inter", sans-serif;
        }
        
        a{
            text-decoration: none;
        }
        
       .main-title{
           text-align: center;
       }
       
        
        .btn {
            padding: 6px;
            background-color: #9999A1;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition:0.3s;
        }
        
        .btn_admin{
            margin-top: 10px;
            padding: 6px;
            text-align: center;
            color: black;
            background-color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .btn-logout{
            padding: 6px;
            background-color: #e35d5d;
            text-align: center;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: 0.3s;
        }
        
        .btn-logout:hover{
            background-color: #e53737;
        }
        
        
        
        
        .btn:hover {
            background-color: #A7A2A9;
        }
        
        
        .text-center{
            margin-top: 20px;
            text-align: center;
        }
        
        .movies-grid {
            display: flex;
            padding: 20px;
            gap: 20px;
        }
        .movie-card {
            position: relative;
            margin: 10px;
            
            color: #F4F7F5;
            
           
        }
        .movie-poster {
            
            height: 380px;
            width: 290px;
            object-fit: cover;
            border-radius: 10px;
            transition: 0,3 ;
        }
        
        .movie-card h3{
            text-align: center;
        }
        
        .movie-card p{
            color: #575A5E;
        }
        
        .movie-info{
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.3);
            color: white;
            border-radius: 10px;
            opacity: 0;
            transition: 0.3;
            display: flex;
            flex-direction: column;
            justify-content: center;
            
        }
        
        .movie-info h3{
            margin-top: 100%;
            font-size:24px;
            font-weight: bold;
            text-align: center;
            
        }
        
        .movie-card:hover .movie-poster{
            box-shadow: inset 0px 0px 10px rgba(0,0,0,0.9);
        }
        
        .movie-card:hover .movie-info{
            opacity: 1;
        }
        

    </style>
</head>
<body>
    <header class="header-container">
        
        <h1 class="logo">TopMovie</h1>
        <div class="user-info">
            <?php if (isset($_SESSION['user_id'])): ?>
            <h3><?php echo $_SESSION['username']; ?>
            <?php if (($_SESSION['role'] ?? 0) == 1): ?>
            <a class="btn_admin" href="admin.php">Админка</a>
            <?php endif; ?>
            <a class="btn-logout" href="logout.php">Выйти</a></h3>
        </div>
    </header>
            

    

    <h1 class="main-title">Все фильмы</h1>
    
    
        
        
    <?php else: ?>
        <a class="btn" href="login.php">Войти</a>
    <?php endif; ?>

    <div class="movies-grid">
        <?php foreach ($movies as $movie): ?>
        <a href="movie.php?id=<?php echo $movie['id_movie']; ?>">
        <div class="movie-card">
            <?php if (!empty($movie['poster'])): ?>
                <img src="<?php echo $movie['poster']; ?>" class="movie-poster">
            <?php else: ?>
        </a>
                <div class="movie-poster" style="background:#eee; display:flex; align-items:center; justify-content:center;">
                    Нет постера
                            
                </div>
            <?php endif; ?>
            <div class="movie-info">
                <h3 class="movie-title">
                <?php echo htmlspecialchars($movie['title']); ?>
                (<?php echo $movie['year']; ?>) 
                </h3>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</body>
</html>

