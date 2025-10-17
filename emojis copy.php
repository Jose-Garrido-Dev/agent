<?php
// emojis.php - Sistema completo d                                                                    <span class="emoji-item" data-emoji="💯" title="100">💯</span>    <span class="emoji-item" data-emoji="🔥" title="Fuego">🔥</span>        <span class="emoji-item" data-emoji="💔" title="Corazón roto">💔</span>          <span class="emoji-item" data-emoji="🖤" title="Corazón negro">🖤</span>        <span class="emoji-item" data-emoji="💛" title="Corazón amarillo">💛</span>           <span class="emoji-item" data-emoji="💛" title="Corazón amarillo">💛</span>  <span class="emoji-item" data-emoji="💪" title="Fuerza">💪</span>          <span class="emoji-item" data-emoji="🙏" title="Por favor">🙏</span>          <span class="emoji-item" data-emoji="👏" title="Aplauso">👏</span>          <span class="emoji-item" data-emoji="👎" title="No me gusta">👎</span>   <span class="emoji-item" data-emoji="🤬" title="Maldición">🤬</span>          <span class="emoji-item" data-emoji="😡" title="Furioso">😡</span>         <span class="emoji-item" data-emoji="😠" title="Molesto">😠</span>           <span class="emoji-item" data-emoji="😤" title="Enojado">😤</span>        <span class="emoji-item" data-emoji="🙄" title="Ojos en blanco">🙄</span>        <span class="emoji-item" data-emoji="😴" title="Dormir">😴</span>        <span class="emoji-item" data-emoji="😲" title="Asombrado">😲</span>     <span class="emoji-item" data-emoji="😕" title="Confundido">😕</span>         <span class="emoji-item" data-emoji="😞" title="Decepcionado">😞</span>         <span class="emoji-item" data-emoji="😢" title="Triste">😢</span> emojis para chat
// Todo el HTML, CSS y JavaScript está contenido aquí

