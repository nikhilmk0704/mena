/*------------------------------------------------
    Page Loader
-------------------------------------------------*/
$(window).on('load', function () {
    setTimeout(function () {
        $('.page-loader').fadeOut();
    }, 500);
});

$(document).ready(function(){
    $.expr[":"].contains = $.expr.createPseudo(function(arg) {
        return function( elem ) {
            return $(elem).text().toUpperCase().indexOf(arg.toUpperCase()) >= 0;
        };
    });

    $("select.select2").select2({
        dropdownAutoWidth : !0,
        width : "100%"
    });

    $("select.grid-select2").select2({
        dropdownAutoWidth : !0,
        width : "100%"
    });

    $('.mask-phone').mask("(00) 0000-0000000", {
        //placeholder: "(__) ____-_______"
    });

    $('.rich-text-editor').trumbowyg({
        btns: [
            ['formatting', 'removeformat', 'bold','em','underline'],
            ['justifyLeft', 'justifyCenter', 'justifyRight', 'justifyFull'],
            ['unorderedList','orderedList'],
            ['horizontalRule'],
            ['viewHTML']
        ]
    });

    $('.tree-grid').treegrid({
        'initialState': 'collapsed',
    });
    $(".tree-grid tr").on("click", function(event){
        $(this).treegrid('toggle');
    });

    $('input.date-range-picker').flatpickr({
        mode: 'range',
        dateFormat: 'Y-m-d'
    });

    // Email Template Preview handling
    var email_template_body_id = $('.email-template-body').attr('id');

    if ($('#email_template_preview').empty()) {
        update_email_template_preview();
    }

    $(email_template_body_id).bind('input propertychange', function () {
        update_email_template_preview();
    });

    $('#email-template-preview-reload').on('click', function () {
        update_email_template_preview();
    });

    $('.ajax-loader').bind( "click", function() {
        $('#fullpage-loader').fadeIn(200);
        $('#loader-error').delay(10000).fadeIn(200);
    });

    var lastTaggableClicked;
    $('.text-tag').bind('click', function () {
        var templateTag = this.getAttribute("data-tag");
        insert_at_caret(lastTaggableClicked.id, templateTag);
        return false;
    });

    // Keep track of the last "taggable" input/textarea
    $('.taggable').on('focus', function () {
        lastTaggableClicked = this;
    });

    // HTML tags to email templates textarea
    $('.html-tag').on('click', function () {
        var tag_type = $(this).data('tagType');
        var body_id = $('.email-template-body').attr('id');
        insert_html_tag(tag_type, body_id);
    });
});

var pageLoader;
pageLoader = pageLoader || (function () {
    return {
        show: function() {
            $('.page-loader').fadeIn();
        },
        hide: function () {
            $('.page-loader').fadeOut();
        }
    };
})();

String.prototype.replaceAll = function(find, replace) {
    var str = this;
    return str.replace(new RegExp(find.replace(/([.*+?^=!:${}()|\[\]\/\\])/g, "\\$1"), 'g'), replace);
}

String.prototype.capitalize = function() {
    return this.replace(/(?:^|\s)\S/g, function(a) { return a.toUpperCase(); });
};

// Image Manager
$(document).on('click', 'a[data-toggle=\'image\']', function(e) {
    var $element = $(this);
    var $popover = $element.data('bs.popover'); // element has bs popover?

    e.preventDefault();

    // destroy all image popovers
    $('a[data-toggle="image"]').popover('dispose');

    // remove flickering (do not re-add popover when clicking for removal)
    if ($popover) {
        return;
    }

    $element.popover({
        html: true,
        placement: 'right',
        trigger: 'manual',
        content: function() {
            return '<button type="button" id="button-image" class="btn btn-primary"><i class="zmdi zmdi-edit"></i></button> <button type="button" id="button-clear" class="btn btn-danger"><i class="zmdi zmdi-delete"></i></button>';
        }
    });

    $element.popover('show');

    $('#button-image').on('click', function() {
        var $button = $(this);
        var $icon   = $button.find('> i');

        $('#modal-image').remove();

        $.ajax({
            url: 'index.php?r=fileManager/index&target=' + $element.parent().find('input').attr('id') + '&thumb=' + $element.attr('id'),
            dataType: 'html',
            beforeSend: function() {
                $button.prop('disabled', true);
                if ($icon.length) {
                    $icon.attr('class', 'fa fa-circle-o-notch fa-spin');
                }
            },
            complete: function() {
                $button.prop('disabled', false);
                if ($icon.length) {
                    $icon.attr('class', 'fa fa-pencil');
                }
            },
            success: function(html) {
                $('body').append('<div id="modal-image" class="modal">' + html + '</div>');
                $('#modal-image').modal('show');
                $('[data-toggle="tooltip"]').tooltip();
            }
        });

        $element.popover('dispose');
    });

    $('#button-clear').on('click', function() {
        $element.find('img').attr('src', $element.find('img').attr('data-placeholder'));

        $element.parent().find('input').val('');

        $element.popover('dispose');
    });
});

