// script.js: Client-side functionality

function setWelcomeMessage() {
  const welcomeElement = document.getElementById('welcome-message')
  if (welcomeElement) {
    const hour = new Date().getHours()
    let greeting =
      hour < 12 ? 'Good Morning' : hour < 18 ? 'Good Afternoon' : 'Good Evening'
    welcomeElement.textContent = `${greeting}, Admin`
  }
}

function toggleTheme() {
  document.body.classList.toggle('dark-mode')
  const isDark = document.body.classList.contains('dark-mode')
  localStorage.setItem('theme', isDark ? 'dark' : 'light')
}

function loadTheme() {
  const savedTheme = localStorage.getItem('theme')
  if (savedTheme === 'dark') {
    document.body.classList.add('dark-mode')
  }
}

function validateLoginForm() {
  const form = document.getElementById('login-form')
  if (!form) return

  const emailInput = document.getElementById('email')
  const passwordInput = document.getElementById('password')
  const emailError = document.getElementById('email-error')
  const passwordError = document.getElementById('password-error')

  form.addEventListener('submit', function (event) {
    let isValid = true

    emailError.textContent = ''
    passwordError.textContent = ''

    if (!emailInput.value.trim()) {
      emailError.textContent = 'Email is required'
      isValid = false
    } else if (!/^\S+@\S+\.\S+$/.test(emailInput.value)) {
      emailError.textContent = 'Please enter a valid email address'
      isValid = false
    }

    if (!passwordInput.value) {
      passwordError.textContent = 'Password is required'
      isValid = false
    } else if (passwordInput.value.length < 6) {
      passwordError.textContent = 'Password must be at least 6 characters'
      isValid = false
    }

    if (!isValid) {
      event.preventDefault()
    }
  })
}

document.addEventListener('DOMContentLoaded', () => {
  setWelcomeMessage()
  loadTheme()
  validateLoginForm()

  // Show error if login failed
  if (window.location.search.includes('error=invalid')) {
    const generalError = document.getElementById('general-error')
    if (generalError) {
      generalError.textContent = 'Invalid email or password'
    }
    // Clean URL
    window.history.replaceState({}, document.title, window.location.pathname)
  }

  const themeButton = document.getElementById('theme-toggle')
  if (themeButton) {
    themeButton.addEventListener('click', toggleTheme)
  }
})
