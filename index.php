<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Главная - Конференция.РФ</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
            color: #343A40;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #FFFFFF;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }

        h1 {
            text-align: center;
            font-size: 36px;
            font-weight: 700;
            color: #343A40;
            margin-bottom: 20px;
        }

        /* Слайдер */
        .slider-container {
            position: relative;
            max-width: 100%;
            margin: 20px auto 30px;
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .slider {
            display: flex;
            transition: transform 0.5s ease;
        }

        .slide {
            min-width: 100%;
        }

        .slide img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }

        .prev, .next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(52,58,64,0.7);
            color: white;
            border: none;
            cursor: pointer;
            padding: 10px 15px;
            font-size: 20px;
            border-radius: 4px;
            transition: background 0.2s;
            z-index: 10;
        }

        .prev:hover, .next:hover {
            background: #28A745;
        }

        .prev {
            left: 10px;
        }

        .next {
            right: 10px;
        }

        .buttons {
            text-align: center;
            margin: 30px 0;
        }

        .buttons a {
            display: inline-block;
            padding: 12px 25px;
            margin: 0 15px;
            text-decoration: none;
            color: white;
            font-weight: 700;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .buttons .login {
            background-color: #007bff;
        }

        .buttons .login:hover {
            background-color: #0056b3;
        }

        .buttons .register {
            background-color: #28A745;
        }

        .buttons .register:hover {
            background-color: #218838;
        }

        .features {
            margin-top: 40px;
        }

        .features h2 {
            text-align: center;
            font-size: 24px;
            font-weight: 500;
            margin-bottom: 25px;
            color: #343A40;
        }

        .feature-card {
            background-color: #f9f9f9;
            border: 1px solid #CED4DA;
            border-radius: 6px;
            padding: 25px;
            margin-bottom: 25px;
            text-align: center;
        }

        .feature-card h3 {
            margin-top: 0;
            font-size: 18px;
            font-weight: 500;
            color: #28A745;
        }

        /* Адаптив для мобильных 390px */
        @media (max-width: 390px) {
            body {
                padding: 15px;
            }
            .container {
                padding: 15px;
            }
            h1 {
                font-size: 28px;
            }
            .prev, .next {
                padding: 6px 10px;
                font-size: 16px;
            }
            .buttons a {
                padding: 8px 16px;
                margin: 0 10px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Бронирования помещений для проведения Всероссийских конференций</h1>

        <!-- СЛАЙДЕР - замените пути на свои изображения -->
        <div class="slider-container">
            <div class="slider" id="slider">
                <div class="slide"><img src="images/image.jpeg" alt="Конференц-зал"></div>
                <div class="slide"><img src="images/image2.jpeg" alt="Аудитория"></div>
                <div class="slide"><img src="images/image3.jpeg" alt="Коворкинг"></div>
                <div class="slide"><img src="images/image4.jpeg" alt="Кинозал"></div>
            </div>
            <button class="prev" onclick="moveSlide(-1)">❮</button>
            <button class="next" onclick="moveSlide(1)">❯</button>
        </div>

        <div class="buttons">
            <a href="login.php" class="login">Войти</a>
            <a href="register.php" class="register">Регистрация</a>
        </div>

        <div class="features">
            <h2>Почему выбирают нас</h2>
            <div class="feature-card">
                <h3>Удобное бронирование</h3>
                <p>Оставьте заявку за пару минут, выберите помещение и дату.</p>
            </div>
            <div class="feature-card">
                <h3>Современные площадки</h3>
                <p>Аудитории, коворкинги и кинозалы для мероприятий любого масштаба.</p>
            </div>
        </div>
    </div>

    <script>
        let slideIndex = 0;
        const slides = document.querySelectorAll('.slide');
        const slider = document.getElementById('slider');

        function showSlide(n) {
            if (n >= slides.length) slideIndex = 0;
            if (n < 0) slideIndex = slides.length - 1;
            slider.style.transform = `translateX(-${slideIndex * 100}%)`;
        }

        function moveSlide(step) {
            slideIndex += step;
            showSlide(slideIndex);
            resetAutoSlide();
        }

        let autoInterval = setInterval(() => moveSlide(1), 3000);

        function resetAutoSlide() {
            clearInterval(autoInterval);
            autoInterval = setInterval(() => moveSlide(1), 3000);
        }

        showSlide(0);
    </script>
</body>
</html>