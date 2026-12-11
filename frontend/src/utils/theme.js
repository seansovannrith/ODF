import { ref } from 'vue'

const KEY = 'odf-theme'

function initial() {
  const saved = localStorage.getItem(KEY)
  if (saved === 'light' || saved === 'dark') return saved
  return window.matchMedia?.('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
}

/** Current colour theme: 'light' or 'dark' (shared by every component). */
export const theme = ref(initial())

function apply(value) {
  document.documentElement.setAttribute('data-bs-theme', value)
}
apply(theme.value)

export function toggleTheme() {
  theme.value = theme.value === 'dark' ? 'light' : 'dark'
  localStorage.setItem(KEY, theme.value)
  apply(theme.value)
}
