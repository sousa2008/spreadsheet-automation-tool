<?php
session_start();        // carrega sessão atual
session_destroy();      // destrói a sessão atual
header('Location: login.php');  //redireciona para a tela de login
exit;                   //encerra o carregamento desse script