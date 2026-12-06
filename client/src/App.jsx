import { useCallback, useEffect, useState } from 'react'
import { BrowserRouter, Routes, Route } from 'react-router-dom'
import { AnimatePresence } from 'framer-motion'
import Home from './pages/Home'
import Navbar from './components/layout/Navbar'
import Footer from './components/layout/Footer'
import SplashScreen from './components/ui/SplashScreen'
import { getAssetUrl } from './api'

const appBase = document.querySelector('meta[name="php-app-base"]')?.content || __PHP_APP_BASE__
const routerBaseName = import.meta.env.DEV ? '/' : (appBase.replace(/\/+$/, '') || '/')
const HOME_SECTION_COUNT = 4

function App() {
  const [readySections, setReadySections] = useState(() => new Set())
  const [introComplete, setIntroComplete] = useState(false)
  const [skipSplash, setSkipSplash] = useState(false)
  const [theme, setTheme] = useState(() => (
    document.documentElement.classList.contains('dark') ? 'dark' : 'light'
  ))
  const appReady = readySections.size >= HOME_SECTION_COUNT
  const showSplash = !skipSplash && !(appReady && introComplete)

  const handleSectionReady = useCallback((section) => {
    setReadySections((current) => {
      if (current.has(section)) return current
      return new Set(current).add(section)
    })
  }, [])
  const handleIntroComplete = useCallback(() => setIntroComplete(true), [])
  const handleSkipSplash = useCallback(() => setSkipSplash(true), [])

  useEffect(() => {
    if (!showSplash) return undefined

    const timeout = window.setTimeout(handleSkipSplash, 15000)
    return () => window.clearTimeout(timeout)
  }, [handleSkipSplash, showSplash])

  useEffect(() => {
    const root = document.documentElement
    root.classList.toggle('dark', theme === 'dark')
    root.style.colorScheme = theme

    try {
      window.localStorage.setItem('ace-portfolio-theme', theme)
    } catch (error) {
      console.error('Unable to save the portfolio theme preference', error)
    }

    document.querySelector('meta[name="theme-color"]')?.setAttribute(
      'content',
      theme === 'dark' ? '#080a14' : '#f3f8ff'
    )
    document.querySelector('link[rel="icon"]')?.setAttribute(
      'href',
      getAssetUrl('assets/icons/AB logo.png')
    )
    document.querySelector('link[rel="icon"]')?.setAttribute('type', 'image/png')
  }, [theme])

  return (
    <BrowserRouter basename={routerBaseName}>
      <div className='min-h-screen'>
        <div
          aria-hidden={showSplash}
          inert={showSplash ? '' : undefined}
          className='min-h-screen flex flex-col'
        >
          <Navbar theme={theme} onThemeToggle={() => setTheme((current) => current === 'dark' ? 'light' : 'dark')} />
          <main className='flex-1'>
            <Routes>
              <Route path='/' element={<Home theme={theme} onReady={handleSectionReady} />} />
              <Route path='/index.php' element={<Home theme={theme} onReady={handleSectionReady} />} />
            </Routes>
          </main>
          <Footer />
        </div>
        <AnimatePresence>
          {showSplash && (
            <SplashScreen
              progress={Math.round((readySections.size / HOME_SECTION_COUNT) * 100)}
              onIntroComplete={handleIntroComplete}
              onSkip={handleSkipSplash}
            />
          )}
        </AnimatePresence>
      </div>
    </BrowserRouter>
  )
}

export default App
