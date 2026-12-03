<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Опитування: Кава чи чай? (AJAX)</title>
    <!-- Підключаємо бібліотеку jQuery з CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f7f1e8; padding: 30px; color: #3e2723; }
        .container { max-width: 560px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(62, 39, 35, 0.1); }
        h2 { color: #4e342e; margin-top: 0; text-align: center; }
        .form-group { margin-bottom: 18px; }
        label.main-label { display: block; font-weight: 600; margin-bottom: 8px; }
        input[type="text"], input[type="email"], select, textarea {
            width: 100%; padding: 10px; border: 1px solid #d7ccc8; border-radius: 6px; box-sizing: border-box; font-size: 14px;
        }
        .options-group label { display: block; font-weight: normal; margin-bottom: 6px; cursor: pointer; }
        button { width: 100%; background-color: #6d4c41; color: white; border: none; padding: 12px; font-size: 16px; font-weight: bold; border-radius: 6px; cursor: pointer; }
        button:hover { background-color: #5d4037; }
        #ajax-response { display: none; background-color: #d4edda; color: #155724; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>

<div class="container">
    <h2>☕ Опитування: Кава чи чай? (AJAX)</h2>

    <!-- Сюди jQuery підставить відповідь сервера без перезавантаження сторінки -->
    <div id="ajax-response"></div>

    <form id="coffee-form">
        <div class="form-group">
            <label class="main-label" for="user_name">Ваше ім'я:</label>
            <input type="text" id="user_name" name="user_name" required placeholder="Наприклад, Олена">
        </div>

        <div class="form-group">
            <label class="main-label" for="user_email">Ваш Email:</label>
            <input type="email" id="user_email" name="user_email" required placeholder="olena@example.com">
        </div>

        <div class="form-group options-group">
            <label class="main-label">1. Який напій ви обираєте найчастіше?</label>
            <label><input type="radio" name="question_1" value="Кава" required> Кава</label>
            <label><input type="radio" name="question_1" value="Чай"> Чай</label>
            <label><input type="radio" name="question_1" value="Какао або матча"> Какао або матча</label>
            <label><input type="radio" name="question_1" value="Звичайна вода"> Звичайна вода</label>
        </div>

        <div class="form-group">
            <label class="main-label" for="question_2">2. Скільки чашок улюбленого напою ви випиваєте за день?</label>
            <select id="question_2" name="question_2">
                <option value="1 чашка зранку">1 чашка зранку</option>
                <option value="2–3 чашки протягом дня">2–3 чашки протягом дня</option>
                <option value="4 і більше чашок">4 і більше чашок</option>
                <option value="П'ю не щодня">П'ю не щодня</option>
            </select>
        </div>

        <div class="form-group options-group">
            <label class="main-label">3. Що зазвичай додаєте до напою? (можна обрати кілька)</label>
            <label><input type="checkbox" name="question_3[]" value="Молоко або вершки"> Молоко або вершки</label>
            <label><input type="checkbox" name="question_3[]" value="Цукор"> Цукор</label>
            <label><input type="checkbox" name="question_3[]" value="Сироп або корицю"> Сироп або корицю</label>
            <label><input type="checkbox" name="question_3[]" value="Лимон або мед"> Лимон або мед</label>
        </div>

        <div class="form-group">
            <label class="main-label" for="question_4">4. Ваша улюблена кав'ярня або заклад у місті:</label>
            <textarea id="question_4" name="question_4" rows="3" required placeholder="Напишіть назву..."></textarea>
        </div>

        <button type="submit">Надіслати відповіді</button>
    </form>
</div>

<script>
$(document).ready(function() {
    // Перехоплюємо подію відправки форми
    $("#coffee-form").on("submit", function(event) {
        // 1. Зупиняємо стандартне перезавантаження сторінки браузером!
        event.preventDefault();

        // 2. Збираємо всі поля форми у рядок даних за допомогою .serialize()
        var formData = $(this).serialize();

        // 3. Відправляємо асинхронний POST-запит за допомогою jQuery $.ajax()
        $.ajax({
            url: "submit_survey.php",
            type: "POST",
            data: formData,
            success: function(response) {
                // Вставляємо відповідь сервера у зелений блок і плавно показуємо його
                $("#ajax-response").html(response).fadeIn();
                // Очищаємо поля форми після успішної відправки
                $("#coffee-form")[0].reset();
            },
            error: function() {
                alert("Помилка при відправці даних на сервер.");
            }
        });
    });
});
</script>

</body>
</html>