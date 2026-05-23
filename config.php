<?php
	/*PARÁMETROS DE CONEXIÓN ENTRE PHP Y MYSQL*/
	$server = "ftpupload.net";
	$user	= "if0_41995128";
	$pass	= "dXBCDwL8ZQx";
	$bd		= "if0_41995128_crud1";

	/* CADENA DE CONEXIÓN ENTRE PHP Y MSQL */
	$link = mysqli_connect($server, $user, $pass, $bd);

	/* VERIFICAR LA CONEXIÓN CORRECTA */
	if($link === false)
		die("ERROR: No se puede establecer la conexión a la BD" . mysqli_connect());

	else
		print("conexión correcta");
?>