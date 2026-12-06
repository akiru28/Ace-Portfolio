import { lazy, Suspense, useEffect, useMemo, useRef, useState } from 'react'
import { useReducedMotion } from 'framer-motion'
import QRCode from 'qrcode'
import { getAssetUrl } from '../../api'

const Lanyard = lazy(() => import('../Lanyard'))

const escapeXml = (value) => String(value ?? '').replace(/[<>&'"]/g, (character) => ({
  '<': '&lt;',
  '>': '&gt;',
  '&': '&amp;',
  "'": '&apos;',
  '"': '&quot;',
})[character])

const toImageDataUri = (svg) => {
  const bytes = new TextEncoder().encode(svg)
  let binary = ''
  for (let index = 0; index < bytes.length; index += 0x8000) {
    binary += String.fromCharCode(...bytes.subarray(index, index + 0x8000))
  }
  return `data:image/svg+xml;base64,${btoa(binary)}`
}

const compactText = (value, maxLength) => {
  const text = String(value ?? '').trim()
  return text.length > maxLength ? `${text.slice(0, maxLength - 3)}...` : text
}

const CARD_PALETTES = {
  light: {
    backgroundStart: '#f8fbff',
    backgroundEnd: '#edf2ff',
    grid: '#60a5fa',
    gridOpacity: '.1',
    circuit: '#8b5cf6',
    circuitOpacity: '.08',
    accentStart: '#0ea5e9',
    accentMiddle: '#38bdf8',
    accentEnd: '#8b5cf6',
    accentOpacity: '.62',
    photoFallback: '#e8f4ff',
    fallbackText: '#6d28d9',
    qrBorder: '#c4b5fd',
    qrText: '#64748b',
    header: '#1e293b',
    label: '#0369a1',
    panel: '#ffffff',
    photoPanel: '#eaf3ff',
    divider: '#94a3b8',
    dividerOpacity: '.35',
    name: '#172554',
    role: '#6d28d9',
    body: '#475569',
    muted: '#64748b',
    skillPanel: '#ffffff',
    skillBorder: '#bae6fd',
    skillText: '#334155',
    strapStart: '#dbeafe',
    strapMiddle: '#ede9fe',
    strapEnd: '#dbeafe',
    strapText: '#334155',
    strapLine: '#ffffff',
    strapLineOpacity: '.65',
    edgeStart: '#0ea5e9',
    edgeEnd: '#8b5cf6',
  },
  dark: {
    backgroundStart: '#0a1020',
    backgroundEnd: '#121329',
    grid: '#38bdf8',
    gridOpacity: '.12',
    circuit: '#a78bfa',
    circuitOpacity: '.1',
    accentStart: '#22d3ee',
    accentMiddle: '#60a5fa',
    accentEnd: '#a78bfa',
    accentOpacity: '.9',
    photoFallback: '#121d32',
    fallbackText: '#7dd3fc',
    qrBorder: '#a78bfa',
    qrText: '#64748b',
    header: '#e2e8f0',
    label: '#7dd3fc',
    panel: '#10182a',
    photoPanel: '#111b30',
    divider: '#94a3b8',
    dividerOpacity: '.38',
    name: '#f8fafc',
    role: '#c4b5fd',
    body: '#cbd5e1',
    muted: '#94a3b8',
    skillPanel: '#141d33',
    skillBorder: '#516b99',
    skillText: '#e2e8f0',
    strapStart: '#0a1020',
    strapMiddle: '#17142b',
    strapEnd: '#0a1020',
    strapText: '#dbeafe',
    strapLine: '#a5b4fc',
    strapLineOpacity: '.18',
    edgeStart: '#22d3ee',
    edgeEnd: '#a78bfa',
  },
}

