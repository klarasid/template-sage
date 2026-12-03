(function () {
    'use strict';

    var STRINGS = Object.assign({
        loading: 'Loading...',
        empty: 'Nothing to show yet.',
        failed: 'Could not load this section.',
        retry: 'Try again',
        loans: 'Loans',
        titles: 'Title'
    }, window.BOOTCAMP || {});

    function qs(selector, scope) {
        return (scope || document).querySelector(selector);
    }

    function qsa(selector, scope) {
        return Array.prototype.slice.call((scope || document).querySelectorAll(selector));
    }

    function el(tag, className, text) {
        var node = document.createElement(tag);
        if (className) {
            node.className = className;
        }
        if (text !== undefined) {
            node.textContent = text;
        }
        return node;
    }

    function plainText(html) {
        return new DOMParser().parseFromString(String(html || ''), 'text/html').body.textContent || '';
    }

    function sharpen(url) {
        return String(url || '').replace(/width=120\b/, 'width=260');
    }

    /* ---------------------------------------------------------------- navigation */

    function setupNavigation() {
        var toggle = qs('.bc-menu-toggle');
        var navigation = qs('.bc-navigation');

        if (!toggle || !navigation) {
            return;
        }

        function closeNavigation() {
            toggle.setAttribute('aria-expanded', 'false');
            navigation.classList.remove('is-open');
        }

        toggle.addEventListener('click', function () {
            var isOpen = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!isOpen));
            navigation.classList.toggle('is-open', !isOpen);
        });

        qsa('a', navigation).forEach(function (link) {
            link.addEventListener('click', closeNavigation);
        });

        document.addEventListener('click', function (event) {
            if (!navigation.contains(event.target) && !toggle.contains(event.target)) {
                closeNavigation();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeNavigation();
            }
        });
    }

    function setupDropdowns() {
        var dropdowns = qsa('[data-bc-dropdown]');

        function closeAll(except) {
            dropdowns.forEach(function (dropdown) {
                if (dropdown === except) {
                    return;
                }
                dropdown.classList.remove('is-open');
                var button = qs('[data-bc-dropdown-toggle]', dropdown);
                if (button) {
                    button.setAttribute('aria-expanded', 'false');
                }
            });
        }

        dropdowns.forEach(function (dropdown) {
            var button = qs('[data-bc-dropdown-toggle]', dropdown);
            if (!button) {
                return;
            }
            button.addEventListener('click', function () {
                var willOpen = !dropdown.classList.contains('is-open');
                closeAll(willOpen ? dropdown : null);
                dropdown.classList.toggle('is-open', willOpen);
                button.setAttribute('aria-expanded', String(willOpen));
            });
        });

        document.addEventListener('click', function (event) {
            if (!event.target.closest('[data-bc-dropdown]')) {
                closeAll(null);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeAll(null);
            }
        });
    }

    /* -------------------------------------------------------------------- hero */

    function setupHeroImage() {
        var image = qs('.bc-hero-image');
        var imageWrap = qs('.bc-hero-image-wrap');

        if (!imageWrap) {
            return;
        }

        if (!image) {
            imageWrap.classList.add('bc-image-unavailable');
            return;
        }

        image.addEventListener('error', function () {
            imageWrap.classList.add('bc-image-unavailable');
            image.remove();
        });
    }

    /* ------------------------------------------------------------------ search */

    var HISTORY_KEY = 'keywords';

    function readHistory() {
        try {
            var raw = JSON.parse(localStorage.getItem(HISTORY_KEY) || '{}');
            return raw && typeof raw === 'object' ? raw : {};
        } catch (error) {
            return {};
        }
    }

    function writeHistory(history) {
        try {
            localStorage.setItem(HISTORY_KEY, JSON.stringify(history));
        } catch (error) {
            /* storage can be unavailable (private mode); history is optional */
        }
    }

    function rememberSearch(text, by) {
        var history = readHistory();
        var previous = history[text];
        history[text] = {
            count: previous && previous.count ? previous.count + 1 : 1,
            searchBy: by,
            time: Date.now()
        };
        writeHistory(history);
    }

    function setupSearch() {
        qsa('[data-bc-search]').forEach(function (root) {
            var form = qs('[data-bc-search-form]', root);
            var input = qs('[data-bc-search-input]', root);
            var panel = qs('[data-bc-search-panel]', root);
            var historyBox = qs('[data-bc-search-history]', root);
            var historyList = qs('[data-bc-search-history-list]', root);
            var chips = qsa('[data-search-by]', root);
            var mode = root.getAttribute('data-mode') || 'keywords';

            if (!form || !input || !panel) {
                return;
            }

            function setMode(next) {
                mode = next;
                root.setAttribute('data-mode', next);
                input.name = next;
                chips.forEach(function (chip) {
                    var active = chip.getAttribute('data-search-by') === next;
                    chip.classList.toggle('is-active', active);
                    chip.setAttribute('aria-pressed', String(active));
                });
            }

            function renderHistory() {
                if (!historyBox || !historyList) {
                    return;
                }
                var history = readHistory();
                var rows = Object.keys(history).map(function (text) {
                    return { text: text, by: history[text].searchBy || 'keywords', time: history[text].time || 0 };
                }).sort(function (a, b) {
                    return b.time - a.time;
                }).slice(0, 5);

                historyList.textContent = '';
                rows.forEach(function (row) {
                    var item = el('li');
                    var link = el('a');
                    link.href = 'index.php?' + encodeURIComponent(row.by) + '=' + encodeURIComponent(row.text) + '&search=search';
                    link.appendChild(el('span', 'bc-history-icon'));
                    link.appendChild(el('span', 'bc-history-text', row.text));
                    link.appendChild(el('span', 'bc-history-by', row.by === 'keywords' ? '' : row.by));
                    item.appendChild(link);
                    historyList.appendChild(item);
                });
                historyBox.hidden = rows.length === 0;
            }

            function openPanel() {
                renderHistory();
                panel.hidden = false;
                root.classList.add('is-open');
            }

            function closePanel() {
                panel.hidden = true;
                root.classList.remove('is-open');
            }

            input.addEventListener('focus', openPanel);
            input.addEventListener('click', openPanel);
            input.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    if (input.value !== '' && panel.hidden) {
                        input.value = '';
                    }
                    closePanel();
                    input.blur();
                }
            });

            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    setMode(chip.getAttribute('data-search-by'));
                    if (input.value.trim() !== '') {
                        form.requestSubmit();
                    } else {
                        input.focus();
                    }
                });
            });

            qsa('[data-toggle="modal"]', panel).forEach(function (trigger) {
                trigger.addEventListener('click', closePanel);
            });

            var clear = qs('[data-bc-search-clear]', root);
            if (clear) {
                clear.addEventListener('click', function () {
                    writeHistory({});
                    renderHistory();
                });
            }

            form.addEventListener('submit', function () {
                var value = input.value.trim();
                input.name = mode;
                if (value !== '') {
                    rememberSearch(value, mode);
                }
            });

            document.addEventListener('click', function (event) {
                if (!root.contains(event.target)) {
                    closePanel();
                }
            });

            document.addEventListener('focusin', function (event) {
                if (!root.contains(event.target)) {
                    closePanel();
                }
            });
        });

        qsa('.bc-search-form--footer').forEach(function (form) {
            form.addEventListener('submit', function () {
                var input = qs('input[type="search"]', form);
                if (input && input.value.trim() !== '') {
                    rememberSearch(input.value.trim(), 'keywords');
                }
            });
        });
    }

    /* ------------------------------------------------------------- collections */

    function loadJson(url) {
        return fetch(url, { credentials: 'same-origin', headers: { Accept: 'application/json' } }).then(function (response) {
            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }
            return response.json();
        });
    }

    function renderSkeleton(container, count, className) {
        container.textContent = '';
        container.setAttribute('aria-busy', 'true');
        var list = el('ul', className + ' is-loading');
        for (var i = 0; i < count; i += 1) {
            var item = el('li');
            item.appendChild(el('span', 'bc-skeleton'));
            list.appendChild(item);
        }
        container.appendChild(list);
    }

    function renderState(container, message, retry) {
        container.textContent = '';
        container.removeAttribute('aria-busy');
        var state = el('div', 'bc-inline-state');
        state.appendChild(el('p', '', message));
        if (retry) {
            var button = el('button', 'bc-link-button', STRINGS.retry);
            button.type = 'button';
            button.addEventListener('click', retry);
            state.appendChild(button);
        }
        container.appendChild(state);
    }

    function bookTile(book) {
        var item = el('li');
        var link = el('a', 'bc-book-tile');
        link.href = 'index.php?p=show_detail&id=' + encodeURIComponent(book.biblio_id);

        var cover = el('span', 'bc-book-tile-cover');
        var image = el('img');
        image.loading = 'lazy';
        image.alt = '';
        image.src = sharpen(book.image);
        image.addEventListener('error', function () {
            image.remove();
            cover.classList.add('is-missing');
        });
        cover.appendChild(image);

        var title = plainText(book.title);
        link.setAttribute('aria-label', title);
        link.appendChild(cover);
        link.appendChild(el('span', 'bc-book-tile-title', title));
        item.appendChild(link);
        return item;
    }

    function setupCollections() {
        qsa('[data-bc-collection]').forEach(function (container) {
            var url = container.getAttribute('data-bc-collection');

            function load() {
                renderSkeleton(container, 6, 'bc-book-rail');
                loadJson(url).then(function (books) {
                    container.removeAttribute('aria-busy');
                    if (!Array.isArray(books) || books.length === 0) {
                        renderState(container, STRINGS.empty);
                        return;
                    }
                    container.textContent = '';
                    var list = el('ul', 'bc-book-rail');
                    books.forEach(function (book) {
                        list.appendChild(bookTile(book));
                    });
                    container.appendChild(list);
                }).catch(function () {
                    renderState(container, STRINGS.failed, load);
                });
            }

            load();
        });
    }

    function setupSubjects() {
        qsa('[data-bc-subjects]').forEach(function (container) {
            loadJson(container.getAttribute('data-bc-subjects')).then(function (subjects) {
                if (!Array.isArray(subjects) || subjects.length === 0) {
                    return;
                }
                subjects.forEach(function (subject) {
                    var topic = plainText(subject);
                    var link = el('a', 'bc-chip', topic);
                    link.href = 'index.php?subject=' + encodeURIComponent('"' + topic + '"') + '&search=search';
                    container.appendChild(link);
                });
                container.hidden = false;
            }).catch(function () {
                /* subjects are a shortcut only; the collection list works without them */
            });
        });
    }

    function setupReaders() {
        qsa('[data-bc-readers]').forEach(function (container) {
            var section = container.closest('[data-bc-readers-section]');

            loadJson(container.getAttribute('data-bc-readers')).then(function (members) {
                if (!Array.isArray(members) || members.length === 0) {
                    return;
                }
                members.forEach(function (member) {
                    var card = el('article', 'bc-reader');
                    var name = plainText(member.name);
                    var avatar = el('img', 'bc-reader-avatar');
                    avatar.alt = '';
                    avatar.loading = 'lazy';
                    avatar.src = member.image;
                    avatar.addEventListener('error', function () {
                        var initial = el('span', 'bc-reader-avatar bc-reader-avatar--initial', name.trim().charAt(0).toUpperCase());
                        avatar.replaceWith(initial);
                    });
                    card.appendChild(avatar);

                    var info = el('div', 'bc-reader-info');
                    info.appendChild(el('strong', '', name));
                    info.appendChild(el('span', 'bc-reader-type', plainText(member.type)));
                    card.appendChild(info);

                    var stats = el('dl', 'bc-reader-stats');
                    [[member.total, STRINGS.loans], [member.total_title, STRINGS.titles]].forEach(function (pair) {
                        var stat = el('div');
                        stat.appendChild(el('dd', '', String(pair[0])));
                        stat.appendChild(el('dt', '', pair[1]));
                        stats.appendChild(stat);
                    });
                    card.appendChild(stats);
                    container.appendChild(card);
                });
                if (section) {
                    section.hidden = false;
                }
            }).catch(function () {
                /* leave the section hidden when readers cannot be loaded */
            });
        });
    }

    /* ----------------------------------------------------------------- results */

    function setupFilterPanel() {
        var panel = qs('[data-bc-filter]');
        if (!panel || !window.matchMedia) {
            return;
        }

        var query = window.matchMedia('(max-width: 680px)');
        function sync() {
            panel.open = !query.matches;
        }

        sync();
        if (query.addEventListener) {
            query.addEventListener('change', sync);
        }
    }

    function setupCoverFallbacks() {
        qsa('.bc-book-cover img, .bc-detail-cover img').forEach(function (image) {
            image.addEventListener('error', function () {
                image.closest('.bc-book-cover, .bc-detail-cover').classList.add('is-missing');
                image.remove();
            });
        });
    }

    function setupExternalLinks() {
        qsa('.bc-content-body a[target="_blank"]').forEach(function (link) {
            var rel = (link.getAttribute('rel') || '').split(/\s+/);
            ['noopener', 'noreferrer'].forEach(function (token) {
                if (rel.indexOf(token) === -1) {
                    rel.push(token);
                }
            });
            link.setAttribute('rel', rel.join(' ').trim());
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        setupNavigation();
        setupDropdowns();
        setupHeroImage();
        setupSearch();
        setupCollections();
        setupSubjects();
        setupReaders();
        setupFilterPanel();
        setupCoverFallbacks();
        setupExternalLinks();
    });
}());
