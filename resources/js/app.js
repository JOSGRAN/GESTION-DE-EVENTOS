import './bootstrap';

// Persistencia de tema/marca y transiciones suaves
(() => {
  const root = document.documentElement;
  const THEME_KEY = 'ui_theme';
  const BRAND_KEY = 'ui_brand';

  function applyThemeBrand(theme, brand) {
    if (theme) root.setAttribute('data-theme', theme);
    if (brand) root.setAttribute('data-brand', brand);
  }

  function setTransitionPulse() {
    root.classList.add('u-theme-transition');
    window.clearTimeout(setTransitionPulse._t);
    setTransitionPulse._t = window.setTimeout(() => {
      root.classList.remove('u-theme-transition');
    }, 350);
  }

  function initFromStorage() {
    const storedTheme = localStorage.getItem(THEME_KEY) || 'light';
    const storedBrand = localStorage.getItem(BRAND_KEY) || 'default';
    applyThemeBrand(storedTheme, storedBrand);
    // Sincronizar selects si existen
    const themeSelects = document.querySelectorAll('[data-theme-toggle]');
    themeSelects.forEach(sel => { try { sel.value = storedTheme; } catch(e){} });
    const brandSelects = document.querySelectorAll('[data-brand-toggle]');
    brandSelects.forEach(sel => { try { sel.value = storedBrand; } catch(e){} });
  }

  function bindControls() {
    document.querySelectorAll('[data-theme-toggle]').forEach(el => {
      el.addEventListener('change', (e) => {
        const val = e.target.value;
        localStorage.setItem(THEME_KEY, val);
        setTransitionPulse();
        applyThemeBrand(val, null);
      });
    });
    document.querySelectorAll('[data-brand-toggle]').forEach(el => {
      el.addEventListener('change', (e) => {
        const val = e.target.value;
        localStorage.setItem(BRAND_KEY, val);
        setTransitionPulse();
        applyThemeBrand(null, val);
      });
    });
    document.querySelectorAll('[data-theme-brand-reset]').forEach(btn => {
      btn.addEventListener('click', () => {
        localStorage.setItem(THEME_KEY, 'light');
        localStorage.setItem(BRAND_KEY, 'default');
        setTransitionPulse();
        applyThemeBrand('light', 'default');
        // re-sync selects
        document.querySelectorAll('[data-theme-toggle]').forEach(sel => { try { sel.value = 'light'; } catch(e){} });
        document.querySelectorAll('[data-brand-toggle]').forEach(sel => { try { sel.value = 'default'; } catch(e){} });
      });
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initFromStorage();
    bindControls();
  });
})();