function createStrapImage(theme) {
  const palette = CARD_PALETTES[theme] ?? CARD_PALETTES.light

  return toImageDataUri(`
    <svg xmlns="http://www.w3.org/2000/svg" width="1024" height="192" viewBox="0 0 1024 192">
      <defs>
        <linearGradient id="strap" x1="0" y1="0" x2="1" y2="0">
          <stop stop-color="${palette.strapStart}" />
          <stop offset=".5" stop-color="${palette.strapMiddle}" />
          <stop offset="1" stop-color="${palette.strapEnd}" />
        </linearGradient>
        <linearGradient id="edge" x1="0" y1="0" x2="1" y2="0">
          <stop stop-color="${palette.edgeStart}" />
          <stop offset="1" stop-color="${palette.edgeEnd}" />
        </linearGradient>
      </defs>
      <rect width="1024" height="192" fill="url(#strap)" />
      <rect y="2" width="1024" height="3" fill="url(#edge)" />
      <rect y="187" width="1024" height="3" fill="url(#edge)" />
      <path d="M0 22H1024M0 170H1024" stroke="${palette.strapLine}" stroke-opacity="${palette.strapLineOpacity}" />
      <g fill="${palette.strapText}" font-family="Arial, sans-serif" font-size="24" font-weight="700" letter-spacing="3">
        <text x="20" y="113">ACE BERALDE  •  DEVELOPER</text>
        <text x="540" y="113">ACE BERALDE  •  DEVELOPER</text>
      </g>
    </svg>
  `)
}

function loadImageDataUri(source, { format, maxDimension }) {
  return new Promise((resolve, reject) => {
    const image = new Image()
    image.crossOrigin = 'anonymous'
    image.onload = () => {
      try {
        const scale = Math.min(1, maxDimension / Math.max(image.naturalWidth, image.naturalHeight))
        const canvas = document.createElement('canvas')
        canvas.width = Math.max(1, Math.round(image.naturalWidth * scale))
        canvas.height = Math.max(1, Math.round(image.naturalHeight * scale))
        const context = canvas.getContext('2d')
        if (!context) {
          reject(new Error('Unable to prepare image for the 3D profile badge.'))
          return
        }
        if (format === 'image/jpeg') {
          context.fillStyle = '#eff6ff'
          context.fillRect(0, 0, canvas.width, canvas.height)
        }
        context.drawImage(image, 0, 0, canvas.width, canvas.height)
        resolve(canvas.toDataURL(format, format === 'image/jpeg' ? 0.86 : undefined))
      } catch (error) {
        reject(error)
      }
    }
    image.onerror = () => reject(new Error('Unable to load an image for the 3D profile badge.'))
    image.src = source
  })
}

