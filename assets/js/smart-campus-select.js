(function () {
    'use strict';

    if (window.__SmartCampusSelectInitialized) return;
    window.__SmartCampusSelectInitialized = true;

    var CHEVRON_SVG = '<svg width="14" height="14" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 7.5L10 12.5L15 7.5"/></svg>';
    var CHECK_SVG = '<svg width="14" height="14" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 10.5L8.2 14.2L15.5 6.5"/></svg>';
    var SEARCH_SVG = '<svg width="13" height="13" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="9" r="6"/><path d="M14 14L18 18"/></svg>';

    var activeInstance = null;
    var nativeValueDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
    var nativeIndexDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'selectedIndex');

    function shouldSkip(select) {
        if (!select || select.tagName !== 'SELECT') return true;
        if (select.__scSelect) return true;
        if (select.multiple) return true;
        if (select.size && parseInt(select.size, 10) > 1) return true;
        if (select.getAttribute('data-native-select') === 'true') return true;
        if (select.classList.contains('select2-hidden-accessible')) return true;
        if (select.closest('.dataTables_length')) return true;
        if (select.classList.contains('sc-select-native-hidden')) return true;
        return false;
    }

    function parseCodeLabel(text) {
        var trimmed = (text || '').trim();
        // Match "[CODE] Rest of label"
        var mBracket = trimmed.match(/^\[([A-Za-z0-9._-]+)\]\s*(.+)$/);
        if (mBracket) {
            return { code: mBracket[1], rest: mBracket[2] };
        }
        // Match "CPL-01 — Description" or "CPL-01 - Description"
        var mCpl = trimmed.match(/^((?:CPL|CPMK|PL|MK)[-\s]?\d+[A-Za-z0-9.]*)\s*(?:—|-|:)\s*(.+)$/i);
        if (mCpl) {
            return { code: mCpl[1], rest: mCpl[2] };
        }
        return { code: null, rest: trimmed };
    }

    function createLabelFragment(text, isPlaceholder) {
        var frag = document.createDocumentFragment();
        if (isPlaceholder) {
            frag.appendChild(document.createTextNode((text || '').trim()));
            return frag;
        }
        var parsed = parseCodeLabel(text);
        if (parsed.code) {
            var badge = document.createElement('span');
            badge.className = 'sc-select-code-badge';
            badge.textContent = parsed.code;
            frag.appendChild(badge);
            var span = document.createElement('span');
            span.className = 'sc-select-option-text';
            span.textContent = parsed.rest;
            frag.appendChild(span);
        } else {
            var plain = document.createElement('span');
            plain.className = 'sc-select-option-text';
            plain.textContent = parsed.rest;
            frag.appendChild(plain);
        }
        return frag;
    }

    function detectThemeAndSizing(select) {
        var cls = select.className || '';
        var isDark = /(^|\s)(text-white|bg-slate-800|bg-slate-900|bg-white\/10|bg-white\/20)(\s|$)/.test(cls);
        var isBlock = /(^|\s)(w-full|form-control|custom-select)(\s|$)/.test(cls);
        var isSmall = /(^|\s)(text-xs|text-\[11px\]|form-control-sm)(\s|$)/.test(cls) && !/(^|\s)form-control(\s|$)/.test(cls);
        var isLarge = /(^|\s)form-control(\s|$)/.test(cls) || (select.style && parseInt(select.style.height, 10) >= 42);
        return { isDark: isDark, isBlock: isBlock, isSmall: isSmall, isLarge: isLarge };
    }

    function copyLayoutClasses(select, wrap) {
        var layoutPatterns = [
            /^w-/, /^sm:w-/, /^md:w-/, /^lg:w-/, /^xl:w-/,
            /^min-w-/, /^max-w-/, /^flex-1$/, /^flex-auto$/, /^flex-none$/, /^shrink-0$/, /^grow$/
        ];
        Array.prototype.forEach.call(select.classList, function (c) {
            for (var i = 0; i < layoutPatterns.length; i++) {
                if (layoutPatterns[i].test(c)) {
                    wrap.classList.add(c);
                    break;
                }
            }
        });
    }

    function closeActive(refocusTrigger) {
        if (!activeInstance) return;
        var inst = activeInstance;
        activeInstance = null;
        inst.close(refocusTrigger);
    }

    function SmartSelect(select) {
        this.select = select;
        this.isOpen = false;
        this.panel = null;
        this.searchInput = null;
        this.listEl = null;
        this.highlightedIdx = -1;
        this.optionNodes = [];

        this.build();
        this.bindEvents();
        this.syncDisplay();
    }

    SmartSelect.prototype.build = function () {
        var select = this.select;
        var meta = detectThemeAndSizing(select);

        var wrap = document.createElement('div');
        wrap.className = 'sc-select-wrap';
        if (meta.isBlock) wrap.classList.add('sc-select-block');
        if (meta.isDark) wrap.classList.add('sc-theme-dark');
        if (meta.isLarge) wrap.classList.add('sc-size-lg');
        else if (meta.isSmall) wrap.classList.add('sc-size-sm');
        copyLayoutClasses(select, wrap);

        // Preserve explicit inline width/min-width if set on select
        if (select.style && select.style.width) {
            wrap.style.width = select.style.width;
        }
        if (select.style && select.style.minWidth) {
            wrap.style.minWidth = select.style.minWidth;
        }
        if (select.style && select.style.maxWidth) {
            wrap.style.maxWidth = select.style.maxWidth;
        }

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'sc-select-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        if (select.disabled) trigger.disabled = true;
        if (select.style && select.style.height) {
            trigger.style.minHeight = select.style.height;
        }

        var label = document.createElement('span');
        label.className = 'sc-select-label';

        var chevron = document.createElement('span');
        chevron.className = 'sc-select-chevron';
        chevron.innerHTML = CHEVRON_SVG;

        trigger.appendChild(label);
        trigger.appendChild(chevron);

        // Insert wrapper around native select
        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);
        wrap.appendChild(trigger);

        select.classList.add('sc-select-native-hidden');
        select.setAttribute('tabindex', '-1');
        select.setAttribute('aria-hidden', 'true');

        this.wrap = wrap;
        this.trigger = trigger;
        this.labelEl = label;
    };

    SmartSelect.prototype.syncDisplay = function () {
        var select = this.select;
        this.trigger.disabled = !!select.disabled;

        var opt = select.options && select.selectedIndex >= 0 ? select.options[select.selectedIndex] : null;
        var text = opt ? opt.textContent.trim() : '';
        var isPlaceholder = !opt || opt.value === '' || opt.disabled;

        this.labelEl.innerHTML = '';
        this.labelEl.classList.toggle('is-placeholder', isPlaceholder);
        this.labelEl.appendChild(createLabelFragment(text || '-- Pilih --', isPlaceholder));
        this.trigger.title = text;

        if (!isPlaceholder) {
            this.trigger.classList.remove('is-invalid');
        }
    };

    SmartSelect.prototype.bindEvents = function () {
        var self = this;
        var select = this.select;

        // Intercept programmatic .value & .selectedIndex assignments
        if (nativeValueDesc && nativeValueDesc.set && nativeValueDesc.get) {
            try {
                Object.defineProperty(select, 'value', {
                    configurable: true,
                    get: function () {
                        return nativeValueDesc.get.call(this);
                    },
                    set: function (val) {
                        nativeValueDesc.set.call(this, val);
                        self.syncDisplay();
                    }
                });
            } catch (e) {}
        }
        if (nativeIndexDesc && nativeIndexDesc.set && nativeIndexDesc.get) {
            try {
                Object.defineProperty(select, 'selectedIndex', {
                    configurable: true,
                    get: function () {
                        return nativeIndexDesc.get.call(this);
                    },
                    set: function (val) {
                        nativeIndexDesc.set.call(this, val);
                        self.syncDisplay();
                    }
                });
            } catch (e) {}
        }

        // Sync if native change fires externally
        select.addEventListener('change', function () {
            self.syncDisplay();
        });

        // Sync on parent form reset
        if (select.form) {
            select.form.addEventListener('reset', function () {
                setTimeout(function () {
                    self.syncDisplay();
                }, 0);
            });
        }

        // HTML5 required validation UX
        select.addEventListener('invalid', function (e) {
            e.preventDefault();
            self.trigger.classList.add('is-invalid');
            self.trigger.scrollIntoView({ behavior: 'smooth', block: 'center' });
            self.open();
        });

        // Clicking trigger toggles panel
        this.trigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (self.select.disabled) return;
            if (self.isOpen) {
                closeActive(true);
            } else {
                self.open();
            }
        });

        // Keyboard support on trigger
        this.trigger.addEventListener('keydown', function (e) {
            if (self.select.disabled) return;
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp' || e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                if (!self.isOpen) {
                    self.open();
                }
            }
        });

        // Watch dynamic <option> changes inside <select>
        this.optionObserver = new MutationObserver(function () {
            self.syncDisplay();
            if (self.isOpen) {
                self.renderOptions(self.searchInput ? self.searchInput.value : '');
            }
        });
        this.optionObserver.observe(select, { childList: true, subtree: true, attributes: true, attributeFilter: ['disabled', 'selected', 'label'] });
    };

    SmartSelect.prototype.open = function () {
        if (activeInstance && activeInstance !== this) {
            closeActive(false);
        }
        this.isOpen = true;
        activeInstance = this;
        this.trigger.classList.add('is-open');
        this.trigger.setAttribute('aria-expanded', 'true');

        this.createPanel();
        this.positionPanel();

        if (this.searchInput) {
            var si = this.searchInput;
            setTimeout(function () {
                si.focus({ preventScroll: true });
            }, 15);
        }
    };

    SmartSelect.prototype.createPanel = function () {
        var self = this;
        var panel = document.createElement('div');
        panel.className = 'sc-select-panel';
        panel.setAttribute('role', 'listbox');

        var totalOpts = this.select.options ? this.select.options.length : 0;
        if (totalOpts >= 6) {
            var searchBox = document.createElement('div');
            searchBox.className = 'sc-select-search-box';

            var searchIcon = document.createElement('span');
            searchIcon.className = 'sc-select-search-icon';
            searchIcon.innerHTML = SEARCH_SVG;

            var searchInput = document.createElement('input');
            searchInput.type = 'text';
            searchInput.className = 'sc-select-search-input';
            searchInput.placeholder = 'Cari pilihan...';
            searchInput.autocomplete = 'off';

            searchInput.addEventListener('input', function () {
                self.renderOptions(searchInput.value);
                self.positionPanel();
            });
            searchInput.addEventListener('keydown', function (e) {
                self.handlePanelKeydown(e);
            });

            searchBox.appendChild(searchIcon);
            searchBox.appendChild(searchInput);
            panel.appendChild(searchBox);
            this.searchInput = searchInput;
        } else {
            this.searchInput = null;
        }

        var listEl = document.createElement('div');
        listEl.className = 'sc-select-list';
        panel.appendChild(listEl);

        panel.addEventListener('mousedown', function (e) {
            e.stopPropagation();
        });
        panel.addEventListener('click', function (e) {
            e.stopPropagation();
        });

        document.body.appendChild(panel);
        this.panel = panel;
        this.listEl = listEl;

        this.renderOptions('');

        // Scroll selected item into view
        var selBtn = listEl.querySelector('.sc-select-option.is-selected');
        if (selBtn) {
            setTimeout(function () {
                selBtn.scrollIntoView({ block: 'nearest' });
            }, 0);
        }
    };

    SmartSelect.prototype.renderOptions = function (query) {
        var self = this;
        var q = (query || '').toLowerCase().trim();
        var select = this.select;
        var listEl = this.listEl;
        if (!listEl) return;

        listEl.innerHTML = '';
        this.optionNodes = [];
        this.highlightedIdx = -1;

        var currentVal = select.value;
        var currentIdx = select.selectedIndex;
        var renderedCount = 0;

        function buildOptionButton(opt, idx) {
            var text = (opt.textContent || '').trim();
            if (q && text.toLowerCase().indexOf(q) === -1) {
                return null;
            }
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'sc-select-option';
            btn.setAttribute('role', 'option');

            var isSelected = (idx === currentIdx) && (opt.value === currentVal);
            if (isSelected) {
                btn.classList.add('is-selected');
                btn.setAttribute('aria-selected', 'true');
            }
            if (opt.disabled) {
                btn.classList.add('is-disabled');
                btn.disabled = true;
            }

            var body = document.createElement('span');
            body.className = 'sc-select-option-body';
            var isPlaceholder = opt.value === '' || opt.disabled;
            body.appendChild(createLabelFragment(text, isPlaceholder));

            var check = document.createElement('span');
            check.className = 'sc-select-check';
            check.innerHTML = CHECK_SVG;

            btn.appendChild(body);
            btn.appendChild(check);

            if (!opt.disabled) {
                var optPos = self.optionNodes.length;
                self.optionNodes.push({ btn: btn, opt: opt, index: idx });
                if (isSelected) self.highlightedIdx = optPos;

                btn.addEventListener('mouseenter', function () {
                    self.setHighlighted(optPos);
                });
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    self.chooseOption(opt, idx);
                });
            }

            renderedCount++;
            return btn;
        }

        // Walk direct children to preserve <optgroup> hierarchy
        var runningIndex = 0;
        Array.prototype.forEach.call(select.children, function (child) {
            if (child.tagName === 'OPTGROUP') {
                var groupButtons = [];
                Array.prototype.forEach.call(child.children, function (opt) {
                    if (opt.tagName === 'OPTION') {
                        var b = buildOptionButton(opt, runningIndex++);
                        if (b) groupButtons.push(b);
                    }
                });
                if (groupButtons.length > 0) {
                    var grpLabel = document.createElement('div');
                    grpLabel.className = 'sc-select-group-label';
                    grpLabel.textContent = child.label || '';
                    listEl.appendChild(grpLabel);
                    groupButtons.forEach(function (b) { listEl.appendChild(b); });
                }
            } else if (child.tagName === 'OPTION') {
                var b = buildOptionButton(child, runningIndex++);
                if (b) listEl.appendChild(b);
            }
        });

        if (renderedCount === 0) {
            var empty = document.createElement('div');
            empty.className = 'sc-select-empty';
            empty.textContent = q ? ('Tidak ditemukan hasil untuk "' + query.trim() + '"') : 'Tidak ada pilihan tersedia';
            listEl.appendChild(empty);
        }
    };

    SmartSelect.prototype.setHighlighted = function (pos) {
        if (this.highlightedIdx >= 0 && this.optionNodes[this.highlightedIdx]) {
            this.optionNodes[this.highlightedIdx].btn.classList.remove('is-highlighted');
        }
        this.highlightedIdx = pos;
        if (pos >= 0 && this.optionNodes[pos]) {
            var btn = this.optionNodes[pos].btn;
            btn.classList.add('is-highlighted');
            btn.scrollIntoView({ block: 'nearest' });
        }
    };

    SmartSelect.prototype.handlePanelKeydown = function (e) {
        if (e.key === 'Escape') {
            e.preventDefault();
            closeActive(true);
            return;
        }
        if (e.key === 'Tab') {
            closeActive(false);
            return;
        }
        if (this.optionNodes.length === 0) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            var next = (this.highlightedIdx + 1) % this.optionNodes.length;
            this.setHighlighted(next);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            var prev = this.highlightedIdx <= 0 ? (this.optionNodes.length - 1) : (this.highlightedIdx - 1);
            this.setHighlighted(prev);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            var target = this.optionNodes[this.highlightedIdx >= 0 ? this.highlightedIdx : 0];
            if (target) {
                this.chooseOption(target.opt, target.index);
            }
        }
    };

    SmartSelect.prototype.chooseOption = function (opt, index) {
        var select = this.select;
        var prevIndex = select.selectedIndex;
        var prevVal = select.value;

        if (nativeIndexDesc && nativeIndexDesc.set) {
            nativeIndexDesc.set.call(select, index);
        } else {
            select.selectedIndex = index;
        }

        this.syncDisplay();
        closeActive(true);

        if (prevIndex !== index || prevVal !== opt.value) {
            var ev = new Event('change', { bubbles: true, cancelable: true });
            select.dispatchEvent(ev);
        }
    };

    SmartSelect.prototype.positionPanel = function () {
        if (!this.panel) return;
        var rect = this.trigger.getBoundingClientRect();
        var vw = window.innerWidth;
        var vh = window.innerHeight;
        if (rect.width === 0 && rect.height === 0) {
            closeActive(false);
            return;
        }
        if (rect.bottom < 0 || rect.top > vh) {
            closeActive(false);
            return;
        }
        var margin = 10;

        // Determine sensible width (at least trigger width, up to 520px if trigger is narrow)
        var desiredMin = Math.max(rect.width, 220);
        var maxPanelW = Math.min(vw - margin * 2, Math.max(rect.width, 460));
        var panelW = Math.min(maxPanelW, Math.max(desiredMin, rect.width));

        var left = rect.left;
        if (left + panelW > vw - margin) {
            left = Math.max(margin, vw - margin - panelW);
        }

        var spaceBelow = vh - rect.bottom - margin - 6;
        var spaceAbove = rect.top - margin - 6;
        var openUp = (spaceBelow < 210 && spaceAbove > spaceBelow);

        var maxHeight = Math.min(340, Math.max(150, openUp ? spaceAbove : spaceBelow));
        this.panel.style.width = panelW + 'px';
        this.panel.style.left = left + 'px';
        this.panel.style.maxHeight = maxHeight + 'px';

        if (openUp) {
            this.panel.style.top = 'auto';
            this.panel.style.bottom = (vh - rect.top + 6) + 'px';
        } else {
            this.panel.style.bottom = 'auto';
            this.panel.style.top = (rect.bottom + 6) + 'px';
        }
    };

    SmartSelect.prototype.close = function (refocusTrigger) {
        this.isOpen = false;
        this.trigger.classList.remove('is-open');
        this.trigger.setAttribute('aria-expanded', 'false');
        if (this.panel && this.panel.parentNode) {
            this.panel.parentNode.removeChild(this.panel);
        }
        this.panel = null;
        this.searchInput = null;
        this.listEl = null;
        this.optionNodes = [];
        this.highlightedIdx = -1;
        if (refocusTrigger && this.trigger) {
            this.trigger.focus({ preventScroll: true });
        }
    };

    function enhanceSelect(select) {
        if (shouldSkip(select)) return;
        select.__scSelect = new SmartSelect(select);
    }

    function enhanceAll(root) {
        var scope = root || document;
        if (!scope.querySelectorAll) return;
        var selects = scope.querySelectorAll('select');
        for (var i = 0; i < selects.length; i++) {
            enhanceSelect(selects[i]);
        }
    }

    // Global listeners to close/reposition cleanly
    document.addEventListener('mousedown', function (e) {
        if (!activeInstance) return;
        if (activeInstance.wrap.contains(e.target)) return;
        if (activeInstance.panel && activeInstance.panel.contains(e.target)) return;
        closeActive(false);
    });

    document.addEventListener('keydown', function (e) {
        if (!activeInstance) return;
        if (!activeInstance.searchInput) {
            activeInstance.handlePanelKeydown(e);
        } else if (e.key === 'Escape') {
            e.preventDefault();
            closeActive(true);
        }
    });

    window.addEventListener('resize', function () {
        if (activeInstance) activeInstance.positionPanel();
    });

    window.addEventListener('scroll', function (e) {
        if (!activeInstance) return;
        if (activeInstance.panel && activeInstance.panel.contains(e.target)) return;
        activeInstance.positionPanel();
    }, true);

    // Expose manual refresh hook if needed
    window.SmartCampusSelect = {
        enhanceAll: enhanceAll,
        enhance: enhanceSelect,
        close: function () { closeActive(false); }
    };

    function boot() {
        enhanceAll(document);

        // Auto-enhance dynamically inserted <select> elements
        var docObserver = new MutationObserver(function (mutations) {
            for (var i = 0; i < mutations.length; i++) {
                var added = mutations[i].addedNodes;
                for (var j = 0; j < added.length; j++) {
                    var node = added[j];
                    if (node.nodeType !== 1) continue;
                    if (node.tagName === 'SELECT') {
                        enhanceSelect(node);
                    } else if (node.querySelectorAll) {
                        var inner = node.querySelectorAll('select');
                        for (var k = 0; k < inner.length; k++) {
                            enhanceSelect(inner[k]);
                        }
                    }
                }
            }
        });
        docObserver.observe(document.body, { childList: true, subtree: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
