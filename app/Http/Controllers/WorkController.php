<?php

namespace App\Http\Controllers;
use App\Models\Products6;

class WorkController extends Controller
{
    public function work() {

        // 1 задание

        $arr_rand = [];

        for ($i = 0; $i < 10; $i++)
            {
                array_push($arr_rand, rand(-10, 10));
            }

        echo "<h2>Вывод массива: </h2><h2>";
        foreach ($arr_rand as $index => $value) 
            { 
                if($value >= 0)
                    {
                        echo "<span>$value</span>, ";
                    }
                else
                    {
                        echo "<span style=\"color: red;\">$value</span>, ";
                    }
            }
        echo "</h2>";

        // 2 задание

       function numToWord(int $num): string {
        $units = array(
            "", "один", "два", "три", "четыре", "пять", "шесть", "семь", "восемь", "девять"
        );

        $teens = array(
            "", "одиннадцать", "двенадцать", "тринадцать", "четырнадцать", "пятнадцать", "шестнадцать", "семнадцать", "восемнадцать", "девятнадцать"
        );

        $tens = array(
            "", "десять", "двадцать", "тридцать", "сорок", "пятьдесят", "шестьдесят", "семьдесят", "восемьдесят", "девяносто"
        );

        $hundreds = array(
            "", "сто", "двести", "триста", "четыреста", "пятьсот", "шестьсот", "семьсот", "восемьсот", "девятьсот"
        );

        $thousands = array(
            "", "одна тысяча", "две тысячи", "три тысячи", "четыре тысячи", "пять тысяч", "шесть тысяч", "семь тысяч", "восемь тысяч", "девять тысяч"
        );

        if ($num == 0) {
            return "ноль";
        }

        $result = "";

        // Тысячи
        $thousands_digit = (int)($num / 1000);
        if ($thousands_digit > 0) {
            $result .= $thousands[$thousands_digit] . " ";
            $num %= 1000;
        }

        // Сотни
        $hundreds_digit = (int)($num / 100);
        if ($hundreds_digit > 0) {
            $result .= $hundreds[$hundreds_digit] . " ";
            $num %= 100;
        }

        // Десятки и единицы
        if ($num >= 11 && $num <= 19) {
            $result .= $teens[$num - 10];
        } else {
            $tens_digit = (int)($num / 10);
            if ($tens_digit > 0) {
                $result .= $tens[$tens_digit] . " ";
                $num %= 10;
            }
            if ($num > 0) {
                $result .= $units[$num];
            }
        }

        return trim($result);
        }

        // Пример использования
        $num = rand(0, 9999);
        $word = numToWord($num);

        echo "<h2>Конвертирование: </h2>";
        echo "<h2>$num - $word</h2>";

        // Задание 3

        function generateRandomDiv(int $count): void {
        if ($count <= 0) {
            return; // Базовый случай: прекращаем рекурсию, если count <= 0
        }

        //min и max значения координат
        $min_coord = 250;
        $max_coord = 400;

        // Генерируем случайные координаты x и y
        $x = rand(0, $max_coord);
        $y = rand($min_coord, $max_coord);

        // Генерируем случайный цвет
        $randomColor = '#' . str_pad(dechex(rand(0x000000, 0xFFFFFF)), 6, 0, STR_PAD_LEFT);


        // Создаем div с заданными стилями (случайные координаты и цвет)
        echo "<div style='position: absolute; left: {$x}px; top: {$y}px; width: 50px; height: 50px; background-color: {$randomColor};'></div>";

        // Рекурсивный вызов функции для создания следующего div.  
        generateRandomDiv($count - 1);
        }

        echo "<h2>Случайные div:</h2>";
        generateRandomDiv(10);

        // Задание 4

        $products = Products6::all(); // Получаем продукт по ID или возвращаем 404

        echo '<br><br><br><br><br><br><br><br><br><br><br><br>';
        echo "<h2>Список товаров:</h2>";
        echo "<style>
             .products-wrapper {
                display: flex; /* Или grid, в зависимости от желаемого макета */
                flex-wrap: wrap; /* Чтобы продукты переносились на новую строку */
                gap: 20px; /* Отступ между продуктами */
            }

            .products-container {
                border: 1px solid #ccc;
                padding: 20px;
                width: 300px; /* Пример, настройте по своему усмотрению */
                box-sizing: border-box; /* Включает padding и border в ширину */
                position: relative; 
            }

            .buy-button {
                background-color: navy;
                color: white;
                padding-top: 10px;
                padding-bottom: 10px;
                text-align: center;
                text-decoration: none;
                position: absolute;  
                bottom: 0;  
                left: 0;  
                width: 100%;  
                height: 30px;
            }
        </style>";
        echo '<div class="products-wrapper">'; // Открываем обертку

        for ($i = 0; $i < count($products); $i++) {
            $product = $products[$i];

            echo '<div class="products-container">';
            echo '<img width="270px" height="270px" src="' . htmlspecialchars($product->url) . '">';
            echo '<h1>' . htmlspecialchars($product->name) . '</h1>';
            echo '<p>Цена: ' . htmlspecialchars($product->price) . '</p>';
            echo '<br><br><a href="#" class="buy-button">Купить</a>'; 
            echo '</div>';
        }

        echo '</div>'; // Закрываем обертку

    }
}
