var fo = new Object();
var error_type="";
var filterReport;
var filterText;
var idiom = new Object;
var myTips;
var ticksa = new Object;

// fix sub nav on scroll
    var $win = $(window)
      , $nav = $('.subnav')
      , navTop = $('.subnav').length && $('.subnav').offset().top - 40
      , isFixed = 0;

    processScroll();

    $win.on('scroll', processScroll);

    function processScroll() {
      var i, scrollTop = $('html').scrollTop();
      if (scrollTop >= navTop && !isFixed) {
        isFixed = 1;
        $nav.addClass('subnav-fixed');
      } else if (scrollTop <= navTop && isFixed) {
        isFixed = 0;
        $nav.removeClass('subnav-fixed');
      }
    }


jQuery(document).ready(function($) {

    $(".alert").alert();
    $(".dopopover").popover();

    $('#nav li').hover(
        function () {
            //show its submenu
            $('ul', this).slideDown(100);
 
        },
        function () {
            //hide its submenu
            $('ul', this).slideUp(100);        
        }
    );

    jQuery.ajax({url: 'jslanguage.php', dataType: 'script'});

    $('#loader').hide();

    if($('#searchsetup')) {
        $('#searchsetup').keydown(function(event){
            if(event.key=='enter') {;
                var page=getQueryParameter('page');
                var filter=$('searchsetup').value;
                var myURI = new URI();
                var pars="page="+page+"&filter="+filter;
                myURI.set('query', pars);
                myURI.go();
                return false;
            }
        });
    }

    if($('#myform_List_Queue_from')) {

        $('#myform_List_Queue_from').dblclick(function(){
            List_move_around('right',false,'queues');
        }); 

        $('#myform_List_Queue_to').dblclick(function(){
            List_move_around('left',false,'queues');
        });

        $('#myform_List_Agent_from').dblclick(function(){
            List_move_around('right',false,'agents');
        });

        $('#myform_List_Agent_to').dblclick(function(){
            List_move_around('left',false,'agents');
        });

        $('#showReport').click(function(){
            envia(); return false;
        });

        $('#month1').change(function(){
            dateChange('day1','month1','year1');
        });

        $('#year1').change(function(){
            checkMore( $('#year1')[0], $('#year1_start_year').val(), $('#year1_end_year').val(), $('#year1_super_start_year').val(), $('#year1_super_end_year').val() );
            dateChange('day1','month1','year1');
        });

        $('#month2').change(function(){
            dateChange('day2','month2','year2');
        });

        $('#year2').change(function(){
            checkMore( $('#year2')[0], $('#year2_start_year').val(), $('#year2_end_year').val(), $('#year2_super_start_year').val(), $('#year2_super_end_year').val() );
            dateChange('day2','month2','year2');
        });

    }
    $('.resizeDiv').resizable({ 
        start: function(e, ui) {
            $(this).addClass("unselectable");
        },
        stop: function(e, ui) {
            $(this).removeClass("unselectable");
        }
    });

    resizeCharts();   

    $('.toggler').click(function(index,el) {
        $(this).next().slideToggle();
    });

    init2();

});

function resizeCharts() {
    $('.resizeDiv').each(function(index) {
        var ancho = $(this).width();
        var alto = Math.floor(ancho/1.6);
        $(this).height(alto);
        var elechart = $(this).children(':first-child').attr('id');
        $(this).children(':first-child').empty();
        var plotchart = "plot"+elechart;
        $('#'+elechart).height(alto*0.93);
        try {
        eval(plotchart+".replot({});");
        } catch(error) { debug('no chart '+error); }
    });
}

$(window).resize(function() {
    resizeCharts();   
});


function getQueryParameter(param) {
    var myreturn = "";
    var strHref = window.location.href;
    if ( strHref.indexOf("?") > -1 ){
        pos = strHref.indexOf("?") + 1;
        var strQueryString = strHref.substr(pos).toLowerCase();
        var queryObj = strQueryString.parseQueryString();
        myreturn = queryObj[param];
    };
    if(myreturn === undefined) {
        myreturn="";
    };
    return myreturn;
};

