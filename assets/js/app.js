const $ = (selector, parent = document) => parent.querySelector(selector);
const $$ = (selector, parent = document) => [...parent.querySelectorAll(selector)];

window.addEventListener('load', () => $('#loader')?.classList.add('hidden'));

const savedTheme = localStorage.getItem('theme') || 'dark';
document.documentElement.dataset.theme = savedTheme;

function showToast(message, type = 'success') {
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.dataset.toast = '';
  toast.textContent = message;
  document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 3500);
}

$('#themeToggle')?.addEventListener('click', () => {
  const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
  document.documentElement.dataset.theme = next;
  localStorage.setItem('theme', next);
});

$('[data-nav-toggle]')?.addEventListener('click', () => $('[data-nav-links]')?.classList.toggle('open'));
$('[data-sidebar-toggle]')?.addEventListener('click', () => $('.sidebar')?.classList.toggle('open'));
setTimeout(() => $('[data-toast]')?.remove(), 3500);

const logoutModal = $('[data-logout-modal]');
const openLogoutModal = () => {
  logoutModal?.classList.add('open');
  logoutModal?.setAttribute('aria-hidden', 'false');
};
const closeLogoutModal = () => {
  logoutModal?.classList.remove('open');
  logoutModal?.setAttribute('aria-hidden', 'true');
};

$('[data-logout-trigger]')?.addEventListener('click', event => {
  event.preventDefault();
  openLogoutModal();
});
$('[data-logout-cancel]')?.addEventListener('click', closeLogoutModal);
logoutModal?.addEventListener('click', event => {
  if (event.target === logoutModal) closeLogoutModal();
});
document.addEventListener('keydown', event => {
  if (event.key === 'Escape') closeLogoutModal();
});

const slider = $('[data-hero-slider]');
if (slider && slider.children.length > 1) {
  let index = 0;
  const moveHeroSlider = () => {
    slider.style.transform = `translateX(-${index * slider.parentElement.clientWidth}px)`;
  };
  setInterval(() => {
    index = (index + 1) % slider.children.length;
    moveHeroSlider();
  }, 5200);
  window.addEventListener('resize', moveHeroSlider);
}

$$('[data-quick-filter]').forEach(chip => {
  chip.addEventListener('click', () => {
    const url = new URL('movies.php', window.location.href);
    url.searchParams.set('genre', chip.dataset.quickFilter);
    window.location.href = url.toString();
  });
});

async function loadMovies() {
  const box = $('#movieResults');
  if (!box) return;

  box.innerHTML = Array.from({ length: 8 }, () => '<div class="skeleton-card"></div>').join('');

  const q = encodeURIComponent($('#movieSearch')?.value || '');
  const genre = encodeURIComponent($('#genreFilter')?.value || '');
  const language = encodeURIComponent($('#languageFilter')?.value || '');

  try {
    const res = await fetch(`api/search-movies.php?q=${q}&genre=${genre}&language=${language}`);
    const movies = await res.json();
    box.innerHTML = movies.map(movie => `
      <article class="movie-card">
        <img src="${movie.poster}" alt="${movie.title}">
        <div class="movie-card-body">
          <span>${movie.genre} &bull; ${movie.language}</span>
          <h3>${movie.title}</h3>
          <div class="rating"><i class="fa-solid fa-star"></i> ${movie.rating}/10</div>
          <a href="movie.php?id=${movie.id}" class="btn btn-primary full">View Details</a>
        </div>
      </article>`).join('') || '<p class="muted">No movies found. Try another search or category.</p>';
  } catch (error) {
    box.innerHTML = '<p class="muted">Unable to load movies right now.</p>';
  }
}

['movieSearch', 'genreFilter', 'languageFilter'].forEach(id => {
  $('#' + id)?.addEventListener('input', loadMovies);
  $('#' + id)?.addEventListener('change', loadMovies);
});
loadMovies();

