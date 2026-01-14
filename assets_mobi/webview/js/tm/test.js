// jquery.gracket.js
// Erik M. Zettersten
// https://github.com/erik5388/jquery.gracket.js
// MIT
// Version 1.5.5


(function(win, doc, $){

	var passes  = 0;
	var fails   = 0;
	var counter = 1;
	win.tests   = {};

	// home grown tester
	function describe(description, callback){
		tests[description] = function(){
			var result = (callback() === true) ? true : false;
			fails = fails + (result ? 0 : 1);
			passes = passes + (!result ? 0 : 1);
			return console[result ? "info" : "error"](counter++ + " - " + description + ": " + (result ? "Pass" : "Fail"));
		};
		tests[description]();
	};

	// tests
	$(function(){});

})(window, document, jQuery);