function ajaxSave(url, params, required_fields, module, is_modal, is_multipart, on_error, on_success, bs_notify){
    // Hide Notification Alert
    $('#notification').slideUp();

    // Remove Error Class from Form Fields
    $('.has-error').each(function(){
        $(this).removeClass('has-error');
    });

    // Check if Multipart Form
    is_multipart = is_multipart ? is_multipart : false;

    // Ajax Request
    $.ajax({
        type: 'post',
        dataType: 'json',
        data: params,
        url: url,
        processData: !is_multipart,
        contentType: is_multipart ? false : 'application/x-www-form-urlencoded; charset=UTF-8',
        beforeSend: function(){
            if(is_modal){
                pageLoader.show();
                //$(is_modal).find('modal-save-btn').button('loading');
            }
            else{
                pageLoader.show();
            }
        },
        complete: function(){
            if(is_modal){
                pageLoader.hide();
                //$(is_modal).find('modal-save-btn').button('reset');
            }
            else{
                pageLoader.hide();
            }
        },
        success: function(json){
            if(json.errors){
                var errors = json.errors;

                // Highlighting Form Fields with Error
                if(required_fields.length){
                    for(var i in required_fields){
                        var rf = required_fields[i];

                        if(errors[rf]){
                            rf = module ? module + '_' + rf : rf;

                            if($('#'+rf).length){
                                $('#'+rf).closest('.form-group').addClass('has-error');
                            }
                        }
                    }
                }

                // Showing Notification Message
                if(errors['message']){
                    if(bs_notify){
                        bsNotify('danger', '', 'Error: ', errors['message'], 1500);
                    }
                    else{
                        var notification = createAlert(errors['message'], 'error');
                        $('#notification').html(notification);
                        $('#notification').slideDown();
                    }
                }

                // Call back function on error
                if(on_error){
                    var fn = window[on_error];
                    if (typeof fn === "function"){
                        fn(json);
                    }
                }
            }
            else{
                // close modal if modal form
                if(json.closeModal){
                    $('#json.closeModal').modal('hide');
                }

                // call back function on success
                if(on_success){
                    var fn = window[on_success];
                    if (typeof fn === "function"){
                        fn(json);
                    }
                }
                else if(json.redirect){
                    window.location = json.redirect;
                    return;
                }
            }
        }
    });
}

function ajaxHtml(type, url, target, params, cb, cb_vals){
    $.ajax({
        type: type,
        dataType: 'html',
        data: params,
        url: url,
        beforeSend: function(){ pageLoader.show(); },
        complete: function(){ pageLoader.hide(); },
        success: function(html){
            $(target).html(html);

            if(cb){
                var fn = window[cb];
                if (typeof fn === "function"){
                    if(cb_vals){
                        fn(cb_vals);
                    }
                    else{
                        fn();
                    }
                }
            }
        }
    });
}

function createAlert(msg,type,otherOptions){

    var cssClass = type == 'error' ? 'danger' : type;
    var icon = '';

    switch(type){
        case 'error':
            icon = 'zmdi zmdi-close-circle';
            break;
        case 'success':
            icon = 'zmdi zmdi-check-circle';
            break;
        case 'warning':
            icon = 'zmdi zmdi-alert-triangle';
            break;
        case 'info':
            icon = 'zmdi zmdi-alert-circle';
            break;
    }

    var html = '';
    html += '<div class="alert alert-'+cssClass+'">';
    html +=     '<strong><i class="'+icon+'"></i> '+type.capitalize()+': </strong>';
    html +=     '&nbsp;'+msg;
    html += '</div>';

    return html;
}

