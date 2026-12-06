import { ArrowUp } from 'lucide-react'
import { getAssetUrl } from '../../api'

const BRAND_LOGO = getAssetUrl('assets/icons/AB logo.png')

export default function Footer() {
  return (
    <footer className='border-t border-line bg-sky-50/80'>
      <div className='max-w-7xl mx-auto px-4 sm:px-6 lg:px-8'>
        <div className='flex items-center justify-between gap-6 py-10'>
          <LinkToHome />
          <div className='flex items-center gap-4'>
            <p className='text-xs font-mono text-muted'>
              Designed & built with care. <span className='text-soft'>&copy; {new Date().getFullYear()} Ace Beralde.</span>
            </p>
            <a href='#home' className='w-8 h-8 rounded border border-line flex items-center justify-center text-soft hover:text-violet-700 hover:border-violet-300 transition-colors' aria-label='Back to top'>
              <ArrowUp className='w-4 h-4' />
            </a>
          </div>
        </div>
      </div>
    </footer>
  )
}

function LinkToHome() {
  return (
    <a href='/' className='flex items-center gap-2' onClick={(e) => { e.preventDefault(); window.scrollTo(0, 0) }}>
      <img src={BRAND_LOGO} alt='' width='40' height='40' decoding='async' className='h-9 w-9 shrink-0 object-contain' />
      <span className='font-display font-semibold text-xs tracking-tighter text-slate-900'>ACE<span className='text-violet-600'>.</span>BERALDE</span>
    </a>
  )
}