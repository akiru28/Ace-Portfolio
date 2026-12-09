import { useEffect, useState } from 'react'
import { motion } from 'framer-motion'
import { ArrowUpRight, Code2, MapPin } from 'lucide-react'
import StatCard from '../ui/StatCard'
import api, { getAssetUrl } from '../../api'

export default function About({ onReady }) {
  const [data, setData] = useState(null)
  const [timeline, setTimeline] = useState([])
  const [certificateCount, setCertificateCount] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    let active = true

    Promise.allSettled([api.getPersonalInfo(), api.getExperience(), api.getCertificates()])
      .then(([personalResult, experienceResult, certificatesResult]) => {
        if (!active) return

        if (personalResult.status === 'fulfilled') {
          setData(personalResult.value.data?.data || null)
        } else {
          console.error('Failed to load personal information', personalResult.reason)
        }

        if (experienceResult.status === 'fulfilled') {
          setTimeline(experienceResult.value.data?.data || [])
        } else {
          console.error('Failed to load experience timeline', experienceResult.reason)
        }

        if (certificatesResult.status === 'fulfilled') {
          const certificates = certificatesResult.value.data?.data
          setCertificateCount(Array.isArray(certificates) ? certificates.length : 0)
        } else {
          console.error('Failed to load certificate count', certificatesResult.reason)
        }
      })
      .finally(() => {
        if (!active) return
        setLoading(false)
        onReady?.('about')
      })

    return () => {
      active = false
    }
  }, [onReady])

  if (loading) {
    return (
      <section id='about' className='section-shell py-24'>
        <div className='mx-auto flex min-h-48 max-w-6xl items-center justify-center text-sm text-slate-600'>Loading about section...</div>
      </section>
    )
  }

  if (!data) {
    return (
      <section id='about' className='section-shell py-24'>
        <div className='mx-auto max-w-6xl px-5 sm:px-8'>
          <p className='section-kicker'>01 / About</p>
          <p role='alert' className='text-sm text-rose-700'>About information is temporarily unavailable.</p>
        </div>
      </section>
    )
  }

  const education = timeline.filter((item) => item.type === 'education')
  const experience = timeline.filter((item) => item.type !== 'education')
  const projectCount = data.stats?.find((stat) => stat.label?.toLowerCase().includes('project'))?.value || '—'
  const experienceCount = experience.length ? `${experience.length}` : '—'
  const siteContent = data.site_content || {}
  const aboutHeading = siteContent.about_heading || 'Curious by nature.'
  const aboutHeadingAccent = siteContent.about_heading_accent || 'Builder by choice.'
  const aboutDescription = siteContent.about_description || 'A little about the person, process, and learning journey behind the work.'
  const spotifyId = siteContent.spotify_playlist_url?.match(/^https:\/\/open\.spotify\.com\/playlist\/([A-Za-z0-9]+)(?:\?.*)?$/)?.[1]
  const spotifyEmbedUrl = spotifyId ? `https://open.spotify.com/embed/playlist/${spotifyId}?utm_source=generator` : ''

  return (
    <section id='about' className='section-shell relative overflow-hidden py-24 sm:py-32'>
      <div className='pointer-events-none absolute -left-40 top-20 h-96 w-96 rounded-full bg-violet-300/25 blur-[120px]' />
      <div className='relative mx-auto max-w-6xl px-5 sm:px-8'>
        <div className='mb-14 grid gap-5 md:grid-cols-[1fr_auto] md:items-end'>
          <div>
            <p className='section-kicker'>01 / About</p>
            <h2 className='section-title'>{aboutHeading}<br /><span className='text-slate-500'>{aboutHeadingAccent}</span></h2>
          </div>
          <p className='max-w-sm text-sm leading-7 text-slate-600'>{aboutDescription}</p>
        </div>

        <div className='grid gap-14 lg:grid-cols-[.9fr_1.1fr] lg:gap-20'>
          <div className='space-y-8'>
            <div className='grid grid-cols-3 gap-3'>
              <StatCard value={projectCount} label='Projects' />
              <StatCard value={certificateCount === null ? '—' : String(certificateCount)} label='Certificates' />
              <StatCard value={experienceCount} label='Experience' />
            </div>

            <motion.div
              whileHover={{ rotateY: -4, rotateX: 2, y: -3 }}
              transition={{ type: 'spring', stiffness: 160, damping: 20 }}
              className='relative mx-auto w-full max-w-[390px] [perspective:1200px]'
            >
              <div className='rounded-[30px] border border-sky-200/80 bg-gradient-to-br from-white via-sky-50 to-violet-50 p-2 shadow-[0_35px_90px_rgba(73,91,139,.2)] dark:from-slate-900 dark:via-indigo-950/60 dark:to-slate-900'>
                <div className='relative aspect-[4/5] overflow-hidden rounded-[23px] bg-slate-900'>
                  {data.profile_image ? (
                    <img src={getAssetUrl(data.profile_image)} alt={data.full_name} className='h-full w-full object-cover object-center' loading='lazy' />
                  ) : (
                    <div className='grid h-full place-items-center bg-gradient-to-br from-sky-100 to-violet-100 font-display text-6xl text-violet-700 dark:from-slate-800 dark:to-indigo-900 dark:text-violet-200'>
                      {data.full_name?.charAt(0) || 'A'}
                    </div>
                  )}
                  <div className='absolute inset-0 bg-gradient-to-t from-[#06090f] via-[#06090f]/5 to-black/10' />
                  <div className='absolute left-5 top-5 flex items-center gap-2 rounded-full border border-white/20 bg-black/20 px-3 py-1.5 font-mono text-[9px] uppercase tracking-[.16em] text-slate-200 backdrop-blur-md'>
                    <span className='h-1.5 w-1.5 rounded-full bg-cyan-200' /> {siteContent.about_badge || 'Digital craftsman'}
                  </div>
                  <div className='absolute inset-x-5 bottom-5'>
                    <p className='font-mono text-[9px] uppercase tracking-[.2em] text-cyan-100/80'>{siteContent.about_tagline || 'Design · Code · Iterate'}</p>
                    <h3 className='mt-2 font-display text-3xl font-semibold tracking-[-.05em] text-white'>{data.full_name}</h3>
                    <div className='mt-4 flex items-center justify-between border-t border-white/20 pt-3'>
                      <span className='text-xs text-slate-300'>{siteContent.about_role || 'Full-stack developer'}</span>
                      <span className='icon-badge icon-badge--glass flex h-8 w-8 items-center justify-center rounded-lg border border-white/20 bg-white/10 text-cyan-100'><Code2 className='h-4 w-4' /></span>
                    </div>
                  </div>
                </div>
              </div>
            </motion.div>

            <div className='flex items-start gap-2 text-xs text-slate-600'>
              <span className='icon-badge flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-violet-200 bg-violet-50 text-violet-700'><MapPin className='h-4 w-4' /></span>
              <span>{data.location}</span>
            </div>

            {spotifyEmbedUrl && <div className='rounded-2xl border border-sky-200/80 bg-white/80 p-5 shadow-[0_18px_45px_-35px_rgba(53,78,130,.35)]'>
              <div className='mb-4 flex items-center justify-between'>
                <div>
                  <p className='font-medium text-slate-900'>Spotify picks</p>
                  <p className='mt-1 text-xs text-slate-500'>My playlist</p>
                </div>
                <span className='icon-badge flex h-8 w-8 items-center justify-center rounded-lg border border-violet-200 bg-violet-50 text-violet-700'><ArrowUpRight className='h-4 w-4' /></span>
              </div>
              <iframe
                title='Spotify music player'
                src={spotifyEmbedUrl}
                width='100%'
                height='152'
                allow='autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture'
                loading='lazy'
                className='rounded-xl'
              />
            </div>}
          </div>

          <div className='space-y-10'>
            <div className='space-y-4 text-sm leading-7 text-slate-600'>
              {data.about_me && <p>{data.about_me}</p>}
              {data.about_journey && <p>{data.about_journey}</p>}
              {data.about_goal && <p className='text-slate-800'>{data.about_goal}</p>}
            </div>

            <div className='grid gap-8 sm:grid-cols-2'>
              <TimelineColumn title='Education' items={education} emptyMessage='Education details will appear here.' />
              <TimelineColumn title='Experience & milestones' items={experience} emptyMessage='More milestones coming soon.' />
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}

