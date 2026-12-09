(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var coarsePointer = window.matchMedia('(pointer: coarse)').matches;

    // ---------------------------------------------------------------
    // Mobile menu: morphing hamburger + full-screen overlay
    // ---------------------------------------------------------------
    var nav = document.querySelector('[data-nav]');
    var toggle = document.querySelector('[data-nav-toggle]');

    function setNav(open) {
        if (!nav || !toggle) return;
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.classList.toggle('nav-open', open);
    }

    if (nav && toggle) {
        toggle.addEventListener('click', function () {
            setNav(toggle.getAttribute('aria-expanded') !== 'true');
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setNav(false);
        });
        nav.addEventListener('click', function (e) {
            if (e.target.closest('a')) setNav(false);
        });
    }

    // ---------------------------------------------------------------
    // Scroll reveal: fade up as elements enter the viewport.
    // Elements inside a [data-reveal-group] stagger in order.
    // ---------------------------------------------------------------
    var revealEls = document.querySelectorAll('[data-reveal]');

    document.querySelectorAll('[data-reveal-group]').forEach(function (group) {
        group.querySelectorAll('[data-reveal]').forEach(function (el, i) {
            el.style.setProperty('--i', i);
        });
    });

    if ('IntersectionObserver' in window && !reduceMotion) {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

        revealEls.forEach(function (el) { revealObserver.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add('is-in'); });
    }

    // ---------------------------------------------------------------
    // Count-up numbers (real totals from the database)
    // ---------------------------------------------------------------
    var counters = document.querySelectorAll('[data-count]');

    function runCounter(el) {
        var target = parseFloat(el.dataset.count) || 0;
        var suffix = el.dataset.suffix || '';
        if (reduceMotion || target === 0) {
            el.textContent = target + suffix;
            return;
        }
        var duration = 1400;
        var start = null;
        function step(ts) {
            if (start === null) start = ts;
            var p = Math.min((ts - start) / duration, 1);
            var eased = 1 - Math.pow(1 - p, 4);
            el.textContent = Math.round(target * eased) + suffix;
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    if ('IntersectionObserver' in window) {
        var countObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    runCounter(entry.target);
                    countObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });
        counters.forEach(function (el) { countObserver.observe(el); });
    } else {
        counters.forEach(runCounter);
    }

    // ---------------------------------------------------------------
    // Cursor spotlight on cards (sets CSS variables, no re-render)
    // ---------------------------------------------------------------
    if (!coarsePointer) {
        document.querySelectorAll('.spot').forEach(function (el) {
            el.addEventListener('pointermove', function (e) {
                var r = el.getBoundingClientRect();
                el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                el.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });
        });
    }

    // ---------------------------------------------------------------
    // Magnetic primary buttons (desktop, motion allowed)
    // ---------------------------------------------------------------
    if (!coarsePointer && !reduceMotion) {
        document.querySelectorAll('[data-magnetic]').forEach(function (el) {
            el.addEventListener('pointermove', function (e) {
                var r = el.getBoundingClientRect();
                var x = (e.clientX - (r.left + r.width / 2)) * 0.18;
                var y = (e.clientY - (r.top + r.height / 2)) * 0.25;
                el.style.transform = 'translate(' + x + 'px,' + y + 'px)';
            });
            el.addEventListener('pointerleave', function () {
                el.style.transform = '';
            });
        });
    }

    // ---------------------------------------------------------------
    // Photo uploads: shrink big photos in the browser before sending.
    // Phone photos are often 4 MB+, which servers like XAMPP (2 MB default)
    // reject as "failed to upload". Resized to 1800px JPEG, ~300 KB.
    // ---------------------------------------------------------------
    function shrink(file) {
        return new Promise(function (resolve) {
            if (!/^image\/(jpeg|png|webp)$/.test(file.type) || file.size < 900 * 1024) return resolve(file);
            var img = new Image();
            var url = URL.createObjectURL(file);
            img.onload = function () {
                var max = 1800;
                var scale = Math.min(1, max / Math.max(img.width, img.height));
                var canvas = document.createElement('canvas');
                canvas.width = Math.round(img.width * scale);
                canvas.height = Math.round(img.height * scale);
                var ctx = canvas.getContext('2d');
                ctx.fillStyle = '#fff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                URL.revokeObjectURL(url);
                canvas.toBlob(function (blob) {
                    if (!blob || blob.size >= file.size) return resolve(file);
                    resolve(new File([blob], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' }));
                }, 'image/jpeg', 0.82);
            };
            img.onerror = function () { URL.revokeObjectURL(url); resolve(file); };
            img.src = url;
        });
    }

    document.querySelectorAll('input[type=file][data-compress]').forEach(function (input) {
        input.addEventListener('change', function () {
            if (!window.DataTransfer || !input.files.length) return;
            var original = Array.prototype.slice.call(input.files);
            var hint = input.parentNode.querySelector('.hint');
            var old = hint ? hint.textContent : '';
            if (hint) hint.textContent = 'Preparing photos...';
            Promise.all(original.map(shrink)).then(function (files) {
                var dt = new DataTransfer();
                files.forEach(function (f) { dt.items.add(f); });
                input.files = dt.files;
                if (hint) hint.textContent = old;
            });
        });
    });

    // ---------------------------------------------------------------
    // Booking page: date chips and live summary
    // ---------------------------------------------------------------
    var form = document.querySelector('[data-booking]');
    if (!form) return;

    var currency = form.dataset.currency || '';
    var depositRate = parseFloat(form.dataset.depositRate) || 0;
    var discountRate = parseFloat(form.dataset.discountRate) || 0;

    var chips = form.querySelectorAll('[data-date-chip]');
    var groups = form.querySelectorAll('[data-slot-group]');
    var deposit = form.querySelector('[name=pay_deposit]');
    var submit = form.querySelector('[data-submit]');

    var out = {
        service: form.querySelector('[data-sum-service]'),
        when: form.querySelector('[data-sum-when]'),
        price: form.querySelector('[data-sum-price]'),
        depositRow: form.querySelector('[data-sum-deposit-row]'),
        deposit: form.querySelector('[data-sum-deposit]'),
        discountRow: form.querySelector('[data-sum-discount-row]'),
        total: form.querySelector('[data-sum-total]')
    };

    var EMPTY = 'Not chosen yet';

    function money(n) {
        return currency + n.toFixed(2);
    }

    function showDate(date) {
        chips.forEach(function (c) { c.classList.toggle('is-active', c.dataset.dateChip === date); });
        groups.forEach(function (g) { g.classList.toggle('is-active', g.dataset.slotGroup === date); });
    }

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () { showDate(chip.dataset.dateChip); });
    });

    function update() {
        var service = form.querySelector('[name=service_id]:checked');
        var slot = form.querySelector('[name=time_slot_id]:checked');
        var payDeposit = deposit && deposit.checked;

        out.service.textContent = service ? service.dataset.name : EMPTY;
        out.when.textContent = slot ? slot.dataset.label : EMPTY;

        if (service) {
            var price = parseFloat(service.dataset.price);
            out.price.textContent = money(price);
            out.depositRow.hidden = !payDeposit;
            out.discountRow.hidden = !payDeposit;
            out.deposit.textContent = money(price * depositRate);
            out.total.textContent = money(payDeposit ? price * (1 - discountRate) : price);
        } else {
            out.price.textContent = EMPTY;
            out.total.textContent = EMPTY;
        }

        if (submit) submit.disabled = !(service && slot);
    }

    form.addEventListener('change', update);

    var checkedSlot = form.querySelector('[name=time_slot_id]:checked');
    if (checkedSlot) {
        var group = checkedSlot.closest('[data-slot-group]');
        if (group) showDate(group.dataset.slotGroup);
    }
    update();
})();
