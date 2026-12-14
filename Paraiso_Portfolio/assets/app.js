/* Music player */
const audio  = document.getElementById('audio');
const player = document.getElementById('player');

if (audio && player) {
  const bars = [...document.querySelectorAll('#viz span')];
  let timer = null;

  function animate() {
    bars.forEach((b, i) => {
      // random pattern: a moving wave mixed with noise
      const wave = (Math.sin(Date.now() / 220 + i * 0.6) + 1) / 2;
      b.style.height = Math.max(8, Math.min(100, wave * 55 + Math.random() * 45)) + '%';
    });
  }
  function start() { player.classList.add('playing'); if (!timer) timer = setInterval(animate, 120); }
  function stop() {
    player.classList.remove('playing');
    clearInterval(timer); timer = null;
    bars.forEach(b => b.style.height = '8%');
  }

  document.getElementById('playBtn').addEventListener('click', () => {
    audio.paused ? audio.play().catch(stop) : audio.pause();
  });
  audio.addEventListener('play', start);
  audio.addEventListener('pause', stop);
  audio.addEventListener('ended', stop);

  /* Like / Comment / Share / Favorite */
  player.querySelector('.actions').addEventListener('click', async ev => {
    const btn = ev.target.closest('.act'); if (!btn) return;
    const what = btn.dataset.do;
    const count = btn.querySelector('.count');
    const bump = d => { count.textContent = Math.max(0, (+count.textContent || 0) + d); };
    if (what === 'like' || what === 'fav') bump(btn.classList.toggle('on') ? 1 : -1);
    if (what === 'comment') {
      const c = prompt('Leave a comment:');
      if (c) bump(1);   // hook this up to a PHP endpoint later
    }
    if (what === 'share') {
      try {
        if (navigator.share) await navigator.share({ title: document.title, url: location.href });
        else { await navigator.clipboard.writeText(location.href); btn.title = 'Link copied'; }
        bump(1);
      } catch (_) {}
    }
  });
}
