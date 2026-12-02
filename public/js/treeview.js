function populateTooltipDetails($el) {
    $('.span_username').html($el.data('id'));
    $('.sponsor-details').html($el.data('name'));
    $('.sponsor').html('<b>' + $el.data('sponsor') + '</b>');
    $('.user_join_date').html($el.data('joindate'));
    $('.joining_kit').html($el.data('kit'));
    $('.deposit_amount').html('$' + ($el.data('deposit') || '0.00'));
}

$(function(){
    $('body').on('mouseenter touchstart', "img.user-img", function(){
        populateTooltipDetails($(this));
        var $tooltip = $('#easyTooltip');
        if ($tooltip.length) {
            $tooltip.html($('#user_1').html());
        }
    });
});

function getTree(userId = null){
    let tree_number = $('input[name=tree_number]').val() || 1;
    let baseUrl = (typeof route === 'function') ? route() : '';
    $('#tree').html('<div class="text-center py-5 text-muted"><i class="fa fa-spinner fa-spin fa-2x mb-2" style="color:#b58a2d;"></i><div class="small">Loading Level Tree...</div></div>');
    $.ajax({
        type: 'GET',
        url: baseUrl + '/member/binary/tree/' + tree_number,
        data: {
            username: userId
        },
        success: function(result){
            $('#tree').html(result);

            if ($.fn.easyTooltip) {
                $("img.user-img").on('mouseenter', function() {
                    populateTooltipDetails($(this));
                }).easyTooltip({useElement: "user_1"});
            }
        }
    });
}
