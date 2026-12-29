"use strict";

// Class Definition
var KTLoginGeneral = function() {

    var login = $('#kt_login');

    var showErrorMsg = function(form, type, msg) {
        var alert = $('<div class="kt-alert kt-alert--outline alert alert-' + type + ' alert-dismissible" role="alert">\
			<button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>\
			<span></span>\
		</div>');

        form.find('.alert').remove();
        alert.prependTo(form);
        //alert.animateClass('fadeIn animated');
        KTUtil.animateClass(alert[0], 'fadeIn animated');
        alert.find('span').html(msg);
    }

    // Private Functions
    var displaySignUpForm = function() {
        login.removeClass('kt-login--forgot');
        login.removeClass('kt-login--signin');

        login.addClass('kt-login--signup');
        KTUtil.animateClass(login.find('.kt-login__signup')[0], 'flipInX animated');
    }

    var displaySignInForm = function() {
        login.removeClass('kt-login--forgot');
        login.removeClass('kt-login--signup');

        login.addClass('kt-login--signin');
        KTUtil.animateClass(login.find('.kt-login__signin')[0], 'flipInX animated');
        //login.find('.kt-login__signin').animateClass('flipInX animated');
    }

    var displayForgotForm = function() {
        login.removeClass('kt-login--signin');
        login.removeClass('kt-login--signup');

        login.addClass('kt-login--forgot');
        //login.find('.kt-login--forgot').animateClass('flipInX animated');
        KTUtil.animateClass(login.find('.kt-login__forgot')[0], 'flipInX animated');

    }

    var handleFormSwitch = function() {
        $('#kt_login_forgot').click(function(e) {
            e.preventDefault();
            displayForgotForm();
        });

        $('#kt_login_forgot_cancel').click(function(e) {
            e.preventDefault();
            displaySignInForm();
        });

        $('#kt_login_signup').click(function(e) {
            e.preventDefault();
            displaySignUpForm();
        });

        $('#kt_login_signup_cancel').click(function(e) {
            e.preventDefault();
            displaySignInForm();
        });
    }
    
    var handleSignInFormSubmit = function() {
        $('#form_login').submit(function() {                                 
            $('#form_login').validate({
                rules: {
                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: true
                    }
                }
            });

            if (!form.valid()) {
                return;
            }

            // btn.addClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled', true);                    
            // $.ajax({
            //     headers: {
            //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //     },
            //     url: base_url + "/admin/login",
            //     type : "POST",
            //     // processData : false,
            //     data :{
            //         email : $('.email-ip').val(), 
            //         password : $('.pwd-ip').val()
            //     },
            //     dataType : "json",
            //     success : function(res){
            //         if(res.status){
            //             window.location.href = base_url+ "/admin" ;
            //         }else{
            //             setTimeout(function() {
            //                 btn.removeClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled', false);
            //                 showErrorMsg(form, 'danger', 'Incorrect username or password. Please try again.');
            //             }, 2000);
            //         }
                   
            //     } 
            // })

            
            // form.ajaxSubmit({
            //     url: base_url + "admin/login",
            //     type : "POST",
            //     success: function(response, status, xhr, $form) {
            //         // similate 2s delay
            //         console.log(response);                    
            //     	setTimeout(function() {
	        //             btn.removeClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled', false);
	        //             showErrorMsg(form, 'danger', 'Incorrect username or password. Please try again.');
            //         }, 2000);
            //     }
            // });
        });
    }

    var handleSignUpFormSubmit = function() {
        $('#kt_login_signup_submit').click(function(e) {
            e.preventDefault();

            var btn = $(this);
            var form = $(this).closest('form');

            form.validate({
                rules: {
                    fullname: {
                        required: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: true
                    },
                    rpassword: {
                        required: true
                    },
                    agree: {
                        required: true
                    }
                }
            });

            if (!form.valid()) {
                return;
            }

            btn.addClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled', true);

            form.ajaxSubmit({
                url: '',
                success: function(response, status, xhr, $form) {
                	// similate 2s delay
                	setTimeout(function() {
	                    btn.removeClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled', false);
	                    form.clearForm();
	                    form.validate().resetForm();

	                    // display signup form
	                    displaySignInForm();
	                    var signInForm = login.find('.kt-login__signin form');
	                    signInForm.clearForm();
	                    signInForm.validate().resetForm();

	                    showErrorMsg(signInForm, 'success', 'Thank you. To complete your registration please check your email.');
	                }, 2000);
                }
            });
        });
    }

    var handleForgotFormSubmit = function() {
        $('#kt_login_forgot_submit').click(function(e) {
            e.preventDefault();

            var btn = $(this);
            var form = $(this).closest('form');

            form.validate({
                rules: {
                    email: {
                        required: true,
                        email: true
                    }
                }
            });

            if (!form.valid()) {
                return;
            }

            btn.addClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled', true);

            form.ajaxSubmit({
                url: '',
                success: function(response, status, xhr, $form) { 
                	// similate 2s delay
                	setTimeout(function() {
                		btn.removeClass('kt-spinner kt-spinner--right kt-spinner--sm kt-spinner--light').attr('disabled', false); // remove
	                    form.clearForm(); // clear form
	                    form.validate().resetForm(); // reset validation states

	                    // display signup form
	                    displaySignInForm();
	                    var signInForm = login.find('.kt-login__signin form');
	                    signInForm.clearForm();
	                    signInForm.validate().resetForm();

	                    showErrorMsg(signInForm, 'success', 'Cool! Password recovery instruction has been sent to your email.');
                	}, 2000);
                }
            });
        });
    }

    // Public Functions
    return {
        // public functions
        init: function() {
            handleFormSwitch();
            handleSignInFormSubmit();
            handleSignUpFormSubmit();
            handleForgotFormSubmit();
        }
    };
}();

