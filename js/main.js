(function ($) {
    'use strict';

    $(document).ready(function () {

        $('#nav-toggle').on('click', function () {
            var open = $('#nav-links').toggleClass('open').hasClass('open');
            $(this).attr('aria-expanded', open);
        });

        $(document).on('click', '.tab-btn', function () {
            var id  = $(this).data('tab');
            var wrap = $(this).closest('.tab-section');
            wrap.find('.tab-btn').removeClass('active');
            wrap.find('.tab-content').removeClass('active');
            $(this).addClass('active');
            wrap.find('#' + id).addClass('active');
        });

        $(document).on('click', '.accordion-header', function () {
            var body   = $(this).next('.accordion-body');
            var isOpen = body.hasClass('open');

            $(this).closest('.accordion').find('.accordion-body.open').removeClass('open');
            $(this).closest('.accordion').find('.accordion-header.open').removeClass('open');

            if (!isOpen) {
                $(this).addClass('open');
                body.addClass('open');
            }
        });

        $('#newsletter-form').on('submit', function (e) {
            e.preventDefault();
            var form = $(this);
            var btn  = form.find('[type="submit"]');
            var msg  = form.find('.form-message');

            btn.prop('disabled', true).text('Sending...');

            $.post(giAjax.ajaxUrl, {
                action : 'gi_subscribe',
                nonce  : giAjax.nonce,
                email  : form.find('[name="email"]').val(),
                name   : form.find('[name="name"]').val() || '',
            })
            .done(function (res) {
                if (res.success) {
                    msg.html('<p class="alert alert-success">' + res.data.message + '</p>');
                    form[0].reset();
                } else {
                    msg.html('<p class="alert alert-error">' + res.data.message + '</p>');
                }
            })
            .fail(function () {
                msg.html('<p class="alert alert-error">Network error. Please try again.</p>');
            })
            .always(function () {
                btn.prop('disabled', false).text('Subscribe');
            });
        });

        $('#contact-form').on('submit', function (e) {
            e.preventDefault();
            var form = $(this);
            var btn  = form.find('[type="submit"]');
            var msg  = form.find('.form-message');

            btn.prop('disabled', true).text('Sending...');

            $.post(giAjax.ajaxUrl, {
                action  : 'gi_contact',
                nonce   : giAjax.nonce,
                name    : form.find('[name="name"]').val(),
                email   : form.find('[name="email"]').val(),
                subject : form.find('[name="subject"]').val() || '',
                message : form.find('[name="message"]').val(),
            })
            .done(function (res) {
                if (res.success) {
                    msg.html('<p class="alert alert-success">' + res.data.message + '</p>');
                    form[0].reset();
                } else {
                    msg.html('<p class="alert alert-error">' + res.data.message + '</p>');
                }
            })
            .fail(function () {
                msg.html('<p class="alert alert-error">Network error. Please try again.</p>');
            })
            .always(function () {
                btn.prop('disabled', false).text('Send Message');
            });
        });
    });

})(jQuery);
