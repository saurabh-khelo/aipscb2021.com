/* #Start Fixed top navbar js */
$(function() {
    $(window).scroll(function() {
        var scroll = getCurrentScroll();
        if (scroll) {
            $('.site_navbar').addClass('site_fixed_nav');
        } else {
            $('.site_navbar').removeClass('site_fixed_nav');
        }
    });
    function getCurrentScroll() {
        return window.pageYOffset || document.documentElement.scrollTop;
    }
});
/* #End Fixed top navbar js */

/* #Start site navbar js */
$(function() {
    $('.dropdown-menu a.dropdown-toggle').on('click', function(e) {
        if (!$(this).next().hasClass('show')) {
            $(this).parents('.dropdown-menu').first().find('.show').removeClass("show");
        }
        var $subMenu = $(this).next(".dropdown-menu");
        $subMenu.toggleClass('show');
        $(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function(e) {
            $('.dropdown-submenu .show').removeClass("show");
        });
        return false;
    });
});
$(window).on('load resize', function() {
    $(".navbar-collapse").css({ maxHeight: $(window).height() - $(".navbar").height() + "px" })
});
/* #End site navbar js */

/*Js for back-to-top button starts from here*/
$(function() {
    var offset = 300,
        offset_opacity = 1200,
        scroll_top_duration = 1500,
        $back_to_top = $('.cd-top');
    $(window).scroll(function() {
        ($(this).scrollTop() > offset) ? $back_to_top.addClass('cd-is-visible'): $back_to_top.removeClass('cd-is-visible cd-fade-out');
        if ($(this).scrollTop() > offset_opacity) {
            $back_to_top.addClass('cd-fade-out');
        }
    });
    $back_to_top.on('click', function(event) {
        event.preventDefault();
        $('body,html').animate({
            scrollTop: 0,
        }, scroll_top_duration);
    });
});
/*Js for back-to-top button ends here */