(function($){
    $(document).on('click', '.avq-choice', function(e){
        e.preventDefault();
        var btn = $(this);
        var container = btn.closest('.avq-quiz');
        var qid = container.data('qid');
        var choice = btn.data('choice');
        var nonce = avq.nonce; // using rest nonce as a simple token
        btn.prop('disabled', true);
        $.post(avq.ajax_url, {
            action: 'avq_vote',
            question_id: qid,
            choice: choice,
            nonce: nonce
        }).done(function(resp){
            if (resp.success) {
                renderResults(container, resp.data);
            } else {
                alert(resp.data || resp.success === false && resp.data || 'Error');
            }
        }).fail(function(xhr){
            var msg = 'Vote failed';
            if (xhr.responseJSON && xhr.responseJSON.data) msg = xhr.responseJSON.data;
            alert(msg);
        }).always(function(){
            btn.prop('disabled', false);
        });
    });

    function renderResults(container, data) {
        var html = '<ul class="avq-results-list">';
        for (var i=0;i<data.choices.length;i++) {
            html += '<li>'+escapeHtml(data.choices[i])+' — <strong>'+ (data.percent[i]||0) +'%</strong> ('+(data.counts[i]||0)+')</li>';
        }
        html += '</ul>';
        html += '<p>Total votes: '+ (data.total||0) +'</p>';
        container.find('.avq-choices').hide();
        container.find('.avq-result').html(html).show();
    }

    function escapeHtml(text) {
        return $('<div/>').text(text).html();
    }

})(jQuery);
