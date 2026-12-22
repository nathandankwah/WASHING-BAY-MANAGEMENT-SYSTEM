let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');

function showSlide(index) {
    if (!slides.length) return;
    currentSlide = (index + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle('active', i === currentSlide));
    dots.forEach((d, i) => d.classList.toggle('active', i === currentSlide));
}

function nextSlide() { showSlide(currentSlide + 1); }
function prevSlide() { showSlide(currentSlide - 1); }
function goToSlide(i) { showSlide(i); }

setInterval(nextSlide, 6000);

function openBookingModal(pkg) {
    const modal = document.getElementById('bookingModal');
    if (pkg) {
        document.getElementById('packageSelect').value = pkg;
    }
    modal.classList.add('open');
}

function closeBookingModal() {
    document.getElementById('bookingModal').classList.remove('open');
}

const pmSelect = document.getElementById('paymentMethodSelect');
const submitBtn = document.getElementById('bookingSubmitBtn');
if (pmSelect && submitBtn) {
    pmSelect.addEventListener('change', () => {
        submitBtn.textContent = pmSelect.value === 'Cash'
            ? 'Confirm Cash Booking'
            : 'Proceed to MoMo Payment';
    });
}

const form = document.getElementById('bookingForm');
if (form) {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const msg = document.getElementById('bookingMessage');
        msg.textContent = 'Processing booking...';
        msg.style.color = '#cbd5e1';

        const res = await fetch('book.php', {
            method: 'POST',
            body: new FormData(form)
        });
        const data = await res.json();

        msg.textContent = data.message;
        msg.style.color = data.success ? '#4ade80' : '#f87171';

        if (data.success && data.redirect) {
            window.location.href = data.redirect;
        }
    });
}
