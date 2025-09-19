<?php

require 'Aluno.class.php';
$aluno = new Aluno();

$con = $aluno->conectar();

if( $con ){
    $al = $aluno->consulta("carol@gmail.com");
    if( !$al ){
        $aluno->cadastrar(4368, "Quiteria", "carol@gmail.com", "000.111.222-33");
    }else{
        echo"<script>alert('Esse aluno ja esta cadastrado!!')</script>";
    } 
}else{
    echo"<script>alert('Sem conexao com o banco. Tente mais tarde!')</script>";
}
