<form action="detalle_nuevo.php">
<h4 style="float:left; margin-left:10px;" class="Estilo3">INTERACCIÓN DE: 
	<select  onchange = "this.form.submit()" name="interaccion"  id="interaccion">
		<option <?php if ($_REQUEST['interaccion'] == "voz") {echo 'selected="selected"';   }?> value="voz">VOZ</option>
		<option <?php if ($_REQUEST['interaccion'] == "correo") {echo 'selected="selected"';}?> value="correo">CORREO</option>
		<!--
		<option <?php if ($_REQUEST['interaccion'] == "chat") {echo "selected='selected'";  }?> value="chat">CHAT</option>
		<option <?php if ($_REQUEST['interaccion'] == "wsp") {echo "selected='selected'";   }?> value="wsp">WHATSAPP</option> -->   
	</select>
</h4>
</form>

<tr <?php if ($_REQUEST['interaccion'] != "voz") { echo 'style="display:none;"'; } ?>>
   <td width="21%" height="68" align="center"><a href="detalle_nuevo.php?detalle=voz_entrada"><img src="imagenes/entrada_interaccion.png" width="40" alt=""/></a></td>
   <td width="79%" align="left"><span class="Estilo4">Entrada</span></td>
</tr>
<tr <?php if ($_REQUEST['interaccion'] != "voz"){echo 'style="display:none;"';} ?>>
<td height="40" align="center">
             <a href="detalle_nuevo.php?detalle=voz_salida">
             <img src="imagenes/salida_interaccion.png" width="40" height="40" alt=""/>
             </a>
</td>
<td align="left"><span class="Estilo4">Salida</span></td>
</tr>        
            
 <tr <?php if ($_REQUEST['interaccion'] != "correo") { echo 'style="display:none;"';} ?>>
<td width="21%" height="46" align="center"><a href="detalle_nuevo.php?detalle=email_entrada"><img src="imagenes/entrada_interaccion.png" width="40" alt=""/></a></td>
<td width="79%" align="left"><span class="Estilo4">Entrada</span></td>
</tr>
 
<tr <?php if ($_REQUEST['interaccion'] != "correo") { echo 'style="display:none;"'; } ?>>
<td width="21%" height="46" align="center"><a href="detalle_nuevo.php?detalle=email_salida"><img src="imagenes/salida_interaccion.png" width="40"  alt=""/></a></td>
<td width="79%" align="left"><span class="Estilo4">Salida</span></td>
</tr>
            
<tr <?php if ($_REQUEST['interaccion'] != "correo") {echo 'style="display:none;"';} ?>>
<td width="21%" height="46" align="center"><a href="email_buscar.php?detalle=email_buscar"><img src="imagenes/buscar_interaccion.png" width="40" height="40" alt=""/></a></td>
<td width="79%" align="left"><span class="Estilo4">Buscar</span></td>
</tr>
 
<tr <?php if ($_REQUEST['interaccion'] != "chat") { echo 'style="display:none;"';} ?>>
<td width="21%" height="46" align="center"><a href="detalle_nuevo.php?detalle=chat_entrada"><img src="imagenes/entrada_interaccion.png" width="40"  alt=""/></a></td>
<td width="79%" align="left"><span class="Estilo4">Entrada</span></td>
</tr>

<tr <?php if ($_REQUEST['interaccion'] != "chat") {echo 'style="display:none;"';} ?>>
<td width="21%" height="46" align="center"><a href="detalle_chat_buscar.php"><img src="imagenes/buscar_interaccion.png" width="40" alt=""/></a></td>
<td width="79%" align="left"><span class="Estilo4">Buscar</span></td>
</tr>

<tr <?php if ($_REQUEST['interaccion'] != "wsp") {echo 'style="display:none;"'; } ?>>
<td width="21%" height="46" align="center"><a href="detalle_nuevo.php?detalle=wsp_entrada"><img src="imagenes/entrada_interaccion.png" width="40"  alt=""/></a></td>
<td width="79%" align="left"><span class="Estilo4">Entrada</span></td>
</tr>

<tr <?php if ($_REQUEST['interaccion'] != "wsp") {echo 'style="display:none;"';} ?>>
<td width="21%" height="46" align="center"><a href="detalle_chat_buscar_wsp.php"><img src="imagenes/buscar_interaccion.png" width="40" alt=""/></a></td>
<td width="79%" align="left"><span class="Estilo4">Buscar</span></td>
</tr>
          
        
		