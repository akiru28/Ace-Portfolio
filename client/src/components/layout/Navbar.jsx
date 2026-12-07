import { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import { ArrowUpRight, LockKeyhole, Menu, Moon, Sun, X } from 'lucide-react'
import { getAssetUrl } from '../../api'

const BRAND_LOGO = getAssetUrl('assets/icons/AB logo.png')
const ADMIN_URL = import.meta.env.DEV
  ? `http://localhost${__PHP_APP_BASE__}admin/`
  : getAssetUrl('admin/')

const NAV_LINKS = [
  { label: 'Home', href: '#home' },
  { label: 'About', href: '#about' },
  { label: 'Portfolio', href: '#portfolio' },
  { label: 'Contact', href: '#contact' },
]

export default function Navbar({ theme, onThemeToggle }) {
  const [isOpen, setIsOpen] = useState(false)
  const [scrolled, setScrolled] = useState(false)

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 20)
    window.addEventListener('scroll', onScroll)
    onScroll()
    return () => window.removeEventListener('scroll', onScroll)
  }, [])

  return (
    <header className='fixed inset-x-0 top-4 z-50 px-4'>
      <div className={`mx-auto max-w-5xl rounded-2xl border transition-all duration-300 ${scrolled ? 'border-sky-200/80 bg-white/90 shadow-[0_12px_40px_rgba(82,96,145,.14)] dark:border-white/10 dark:bg-slate-950/85 dark:shadow-[0_12px_40px_rgba(0,0,0,.4)]' : 'border-sky-100/80 bg-white/75 dark:border-white/10 dark:bg-slate-950/70'} backdrop-blur-xl`}>
        <div className='flex h-14 items-center px-4 sm:px-6'>
          <Link to='/' onClick={() => setIsOpen(false)} className='flex items-center gap-2.5' aria-label='Ace Beralde home'>
            <img src={BRAND_LOGO} alt='' width='40' height='40' decoding='async' className='h-9 w-9 shrink-0 object-contain' />
            <span className='font-display text-sm font-semibold tracking-tight text-slate-900 dark:text-slate-100'>ACE<span className='text-violet-600 dark:text-violet-300'>.</span>BERALDE</span>
          </Link>

          <nav aria-label='Main navigation' className='ml-auto hidden items-center gap-8 md:flex'>
            {NAV_LINKS.map((link) => (
              <a key={link.label} href={link.href} className='text-xs text-slate-600 transition-colors hover:text-violet-700 dark:text-slate-300 dark:hover:text-sky-200'>
                {link.label}
              </a>
            ))}
          </nav>

          <a href='#contact' className='ml-6 hidden items-center gap-2 whitespace-nowrap rounded-full border border-sky-200 px-4 py-2 text-xs text-slate-700 transition-colors hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 dark:border-white/15 dark:text-slate-200 dark:hover:border-violet-300/50 dark:hover:text-violet-200 md:flex'>
            Let's talk <ArrowUpRight className='h-3.5 w-3.5' />
          </a>
          <div className='ml-auto flex shrink-0 items-center gap-2 md:ml-6'>
            <a
              href={ADMIN_URL}
              className='inline-flex items-center gap-1.5 rounded-lg border border-sky-200/80 bg-white/70 px-2.5 py-2 text-[11px] font-medium text-slate-600 transition hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 dark:border-white/10 dark:bg-slate-900/80 dark:text-slate-300 dark:hover:border-violet-300/40 dark:hover:bg-violet-500/15 dark:hover:text-violet-200'
              aria-label='Admin login'
              title='Admin login'
            >
              <LockKeyhole className='h-3.5 w-3.5' />
              <span className='hidden sm:inline'>Admin</span>
            </a>
            <button
              type='button'
              onClick={onThemeToggle}
              className='rounded-lg border border-sky-200 bg-white/70 p-2 text-slate-700 transition hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 dark:border-white/10 dark:bg-slate-900/80 dark:text-sky-200 dark:hover:border-violet-300/40 dark:hover:bg-violet-500/15'
              aria-label={theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'}
              aria-pressed={theme === 'dark'}
              title={theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'}
            >
              {theme === 'dark' ? <Sun className='h-4 w-4' /> : <Moon className='h-4 w-4' />}
            </button>
            <button
              type='button'
              onClick={() => setIsOpen((open) => !open)}
              className='rounded-lg p-2 text-slate-700 hover:bg-sky-50 dark:text-slate-200 dark:hover:bg-white/10 md:hidden'
              aria-label={isOpen ? 'Close navigation menu' : 'Open navigation menu'}
              aria-expanded={isOpen}
            >
              {isOpen ? <X className='h-5 w-5' /> : <Menu className='h-5 w-5' />}
            </button>
          </div>
        </div>

        {isOpen && (
          <nav aria-label='Mobile navigation' className='border-t border-sky-100 px-4 py-3 dark:border-white/10 md:hidden'>
            {NAV_LINKS.map((link) => (
              <a
                key={link.label}
                href={link.href}
                onClick={() => setIsOpen(false)}
                className='block rounded-lg px-3 py-3 text-sm text-slate-700 transition-colors hover:bg-violet-50 hover:text-violet-700 dark:text-slate-300 dark:hover:bg-violet-500/10 dark:hover:text-violet-200'
              >
                {link.label}
              </a>
            ))}
          </nav>
        )}
      </div>
    </header>
  )
}