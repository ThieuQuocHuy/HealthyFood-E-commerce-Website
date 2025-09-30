$(function () {
    Menu.init();
});

var Menu = function () {
    return {
        init: function () {
            this.events();
            lightbox.option({
                disableScrolling: true,
                alwaysShowNavOnTouchDevices: true,
            });
            if ($('#cart-error').length > 0 && $('#cart-error').text() != '') {
                popup.alert($('#cart-error').text());
            }
        },
        events: function () {
            $('.time-week a').click(function () {
                var that = $(this);
                var tab = that.closest('.table-menu');

                let actived = $('.time-week .time.active', tab);
                if ((that.hasClass('next') && actived.next('.time').length === 0) || (that.hasClass('prev') && actived.prev('.time').length === 0)) {
                    return false;
                }
                $('.time-week a', tab).addClass('active');
                $('.time-week .time', tab).removeClass('active');
                if (that.hasClass('next')) {
                    actived.next('.time').addClass('active');
                    actived = $('.time-week .time.active', tab);
                    if (actived.next('.time').length === 0) {
                        $('.time-week a.next', tab).removeClass('active');
                    }
                }else{
                    actived.prev().addClass('active');
                    actived = $('.time-week .time.active', tab);
                    if (actived.prev('.time').length === 0) {
                        $('.time-week a.prev', tab).removeClass('active');
                    }
                }
                let id = actived.attr('data-id');

                $('.tab-item', tab).removeClass('active');
                $('.tab-item.'+id, tab).addClass('active');

                $('.nav.nav-pills', tab).removeClass('active');
                $('.nav.nav-pills.'+id, tab).addClass('active');
            });

            $('.tab-pane').click(function () {
                const img = $(this).closest('.tab-item').data('img');
                if (img !== undefined && img !== '') {
                    $('#img-menu').attr('href', img);
                    $('#img-menu img').attr('src', img);
                    $('#img-menu').trigger('click');
                }
            })
        }
    }
}();
