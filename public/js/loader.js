$body = $("#progress");
// alert('hi');
$(document).ready(function(){
    // alert('hello');
    $(document).on("ajaxStart", function () {
        // alert('hello');
        // $('#progress').append('<div class="d-flex justify-content-center" id="screenLoading"><div class="spinner-border text-success" style="margin: auto; z-index: 99999;  position: fixed;" role="status"><span class="visually-hidden">Loading...</span></div></div>')
        $body.addClass("loader");

    });
    $(document).on("ajaxComplete", function () {
        // $('#progress').empty();
        $body.removeClass("loader");
    });
});
