$(window).load(function() {
    /* #Start Preloader js */
    // var loader = $(".loader");
    // var wHeight = $(window).height();
    // var wWidth = $(window).width();
    // var o = 0;
    // loader.css({
    //     top: wHeight / 2 - 2.5,
    //     left: wWidth / 2 - 200
    // })
    // do {
    //     loader.animate({
    //         width: o
    //     }, 10)
    //     o += 3;
    // } while (o <= 400)
    // if (o === 402) {
    //     loader.animate({
    //         left: 0,
    //         width: '100%'
    //     })
    //     loader.animate({
    //         top: '0',
    //         height: '100vh'
    //     })
    // }
    // setTimeout(function() {
    //     $(".loader-wrapper").fadeOut('fast');
    //     (loader).fadeOut('fast');
    // }, 3500);
    /* #End Preloader js */

    /* #Start bootstrap modal js */
    $('#myModal').on('shown.bs.modal', function() {
        $('#myInput').focus()
    })
    /* #End bootstrap modal js */

    /* #Start Magnific popup js */
    $(function() {
        $('.link').fancybox({
            buttons: [
            "share",
            "slideShow",
            "fullScreen",
            "download",
            "thumbs",
            "close"
            ],
            arrows: true,
            transitionEffect: "slide",
            hash: false
        })
    });

    // $('.link').magnificPopup({
    //     type: 'image',
    //     gallery: { enabled: true },
    //     zoom: { enabled: true, duration: 300 },
    //     callbacks: 
    //     {
    //         beforeOpen: function() {
    //             jQuery('body').css('overflow', 'hidden');
    //         },
    //         beforeClose: function() {
    //             jQuery('body').css('overflow', 'auto');
    //         }
    //     }
    // });
    /* #End Magnific popup js */

    /* #Start Owl carousel js */
    /*var owlcar = $('.owl-carousel');
    if (owlcar.length) {
        owlcar.each(function() {
            var $owl = $(this);
            var itemsData = $owl.data('items');
            var autoPlayData = $owl.data('autoplay');
            var paginationData = $owl.data('pagination');
            var navigationData = $owl.data('navigation');
            var stopOnHoverData = $owl.data('stop-on-hover');
            var itemsDesktopData = $owl.data('items-desktop');
            var itemsDesktopSmallData = $owl.data('items-desktop-small');
            var itemsTabletData = $owl.data('items-tablet');
            var itemsTabletSmallData = $owl.data('items-tablet-small');
            $owl.owlCarousel({
                items: itemsData,
                pagination: paginationData,
                navigation: navigationData,
                autoPlay: autoPlayData,
                stopOnHover: stopOnHoverData,
                navigationText: ["<", ">"],
                itemsCustom: [
                    [0, 1],
                    [500, itemsTabletSmallData],
                    [710, itemsTabletData],
                    [992, itemsDesktopSmallData],
                    [1199, itemsDesktopData]
                ],
            });
        });
    }*/
    /* #End Owl carousel js */

    // const ps = new PerfectScrollbar('.perfectScroll');

    /* #Start Portfolio isotope js */
    if ($('.isotope_items').length) {
        var $container = $('.isotope_items');
        $container.isotope();
        $('.portfolio_filter ul li a').on("click", function() {
            $(".portfolio_filter ul li a").removeClass("select-cat");
            $(this).addClass("select-cat");
            var selector = $(this).attr('data-filter');

            $(".isotope_items").isotope({
                filter: selector,
                animationOptions: {
                    duration: 750,
                    easing: 'linear',
                    queue: true,
                }
            });
            return false;
        });

        // LazyLoad Images
        var $container = $('.isotope_items');
        $container[0].addEventListener('load', (function() {
            var runs;
            var update = function() {
                $container.isotope('layout');
                runs = false;
            };
            return function() {
                if (!runs) {
                    runs = true;
                    setTimeout(update, 33);
                }
            };
        }()), true);
    }

    if ($(window).width() <= 767) {
        var $mobile_grid = $('.isotope_items');
        $mobile_grid.isotope();

        $('.mobile_filter_gallery').change( function() {
            $mobile_grid.isotope({
                filter: this.value
            });
        });
    }
    /* #End Portfolio isotope js */
}); // document load end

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

/* Js for vertical tabs starts from here */
$(function() {
    $(".tab_content").hide();
    $(".tab_content:first").show();

    $("ul.tabs li").click(function() {
        $(".tab_content").hide();
        var activeTab = $(this).attr("rel");
        $("#" + activeTab).fadeIn();

        $("ul.tabs li").removeClass("active");
        $(this).addClass("active");

        $(".tab_drawer_heading").removeClass("d_active");
        $(".tab_drawer_heading[rel^='" + activeTab + "']").addClass("d_active");
    });
    $(".tab_container").css("min-height", function() {
        return $(".tabs").outerHeight() + 50;
    });

    /* if in drawer mode */
    $(".tab_drawer_heading").click(function() {
        $(".tab_content").hide();
        var d_activeTab = $(this).attr("rel");
        $("#" + d_activeTab).fadeIn();

        $(".tab_drawer_heading").removeClass("d_active");
        $(this).addClass("d_active");

        $("ul.tabs li").removeClass("active");
        $("ul.tabs li[rel^='" + d_activeTab + "']").addClass("active");
    });
});
/* Js for vertical tabs ends here */

/* #Start Player Gallery Modal open js */
$(function() {
    $('.hof_player_detail').click(function(event) {
        var me = $(this)
        $.ajax({
            url: $path+'international-medal-winners?action=my-certificates',
            type: 'POST',
            dataType: 'html',
            data: {param1: me.attr('data-w')},
            beforeSend: function() {
                $('#player_modal_title').html('<strong>' + me.text() + '</strong><span>' + me.siblings('span').text() + '</span>')
                $('#player_modal_body').html('Loading...')
                $('#hof_player_modal').modal('show')
            },
            success: function(imwCertificates) {
                $('#player_modal_body').html(imwCertificates)
            }
        })        
    });
});
/* #End Player Gallery Modal open js */

/* #Start Player Details Gallery Lazyloading js */
$(function() {
    // $('.member_gallery img').attr('src', '');
    $('.member_gallery img').imgLazyLoad({
        container: window,
        effect: 'fadeIn',
        speed: 600,
        delay: 400,
        callback: function() {
            $(this).css('opacity', .99);
        }
    });
});
/* #End Player Details Gallery Lazyloading js */

/* #Start Event Organizer modal js */
$(function() {
    $('.open_event_orgnzr_modal').click(function() {
        $('#event_orgnzr').modal('show');
    });
});
/* #End Event Organizer modal js */

/* #Start Scroll to section js */
$(function(){
    $("a.ready_to_jump").on('click', function(e) {
        if (this.hash !== "") {
            e.preventDefault();
            var hash = this.hash;
            $('html, body').animate({
                scrollTop: $(hash).offset().top
            }, 800, function(){
            });
        }
    });
});
/* #End Scroll to section js */