function createFrontImage({ theme, image, logo, name, role, course, institution, department, qr, qrStatus, qrLabel }) {
  const palette = CARD_PALETTES[theme] ?? CARD_PALETTES.light
  const logoMarkup = logo
    ? `<image href="${escapeXml(logo)}" x="60" y="158" width="48" height="48" preserveAspectRatio="xMidYMid meet" />`
    : `<text x="84" y="188" text-anchor="middle" fill="#14202c" font-family="Arial, sans-serif" font-size="13" font-weight="700">CSPC</text>`
  const imageMarkup = image
    ? `<image href="${escapeXml(image)}" x="142" y="242" width="436" height="530" preserveAspectRatio="xMidYMin slice" clip-path="url(#photoClip)" />`
    : `<g clip-path="url(#photoClip)"><rect x="142" y="242" width="436" height="530" fill="${palette.photoFallback}" /><text x="360" y="526" text-anchor="middle" fill="${palette.fallbackText}" font-family="Arial, sans-serif" font-size="118" font-weight="700">${escapeXml(name.charAt(0) || 'A')}</text></g>`
  const qrMarkup = qr
    ? `<rect x="558" y="860" width="104" height="104" rx="14" fill="#f1f8fc" /><image href="${escapeXml(qr)}" x="568" y="870" width="84" height="84" preserveAspectRatio="xMidYMid meet" />`
    : `<rect x="558" y="860" width="104" height="104" rx="14" fill="#ffffff" stroke="${palette.qrBorder}" /><text x="610" y="916" text-anchor="middle" fill="${palette.qrText}" font-family="Arial, sans-serif" font-size="11">${qrStatus === 'error' ? 'QR UNAVAILABLE' : 'QR LOADING'}</text>`

  return toImageDataUri(`
    <svg xmlns="http://www.w3.org/2000/svg" width="720" height="1012" viewBox="0 0 720 1012">
      <defs>
        <linearGradient id="background" x1="0" y1="0" x2="1" y2="1">
          <stop stop-color="${palette.backgroundStart}" />
          <stop offset="1" stop-color="${palette.backgroundEnd}" />
        </linearGradient>
        <linearGradient id="accent" x1="0" y1="0" x2="1" y2="0">
          <stop stop-color="${palette.accentStart}" />
          <stop offset=".52" stop-color="${palette.accentMiddle}" />
          <stop offset="1" stop-color="${palette.accentEnd}" />
        </linearGradient>
        <pattern id="grid" width="36" height="36" patternUnits="userSpaceOnUse">
          <path d="M36 0H0V36" fill="none" stroke="${palette.grid}" stroke-opacity="${palette.gridOpacity}" />
          <path d="M0 18H9V9H18" fill="none" stroke="${palette.circuit}" stroke-opacity="${palette.circuitOpacity}" />
        </pattern>
        <clipPath id="photoClip"><rect x="142" y="242" width="436" height="530" rx="18" /></clipPath>
      </defs>
      <rect width="720" height="1012" rx="34" fill="url(#background)" />
      <rect width="720" height="1012" rx="34" fill="url(#grid)" />
      <rect x="20" y="20" width="680" height="972" rx="26" fill="none" stroke="url(#accent)" stroke-opacity="${palette.accentOpacity}" stroke-width="2" />
      <rect x="56" y="154" width="56" height="56" rx="13" fill="#f8fafc" />
      ${logoMarkup}
      <text x="128" y="178" fill="${palette.header}" font-family="Arial, sans-serif" font-size="19" font-weight="700" letter-spacing="1">Camarines Sur Polytechnic Colleges</text>
      <text x="128" y="204" fill="${palette.label}" font-family="Arial, sans-serif" font-size="14" letter-spacing="1">${escapeXml(compactText(department, 38))}</text>
      <rect x="124" y="230" width="472" height="554" rx="25" fill="${palette.panel}" stroke="url(#accent)" stroke-width="2" />
      <rect x="136" y="236" width="448" height="542" rx="20" fill="${palette.photoPanel}" />
      ${imageMarkup}
      <rect x="56" y="808" width="608" height="1" fill="${palette.divider}" opacity="${palette.dividerOpacity}" />
      <text x="56" y="844" fill="${palette.name}" font-family="Arial, sans-serif" font-size="38" font-weight="700">${escapeXml(compactText(name, 24))}</text>
      <text x="56" y="876" fill="${palette.role}" font-family="Arial, sans-serif" font-size="19" font-weight="600">${escapeXml(compactText(role, 34))}</text>
      <text x="56" y="907" fill="${palette.body}" font-family="Arial, sans-serif" font-size="15">${escapeXml(compactText(course, 50))}</text>
      <text x="56" y="934" fill="${palette.muted}" font-family="Arial, sans-serif" font-size="14">${escapeXml(compactText(institution, 48))}</text>
      <text x="56" y="975" fill="${palette.label}" font-family="Arial, sans-serif" font-size="14" font-weight="700" letter-spacing="2">STUDENT  /  DEVELOPER</text>
      ${qrMarkup}
      <text x="610" y="984" text-anchor="middle" fill="${palette.muted}" font-family="Arial, sans-serif" font-size="10" letter-spacing="1">${escapeXml(qrLabel)}</text>
    </svg>
  `)
}

