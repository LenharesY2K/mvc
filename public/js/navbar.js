document.addEventListener('DOMContentLoaded', () => {

  function toggleDropdown(dropId, iconId, open) {
    const drop = document.getElementById(dropId);
    const icon = document.getElementById(iconId);
    if (open) {
      drop.classList.remove('hidden');
      if (icon) icon.style.transform = 'rotate(180deg)';
    } else {
      drop.classList.add('hidden');
      if (icon) icon.style.transform = '';
    }
  }

  function setupDropdown(wrapperId, toggleId, dropId, iconId) {
    const wrapper = document.getElementById(wrapperId);
    const toggle  = document.getElementById(toggleId);
    if (!wrapper || !toggle) return; // segurança
    let open = false;

    toggle.addEventListener('click', (e) => {
      e.stopPropagation();
      open = !open;
      toggleDropdown(dropId, iconId, open);
      document.dispatchEvent(new CustomEvent('close-dropdowns', { detail: wrapperId }));
    });

    document.addEventListener('close-dropdowns', (e) => {
      if (e.detail !== wrapperId) {
        open = false;
        toggleDropdown(dropId, iconId, false);
      }
    });

    document.addEventListener('click', () => {
      open = false;
      toggleDropdown(dropId, iconId, false);
    });

    wrapper.addEventListener('click', (e) => e.stopPropagation());
  }

  // Dropdowns desktop
  setupDropdown('explore-wrapper', 'explore-toggle', 'explore-drop', 'explore-icon');
  setupDropdown('profile-wrapper', 'profile-toggle', 'profile-drop', null);

  // Menu mobile
  const menuBtn    = document.getElementById('menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');

  menuBtn?.addEventListener('click', () => {
    const isHidden = mobileMenu.classList.toggle('hidden');
    menuBtn.textContent = isHidden ? '☰' : '✕';
  });

  // Submenu Explorar mobile
  const mobileExploreBtn     = document.getElementById('mobile-explore-btn');
  const mobileExploreSub     = document.getElementById('mobile-explore-sub');
  const mobileExploreChevron = document.getElementById('mobile-explore-chevron');

  mobileExploreBtn?.addEventListener('click', () => {
    const isHidden = mobileExploreSub.classList.toggle('hidden');
    mobileExploreChevron.style.transform = isHidden ? '' : 'rotate(180deg)';
  });

});