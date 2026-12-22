const STORAGE_KEY = 'theme'

const storedTheme = () => {
  try {
    return localStorage.getItem(STORAGE_KEY)
  } catch (e) {
    return null
  }
}

const systemTheme = () =>
  window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'

const currentTheme = () => storedTheme() || systemTheme()

const applyTheme = (theme) => {
  if (theme === 'dark' || theme === 'light') {
    document.documentElement.setAttribute('data-theme', theme)
  } else {
    document.documentElement.removeAttribute('data-theme')
  }
}

// Keeps the stored/manual choice in sync; without one the CSS follows the OS setting.
const initTheme = () => applyTheme(storedTheme())

const toggleTheme = () => {
  const next = currentTheme() === 'dark' ? 'light' : 'dark'
  try {
    localStorage.setItem(STORAGE_KEY, next)
  } catch (e) {
    // localStorage unavailable: theme still applies for this page view
  }
  applyTheme(next)
  return next
}

export {initTheme, toggleTheme, currentTheme}
