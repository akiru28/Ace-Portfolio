import Hero from '../components/sections/Hero'
import About from '../components/sections/About'
import Portfolio from '../components/sections/Portfolio'
import Contact from '../components/sections/Contact'

export default function Home({ theme, onReady }) {
  return (
    <div className='relative min-h-screen'>
      <Hero theme={theme} onReady={onReady} />
      <About onReady={onReady} />
      <Portfolio onReady={onReady} />
      <Contact onReady={onReady} />
    </div>
  )
}