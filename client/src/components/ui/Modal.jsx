import { useEffect } from 'react'
import { X } from 'lucide-react'

export default function Modal({ isOpen, onClose, title, children }) {
  useEffect(() => {
    if (!isOpen) return undefined

    const handleKeyDown = (event) => {
      if (event.key === 'Escape') onClose()
    }

    document.body.style.overflow = 'hidden'
    window.addEventListener('keydown', handleKeyDown)
    return () => {
      document.body.style.overflow = ''
      window.removeEventListener('keydown', handleKeyDown)
    }
  }, [isOpen, onClose])

  if (!isOpen) return null

  return (
    <div className='fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/45 p-4 backdrop-blur-sm' onMouseDown={(event) => {
      if (event.target === event.currentTarget) onClose()
    }}>
      <div role='dialog' aria-modal='true' aria-labelledby='project-modal-title' className='relative z-10 max-h-[85vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-sky-200 bg-white shadow-2xl shadow-slate-900/20'>
        <div className='sticky top-0 flex items-center justify-between border-b border-sky-100 bg-white/95 px-6 py-4 backdrop-blur'>
          <h3 id='project-modal-title' className='font-display text-lg font-semibold text-slate-900'>{title}</h3>
          <button type='button' onClick={onClose} aria-label='Close project details' className='rounded-lg p-2 text-slate-600 transition hover:bg-violet-50 hover:text-violet-700'>
            <X className='h-5 w-5' />
          </button>
        </div>
        <div className='px-6 py-6'>{children}</div>
      </div>
    </div>
  )
}