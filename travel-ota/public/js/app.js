const panel = document.querySelector('.booking-panel');
if (panel) {
  const form = document.getElementById('bookingForm');
  const breakdown = document.getElementById('priceBreakdown');
  const totalInput = document.getElementById('totalPriceInput');
  const message = document.getElementById('bookingMessage');

  const prices = {
    adult: Number(panel.dataset.adultPrice || 0),
    child: Number(panel.dataset.childPrice || 0),
    infant: Number(panel.dataset.infantPrice || 0)
  };

  const recalc = () => {
    const adults = Number(form.adults.value || 0);
    const children = Number(form.children.value || 0);
    const infants = Number(form.infants.value || 0);
    const total = (adults * prices.adult) + (children * prices.child) + (infants * prices.infant);
    totalInput.value = total.toFixed(2);
    breakdown.innerHTML = `
      <p>Adults: ₹${(adults * prices.adult).toFixed(2)}</p>
      <p>Children: ₹${(children * prices.child).toFixed(2)}</p>
      <p>Infants: ₹${(infants * prices.infant).toFixed(2)}</p>
      <h4>Total: ₹${total.toFixed(2)}</h4>`;
  };

  ['input', 'change'].forEach(evt => form.addEventListener(evt, recalc));
  recalc();

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const response = await fetch('/bookings', { method: 'POST', body: new FormData(form) });
    const data = await response.json();
    message.textContent = data.success
      ? `Booking confirmed. Reference: ${data.booking_reference}`
      : (data.error || 'Booking failed');
  });
}