function init2() {
    // Function called from jslanguage.php

    if($('#day1').length > 0) {
        // Set and validate dates on load
        dateChange('day1','month1','year1');
        dateChange('day2','month2','year2');
    };

    if(error_type!="") {
        popalert(error_type,error_text);
    };

    $('.helpleft').tipTip({defaultPosition:'left'});
    $('.helpright').tipTip({defaultPosition:'right'});
    $('.helptop').tipTip({defaultPosition:'top'});
}

function List_move_around(direction, all, box) {
    if (direction=="right") {
        if(box=="queues") {
            box1 = "List_Queue_available";
            box2 = "List_Queue[]";
        } else {
            box1 = "List_Agent_available";
            box2 = "List_Agent[]";
        }
    } else {
        if(box=="queues") {
            box1 = "List_Queue[]";
            box2 = "List_Queue_available" + "";
        } else {
            box1 = "List_Agent[]";
            box2 = "List_Agent_available" + "";
        }
    }

    for (var i=0;i<document.forms[0].elements[box1].length;i++) {
          if ((document.forms[0].elements[box1][i].selected || all)) {
            document.forms[0].elements[box2].options[document.forms[0].elements[box2].length] =    new Option(document.forms[0].elements[box1].options[i].text, document.forms[0].elements[box1][i].value);
            document.forms[0].elements[box1][i] = null;
            i--;
        }
    }
    return false;
}

function List_Queue_check_submit() {
    box = "List_Queue[]";
    if (document.forms[0].elements[box]) {
        for (var i=0;i<document.forms[0].elements[box].length;i++) {
            document.forms[0].elements[box][i].selected = true;
        }
    }
    box = "List_Agent[]";
    if (document.forms[0].elements[box]) {
        for (var i=0;i<document.forms[0].elements[box].length;i++) {
            document.forms[0].elements[box][i].selected = true;
        }
    }
    return true;
}

function envia() {

    List_Queue_check_submit();

    box = "List_Queue[]";
       if (document.forms[0].elements[box].length == 0) {
        popalert("warning","You must select at least one queue");
        return false;
    }
     box = "List_Agent[]";
       if (document.forms[0].elements[box].length == 0) {
        popalert("warning","You must select at least one agent");
        return false;
    }

    // Set start and end date strings from mysql and for js check
    year_s  = $('#year1').val();
    month_s = parseInt($('#month1').val()) + 1;
    day_s   = $('#day1').val();
    if(String(month_s).length == 1) { month_s = "0" + month_s }
    if(String(day_s).length   == 1) { day_s   = "0" + day_s   }
    fecha_s       = year_s + "-" + month_s + "-" + day_s + " 00:00:00";
    fecha_check_s = year_s + month_s + day_s;
    
    year_e  = $('#year2').val();
    month_e = parseInt($('#month2').val()) + 1;
    day_e   = $('#day2').val();
    if(String(month_e).length == 1) { month_e = "0" + month_e }
    if(String(day_e).length   == 1) { day_e   = "0" + day_e   }
    fecha_e = year_e + "-" + month_e + "-" + day_e + " 23:59:59";
    fecha_check_e = year_e + month_e + day_e;

    $('#start').val(fecha_s);
    $('#end').val(fecha_e);

    // Set hour range for js check and compute seconds for mysql
    hour1 = $('#hour1').val();
    hour2 = $('#hour2').val();
    min1  = $('#minute1').val();
    min2  = $('#minute2').val();

    sec1 = "00";
    if(min2 == "59") { sec2 = "59" } else { sec2 = "00" }
    hcomp1 = hour1+''+min1+''+sec1;
    hcomp2 = hour2+''+min2+''+sec2;

    seconds_start = (hour1 * 60 * 60) + (min1 * 60) + parseInt(sec1);
    seconds_end   = (hour2 * 60 * 60) + (min2 * 60) + parseInt(sec2);

    $('#secondsstart').val(seconds_start);
    $('#secondsend').val(seconds_end);

    if(hcomp1 >= hcomp2) {
        popalert("warning","Invalid Hour");
        return false;
    }

    if(fecha_check_e < fecha_check_s) {
        popalert("warning","Invalid Date");
        return false;
    } else { 
        document.forms[0].submit();
    }

    return false;
}

