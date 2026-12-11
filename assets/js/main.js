// Client-side validation (Ch. 2)
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('bookingForm');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        let ok = true;
        form.querySelectorAll('input, select').forEach(el => {
            if (!el.value) { el.classList.add('invalid'); ok = false; }
            else { el.classList.remove('invalid'); }
        });
        const phone = form.querySelector('input[name="client_phone"]');
        if (phone && !/^[0-9+\-\s]{7,15}$/.test(phone.value)) {
            phone.classList.add('invalid'); ok = false;
        }
        if (!ok) {
            e.preventDefault();
            alert('Please fill all fields correctly.');
        }
    });
});

// AJAX: fetch available slots (Ch. 9)
function loadAvailableSlots(staffId, date, targetSelectId) {
    fetch(`/barber-salon/api/slots.php?staff_id=${staffId}&date=${date}`)
        .then(r => r.json())
        .then(data => {
            const sel = document.getElementById(targetSelectId);
            sel.innerHTML = '<option value="">-- choose slot --</option>';
            data.slots.forEach(s => {
                const o = document.createElement('option');
                o.value = s; o.textContent = s;
                sel.appendChild(o);
            });
        });
}