function renderEmojiSystem($containerId = 'emoji-container', $textareaId = 'textarea') {
    return '
<!-- Sistema de Emojis Completo -->
<div id="' . $containerId . '" style="position: relative; display: inline-block;">
    <!-- Botón para abrir panel de emojis (al lado del textarea) -->
    <button type="button" id="emoji-trigger-' . $textareaId . '" title="Insertar emoticón" 
            style="width: 30px; height: 30px; border: 1px solid #ddd; background: #f8f9fa; cursor: pointer; 
                   display: flex; align-items: center; justify-content: center; border-radius: 50%; 
                   transition: all 0.2s; font-size: 16px; margin-bottom: 15px;">
        😊
    </button>
    
    <!-- Panel de emojis (inicialmente oculto) - Completamente flotante -->
    <div id="emoji-panel-' . $textareaId . '" style="display: none; position: fixed; 
         background: white; border: 1px solid #ccc; border-radius: 8px; padding: 12px; 
         box-shadow: 0 8px 25px rgba(0,0,0,0.15); width: 320px; z-index: 9999; 
         max-height: 220px; overflow-y: auto;">
        
        <div style="margin-bottom: 10px; font-size: 12px; color: #666; font-weight: bold; 
                    border-bottom: 1px solid #eee; padding-bottom: 6px;">
            Selecciona un emoticón
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(8, 1fr); gap: 4px;">
            <!-- Expresiones felices -->
            <span class="emoji-item" data-emoji="😊" title="Sonrisa">😊</span>
            <span class="emoji-item" data-emoji="😂" title="Risa">😂</span>
            <span class="emoji-item" data-emoji="😍" title="Amor">😍</span>
            <span class="emoji-item" data-emoji="😘" title="Beso">😘</span>
            <span class="emoji-item" data-emoji="😉" title="Guiño">😉</span>
            <span class="emoji-item" data-emoji="😎" title="Cool">😎</span>
            <span class="emoji-item" data-emoji="😅" title="Sudor">😅</span>
            <span class="emoji-item" data-emoji="🤗" title="Abrazo">🤗</span>
            
            <!-- Expresiones tristes/neutrales -->
            <span class="emoji-item" data-emoji="😭" title="Llanto">😭</span>
            <span class="emoji-item" data-emoji="�" title="Triste">�</span>
            <span class="emoji-item" data-emoji="😔" title="Pensativo">😔</span>
            <span class="emoji-item" data-emoji="�" title="Decepcionado">�</span>
            <span class="emoji-item" data-emoji="😟" title="Preocupado">😟</span>
            <span class="emoji-item" data-emoji="�" title="Confundido">�</span>
            <span class="emoji-item" data-emoji="🙁" title="Fruncido">🙁</span>
            <span class="emoji-item" data-emoji="😐" title="Neutral">😐</span>
            
            <!-- Expresiones sorpresa/shock -->
            <span class="emoji-item" data-emoji="😱" title="Sorpresa">😱</span>
            <span class="emoji-item" data-emoji="�" title="Asombrado">�</span>
            <span class="emoji-item" data-emoji="😮" title="Sorprendido">😮</span>
            <span class="emoji-item" data-emoji="😯" title="Silencioso">😯</span>
            <span class="emoji-item" data-emoji="�" title="Dormir">�</span>
            <span class="emoji-item" data-emoji="😪" title="Somnoliento">😪</span>
            <span class="emoji-item" data-emoji="🤔" title="Pensar">🤔</span>
            <span class="emoji-item" data-emoji="�" title="Ojos en blanco">�</span>
            
            <!-- Expresiones enojadas -->
            <span class="emoji-item" data-emoji="�" title="Enojado">�</span>
            <span class="emoji-item" data-emoji="�" title="Enojado">�</span>
            <span class="emoji-item" data-emoji="�" title="Furioso">�</span>
            <span class="emoji-item" data-emoji="�" title="Maldición">�</span>
            <span class="emoji-item" data-emoji="😈" title="Diablo">😈</span>
            <span class="emoji-item" data-emoji="👿" title="Demonio">👿</span>
            <span class="emoji-item" data-emoji="😬" title="Mueca">😬</span>
            <span class="emoji-item" data-emoji="🤐" title="Silencio">🤐</span>
            
            <!-- Gestos con manos -->
            <span class="emoji-item" data-emoji="👍" title="Me gusta">👍</span>
            <span class="emoji-item" data-emoji="�" title="No me gusta">�</span>
            <span class="emoji-item" data-emoji="�" title="Aplauso">�</span>
            <span class="emoji-item" data-emoji="�" title="Por favor">�</span>
            <span class="emoji-item" data-emoji="�" title="Fuerza">�</span>
            <span class="emoji-item" data-emoji="🤝" title="Apretón">🤝</span>
            <span class="emoji-item" data-emoji="✋" title="Alto">✋</span>
            <span class="emoji-item" data-emoji="👋" title="Hola">👋</span>
            
            <!-- Corazones -->
            <span class="emoji-item" data-emoji="❤️" title="Corazón rojo">❤️</span>
            <span class="emoji-item" data-emoji="💙" title="Corazón azul">💙</span>
            <span class="emoji-item" data-emoji="💚" title="Corazón verde">💚</span>
            <span class="emoji-item" data-emoji="�" title="Corazón amarillo">�</span>
            <span class="emoji-item" data-emoji="🧡" title="Corazón naranja">🧡</span>
            <span class="emoji-item" data-emoji="💜" title="Corazón morado">💜</span>
            <span class="emoji-item" data-emoji="�" title="Corazón negro">�</span>
            <span class="emoji-item" data-emoji="�" title="Corazón roto">�</span>
            
            <!-- Símbolos -->
            <span class="emoji-item" data-emoji="�" title="Fuego">�</span>
            <span class="emoji-item" data-emoji="✨" title="Brillos">✨</span>
            <span class="emoji-item" data-emoji="⭐" title="Estrella">⭐</span>
            <span class="emoji-item" data-emoji="🎉" title="Celebración">🎉</span>
            <span class="emoji-item" data-emoji="✅" title="Correcto">✅</span>
            <span class="emoji-item" data-emoji="❌" title="Incorrecto">❌</span>
            <span class="emoji-item" data-emoji="⚠️" title="Advertencia">⚠️</span>
            <span class="emoji-item" data-emoji="�" title="100">�</span>
        </div>
    </div>
</div>

<style>
/* Estilos específicos para el sistema de emojis */
#' . $containerId . ' {
    position: relative;
    display: inline-block;
}

