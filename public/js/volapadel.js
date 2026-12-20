/**
 * VolaPadel — Interactive Slot Picker, Price Calculator & Promo Validator
 */
(function () {
    'use strict';

    const formatRp = (val) => 'Rp ' + Number(val || 0).toLocaleString('id-ID');

    // Mobile navbar toggle
    const menuBtn = document.getElementById('vp-menu-btn');
    const navLinks = document.getElementById('vp-nav-links');
    if (menuBtn && navLinks) {
        menuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('is-open');
        });
    }

    // Dismiss alert banners
    document.querySelectorAll('.vp-alert-close').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alert = btn.closest('.vp-alert');
            if (alert) alert.remove();
        });
    });

    // Open Match checkbox toggle on Booking Form
    const openMatchToggle = document.getElementById('vp-open-match-toggle');
    const openMatchBox = document.getElementById('vp-open-match-options');
    if (openMatchToggle && openMatchBox) {
        const syncOpenMatch = () => {
            openMatchBox.style.display = openMatchToggle.checked ? 'block' : 'none';
        };
        openMatchToggle.addEventListener('change', syncOpenMatch);
        syncOpenMatch();
    }

    // Booking Form Dynamic Engine
    const form = document.getElementById('vp-booking-form');
    if (!form) return;

    const courtSelect = document.getElementById('vp-court-id');
    const dateInput = document.getElementById('vp-booking-date');
    const durationSelect = document.getElementById('vp-duration');
    const startHourInput = document.getElementById('vp-start-hour');
    const coachSelect = document.getElementById('vp-coach-id');
    const slotGrid = document.getElementById('vp-slot-grid');
    const slotHint = document.getElementById('vp-slot-hint');

    const promoInput = document.getElementById('vp-promo-code');
    const promoBtn = document.getElementById('vp-apply-promo');
    const promoMsg = document.getElementById('vp-promo-msg');

    const sumCourt = document.getElementById('sum-court');
    const sumCourtRate = document.getElementById('sum-court-rate');
    const sumEquip = document.getElementById('sum-equip');
    const sumCoach = document.getElementById('sum-coach');
    const sumDiscount = document.getElementById('sum-discount');
    const sumDiscountRow = document.getElementById('sum-discount-row');
    const sumTotal = document.getElementById('sum-total');
    const sumSplit = document.getElementById('sum-split');
    const sumTime = document.getElementById('sum-time');

    const cfg = window.VOLAPADEL_CFG || {};
    let state = {
        basePrice: 0,
        peakSurcharge: 0,
        isWeekend: false,
        peakStartHour: 16,
        bookedHours: [],
        promoDiscount: 0,
        promoAppliedCode: '',
    };

    function calcCourtSubtotal() {
        const start = parseInt(startHourInput.value, 10);
        const dur = parseInt(durationSelect.value, 10) || 1;
        if (!start || start < 6 || start + dur > 22) return { subtotal: 0, hasPeak: false };

        let subtotal = 0;
        let hasPeak = false;
        for (let i = 0; i < dur; i++) {
            const h = start + i;
            const isPeak = state.isWeekend || h >= state.peakStartHour;
            if (isPeak) {
                hasPeak = true;
                subtotal += state.basePrice + state.peakSurcharge;
            } else {
                subtotal += state.basePrice;
            }
        }
        return { subtotal, hasPeak };
    }

    function calcEquipmentSubtotal() {
        let total = 0;
        form.querySelectorAll('.vp-qty-input').forEach((input) => {
            const qty = Math.max(0, parseInt(input.value, 10) || 0);
            const price = parseInt(input.dataset.price, 10) || 0;
            total += qty * price;
        });
        return total;
    }

    function calcCoachSubtotal() {
        const opt = coachSelect.options[coachSelect.selectedIndex];
        const fee = opt ? parseInt(opt.dataset.fee || '0', 10) : 0;
        const dur = parseInt(durationSelect.value, 10) || 1;
        return fee * dur;
    }

    function renderSummary() {
        const dur = parseInt(durationSelect.value, 10) || 1;
        const start = parseInt(startHourInput.value, 10);
        const courtRes = calcCourtSubtotal();
        const eqSub = calcEquipmentSubtotal();
        const coachSub = calcCoachSubtotal();
        const gross = courtRes.subtotal + eqSub + coachSub;

        const discount = Math.min(gross, state.promoDiscount);
        const grand = Math.max(0, gross - discount);

        if (sumCourt) sumCourt.textContent = formatRp(courtRes.subtotal);
        if (sumCourtRate) {
            sumCourtRate.textContent = courtRes.hasPeak ? 'Termasuk Tarif Peak' : 'Tarif Off-Peak';
        }
        if (sumEquip) sumEquip.textContent = formatRp(eqSub);
        if (sumCoach) sumCoach.textContent = formatRp(coachSub);

        if (sumDiscountRow && sumDiscount) {
            sumDiscountRow.style.display = discount > 0 ? 'flex' : 'none';
            sumDiscount.textContent = '-' + formatRp(discount);
        }

        if (sumTotal) sumTotal.textContent = formatRp(grand);
        if (sumSplit) sumSplit.textContent = formatRp(Math.ceil(grand / 4)) + ' / org (4 pemain)';
        if (sumTime) {
            sumTime.textContent = start
                ? String(start).padStart(2, '0') + ':00 – ' + String(start + dur).padStart(2, '0') + ':00'
                : 'Belum dipilih';
        }
    }

    function renderSlotButtons() {
        if (!slotGrid) return;
        const start = parseInt(startHourInput.value, 10);
        const dur = parseInt(durationSelect.value, 10) || 1;
        slotGrid.innerHTML = '';

        for (let h = 6; h < 22; h++) {
            const isBooked = state.bookedHours.includes(h);
            const isPeak = state.isWeekend || h >= state.peakStartHour;
            const isSelected = h === start;
            const isInRange = start && h > start && h < start + dur;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'vp-slot-btn';
            if (isPeak) btn.classList.add('is-peak');
            if (isBooked) btn.classList.add('is-booked');
            if (isSelected) btn.classList.add('is-selected');
            else if (isInRange) btn.classList.add('is-in-range');

            const rate = isPeak ? state.basePrice + state.peakSurcharge : state.basePrice;
            btn.disabled = isBooked;
            btn.innerHTML =
                '<strong>' + String(h).padStart(2, '0') + ':00</strong>' +
                '<small>' + (isBooked ? 'Penuh' : (isPeak ? 'Peak · ' : '') + Math.round(rate / 1000) + 'k') + '</small>';

            btn.addEventListener('click', () => {
                // Pastikan rentang tidak melewati jam 22 atau menabrak jam terbooking
                if (h + dur > 22) {
                    if (slotHint) slotHint.textContent = 'Durasi melewati jam tutup 22:00. Kurangi durasi atau pilih jam lebih awal.';
                    return;
                }
                let conflict = false;
                for (let i = 0; i < dur; i++) {
                    if (state.bookedHours.includes(h + i)) conflict = true;
                }
                if (conflict) {
                    if (slotHint) slotHint.textContent = 'Durasi ' + dur + ' jam menabrak slot terbooking. Pilih jam lain atau kurangi durasi.';
                    return;
                }
                startHourInput.value = h;
                if (slotHint) slotHint.textContent = 'Slot ' + String(h).padStart(2, '0') + ':00 – ' + String(h + dur).padStart(2, '0') + ':00 siap dibooking.';
                renderSlotButtons();
                renderSummary();
            });

            slotGrid.appendChild(btn);
        }
    }

    async function fetchSlots() {
        const courtId = courtSelect.value;
        const dateVal = dateInput.value;
        if (!courtId || !dateVal) return;

        try {
            const url = `${cfg.slotsUrl}?court_id=${encodeURIComponent(courtId)}&date=${encodeURIComponent(dateVal)}`;
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            state.basePrice = data.base_price;
            state.peakSurcharge = data.peak_surcharge;
            state.isWeekend = data.is_weekend;
            state.peakStartHour = data.peak_start_hour;
            state.bookedHours = data.booked_hours || [];

            // Reset if selected hour conflicts
            const start = parseInt(startHourInput.value, 10);
            const dur = parseInt(durationSelect.value, 10) || 1;
            let invalid = !start || start + dur > 22;
            for (let i = 0; i < dur; i++) {
                if (state.bookedHours.includes(start + i)) invalid = true;
            }
            if (invalid && slotHint) {
                slotHint.textContent = 'Silakan klik salah satu slot hijau yang tersedia.';
            }

            renderSlotButtons();
            renderSummary();
        } catch (err) {
            console.error('Gagal memuat slot:', err);
        }
    }

    async function checkPromo() {
        const code = (promoInput.value || '').trim().toUpperCase();
        if (!code) {
            state.promoDiscount = 0;
            state.promoAppliedCode = '';
            if (promoMsg) promoMsg.textContent = '';
            renderSummary();
            return;
        }
        const gross = calcCourtSubtotal().subtotal + calcEquipmentSubtotal() + calcCoachSubtotal();
        try {
            const url = `${cfg.promoUrl}?code=${encodeURIComponent(code)}&subtotal=${gross}`;
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (data.valid) {
                state.promoDiscount = data.discount;
                state.promoAppliedCode = data.code;
                promoInput.value = data.code;
                if (promoMsg) {
                    promoMsg.style.color = '#0F9D6B';
                    promoMsg.textContent = data.message;
                }
            } else {
                state.promoDiscount = 0;
                state.promoAppliedCode = '';
                if (promoMsg) {
                    promoMsg.style.color = '#D93848';
                    promoMsg.textContent = data.message;
                }
            }
            renderSummary();
        } catch (err) {
            console.error('Promo error:', err);
        }
    }

    courtSelect.addEventListener('change', fetchSlots);
    dateInput.addEventListener('change', fetchSlots);
    durationSelect.addEventListener('change', () => {
        renderSlotButtons();
        renderSummary();
    });
    coachSelect.addEventListener('change', renderSummary);
    form.querySelectorAll('.vp-qty-input').forEach((inp) => {
        inp.addEventListener('input', renderSummary);
        inp.addEventListener('change', renderSummary);
    });
    if (promoBtn) promoBtn.addEventListener('click', checkPromo);

    // Quick promo chip click
    document.querySelectorAll('[data-promo-code]').forEach((chip) => {
        chip.addEventListener('click', () => {
            if (!promoInput) return;
            promoInput.value = chip.dataset.promoCode;
            checkPromo();
        });
    });

    fetchSlots();
})();
