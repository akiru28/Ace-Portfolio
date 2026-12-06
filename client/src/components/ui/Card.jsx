export default function Card({ className = '', children }) {
  return (
    <div className={`glass-panel overflow-hidden ${className}`}>{children}</div>
  )
}

export function CardImage({ src, alt, className = '' }) {
  return (
    <div className='relative overflow-hidden bg-sky-100 aspect-video'>
      <img src={src} alt={alt} className='w-full h-full object-cover transition-transform duration-700 hover:scale-105' loading='lazy' />
    </div>
  )
}

export function CardContent({ className = '', children }) {
  return <div className={`p-6 ${className}`}>{children}</div>
}

export function CardFooter({ className = '', children }) {
  return <div className={`p-6 border-t border-line ${className}`}>{children}</div>
}