function TimelineColumn({ title, items, emptyMessage }) {
  return (
    <div>
      <h3 className='mb-5 font-display text-sm font-semibold text-slate-900'>{title}</h3>
      {items.length > 0 ? (
        <div className='space-y-5 border-l border-slate-200 pl-5'>
          {items.map((item, index) => (
            <motion.article
              key={item.id || `${item.year}-${item.title}-${index}`}
              initial={{ opacity: 0, x: 8 }}
              whileInView={{ opacity: 1, x: 0 }}
              viewport={{ once: true, margin: '-40px' }}
              transition={{ delay: index * 0.06 }}
              className='relative'
            >
              <span className='absolute -left-[25px] top-1.5 h-2 w-2 rounded-full bg-sky-500 shadow-[0_0_12px_rgba(14,165,233,.35)]' />
              <p className='font-mono text-[10px] uppercase tracking-wider text-violet-700'>{item.year}</p>
              <h4 className='mt-1 text-sm font-medium text-slate-800'>{item.title}</h4>
              {item.organization && <p className='mt-1 text-xs text-violet-700'>{item.organization}</p>}
              <p className='mt-2 text-xs leading-6 text-slate-600'>{item.description}</p>
            </motion.article>
          ))}
        </div>
      ) : (
        <p className='border-l border-slate-200 py-1 pl-5 text-xs leading-6 text-slate-600'>{emptyMessage}</p>
      )}
    </div>
  )
}
