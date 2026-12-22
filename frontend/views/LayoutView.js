import m from 'mithril'
import {currentTheme, toggleTheme} from '../helpers/ThemeHelper'

const iconAttrs = {
  width: 18,
  height: 18,
  viewBox: '0 0 24 24',
  fill: 'none',
  stroke: 'currentColor',
  'stroke-width': 2,
  'stroke-linecap': 'round',
  'stroke-linejoin': 'round',
  'aria-hidden': 'true'
}

const MoonIcon = () => m('svg', iconAttrs,
  m('path', {d: 'M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z'})
)

const SunIcon = () => m('svg', iconAttrs, [
  m('circle', {cx: 12, cy: 12, r: 4}),
  m('path', {d: 'M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41'})
])

export const LayoutView = {
  view: ({children}) => m('.app',
    m('header.site-header',
      m('h1.site-title',
        m(m.route.Link, {href: '/'}, m('span.title-text', 'Thomas Breuss'))
      ),
      m('nav.site-navigation',
        m('ul',
          m('li.site-navigation__portfolio',
            m(m.route.Link, {href: '/portfolio'}, 'Portfolio')
          ),
          m('li.site-navigation__artikel',
            m(m.route.Link, {href: '/artikel'}, 'Artikel')
          ),
          m('li.site-navigation__erlebnisse',
            m(m.route.Link, {href: '/erlebnisse'}, 'Erlebnisse')
          ),
          m('li',
            m('button.theme-toggle', {
              type: 'button',
              'aria-label': 'Hell/Dunkel umschalten',
              title: 'Hell/Dunkel umschalten',
              onclick: () => {
                toggleTheme()
                m.redraw()
              }
            }, currentTheme() === 'dark' ? SunIcon() : MoonIcon())
          )
        )
      )
    ),
    m('.main', children),
    m('.site-footer',
      m('p.github', m('a', {href:'https://github.com/tbreuss/my-website', target:'_blank'}, 'GitHub')),
      m('p.hug', '© ' + new Date().getFullYear() + ' Thomas Breuss')
    )
  )
}
