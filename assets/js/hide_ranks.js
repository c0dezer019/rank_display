(function () {
	var rankNames = window.rankDisplayNames || [];
	var characterRankLabels = window.characterRankDisplayLabels || [];

	function stripRankPrefix(element) {
		var text = element.textContent.trim();
		for (var i = 0; i < rankNames.length; i++) {
			var prefix = rankNames[i] + ' ';
			if (text.toLowerCase().indexOf(prefix.toLowerCase()) === 0) {
				element.textContent = text.substring(prefix.length);
				return;
			}
		}
	}

	function stripCharacterRanks() {
		if (!document.body || !window.NodeFilter) {
			return;
		}

		var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
		var node;
		while ((node = walker.nextNode())) {
			var parent = node.parentElement;
			if (!parent || /^(SCRIPT|STYLE|TEXTAREA|INPUT|OPTION)$/i.test(parent.tagName)) {
				continue;
			}

			characterRankLabels.forEach(function (entry) {
				if (entry.display) {
					node.nodeValue = node.nodeValue.split(entry.display).join(entry.name);
				}
			});
		}
	}

	function hideRanks() {
		stripCharacterRanks();
		document.querySelectorAll('h1, h2, strong, a[href*="personnel/character/"]').forEach(stripRankPrefix);

		document.querySelectorAll('img[src*="/ranks/"]').forEach(function (image) {
			var rankName = (image.getAttribute('alt') || '').trim();
			var row = image.closest('tr');
			var name = row ? row.querySelector('strong') : null;

			if (rankName && name) {
				var text = name.textContent.trim();
				var prefix = rankName + ' ';
				if (text.toLowerCase().indexOf(prefix.toLowerCase()) === 0) {
					name.textContent = text.substring(prefix.length);
				}
			}

			var cell = image.closest('td');
			if (cell) {
				cell.remove();
			} else {
				image.remove();
			}
		});

		document.querySelectorAll('select[name="rank"], #rank, #rank_img').forEach(function (element) {
			var field = element.closest('p') || element.parentElement;
			if (field) {
				field.remove();
			}
		});

		document.querySelectorAll('kbd').forEach(function (label) {
			if (label.textContent.trim().toLowerCase() === 'rank') {
				var field = label.closest('p') || label.parentElement;
				if (field) {
					field.remove();
				}
			}
		});

		document.querySelectorAll('a').forEach(function (link) {
			var text = link.textContent.trim().toLowerCase();
			if (text.indexOf('rank history') !== -1 || text.indexOf('rankhistory') !== -1) {
				var panel = link.getAttribute('href');
				var tab = link.closest('li');
				if (tab) {
					tab.remove();
				}
				if (panel && panel.charAt(0) === '#') {
					var content = document.querySelector(panel);
					if (content) {
						content.remove();
					}
				}
			}

			var href = (link.getAttribute('href') || '').toLowerCase();
			if (href.indexOf('/manage/ranks') !== -1 || href.indexOf('/site/catalogueranks') !== -1) {
				link.remove();
			}
		});

		document.querySelectorAll('option').forEach(function (option) {
			var value = (option.value || '').toLowerCase();
			if (value.indexOf('/site/catalogueranks') !== -1 || value.indexOf('/manage/ranks') !== -1) {
				option.remove();
			}
		});

		document.querySelectorAll('tr').forEach(function (row) {
			var text = row.textContent.toLowerCase();
			if (text.indexOf('site/catalogueranks') !== -1 || text.indexOf('rank catalogue') !== -1 || text.indexOf('manage/ranks') !== -1) {
				row.remove();
			}
		});
	}

	hideRanks();

	if (window.MutationObserver) {
		new MutationObserver(hideRanks).observe(document.documentElement, { childList: true, subtree: true });
	}
}());
