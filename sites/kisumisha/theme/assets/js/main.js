/**
 * 木澄舎工務店テーマ メインスクリプト
 * - モバイルメニューの開閉
 */
(function () {
	'use strict';

	var toggle = document.getElementById('navToggle');
	var nav = document.getElementById('globalNav');

	if (!toggle || !nav) {
		return;
	}

	toggle.addEventListener('click', function () {
		var isOpen = nav.classList.toggle('is-open');
		toggle.classList.toggle('is-open', isOpen);
		toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
	});

	// メニュー内リンクを押したら閉じる（モバイル）
	nav.addEventListener('click', function (event) {
		if (event.target.tagName === 'A') {
			nav.classList.remove('is-open');
			toggle.classList.remove('is-open');
			toggle.setAttribute('aria-expanded', 'false');
		}
	});
})();
