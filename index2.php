<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        h3{
            color : #f5824ce3;
            font-size: large;
        }
        div{
            background-color: aquamarine;
            width: 400px;
            
        }
        body{
            display: flex;
            flex-wrap: wrap; 
        }
    </style>
</head>
<body>
    <div>
    <h1>Programación Web</h1>
    <h2>Unidad 1</h2>
    </div>
    <div>
    <h3>Lista ordenada</h3>
    <ol>
        <li>
            <!--Relativo al documento-->
            <a href="unidad1/tema1.html">Tema 1</a>   <li>
        <li>
            <a href="unidad1/tema2.html">Tema 2</a>   </li>            
        <li>
            <a href="unidad1/tema3.html">Tema 3</a>   </li>
        <li>
            <a href="unidad1/tema4.html">Tema 4</a>   </li>
    </ol>
    </div>
    <div>
    <h3>Lista NO ordenada</h3>
    <ul>
        <li>
            <!--Relativo al documento-->
            <a href="unidad1/tema1.html">Tema 1</a>   <li>
        <li>
            <a href="unidad1/tema2.html">Tema 2</a>   </li>            
        <li>
            <a href="unidad1/tema3.html">Tema 3</a>   </li>
        <li>
            <a href="unidad1/tema4.html">Tema 4</a>   </li>
    </ul>
    </div>
    <div>
    <h3>JavaScritp</h3>

    <label for="">Numero 1:</label>
    <input type="text"  id="num1">
    <br>
     <label for="">Numero 2:</label>
    <input type="text"  id="num2">
    <button onclick="ver()">ver</button>
    <br>
    
    <script>
        function ver(){
            num1=document.getElementById("num1");
            num2=document.getElementById("num2");
            alert("La suma es: " + (parseInt(num1.value) + parseInt(num2.value)));
        } 
    </script>
</div>
<div>
<h3>Lenguaje de PHP</h3>
<?php

  echo "<h1>Ejemplo de texto con PHP</h1>"; //sustiituto de  HTML

?>
</div>
</body>

</html>