function selectUnselect(selector, type){
    $(selector).each(function(){
        if(type == 1){
            $(this).prop("checked", "checked");
        }
        else{
            $(this).prop("checked", false);
        }
    });

    $('.toggle-switch__checkbox').toggleSwi
}

function refreshTooltip(){
    $('[data-toggle="tooltip"]').tooltip();
}

function createOptions(sValue, empty, dataset){
    var sValue = sValue ? sValue : '';
    var empty = empty ? empty : false;

    var html = '';

    if(empty){
        html += '<option value="">'+empty+'</option>';
    }

    var selected;
    for(var i in dataset){
        selected = (sValue == i) ? 'selected="selected"' : '';
        html += '<option value="'+i+'" '+selected+'>'+dataset[i]+'</option>';
    }

    return html;
}

function dropDownList(name, sValue, dataset, options){
    var id, html_class;
    var empty_option = '';

    if(options.id){
        id = options.id;
    }
    else{
        id = name.replaceAll('][','_');
        id = id.replaceAll('[','_');
        id = id.replaceAll(']','');
    }

    if(options.empty){
        empty_option = '<option value="">'+options.empty+'</option>';
    }

    if(options.class){
        html_class = options.class;
    }
    else{
        html_class = 'form-control';
    }

    delete options.id;
    delete options.empty;
    delete options.class;

    var html_options = '';
    for(var i in options){
        html_options += i+'="'+options[i]+'"';
    }

    var html = '<select name="'+name+'" id="'+id+'" class="'+html_class+'" '+html_options+'>';
    html += empty_option;

    var selected;
    for(var i in dataset){
        selected = (sValue == i) ? 'selected="selected"' : '';
        html += '<option value="'+i+'" '+selected+'>'+dataset[i]+'</option>';
    }

    html += '</select>';

    return html;
}


function printReceipt(data){
    if(!data){
        data = print_data ? print_data : false;
    }

    if(data){
        if(data['type'] == '3inch'){
            window.open(data['url'], 'win2', 'status=no,toolbar=no,scrollbars=yes,titlebar=no,menubar=no,resizable=no,width=288,height=500,directories=no,location=no');
        }
        else{
            window.open(data['url']);
        }

        if(data['redirect_url']){
            window.location = data['redirect_url'];
        }
    }
}

