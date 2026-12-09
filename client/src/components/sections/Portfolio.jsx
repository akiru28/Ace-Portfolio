import { useEffect, useState } from 'react'
import { AnimatePresence, motion } from 'framer-motion'
import { Archive, Award, ArrowUpRight, Code2, Cpu, Download, ExternalLink, FileText, Github, Layers3, Search } from 'lucide-react'
import SpotlightCard from '../SpotlightCard'
import Modal from '../ui/Modal'
import api, { getAssetUrl } from '../../api'

const TABS = [
  { key: 'projects', label: 'Projects', icon: Code2 },
  { key: 'activities', label: 'Activities', icon: Archive },
  { key: 'certificates', label: 'Certificates', icon: Award },
  { key: 'achievements', label: 'Achievements', icon: Layers3 },
  { key: 'tech-stack', label: 'Tech stack', icon: Cpu },
]

export default function Portfolio({ onReady }) {
  const [projects, setProjects] = useState([])
  const [activities, setActivities] = useState([])
  const [skills, setSkills] = useState([])
  const [certificates, setCertificates] = useState([])
  const [achievements, setAchievements] = useState([])
  const [activeTab, setActiveTab] = useState('projects')
  const [selectedProject, setSelectedProject] = useState(null)
  const [selectedCertificate, setSelectedCertificate] = useState(null)
  const [loadingProjects, setLoadingProjects] = useState(true)
  const [loadingActivities, setLoadingActivities] = useState(true)
  const [projectError, setProjectError] = useState('')
  const [activitiesError, setActivitiesError] = useState('')

  useEffect(() => {
    let active = true

    Promise.allSettled([api.getProjects(), api.getActivities(), api.getSkills(), api.getCertificates(), api.getAchievements()])
      .then(([projectsResult, activitiesResult, skillsResult, certificatesResult, achievementsResult]) => {
        if (!active) return

        if (projectsResult.status === 'fulfilled') {
          setProjects(Array.isArray(projectsResult.value.data?.data) ? projectsResult.value.data.data : [])
        } else {
          console.error('Failed to load projects', projectsResult.reason)
          setProjectError('Projects could not be loaded. Please try again later.')
        }

        if (activitiesResult.status === 'fulfilled') {
          setActivities(Array.isArray(activitiesResult.value.data?.data) ? activitiesResult.value.data.data : [])
        } else {
          console.error('Failed to load activities', activitiesResult.reason)
          setActivitiesError('Activities could not be loaded. Please try again later.')
        }

        if (skillsResult.status === 'fulfilled') {
          setSkills(Array.isArray(skillsResult.value.data?.data) ? skillsResult.value.data.data : [])
        } else {
          console.error('Failed to load skills', skillsResult.reason)
        }

        if (certificatesResult.status === 'fulfilled') {
          setCertificates(Array.isArray(certificatesResult.value.data?.data) ? certificatesResult.value.data.data : [])
        } else {
          console.error('Failed to load certificates', certificatesResult.reason)
        }

        if (achievementsResult.status === 'fulfilled') {
          setAchievements(Array.isArray(achievementsResult.value.data?.data) ? achievementsResult.value.data.data : [])
        } else {
          console.error('Failed to load achievements', achievementsResult.reason)
        }
      })
      .finally(() => {
        if (!active) return
        setLoadingProjects(false)
        setLoadingActivities(false)
        onReady?.('portfolio')
      })

    return () => {
      active = false
    }
  }, [onReady])

  return (
    <section id='portfolio' className='section-shell relative py-24 sm:py-32'>
      <div className='mx-auto max-w-6xl px-5 sm:px-8'>
        <div className='mb-10 flex flex-col gap-5 md:flex-row md:items-end md:justify-between'>
          <div>
            <p className='section-kicker'>02 / Selected work</p>
            <h2 className='section-title'>Made with intent<span className='text-violet-600'>.</span></h2>
          </div>
          <p className='max-w-sm text-sm leading-7 text-slate-600'>A growing collection of projects, tools, and things learned along the way.</p>
        </div>

        <div role='tablist' aria-label='Portfolio categories' className='mb-8 flex gap-2 overflow-x-auto border-b border-slate-200 pb-3'>
          {TABS.map(({ key, label, icon: Icon }) => (
            <button
              key={key}
              id={`tab-${key}`}
              type='button'
              role='tab'
              aria-selected={activeTab === key}
              aria-controls={`panel-${key}`}
              onClick={() => setActiveTab(key)}
              className={`flex shrink-0 items-center gap-2 rounded-full px-4 py-2.5 text-xs transition-colors ${activeTab === key ? 'bg-violet-600 text-white shadow-sm' : 'text-slate-600 hover:bg-violet-50 hover:text-violet-700'}`}
            >
              <span className='portfolio-tab-icon'><Icon className='h-3.5 w-3.5' /></span>
              {label}
            </button>
          ))}
        </div>

        <div id={`panel-${activeTab}`} role='tabpanel' aria-labelledby={`tab-${activeTab}`} className='min-h-[320px]'>
          <AnimatePresence mode='wait'>
            <motion.div
              key={activeTab}
              initial={{ opacity: 0, y: 8 }}
              animate={{ opacity: 1, y: 0 }}
              exit={{ opacity: 0, y: -6 }}
              transition={{ duration: 0.2 }}
            >
              {activeTab === 'projects' && (
                loadingProjects ? (
                  <p className='py-20 text-center text-sm text-slate-500'>Loading projects...</p>
                ) : projectError ? (
                  <p role='alert' className='py-20 text-center text-sm text-rose-700'>{projectError}</p>
                ) : projects.length ? (
                  <div className='grid gap-5 md:grid-cols-2 lg:grid-cols-3'>
                    {projects.map((project, index) => (
                      <SpotlightCard
                        key={project.id}
                        role='article'
                        theme='light'
                        className='group !rounded-2xl !p-0 border border-sky-200/80 bg-white/85 transition duration-300 hover:-translate-y-1 hover:border-violet-300 hover:bg-white'
                        spotlightColor='rgba(167, 139, 250, 0.8)'
                        intensity={0.2}
                        spotlightSize={260}
                        borderGlow={0.35}
                        proximity={60}
                      >
                        <button type='button' onClick={() => setSelectedProject(project)} className='block w-full text-left' aria-label={`View details for ${project.title}`}>
                          <div className='relative aspect-[1.65] overflow-hidden bg-sky-100'>
                            {project.image ? (
                              <img src={getAssetUrl(project.image)} alt='' className='h-full w-full object-cover transition duration-700 group-hover:scale-105' loading='lazy' />
                            ) : (
                              <div className='flex h-full items-center justify-center bg-gradient-to-br from-sky-100 via-blue-50 to-violet-100 dark:from-slate-800 dark:via-indigo-950 dark:to-violet-950'>
                                <Code2 className='h-10 w-10 text-violet-400' />
                              </div>
                            )}
                            <span className='absolute inset-0 bg-gradient-to-t from-[#080b12]/70 to-transparent' />
                            <span className='absolute bottom-3 left-4 rounded-full border border-white/15 bg-black/30 px-2.5 py-1 font-mono text-[9px] uppercase tracking-wider text-slate-200 backdrop-blur-md'>{project.category || 'Project'}</span>
                            <span className='absolute bottom-3 right-4 flex h-8 w-8 items-center justify-center rounded-full border border-white/20 bg-black/30 text-white backdrop-blur-md transition group-hover:bg-violet-500 group-hover:text-white'><Search className='h-3.5 w-3.5' /></span>
                          </div>
                          <div className='p-5'>
                            <div className='mb-2 flex items-center justify-between gap-3'>
                              <h3 className='font-display text-base font-semibold text-slate-900'>{project.title}</h3>
                              <span className='font-mono text-[10px] text-slate-500'>0{index + 1}</span>
                            </div>
                            <p className='line-clamp-2 min-h-10 text-xs leading-5 text-slate-600'>{project.description}</p>
                            <div className='mt-4 flex flex-wrap gap-1.5'>
                              {(Array.isArray(project.tags) ? project.tags : []).slice(0, 4).map((tag) => (
                                <span key={tag} className='rounded-full border border-sky-200 bg-sky-50 px-2.5 py-1 font-mono text-[9px] text-slate-600'>{tag}</span>
                              ))}
                            </div>
                          </div>
                        </button>
                      </SpotlightCard>
                    ))}
                  </div>
                ) : (
                  <EmptyState icon={Code2} title='The next build is taking shape.' description='Projects added through the portfolio API will show up here.' />
                )
              )}
              {activeTab === 'activities' && (
                loadingActivities ? (
                  <p className='py-20 text-center text-sm text-slate-500'>Loading activities...</p>
                ) : activitiesError ? (
                  <p role='alert' className='py-20 text-center text-sm text-rose-700'>{activitiesError}</p>
                ) : activities.length ? (
                  <div className='grid gap-5 sm:grid-cols-2 lg:grid-cols-3'>
                    {activities.map((activity, index) => (
                      <article key={activity.id} className='flex min-h-56 flex-col rounded-2xl border border-sky-200/80 bg-white/85 p-5 shadow-[0_18px_45px_-35px_rgba(53,78,130,.35)] transition duration-300 hover:-translate-y-1 hover:border-violet-300 hover:bg-white'>
                        <div className='mb-5 flex items-start justify-between gap-3'>
                          <span className='icon-badge flex h-10 w-10 items-center justify-center rounded-xl border border-violet-200 bg-violet-50 text-violet-700'>
                            <Archive className='h-4 w-4' />
                          </span>
                          <span className='font-mono text-[10px] uppercase tracking-wider text-slate-500'>ZIP · {String(index + 1).padStart(2, '0')}</span>
                        </div>
                        <h3 className='font-display text-sm font-semibold leading-6 text-slate-900'>{activity.title}</h3>
                        <p className='mt-2 text-xs text-slate-500'>{activity.description || 'Activity files and supporting materials'}</p>
                        <a
                          href={getAssetUrl(activity.file)}
                          download
                          className='mt-auto inline-flex w-fit items-center gap-2 pt-5 text-xs font-medium text-violet-700 transition hover:text-violet-900'
                        >
                          Download files <Download className='h-3.5 w-3.5' />
                        </a>
                      </article>
                    ))}
                  </div>
                ) : (
                  <EmptyState icon={Archive} title='Activities' description='Activities added through the admin panel will appear here.' />
                )
              )}
              {activeTab === 'certificates' && (
                certificates.length ? (
                  <div className='grid gap-5 sm:grid-cols-2 lg:grid-cols-4'>
                    {certificates.map((certificate, index) => (
                      <SpotlightCard
                        key={certificate.file}
                        role='article'
                        theme='light'
                        className='group !rounded-2xl !p-0 border border-sky-200/80 bg-white/85 transition duration-300 hover:-translate-y-1 hover:border-violet-300 hover:bg-white'
                        spotlightColor='rgba(167, 139, 250, 0.8)'
                        intensity={0.2}
                        spotlightSize={220}
                        borderGlow={0.35}
                        proximity={60}
                      >
                        <button
                          type='button'
                          onClick={() => setSelectedCertificate(certificate)}
                          className='block w-full text-left'
                          aria-label={`Preview ${certificate.title}`}
                        >
                          <div className='relative aspect-[1.35] overflow-hidden bg-gradient-to-br from-sky-100 via-blue-50 to-violet-100'>
                            <span className='absolute inset-0 flex items-center justify-center text-violet-600'>
                              <FileText className='h-7 w-7' />
                            </span>
                            <iframe
                              src={`${getAssetUrl(certificate.file)}#page=1&toolbar=0&navpanes=0`}
                              title={`${certificate.title} preview`}
                              aria-hidden='true'
                              tabIndex={-1}
                              className='pointer-events-none absolute inset-0 h-full w-full border-0'
                            />
                            <span className='absolute left-4 top-4 font-mono text-[10px] text-slate-500'>0{index + 1}</span>
                            <span className='absolute bottom-4 right-4 flex h-8 w-8 items-center justify-center rounded-full border border-violet-200 bg-white/90 text-violet-700'>
                              <Search className='h-3.5 w-3.5' />
                            </span>
                          </div>
                          <div className='p-5'>
                            <p className='mb-2 font-mono text-[9px] uppercase tracking-wider text-violet-700'>{certificate.issuer}</p>
                            <h3 className='min-h-12 font-display text-sm font-semibold leading-6 text-slate-900'>{certificate.title}</h3>
                          </div>
                        </button>
                      </SpotlightCard>
                    ))}
                  </div>
                ) : (
                  <EmptyState icon={Award} title='Certificates' description='Certificates added in the admin panel will appear here.' />
                )
              )}
              {activeTab === 'achievements' && (
                achievements.length ? (
                  <div className='grid gap-5 md:grid-cols-2 lg:grid-cols-3'>
                    {achievements.map((achievement) => (
                      <article key={achievement.id} className='rounded-2xl border border-sky-200/80 bg-white/85 p-5 shadow-[0_18px_45px_-35px_rgba(53,78,130,.35)]'>
                        <div className='mb-4 flex items-start justify-between gap-3'>
                          <span className='icon-badge flex h-10 w-10 items-center justify-center rounded-xl border border-violet-200 bg-violet-50 text-violet-700'><Layers3 className='h-4 w-4' /></span>
                          {achievement.date && <span className='font-mono text-[10px] text-slate-500'>{achievement.date}</span>}
                        </div>
                        {achievement.category && <p className='mb-2 font-mono text-[9px] uppercase tracking-wider text-violet-700'>{achievement.category}</p>}
                        <h3 className='font-display text-sm font-semibold text-slate-900'>{achievement.title}</h3>
                        {achievement.issuer && <p className='mt-1 text-xs text-slate-600'>{achievement.issuer}</p>}
                        {achievement.description && <p className='mt-3 text-xs leading-6 text-slate-600'>{achievement.description}</p>}
                        {achievement.link && (
                          <a href={achievement.link} target='_blank' rel='noopener noreferrer' className='mt-4 inline-flex items-center gap-1.5 text-xs text-violet-700 transition hover:text-violet-900'>
                            View details <ExternalLink className='h-3.5 w-3.5' />
                          </a>
                        )}
                      </article>
                    ))}
                  </div>
                ) : (
                  <EmptyState icon={Layers3} title='Achievements' description='Achievements added through the admin panel will appear here.' />
                )
              )}
              {activeTab === 'tech-stack' && (
                skills.length ? (
                  <div className='grid gap-4 sm:grid-cols-2'>
                    {skills.map((group) => (
                      <article key={group.category} className='rounded-2xl border border-sky-200/80 bg-white/85 p-5 shadow-[0_18px_45px_-35px_rgba(53,78,130,.35)]'>
                        <div className='mb-4 flex items-center justify-between'>
                          <h3 className='font-display text-sm font-semibold text-slate-900'>{group.category}</h3>
                          <span className='font-mono text-[10px] text-slate-500'>{String(group.count).padStart(2, '0')}</span>
                        </div>
                        <div className='flex flex-wrap gap-2'>
                          {(Array.isArray(group.skills) ? group.skills : []).map((skill) => (
                            <span key={skill.name} className='rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-xs text-slate-700'>{skill.name}</span>
                          ))}
                        </div>
                      </article>
                    ))}
                  </div>
                ) : (
                  <EmptyState icon={Cpu} title='Tech stack' description='Skills added in the admin panel will be listed here.' />
                )
              )}
            </motion.div>
          </AnimatePresence>
        </div>
      </div>

      <Modal isOpen={Boolean(selectedProject)} onClose={() => setSelectedProject(null)} title={selectedProject?.title || 'Project details'}>
        {selectedProject && (
          <div className='space-y-5'>
            {selectedProject.image && <img src={getAssetUrl(selectedProject.image)} alt={selectedProject.title} className='max-h-64 w-full rounded-xl object-cover' />}
            <div className='flex flex-wrap items-center justify-between gap-3'>
              <span className='rounded-full border border-violet-200 bg-violet-50 px-3 py-1 font-mono text-[10px] uppercase tracking-wider text-violet-700'>{selectedProject.category || 'Project'}</span>
              <div className='flex gap-4'>
                {selectedProject.github && <ProjectLink href={selectedProject.github} icon={Github} label='Source' />}
                {selectedProject.demo && <ProjectLink href={selectedProject.demo} icon={ExternalLink} label='Live demo' />}
              </div>
            </div>
            <p className='text-sm leading-7 text-slate-700'>{selectedProject.description}</p>
            <div className='flex flex-wrap gap-2'>
              {(Array.isArray(selectedProject.tags) ? selectedProject.tags : []).map((tag) => (
                <span key={tag} className='rounded-full border border-sky-200 bg-sky-50 px-3 py-1.5 font-mono text-[10px] text-slate-600'>{tag}</span>
              ))}
            </div>
          </div>
        )}
      </Modal>

      <Modal isOpen={Boolean(selectedCertificate)} onClose={() => setSelectedCertificate(null)} title={selectedCertificate?.title || 'Certificate'}>
        {selectedCertificate && (
          <div className='space-y-4'>
            <iframe
              src={`${getAssetUrl(selectedCertificate.file)}#view=FitH`}
              title={selectedCertificate.title}
              className='h-[55vh] w-full rounded-xl border border-sky-200 bg-sky-50'
            />
            <div className='flex flex-wrap justify-end gap-3'>
              <a
                href={getAssetUrl(selectedCertificate.file)}
                target='_blank'
                rel='noopener noreferrer'
                className='inline-flex items-center gap-2 rounded-full border border-sky-200 px-4 py-2 text-xs text-slate-700 transition hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700'
              >
                Open PDF <ExternalLink className='h-3.5 w-3.5' />
              </a>
              <a
                href={getAssetUrl(selectedCertificate.file)}
                download
                className='inline-flex items-center gap-2 rounded-full bg-violet-600 px-4 py-2 text-xs text-white transition hover:bg-violet-700'
              >
                Download <Download className='h-3.5 w-3.5' />
              </a>
            </div>
          </div>
        )}
      </Modal>
    </section>
  )
}

function EmptyState({ icon: Icon, title, description }) {
  return (
    <div className='flex min-h-[300px] flex-col items-center justify-center rounded-2xl border border-dashed border-sky-200 bg-white/65 px-6 text-center'>
      <span className='icon-badge mb-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-violet-200 bg-violet-50 text-violet-700'><Icon className='h-5 w-5' /></span>
      <h3 className='font-display text-base font-medium text-slate-800'>{title}</h3>
      <p className='mt-2 max-w-sm text-xs leading-6 text-slate-500'>{description}</p>
    </div>
  )
}

function ProjectLink({ href, icon: Icon, label }) {
  return (
    <a href={href} target='_blank' rel='noopener noreferrer' className='inline-flex items-center gap-1.5 text-xs text-slate-600 transition hover:text-violet-700'>
      {label} <Icon className='h-3.5 w-3.5' /><ArrowUpRight className='h-3 w-3' />
    </a>
  )
}
