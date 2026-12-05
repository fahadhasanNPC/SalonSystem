(function () {
    'use strict';

    // Mobile nav toggle
    var nav = document.querySelector('[data-nav]');
    var toggle = document.querySelector('[data-nav-toggle]');
    if (nav && toggle) {
        toggle.addEventListener('click', function () {
            nav.classList.toggle('is-open');
        });
    }

    // Booking page: date chips, live summary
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

        out.service.textContent = service ? service.dataset.name : '—';
        out.when.textContent = slot ? slot.dataset.label : '—';

        if (service) {
            var price = parseFloat(service.dataset.price);
            out.price.textContent = money(price);
            out.depositRow.hidden = !payDeposit;
            out.discountRow.hidden = !payDeposit;
            out.deposit.textContent = money(price * depositRate);
            out.total.textContent = money(payDeposit ? price * (1 - discountRate) : price);
        } else {
            out.price.textContent = out.total.textContent = '—';
        }

        if (submit) submit.disabled = !(service && slot);
    }

    form.addEventListener('change', update);

    // Start on the chip that was pre-selected (e.g. after a validation error)
    var checkedSlot = form.querySelector('[name=time_slot_id]:checked');
    if (checkedSlot) {
        var group = checkedSlot.closest('[data-slot-group]');
        if (group) showDate(group.dataset.slotGroup);
    }
    update();
})();