#emoji-trigger-' . $textareaId . ':hover {
    background: #fd7e14 !important;
    color: white;
    transform: scale(1.1);
    box-shadow: 0 2px 8px #723605ff;
}

#emoji-panel-' . $textareaId . ' {
    font-family: "Segoe UI Emoji", "Apple Color Emoji", "Noto Color Emoji", sans-serif;
}

.emoji-item {
    cursor: pointer;
    padding: 6px;
    border-radius: 4px;
    transition: background-color 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    user-select: none;
}

.emoji-item:hover {
    background-color: #e9ecef;
    transform: scale(1.2);
}

.emoji-item:active {
    background-color: #dee2e6;
    transform: scale(1.1);
}
</style>

<script>
(function() {
    var textareaId = "' . $textareaId . '";
    var panelId = "emoji-panel-" + textareaId;
    var triggerId = "emoji-trigger-" + textareaId;
    
    // Función para mostrar/ocultar panel
    function toggleEmojiPanel() {
        var panel = document.getElementById(panelId);
        var trigger = document.getElementById(triggerId);
        
        if (panel.style.display === "none" || panel.style.display === "") {
            // Calcular posición del botón para posicionar el panel
            var rect = trigger.getBoundingClientRect();
            var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            var scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;
            
            // Obtener altura de la ventana y del panel
            var windowHeight = window.innerHeight;
            var panelHeight = 220; // max-height del panel
            var spaceBelow = windowHeight - rect.bottom;
            var spaceAbove = rect.top;
            
            // Decidir si abrir hacia arriba o hacia abajo
            var openUpward = spaceBelow < panelHeight && spaceAbove > panelHeight;
            
            // Posicionar el panel
            panel.style.left = (rect.left + scrollLeft - 296) + "px"; // Alineado a la derecha del botón
            
            if (openUpward) {
                // Abrir hacia arriba
                panel.style.top = (rect.top + scrollTop - panelHeight - 5) + "px";
            } else {
                // Abrir hacia abajo (comportamiento normal)
                panel.style.top = (rect.bottom + scrollTop + 5) + "px";
            }
            
            panel.style.display = "block";
        } else {
            panel.style.display = "none";
        }
    }
    
    // Función para insertar emoji en textarea
    function insertEmoji(emoji) {
        var textarea = document.getElementById(textareaId);
        if (!textarea) return;
        
        var start = textarea.selectionStart || 0;
        var end = textarea.selectionEnd || 0;
        var text = textarea.value;
        var before = text.substring(0, start);
        var after = text.substring(end, text.length);
        
        textarea.value = before + emoji + after;
        textarea.selectionStart = textarea.selectionEnd = start + emoji.length;
        textarea.focus();
        
        // Ocultar panel después de seleccionar
        document.getElementById(panelId).style.display = "none";
    }
    
    // Event listeners cuando el DOM esté listo
    document.addEventListener("DOMContentLoaded", function() {
        // Botón para abrir/cerrar panel
        var trigger = document.getElementById(triggerId);
        if (trigger) {
            trigger.addEventListener("click", function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleEmojiPanel();
            });
        }
        
        // Clicks en emojis
        var panel = document.getElementById(panelId);
        if (panel) {
            panel.addEventListener("click", function(e) {
                if (e.target.classList.contains("emoji-item")) {
                    var emoji = e.target.getAttribute("data-emoji");
                    if (emoji) {
                        insertEmoji(emoji);
                    }
                }
            });
        }
        
        // Cerrar panel al hacer click fuera
        document.addEventListener("click", function(e) {
            var panel = document.getElementById(panelId);
            var trigger = document.getElementById(triggerId);
            
            if (panel && trigger && 
                !panel.contains(e.target) && 
                !trigger.contains(e.target)) {
                panel.style.display = "none";
            }
        });
    });
})();
</script>
';
}
?>

