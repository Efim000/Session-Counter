<?php
function setLongCookie($name, $value) {
    setcookie($name, $value, time() + (365 * 24 * 60 * 60), '/');
}

$currentDateTime = date('Y-m-d H:i:s');

if (isset($_COOKIE['visit_count'])) {
    $visitCount = $_COOKIE['visit_count'] + 1;
} else {
    $visitCount = 1;
}

setLongCookie('visit_count', $visitCount);

if (!isset($_COOKIE['first_visit'])) {
    setLongCookie('first_visit', $currentDateTime);
    $firstVisit = $currentDateTime;
} else {
    $firstVisit = $_COOKIE['first_visit'];
}

setLongCookie('last_visit', $currentDateTime);
$lastVisit = $currentDateTime;

if ($visitCount == 1) {
    $lastVisit = $firstVisit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Счётчик посещений</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }
        
        .counter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-size: 72px;
            font-weight: bold;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 30px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
                box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            }
        }
        
        .info-item {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            text-align: left;
            border-left: 4px solid #667eea;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .info-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .info-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .info-value {
            font-size: 18px;
            color: #333;
            font-weight: 500;
        }
        
        .first-visit {
            border-left-color: #4CAF50;
        }
        
        .last-visit {
            border-left-color: #FF9800;
        }
        
        .message {
            margin-top: 20px;
            padding: 15px;
            background: #e8f5e9;
            border-radius: 10px;
            color: #2e7d32;
            font-weight: 500;
        }
        
        .reset-btn {
            margin-top: 20px;
            padding: 12px 30px;
            background: #f44336;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .reset-btn:hover {
            background: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Счётчик посещений</h1>
        
        <div class="counter">
            <?php echo $visitCount; ?>
        </div>
        
        <div class="info-item first-visit">
            <div class="info-label">🟢 Первое посещение</div>
            <div class="info-value"><?php echo $firstVisit; ?></div>
        </div>
        
        <div class="info-item last-visit">
            <div class="info-label">🟠 Последнее посещение</div>
            <div class="info-value"><?php echo $lastVisit; ?></div>
        </div>
        
        <?php if ($visitCount == 1): ?>
        <div class="message">
            🎉 Добро пожаловать! Это ваше первое посещение!
        </div>
        <?php else: ?>
        <div class="message">
            👋 С возвращением! Вы посетили эту страницу <?php echo $visitCount; ?> раз(а).
        </div>
        <?php endif; ?>
        
        <form method="post" action="">
            <button type="submit" name="reset" class="reset-btn">🔄 Сбросить счётчик</button>
        </form>
    </div>
    
    <?php
    if (isset($_POST['reset'])) {
        setcookie('visit_count', '', time() - 3600, '/');
        setcookie('first_visit', '', time() - 3600, '/');
        setcookie('last_visit', '', time() - 3600, '/');
        
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    }
    ?>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const infoItems = document.querySelectorAll('.info-item');
            infoItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    item.style.transition = 'all 0.5s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, 200 * (index + 1));
            });
        });
    </script>
</body>
</html>