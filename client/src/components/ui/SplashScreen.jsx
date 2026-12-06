import { useLayoutEffect } from 'react'
import { AnimatePresence, motion, useReducedMotion } from 'framer-motion'
import { getAssetUrl } from '../../api'

const NAME = 'ACE BERALDE'

export default function SplashScreen({ progress, onIntroComplete, onSkip }) {
  const prefersReducedMotion = useReducedMotion()
  const reduceMotion = Boolean(prefersReducedMotion)

  useLayoutEffect(() => {
    const previousOverflow = document.body.style.overflow
    const previousPaddingRight = document.body.style.paddingRight
    const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth
    const currentPaddingRight = Number.parseFloat(window.getComputedStyle(document.body).paddingRight) || 0

    document.body.style.overflow = 'hidden'
    if (scrollbarWidth > 0) {
      document.body.style.paddingRight = `${currentPaddingRight + scrollbarWidth}px`
    }

    return () => {
      document.body.style.overflow = previousOverflow
      document.body.style.paddingRight = previousPaddingRight
    }
  }, [])

  return (
    <motion.div
      initial={false}
      exit={reduceMotion ? { opacity: 0 } : { y: '-100%' }}
      transition={reduceMotion ? { duration: 0.01 } : { duration: 0.72, ease: [0.76, 0, 0.24, 1] }}
      className='fixed inset-0 z-[100] flex min-h-[100svh] items-center justify-center overflow-hidden bg-[#050816] px-5 text-white'
    >
      <div
        aria-hidden='true'
        className='pointer-events-none absolute inset-0'
        style={{
          background: 'radial-gradient(ellipse at 50% 34%, rgba(37, 99, 235, 0.16), transparent 58%), radial-gradient(ellipse at 72% 68%, rgba(124, 58, 237, 0.12), transparent 54%)',
        }}
      />
      <div aria-live='polite' aria-atomic='true' className='sr-only' role='status'>
        Portfolio loading: {progress} percent.
      </div>

      <div className='relative flex w-full max-w-sm flex-col items-center text-center'>
        <div className='relative flex h-32 w-32 items-center justify-center sm:h-36 sm:w-36'>
          <div
            aria-hidden='true'
            className='absolute -inset-8 rounded-full opacity-90'
            style={{
              background: 'radial-gradient(circle, rgba(37, 99, 235, 0.18), rgba(124, 58, 237, 0.12) 44%, transparent 72%)',
            }}
          />
          <motion.img
            src={getAssetUrl('assets/icons/AB logo.png')}
            alt=''
            draggable={false}
            className='relative h-28 w-28 object-contain sm:h-32 sm:w-32'
            initial={reduceMotion ? false : { opacity: 0, scale: 0.88 }}
            animate={{ opacity: 1, scale: 1 }}
            transition={reduceMotion ? { duration: 0 } : { duration: 0.72, ease: [0.22, 1, 0.36, 1] }}
            onError={() => console.error('Unable to load the portfolio logo for the splash screen.')}
          />
        </div>

        <motion.p
          aria-label={NAME}
          className='mt-8 flex justify-center whitespace-pre font-display text-base font-semibold tracking-[0.24em] sm:text-lg sm:tracking-[0.3em]'
          initial='hidden'
          animate='visible'
          variants={{
            hidden: {},
            visible: {
              transition: {
                delayChildren: reduceMotion ? 0 : 0.16,
                staggerChildren: reduceMotion ? 0 : 0.042,
              },
            },
          }}
        >
          {Array.from(NAME).map((character, index) => (
            <motion.span
              key={`${character}-${index}`}
              aria-hidden='true'
              variants={{
                hidden: { opacity: reduceMotion ? 1 : 0, y: reduceMotion ? 0 : 12 },
                visible: {
                  opacity: 1,
                  y: 0,
                  transition: { duration: reduceMotion ? 0 : 0.36, ease: [0.22, 1, 0.36, 1] },
                },
              }}
            >
              {character === ' ' ? '\u00a0' : character}
            </motion.span>
          ))}
        </motion.p>

        <motion.div
          className='mt-12 w-full max-w-[280px]'
          initial={reduceMotion ? false : { opacity: 0, y: 6 }}
          animate={{ opacity: 1, y: 0 }}
          transition={reduceMotion ? { duration: 0 } : { delay: 0.82, duration: 0.32, ease: 'easeOut' }}
          onAnimationComplete={onIntroComplete}
        >
          <div className='mb-3 flex items-center justify-between gap-4'>
            <p className='font-mono text-[9px] uppercase tracking-[0.2em] text-slate-400 sm:text-[10px]'>
              Crafting digital experiences
            </p>
            <AnimatePresence mode='wait' initial={false}>
              <motion.span
                key={progress}
                aria-hidden='true'
                className='w-10 text-right font-mono text-xs tabular-nums text-blue-200'
                initial={reduceMotion ? false : { opacity: 0, y: 4 }}
                animate={{ opacity: 1, y: 0 }}
                exit={reduceMotion ? { opacity: 0 } : { opacity: 0, y: -4 }}
                transition={{ duration: reduceMotion ? 0 : 0.18 }}
              >
                {progress}%
              </motion.span>
            </AnimatePresence>
          </div>
          <div
            className='h-px w-full overflow-hidden bg-white/10'
            role='progressbar'
            aria-label='Portfolio content readiness'
            aria-valuemin={0}
            aria-valuemax={100}
            aria-valuenow={progress}
            aria-valuetext={`${progress}% of portfolio content ready`}
          >
            <motion.div
              className='h-full origin-left bg-gradient-to-r from-blue-400 via-cyan-300 to-violet-400'
              initial={{ scaleX: 0 }}
              animate={{ scaleX: progress / 100 }}
              transition={reduceMotion ? { duration: 0 } : { duration: 0.42, ease: 'easeOut' }}
            />
          </div>
        </motion.div>
      </div>
    </motion.div>
  )
}
