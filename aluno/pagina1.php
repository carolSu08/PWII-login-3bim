<?php
session_start();

//criacao de uma sessao 
$_SESSION['nome'] = "Caroline Suzart";

header("location:pagina2.php");
