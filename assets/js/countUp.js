(function($) {
    'use strict';

    jQuery(document).on('ready', function() {
        var counted = 0;

        $(window).scroll(function() {
            var $counter = $('.counter');

            if ($counter.length === 0) {
                return;
            }

            var oTop = $counter.offset().top - window.innerHeight;

            if (counted === 0 && $(window).scrollTop() > oTop) {
                $('.counter__number').each(function() {
                    var $this = $(this),
                        countTo = $this.attr('data-count');

                    $({ countNum: $this.text() }).animate(
                        {
                            countNum: countTo
                        },
                        {
                            duration: 2000,
                            easing: 'swing',
                            step: function() {
                                $this.text(Math.floor(this.countNum));
                            },
                            complete: function() {
                                $this.text(this.countNum);
                            }
                        }
                    );
                });
                counted = 1;
            }
        });
    });
})(jQuery);