function licname(nx) {
    document.getElementById('licensename').innerHTML=nx;
}

function setdates(start,end) {
    var start_year  = start.substr(0,4);
    var start_month = start.substr(5,2);
    var start_day   = start.substr(8,2);

    var end_year  = end.substr(0,4);
    var end_month = end.substr(5,2);
    var end_day   = end.substr(8,2);

    dstart = MWJ_findSelect( "day1" ), mstart = MWJ_findSelect( "month1" ), ystart = MWJ_findSelect( "year1" );
    dend   = MWJ_findSelect( "day2" ), mend   = MWJ_findSelect( "month2" ), yend   = MWJ_findSelect( "year2" );
    hour1  = MWJ_findSelect( "hour1" );
    minute1  = MWJ_findSelect( "minute1" );
    hour2  = MWJ_findSelect( "hour2" );
    minute2  = MWJ_findSelect( "minute2" );
    while( dstart.options.length ) { dstart.options[0] = null; }
    while( dend.options.length   ) { dend.options[0]   = null; }

    for( var x = 0; x < 31; x++  ) { dstart.options[x] = new Option( x + 1, x + 1 ); }
    for( var x = 0; x < 31; x++  ) { dend.options[x]   = new Option( x + 1, x + 1 ); }

    x = start_day - 1;
    y = end_day - 1;
    dstart.options[x].selected = true;
    dend.options[y].selected = true;
        
    x = start_month - 1;
    y = end_month - 1;
    mstart.options[x].selected = true;
    mend.options[y].selected   = true;

    for( var x = 0; x < ystart.options.length; x++ ) { 
        if( ystart.options[x].value == '' + start_year + '' ) { 
            ystart.options[x].selected = true; 
            if( window.opera && document.importNode ) { 
                window.setTimeout('MWJ_findSelect( \''+ystart.name+'\' ).options['+x+'].selected = true;',0); 
            } 
        } 
    }
    for( var x = 0; x < yend.options.length; x++ ) { 
        if( yend.options[x].value == '' + end_year + '' ) { 
            yend.options[x].selected = true; 
            if( window.opera && document.importNode ) { 
                window.setTimeout('MWJ_findSelect( \''+yend.name+'\' ).options['+x+'].selected = true;',0); 
            } 
        } 
    }
}

function pagupdate(urlin,objeto,pagina,parametros) {
    debug(objeto);
    var pars = "report="+objeto+"&type=HTML&pagina="+pagina;
    if(parametros!='undefined') {
         pars+="&"+parametros;
    }
    $('#loader').show();
    $('#'+objeto).fadeTo('fast',0.01, function() {

        $.post( urlin, pars,
        function( data ) {
            $('#'+objeto).empty().append( $(data) ).fadeTo('fast',1);
            $('#loader').hide();
            
            $('#'+objeto+' .helpleft').each( function(idx,el) {
                if($(el).attr('data-original-title') != 'undefined') {
                    $(el).attr('title',$(el).attr('data-original-title'));
                    $(el).attr('data-original-title','');
                }
            });
            $('#'+objeto+' .helpright').each( function(idx,el) {
                if($(el).attr('data-original-title') != 'undefined') {
                    $(el).attr('title',$(el).attr('data-original-title'));
                    $(el).attr('data-original-title','');
                }
            });
             $('#'+objeto+' .helptop').each( function(idx,el) {
                if($(el).attr('data-original-title') != 'undefined') {
                    $(el).attr('title',$(el).attr('data-original-title'));
                    $(el).attr('data-original-title','');
                }
            });
            $('#'+objeto+' .helpleft').unbind('hover').tipTip({defaultPosition:'left'});
            $('#'+objeto+' .helptop').unbind('hover').tipTip({defaultPosition:'top'});
            $('#'+objeto+' .helpright').unbind('hover').tipTip({defaultPosition:'right'});
        });
    });

    return false;
}