function createBackImage({ theme, logo, name, role, course, institution, department, skills, qr, qrStatus, contact }) {
  const palette = CARD_PALETTES[theme] ?? CARD_PALETTES.light
  const logoMarkup = logo
    ? `<image href="${escapeXml(logo)}" x="60" y="158" width="48" height="48" preserveAspectRatio="xMidYMid meet" />`
    : `<text x="84" y="188" text-anchor="middle" fill="#14202c" font-family="Arial, sans-serif" font-size="13" font-weight="700">CSPC</text>`
  const skillList = skills.length ? skills.slice(0, 8) : ['React', 'PHP', 'MySQL', 'Three.js']
  const skillMarkup = skillList.map((skill, index) => {
    const x = index % 2 === 0 ? 56 : 366
    const y = 500 + Math.floor(index / 2) * 64
    return `<g><rect x="${x}" y="${y}" width="298" height="48" rx="12" fill="${palette.skillPanel}" stroke="${palette.skillBorder}" stroke-opacity=".9" /><circle cx="${x + 22}" cy="${y + 24}" r="4" fill="${index % 2 === 0 ? palette.accentStart : palette.accentEnd}" /><text x="${x + 38}" y="${y + 30}" fill="${palette.skillText}" font-family="Arial, sans-serif" font-size="17" font-weight="600">${escapeXml(compactText(skill, 24))}</text></g>`
  }).join('')
  const qrMarkup = qr
    ? `<rect x="510" y="790" width="140" height="140" rx="18" fill="#f1f8fc" stroke="url(#accent)" stroke-width="2" /><image href="${escapeXml(qr)}" x="522" y="802" width="116" height="116" preserveAspectRatio="xMidYMid meet" />`
    : `<rect x="510" y="790" width="140" height="140" rx="18" fill="#ffffff" stroke="${palette.qrBorder}" /><text x="580" y="864" text-anchor="middle" fill="${palette.qrText}" font-family="Arial, sans-serif" font-size="12">${qrStatus === 'error' ? 'QR UNAVAILABLE' : contact ? 'QR LOADING' : 'ADD EMAIL'}</text>`

  return toImageDataUri(`
    <svg xmlns="http://www.w3.org/2000/svg" width="720" height="1012" viewBox="0 0 720 1012">
      <defs>
        <linearGradient id="background" x1="0" y1="0" x2="1" y2="1">
          <stop stop-color="${palette.backgroundStart}" />
          <stop offset="1" stop-color="${palette.backgroundEnd}" />
        </linearGradient>
        <linearGradient id="accent" x1="0" y1="0" x2="1" y2="0">
          <stop stop-color="${palette.accentStart}" />
          <stop offset=".52" stop-color="${palette.accentMiddle}" />
          <stop offset="1" stop-color="${palette.accentEnd}" />
        </linearGradient>
        <pattern id="grid" width="36" height="36" patternUnits="userSpaceOnUse">
          <path d="M36 0H0V36" fill="none" stroke="${palette.grid}" stroke-opacity="${palette.gridOpacity}" />
          <path d="M0 18H9V9H18" fill="none" stroke="${palette.circuit}" stroke-opacity="${palette.circuitOpacity}" />
        </pattern>
      </defs>
      <rect width="720" height="1012" rx="34" fill="url(#background)" />
      <rect width="720" height="1012" rx="34" fill="url(#grid)" />
      <rect x="20" y="20" width="680" height="972" rx="26" fill="none" stroke="url(#accent)" stroke-opacity="${palette.accentOpacity}" stroke-width="2" />
      <rect x="56" y="154" width="56" height="56" rx="13" fill="#f8fafc" />
      ${logoMarkup}
      <text x="128" y="178" fill="${palette.header}" font-family="Arial, sans-serif" font-size="19" font-weight="700" letter-spacing="1">Camarines Sur Polytechnic Colleges</text>
      <text x="128" y="204" fill="${palette.label}" font-family="Arial, sans-serif" font-size="14" letter-spacing="1">${escapeXml(compactText(department, 38))}</text>
      <text x="56" y="324" fill="${palette.name}" font-family="Arial, sans-serif" font-size="104" font-weight="700" letter-spacing="-8">Ace Beralde</text>
      <text x="60" y="364" fill="${palette.role}" font-family="Arial, sans-serif" font-size="21" font-weight="600">${escapeXml(compactText(role, 34))}</text>
      <text x="60" y="397" fill="${palette.body}" font-family="Arial, sans-serif" font-size="16">${escapeXml(compactText(course, 50))}</text>
      <rect x="56" y="430" width="608" height="1" fill="${palette.divider}" opacity="${palette.dividerOpacity}" />
      <text x="56" y="474" fill="${palette.label}" font-family="Arial, sans-serif" font-size="15" font-weight="700" letter-spacing="3">CORE STACK</text>
      ${skillMarkup}
      <text x="56" y="814" fill="${palette.label}" font-family="Arial, sans-serif" font-size="14" font-weight="700" letter-spacing="3">CONTACT</text>
      <text x="56" y="850" fill="${palette.skillText}" font-family="Arial, sans-serif" font-size="18">${escapeXml(compactText(contact, 40))}</text>
      <text x="56" y="884" fill="${palette.muted}" font-family="Arial, sans-serif" font-size="13">${escapeXml(compactText(institution, 44))}</text>
      ${qrMarkup}
      <text x="580" y="953" text-anchor="middle" fill="${palette.muted}" font-family="Arial, sans-serif" font-size="10" letter-spacing="1">SCAN TO EMAIL</text>
      <text x="56" y="966" fill="${palette.muted}" font-family="Arial, sans-serif" font-size="13" letter-spacing="2">ACE BERALDE  ·  BUILT TO CREATE</text>
    </svg>
  `)
}

