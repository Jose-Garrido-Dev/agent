<?php 
		include($_SERVER['DOCUMENT_ROOT']."/config_omega.php");
		include '../functions/testing.php';
		 
        $data['estado']='0';
		write_log('Valida RUT');
		$rutV = $_POST['rut'];
		write_log("RUT:{$rutV}");
		$rutV = str_replace(".", "", $rutV);
		$rutV = str_replace("-", "", $rutV);

		$dv = substr($rutV, -1);
        $numero = substr($rutV, 0, strlen($rutV) - 1);
           
        if (is_numeric($numero)) 
		{	
			$i = 2;
			$suma = 0;

			foreach (array_reverse(str_split($numero)) as $v) 
			{
				if ($i == 8) {
					$i = 2;
				}
				$suma += $v * $i;
				++$i;
			}

			$dvr = 11 - ($suma % 11);
			if ($dvr == 11) {
				$dvr = 0;
			}
			if ($dvr == 10) {
				$dvr = 'K';
			}

			if ($dvr == strtoupper($dv)) 
			{
				$data['estado']='1';
				$data['rut']=$numero.'-'.$dv;
				write_log("El RUT ingresado ES válido");	
			} 
			else 
			{
			   $data['estado']='0';	
			   $data['info']='¡El RUT ingresado no es válido!';	
			   write_log("El RUT ingresado NO es válido");
			}
		}
		else
		{	
		   write_log("El RUT ingresado NO es válido");	
		   $data['estado']='0';
		   $data['info']='¡El RUT ingresado no es válido!';	
		}


write_log(print_r($data,1));

header('Content-type: application/json');
echo json_encode($data);
?>