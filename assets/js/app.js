const $ = (s, p = document) => p.querySelector(s);
const $$ = (s, p = document) => [...p.querySelectorAll(s)];

window.addEventListener('load', () => $('#loader')?.classList.add('hidden'));

const savedTheme = localStorage.getItem('theme') || 'dark';
document.documentElement.dataset.theme = savedTheme;
$('#themeToggle')?.addEventListener('click', () => {
  const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
  document.documentElement.dataset.theme = next;
  localStorage.setItem('theme', next);
});

$('[data-nav-toggle]')?.addEventListener('click', () => $('[data-nav-links]')?.classList.toggle('open'));
$('[data-sidebar-toggle]')?.addEventListener('click', () => $('.sidebar')?.classList.toggle('open'));
setTimeout(() => $('[data-toast]')?.remove(), 3500);

const slider = $('[data-hero-slider]');
if (slider && slider.children.length > 1) {
  let index = 0;
  setInterval(() => {
    index = (index + 1) % slider.children.length;
    slider.style.transform = `translateX(-${index * 100}%)`;
  }, 4800);
}

async function loadMovies() {
  const box = $('#movieResults');
  if (!box) return;
  box.innerHTML = '<p class="muted">Loading movies...</p>';
  const q = encodeURIComponent($('#movieSearch')?.value || '');
  const genre = encodeURIComponent($('#genreFilter')?.value || '');
  const language = encodeURIComponent($('#languageFilter')?.value || '');
  const res = await fetch(`api/search-movies.php?q=${q}&genre=${genre}&language=${language}`);
  const movies = await res.json();
  box.innerHTML = movies.map(movie => `
    <article class="movie-card">
      <img src="${movie.poster}" alt="${movie.title}">
      <div class="movie-card-body">
        <span>${movie.genre} • ${movie.language}</span>
        <h3>${movie.title}</h3>
        <div class="rating"><i class="fa-solid fa-star"></i> ${movie.rating}/10</div>
        <a href="movie.php?id=${movie.id}" class="btn btn-primary full">View Details</a>
      </div>
    </article>`).join('') || '<p class="muted">No movies found.</p>';
}
['movieSearch','genreFilter','languageFilter'].forEach(id => $('#' + id)?.addEventListener('input', loadMovies));
loadMovies();

$$('[data-favorite]').forEach(btn => btn.addEventListener('click', async () => {
  const body = new URLSearchParams({ movie_id: btn.dataset.favorite });
  const res = await fetch('api/favorite.php', { method: 'POST', body });
  const data = await res.json();
  alert(data.message);
}));

const selected = new Set();
const seatInput = $('#selectedSeats');
$$('.seat:not(.taken)').forEach(seat => seat.addEventListener('click', () => {
  const id = seat.dataset.seat;
  selected.has(id) ? selected.delete(id) : selected.add(id);
  seat.classList.toggle('selected');
  const seats = [...selected];
  if (seatInput) seatInput.value = seats.join(',');
  if ($('#seatText')) $('#seatText').textContent = seats.join(', ') || 'None';
  const price = Number($('#totalPrice')?.dataset.price || 0);
  if ($('#totalPrice')) $('#totalPrice').textContent = '$' + (price * seats.length).toFixed(2);
  if ($('#payBtn')) $('#payBtn').disabled = seats.length === 0;
}));

if ($('#qrcode')) {
  new QRCode($('#qrcode'), { text: $('#qrcode').dataset.ticket, width: 112, height: 112 });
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
  new Chart(canvas, {
    type: canvas.dataset.chart,
    data: {
      labels: JSON.parse(canvas.dataset.labels || '[]'),
      datasets: [{ label: 'ShowPulse', data: JSON.parse(canvas.dataset.values || '[]'), borderColor: '#00e599', backgroundColor: ['#00e599','#12d6ff','#b7ff4f','#ffd166','#ff5570'], tension: .35 }]
    },
    options: { responsive: true, plugins: { legend: { labels: { color: getComputedStyle(document.body).color } } }, scales: canvas.dataset.chart === 'pie' ? {} : { x: { ticks: { color: '#94a3b8' } }, y: { ticks: { color: '#94a3b8' } } } }
  });
});

$$('.table-search').forEach(input => input.addEventListener('input', () => {
  const table = input.closest('.glass-panel')?.querySelector('tbody');
  const term = input.value.toLowerCase();
  $$('tr', table).forEach(row => row.style.display = row.innerText.toLowerCase().includes(term) ? '' : 'none');
}));