export default function ThreeDCard({
  theme = 'light',
  image,
  name = '',
  role = '',
  course = '',
  institution,
  department,
  skills = [],
  resumeUrl = '',
  contactEmail = '',
  fullHeight = false
}) {
  const reduceMotion = useReducedMotion()
  const cardTheme = theme === 'dark' ? 'dark' : 'light'
  const stageRef = useRef(null)
  const [loadLanyard, setLoadLanyard] = useState(false)
  const [isDragging, setIsDragging] = useState(false)
  const [webglUnavailable, setWebglUnavailable] = useState(false)
  const logo = getAssetUrl('assets/images/cspc-logo.png')
  const photo = image ? getAssetUrl(image) : ''
  const [images, setImages] = useState({ photo: '', logo: '' })
  const [qrImages, setQrImages] = useState({ portfolio: '', contact: '' })
  const [qrStatus, setQrStatus] = useState('loading')
  const displayName = String(name || '')
  const displayRole = String(role || 'Student / Developer')
  const displayCourse = String(course || '')
  const displayInstitution = String(institution || '')
  const displayDepartment = String(department || '')
  const displayContact = String(contactEmail || '').trim()
  const displaySkills = Array.isArray(skills)
    ? skills.map((skill) => String(skill || '').trim()).filter(Boolean)
    : []
  const skillSignature = displaySkills.join('|')
  const strapImage = useMemo(() => createStrapImage(cardTheme), [cardTheme])

  useEffect(() => {
    let active = true
    const load = (source, options, label) => source
      ? loadImageDataUri(source, options).catch((error) => {
        console.error(`Failed to load ${label} for the 3D profile badge`, error)
        return ''
      })
      : Promise.resolve('')

    Promise.all([
      load(photo, { format: 'image/jpeg', maxDimension: 2048 }, 'profile photo'),
      load(logo, { format: 'image/png', maxDimension: 512 }, 'institution logo')
    ]).then(([photoData, logoData]) => {
      if (active) setImages({ photo: photoData, logo: logoData })
    })

    return () => {
      active = false
    }
  }, [photo, logo])

  useEffect(() => {
    let active = true
    let portfolioTarget = window.location.href

    if (resumeUrl) {
      try {
        portfolioTarget = new URL(resumeUrl, window.location.href).href
      } catch (error) {
        console.error('Invalid resume URL for the profile badge QR code', error)
      }
    }

    const contactTarget = displayContact ? `mailto:${displayContact}` : ''
    const options = {
      errorCorrectionLevel: 'Q',
      margin: 1,
      width: 256,
      color: { dark: '#07111d', light: '#f1f8fc' }
    }
    const contactQr = contactTarget ? QRCode.toDataURL(contactTarget, options) : Promise.resolve('')

    setQrStatus('loading')
    Promise.all([QRCode.toDataURL(portfolioTarget, options), contactQr])
      .then(([portfolio, contact]) => {
        if (!active) return
        setQrImages({ portfolio, contact })
        setQrStatus('ready')
      })
      .catch((error) => {
        console.error('Failed to generate profile badge QR codes', error)
        if (!active) return
        setQrImages({ portfolio: '', contact: '' })
        setQrStatus('error')
      })

    return () => {
      active = false
    }
  }, [resumeUrl, displayContact])

  const cardData = {
    theme: cardTheme,
    image: images.photo,
    logo: images.logo,
    name: displayName,
    role: displayRole,
    course: displayCourse,
    institution: displayInstitution,
    department: displayDepartment,
    skills: displaySkills,
    qrStatus,
    qrLabel: resumeUrl ? 'SCAN RESUME' : 'SCAN PORTFOLIO',
    contact: displayContact
  }
  const frontImage = useMemo(
    () => createFrontImage({ ...cardData, qr: qrImages.portfolio }),
    [cardTheme, images.photo, images.logo, displayName, displayRole, displayCourse, displayInstitution, displayDepartment, qrImages.portfolio, qrStatus, resumeUrl]
  )
  const backImage = useMemo(
    () => createBackImage({ ...cardData, qr: qrImages.contact }),
    [cardTheme, images.logo, displayName, displayRole, displayCourse, displayInstitution, displayDepartment, skillSignature, qrImages.contact, qrStatus, displayContact]
  )

  useEffect(() => {
    if (reduceMotion) return undefined
    const stage = stageRef.current
    if (!stage) return undefined
    if (typeof IntersectionObserver === 'undefined') {
      setLoadLanyard(true)
      return undefined
    }

    const observer = new IntersectionObserver(([entry]) => {
      if (entry.isIntersecting) {
        setLoadLanyard(true)
        observer.disconnect()
      }
    }, { rootMargin: '160px' })
    observer.observe(stage)

    return () => observer.disconnect()
  }, [reduceMotion])

  const containerClassName = fullHeight
    ? 'pointer-events-none relative mx-auto w-full max-w-[360px] lg:absolute lg:inset-0 lg:z-0 lg:mx-0 lg:w-full lg:max-w-none'
    : 'relative mx-auto w-full max-w-[360px]'
  const stageClassName = fullHeight
    ? 'relative h-[430px] w-full sm:h-[480px] lg:h-full'
    : 'relative h-[430px] w-full sm:h-[480px]'

  return (
    <div className={containerClassName} style={fullHeight ? { zIndex: isDragging ? 20 : 0 } : undefined}>
      <div className={`pointer-events-none absolute inset-x-8 top-1/3 h-48 rounded-full blur-3xl lg:inset-x-1/4 lg:h-64 ${cardTheme === 'dark' ? 'bg-violet-500/[0.18]' : 'bg-violet-300/[0.18]'}`} />
      <div ref={stageRef} className={stageClassName}>
        {loadLanyard && !reduceMotion && !webglUnavailable ? (
          <Suspense fallback={<BadgePreview image={frontImage} />}>
            <Lanyard
              frontImage={frontImage}
              backImage={backImage}
              orientation='portrait'
              anchor={fullHeight ? 'right' : 'center'}
              anchorOffset={fullHeight ? -0.28 : 0.2}
              finish='holographic'
              cardColor={cardTheme === 'dark' ? '#0a1020' : '#e8f1ff'}
              strapImage={strapImage}
              strapColor={cardTheme === 'dark' ? '#0a1020' : '#dbeafe'}
              strapWidth={0.76}
              size={fullHeight ? 0.58 : 0.68}
              strapLength={fullHeight ? 0.64 : 0.5}
              breeze={0.15}
              interactive={!reduceMotion}
              intro={!reduceMotion}
              className='pointer-events-auto h-full w-full'
              style={{ touchAction: 'pan-y' }}
              onDragChange={setIsDragging}
              onUnavailable={() => setWebglUnavailable(true)}
            />
          </Suspense>
        ) : (
          <BadgePreview image={frontImage} fullHeight={fullHeight} />
        )}
      </div>
      <p className='mt-1 text-center font-mono text-[9px] uppercase tracking-[.16em] text-slate-600 lg:hidden'>Drag to swing · tap the badge to flip</p>
      <p className='sr-only'>{displayName}, {displayRole}, {displayCourse}, {displayInstitution}. Interactive three-dimensional portfolio badge.</p>
    </div>
  )
}

function BadgePreview({ image, fullHeight }) {
  const sizeClassName = fullHeight
    ? 'w-[190px] sm:w-[208px] lg:w-[min(19vw,270px)]'
    : 'w-[210px] sm:w-[228px]'

  return (
    <div aria-hidden='true' className='absolute inset-0 grid place-items-center'>
      <img
        src={image}
        alt=''
        className={`${sizeClassName} rounded-[24px] shadow-[0_24px_70px_rgba(50,65,112,.24)]`}
      />
    </div>
  )
}
