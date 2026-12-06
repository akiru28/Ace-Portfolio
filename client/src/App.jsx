import { useEffect, useState } from 'react'
import { BrowserRouter, Routes, Route } from 'react-router-dom'
import Home from './pages/Home'
import Navbar from './components/layout/Navbar'
import Footer from './components/layout/Footer'
import { getAssetUrl } from './api'

const appBase = document.querySelector('meta[name="php-app-base"]')?.content || __PHP_APP_BASE__
const routerBaseName = import.meta.env.DEV ? '/' : (appBase.replace(/\/+$/, '') || '/')

function App() {
  const [theme, setTheme] = useState(() => (
    document.documentElement.classList.contains('dark') ? 'dark' : 'light'
  ))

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
      <div className='min-h-screen flex flex-col'>
        <Navbar theme={theme} onThemeToggle={() => setTheme((current) => current === 'dark' ? 'light' : 'dark')} />
        <main className='flex-1'>
          <Routes>
            <Route path='/' element={<Home theme={theme} />} />
          </Routes>
        </main>
        <Footer />
      </div>
    </BrowserRouter>
  )
}

export default App
