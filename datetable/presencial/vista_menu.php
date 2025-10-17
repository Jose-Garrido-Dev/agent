<?php

include('../config_sisma.php');

 if(isset($_GET["id_modulo"])){
	 $modulo = $_GET["id_modulo"];
     $texto = "SELECT DISTINCT origen, destino FROM omega.p_sn_menu WHERE nivel = 1 AND Idmodulo='".$modulo."' ORDER BY orden";
     $result = mysqli_query($link, $texto);
    
     while ($fila = mysqli_fetch_assoc($result)) {
        $a[] = $fila['destino'];
        $padre = $fila['destino'];
            
        $texto1 = "SELECT nombre, tipo FROM omega.p_sn_textos WHERE id ='".$padre."' AND Idmodulo='".$modulo."' ";
        $result1 = mysqli_query($link, $texto1);
        $fila1 = mysqli_fetch_assoc($result1);
        $nodo = $fila1['nombre'];
        $nodo_tipo = $fila1['tipo'];	
    
        //crea documento
        $dom = new DOMDocument('1.0', 'utf-8');
        //<ol>
    
        $ul_lvl1 = $dom->createElement('ul');
        $ul_lvl1->setAttribute('class','nav-list');
        $dom->appendChild($ul_lvl1);
        $li = $dom->createElement('li');
        $ul_lvl1->appendChild($li);
    
        $span = $dom->createElement('span');
        $li->appendChild($span);
    
        
        $i_nodo = $dom->createElement('i'," ");
        $i_nodo->setAttribute('class','tree-toggler pr-2 far fa-minus-square');
        $span->appendChild($i_nodo);
        //label
        if($nodo_tipo == 2){
            $text_tipo2 = "SELECT nombre FROM omega.p_sn_validacion WHERE id ='".$nodo."' AND Idmodulo='".$modulo."' ";
            $result_tipo2 = mysqli_query($link, $text_tipo2);
            $fila_text = mysqli_fetch_assoc($result_tipo2);
            $nombre_val = $fila_text['nombre'];
            $label = $dom->createElement('a', $nombre_val);
    
            $img = $dom->createElement('img');
            $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/touch.png");
            $img->setAttribute("style","max-width: 33px;min-width: 30px;padding-bottom: 0.3em;");
            $span->appendChild($img);	
        }else{
            $label = $dom->createElement('a',$nodo);
        }
        $label->setAttribute("class","text_menu nav-header op2");
        $label->setAttribute("href","#$padre");
        $label->setAttribute("value","$nodo_tipo");
        $li->appendChild($label);
    
        //SEGUNDO NIVEL
        $longitud = count($a);
        foreach ($a as $parent) {
            unset($a);
            $texto2 = "SELECT origen, destino FROM omega.p_sn_menu WHERE origen='".$parent."' AND Idmodulo='".$modulo."' ";
            $result2 = mysqli_query($link, $texto2);		
            while($fila2=mysqli_fetch_assoc($result2)){ 
                $dest = $fila2['destino'];
                $dest_hijo[] = $fila2['destino'];
    
                $texto4 = "SELECT id, nombre, tipo FROM omega.p_sn_textos WHERE id ='".$dest."' AND Idmodulo='".$modulo."' ";
                $result4 = mysqli_query($link, $texto4);
                $fila4 = mysqli_fetch_assoc($result4);
                $nodo_hijo = $fila4['nombre'];
                $tipo_nodo_hijo = $fila4['tipo'];
                $id = $fila4['id'];
    
                $ul_lvl2 = $dom->createElement('ul');
                $ul_lvl2->setAttribute('class','nav-list tree');
                $li->appendChild($ul_lvl2);
                $li2 = $dom->createElement('li');
                $ul_lvl2->appendChild($li2);
    
                $span2 = $dom->createElement('span');
                $li2->appendChild($span2);
                
                $i_nodo2 = $dom->createElement('i'," ");
                if($dest){
                    $contar = "SELECT COUNT(origen) as contar FROM omega.p_sn_menu WHERE origen ='".$dest."' AND Idmodulo='".$modulo."' ";
                    $contar_result = mysqli_query($link,$contar);
                    $contar_row=mysqli_fetch_assoc($contar_result);
                    $cal = $contar_row['contar'];
    
                    if($cal >= 1){					
                        $i_nodo2->setAttribute('class','tree-toggler pr-2 far');
                    }else{
                        $i_nodo2->setAttribute('style','padding-left: 1.44rem;');
                    }				
                }else{
                    $i_nodo2 = $dom->createElement('i'," ");
                    $span2->appendChild($i_nodo2);	
                }
                $span2->appendChild($i_nodo2);	
                //label			
                if($tipo_nodo_hijo == 1){
                    $label2 = $dom->createElement('a',$nodo_hijo);
                    $label2->setAttribute("href","#$id");
                    $label2->setAttribute("value","$tipo_nodo_hijo");
                    $label2->setAttribute("class","text_menu nav-header op2");
                    $li2->appendChild($label2);
                }elseif($tipo_nodo_hijo == 2){
                    $text2_tipo2 = "SELECT nombre FROM omega.p_sn_validacion WHERE id ='".$nodo_hijo."' AND Idmodulo='".$modulo."' ";
                    $result2_tipo2 = mysqli_query($link, $text2_tipo2);
                    $fila_text2 = mysqli_fetch_assoc($result2_tipo2);
                    $nombre_val2 = $fila_text2['nombre'];
                    $label2 = $dom->createElement('a',$nombre_val2);
                    $label2->setAttribute("value","$tipo_nodo_hijo");
                    $label2->setAttribute("href","#$id");
                    $label2->setAttribute("class","text_menu nav-header op");
                    $li2->appendChild($label2);
                    $img = $dom->createElement('img');
                    $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/touch.png");
                    $img->setAttribute("style","max-width: 33px;min-width: 30px;padding-bottom: 0.3em;");
                    $span2->appendChild($img);	
                }elseif($tipo_nodo_hijo == 3){
                    $text2_tipo3 = "SELECT name FROM sisma.queues WHERE id ='".$nodo_hijo."' ";
                    $result2_tipo3 = mysqli_query($link, $text2_tipo3);
                    $fila2_tipo3 = mysqli_fetch_assoc($result2_tipo3);
                    $nombre2_tipo3 = $fila2_tipo3['name'];
    
                    $label2 = $dom->createElement('a',$nombre2_tipo3);
                    $label2->setAttribute("href","#$id");
                    $label2->setAttribute("value","$tipo_nodo_hijo");
                    $label2->setAttribute("class","text_menu nav-header op");
                    $li2->appendChild($label2);
                    
                    $img = $dom->createElement('img');
                    $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/cola_icon.jpg");
                    $img->setAttribute("style","max-width: 30px;min-width: 27px;padding-bottom: 0.3em; padding-right: 0.3em;");
                    $span2->appendChild($img);
                }elseif($tipo_nodo_hijo == 4){
                    $label2 = $dom->createElement('a',$nodo_hijo);
                    $label2->setAttribute("href","#$id");
                    $label2->setAttribute("value","$tipo_nodo_hijo");
                    $label2->setAttribute("class","text_menu nav-header");
                    $li2->appendChild($label2);
                }elseif($tipo_nodo_hijo == 5){
                    $texto2_tipo5 = "SELECT nombre FROM omega.p_sn_webservice WHERE id='".$nodo_hijo."' AND Idmodulo='".$modulo."' ";
                    $result2_tipo5 = mysqli_query($link, $texto2_tipo5);
                    $fila2_tipo5 = mysqli_fetch_assoc($result2_tipo5);
                    $nombre2_tipo5 = $fila2_tipo5['nombre'];
                    $label2 = $dom->createElement('a',$nombre2_tipo5);
                    $label2->setAttribute("href","#$id");
                    $label2->setAttribute("value","$tipo_nodo_hijo");
                    $label2->setAttribute("class","text_menu nav-header op3");
                    $li2->appendChild($label2);
                    $img = $dom->createElement('img');
                    $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/settings.png");
                    $img->setAttribute("style","max-width: 27px;min-width: 24px;padding-bottom: 0.3em; padding-right: 0.3em;");
                    $span2->appendChild($img);
                }
    
                //TERCER NIVEL
                foreach($dest_hijo as $segundo_hijo){
                    unset($dest_hijo);
                    $texto3 = "SELECT destino FROM omega.p_sn_menu WHERE origen='".$segundo_hijo."' AND Idmodulo='".$modulo."' ";
                    $result3 = mysqli_query($link, $texto3);
                    while($fila3 = mysqli_fetch_assoc($result3)){
                        $destino_hijo = $fila3['destino'];
                        $dest_tercer_hijo[] = $fila3['destino'];
                        
                        $texto5 = "SELECT id, nombre, tipo FROM omega.p_sn_textos WHERE id ='".$destino_hijo."' AND Idmodulo='".$modulo."' ";
                        $result5 = mysqli_query($link, $texto5);
                        $fila5 = mysqli_fetch_assoc($result5);
                        $nodo_segundo_hijo = $fila5['nombre'];
                        $tipo_nodo_segundo_hijo = $fila5['tipo'];
                        $id1 = $fila5['id'];
    
                        $ul_lvl3 = $dom->createElement('ul');
                        $ul_lvl3->setAttribute('class','nav-list tree');
                        $li2->appendChild($ul_lvl3);
                        $li3 = $dom->createElement('li');
                        $ul_lvl3->appendChild($li3);
                        
                        $span3 = $dom->createElement('span');
                        $li3->appendChild($span3);
                    
                        $contar2 = "SELECT COUNT(origen) as contar FROM omega.p_sn_menu WHERE origen ='".$destino_hijo."' AND Idmodulo='".$modulo."' ";
                        $contar2_result = mysqli_query($link,$contar2);
                        $contar2_row=mysqli_fetch_assoc($contar2_result);
                        $cal2 = $contar2_row['contar'];
    
                        $i_nodo3 = $dom->createElement('i'," ");
                        if($cal2 >= 1){
                            $i_nodo3->setAttribute('class','tree-toggler pr-2 far');
                        }else{
                            $i_nodo3->setAttribute('style','padding-left: 1.44rem;');
                        }
                        $span3->appendChild($i_nodo3);
    
                        //label					
                        if($tipo_nodo_segundo_hijo == 1){
                            $label3 = $dom->createElement('a',$nodo_segundo_hijo);
                            $label3->setAttribute("href","#$id1");
                            $label3->setAttribute("value","$tipo_nodo_segundo_hijo");
                            $label3->setAttribute("class","text_menu nav-header op2");
                            $li3->appendChild($label3);
                        }elseif($tipo_nodo_segundo_hijo == 2){
                            $text3_tipo2 = "SELECT nombre FROM omega.p_sn_validacion WHERE id ='".$nodo_segundo_hijo."' AND Idmodulo='".$modulo."' ";
                            $result3_tipo2 = mysqli_query($link, $text3_tipo2);
                            $fila_text3 = mysqli_fetch_assoc($result3_tipo2);
                            $nombre_val3 = $fila_text3['nombre'];
                            $label3 = $dom->createElement('a',$nombre_val3);
                            $label3->setAttribute("value","$tipo_nodo_segundo_hijo");
                            $label3->setAttribute("href","#$id1");
                            $label3->setAttribute("class","text_menu nav-header op");
                            $li3->appendChild($label3);
    
                            $img = $dom->createElement('img');
                            $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/touch.png");
                            $img->setAttribute("style","max-width: 33px;min-width: 30px;padding-bottom: 0.3em;");
                            $span3->appendChild($img);
                        }elseif($tipo_nodo_segundo_hijo == 3){
                            $text3_tipo3 = "SELECT name FROM sisma.queues WHERE id ='".$nodo_segundo_hijo."' ";
                            $result3_tipo3 = mysqli_query($link, $text3_tipo3);
                            $fila3_tipo3 = mysqli_fetch_assoc($result3_tipo3);
                            $nombre3_tipo3 = $fila3_tipo3['name'];
                            
                            $label3 = $dom->createElement('a',$nombre3_tipo3);
                            $label3->setAttribute("href","#$id1");
                            $label3->setAttribute("value","$tipo_nodo_segundo_hijo");
                            $label3->setAttribute("class","text_menu nav-header op");
                            $li3->appendChild($label3);
                            $img = $dom->createElement('img');
                            $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/cola_icon.jpg");
                            $img->setAttribute("style","max-width: 30px;min-width: 27px;padding-bottom: 0.3em; padding-right: 0.3em;");
                            $span3->appendChild($img);	
                        }elseif($tipo_nodo_segundo_hijo == 4){
                            $label3 = $dom->createElement('a',$nodo_segundo_hijo);
                            $label3->setAttribute("href","#$id1");
                            $label3->setAttribute("value","$tipo_nodo_segundo_hijo");
                            $label3->setAttribute("class","text_menu nav-header");
                            $li3->appendChild($label3);
                        }elseif($tipo_nodo_segundo_hijo == 5){
                            $texto3_tipo5 = "SELECT nombre FROM omega.p_sn_webservice WHERE id='".$nodo_segundo_hijo."' AND Idmodulo='".$modulo."' ";
                            $result3_tipo5 = mysqli_query($link, $texto3_tipo5);
                            $fila3_tipo5 = mysqli_fetch_assoc($result3_tipo5);
                            $nombre3_tipo5 = $fila3_tipo5['nombre'];
    
                            $label3 = $dom->createElement('a',$nombre3_tipo5);
                            $label3->setAttribute("href","#$id1");
                            $label3->setAttribute("value","$tipo_nodo_segundo_hijo");
                            $label3->setAttribute("class","text_menu nav-header op3");
                            $li3->appendChild($label3);
                            $img = $dom->createElement('img');
                            $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/settings.png");
                            $img->setAttribute("style","max-width: 27px;min-width: 24px;padding-bottom: 0.3em; padding-right: 0.3em;");
                            $span3->appendChild($img);
                        }
    
                        //CUARTO NIVEL
                        foreach($dest_tercer_hijo as $tercer_hijo){
                            unset($dest_tercer_hijo);
                            $texto6 = "SELECT destino FROM omega.p_sn_menu WHERE origen='".$tercer_hijo."' AND Idmodulo='".$modulo."' ";
                            $result6 = mysqli_query($link, $texto6);
                            if(mysqli_num_rows($result6) > 0){
                                while($fila6 = mysqli_fetch_assoc($result6)){
                                    $destino_cuarto_hijo = $fila6['destino'];
                                    $dest_cuarto_hijo[] = $fila6['destino'];
                                    $texto7 = "SELECT id, nombre, tipo FROM omega.p_sn_textos WHERE id ='".$destino_cuarto_hijo."' AND Idmodulo='".$modulo."' ";
                                    $result7 = mysqli_query($link, $texto7);
                                    $fila7 = mysqli_fetch_assoc($result7);
                                    $nodo_tercer_hijo = $fila7['nombre'];
                                    $tipo_nodo_tercer_hijo = $fila7['tipo'];
                                    $id2 = $fila7['id'];
    
                                    $ul_lvl4 = $dom->createElement('ul');
                                    $ul_lvl4->setAttribute('class','nav-list tree');
                                    $li3->appendChild($ul_lvl4);
                                    $li4 = $dom->createElement('li');
                                    $ul_lvl4->appendChild($li4);
    
                                    $span4 = $dom->createElement('span');
                                    $li4->appendChild($span4);
    
                                    $contar3 = "SELECT COUNT(origen) as contar FROM omega.p_sn_menu WHERE origen ='".$destino_cuarto_hijo."' AND Idmodulo='".$modulo."' ";
                                    $contar3_result = mysqli_query($link,$contar3);
                                    $contar3_row=mysqli_fetch_assoc($contar3_result);
                                    $cal3 = $contar3_row['contar'];
                    
                                    $i_nodo4 = $dom->createElement('i'," ");
                                    if($cal3 >= 1){									
                                        $i_nodo4->setAttribute('class','tree-toggler pr-2 far');
                                    }else{
                                        $i_nodo4->setAttribute('style','padding-left: 1.44rem;');
                                    }
                                    $span4->appendChild($i_nodo4);
    
                                    if($tipo_nodo_tercer_hijo == 1){
                                        $label4 = $dom->createElement('a',$nodo_tercer_hijo);
                                        $label4->setAttribute("href","#$id2");
                                        $label4->setAttribute("value","$tipo_nodo_tercer_hijo");
                                        $label4->setAttribute("class","text_menu nav-header op2");
                                        $li4->appendChild($label4);
                                    }elseif($tipo_nodo_tercer_hijo == 2){
                                        $text4_tipo2 = "SELECT nombre FROM omega.p_sn_validacion WHERE id ='".$nodo_tercer_hijo."' AND Idmodulo='".$modulo."' ";
                                        $result4_tipo2 = mysqli_query($link, $text4_tipo2);
                                        $fila_text4 = mysqli_fetch_assoc($result4_tipo2);
                                        $nombre_val4 = $fila_text4['nombre'];
                                        $label4 = $dom->createElement('a',$nombre_val4);
                                        $label4->setAttribute("value","$tipo_nodo_tercer_hijo");
                                        $label4->setAttribute("href","#$id2");
                                        $label4->setAttribute("class","text_menu nav-header op");
                                        $li4->appendChild($label4);
    
                                        $img = $dom->createElement('img');
                                        $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/touch.png");
                                        $img->setAttribute("style","max-width: 33px;min-width: 30px;padding-bottom: 0.3em;");
                                        $span4->appendChild($img);
                                    }elseif($tipo_nodo_tercer_hijo == 3){
                                        $text4_tipo3 = "SELECT name FROM sisma.queues WHERE id ='".$nodo_tercer_hijo."' ";
                                        $result4_tipo3 = mysqli_query($link, $text4_tipo3);
                                        $fila4_tipo3 = mysqli_fetch_assoc($result4_tipo3);
                                        $nombre4_tipo3 = $fila4_tipo3['name'];
                                        $label4 = $dom->createElement('a',$nombre4_tipo3);
                                        $label4->setAttribute("href","#$id2");
                                        $label4->setAttribute("value","$tipo_nodo_tercer_hijo");
                                        $label4->setAttribute("class","text_menu nav-header op");
                                        $li4->appendChild($label4);
                                        $img = $dom->createElement('img');
                                        $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/cola_icon.jpg");
                                        $img->setAttribute("style","max-width: 30px;min-width: 27px;padding-bottom: 0.3em; padding-right: 0.3em;");
                                        $span4->appendChild($img);	
                                    }elseif($tipo_nodo_tercer_hijo == 4){
                                        $label4 = $dom->createElement('a',$nodo_tercer_hijo);
                                        $label4->setAttribute("href","#$id2");
                                        $label4->setAttribute("value","$tipo_nodo_tercer_hijo");
                                        $label4->setAttribute("class","text_menu nav-header");
                                        $li4->appendChild($label4);
                                    }elseif($tipo_nodo_tercer_hijo == 5){
                                        $texto4_tipo5 = "SELECT nombre FROM omega.p_sn_webservice WHERE id='".$nodo_tercer_hijo."' AND Idmodulo='".$modulo."' ";
                                        $result4_tipo5 = mysqli_query($link, $texto4_tipo5);
                                        $fila4_tipo5 = mysqli_fetch_assoc($result4_tipo5);
                                        $nombre4_tipo5 = $fila4_tipo5['nombre'];
    
                                        $label4 = $dom->createElement('a',$nombre4_tipo5);
                                        $label4->setAttribute("href","#$id2");
                                        $label4->setAttribute("value","$tipo_nodo_tercer_hijo");
                                        $label4->setAttribute("class","text_menu nav-header op3");
                                        $li4->appendChild($label4);
                                        $img = $dom->createElement('img');
                                        $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/settings.png");
                                        $img->setAttribute("style","max-width: 27px;min-width: 24px;padding-bottom: 0.3em; padding-right: 0.3em;");
                                        $span4->appendChild($img);
                                    }
                    
                                    //QUINTO NIVEL
                                    foreach($dest_cuarto_hijo as $cuarto_hijo){
                                        unset($dest_cuarto_hijo);
                                        $texto8 = "SELECT destino FROM omega.p_sn_menu WHERE origen='".$cuarto_hijo."' AND Idmodulo='".$modulo."' ";
                                        $result8 = mysqli_query($link, $texto8);
                                        if(mysqli_num_rows($result8) > 0){
                                            while($fila8 = mysqli_fetch_assoc($result8)){
                                                $destino_quinto_hijo = $fila8['destino'];
                                                $dest_quinto_hijo[] = $fila8['destino'];//SOLO SI SE NECESITA UN NIVEL 6
    
                                                $texto9 = "SELECT id, nombre, tipo FROM omega.p_sn_textos WHERE id ='".$destino_quinto_hijo."' AND Idmodulo='".$modulo."' ";
                                                $result9 = mysqli_query($link, $texto9);
                                                $fila9 = mysqli_fetch_assoc($result9);
                                                $nodo_cuarto_hijo = $fila9['nombre'];
                                                $tipo_nodo_cuarto_hijo = $fila9['tipo'];
                                                $id3 = $fila9['id'];
                                                
                                                $ul_lvl5 = $dom->createElement('ul');
                                                $ul_lvl5->setAttribute('class','nav-list tree');
                                                $li4->appendChild($ul_lvl5);
                                                $li5 = $dom->createElement('li');
                                                $ul_lvl5->appendChild($li5);
    
                                                $span5 = $dom->createElement('span');
                                                $li5->appendChild($span5);
                                            
                                                $contar4 = "SELECT COUNT(origen) as contar FROM omega.p_sn_menu WHERE origen ='".$destino_quinto_hijo."' AND Idmodulo='".$modulo."' ";
                                                $contar4_result = mysqli_query($link,$contar4);
                                                $contar4_row=mysqli_fetch_assoc($contar4_result);
                                                $cal4 = $contar4_row['contar'];
                                
                                                $i_nodo5 = $dom->createElement('i'," ");
                                                if($cal4 >= 1){												
                                                    $i_nodo5->setAttribute('class','tree-toggler pr-2 far');												
                                                }else{												
                                                    $i_nodo5->setAttribute('style','padding-left: 1.44rem;');												
                                                }
                                                $span5->appendChild($i_nodo5);
    
                                                if($tipo_nodo_cuarto_hijo == 1){
                                                    $label5 = $dom->createElement('a',$nodo_cuarto_hijo);
                                                    $label5->setAttribute("href","#$id3");
                                                    $label5->setAttribute("value","$tipo_nodo_cuarto_hijo");
                                                    $label5->setAttribute("class","text_menu nav-header op2");
                                                    $li5->appendChild($label5);
                                                }elseif($tipo_nodo_cuarto_hijo == 2){
                                                    $text5_tipo2 = "SELECT texto FROM omega.p_sn_validacion WHERE id ='".$nodo_cuarto_hijo."' AND Idmodulo='".$modulo."' ";
                                                    $result5_tipo2 = mysqli_query($link, $text5_tipo2);
                                                    $fila_text5 = mysqli_fetch_assoc($result5_tipo2);
                                                    $nombre_val5 = $fila_text5['texto'];
                                                    $label5 = $dom->createElement('a',$nombre_val5);
                                                    $label5->setAttribute("href","#$id3");
                                                    $label5->setAttribute("value","$tipo_nodo_cuarto_hijo");
                                                    $label5->setAttribute("class","text_menu nav-header op");
                                                    $li5->appendChild($label5);
    
                                                    $img = $dom->createElement('img');
                                                    $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/touch.png");
                                                    $img->setAttribute("style","max-width: 33px;min-width: 30px;padding-bottom: 0.3em;");
                                                    $span5->appendChild($img);
                                                }elseif($tipo_nodo_cuarto_hijo == 3){
                                                    $text5_tipo3 = "SELECT name FROM sisma.queues WHERE id ='".$nodo_cuarto_hijo."' ";
                                                    $result5_tipo3 = mysqli_query($link, $text5_tipo3);
                                                    $fila5_tipo3 = mysqli_fetch_assoc($result5_tipo3);
                                                    $nombre5_tipo3 = $fila5_tipo3['name'];
                                                    
                                                    $label5 = $dom->createElement('a',$nombre5_tipo3);
                                                    $label5->setAttribute("href","#$id3");
                                                    $label5->setAttribute("value","$tipo_nodo_cuarto_hijo");
                                                    $label5->setAttribute("class","text_menu nav-header op");
                                                    $li5->appendChild($label5);
                                                    $img = $dom->createElement('img');
                                                    $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/cola_icon.jpg");
                                                    $img->setAttribute("style","max-width: 30px;min-width: 27px;padding-bottom: 0.3em; padding-right: 0.3em;");
                                                    $span5->appendChild($img);	
                                                }elseif($tipo_nodo_cuarto_hijo == 4){
                                                    $label5 = $dom->createElement('a',$nodo_cuarto_hijo);
                                                    $label5->setAttribute("href","#$id3");
                                                    $label5->setAttribute("value","$tipo_nodo_cuarto_hijo");
                                                    $label5->setAttribute("class","text_menu nav-header");
                                                    $li5->appendChild($label5);
                                                }elseif($tipo_nodo_cuarto_hijo == 5){
                                                    $texto5_tipo5 = "SELECT nombre FROM omega.p_sn_webservice WHERE id='".$nodo_cuarto_hijo."' AND Idmodulo='".$modulo."' ";
                                                    $result5_tipo5 = mysqli_query($link, $texto5_tipo5);
                                                    $fila5_tipo5 = mysqli_fetch_assoc($result5_tipo5);
                                                    $nombre5_tipo5 = $fila5_tipo5['nombre'];
    
                                                    $label5 = $dom->createElement('a',$nombre5_tipo5);
                                                    $label5->setAttribute("href","#$id3");
                                                    $label5->setAttribute("value","$tipo_nodo_cuarto_hijo");
                                                    $label5->setAttribute("class","text_menu nav-header op3");
                                                    $li5->appendChild($label5);
                                                    $img = $dom->createElement('img');
                                                    $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/settings.png");
                                                    $img->setAttribute("style","max-width: 27px;min-width: 24px;padding-bottom: 0.3em; padding-right: 0.3em;");
                                                    $span5->appendChild($img);
                                                }
                                                foreach($dest_quinto_hijo as $quinto_hijo){
                                                    unset($dest_quinto_hijo);
                                                    $texto10 = "SELECT destino FROM omega.p_sn_menu WHERE origen='".$quinto_hijo."' AND Idmodulo='".$modulo."' ";
                                                    $result10 = mysqli_query($link, $texto10);
                                                    if(mysqli_num_rows($result10) > 0){
                                                        while($fila10 = mysqli_fetch_assoc($result10)){
                                                            $destino_sexto_hijo = $fila10['destino'];
                                                            $dest_sexto_hijo[] = $fila10['destino'];//SOLO SI SE NECESITA UN NIVEL 7
                
                                                            $texto11 = "SELECT id, nombre, tipo FROM omega.p_sn_textos WHERE id ='".$destino_sexto_hijo."' AND Idmodulo='".$modulo."' ";
                                                            $result11 = mysqli_query($link, $texto11);
                                                            $fila11 = mysqli_fetch_assoc($result11);
                                                            $nodo_sexto_hijo = $fila11['nombre'];
                                                            $tipo_nodo_sexto_hijo = $fila11['tipo'];
                                                            $id4 = $fila11['id'];
                                                            
                                                            $ul_lvl6 = $dom->createElement('ul');
                                                            $ul_lvl6->setAttribute('class','nav-list tree');
                                                            $li5->appendChild($ul_lvl6);
                                                            $li6 = $dom->createElement('li');
                                                            $ul_lvl6->appendChild($li6);
                
                                                            $span6 = $dom->createElement('span');
                                                            $li6->appendChild($span6);
                                                        
                                                            $contar5 = "SELECT COUNT(origen) as contar FROM omega.p_sn_menu WHERE origen ='".$destino_sexto_hijo."' AND Idmodulo='".$modulo."' ";
                                                            $contar5_result = mysqli_query($link,$contar5);
                                                            $contar5_row=mysqli_fetch_assoc($contar5_result);
                                                            $cal5 = $contar5_row['contar'];
                                            
                                                            $i_nodo6 = $dom->createElement('i'," ");
                                                            if($cal5 >= 1){												
                                                                $i_nodo6->setAttribute('class','tree-toggler pr-2 far');												
                                                            }else{												
                                                                $i_nodo6->setAttribute('style','padding-left: 1.44rem;');												
                                                            }
                                                            $span6->appendChild($i_nodo6);
                
                                                            if($tipo_nodo_sexto_hijo == 1){
                                                                $label6 = $dom->createElement('a',$nodo_sexto_hijo);
                                                                $label6->setAttribute("href","#$id4");
                                                                $label6->setAttribute("value","$tipo_nodo_sexto_hijo");
                                                                $label6->setAttribute("class","text_menu nav-header op2");
                                                                $li6->appendChild($label6);
                                                            }elseif($tipo_nodo_sexto_hijo == 2){
                                                                $text6_tipo2 = "SELECT texto FROM omega.p_sn_validacion WHERE id ='".$nodo_sexto_hijo."' AND Idmodulo='".$modulo."' ";
                                                                $result6_tipo2 = mysqli_query($link, $text6_tipo2);
                                                                $fila_text6 = mysqli_fetch_assoc($result6_tipo2);
                                                                $nombre_val6 = $fila_text6['texto'];
                                                                $label6 = $dom->createElement('a',$nombre_val6);
                                                                $label6->setAttribute("href","#$id4");
                                                                $label6->setAttribute("value","$tipo_nodo_sexto_hijo");
                                                                $label6->setAttribute("class","text_menu nav-header op");
                                                                $li6->appendChild($label6);
                
                                                                $img = $dom->createElement('img');
                                                                $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/touch.png");
                                                                $img->setAttribute("style","max-width: 33px;min-width: 30px;padding-bottom: 0.3em;");
                                                                $span6->appendChild($img);
                                                            }elseif($tipo_nodo_sexto_hijo == 3){
                                                                $text6_tipo3 = "SELECT name FROM sisma.queues WHERE id ='".$nodo_sexto_hijo."' ";
                                                                $result6_tipo3 = mysqli_query($link, $text6_tipo3);
                                                                $fila6_tipo3 = mysqli_fetch_assoc($result6_tipo3);
                                                                $nombre6_tipo3 = $fila6_tipo3['name'];
                                                                
                                                                $label6 = $dom->createElement('a',$nombre6_tipo3);
                                                                $label6->setAttribute("href","#$id4");
                                                                $label6->setAttribute("value","$tipo_nodo_sexto_hijo");
                                                                $label6->setAttribute("class","text_menu nav-header op");
                                                                $li6->appendChild($label6);
                                                                $img = $dom->createElement('img');
                                                                $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/cola_icon.jpg");
                                                                $img->setAttribute("style","max-width: 30px;min-width: 27px;padding-bottom: 0.3em; padding-right: 0.3em;");
                                                                $span6->appendChild($img);	
                                                            }elseif($tipo_nodo_sexto_hijo == 4){
                                                                $label6 = $dom->createElement('a',$nodo_sexto_hijo);
                                                                $label6->setAttribute("href","#$id4");
                                                                $label6->setAttribute("value","$tipo_nodo_sexto_hijo");
                                                                $label6->setAttribute("class","text_menu nav-header");
                                                                $li6->appendChild($label6);
                                                            }elseif($tipo_nodo_sexto_hijo == 5){
                                                                $texto6_tipo5 = "SELECT nombre FROM omega.p_sn_webservice WHERE id='".$nodo_sexto_hijo."' AND Idmodulo='".$modulo."' ";
                                                                $result6_tipo5 = mysqli_query($link, $texto6_tipo5);
                                                                $fila6_tipo5 = mysqli_fetch_assoc($result6_tipo5);
                                                                $nombre6_tipo5 = $fila6_tipo5['nombre'];
                
                                                                $label6 = $dom->createElement('a',$nombre6_tipo5);
                                                                $label6->setAttribute("href","#$id4");
                                                                $label6->setAttribute("value","$tipo_nodo_sexto_hijo");
                                                                $label6->setAttribute("class","text_menu nav-header op3");
                                                                $li6->appendChild($label6);
                                                                $img = $dom->createElement('img');
                                                                $img->setAttribute("src","http://192.168.100.210/atencionpresencial/assets/img/settings.png");
                                                                $img->setAttribute("style","max-width: 27px;min-width: 24px;padding-bottom: 0.3em; padding-right: 0.3em;");
                                                                $span6->appendChild($img);
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
    
                }
                
            }
                                 
        }
        unset($a);
        unset($nodo);
        unset($nodo_hijo);
        unset($nodo_segundo_hijo);
        unset($nodo_tercer_hijo);
        unset($nodo_cuarto_hijo);
        echo $dom->saveXML();
     }
 }


?>