function numberWithCommas(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function formatCurrency(number, prefix, postfix, floating_points){
    var number = number * 1;
    number = number.toFixed(floating_points);
    number = numberWithCommas(number);
    number = prefix + number + postfix;
    return number;
}

function refreshGridJs(){
    $("select.grid-select2").select2({
        dropdownAutoWidth : !0,
        width : "100%"
    });

    $('.date-picker').flatpickr();

    $('[data-toggle="tooltip"]').tooltip();
}

function threeInchPrint(json){
    if(json.url){
        window.open(json.url,'win2','status=no,toolbar=no,scrollbars=yes,titlebar=no,menubar=no,resizable=no,width=288,height=500,directories=no,location=no');
    }

    if(json.redirect){
        window.location = json.redirect;
    }
    else{
        location.reload();
    }
}

function a4Print(json){
    if(json.url){
        window.open(json.url);
    }

    if(json.redirect){
        window.location = json.redirect;
    }
    else{
        location.reload();
    }
}

function bsNotify(type, icon, title, message, timer){
    timer = timer ? timer : 1000;

    $.notify({
        icon: icon,
        title: title,
        message: message,
        url: ''
    }, {
        element: 'body',
        type: type,
        allow_dismiss: true,
        placement: {
            from: 'top',
            align: 'right'
        },
        offset: {
            x: 15,
            y: 15
        },
        spacing: 10,
        z_index: 1031,
        delay: 2000,
        timer: timer,
        url_target: '_blank',
        mouse_over: false,
        animate: {
            enter: 'animated flipInX',
            exit: 'animated flipOutX'
        },
        template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert--notify" role="alert">' +
            '<span data-notify="icon"></span> ' +
            '<span data-notify="title">{1}</span> ' +
            '<span data-notify="message">{2}</span>' +
            '<div class="progress" data-notify="progressbar">' +
            '<div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>' +
            '</div>' +
            '<a href="{3}" target="{4}" data-notify="url"></a>' +
            '<button type="button" aria-hidden="true" data-notify="dismiss" class="alert--notify__close">Close</button>' +
            '</div>'
    });
}

function scrollTo(div_selector, delay){
    delay = delay ? delay : 500;

    $('html, body').animate({
        scrollTop: $(div_selector).position().top
    }, delay);
}

function update_email_template_preview() {
    $('#email-template-preview').contents().find("body").html($('.email-template-body').val());
}

// Insert text into textarea at Caret Position
function insert_at_caret(areaId, text) {
    var txtarea = document.getElementById(areaId),
        scrollPos = txtarea.scrollTop,
        strPos = 0,
        br = ((txtarea.selectionStart || txtarea.selectionStart === '0') ?
            "ff" : (document.selection ? "ie" : false)),
        range;

    if (br === "ie") {
        txtarea.focus();
        range = document.selection.createRange();
        range.moveStart('character', -txtarea.value.length);
        strPos = range.text.length;
    } else if (br === "ff") {
        strPos = txtarea.selectionStart;
    }

    var front = (txtarea.value).substring(0, strPos),
        back = (txtarea.value).substring(strPos, txtarea.value.length);

    txtarea.value = front + text + back;
    strPos = strPos + text.length;
    if (br === "ie") {
        txtarea.focus();
        range = document.selection.createRange();
        range.moveStart('character', -txtarea.value.length);
        range.moveStart('character', strPos);
        range.moveEnd('character', 0);
        range.select();
    } else if (br === "ff") {
        txtarea.selectionStart = strPos;
        txtarea.selectionEnd = strPos;
        txtarea.focus();
    }
    txtarea.scrollTop = scrollPos;
}

// takes mdl_email_template row as JSON, array with names to use in form fields.
function inject_email_template(template_fields, email_template) {
    $.each(email_template, function (key, val) {
        // remove prefix from key
        key = key.replace("email_template_", "");
        // if key is in template_fields, apply value to form field
        if (val && template_fields.indexOf(key) > -1) {
            if (key === 'body') {
                $("#" + key).html(val);
            } else {
                $("#" + key).val(val);
            }
        }
    });
}

// Insert HTML tags into textarea
function insert_html_tag(tag_type, destination_id) {
    var text, sel, text_area, selectedText, startPos, endPos, replace, replaceText, len;
    switch (tag_type) {
        case 'text-bold':
            text = ['<b>', '</b>'];
            break;
        case 'text-italic':
            text = ['<em>', '</em>'];
            break;
        case 'text-paragraph':
            text = ['<p>', '</p>'];
            break;

        case 'text-h1':
            text = ['<h1>', '</h1>'];
            break;
        case 'text-h2':
            text = ['<h2>', '</h2>'];
            break;
        case 'text-h3':
            text = ['<h3>', '</h3>'];
            break;
        case 'text-h4':
            text = ['<h4>', '</h4>'];
            break;

        case 'text-code':
            text = ['<code>', '</code>'];
            break;
        case 'text-hr':
            text = ['<hr/>', ''];
            break;
        case 'text-css':
            text = ['<style></style>', ''];
            break;
    }

    // Get the selected text
    text_area = document.getElementById(destination_id);
    if (document.selection !== undefined) {
        text_area.focus();
        sel = document.selection.createRange();
        selectedText = sel.text;
    }
    else if (text_area.selectionStart !== '') {
        startPos = text_area.selectionStart;
        endPos = text_area.selectionEnd;
        selectedText = text_area.value.substring(startPos, endPos);
    }

    // Check if <style> should be added
    if (tag_type === 'text-css') {
        replace = text[0] + '\n\r' + text_area.value;
        $(text_area).val(replace);
        update_email_template_preview();
        return true;
    }

    // Check if there is only one HTML tag
    if (text[1].length === 0) {
        insert_at_caret(destination_id, text[0]);
        update_email_template_preview();
        return true;
    }

    // Check if text is selected, replace it or just insert the tag at cursor position
    if (!selectedText || !selectedText.length) {
        text = text[0] + text[1];
        insert_at_caret(destination_id, text);
        update_email_template_preview();
    } else {
        replaceText = text[0] + selectedText + text[1];
        len = text_area.value.length;
        replace = text_area.value.substring(0, startPos) + replaceText + text_area.value.substring(endPos, len);
        $(text_area).val(replace);
        update_email_template_preview();
    }
}