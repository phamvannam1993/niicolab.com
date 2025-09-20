$(document).on('click', '.js-btn-save, .remove-like', function (e) {
    e.preventDefault();
    var postId = $(this).attr('post_id');
    var btn = $(this);
    var action = btn.hasClass('add-like') ? 'add' : 'remove';
    var csrfToken = $('meta[name="csrf-token"]').attr('content');

    if (authUserLoggedIn) {
        $.ajax({
            url: '/sync-favorites',
            method: 'POST',
            data: {
                post_id: postId,
                action: action,
                _token: csrfToken,
            },
            success: function (response) {
                if (response.success) {
                    if (action === 'add') {
                        btn.removeClass('add-like').addClass('saved remove-like text-danger');
                        btn.attr('title', 'Bỏ lưu tin này');
                    } else {
                        btn.removeClass('saved remove-like text-danger').addClass('add-like');
                        btn.attr('title', 'Lưu tin này');
                    }
                    location.reload();
                }
            },
            error: function () {
                alert('Đã xảy ra lỗi, vui lòng thử lại.');
            }
        });
    } else {
        alert("Vui lòng đăng nhập để lưu tin yêu thích.");
    }
});
