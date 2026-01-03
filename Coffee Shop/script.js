// filepath: script.js
// Controls opening/closing modal and loading menu.php

document.addEventListener('DOMContentLoaded', function () {
  const menuBtn = document.getElementById('menuBtn');
  const modal = document.getElementById('menuModal');
  const modalContent = document.getElementById('modalContent');
  const closeBtn = document.getElementById('closeModal');
  const backdrop = document.querySelector('.modal-backdrop');
  const closeFromMenu = document.getElementById('closeFromMenu');

  // open modal and fetch menu
  async function openMenu() {
    modal.setAttribute('aria-hidden', 'false');
    document.documentElement.style.overflow = 'hidden'; // prevent background scroll
    // fetch menu.php
    try {
      const res = await fetch('menu.php', {cache:'no-store'});
      if (!res.ok) throw new Error('Failed to load menu');
      const html = await res.text();
      modalContent.innerHTML = html;
      modalContent.focus();
      attachAddHandlers(); // attach buttons inside injected content
    } catch (err) {
      modalContent.innerHTML = '<div class="loader">Could not load menu. Please try again later.</div>';
      console.error(err);
    }
  }

  function closeMenu() {
    modal.setAttribute('aria-hidden', 'true');
    document.documentElement.style.overflow = '';
    // optional: clear content to free memory
    modalContent.innerHTML = '<div class="loader">Loading menu…</div>';
  }

  // click handlers
  menuBtn && menuBtn.addEventListener('click', openMenu);
  closeBtn && closeBtn.addEventListener('click', closeMenu);
  backdrop && backdrop.addEventListener('click', closeMenu);
  closeFromMenu && closeFromMenu.addEventListener('click', closeMenu);

  // keyboard accessibility: ESC to close
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false') closeMenu();
  });

  // attach handlers to Add buttons inside injected menu
  function attachAddHandlers() {
    const addBtns = modalContent.querySelectorAll('.add-btn');
    addBtns.forEach(btn => {
      btn.addEventListener('click', (ev) => {
        const name = btn.getAttribute('data-item') || 'Item';
        // visual feedback
        btn.textContent = 'Added';
        btn.disabled = true;
        btn.style.opacity = 0.9;
        // small ephemeral toast (simple)
        showToast(`${name} added to cart`);
        // real project: send to server/cart session via fetch
      });
    });
  }

  // simple toast
  function showToast(text){
    const t = document.createElement('div');
    t.textContent = text;
    t.style.position = 'fixed';
    t.style.left = '50%';
    t.style.bottom = '6%';
    t.style.transform = 'translateX(-50%)';
    t.style.padding = '0.6rem 0.9rem';
    t.style.background = 'rgba(62,39,35,0.95)';
    t.style.color = '#fff';
    t.style.borderRadius = '999px';
    t.style.zIndex = 1400;
    t.style.fontSize = '0.95rem';
    document.body.appendChild(t);
    setTimeout(()=> t.style.opacity = '0', 2200);
    setTimeout(()=> t.remove(), 2700);
  }

});
