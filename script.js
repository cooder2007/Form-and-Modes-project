/**
 * script.js
 * Client-side logic for:
 * - Theme toggle (light/dark) with sliding circle and sliding text animation
 * - Auto-fill email full address preview (optional helper)
 *
 * Comments explain what each block does.
 */

// Grab frequently used DOM elements
const themeToggle = document.getElementById('themeToggle');
const modeText = document.getElementById('modeText');
const toggleIcon = document.getElementById('toggleIcon');
const body = document.body;

// Utility: set UI to light mode state (updates classes, label, icon)
function setLightMode() {
  body.classList.add('light');
  body.classList.remove('dark');
  modeText.textContent = 'Light';
  if (toggleIcon) toggleIcon.src = 'light.png';
  // Persist preference in localStorage so both pages remember the last chosen mode
  try { localStorage.setItem('theme', 'light'); } catch(e){}
}

// Utility: set UI to dark mode state
function setDarkMode() {
  body.classList.add('dark');
  body.classList.remove('light');
  modeText.textContent = 'Dark';
  if (toggleIcon) toggleIcon.src = 'dark.png';
  try { localStorage.setItem('theme', 'dark'); } catch(e){}
}

// Toggle handler — flips between light and dark
function toggleTheme() {
  if (body.classList.contains('light')) {
    setDarkMode();
  } else {
    setLightMode();
  }
}

// Attach click listener to the visible toggle (if present)
if (themeToggle) {
  themeToggle.addEventListener('click', toggleTheme);
}

// On initial load, restore theme from localStorage (so dashboard & form stay consistent)
(function restoreThemeOnLoad() {
  try {
    const saved = localStorage.getItem('theme');
    if (saved === 'light') setLightMode();
    else setDarkMode(); // default
  } catch (e) {
    // If localStorage not available, fallback to dark
    setDarkMode();
  }
})();

/* Optional helper:
   Build full email preview on the form as the user changes the local part or domain.
   This is client-side convenience; the server reconstructs email from posted parts.
*/
(function wireEmailPreview() {
  const nameInput = document.getElementById('email_name');
  const domainSelect = document.getElementById('email_domain');

  if (!nameInput || !domainSelect) return;

  // Create a small preview element under the email field (if you want)
  const preview = document.createElement('div');
  preview.style.fontSize = '13px';
  preview.style.marginTop = '6px';
  preview.style.opacity = '0.85';
  preview.style.fontStyle = 'italic';
  preview.textContent = '';

  // Insert preview after the parent input-group
  const parentGroup = nameInput.closest('.input-group');
  if (parentGroup) parentGroup.parentNode.insertBefore(preview, parentGroup.nextSibling);

  function updatePreview() {
    const name = nameInput.value.trim();
    const domain = domainSelect.value || '';
    if (name) preview.textContent = `Email: ${name}${domain}`;
    else preview.textContent = 'Email: (enter local part)';
  }

  nameInput.addEventListener('input', updatePreview);
  domainSelect.addEventListener('change', updatePreview);

  updatePreview();
})();
