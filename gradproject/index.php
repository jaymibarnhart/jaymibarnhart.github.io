<!DOCTYPE html>
<html lang="en">

<!--
Name: Jaymi Barnhart
Date: December 6th, 2026
Course: ISLT 7355 
Description: index/home
-->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="index.css">
    <link rel="shortcut icon" type="images/icon.png" href="icons8-maracas-48.png">
        <!-- Custom font used here -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">
</head>

<body>
<?php include 'header.php'; ?>
        <h1>Home Page</h1>
 

    <main>
        <section id="hero">
            <h2>Welcome to the World of Spanish Speaking Countries!
                Hurry and dive in to explore unique traditions, rich culture, and delicious food!</h2>
            <p>There are 21 Spanish speaking countries in the world. Many people may think that all Spanish countries are the same but they are very mistaken. Each country has its own unique traditions, history, food, music, and culture! Within this website students will be able to research and learn all about the differences that each country brings to the world. You’ll be able to dive deeper in your learning by watching short videos, looking at pictures, drooling at delicious recipes, listening to music, and more! I hope that through your research you’ll be able to share with others not only what you’ve learned but how it’s changed your perspective of the world!</p>
            <a href="#" class="hero-btn">Click Me</a>

           <figure class="table-figure">
    <figcaption>Figure 1: Largest Spanish-Speaking Cities by Population</figcaption>

    <table class="cities-table">
        <caption class="sr-only">Population data for the top four Spanish-speaking cities: Mexico City, Buenos Aires, Lima, and Bogotá.</caption>

        <thead>
            <tr>
                <th scope="col">Top Spanish Speaking Cities</th>
                <th scope="col">Population</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Mexico City</td>
                <td>22 Million</td>
            </tr>
            <tr>
                <td>Buenos Aires</td>
                <td>16 Million</td>
            </tr>
            <tr>
                <td>Lima</td>
                <td>11 Million</td>
            </tr>
            <tr>
                <td>Bogotá</td>
                <td>10 Million</td>
            </tr>
        </tbody>

        <tfoot>
            <tr>
                <td>Top 4 Cities</td>
                <td>59 Million</td>
            </tr>
        </tfoot>
    </table>
</figure>
        </section>

        <blockquote>
           “El que lee mucho y anda mucho, ve mucho y sabe mucho” - Miguel de Cervantes
        </blockquote>
    </main>
<!-- Footer with Red Background Image -->
    <?php include 'footer.php'; ?>

</body>
</html>