function ajupdate(pagina,objeto,parametros) {
    debug("ajupdate pagina "+pagina+ " objeto "+objeto);
    elem = $('#'+objeto);
    currentClass = elem.parent().parent().parent().parent().attr('class');
    currentClass = currentClass + "xx";
    debug('class '+currentClass);
    elem.parent().parent().parent().parent().attr('class','span12');
    elem.parent().parent().parent().parent().addClass(currentClass);
    load = $('#loader');
    if(elem.css('display')=="none") {
        load.show();
        var url = pagina;
        var pars = parametros;
        $('#content'+objeto).load(pagina,parametros,function() { $('#loader').hide(); $('#'+objeto).fadeIn();});

    } else {
        elem.fadeOut();
        load.css('display','none');
        elem.parent().parent().parent().parent().removeClass('span12');
        currentClass = elem.parent().parent().parent().parent().attr('class');
        currentClass = currentClass.substr(0,currentClass.indexOf('xx'),currentClass);
        elem.parent().parent().parent().parent().addClass(currentClass);
        debug(currentClass);
    }
}


function getHiddenSize(elem) {

    if(elem.css('display') != 'none') {
        return new Array(elem.outerWidth(),elem.outerHeight());
    } else {
        elem.css('display', 'none');
        return new Array(elem.outerWidth(),elem.outerHeight());
    }
}

function popalert(tipo,mensa) {
    //mensa = escape(mensa);
    jQuery.ajax({url: 'ajax-message.php', data: {'message': mensa, "tipo": tipo}, dataType: 'script' });
    return false;
}

function debug(message) {
    if(window.console !== undefined) {
        console.log(message);
    }
}

function filter_clid(report) {

    filterReport = report;
    var jqi = $.prompt(idiom['Filter']+':&nbsp; <input type=text id=filtertt name=filtertt value="'+$('#ftt').val()+'">',
        { buttons: { Ok:1,Reset:2 } }
    );
    jqi.bind('promptloaded', function(event, val, msg, fields){
        $('#filtertt').focus();
    });
    jqi.bind('promptsubmit', function(event, val, msg, fields){
        if(val==1) {
            var mifilter = "filter=clid:"+$('#filtertt').val();
            $('#ftt').val($('#filtertt').val());
            pagupdate('export.php',filterReport,'1',mifilter);
        } else {
            $('#filtertt').val('');
            $('#ftt').val('');
            return false;
        }
    });
}

function export_submit(formid) {

    cual="";
    report="";
    $('#'+formid).find('input').each(function(idx,el){
        if(el.name=="report") {
           report=el.value;
        }
        if(el.value=="click") {
            cual = el.name;
            el.value="";
        }
    });
    if(cual=="PDF") { return true; }
    if(cual=="CSV") { return true; }
    return false;
}

function msAddScript( url , pars) {
    eltScript = document.createElement("script");
    eltScript.setAttribute("type", "text/javascript");
    if( url.indexOf('?') > -1) {
        url += '&';
    } else {
        url += '?';
    }
    if (pars === undefined) {
        url += 'rand=' + Math.random();
    } else {
        url += 'rand=' + pars;
    }
    eltScript.setAttribute("src", url);
    document.getElementsByTagName('head')[0].appendChild(eltScript);
};

function wavPlay(file,iconid) {
    debug($('div#'+iconid));
    if($('div#'+iconid).hasClass('playicon')) {
        debug("play "+file);
        window.TinyWav.Play('download.php?file='+file,iconid);
    } else {
        debug("pause "+file);
        window.TinyWav.Pause(file,iconid);
    }
}

function mp3Play(file,id,status) {
    texto = "<object type='application/x-shockwave-flash' data='mp3player.swf' width='390' height='24'><param name='movie' value='mp3player.swf' /><param name='FlashVars' value='playerID=1&autostart=yes&soundFile="+file+"'></object>";
    var jqi = $.prompt(texto,
        { buttons: { Ok:1 } }
    );
}


