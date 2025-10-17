<?php

include('../../config_sisma.php');

if(isset($_POST['valor'])){
    $valor = htmlentities(mysqli_real_escape_string($link, $_POST['valor']));
    $valor= str_replace('#', '', $valor);
    $tipo = htmlentities(mysqli_real_escape_string($link, $_POST['tipo']));
    $modulo = htmlentities(mysqli_real_escape_string($link, $_POST['moduloId']));

    $texto = "SELECT nombre FROM omega.p_sn_textos WHERE id = '".$valor."' AND Idmodulo='".$modulo."' ";
    $result = mysqli_query($link, $texto);
    $row = mysqli_fetch_assoc($result);
    $nombre = $row['nombre'];

    if($tipo == 2){
        $texto_val = "SELECT nombre, titulo, texto, largo, tipo, identificador, rut FROM omega.p_sn_validacion WHERE id = '".$nombre."' ";
        $result_val = mysqli_query($link, $texto_val);
        $row_val = mysqli_fetch_assoc($result_val);
        $nombre_val = $row_val['nombre'];
        $titulo_val = $row_val['titulo'];
        $msj_val = $row_val['texto'];
        $largo_val = $row_val['largo'];
        $tipo_val = $row_val['tipo'];
        $ident_val = $row_val['identificador'];
        $rut_val = $row_val['rut'];

        $dom = new DOMDocument('1.0', 'utf-8');
        $form = $dom->createElement('form');
        $dom->appendChild($form);

        $input_hidden = $dom->createElement('input');
        $input_hidden->setAttribute('class','valor');
        $input_hidden->setAttribute('name','valor5');
        $input_hidden->setAttribute('id', 'valor5');
        $input_hidden->setAttribute('value',$valor );
        $input_hidden->setAttribute('type','hidden');
        $form->appendChild($input_hidden);

        $form_group1 = $dom->createElement('div');
        $form_group1->setAttribute('class','form-group');
        $label1 = $dom->createElement('label','Nombre');
        $label1->setAttribute('for','edit_nombre');
        $form_group1->appendChild($label1);
        $input1 = $dom->createElement('input');
        $input1->setAttribute('type','text');
        $input1->setAttribute('class','form-control form-control-sm');
        $input1->setAttribute('name','edit_nombre');
        $input1->setAttribute('id','edit_nombre');
        $input1->setAttribute('value',$nombre_val);
        $form_group1->appendChild($input1);
        $form->appendChild($form_group1);

        $form_group2 = $dom->createElement('div');
        $form_group2->setAttribute('class','form-group');
        $label2 = $dom->createElement('label','Titulo');
        $label2->setAttribute('for','edit_titulo');
        $form_group2->appendChild($label2);
        $input2 = $dom->createElement('input');
        $input2->setAttribute('type','text');
        $input2->setAttribute('class','form-control form-control-sm');
        $input2->setAttribute('name','edit_titulo');
        $input2->setAttribute('id','edit_titulo');
        $input2->setAttribute('value',$titulo_val);
        $form_group2->appendChild($input2);
        $form->appendChild($form_group2);
        
        $form_group3 = $dom->createElement('div');
        $form_group3->setAttribute('class','form-group');
        $label3 = $dom->createElement('label','Texto a mostrar');
        $label3->setAttribute('for','edit_mensaje');
        $form_group3->appendChild($label3);
        $input3 = $dom->createElement('input');
        $input3->setAttribute('type','text');
        $input3->setAttribute('class','form-control form-control-sm');
        $input3->setAttribute('name','edit_mensaje');
        $input3->setAttribute('id','edit_mensaje');
        $input3->setAttribute('value',$msj_val);
        $form_group3->appendChild($input3);
        $form->appendChild($form_group3);
        
        $form_group4 = $dom->createElement('div');
        $form_group4->setAttribute('class','form-group');
        $label4 = $dom->createElement('label','Largo permitido');
        $label4->setAttribute('for','edit_largo');
        $form_group4->appendChild($label4);
        $input4 = $dom->createElement('input');
        $input4->setAttribute('type','number');
        $input4->setAttribute('class','form-control form-control-sm');
        $input4->setAttribute('name','edit_largo');
        $input4->setAttribute('id','edit_largo');
        $input4->setAttribute('pattern','[}0-9]+');
        $input4->setAttribute('value',$largo_val);
        $form_group4->appendChild($input4);
        $form->appendChild($form_group4);

        $form_group5 = $dom->createElement('div');
        $form_group5->setAttribute('class','form-group');
        $label5 = $dom->createElement('label','Tipo de teclado');
        $label5->setAttribute('for','edit_tipo_t');
        $form_group5->appendChild($label5);
        $select5 = $dom->createElement('select');
        $select5->setAttribute('class','custom-select custom-select-sm');
        $select5->setAttribute('id','edit_tipo_t');
        $select5->setAttribute('name','edit_tipo_t');
        $form_group5->appendChild($select5);
        $option5_1 = $dom->createElement('option','Alfanumerico');
        $option5_1->setAttribute('value','1');
        if($tipo_val == 1){
            $option5_1->setAttribute('selected','selected');
        }
        $select5->appendChild($option5_1);
        $option5_2 = $dom->createElement('option','Numerico');
        $option5_2->setAttribute('value','0');
        if($tipo_val == 0){
            $option5_2->setAttribute('selected','selected');
        }
        $select5->appendChild($option5_2);
        $form->appendChild($form_group5);

        /* IDENTIFICADOR */
        $form_group6 = $dom->createElement('div');
        $form_group6->setAttribute('class','form-group');
        $label6 = $dom->createElement('label','¿Es identificador?');
        $label6->setAttribute('for','edit_ident');
        $form_group6->appendChild($label6);
        $select6 = $dom->createElement('select');
        $select6->setAttribute('class','custom-select custom-select-sm');
        $select6->setAttribute('id','edit_ident');
        $select6->setAttribute('name','edit_ident');
        $form_group6->appendChild($select6);
        $option6_1 = $dom->createElement('option','Si');
        $option6_1->setAttribute('value','1');
        if($ident_val == 1){
            $option6_1->setAttribute('selected','selected');
        }
        $select6->appendChild($option6_1);
        $option6_2 = $dom->createElement('option','No');
        $option6_2->setAttribute('value','0');
        if($ident_val == 0){
            $option6_2->setAttribute('selected','selected');
        }
        $select6->appendChild($option6_2);
        $form->appendChild($form_group6);

        /* ES RUT? */
        $form_group6 = $dom->createElement('div');
        $form_group6->setAttribute('class','form-group');
        $label6 = $dom->createElement('label','¿Es rut?');
        $label6->setAttribute('for','edit_rut');
        $form_group6->appendChild($label6);
        $select6 = $dom->createElement('select');
        $select6->setAttribute('class','custom-select custom-select-sm');
        $select6->setAttribute('id','edit_rut');
        $select6->setAttribute('name','edit_rut');
        $form_group6->appendChild($select6);
        $option6_1 = $dom->createElement('option','Si');
        $option6_1->setAttribute('value','1');
        if($rut_val == 1){
            $option6_1->setAttribute('selected','selected');
        }
        $select6->appendChild($option6_1);
        $option6_2 = $dom->createElement('option','No');
        $option6_2->setAttribute('value','0');
        if($rut_val == 0){
            $option6_2->setAttribute('selected','selected');
        }
        $select6->appendChild($option6_2);
        $form->appendChild($form_group6);
        echo $dom->saveXML();
    }elseif($tipo == 3){
        $dom = new DOMDocument('1.0', 'utf-8');
        $form = $dom->createElement('form');
        $dom->appendChild($form);

        $inputh = $dom->createElement('input');
        $inputh->setAttribute('type','hidden');
        $inputh->setAttribute('class','valor');
        $inputh->setAttribute('name','valor4');
        $inputh->setAttribute('id', 'valor4');
        $inputh->setAttribute('value',$valor);
        $form->appendChild($inputh);
        $label = $dom->createElement('label','Cola de atención');
        $form->appendChild($label);
        $select = $dom->createElement('select');
        $select->setAttribute('class','form-control form-control-sm');
        $select->setAttribute('id','edit_cola');
        $select->setAttribute('required','required');
        $form->appendChild($select);
        $texto1 = "SELECT id, name FROM sisma.queues WHERE type='presencial' ";
        $result1 = mysqli_query($link,$texto1);
        if(mysqli_num_rows($result1) > 0){
            while($row1 = mysqli_fetch_assoc($result1)){
                $option = $dom->createElement('option',$row1['name'] );
                $option->setAttribute('value', $row1['id']);
                if($nombre == $row1['id']){
                    $option->setAttribute('selected','selected');
                }
                $select->appendChild($option);
            }
        }
        echo $dom->saveXML();
    }elseif($tipo == 5){
        $dom = new DOMDocument('1.0', 'utf-8');
        $texto_ws = "SELECT id, nombre, url, metodo, formato FROM omega.p_sn_webservice WHERE id = '".$nombre."'AND Idmodulo='".$modulo."' ";
        $result_ws = mysqli_query($link, $texto_ws);
        $row_ws = mysqli_fetch_assoc($result_ws);
        $ws_id = $row_ws['id'];
        $ws_nombre = $row_ws['nombre'];
        $ws_url = $row_ws['url'];
        $ws_metodo = $row_ws['metodo'];
        $ws_formato = $row_ws['formato'];

        $form = $dom->createElement('form');
        $form->setAttribute('class','was-validated');
        $form->setAttribute('id','ws_content');
        $dom->appendChild($form);

        $input_hidden = $dom->createElement('input');
        $input_hidden->setAttribute('type','hidden');
        $input_hidden->setAttribute('class','valor');
        $input_hidden->setAttribute('name','valor8');
        $input_hidden->setAttribute('id','valor8');
        $input_hidden->setAttribute('value',$valor);
        $form->appendChild($input_hidden);

        /* NODO INPUT NOMBRE */
        $group_nombre = $dom->createElement('div');
        $group_nombre->setAttribute('class','form-group');
        $form->appendChild($group_nombre);
        $label_nombre = $dom->createElement('label','Nombre');
        $label_nombre->setAttribute('for','ws_edit_nombre');
        $group_nombre->appendChild($label_nombre);
        $input_nombre = $dom->createElement('input');
        $input_nombre->setAttribute('type','text');
        $input_nombre->setAttribute('class','form-control form-control-sm');
        $input_nombre->setAttribute('name','ws_edit_nombre');
        $input_nombre->setAttribute('id','ws_edit_nombre');
        $input_nombre->setAttribute('value',$ws_nombre);
        $group_nombre->appendChild($input_nombre);

        /* NODO INPUT URL */
        $group_url = $dom->createElement('div');
        $group_url->setAttribute('class','form-group');
        $form->appendChild($group_url);
        $label_url = $dom->createElement('label','Url');
        $label_url->setAttribute('for','ws_edit_url');
        $group_url->appendChild($label_url);
        $input_url = $dom->createElement('input');
        $input_url->setAttribute('type','text');
        $input_url->setAttribute('class','form-control form-control-sm');
        $input_url->setAttribute('name','ws_edit_url');
        $input_url->setAttribute('id','ws_edit_url');
        $input_url->setAttribute('value',$ws_url);
        $group_url->appendChild($input_url);

        /* NODO CHECKBOX METODO */
        $group_mf = $dom->createElement('div');
        $group_mf->setAttribute('class', 'form-group mb-1');
        $form->appendChild($group_mf);
        $label_metodo = $dom->createElement('label','Método:');
        $label_metodo->setAttribute('class', 'pr-2');
        $group_mf->appendChild($label_metodo);
        /* GET */
        $custom_radio_m = $dom->createElement('div');
        $custom_radio_m->setAttribute('class','custom-control custom-radio custom-control-inline');
        $group_mf->appendChild($custom_radio_m);
        $input_radio_get = $dom->createElement('input');
        if($ws_metodo == 0){
            $input_radio_get->setAttribute('checked','checked');
        }
        $input_radio_get->setAttribute('type','radio');
        $input_radio_get->setAttribute('id','edit_get');
        $input_radio_get->setAttribute('value','0');
        $input_radio_get->setAttribute('name','edit_metodo');
        $input_radio_get->setAttribute('class','custom-control-input edit_metodo');
        $custom_radio_m->appendChild($input_radio_get);
        $label_get = $dom->createElement('label','GET');
        $label_get->setAttribute('class','custom-control-label');
        $label_get->setAttribute('for','edit_get');
        $custom_radio_m->appendChild($label_get);
        /* POST */
        $custom_radio_p = $dom->createElement('div');
        $custom_radio_p->setAttribute('class','custom-control custom-radio custom-control-inline');
        $group_mf->appendChild($custom_radio_p);
        $input_radio_post = $dom->createElement('input');
        if($ws_metodo == 1){
            $input_radio_post->setAttribute('checked','checked');
        }
        $input_radio_post->setAttribute('type','radio');
        $input_radio_post->setAttribute('id','edit_post');
        $input_radio_post->setAttribute('value','1');
        $input_radio_post->setAttribute('name','edit_metodo');
        $input_radio_post->setAttribute('class','custom-control-input edit_metodo');
        $custom_radio_p->appendChild($input_radio_post);
        $label_post = $dom->createElement('label','POST');
        $label_post->setAttribute('class','custom-control-label');
        $label_post->setAttribute('for','edit_post');
        $custom_radio_p->appendChild($label_post);
        
        /* NODO CHECKBOX FORMATO */
        $group_f = $dom->createElement('div');
        $group_f->setAttribute('class', 'form-group mb-1');
        $form->appendChild($group_f);
        $label_formato = $dom->createElement('label','Formato:');
        $label_formato->setAttribute('class', 'pr-2');
        $group_f->appendChild($label_formato);


        /* JSON */
        $custom_radio_f = $dom->createElement('div');
        $custom_radio_f->setAttribute('class','custom-control custom-radio custom-control-inline');
        $group_f->appendChild($custom_radio_f);
        $input_radio_json = $dom->createElement('input');
        if($ws_formato == 0){
            $input_radio_json->setAttribute('checked','checked');
        }
        $input_radio_json->setAttribute('type','radio');
        $input_radio_json->setAttribute('id','edit_json');
        $input_radio_json->setAttribute('value','0');
        $input_radio_json->setAttribute('name','edit_formato');
        $input_radio_json->setAttribute('class','custom-control-input edit_formato');
        $custom_radio_f->appendChild($input_radio_json);
        $label_json = $dom->createElement('label','JSON');
        $label_json->setAttribute('class','custom-control-label');
        $label_json->setAttribute('for','edit_json');
        $custom_radio_f->appendChild($label_json);


        /* XML */
        $custom_radio_x = $dom->createElement('div');
        $custom_radio_x->setAttribute('class','custom-control custom-radio custom-control-inline');
        $group_f->appendChild($custom_radio_x);
        $input_radio_xml = $dom->createElement('input');
        if($ws_formato == 1){
            $input_radio_xml->setAttribute('checked','checked');
        }
        $input_radio_xml->setAttribute('type','radio');
        $input_radio_xml->setAttribute('id','edit_xml');
        $input_radio_xml->setAttribute('value','1');
        $input_radio_xml->setAttribute('name','edit_formato');
        $input_radio_xml->setAttribute('class','custom-control-input edit_formato');
        $custom_radio_x->appendChild($input_radio_xml);
        $label_xml = $dom->createElement('label','XML');
        $label_xml->setAttribute('class','custom-control-label');
        $label_xml->setAttribute('for','edit_xml');
        $custom_radio_x->appendChild($label_xml);

        /* NODO VARIABLE */
        $texto_var = "SELECT nombre_variable FROM omega.p_sn_variables WHERE id_ws ='".$ws_id."' AND Idmodulo='".$modulo."' ";
        $result_var = mysqli_query($link, $texto_var);    
        
        $select = $dom->createElement('select');
        $select->setAttribute('multiple', 'multiple');
        $select->setAttribute('id','edit_var_extras');
        $select->setAttribute('name', "edit_multi_var[]");
        $form->appendChild($select);

        while($row_var = mysqli_fetch_assoc($result_var)){
            $var = $row_var['nombre_variable'];
            $option = $dom->createElement('option',$var);
            $option->setAttribute('value', $var);
            $option->setAttribute('selected','selected');
            $select->appendChild($option);
        }
        $texto_fpadre = "SELECT flujo FROM omega.p_sn_menu WHERE destino ='".$valor."' AND Idmodulo='".$modulo."' ";
        $result_fpadre = mysqli_query($link,$texto_fpadre);
        $row_fpadre = mysqli_fetch_assoc($result_fpadre);
        $flujo = $row_fpadre['flujo'];

        $texto_snv = "SELECT nombre FROM omega.p_sn_validacion WHERE nombre NOT LIKE '".$var."%' AND Idmodulo='".$modulo."' AND flujo='".$flujo."' ";
        $result_snv = mysqli_query($link, $texto_snv);

        while($row_snv = mysqli_fetch_assoc($result_snv)){
            $nom = $row_snv['nombre'];
            $nom = strtolower($nom);
            $nom= str_replace(' ', '', $nom);
            $option = $dom->createElement('option',$nom);
            $option->setAttribute('value', $nom);
            $select->appendChild($option);
        }
        $p_addbtn = $dom->createElement('p','Opciones de respuesta');
        $p_addbtn->setAttribute('class','parrafo');
        $form->appendChild($p_addbtn);
        $edit_addbtn = $dom->createElement('a');
        $edit_addbtn->setAttribute('href','#');
        $edit_addbtn->setAttribute('id','edit_addbtn');
        $edit_addbtn->setAttribute('style','background-color:#FD7D00!important;color:#fff!important;top: 64px!important;left: 24%!important;');
        $edit_addbtn->setAttribute('class','btn btn-warning btn-sm mx-2 waves-effect');
        $edit_addbtn->setAttribute('aria-label','add');
        $i_plus = $dom->createElement('i');
        $i_plus->setAttribute('class','fas fa-plus');
        $edit_addbtn->appendChild($i_plus);
        $p_addbtn->appendChild($edit_addbtn);

        /* NODO RESPUESTA */
        $texto2 = "SELECT destino FROM omega.p_sn_menu WHERE origen='".$valor."' AND Idmodulo='".$modulo."' ";
        $result2 = mysqli_query($link, $texto2);		
        while($fila2 =mysqli_fetch_assoc($result2)){
            $destino = $fila2['destino'];
            $texto4 = "SELECT id, nombre, tipo FROM omega.p_sn_textos WHERE id ='".$destino."' AND nombre != '_ERROR_' AND Idmodulo='".$modulo."' ";
            $result4 = mysqli_query($link, $texto4);
            while($fila4 = mysqli_fetch_assoc($result4)){
                $resp = $fila4['nombre'];
                $id_resp = $fila4['id'];
                $tipo_resp = $fila4['tipo'];
                $div = $dom->createElement('div');
                $div->setAttribute('class','form-group row mt-4');
                $form->appendChild($div);
                $inputHidden_id = $dom->createElement('input');
                $inputHidden_id->setAttribute('type','hidden');
                $inputHidden_id->setAttribute('value',$id_resp);
                $inputHidden_id->setAttribute('id','id_resp');
                $div->appendChild($inputHidden_id);
                $label = $dom->createElement('label', 'Codigo respuesta:');
                $label->setAttribute('class', 'col-form-label px-3 text-center');
                $div->appendChild($label);
                $input = $dom->createElement('input');
                $input->setAttribute('value', $resp);
                $input->setAttribute('style', 'width:150px;');
                $input->setAttribute('type','text');
                $input->setAttribute('class','form-control form-control-sm mx-2 resp');
                $input->setAttribute('name', "edit_respuesta[]");
                $div->appendChild($input);
                $button = $dom->createElement('a','Eliminar ');
                $button->setAttribute("href","#$id_resp");
                $button->setAttribute("value","$tipo_resp");
                $button->setAttribute('class', 'btn btn-outline-grey btn-cancel-grey mx-2 btn-sm edit_eliminarr waves-effect');
                $button->setAttribute('style', '');
                $button->setAttribute('aria-label','Close');
                $ico = $dom->createElement('i');
                $ico->setAttribute('class','fas fa-trash-alt');
                $button->appendChild($ico);
                $div->appendChild($button);   
            }            
        }
        $div_edit_resp = $dom->createElement('div');
        $div_edit_resp->setAttribute('id','edit_respuestas');
        $form->appendChild($div_edit_resp);
        echo $dom->saveXML();
    }
}
?>