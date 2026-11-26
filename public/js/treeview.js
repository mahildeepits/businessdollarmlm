$(function(){
    $('body').on('mouseover touchstart', "img.user-img", function(){
        $('.span_username').html($(this).data('id'));
        $('.sponsor-details').html($(this).data('name'));
        $('.sponsor').html('<b>' + $(this).data('sponsor') + '</b>');
        $('.user_join_date').html($(this).data('joindate'));
        $('.joining_kit').html($(this).data('kit'));
        $('.deposit_amount').html('$' + ($(this).data('deposit') || '0.00'));
        $('.left_count').html($(this).data('left'));
        $('.right_count').html($(this).data('right'));
    });
});

function getTree(userId = null){
    let tree_number = $('input[name=tree_number]').val() || 1;
    let baseUrl = (typeof route === 'function') ? route() : '';
    $.ajax({
        type: 'GET',
        url: baseUrl + '/member/binary/tree/' + tree_number,
        data: {
            username: userId
        },
        success: function(result){
            $('#tree').html(result);

            // Format username cards consistently
            $('#tree .username').each(function() {
                var $this = $(this);
                if ($this.text().trim() === 'Blank') {
                    $this.addClass('blank-node');
                } else if (!$this.find('b').length) {
                    var textNodes = $this.contents().filter(function() { 
                        return this.nodeType === 3 && this.nodeValue.trim().length > 0; 
                    });
                    if (textNodes.length > 0) {
                        var textVal = textNodes[0].nodeValue.trim();
                        $(textNodes[0]).replaceWith('<b>' + textVal + '</b>');
                    }
                }
            });

            if ($.fn.easyTooltip) {
                $("img.user-img").easyTooltip({useElement: "user_1"});
            }

            if (typeof centerTree === 'function') {
                setTimeout(centerTree, 150);
            }
        }
    });
}

function handleEmptyNode(position, parent, sponsor, path){
    if(parent && parent.trim() !== ''){
        window.location.href = path + '?position=' + position + '&parent=' + encodeURIComponent(parent.trim()) + '&sponsor=' + encodeURIComponent(sponsor.trim());
    }
}
