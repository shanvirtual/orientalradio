(function () {
	function ready(callback) {
		if (document.readyState === "loading") {
			document.addEventListener("DOMContentLoaded", callback);
			return;
		}

		callback();
	}

	ready(function () {
		var dropdown = document.getElementById("hidden-search-form");
		var searchToggle = document.querySelector("[data-or-search-toggle]");
		var searchInput = document.getElementById("gsc-input");
		var searchForm = document.querySelector("[data-or-custom-search]");
		var goTop = document.querySelector("[data-or-scroll-top]");
		var toolbar = document.querySelector("[data-or-floating-toolbar]");
		var fontButtons = {
			increase: document.querySelector("[data-or-font-action='increase']"),
			decrease: document.querySelector("[data-or-font-action='decrease']"),
			reset: document.querySelector("[data-or-font-action='reset']"),
		};
		var fontStorageKey = "orientalradio-font-level";
		var fontLevelClasses = ["float-fs-1", "float-fs-2", "float-fs-3"];
		var maxFontLevel = 3;
		var visibleClass = "is-visible";
		var body = document.body;

		function clampFontLevel(level) {
			var numericLevel = parseInt(level, 10);

			if (isNaN(numericLevel)) {
				return 0;
			}

			if (numericLevel < 0) {
				return 0;
			}

			if (numericLevel > maxFontLevel) {
				return maxFontLevel;
			}

			return numericLevel;
		}

		function getStoredFontLevel() {
			var currentLevel = 0;
			var storedLevel;
			var index;

			if (body) {
				for (index = 0; index < fontLevelClasses.length; index += 1) {
					if (body.classList.contains(fontLevelClasses[index])) {
						return index + 1;
					}
				}
			}

			try {
				storedLevel = window.localStorage.getItem(fontStorageKey);
			} catch (error) {
				storedLevel = null;
			}

			if (storedLevel !== null) {
				currentLevel = clampFontLevel(storedLevel);
			}

			return currentLevel;
		}

		function updateFontButtons(level) {
			if (fontButtons.increase) {
				fontButtons.increase.disabled = level >= maxFontLevel;
			}

			if (fontButtons.decrease) {
				fontButtons.decrease.disabled = level <= 0;
			}

			if (fontButtons.reset) {
				fontButtons.reset.disabled = level === 0;
			}
		}

		function applyFontLevel(level) {
			var nextLevel = clampFontLevel(level);
			var index;

			if (!body) {
				return;
			}

			for (index = 0; index < fontLevelClasses.length; index += 1) {
				body.classList.remove(fontLevelClasses[index]);
			}

			if (nextLevel > 0) {
				body.classList.add("float-fs-" + nextLevel);
			}

			body.setAttribute("data-or-font-level", String(nextLevel));
			updateFontButtons(nextLevel);

			try {
				window.localStorage.setItem(fontStorageKey, String(nextLevel));
			} catch (error) {
				/* Local storage can be unavailable in privacy-focused browsers. */
			}
		}

		function getBottomOccupancy(element) {
			var styles;
			var rect;

			if (!element) {
				return 0;
			}

			styles = window.getComputedStyle(element);

			if (
				styles.display === "none" ||
				styles.visibility === "hidden" ||
				styles.opacity === "0"
			) {
				return 0;
			}

			rect = element.getBoundingClientRect();

			if (!rect.height || rect.top >= window.innerHeight || rect.bottom <= 0) {
				return 0;
			}

			return Math.max(0, window.innerHeight - rect.top);
		}

		function syncFloatingOffset() {
			var audioWrapper;
			var floatingToggle;
			var bottomOffset;

			if (!toolbar) {
				return;
			}

			audioWrapper = document.getElementById("audioWrapper");
			floatingToggle = document.getElementById("floatingToggle");
			bottomOffset = Math.max(
				getBottomOccupancy(audioWrapper),
				getBottomOccupancy(floatingToggle)
			);

			document.documentElement.style.setProperty(
				"--or-floating-extra-offset",
				bottomOffset ? bottomOffset + 16 + "px" : "0px"
			);
		}

		function closeSearch() {
			if (!dropdown) {
				return;
			}

			dropdown.classList.remove(visibleClass);
		}

		function openSearch() {
			if (!dropdown) {
				return;
			}

			dropdown.classList.add(visibleClass);

			if (searchInput) {
				window.setTimeout(function () {
					searchInput.focus();
				}, 100);
			}
		}

		if (searchToggle && dropdown) {
			searchToggle.addEventListener("click", function (event) {
				event.preventDefault();

				if (dropdown.classList.contains(visibleClass)) {
					closeSearch();
					return;
				}

				openSearch();
			});

			document.addEventListener("click", function (event) {
				if (!dropdown.classList.contains(visibleClass)) {
					return;
				}

				if (dropdown.contains(event.target) || searchToggle.contains(event.target)) {
					return;
				}

				closeSearch();
			});

			document.addEventListener("keydown", function (event) {
				if (event.key === "Escape") {
					closeSearch();
				}
			});
		}

		if (searchForm && searchInput) {
			searchForm.addEventListener("submit", function (event) {
				var query = searchInput.value.trim();

				if (!query) {
					return;
				}

				event.preventDefault();

				var baseUrl = "/";

				if (window.orientalRadioTheme && window.orientalRadioTheme.searchPageUrl) {
					baseUrl = window.orientalRadioTheme.searchPageUrl;
				}

				window.location.href =
					baseUrl +
					"#gsc.tab=0&gsc.q=" +
					encodeURIComponent(query) +
					"&gsc.sort=";
			});
		}

		if (fontButtons.increase || fontButtons.decrease || fontButtons.reset) {
			applyFontLevel(getStoredFontLevel());

			Object.keys(fontButtons).forEach(function (action) {
				var button = fontButtons[action];

				if (!button) {
					return;
				}

				button.addEventListener("click", function () {
					var currentLevel = getStoredFontLevel();

					if (action === "increase") {
						applyFontLevel(currentLevel + 1);
						return;
					}

					if (action === "decrease") {
						applyFontLevel(currentLevel - 1);
						return;
					}

					applyFontLevel(0);
				});
			});
		}

		if (toolbar) {
			var audioWrapper = document.getElementById("audioWrapper");
			var floatingToggle = document.getElementById("floatingToggle");

			window.addEventListener("resize", syncFloatingOffset);
			document.addEventListener("click", function () {
				window.setTimeout(syncFloatingOffset, 60);
			});

			if (window.MutationObserver) {
				[audioWrapper, floatingToggle].forEach(function (element) {
					var observer;

					if (!element) {
						return;
					}

					observer = new MutationObserver(syncFloatingOffset);
					observer.observe(element, {
						attributes: true,
						attributeFilter: ["class", "style"],
					});
				});
			}

			syncFloatingOffset();
		}

		if (goTop) {
			var toggleGoTop = function () {
				var isActive = window.scrollY > 300;

				goTop.classList.toggle("show", isActive);
				goTop.setAttribute("aria-disabled", isActive ? "false" : "true");
				syncFloatingOffset();
			};

			goTop.addEventListener("click", function (event) {
				event.preventDefault();
				window.scrollTo({ top: 0, behavior: "smooth" });
			});

			window.addEventListener("scroll", toggleGoTop, { passive: true });
			toggleGoTop();
		}
	});
})();