$$('[data-favorite]').forEach(btn => btn.addEventListener('click', async () => {
  const body = new URLSearchParams({ movie_id: btn.dataset.favorite });
  const res = await fetch('api/favorite.php', { method: 'POST', body });
  const data = await res.json();
  showToast(data.message, data.success === false ? 'error' : 'success');
}));

const selected = new Set();
const seatInput = $('#selectedSeats');

function formatMoney(amount, currency = 'INR') {
  return new Intl.NumberFormat('en-IN', {
    style: 'currency',
    currency,
    minimumFractionDigits: 2
  }).format(amount);
}

function updateSeatSummary() {
  const seats = [...selected];
  if (seatInput) seatInput.value = seats.join(',');
  if ($('#seatText')) $('#seatText').textContent = seats.join(', ') || 'None';
  if ($('#summarySeatText')) $('#summarySeatText').textContent = seats.join(', ') || 'None';

  const price = Number($('#totalPrice')?.dataset.price || 0);
  const currency = $('#totalPrice')?.dataset.currency || 'INR';
  const total = formatMoney(price * seats.length, currency);
  if ($('#totalPrice')) $('#totalPrice').textContent = total;
  if ($('#summaryTotalPrice')) $('#summaryTotalPrice').textContent = total;
  if ($('#seatCount')) $('#seatCount').textContent = String(seats.length);
  if ($('#payBtn')) $('#payBtn').disabled = seats.length === 0;
}

$$('.seat:not(.taken)').forEach(seat => seat.addEventListener('click', () => {
  const id = seat.dataset.seat;
  selected.has(id) ? selected.delete(id) : selected.add(id);
  seat.classList.toggle('selected');
  updateSeatSummary();
}));

const currencySelect = $('#paymentCurrency');
function updatePaymentCurrency() {
  if (!currencySelect) return;

  const selectedOption = currencySelect.options[currencySelect.selectedIndex];
  const rate = Number(selectedOption?.dataset.rate || 1);
  const currency = currencySelect.value || 'INR';
  if ($('#currentCurrency')) $('#currentCurrency').textContent = currency;

  $$('[data-base-amount]').forEach(item => {
    const amount = Number(item.dataset.baseAmount || 0) * rate;
    item.textContent = formatMoney(amount, currency);
  });
}

currencySelect?.addEventListener('change', updatePaymentCurrency);
updatePaymentCurrency();

if ($('#qrcode')) {
  new QRCode($('#qrcode'), { text: $('#qrcode').dataset.ticket, width: 116, height: 116 });
}

$('#downloadTicket')?.addEventListener('click', () => {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();
  doc.setFontSize(18);
  doc.text('ShowPulse Ticket Receipt', 16, 18);
  doc.setFontSize(11);
  doc.text($('#ticketReceipt').innerText, 16, 32);
  doc.save('showpulse-ticket.pdf');
});

$$('[data-chart]').forEach(canvas => {
  const textColor = getComputedStyle(document.body).color;
  new Chart(canvas, {
    type: canvas.dataset.chart,
    data: {
      labels: JSON.parse(canvas.dataset.labels || '[]'),
      datasets: [{
        label: 'ShowPulse',
        data: JSON.parse(canvas.dataset.values || '[]'),
        borderColor: '#e50914',
        backgroundColor: ['#e50914', '#f5c84b', '#36d7ff', '#30d158', '#ff4d6d'],
        tension: .35,
        borderWidth: 3
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { labels: { color: textColor } } },
      scales: canvas.dataset.chart === 'pie' ? {} : {
        x: { ticks: { color: '#a4a8b6' }, grid: { color: 'rgba(255,255,255,.08)' } },
        y: { ticks: { color: '#a4a8b6' }, grid: { color: 'rgba(255,255,255,.08)' } }
      }
    }
  });
});

$$('.table-search').forEach(input => input.addEventListener('input', () => {
  const table = input.closest('.glass-panel')?.querySelector('tbody');
  const term = input.value.toLowerCase();
  if (!table) return;
  $$('tr', table).forEach(row => {
    row.style.display = row.innerText.toLowerCase().includes(term) ? '' : 'none';
  });
}));
