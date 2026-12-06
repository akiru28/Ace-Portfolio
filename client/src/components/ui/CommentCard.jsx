export default function CommentCard({ comment }) {
  const timeAgo = new Date(comment.created_at).toLocaleDateString('en-PH', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
  })
  const avatarUrl = comment.avatar ? (
    <img src={comment.avatar} alt={comment.name} className='w-10 h-10 rounded-full object-cover border border-line' />
  ) : (
    <div className='w-10 h-10 rounded-full bg-panel border border-line flex items-center justify-center text-soft text-xs font-mono'>
      {comment.name.charAt(0).toUpperCase()}
    </div>
  )

  return (
    <article className='glass-panel p-4 mb-4 animate-in fade-in slide-in-from-bottom-4 duration-300'>
      <div className='flex items-start gap-3'>
        <div className='flex-shrink-0'>{avatarUrl}</div>
        <div className='flex-1'>
          <div className='flex items-baseline gap-2 mb-1'>
            <span className='font-semibold text-sm text-slate-900'>{comment.name}</span>
            <span className='text-xs text-muted'>{timeAgo}</span>
          </div>
          <p className='text-sm text-soft leading-relaxed'>{comment.message}</p>
        </div>
      </div>
    </article>
  )
}