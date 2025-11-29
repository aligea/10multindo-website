(function(window){
	'use strict';
	var $ = window.jQuery;
	function animating(event) {
                if(event){
                    event.preventDefault();
                }
                var listAnimations = [
                    'bounce', 'flash', 'pulse', 'rubberBand', 'shake',
                    'swing', 'tada', 'wobble', 'jello', 'flip', 
					'rollIn','slideInLeft', 'slideInRight', 'fadeIn'
                ];
                var randomIndex = Math.floor(Math.random() * listAnimations.length);
				
				 $('#logo').removeClass().addClass(listAnimations[13] + ' animated').one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function () {
                    $(this).removeClass();
                });
				
                $('#tagline').removeClass().addClass(listAnimations[randomIndex] + ' animated').one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function () {
                    $(this).removeClass();
                });
               
            };

	//-- sebelum document load
	function resize(){
		$('#home-section').css({'min-height': window.innerHeight + 'px'});
		
		var taglineHeight = window.innerHeight - $('#wrapper-tagline').position().top;
		$('#wrapper-tagline').css({'height':taglineHeight+'px', 'width':($('#home-section .container').width())+'px'});
	
	};
	function submitContactForm(event){
		var oData = $('#main-contact-form').serialize();
		var request = $.post('', oData);
		
		$('#main-contact-form button').attr('disabled', 'disabled');
		request.done(function(){
			$('#main-contact-form').slideUp();
			$('#message-alert').fadeIn();
			$('html,body').animate({scrollTop:$('#contact-us').position().top}, 'slow');
		});
	}
	$(document).ready(function(e) {
        $('#main-contact-form').submit(submitContactForm);
		$(window).resize(resize);
    });
	animating();
	resize();
})(this);