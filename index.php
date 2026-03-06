<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
<?php
    $server = "localhost";
    $user = "root";
    $password = "";
    $database = "zgloszenia";

    $connection = mysqli_connect($server, $user, $password, $database);
   
?>
    <header class="header"><h1>Zgłoszenia wydarzeń</h1></header>
    <div class="lewy">
        <form action="" method="post">
        <h2>Personel</h2>
        <input type="checkbox" name="checkbox_1" id="checkbox_1">
        <label for="checkbox_1">Policjant</label>
          <input type="checkbox" name="checkbox_2" id="checkbox_2">
          <label for="checkbox_2">Ratownik</label>
          <button class="lewy-btn">Przypisz</button>
          </form>
         <h3>Wybrane opcje ratownik</h3> 
            <table> 
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Imię</th>
                        <th>Nazwisko</th>
                    </tr>
                </thead>
                <tbody>
                        <?php
         if (isset($_POST['checkbox_1'])) {

    $b = mysqli_query($connection, "SELECT id, imie, nazwisko FROM personel WHERE status='policjant'"); 

    while ($t = mysqli_fetch_row($b)) {
        echo "<tr><td>$t[0]</td><td>$t[1]</td><td>$t[2]</td></tr>";
    }
}

if (isset($_POST['checkbox_2'])) {

    $c = mysqli_query($connection, "SELECT id, imie, nazwisko FROM personel WHERE status='ratownik'");

    while ($t = mysqli_fetch_row($c)) { //mysqli_fetch_row() - функция которая извлекает строку результата в виде массива, и возвращает его. Если нет больше строк, то возвращает false
        echo "<tr><td>$t[0]</td><td>$t[1]</td><td>$t[2]</td></tr>";
    }
}
            ?>
                    </tbody>
            </table>
    </div>
    <div class="prawy">
        <h2>Nowe zgłoszenie</h2>
        <ol>
            <?php
    $q = mysqli_query($connection,"SELECT * FROM personel");

    while($t = mysqli_fetch_row($q))       //это цикл который выполняет код пока условие истинно / будет работать сколько есть строк
        
    echo "<li>$t[0] $t[1]</li>";

    

    ?>
        </ol>
        <form action="" method="post">
        <label for="inputd">Wybierz osobe do przypisania:</label>
        <input type="text" id="inputd" name="inputd" >
        <button class="prawy-btn" >Przypisz</button>
    </div>
    <footer class="footer"> <p>strone wykonal : Kinkonslol</p></footer>
   
</body>
</html>