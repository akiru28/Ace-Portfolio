import { useState, useEffect } from 'react'
import { motion } from 'framer-motion'
import { ArrowDown, ArrowRight, ArrowUpRight, Globe, Github, Linkedin, Instagram, Facebook } from 'lucide-react'
import RotatingText from '../RotatingText'
import ThreeDCard from '../ui/ThreeDCard'
import api, { getAssetUrl } from '../../api'

const SOCIAL_ICONS = {
  Facebook: Facebook,
  Github: Github,
  LinkedIn: Linkedin,
  Instagram: Instagram,
}

const ROLES = ['Matulog', 'Magkape', 'Mag Milktea', 'Wala Lang']
const INSTITUTION = 'Camarines Sur Polytechnic Colleges'

export default function Hero({ theme }) {
  const [data, setData] = useState(null)
  const [skills, setSkills] = useState([])
  const [loading, setLoading] = useState(true)
  const [loadError, setLoadError] = useState('')

  useEffect(() => {
    let active = true

    api.getPersonalInfo()
      .then((res) => {
        if (!active) return
        setData(res.data?.data)
        setLoading(false)
      })
      .catch((error) => {
        console.error('Failed to load hero information', error)
        if (!active) return
        setLoadError('Profile information is temporarily unavailable.')
        setLoading(false)
      })

    api.getSkills()
      .then((res) => {
        if (!active) return
        const groups = Array.isArray(res.data?.data) ? res.data.data : []
        const names = groups.flatMap((group) => (
          Array.isArray(group.skills) ? group.skills.map((skill) => skill.name) : []
        ))
        setSkills(names.filter(Boolean).slice(0, 8))
      })
      .catch((error) => {
        console.error('Failed to load skills for the profile badge', error)
      })

    return () => {
      active = false
    }
  }, [])

  if (loading) {
    return (
      <section id='home' className='relative min-h-screen flex items-center justify-center bg-sky-50 dark:bg-slate-950'>
        <div className='flex items-center gap-2 animate-pulse'>
          <div className='w-3 h-3 rounded-full bg-purple-500' />
          <div className='w-3 h-3 rounded-full bg-cyan-500' />
          <div className='w-3 h-3 rounded-full bg-pink-500' />
        </div>
        <p className='text-muted font-mono text-sm'>Loading portfolio...</p>
      </section>
    )
  }

  if (!data) {
    return (
      <section id='home' className='flex min-h-screen items-center bg-gradient-to-br from-sky-50 via-white to-violet-50 px-5 pt-24 dark:from-slate-950 dark:via-slate-950 dark:to-indigo-950'>
        <div className='mx-auto w-full max-w-6xl'>
          <p className='section-kicker'>Developer portfolio</p>
          <h1 className='font-display text-[clamp(48px,8vw,88px)] font-semibold tracking-[-.06em] text-slate-900'>Welcome to<br /><span className='text-violet-700'>my portfolio.</span></h1>
          <p role='alert' className='mt-6 text-sm text-rose-700'>{loadError || 'Profile information is unavailable.'}</p>
          <a href='#portfolio' className='mt-8 inline-flex rounded-full border border-sky-200 bg-white/70 px-5 py-3 text-xs text-slate-800 transition hover:border-violet-300'>Explore projects</a>
        </div>
      </section>
    )
  }

  const apiRole = String(data.role || '').trim()
  const role = apiRole && apiRole.toLowerCase() !== INSTITUTION.toLowerCase()
    ? apiRole
    : 'Full-Stack Developer'

  return (
    <section id='home' className='relative min-h-screen overflow-hidden bg-gradient-to-br from-sky-50 via-white to-violet-50 pb-20 pt-28 dark:from-slate-950 dark:via-slate-950 dark:to-indigo-950'>
      <div className='pointer-events-none absolute inset-0 opacity-40 [background-image:linear-gradient(rgba(71,85,105,.08)_1px,transparent_1px),linear-gradient(90deg,rgba(71,85,105,.08)_1px,transparent_1px)] [background-size:72px_72px] [mask-image:linear-gradient(to_bottom,black,transparent_88%)]'>
        <div className='absolute -right-24 top-20 h-96 w-96 rounded-full bg-violet-300/30 blur-[120px] dark:bg-violet-500/20' />
        <div className='absolute -bottom-28 left-10 h-80 w-80 rounded-full bg-sky-300/30 blur-[110px] dark:bg-sky-400/15' />
      </div>

      <div className='pointer-events-none relative z-10 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8'>
        <div className='grid lg:grid-cols-2 gap-12 items-center'>
          <div className='pointer-events-auto'>
            <p className='mb-7 inline-flex items-center gap-2 rounded-full border border-emerald-600/20 bg-emerald-500/10 px-3 py-1.5 font-mono text-[10px] uppercase tracking-[.18em] text-emerald-800 dark:border-emerald-300/20 dark:bg-emerald-300/10 dark:text-emerald-200'>
              <span className='h-1.5 w-1.5 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,.45)] dark:bg-emerald-300' />
              Available for opportunities
            </p>

            <motion.h1
              initial={{ opacity: 0, y: 10 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.6 }}
              className='mb-6 font-display text-[clamp(48px,7.2vw,88px)] font-semibold leading-[.98] tracking-[-.065em] text-slate-950'
            >
              Welcome to<br />
              <span className='bg-gradient-to-r from-sky-600 via-sky-500 to-violet-700 bg-clip-text text-transparent dark:from-sky-300 dark:via-cyan-200 dark:to-violet-300'>my portfolio.</span>
            </motion.h1>

            <p className='mb-5 flex min-h-6 items-center gap-2 font-mono text-sm text-slate-700'>
              <span className='text-sky-700'>&gt;_</span>
              <RotatingText
                texts={ROLES}
                splitBy=' '
                effect='flip'
                staggerDuration={0.035}
                rotationInterval={2800}
                pauseOnHover
                mainClassName='min-h-6 items-center font-mono text-sm text-slate-700 dark:text-slate-200'
              />
            </p>

            <p className='mb-8 max-w-lg text-sm leading-7 text-slate-600 sm:text-base sm:leading-8 text-balance'>{data.tagline}</p>

            <div className='flex flex-wrap gap-4 mb-8'>
              <a href='#portfolio' className='group inline-flex items-center gap-2 rounded-full bg-violet-600 px-5 py-3 text-xs font-semibold text-white transition hover:bg-violet-700'>
                Explore projects <ArrowUpRight className='h-4 w-4 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5' />
              </a>
              <a href='#contact' className='inline-flex items-center gap-2 rounded-full border border-sky-200 bg-white/60 px-5 py-3 text-xs font-medium text-slate-700 transition hover:border-violet-300 hover:bg-violet-50 dark:border-white/15 dark:bg-slate-900/60 dark:text-slate-200 dark:hover:border-violet-300/40 dark:hover:bg-violet-500/10'>
                Get in touch <ArrowRight className='h-4 w-4' />
              </a>
              {data.resume && (
                <a href={getAssetUrl(data.resume)} target='_blank' rel='noopener noreferrer' className='inline-flex items-center gap-2 rounded-full border border-sky-200 bg-white/60 px-5 py-3 text-xs font-medium text-slate-700 transition hover:border-violet-300 hover:bg-violet-50 dark:border-white/15 dark:bg-slate-900/60 dark:text-slate-200 dark:hover:border-violet-300/40 dark:hover:bg-violet-500/10'>
                  View resume <ArrowUpRight className='h-4 w-4' />
                </a>
              )}
            </div>

            <div className='flex flex-wrap gap-3'>
              {data.socials_map && Object.entries(data.socials_map).map(([label, url]) => {
                const Icon = SOCIAL_ICONS[label] || Globe
                return url && (
                  <a key={label} href={url} target='_blank' rel='noopener noreferrer' aria-label={label} className='flex h-10 w-10 items-center justify-center rounded-full border border-sky-200 bg-white/60 text-slate-600 transition hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700 dark:border-white/15 dark:bg-slate-900/60 dark:text-slate-300 dark:hover:border-violet-300/40 dark:hover:text-violet-200'>
                    <Icon className='h-4 w-4' />
                  </a>
                )
              })}
            </div>
          </div>

          <div aria-hidden='true' className='pointer-events-none hidden min-h-[calc(100vh-12rem)] lg:block' />
        </div>
      </div>

      <ThreeDCard
        theme={theme}
        image={data.about_image || data.profile_image}
        name={data.full_name}
        role={role}
        course={data.course}
        institution={INSTITUTION}
        department='College of Computer Studies'
        skills={skills}
        resumeUrl={data.resume ? getAssetUrl(data.resume) : ''}
        contactEmail={data.email}
        fullHeight
      />

      <a href='#about' className='pointer-events-auto absolute bottom-4 left-1/2 z-20 flex -translate-x-1/2 items-center gap-2 text-[10px] font-mono uppercase tracking-[.2em] text-slate-600 transition-colors hover:text-violet-700'>
        Scroll to explore <ArrowDown className='h-3 w-3 animate-bounce' />
      </a>
    </section>
  )
}