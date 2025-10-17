<?PHP
if (!isset($_SESSION)) {
	session_start(); 
}
 
$tam_pag = $_SESSION["tam_pag"];
$fondomenu = $_SESSION["fondomenu"];
$sombramenu = $_SESSION["sombramenu"];
$letramenu = $_SESSION["letramenu"];
$tamletrastablas = $_SESSION["tam_letras_tablas"]; 
$tamletrasmenu = $_SESSION["tam_letras_menu"]; 

$r=(1/3)*$tam_pag;
$r=$r.'px';
?>
<style type="text/css">
<!--
	#menu-altern{
		width: <?PHP echo $tam_pag; ?>; /*Ancho del menú :  El número de pestañas principales por el ancho que le demos a cada una(585px) MÁS LOS BORDES (que son 4 de 1px)*/
		height:30px; /*Altura del menú*/
		box-shadow: 1px 2px 3px rgba(0,0,0,.3); /*La sombra del menú*/
		border-radius:4px; /*Bordes redondeados al menú*/
		font-family:Arial;/*La tipografía del texto*/
		font-size: 12px; 
		color: <?PHP echo $letramenu; ?>; 
		font-weight: bold; 
		z-index:999;/*Para que sobresalga por encima de cualquier otro elemento de la página*/
		text-align:center;/*Para que los links estén centrados*/
		}

	#menu-altern ul {z-index:999;
		}
		/*Anchura y altura de cada link*/

	#menu-altern ul li{
		list-style: none; /*Para quitar la viñeta*/
		display:inline;/*Con el menú finalizado podríamos eliminarlo, pero durante la realización sirvió para que los enlaces fueran uno tras otro en vez de en columnas*/
		float: left;/*Indispensable, para que se agrupen de derecha a izda*/
		width: <?php echo $r;?>;/*ancho*/
		height:30px; /*la misma que la del menu*/
		line-height:30px;/*El mismo valor que la altura, para que aparezca centrado verticalmente*/
		background: <?PHP echo $fondomenu;?>;/*Fondo  #D9EC94*/
		cursor: pointer;/*Forma del ratón*/
		border-right: 1px solid #999;/*Borde derecho*/
		}

	#menu-altern ul li:first-child{ /*El primer elemento li de una lista- :  Esto es lo que nos dará problemas con los bordes redondeados*/
		margin-left: -40px;	/*Corregimos posición del menú- : El menú venía inicialmente con un margen izquierdo de 40px, lo que lo desencuadraba todo*/
		border-bottom-left-radius: 4px;/*bordes redondeados izquierdos*/
		border-top-left-radius: 4px;
		}

	#menu-altern ul li:first-child a{/*Los bordes del enlace del li anterior : Si este mantuviera bordes cuadrados, no dejaría que se vieran los redondeados*/
		border-bottom-left-radius: 4px;
		border-top-left-radius: 4px;
		}
	#menu-altern ul li:last-child, #menu-altern ul li:last-child a{/*Los dos pasos anteriores, pero para el último elemento de una lista*/
		border-bottom-right-radius: 4px;
		border-top-right-radius: 4px;
		border-right: 0px;/*hacemos que el último elemento no tenga borde derecho*/
		}
	#menu-altern .flechaabajo{/*Elemento con forma de flecha jugando con los bordes. Por ahora nos tocará ponerla a mano, ya que no me he parado a desarrollar una función Javascript para insertarla después del texto de cada elemento con clase "expandible"*/
		display: inline-block;/*Para que se muestre de forma similar a un carácter*/
		position: relative; /*Nos permite fijar una posición desde la que debiera ser suya original. Además lo anterior se consigue junto con esto*/
		/*Posición de la flecha*/
		top: -1px;
		left: 10px;
		/*Bordes que le dan esa forma*/
		border-left: 6px solid transparent;
		border-top: 6px solid #333333;
		border-right: 6px solid transparent;
		border-bottom:0;
		}
	
	#menu-altern ul li a {/*Los enlaces dentro de la lista principal*/
		display: block;/* Para que mantengan la altura y el ancho de la lista*/
		text-decoration: none;/*Para que no nos lo subraye ni nada por el estilo*/
		font-family:"Ubuntu",Trebuchet, Arial, Helvetica, sans-serif;/*La tipografía del texto*/
		font-size:<?PHP echo $tamletrasmenu; ?>;  /* ------- LETRA MENU ------------*/
		color: <?PHP echo $letramenu; ?>; 
		position: relative;/*es prescindible, pero me gusta tenerlo ahí por si después tengo que posicionarlo*/
		}
		/*Sublista (submenú)*/
	#menu-altern ul li ul{/*La lista anidada*/
		/*No es imprescindible, pero mejor asegurarse de que no nos aparecen sombras raras*/
		box-shadow: none;
		border-radius:0px;
		/*Corregimos la posición*/
		position: relative;
		left: -40px;/*corrección de la posición*/
		width:117px;/*Anchura : la misma que la del link y el resto de cosas de antes*/
		display:none;/*Que no aparezca por defecto*/
		z-index:999;/*Que aparezca encima de todo*/
		}
	#menu-altern ul li ul li{/*Sub-botones*/
		display:block;
		height:20px; 
		line-height:20px;
		width:<?php echo $r;?>;/*Anchura : la misma que la del link y el resto de cosas de antes*/
		box-shadow: 2px 2px 1px rgba(0,0,0,.3);/*Para que haga el efecto de sombra de toda la lista*/
		float:none;/*Era importante mientras lo desarrollé para que no sigan flotando a la izda. Ahora es prescindible*/
		position:relative;
		background:<?PHP echo $fondomenu;?>;/*Color de fondo*/
		z-index:999;/* Que aparezca encima de todo*/
		}
	#menu-altern ul li ul li a{
		font-family:"Ubuntu",Trebuchet, Arial, Helvetica, sans-serif;/*La tipografía del texto*/
		font-size: <?PHP echo $tamletrasmenu; ?>; /* ------- LETRA SUBMENU ------------*/
		color: <?PHP echo $letramenu; ?>; 
		border:0px;/*Eliminamos el borde derecho que teníamos puesto*/
		}
	#menu-altern ul li ul li:first-child, #menu-altern ul li ul li:first-child a{	/*Para que no sea afectado por la primera corrección*/
		margin-left:0px;
		border-radius:0px;
		}
	#menu-altern ul li ul li:last-child{/*Estilismo para dar borde redondeado al final de la lista*/
		border-radius:0px;
		border-bottom-right-radius: 4px;
		border-bottom-left-radius: 4px;
		border-right:1px solid #999;/*Para poner el borde que quitamos al ul li:last-child*/
		}
	#menu-altern ul li ul li:last-child a{
		border-radius:0px;
		border-bottom-right-radius: 4px;
		border-bottom-left-radius: 4px;
		}
	/*Estilos página(s) destacadas*/
	#menu-altern ul li.destacada, #menu-altern ul li.destacada ul li{
		width: 35px;/*ancho*/
		background:#FF0202;
		}
	/*Efectos hover (cuando pasas el ratón por encima) meramente estilísticos*/
	#menu-altern ul li.destacada:hover, #menu-altern ul li.destacada ul li:hover{
		width: 35px;/*ancho*/
		background:#FF9900;
		}

	#menu-altern ul li:hover{
		background:<?PHP echo $sombramenu; ?>;
		}

a:hover{text-decoration:none;} 
a{text-decoration:none;} 
a{color:<?PHP echo $letramenu;?>;} 
		
-->
</style>
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript">
$(document).ready(function() {
   // Muestra y oculta los menús
   $('#menu-altern ul li:has(ul)').hover( //función al pasar el ratón por encima de un "li" que tiene una "ul"
      function(e) //Primera función-->ratón por encima
      {
         $(this).find('ul').fadeIn();
      },
      function(e) //Cuando el ratón deja de estar encima.
      {
         $(this).find('ul').fadeOut();
      }
   );
});
</script>