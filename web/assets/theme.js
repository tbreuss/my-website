(function () {
  var MOON = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>'
  var SUN = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path></svg>'

  var button = document.querySelector('.theme-toggle')
  if (!button) return

  var storedTheme = function () {
    try {
      return localStorage.getItem('theme')
    } catch (e) {
      return null
    }
  }

  var isDark = function () {
    var stored = storedTheme()
    if (stored === 'dark' || stored === 'light') return stored === 'dark'
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches
  }

  var render = function () {
    // show the mode the click switches to
    button.innerHTML = isDark() ? SUN : MOON
  }

  button.addEventListener('click', function () {
    var next = isDark() ? 'light' : 'dark'
    try {
      localStorage.setItem('theme', next)
    } catch (e) {}
    document.documentElement.setAttribute('data-theme', next)
    render()
  })

  if (window.matchMedia) {
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
      if (!storedTheme()) render()
    })
  }

  render()
})()

// lazy loading images (same behaviour as the old Mithril site)
;(function () {
  var lazyLoadImages = function () {
    var elements = document.querySelectorAll('img[data-src]')
    for (var i = 0; i < elements.length; i++) {
      var boundingClientRect = elements[i].getBoundingClientRect()
      if (elements[i].hasAttribute('data-src') && boundingClientRect.top < window.innerHeight) {
        elements[i].setAttribute('src', elements[i].getAttribute('data-src'))
        elements[i].removeAttribute('data-src')
      }
    }
  }

  window.addEventListener('scroll', lazyLoadImages)
  window.addEventListener('load', lazyLoadImages)
  window.addEventListener('resize', lazyLoadImages)
  lazyLoadImages()
})()

// external links open in a new window, internal links stay in the same one
;(function () {
  var links = document.querySelectorAll('a[href]')
  for (var i = 0; i < links.length; i++) {
    var url
    try {
      url = new URL(links[i].getAttribute('href'), location.href)
    } catch (e) {
      continue
    }
    if ((url.protocol === 'http:' || url.protocol === 'https:') && url.host !== location.host) {
      links[i].setAttribute('target', '_blank')
      links[i].setAttribute('rel', 'noopener')
    }
  }
})()