// Class Initialization
jQuery(document).ready(function() {
    KTLoginGeneral.init();

    var countFailPass = 0;

    $('body').on('click', '.signin_submit', function(){
        let $this = $(this);
        let form = $('.kt-login__signin');
        let email =form.find('input[name="email"]').val();
        let password = form.find('input[name="password"]').val();
        // Add loading icon
        $this.addClass('kt-spinner');
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': token
            },
            url: url_login,
            data: {email: email, password: password, countFailPass: countFailPass},
            dataType: 'json',
            method: 'Post',
            success: function(response){
                $('.mess-error').html('');
                if(response.error == true)
                {
                    countFailPass = response.countFailPass;
                    
                    if(response.message != '')
                    {
                        form.find('.mess-error').removeClass('text-success').addClass('text-danger').text(response.message);
                        $this.removeClass('kt-spinner');
                    }
                }
                else{
                    if(response.message != '')
                    {
                        form.find('.mess-error').removeClass('text-danger').addClass('text-success').text(response.message);
                    }
                    else{
                        window.location.href = redirect;
                    }
                }
            }
        });
    });

    $('body').on('click', '.forgot_submit', function(){
        let form = $('.kt-login__forgot');
        let email = form.find('input[name="email"]').val();
        let $this = $(this);
        
        // Add loading icon
        $this.addClass('kt-spinner');
        
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': token
            },
            url: url_forgot,
            data: {email: email},
            dataType: 'json',
            method: 'post',
            success: function(response){
                $('.mess-error').html('');
                if(response.error == true)
                {
                    if(response.message != '')
                    {
                        form.find('.mess-error').removeClass('text-success').addClass('text-danger').text(response.message);
                        $this.removeClass('kt-spinner');
                    }
                }
                else{
                    if(response.message != '')
                    {
                        $('.email-ip').remove();
                        $this.remove();
                        form.find('.mess-error').removeClass('text-danger').addClass('text-success').text(response.message);
                        setTimeout(function(){
                            window.location.href = redirect;
                        }, 3000);
                    }
                    else{
                        window.location.href = redirect;
                    }
                }
            }
        });
    });

});