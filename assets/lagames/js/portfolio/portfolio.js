/* Js for banner video player starts from here */
$(function() {
	$(window).on('load resize', function(event) {
		$('.plyr__video-wrapper').height($(window).height());
		$('.inrtViewPlyr .plyr__video-wrapper').height($('.inrtViewPlyr').height());
	});
});
/* Js for banner video player ends here */

/* Js for fancybox starts from here */
$(function() {
	$('.fancybox').fancybox({
		transitionEffect : "slide",
		loop : true,
		hash : null,
	});
});
/* Js for fancybox ends here */

/* Code for Sliders starts here */
$('#gallery').slick({
  	dots: false,
	infinite: true,
	arrows: false,
	speed: 300,
	slidesToShow: 1,
	slidesToScroll: 1,
	autoplay: true,
	autoplaySpeed: 3000
});

$('#certificate').slick({
  	dots: false,
	infinite: true,
	arrows: false,
	speed: 300,
	slidesToShow: 1,
	slidesToScroll: 1,
	autoplay: true,
	autoplaySpeed: 3000
});

$('#self-port').slick({
  	dots: false,
	infinite: true,
	arrows: false,
	speed: 300,
	slidesToShow: 1,
	slidesToScroll: 1,
	autoplay: true,
	autoplaySpeed: 3000
});

$('#award').slick({
  	dots: false,
	infinite: true,
	arrows: false,
	speed: 300,
	slidesToShow: 1,
	slidesToScroll: 1,
	autoplay: true,
	autoplaySpeed: 3000
});

/* Js for teams logo slider starts from here */
$('#sponsor').slick({
  	dots: false,
	infinite: true,
	speed: 300,
	autoplay: true,
	slidesToShow: 5,
	slidesToScroll: 1,
	draggable: true,
	arrows: false,
	responsive: [
		{
			breakpoint: 1024,
		  	settings: {
				slidesToShow: 3,
				slidesToScroll:1,
				infinite: true,
				dots: false
			}
		},
		{
			breakpoint: 600,
			settings: {
				slidesToShow: 2,
				slidesToScroll: 1
			}
		},
		{
			breakpoint: 480,
			settings: {
				slidesToShow: 1,
				slidesToScroll: 1
			}
		}
	]
});
/* Js for teams logo slider ends here */
/* Code for Sliders ends here */

/* Code for mCustomScrollbar */
$(function() {
	$(window).load(function(){	
		$(".cusTomSclr").mCustomScrollbar({
			theme:"light-thin",
			scrollButtons:{
				enable:true
			},
		})
	})
});	
/* Code for mCustomScrollbar ends here */		