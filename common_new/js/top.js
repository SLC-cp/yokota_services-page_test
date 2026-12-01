

// 1000pxスクロールしたら#hd_navに.fixedを追加する
(function($) {
	$(function() {
		var $header = $('.gnav');
		setTimeout(function(){
			$(window).scroll(function() {
				if ($(window).scrollTop() > 1000) {
					$header.addClass('fixed');
				} else {
					$header.removeClass('fixed');
				}
			});
		}, 100);

	});
})(jQuery);



var headerHeight = 0;
// var headerHeight = jQuery('.gnav').outerHeight();

// ページ内のアンカーへスクロール
jQuery('a[href*="#"]').click(function () {
    var $header = $('.gnav');
	$header.addClass('fixed');

	var target = jQuery(this.hash === '' ? 'html' : this.hash);
	var position = target.offset().top - headerHeight - 80;
	if (target.length) {
		jQuery('html, body').animate({scrollTop:position}, 200,);
	}
});

// ページ外のアンカーへスクロール
var urlHash = location.hash;
if(urlHash) {
    var $header = $('.gnav');
	$header.addClass('fixed');

	var target = jQuery(urlHash);
	var position = target.offset().top - headerHeight - 80;
	// どこからスクロールさせるか ※一番上ならscrollTop(0)
	jQuery('body,html').stop().scrollTop(position);
	setTimeout(function(){
		jQuery('body,html').stop().animate({scrollTop:position}, 200, );
	}, 100);
}



// ページ内リンククリック時にドロワーナビ開閉
$(function() {
	// ボタンをクリックしたら発動
	$('.drawer_sub_menu-lists').click(function() {
		// もしチェックが入っていたら
		if ($('input[name="nav-input"]').prop('checked')) {
			// チェックを外す
			$('input[name="nav-input"]').prop('checked', false);
			// もしチェックが外れていたら
		} else {
			// チェックを入れる
			$('input[name="nav-input"]').prop('checked', true);
		}
	});
});


document.getElementById('drawer_sub_menu-lists').addEventListener('click', function() {
// checkboxを取得
var checkbox = document.getElementById('drawer_sub_menu-input');

// checkboxの状態をトグルする
checkbox.checked = false;
});

