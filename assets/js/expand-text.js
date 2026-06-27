(function () {
	function initExpandText(root) {
		if (!root || root.getAttribute('data-expand-text-initialized') === '1') {
			return;
		}

		root.setAttribute('data-expand-text-initialized', '1');

		var needsToggle = root.getAttribute('data-needs-toggle') === '1';
		if (!needsToggle) {
			return;
		}

		var enableLess = root.getAttribute('data-enable-less') === '1';
		var inlineWrap = root.querySelector('.expand-text-inline');
		var full = root.querySelector('.expand-text-full');
		var moreBtn = root.querySelector('.expand-text-toggle-more');
		var lessWrap = root.querySelector('.expand-text-toggle-bottom');
		var lessBtn = root.querySelector('.expand-text-toggle-less');

		if (!inlineWrap || !full || !moreBtn) {
			return;
		}

		function expand() {
			inlineWrap.hidden = true;
			full.hidden = false;
			moreBtn.setAttribute('aria-expanded', 'true');

			if (enableLess && lessWrap) {
				lessWrap.hidden = false;
			}
		}

		function collapse() {
			full.hidden = true;
			inlineWrap.hidden = false;
			moreBtn.setAttribute('aria-expanded', 'false');

			if (lessWrap) {
				lessWrap.hidden = true;
			}
		}

		moreBtn.addEventListener('click', function () {
			expand();
		});

		if (enableLess && lessBtn) {
			lessBtn.addEventListener('click', function () {
				collapse();
			});
		}
	}

	function boot() {
		document.querySelectorAll('.expand-text-wrap').forEach(initExpandText);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction(
			'frontend/element_ready/expand_text.default',
			function ($scope) {
				var el = $scope[0].querySelector('.expand-text-wrap');
				if (el) {
					initExpandText(el);
				}
			}
		);
	}
})();
